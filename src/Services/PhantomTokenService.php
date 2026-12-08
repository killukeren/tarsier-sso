<?php

namespace TarsierSso\Services;

use DateTimeImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use TarsierSso\Models\SsoSession;
use TarsierSso\Models\SsoTokenFamily;

class PhantomTokenService
{
    public const ACCESS_TTL_SECONDS = 900; // 15 minutes opaque token

    public const INTERNAL_JWT_TTL_SECONDS = 60; // 1 minute short-lived internal JWT

    public function __construct(
        private readonly PairwiseIdService $pairwiseIdService,
    ) {}

    /**
     * Issue an opaque access token stored in Cache (Redis in production).
     */
    public function issueOpaqueAccessToken(
        int $userId,
        string $sessionId,
        string $clientId,
        string $sectorIdentifier,
        string $scope,
        ?string $dpopJkt,
    ): string {
        $opaqueToken = 'sso_at_'.Str::random(48);
        $tokenHash = hash('sha256', $opaqueToken);

        $payload = [
            'user_id' => $userId,
            'sub' => $this->pairwiseIdService->generate($userId, $sectorIdentifier),
            'session_id' => $sessionId,
            'client_id' => $clientId,
            'scope' => $scope,
            'dpop_jkt' => $dpopJkt,
        ];

        Cache::put("sso:token:{$tokenHash}", $payload, self::ACCESS_TTL_SECONDS);

        // Track token hashes per session for instant revocation
        $sessionKey = "sso:session_tokens:{$sessionId}";
        $hashes = Cache::get($sessionKey, []);
        $hashes[] = $tokenHash;
        Cache::put($sessionKey, array_unique($hashes), self::ACCESS_TTL_SECONDS);

        return $opaqueToken;
    }

    /**
     * Exchange an opaque access token for a short-lived internal JWT (Phantom Token Pattern).
     *
     * @return array<string, mixed>|null
     */
    public function introspect(string $opaqueToken, ?string $presentedDpopJkt = null): ?array
    {
        $tokenHash = hash('sha256', $opaqueToken);
        $data = Cache::get("sso:token:{$tokenHash}");

        if (! is_array($data)) {
            return null;
        }

        $session = SsoSession::find($data['session_id']);
        if (! $session || ! $session->isActive()) {
            Cache::forget("sso:token:{$tokenHash}");

            return null;
        }

        if ($presentedDpopJkt !== null && $data['dpop_jkt'] !== $presentedDpopJkt) {
            return null;
        }

        return [
            'active' => true,
            'sub' => $data['sub'],
            'client_id' => $data['client_id'],
            'scope' => $data['scope'],
            'session_id' => $data['session_id'],
            'cnf' => $data['dpop_jkt'] ? ['jkt' => $data['dpop_jkt']] : null,
            'internal_jwt' => $this->mintInternalJwt($data),
        ];
    }

    /**
     * Instantly revoke a session and all its opaque tokens + refresh families.
     */
    public function revokeSession(SsoSession $session): void
    {
        $session->update(['revoked_at' => now()]);

        SsoTokenFamily::where('session_id', $session->id)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        $sessionKey = "sso:session_tokens:{$session->id}";
        foreach (Cache::get($sessionKey, []) as $tokenHash) {
            Cache::forget("sso:token:{$tokenHash}");
        }
        Cache::forget($sessionKey);
    }

    public function revokeAllUserSessions(int $userId): int
    {
        $sessions = SsoSession::where('user_id', $userId)
            ->whereNull('revoked_at')
            ->get();

        foreach ($sessions as $session) {
            $this->revokeSession($session);
        }

        return $sessions->count();
    }

    private function mintInternalJwt(array $data): string
    {
        $secret = hash('sha256', (string) config('app.key'), true);
        $config = Configuration::forSymmetricSigner(new Sha256, InMemory::plainText($secret));

        $now = new DateTimeImmutable;

        return $config->builder()
            ->issuedBy((string) config('app.url'))
            ->permittedFor($data['client_id'])
            ->relatedTo($data['sub'])
            ->issuedAt($now)
            ->expiresAt($now->modify('+'.self::INTERNAL_JWT_TTL_SECONDS.' seconds'))
            ->withClaim('scope', $data['scope'])
            ->withClaim('sid', $data['session_id'])
            ->getToken($config->signer(), $config->signingKey())
            ->toString();
    }
}
