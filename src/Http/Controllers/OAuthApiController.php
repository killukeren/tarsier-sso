<?php

namespace TarsierSso\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use TarsierSso\Models\SsoAuthorizationCode;
use TarsierSso\Models\SsoClient;
use TarsierSso\Models\SsoParRequest;
use TarsierSso\Models\SsoSession;
use TarsierSso\Models\SsoTokenFamily;
use TarsierSso\Services\AdaptiveRiskService;
use TarsierSso\Services\DpopVerifierService;
use TarsierSso\Services\PhantomTokenService;
use TarsierSso\Support\Base64Url;
use Throwable;

class OAuthApiController extends Controller
{
    public function __construct(
        private readonly DpopVerifierService $dpopVerifier,
        private readonly PhantomTokenService $phantomTokens,
        private readonly AdaptiveRiskService $riskService,
    ) {}

    /**
     * Pushed Authorization Request (RFC 9126).
     */
    public function par(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'string'],
            'redirect_uri' => ['required', 'url'],
            'code_challenge' => ['required', 'string', 'min:43', 'max:128'],
            'code_challenge_method' => ['sometimes', 'in:S256'],
            'scope' => ['sometimes', 'string'],
            'state' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $client = SsoClient::where('client_id', $validated['client_id'])
            ->where('is_active', true)
            ->first();

        if (! $client || ! $client->hasRedirectUri($validated['redirect_uri'])) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $dpopJkt = null;
        if ($client->require_dpop || $request->hasHeader('DPoP')) {
            try {
                $dpopJkt = $this->dpopVerifier->verify($request);
            } catch (Throwable $e) {
                return response()->json(['error' => 'invalid_dpop_proof', 'message' => $e->getMessage()], 400);
            }
        }

        $requestUri = 'urn:ietf:params:oauth:request_uri:'.Str::random(40);

        SsoParRequest::create([
            'request_uri' => $requestUri,
            'client_id' => $client->client_id,
            'redirect_uri' => $validated['redirect_uri'],
            'scope' => $validated['scope'] ?? 'openid profile email',
            'state' => $validated['state'] ?? null,
            'code_challenge' => $validated['code_challenge'],
            'code_challenge_method' => $validated['code_challenge_method'] ?? 'S256',
            'dpop_jkt' => $dpopJkt,
            'expires_at' => now()->addSeconds(180),
        ]);

        $this->riskService->log('par_created', $request, clientId: $client->client_id);

        return response()->json([
            'request_uri' => $requestUri,
            'expires_in' => 180,
        ], 201);
    }

    /**
     * OAuth 2.1 Token Endpoint (authorization_code & rotating refresh_token + DPoP).
     */
    public function token(Request $request): JsonResponse
    {
        $grantType = $request->input('grant_type');

        return match ($grantType) {
            'authorization_code' => $this->handleAuthorizationCode($request),
            'refresh_token' => $this->handleRefreshToken($request),
            default => response()->json(['error' => 'unsupported_grant_type'], 400),
        };
    }

    /**
     * Phantom Token Introspection (RFC 7662 + Internal Short-Lived JWT).
     */
    public function introspect(Request $request): JsonResponse
    {
        $token = (string) $request->input('token', '');
        if ($token === '') {
            return response()->json(['active' => false]);
        }

        $result = $this->phantomTokens->introspect($token, $request->input('dpop_jkt'));

        return response()->json($result ?? ['active' => false]);
    }

    /**
     * Instant Session & Token Revocation.
     */
    public function revoke(Request $request): JsonResponse
    {
        $token = (string) $request->input('token', '');
        if ($token === '') {
            return response()->json(['error' => 'invalid_request'], 400);
        }

        $info = $this->phantomTokens->introspect($token);
        if ($info && ($session = SsoSession::find($info['session_id']))) {
            $this->phantomTokens->revokeSession($session);
            $this->riskService->log('session_revoked', $request, $session->user_id, $session->id, $info['client_id']);
        }

        return response()->json(['revoked' => true]);
    }

    /**
     * OIDC UserInfo Endpoint (DPoP-bound + Pairwise Pseudonymous ID).
     */
    public function userinfo(Request $request): JsonResponse
    {
        $authHeader = (string) $request->header('Authorization', '');
        if (! preg_match('/^(DPoP|Bearer)\s+(.+)$/i', $authHeader, $matches)) {
            return response()->json(['error' => 'invalid_token'], 401);
        }

        $scheme = strtoupper($matches[1]);
        $token = trim($matches[2]);

        $dpopJkt = null;
        if ($scheme === 'DPOP' || $request->hasHeader('DPoP')) {
            try {
                $dpopJkt = $this->dpopVerifier->verify($request, $token);
            } catch (Throwable $e) {
                return response()->json(['error' => 'invalid_dpop_proof', 'message' => $e->getMessage()], 401);
            }
        }

        $info = $this->phantomTokens->introspect($token, $dpopJkt);
        if (! $info) {
            return response()->json(['error' => 'invalid_token'], 401);
        }

        $client = SsoClient::where('client_id', $info['client_id'])->first();
        if ($client && $client->require_dpop && $scheme !== 'DPOP') {
            return response()->json(['error' => 'dpop_required'], 401);
        }

        $session = SsoSession::find($info['session_id']);
        $userModel = config('tarsier.user_model', User::class);
        $user = $session ? $userModel::find($session->user_id) : null;

        if (! $user) {
            return response()->json(['error' => 'invalid_token'], 401);
        }

        return response()->json([
            'sub' => $info['sub'],
            'name' => $user->name,
            'email' => $user->email,
        ]);
    }

    private function handleAuthorizationCode(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'string'],
            'code' => ['required', 'string'],
            'redirect_uri' => ['required', 'url'],
            'code_verifier' => ['required', 'string', 'min:43', 'max:128'],
        ]);

        $client = SsoClient::where('client_id', $validated['client_id'])->where('is_active', true)->first();
        if (! $client) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $dpopJkt = null;
        if ($client->require_dpop || $request->hasHeader('DPoP')) {
            try {
                $dpopJkt = $this->dpopVerifier->verify($request);
            } catch (Throwable $e) {
                return response()->json(['error' => 'invalid_dpop_proof', 'message' => $e->getMessage()], 400);
            }
        }

        $codeHash = hash('sha256', $validated['code']);

        return DB::transaction(function () use ($request, $validated, $client, $dpopJkt, $codeHash): JsonResponse {
            $authCode = SsoAuthorizationCode::where('code_hash', $codeHash)
                ->lockForUpdate()
                ->first();

            if (! $authCode || ! $authCode->isValid() || $authCode->client_id !== $client->client_id || $authCode->redirect_uri !== $validated['redirect_uri']) {
                return response()->json(['error' => 'invalid_grant'], 400);
            }

            if ($authCode->dpop_jkt !== null && $authCode->dpop_jkt !== $dpopJkt) {
                return response()->json(['error' => 'invalid_dpop_proof', 'message' => 'DPoP key mismatch with PAR.'], 400);
            }

            $expectedChallenge = Base64Url::encode(hash('sha256', $validated['code_verifier'], true));
            if (! hash_equals($authCode->code_challenge, $expectedChallenge)) {
                return response()->json(['error' => 'invalid_grant', 'message' => 'PKCE verification failed.'], 400);
            }

            $claimed = SsoAuthorizationCode::where('code_hash', $codeHash)
                ->whereNull('used_at')
                ->update(['used_at' => now()]);

            if ($claimed !== 1) {
                return response()->json(['error' => 'invalid_grant'], 400);
            }

            $refreshToken = 'sso_rt_'.Str::random(64);
            SsoTokenFamily::create([
                'session_id' => $authCode->session_id,
                'client_id' => $client->client_id,
                'user_id' => $authCode->user_id,
                'dpop_jkt' => $dpopJkt,
                'current_refresh_hash' => hash('sha256', $refreshToken),
                'expires_at' => now()->addDays(14),
            ]);

            $accessToken = $this->phantomTokens->issueOpaqueAccessToken(
                $authCode->user_id,
                $authCode->session_id,
                $client->client_id,
                $client->sector_identifier,
                $authCode->scope,
                $dpopJkt,
            );

            $this->riskService->log('token_issued', $request, $authCode->user_id, $authCode->session_id, $client->client_id);

            return response()->json([
                'token_type' => $dpopJkt ? 'DPoP' : 'Bearer',
                'access_token' => $accessToken,
                'refresh_token' => $refreshToken,
                'expires_in' => PhantomTokenService::ACCESS_TTL_SECONDS,
                'scope' => $authCode->scope,
            ]);
        });
    }

    private function handleRefreshToken(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'string'],
            'refresh_token' => ['required', 'string'],
        ]);

        $client = SsoClient::where('client_id', $validated['client_id'])->where('is_active', true)->first();
        if (! $client) {
            return response()->json(['error' => 'invalid_client'], 401);
        }

        $dpopJkt = null;
        if ($client->require_dpop || $request->hasHeader('DPoP')) {
            try {
                $dpopJkt = $this->dpopVerifier->verify($request);
            } catch (Throwable $e) {
                return response()->json(['error' => 'invalid_dpop_proof', 'message' => $e->getMessage()], 400);
            }
        }

        $presentedHash = hash('sha256', $validated['refresh_token']);

        return DB::transaction(function () use ($request, $client, $dpopJkt, $presentedHash): JsonResponse {
            // Check for refresh token reuse (theft detection!) under row lock
            $reusedFamily = SsoTokenFamily::where('previous_refresh_hash', $presentedHash)
                ->lockForUpdate()
                ->first();

            if ($reusedFamily) {
                $reusedFamily->update(['compromised_at' => now(), 'revoked_at' => now()]);
                if ($session = SsoSession::find($reusedFamily->session_id)) {
                    $this->phantomTokens->revokeSession($session);
                }
                $this->riskService->log('refresh_token_reuse_detected', $request, $reusedFamily->user_id, $reusedFamily->session_id, $client->client_id, 100);

                return response()->json(['error' => 'invalid_grant', 'message' => 'Refresh token reuse detected. Session revoked.'], 401);
            }

            $family = SsoTokenFamily::where('current_refresh_hash', $presentedHash)
                ->where('client_id', $client->client_id)
                ->lockForUpdate()
                ->first();

            if (! $family || ! $family->isUsable()) {
                return response()->json(['error' => 'invalid_grant'], 400);
            }

            if ($family->dpop_jkt !== null && $family->dpop_jkt !== $dpopJkt) {
                return response()->json(['error' => 'invalid_dpop_proof', 'message' => 'DPoP key mismatch.'], 400);
            }

            $session = SsoSession::find($family->session_id);
            if (! $session || ! $session->isActive()) {
                return response()->json(['error' => 'invalid_grant'], 401);
            }

            $riskScore = $this->riskService->evaluateSessionContinuity($session, $request);
            if ($riskScore >= AdaptiveRiskService::STEP_UP_THRESHOLD) {
                $this->phantomTokens->revokeSession($session);
                $this->riskService->log('session_risk_blocked', $request, $session->user_id, $session->id, $client->client_id, $riskScore);

                return response()->json(['error' => 'step_up_required', 'message' => 'Risk threshold exceeded.'], 401);
            }

            $newRefreshToken = 'sso_rt_'.Str::random(64);
            $rotated = SsoTokenFamily::where('id', $family->id)
                ->where('current_refresh_hash', $presentedHash)
                ->whereNull('revoked_at')
                ->whereNull('compromised_at')
                ->update([
                    'previous_refresh_hash' => $family->current_refresh_hash,
                    'current_refresh_hash' => hash('sha256', $newRefreshToken),
                    'generation' => $family->generation + 1,
                ]);

            if ($rotated !== 1) {
                return response()->json(['error' => 'invalid_grant'], 401);
            }

            $accessToken = $this->phantomTokens->issueOpaqueAccessToken(
                $family->user_id,
                $family->session_id,
                $client->client_id,
                $client->sector_identifier,
                'openid profile email',
                $dpopJkt,
            );

            $this->riskService->log('token_refreshed', $request, $family->user_id, $family->session_id, $client->client_id, $riskScore);

            return response()->json([
                'token_type' => $dpopJkt ? 'DPoP' : 'Bearer',
                'access_token' => $accessToken,
                'refresh_token' => $newRefreshToken,
                'expires_in' => PhantomTokenService::ACCESS_TTL_SECONDS,
            ]);
        });
    }
}
