<?php

namespace TarsierSso\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WebauthnCredential extends Model
{
    protected $fillable = [
        'user_id',
        'credential_id',
        'public_key_pem',
        'sign_count',
        'device_name',
    ];

    protected function casts(): array
    {
        return [
            'sign_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(config('tarsier.user_model', User::class));
    }
}
