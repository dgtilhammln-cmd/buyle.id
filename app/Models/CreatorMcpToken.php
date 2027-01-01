<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorMcpToken extends Model
{
    protected $table = 'creator_mcp_tokens';

    protected $fillable = [
        'user_id',
        'client_id',
        'name',
        'token_hash',
        'refresh_token_hash',
        'scopes',
        'tool_calls_count',
        'last_used_at',
        'last_ip',
        'expires_at',
        'revoked_at',
    ];

    protected $casts = [
        'scopes'           => 'array',
        'tool_calls_count' => 'integer',
        'last_used_at'     => 'datetime',
        'expires_at'       => 'datetime',
        'revoked_at'       => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isActive(): bool
    {
        if ($this->revoked_at !== null) {
            return false;
        }
        if ($this->expires_at !== null && $this->expires_at->isPast()) {
            return false;
        }

        return true;
    }

    /**
     * Find an active token by plain Bearer string.
     */
    public static function findActiveByPlain(string $plainToken): ?self
    {
        $plainToken = trim($plainToken);
        if ($plainToken === '') {
            return null;
        }

        $token = static::with('user')
            ->where('token_hash', hash('sha256', $plainToken))
            ->whereNull('revoked_at')
            ->first();

        if (!$token || !$token->isActive()) {
            return null;
        }

        return $token;
    }
}
