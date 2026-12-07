<?php

namespace TarsierSso\Models;

use Illuminate\Database\Eloquent\Model;

class SsoParRequest extends Model
{
    protected $primaryKey = 'request_uri';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'request_uri',
        'client_id',
        'redirect_uri',
        'scope',
        'state',
        'code_challenge',
        'code_challenge_method',
        'dpop_jkt',
        'expires_at',
        'consumed_at',
    ];

    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'consumed_at' => 'datetime',
        ];
    }

    public function isValid(): bool
    {
        return $this->consumed_at === null && $this->expires_at->isFuture();
    }
}
