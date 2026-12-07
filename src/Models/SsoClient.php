<?php

namespace TarsierSso\Models;

use Illuminate\Database\Eloquent\Model;

class SsoClient extends Model
{
    protected $fillable = [
        'name',
        'client_id',
        'client_secret_hash',
        'redirect_uris',
        'sector_identifier',
        'require_dpop',
        'require_pkce',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'redirect_uris' => 'array',
            'require_dpop' => 'boolean',
            'require_pkce' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function hasRedirectUri(string $uri): bool
    {
        return in_array($uri, $this->redirect_uris ?? [], true);
    }
}
