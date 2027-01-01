<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreatorMcpAuthCode extends Model
{
    protected $table = 'creator_mcp_auth_codes';

    protected $fillable = [
        'user_id',
        'client_id',
        'code_hash',
        'redirect_uri',
        'scope',
        'code_challenge',
        'code_challenge_method',
        'expires_at',
        'used_at',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'used_at'    => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isValid(): bool
    {
        return $this->used_at === null && $this->expires_at && $this->expires_at->isFuture();
    }
}
