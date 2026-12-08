<?php

namespace TarsierSso\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;
use TarsierSso\Models\SsoSession;
use TarsierSso\Models\WebauthnCredential;
use TarsierSso\Services\AdaptiveRiskService;

class PasskeyController extends Controller
{
    public function __construct(
        private readonly AdaptiveRiskService $riskService,
    ) {}

    public function registerOptions(Request $request): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json(['error' => 'unauthenticated'], 401);
        }

        $user = Auth::user();
        $challenge = random_bytes(32);
        $challengeB64 = $this->b64uEncode($challenge);

        $request->session()->put('webauthn_register_challenge', $challengeB64);

        return response()->json([
            'challenge' => $challengeB64,
            'rp' => [
                'name' => 'TarsierSSO',
                'id' => $request->getHost(),
            ],
            'user' => [
                'id' => $this->b64uEncode((string) $user->id),
                'name' => $user->email,
                'displayName' => $user->name,
            ],
            'pubKeyCredParams' => [
                ['type' => 'public-key', 'alg' => -7],
                ['type' => 'public-key', 'alg' => -257],
            ],
            'timeout' => 120000,
            'attestation' => 'none',
            'authenticatorSelection' => [
                'residentKey' => 'preferred',
                'userVerification' => 'preferred',
            ],
        ]);
    }

    public function registerVerify(Request $request): JsonResponse
    {
        if (! Auth::check()) {
            return response()->json(['error' => 'unauthenticated'], 401);
        }

        $validated = $request->validate([
            'credential_id' => ['required', 'string', 'max:512'],
            'clientDataJSON' => ['required', 'string'],
            'publicKeySpki' => ['required', 'string'],
            'device_name' => ['sometimes', 'string', 'max:100'],
        ]);

        $expectedChallenge = (string) $request->session()->pull('webauthn_register_challenge', '');
        $clientDataRaw = $this->b64uDecode($validated['clientDataJSON']);
        $clientData = json_decode($clientDataRaw, true);

        if (! is_array($clientData)
            || ($clientData['type'] ?? '') !== 'webauthn.create'
            || ! hash_equals($expectedChallenge, (string) ($clientData['challenge'] ?? ''))
        ) {
            return response()->json(['error' => 'invalid_challenge'], 400);
        }

        $spkiDer = $this->b64uDecode($validated['publicKeySpki']);
        $pem = "-----BEGIN PUBLIC KEY-----\n".chunk_split(base64_encode($spkiDer), 64, "\n")."-----END PUBLIC KEY-----\n";

        if (openssl_pkey_get_public($pem) === false) {
            return response()->json(['error' => 'invalid_public_key'], 400);
        }

        WebauthnCredential::updateOrCreate(
            ['credential_id' => $validated['credential_id']],
            [
                'user_id' => Auth::id(),
                'public_key_pem' => $pem,
                'sign_count' => 0,
                'device_name' => $validated['device_name'] ?? 'Device Passkey',
            ]
        );

        $this->riskService->log('passkey_registered', $request, Auth::id());

        return response()->json(['registered' => true]);
    }

    public function loginOptions(Request $request): JsonResponse
    {
        $challengeB64 = $this->b64uEncode(random_bytes(32));
        $request->session()->put('webauthn_login_challenge', $challengeB64);

        $allowCredentials = [];
        $email = trim((string) $request->input('email', ''));
        $userModel = config('tarsier.user_model', User::class);
        if ($email !== '' && ($user = $userModel::where('email', $email)->first())) {
            $allowCredentials = WebauthnCredential::where('user_id', $user->id)
                ->pluck('credential_id')
                ->map(fn (string $id) => ['type' => 'public-key', 'id' => $id])
                ->values()
                ->all();
        }

        return response()->json([
            'challenge' => $challengeB64,
            'rpId' => $request->getHost(),
            'timeout' => 120000,
            'userVerification' => 'preferred',
            'allowCredentials' => $allowCredentials,
            'hasAnyCredentials' => WebauthnCredential::exists(),
        ]);
    }

    public function loginVerify(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'credential_id' => ['required', 'string'],
            'clientDataJSON' => ['required', 'string'],
            'authenticatorData' => ['required', 'string'],
            'signature' => ['required', 'string'],
        ]);

        $expectedChallenge = (string) $request->session()->pull('webauthn_login_challenge', '');
        $clientDataRaw = $this->b64uDecode($validated['clientDataJSON']);
        $clientData = json_decode($clientDataRaw, true);

        if (! is_array($clientData)
            || ($clientData['type'] ?? '') !== 'webauthn.get'
            || $expectedChallenge === ''
            || ! hash_equals($expectedChallenge, (string) ($clientData['challenge'] ?? ''))
        ) {
            return response()->json(['error' => 'invalid_challenge'], 400);
        }

        $authData = $this->b64uDecode($validated['authenticatorData']);
        if (strlen($authData) < 37) {
            return response()->json(['error' => 'invalid_authenticator_data'], 400);
        }

        $rpIdHash = substr($authData, 0, 32);
        if (! hash_equals(hash('sha256', $request->getHost(), true), $rpIdHash)) {
            return response()->json(['error' => 'rp_id_mismatch'], 400);
        }

        $flags = ord($authData[32]);
        if (($flags & 0x01) !== 0x01) {
            return response()->json(['error' => 'user_not_present'], 400);
        }

        $cred = WebauthnCredential::where('credential_id', $validated['credential_id'])->first();
        if (! $cred || ! $cred->user) {
            return response()->json(['error' => 'credential_not_found'], 404);
        }

        $signedData = $authData.hash('sha256', $clientDataRaw, true);
        $sigRaw = $this->b64uDecode($validated['signature']);

        if (openssl_verify($signedData, $sigRaw, $cred->public_key_pem, OPENSSL_ALGO_SHA256) !== 1) {
            $this->riskService->log('passkey_login_failed', $request, $cred->user_id, riskScore: 40);

            return response()->json(['error' => 'invalid_signature'], 401);
        }

        $signCount = unpack('N', substr($authData, 33, 4))[1];
        $cred->update(['sign_count' => $signCount]);

        Auth::login($cred->user);
        $request->session()->regenerate();

        $fingerprint = hash('sha256', ($request->userAgent() ?? '').'|'.$request->ip());
        $riskScore = $this->riskService->evaluateLogin($cred->user_id, $request, $fingerprint);

        $ssoSession = SsoSession::create([
            'user_id' => $cred->user_id,
            'device_fingerprint' => $fingerprint,
            'user_agent' => $request->userAgent(),
            'ip_address' => (string) $request->ip(),
            'risk_score' => $riskScore,
            'last_active_at' => now(),
            'expires_at' => now()->addHours(12),
        ]);

        $request->session()->put('sso_session_id', $ssoSession->id);
        $this->riskService->log('passkey_login_success', $request, $cred->user_id, $ssoSession->id, riskScore: $riskScore);

        return response()->json([
            'authenticated' => true,
            'redirect' => redirect()->intended('/sessions')->getTargetUrl(),
        ]);
    }

    private function b64uEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function b64uDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder !== 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return (string) base64_decode(strtr($data, '-_', '+/'), true);
    }
}
