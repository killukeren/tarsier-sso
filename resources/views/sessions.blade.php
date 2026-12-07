<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>TarsierSSO — Active Sessions</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #0a0a0a; color: #fafafa; padding: 2rem; max-width: 760px; margin: 0 auto; }
        .session { background: #121212; border: 1px solid #262626; padding: 1rem; border-radius: 10px; margin-bottom: .75rem; display: flex; justify-content: space-between; align-items: center; }
        .badge { padding: .25rem .6rem; border-radius: 999px; font-size: .75rem; font-weight: 600; }
        .active { background: #065f46; color: #6ee7b7; }
        .revoked { background: #7f1d1d; color: #fca5a5; }
        .btn { padding: .6rem 1rem; border: 0; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: .85rem; text-decoration: none; }
        .btn-danger { background: #ef4444; color: white; }
        .btn-primary { background: #fafafa; color: #171717; }
        .btn-secondary { background: #262626; color: #fafafa; }
        #passkey-msg { margin-bottom: 1rem; font-size: .85rem; color: #a3a3a3; }
    </style>
</head>
<body>
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem; margin-bottom:1.5rem;">
    <div>
        <h2 style="margin:0">Active SSO Sessions</h2>
        <div style="font-size:.82rem; color:#a3a3a3; margin-top:.25rem;">Kelola sesi perangkat & daftarkan Passkey (FIDO2)</div>
    </div>
    <div style="display:flex; gap:.5rem; flex-wrap:wrap;">
        <a href="{{ url('/') }}" class="btn btn-secondary">Portal</a>
        <button id="register-passkey-btn" type="button" class="btn btn-primary">Register Passkey</button>
        <form method="POST" action="{{ route('sso.sessions.revoke-all') }}" style="margin:0;">
            @csrf
            <button type="submit" class="btn btn-danger">Logout All Devices</button>
        </form>
    </div>
</div>

<div id="passkey-msg"></div>

@foreach ($sessions as $session)
    <div class="session">
        <div>
            <div><strong>IP:</strong> {{ $session->ip_address }} | <strong>Risk:</strong> {{ $session->risk_score }}/100</div>
            <div style="font-size:.8rem; color:#a3a3a3;">{{ $session->user_agent }}</div>
        </div>
        <span class="badge {{ $session->isActive() ? 'active' : 'revoked' }}">
            {{ $session->isActive() ? 'Active' : 'Revoked' }}
        </span>
    </div>
@endforeach

<script>
const b64uToBuf = (b64u) => {
    const pad = b64u.length % 4 === 0 ? '' : '='.repeat(4 - (b64u.length % 4));
    const raw = atob(b64u.replace(/-/g, '+').replace(/_/g, '/') + pad);
    const bytes = new Uint8Array(raw.length);
    for (let i = 0; i < raw.length; i++) bytes[i] = raw.charCodeAt(i);
    return bytes.buffer;
};
const bufToB64u = (buf) => btoa(String.fromCharCode(...new Uint8Array(buf)))
    .replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');

document.getElementById('register-passkey-btn').addEventListener('click', async () => {
    const msg = document.getElementById('passkey-msg');
    const csrf = document.querySelector('meta[name="csrf-token"]').content;

    if (window.location.hostname === '127.0.0.1') {
        msg.style.color = '#fbbf24';
        msg.innerHTML = 'WebAuthn / Passkey tidak bisa berjalan di IP 127.0.0.1. <a href="' + window.location.href.replace('127.0.0.1', 'localhost') + '" style="color:#60a5fa; text-decoration:underline;">Klik di sini untuk buka via localhost:8090</a> lalu login ulang.';
        return;
    }

    if (!window.isSecureContext) {
        msg.style.color = '#fbbf24';
        msg.textContent = 'WebAuthn membutuhkan origin aman (http://localhost:8090 atau HTTPS).';
        return;
    }

    if (!window.PublicKeyCredential || !navigator.credentials) {
        msg.textContent = 'Browser ini tidak mendukung WebAuthn / Passkey.';
        return;
    }

    try {
        msg.textContent = 'Meminta opsi registrasi Passkey...';
        const optRes = await fetch('/webauthn/register/options', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
        });
        if (!optRes.ok) {
            msg.style.color = '#f87171';
            msg.textContent = 'Gagal meminta opsi registrasi Passkey (pastikan sesi login masih aktif).';
            return;
        }
        const opt = await optRes.json();

        const cred = await navigator.credentials.create({
            publicKey: {
                challenge: b64uToBuf(opt.challenge),
                rp: opt.rp,
                user: { ...opt.user, id: b64uToBuf(opt.user.id) },
                pubKeyCredParams: opt.pubKeyCredParams,
                timeout: opt.timeout,
                attestation: opt.attestation,
                authenticatorSelection: opt.authenticatorSelection,
            },
        });

        const spki = cred.response.getPublicKey ? cred.response.getPublicKey() : null;
        if (!spki) {
            msg.textContent = 'Browser tidak mengembalikan public key SPKI.';
            return;
        }

        const verifyRes = await fetch('/webauthn/register/verify', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
            body: JSON.stringify({
                credential_id: cred.id,
                clientDataJSON: bufToB64u(cred.response.clientDataJSON),
                publicKeySpki: bufToB64u(spki),
                device_name: navigator.platform || 'Device Passkey',
            }),
        });

        if (verifyRes.ok) {
            msg.style.color = '#34d399';
            msg.textContent = 'Passkey berhasil didaftarkan! Sekarang kamu bisa login lewat tombol "Continue with Passkey (FIDO2)".';
        } else {
            msg.style.color = '#f87171';
            msg.textContent = 'Gagal menyimpan Passkey.';
        }
    } catch (e) {
        msg.style.color = '#f87171';
        if (e && e.name === 'NotAllowedError') {
            msg.textContent = 'Registrasi Passkey dibatalkan, timeout, atau diblokir browser. Pastikan membuka http://localhost:8090/sessions langsung di Chrome/Edge (bukan embedded webview/iframe) dan Windows Hello / PIN aktif.';
        } else {
            msg.textContent = e.message || 'Registrasi Passkey dibatalkan.';
        }
    }
});
</script>
</body>
</html>
