# TarsierSSO

Zero-Trust OAuth 2.1 & OIDC Single Sign-On package for Laravel. Designed to eliminate classic Bearer Token risks with **Sender-Constrained Tokens (DPoP)**, **PAR + PKCE S256**, **Phantom Tokens**, **Rotating Refresh Tokens**, **Pairwise Pseudonymous IDs (PPID)**, **FIDO2 Passkeys**, and **Database Row-Level Locking**.

[![Packagist Version](https://img.shields.io/packagist/v/faizdevs/tarsier-sso)](https://packagist.org/packages/faizdevs/tarsier-sso)
[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE)

## Features

- **Sender-Constrained (DPoP)** — Tokens are cryptographically bound to the client device's EC P-256 / RS256 public key (`htm`, `htu`, `ath`, and anti-replay `jti` validation).
- **PAR + PKCE (S256)** — Authorization parameters are pushed via `POST /api/oauth/par` before browser redirect, keeping URLs clean and tamper-proof.
- **Phantom Token Pattern** — Clients hold opaque tokens (`sso_at_...`), while API Gateways exchange them for 60-second internal JWTs via `/api/oauth/introspect`.
- **Refresh Rotation & Reuse Detection** — Every refresh rotates the token family; reusing an old refresh token immediately revokes the entire session family.
- **Pairwise Pseudonymous ID (PPID)** — User `sub` identifiers are isolated per `sector_identifier` to prevent cross-application tracking.
- **Anti-Race Condition** — Authorization code exchange, PAR consumption, and refresh rotation are wrapped in `DB::transaction()` + `lockForUpdate()`.
- **FIDO2 / WebAuthn Passkeys & Idle Auto-Logout** — Passwordless biometric login and configurable idle session timeout (`TARSIER_IDLE_TIMEOUT_MINUTES`).

## Architecture & Flow

```mermaid
flowchart TD
    A["Client App A (EC P-256 + PKCE)"] -->|"1. POST /api/oauth/par + DPoP"| B["TarsierSSO PAR Vault"]
    B -->|"2. request_uri (180s TTL)"| A
    A -->|"3. GET /oauth/authorize"| C{"Active SSO Session?"}
    C -->|"No"| D["/login (Email or FIDO2 Passkey)"]
    D -->|"Create SsoSession Cookie"| E["DB::transaction + lockForUpdate"]
    C -->|"Yes (Silent SSO)"| E
    E -->|"4. Redirect ?code=..."| A
    A -->|"5. POST /api/oauth/token + DPoP + code_verifier"| F["Opaque sso_at_... + Rotating sso_rt_..."]
    F -->|"6. Authorization: DPoP sso_at_..."| G["API Gateway"]
    G -->|"7. POST /api/oauth/introspect"| H["60s Internal JWT + Pairwise sub (PPID)"]
    H -->|"8. Forward Verified Request"| I["Internal Microservices"]
```

## Requirements

- PHP `^8.3`
- Laravel `^12.0 | ^13.0`
- MySQL `8.0+` / PostgreSQL / SQLite (MySQL InnoDB or PostgreSQL recommended for production row-level locking)
- Redis (`CACHE_STORE=redis` recommended for instant token revocation)
- HTTPS (required in production for FIDO2 / WebAuthn Passkeys)

## Installation

Install the package via Composer:

```bash
composer require faizdevs/tarsier-sso
```

Run the installer to publish `config/tarsier.php`, UI assets, idle-timeout settings, and run the 7 SSO migrations:

```bash
php artisan tarsier:install
```

Create your first SSO user:

```bash
php artisan tarsier:user
```

## Registering Client Applications

Register an OAuth 2.1 client using the interactive CLI:

```bash
php artisan tarsier:client
```

### Multiple Applications (`app-a`, `app-b`, `app-c`)

Run `php artisan tarsier:client` **once per application** so each app gets its own `client_id` and isolated `sector_identifier` (Pairwise ID):

```bash
php artisan tarsier:client \
  --name="App A" \
  --id="app-a" \
  --redirect="https://app-a.test/sso/callback,http://localhost:8001/sso/callback" \
  --sector="app-a.test"

php artisan tarsier:client \
  --name="App B" \
  --id="app-b" \
  --redirect="https://app-b.test/sso/callback,http://localhost:8002/sso/callback" \
  --sector="app-b.test"
```

> **Multiple Redirect URIs**: Separate multiple callback URLs with a comma (`,`) in `--redirect` when a single application has multiple environments (e.g. local and production).

In each client project's `.env`, configure the single active environment URL:

```env
TARSIER_SSO_URL=https://sso.yourdomain.com
TARSIER_CLIENT_ID=app-b
TARSIER_REDIRECT_URI=https://app-b.test/sso/callback
```

## API Endpoints

| Method | Endpoint | Purpose | Security |
| :--- | :--- | :--- | :--- |
| `POST` | `/api/oauth/par` | Pushed Authorization Request (RFC 9126) | `DPoP` Header |
| `GET` | `/oauth/authorize` | Consent & Silent SSO (`request_uri`, 180s TTL) | SSO Session Cookie |
| `POST` | `/api/oauth/token` | Exchange `code` or `refresh_token` | `DPoP` + PKCE Verifier |
| `POST` | `/api/oauth/introspect` | Exchange opaque token for 60s internal JWT | Resource Server |
| `GET` | `/api/oauth/userinfo` | Fetch user profile with Pairwise ID (`sub`) | `Authorization: DPoP` + `ath` |
| `POST` | `/api/oauth/revoke` | Instant session & token family revocation | Token |

## Configuration

Published at `config/tarsier.php`:

```env
TARSIER_ACCESS_TTL=300
TARSIER_REFRESH_TTL_DAYS=14
TARSIER_INTERNAL_JWT_TTL=60
TARSIER_SESSION_TTL_HOURS=12
TARSIER_IDLE_TIMEOUT_MINUTES=15
```

Set `TARSIER_IDLE_TIMEOUT_MINUTES=0` to disable idle auto-logout.

## Links

- **Packagist**: [packagist.org/packages/faizdevs/tarsier-sso](https://packagist.org/packages/faizdevs/tarsier-sso)
- **GitHub**: [github.com/killukeren/tarsier-sso](https://github.com/killukeren/tarsier-sso)

## License

MIT
