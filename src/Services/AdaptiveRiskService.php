<?php

namespace TarsierSso\Services;

use TarsierSso\Models\SsoAuditLog;
use TarsierSso\Models\SsoSession;
use Illuminate\Http\Request;

class AdaptiveRiskService
{
    public const STEP_UP_THRESHOLD = 60;

    public function evaluateLogin(int $userId, Request $request, string $deviceFingerprint): int
    {
        $score = 0;
        $ip = (string) $request->ip();
        $ua = (string) $request->userAgent();

        if ($ua === '') {
            $score += 20;
        }

        $knownDevice = SsoSession::where('user_id', $userId)
            ->where('device_fingerprint', $deviceFingerprint)
            ->exists();

        if (! $knownDevice) {
            $score += 25;
        }

        $recentFailures = SsoAuditLog::where('user_id', $userId)
            ->where('event', 'login_failed')
            ->where('created_at', '>=', now()->subMinutes(15))
            ->count();

        if ($recentFailures >= 3) {
            $score += 35;
        }

        return min(100, $score);
    }

    public function evaluateSessionContinuity(SsoSession $session, Request $request): int
    {
        $score = $session->risk_score;

        if ($session->ip_address !== $request->ip()) {
            $score += 30;
        }

        if ($session->user_agent !== $request->userAgent()) {
            $score += 35;
        }

        return min(100, $score);
    }

    public function log(
        string $event,
        Request $request,
        ?int $userId = null,
        ?string $sessionId = null,
        ?string $clientId = null,
        int $riskScore = 0,
        array $metadata = [],
    ): void {
        SsoAuditLog::create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'client_id' => $clientId,
            'event' => $event,
            'risk_score' => $riskScore,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
