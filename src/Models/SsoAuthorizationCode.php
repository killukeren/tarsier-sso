<?php

namespace TarsierSso\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoAuthorizationCode extends Model
{
    protected $primaryKey = 'code_hash';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'code_hash',
        'client_id',
        'user_id',
        'session_id',
        'redirect_uri',
        'scope',
        'code_challenge',
        'code_challenge_method',
        'dpop_jkt',
        'expires_at',
        'used_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'used_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('tarsier.user_model', User::class));
    }

    public function isValid(): bool
    {
        return $this->used_at === null && $this->expires_at->isFuture();
    }
}
