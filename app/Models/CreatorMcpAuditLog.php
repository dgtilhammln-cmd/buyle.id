<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorMcpAuditLog extends Model
{
    protected $table = 'creator_mcp_audit_logs';

    protected $fillable = [
        'user_id',
        'token_id',
        'client_id',
        'client_name',
        'event_type',
        'tool_name',
        'status',
        'resource_type',
        'resource_id',
        'summary',
        'ip_address',
        'duration_ms',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'token_id' => 'integer',
        'resource_id' => 'integer',
        'duration_ms' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function token(): BelongsTo
    {
        return $this->belongsTo(CreatorMcpToken::class, 'token_id');
    }

    public static function record(array $attributes): void
    {
        try {
            if (isset($attributes['summary'])) {
                $attributes['summary'] = mb_substr((string) $attributes['summary'], 0, 295);
            }
            static::create($attributes);
        } catch (\Throwable $e) {
            // Audit logging must never disrupt active MCP/OAuth requests
        }
    }
}
