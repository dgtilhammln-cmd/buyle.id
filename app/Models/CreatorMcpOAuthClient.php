<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatorMcpOAuthClient extends Model
{
    protected $table = 'creator_mcp_oauth_clients';

    protected $fillable = [
        'client_id',
        'client_name',
        'redirect_uris',
        'is_public',
        'client_secret_hash',
    ];

    protected $casts = [
        'redirect_uris' => 'array',
        'is_public'     => 'boolean',
    ];

    /**
     * Check whether a supplied redirect_uri matches any registered URI cleanly.
     */
    public function allowsRedirectUri(string $uri): bool
    {
        $uri = trim($uri);
        if ($uri === '') {
            return false;
        }

        $registered = $this->redirect_uris ?? [];
        foreach ($registered as $allowed) {
            if ($uri === $allowed) {
                return true;
            }
            // RFC 8252: allow loopback ephemeral ports when host & path match
            if (self::matchesLoopbackRedirect($uri, (string) $allowed)) {
                return true;
            }
        }

        return false;
    }

    private static function matchesLoopbackRedirect(string $uri, string $allowed): bool
    {
        $p1 = parse_url($uri);
        $p2 = parse_url($allowed);
        if (!$p1 || !$p2) {
            return false;
        }
        $loopback = ['127.0.0.1', 'localhost', '[::1]'];
        $h1 = strtolower($p1['host'] ?? '');
        $h2 = strtolower($p2['host'] ?? '');

        return in_array($h1, $loopback, true)
            && $h1 === $h2
            && ($p1['scheme'] ?? '') === ($p2['scheme'] ?? '')
            && ($p1['path'] ?? '') === ($p2['path'] ?? '');
    }
}
