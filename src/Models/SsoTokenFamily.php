<?php

namespace TarsierSso\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoTokenFamily extends Model
{
    use HasUuids;

    protected $fillable = [
        'session_id',
        'client_id',
        'user_id',
        'dpop_jkt',
        'current_refresh_hash',
        'previous_refresh_hash',
        'generation',
        'expires_at',
        'compromised_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'generation' => 'integer',
            'expires_at' => 'datetime',
            'compromised_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('tarsier.user_model', User::class));
    }

    public function isUsable(): bool
    {
        return $this->revoked_at === null
            && $this->compromised_at === null
            && $this->expires_at->isFuture();
    }
}
