<?php

use App\Models\User;
use TarsierSso\Models\SsoClient;

return [
    'user_model' => env('TARSIER_USER_MODEL', User::class),

    'client_model' => env('TARSIER_CLIENT_MODEL', SsoClient::class),

    'access_token_ttl' => (int) env('TARSIER_ACCESS_TTL', 300),

    'refresh_token_ttl_days' => (int) env('TARSIER_REFRESH_TTL_DAYS', 14),

    'internal_jwt_ttl' => (int) env('TARSIER_INTERNAL_JWT_TTL', 60),

    'session_ttl_hours' => (int) env('TARSIER_SESSION_TTL_HOURS', 12),

    'idle_timeout_minutes' => (int) env('TARSIER_IDLE_TIMEOUT_MINUTES', 15),

    'routes' => [
        'enabled' => env('TARSIER_ROUTES_ENABLED', true),
        'prefix' => env('TARSIER_API_PREFIX', 'api/oauth'),
    ],
];
