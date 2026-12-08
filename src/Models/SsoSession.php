<?php

namespace TarsierSso\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SsoSession extends Model
{
    use HasUuids;

    protected $fillable = [
        'user_id',
        'device_fingerprint',
        'user_agent',
        'ip_address',
        'risk_score',
        'last_active_at',
        'expires_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'risk_score' => 'integer',
            'last_active_at' => 'datetime',
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('tarsier.user_model', User::class));
    }

    public function isActive(): bool
    {
        return $this->revoked_at === null && $this->expires_at->isFuture();
    }
}
