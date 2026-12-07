<?php

namespace TarsierSso\Models;

use Illuminate\Database\Eloquent\Model;

class SsoAuditLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'session_id',
        'client_id',
        'event',
        'risk_score',
        'ip_address',
        'user_agent',
        'metadata',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'risk_score' => 'integer',
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }
}
