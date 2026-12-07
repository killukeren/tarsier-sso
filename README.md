# TarsierSSO Laravel Package

Zero-Trust OAuth 2.1 & OIDC SSO package for Laravel (DPoP, PAR + PKCE S256, Phantom Token Pattern, Rotating Refresh Tokens, Pairwise ID, and FIDO2 Passkey).

## Installation

```bash
composer require faizdevs/tarsier-sso
php artisan tarsier:install
```

## Create an OAuth Client

Interactive mode:

```bash
php artisan tarsier:client
```

Non-interactive mode:

```bash
php artisan tarsier:client \
  --name="App B" \
  --id="app-b" \
  --redirect="http://localhost:3000/callback" \
  --sector="localhost"
```
