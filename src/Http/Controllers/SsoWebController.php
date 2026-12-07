<?php

namespace TarsierSso\Http\Controllers;

use Illuminate\Routing\Controller;
use TarsierSso\Models\SsoAuthorizationCode;
use TarsierSso\Models\SsoParRequest;
use TarsierSso\Models\SsoSession;
use TarsierSso\Services\AdaptiveRiskService;
use TarsierSso\Services\PhantomTokenService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SsoWebController extends Controller
{
    public function __construct(
        private readonly AdaptiveRiskService $riskService,
        private readonly PhantomTokenService $phantomTokens,
    ) {}

    public function showLogin(Request $request)
    {
        if ($this->resolveActiveSession($request)) {
            return redirect('/sessions');
        }

        return view('tarsier::login');
    }

    public function login(Request $request): RedirectResponse
    {
        if ($this->resolveActiveSession($request)) {
            return redirect('/sessions');
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Invalid credentials.']);
        }

        $request->session()->regenerate();
        $user = Auth::user();

        $fingerprint = hash('sha256', ($request->userAgent() ?? '').'|'.$request->ip());
        $riskScore = $this->riskService->evaluateLogin($user->id, $request, $fingerprint);

        $ssoSession = SsoSession::create([
            'user_id' => $user->id,
            'device_fingerprint' => $fingerprint,
            'user_agent' => $request->userAgent(),
            'ip_address' => (string) $request->ip(),
            'risk_score' => $riskScore,
            'last_active_at' => now(),
            'expires_at' => now()->addHours(12),
        ]);

        $request->session()->put('sso_session_id', $ssoSession->id);
        $this->riskService->log('login_success', $request, $user->id, $ssoSession->id, riskScore: $riskScore);

        return redirect()->intended('/sessions');
    }

    public function authorize(Request $request): RedirectResponse
    {
        $clientId = (string) $request->query('client_id', '');
        $requestUri = (string) $request->query('request_uri', '');

        return DB::transaction(function () use ($request, $clientId, $requestUri): RedirectResponse {
            $par = SsoParRequest::where('request_uri', $requestUri)
                ->where('client_id', $clientId)
                ->lockForUpdate()
                ->first();

            if (! $par || ! $par->isValid()) {
                abort(400, 'Invalid or expired PAR request_uri.');
            }

            $ssoSession = $this->resolveActiveSession($request);

            if (! $ssoSession) {
                return redirect()->guest('/login');
            }

            $consumed = SsoParRequest::where('request_uri', $requestUri)
                ->whereNull('consumed_at')
                ->update(['consumed_at' => now()]);

            if ($consumed !== 1) {
                abort(400, 'PAR request_uri already consumed.');
            }

            $plainCode = Str::random(64);
            SsoAuthorizationCode::create([
                'code_hash' => hash('sha256', $plainCode),
                'client_id' => $par->client_id,
                'user_id' => Auth::id(),
                'session_id' => $ssoSession->id,
                'redirect_uri' => $par->redirect_uri,
                'scope' => $par->scope,
                'code_challenge' => $par->code_challenge,
                'code_challenge_method' => $par->code_challenge_method,
                'dpop_jkt' => $par->dpop_jkt,
                'expires_at' => now()->addSeconds(60),
            ]);

            $query = http_build_query(array_filter([
                'code' => $plainCode,
                'state' => $par->state,
            ]));

            return redirect()->away($par->redirect_uri.'?'.$query);
        });
    }

    public function sessions(Request $request)
    {
        if (! $this->resolveActiveSession($request)) {
            return redirect('/login');
        }

        $sessions = SsoSession::where('user_id', Auth::id())
            ->orderByDesc('last_active_at')
            ->get();

        return view('tarsier::sessions', ['sessions' => $sessions]);
    }

    public function revokeAll(Request $request): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect('/login');
        }

        $count = $this->phantomTokens->revokeAllUserSessions((int) Auth::id());
        $this->riskService->log('user_revoked_all_sessions', $request, Auth::id(), metadata: ['count' => $count]);

        $this->expireBrowserSession($request);

        return redirect('/login')->with('status', "Revoked {$count} active SSO sessions.");
    }

    private function resolveActiveSession(Request $request): ?SsoSession
    {
        if (! Auth::check()) {
            return null;
        }

        $ssoSessionId = $request->session()->get('sso_session_id');
        $ssoSession = $ssoSessionId ? SsoSession::find($ssoSessionId) : null;

        if (! $ssoSession || ! $ssoSession->isActive()) {
            $this->expireBrowserSession($request);

            return null;
        }

        $idleMinutes = (int) config('tarsier.idle_timeout_minutes', 15);
        if ($idleMinutes > 0 && $ssoSession->last_active_at && $ssoSession->last_active_at->copy()->addMinutes($idleMinutes)->isPast()) {
            $this->phantomTokens->revokeSession($ssoSession);
            $this->riskService->log('session_idle_expired', $request, $ssoSession->user_id, $ssoSession->id);
            $this->expireBrowserSession($request);
            $request->session()->flash('status', 'Sesi berakhir otomatis karena tidak ada aktivitas.');

            return null;
        }

        $ssoSession->update(['last_active_at' => now()]);

        return $ssoSession;
    }

    private function expireBrowserSession(Request $request): void
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }
}
