<?php

namespace App\Http\Controllers;

use App\Models\CreatorMcpAuthCode;
use App\Models\CreatorMcpOAuthClient;
use App\Models\CreatorMcpToken;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class McpOAuthController extends Controller
{
    public const DEFAULT_SCOPES = [
        'creator:read',
        'creator:products',
        'creator:analytics',
        'creator:settings',
    ];

    /**
     * RFC 9728 Protected Resource Metadata.
     */
    public function protectedResourceMetadata(): JsonResponse
    {
        return response()->json([
            'resource' => url('/mcp'),
            'authorization_servers' => [rtrim(url('/'), '/')],
            'scopes_supported' => self::DEFAULT_SCOPES,
            'bearer_methods_supported' => ['header'],
            'resource_documentation' => url('/mcp'),
        ])->withHeaders($this->corsHeaders());
    }

    /**
     * RFC 8414 Authorization Server Metadata.
     */
    public function authorizationServerMetadata(): JsonResponse
    {
        $issuer = rtrim(url('/'), '/');

        return response()->json([
            'issuer' => $issuer,
            'authorization_endpoint' => url('/mcp/oauth/authorize'),
            'token_endpoint' => url('/mcp/oauth/token'),
            'registration_endpoint' => url('/mcp/oauth/register'),
            'scopes_supported' => self::DEFAULT_SCOPES,
            'response_types_supported' => ['code'],
            'grant_types_supported' => ['authorization_code', 'refresh_token'],
            'token_endpoint_auth_methods_supported' => ['none', 'client_secret_post', 'client_secret_basic'],
            'code_challenge_methods_supported' => ['S256'],
            'service_documentation' => url('/mcp'),
        ])->withHeaders($this->corsHeaders());
    }

    /**
     * RFC 7591 Dynamic Client Registration (dipanggil otomatis oleh Gemini/Claude/ChatGPT/MCP client).
     */
    public function registerClient(Request $request): JsonResponse
    {
        $body = $request->all();
        if (empty($body) && $request->getContent() !== '') {
            $decoded = json_decode((string) $request->getContent(), true);
            if (is_array($decoded)) {
                $body = $decoded;
            }
        }

        $redirectUris = $body['redirect_uris'] ?? $request->input('redirect_uris');
        if (!is_array($redirectUris) || empty($redirectUris)) {
            return response()->json([
                'error' => 'invalid_redirect_uri',
                'error_description' => 'redirect_uris wajib berupa array URL HTTPS atau localhost callback.',
            ], 400, $this->corsHeaders());
        }

        $cleanUris = [];
        foreach ($redirectUris as $uri) {
            if (!is_string($uri) || !$this->isSafeRedirectUri($uri)) {
                return response()->json([
                    'error' => 'invalid_redirect_uri',
                    'error_description' => 'Setiap redirect_uri wajib menggunakan HTTPS atau localhost/127.0.0.1 callback.',
                ], 400, $this->corsHeaders());
            }
            $cleanUris[] = trim($uri);
        }

        $clientName = trim(strip_tags((string) ($body['client_name'] ?? $request->input('client_name', 'AI MCP Client'))));
        $clientName = Str::limit($clientName !== '' ? $clientName : 'AI MCP Client', 120, '');
        $authMethod = (string) ($body['token_endpoint_auth_method'] ?? $request->input('token_endpoint_auth_method', 'none'));
        $isPublic = $authMethod === 'none';

        $clientId = 'buyle_mcp_' . Str::random(24);
        $plainSecret = $isPublic ? null : ('bmsec_' . Str::random(40));

        CreatorMcpOAuthClient::create([
            'client_id' => $clientId,
            'client_name' => $clientName,
            'redirect_uris' => array_values(array_unique($cleanUris)),
            'is_public' => $isPublic,
            'client_secret_hash' => $plainSecret ? Hash::make($plainSecret) : null,
        ]);

        $payload = [
            'client_id' => $clientId,
            'client_name' => $clientName,
            'redirect_uris' => array_values(array_unique($cleanUris)),
            'token_endpoint_auth_method' => $isPublic ? 'none' : $authMethod,
            'grant_types' => ['authorization_code', 'refresh_token'],
            'response_types' => ['code'],
        ];

        if ($plainSecret !== null) {
            $payload['client_secret'] = $plainSecret;
        }

        return response()->json($payload, 201, $this->corsHeaders());
    }

    /**
     * Halaman Persetujuan OAuth (menggunakan login existing via redirect()->route('login')).
     */
    public function authorizeView(Request $request)
    {
        if (!Auth::check()) {
            session()->put('url.intended', $request->fullUrl());
            return redirect()->route('login');
        }

        $clientId = trim((string) $request->query('client_id', ''));
        $redirectUri = trim((string) $request->query('redirect_uri', ''));
        $responseType = trim((string) $request->query('response_type', 'code'));
        $state = (string) $request->query('state', '');
        $scope = trim((string) $request->query('scope', implode(' ', self::DEFAULT_SCOPES)));
        $codeChallenge = trim((string) $request->query('code_challenge', ''));
        $codeChallengeMethod = strtoupper(trim((string) $request->query('code_challenge_method', 'S256')));

        if ($responseType !== 'code') {
            return $this->renderOAuthError('response_type harus bernilai code.');
        }

        $client = CreatorMcpOAuthClient::where('client_id', $clientId)->first();
        if (!$client) {
            return $this->renderOAuthError('Klien AI (client_id) tidak terdaftar. Pastikan konektor mendukung Dynamic Client Registration.');
        }

        if (!$client->allowsRedirectUri($redirectUri)) {
            return $this->renderOAuthError('redirect_uri tidak cocok dengan daftar callback resmi klien AI ini.');
        }

        if ($codeChallenge !== '' && $codeChallengeMethod !== 'S256') {
            return $this->renderOAuthError('Metode PKCE hanya mendukung S256.');
        }

        $user = Auth::user();
        $tokens = CreatorMcpToken::where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->orderByDesc('id')
            ->get();

        return view('mcp.portal', [
            'mode' => 'oauth_consent',
            'user' => $user,
            'oauthClient' => $client,
            'oauthParams' => [
                'client_id' => $clientId,
                'redirect_uri' => $redirectUri,
                'state' => $state,
                'scope' => $scope ?: implode(' ', self::DEFAULT_SCOPES),
                'code_challenge' => $codeChallenge,
                'code_challenge_method' => $codeChallenge !== '' ? 'S256' : null,
            ],
            'tokens' => $tokens,
            'mcpEndpoint' => url('/mcp'),
        ]);
    }

    /**
     * Proses tombol Setujui / Tolak pada halaman persetujuan OAuth.
     */
    public function approveConsent(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'client_id' => 'required|string|max:80',
            'redirect_uri' => 'required|string|max:500',
            'state' => 'nullable|string|max:500',
            'scope' => 'nullable|string|max:255',
            'code_challenge' => 'nullable|string|max:255',
            'code_challenge_method' => 'nullable|string|max:16',
            'decision' => 'required|in:approve,deny',
        ]);

        $client = CreatorMcpOAuthClient::where('client_id', $data['client_id'])->first();
        if (!$client || !$client->allowsRedirectUri($data['redirect_uri'])) {
            return $this->renderOAuthError('Permintaan OAuth tidak valid atau redirect_uri tidak diizinkan.');
        }

        if ($data['decision'] === 'deny') {
            return redirect()->away($this->appendQuery($data['redirect_uri'], array_filter([
                'error' => 'access_denied',
                'error_description' => 'Kreator membatalkan otorisasi konektor AI.',
                'state' => $data['state'] ?? null,
            ])));
        }

        $plainCode = 'bmcode_' . Str::random(40);
        CreatorMcpAuthCode::create([
            'user_id' => $user->id,
            'client_id' => $client->client_id,
            'code_hash' => hash('sha256', $plainCode),
            'redirect_uri' => $data['redirect_uri'],
            'scope' => $data['scope'] ?: implode(' ', self::DEFAULT_SCOPES),
            'code_challenge' => $data['code_challenge'] ?: null,
            'code_challenge_method' => !empty($data['code_challenge']) ? 'S256' : null,
            'expires_at' => now()->addMinutes(5),
        ]);

        return redirect()->away($this->appendQuery($data['redirect_uri'], array_filter([
            'code' => $plainCode,
            'state' => $data['state'] ?? null,
        ])));
    }

    /**
     * Token Endpoint: tukar authorization_code / refresh_token dengan Bearer Access Token.
     */
    public function issueToken(Request $request): JsonResponse
    {
        $grantType = (string) $request->input('grant_type', '');
        [$clientId, $clientSecret] = $this->extractClientCredentials($request);

        if ($grantType === 'authorization_code') {
            return $this->handleAuthorizationCodeGrant($request, $clientId, $clientSecret);
        }

        if ($grantType === 'refresh_token') {
            return $this->handleRefreshTokenGrant($request, $clientId, $clientSecret);
        }

        return response()->json([
            'error' => 'unsupported_grant_type',
            'error_description' => 'Gunakan grant_type=authorization_code atau refresh_token.',
        ], 400, $this->corsHeaders());
    }

    /**
     * Buat Personal Bearer Token manual untuk kreator yang sedang login.
     */
    public function createPersonalToken(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $request->validate([
            'name' => 'required|string|max:80',
        ]);

        $plainToken = 'bmcp_' . Str::random(48);
        $plainRefresh = 'bmref_' . Str::random(48);

        CreatorMcpToken::create([
            'user_id' => $user->id,
            'client_id' => null,
            'name' => trim(strip_tags((string) $request->input('name'))),
            'token_hash' => hash('sha256', $plainToken),
            'refresh_token_hash' => hash('sha256', $plainRefresh),
            'scopes' => self::DEFAULT_SCOPES,
            'expires_at' => now()->addDays(90),
        ]);

        return redirect()
            ->route('mcp.endpoint')
            ->with('mcp_new_token', $plainToken)
            ->with('mcp_notice', 'Token konektor berhasil dibuat. Salin sekarang karena hanya ditampilkan sekali.');
    }

    /**
     * Cabut (revoke) koneksi/token milik kreator yang sedang login.
     */
    public function revokeToken(Request $request, int $id)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        CreatorMcpToken::where('id', $id)
            ->where('user_id', $user->id)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        return redirect()
            ->route('mcp.endpoint')
            ->with('mcp_notice', 'Koneksi AI berhasil dicabut.');
    }

    public function preflight(): JsonResponse
    {
        return response()->json(null, 204, $this->corsHeaders());
    }

    private function handleAuthorizationCodeGrant(Request $request, string $clientId, ?string $clientSecret): JsonResponse
    {
        $code = trim((string) $request->input('code', ''));
        $redirectUri = trim((string) $request->input('redirect_uri', ''));
        $codeVerifier = trim((string) $request->input('code_verifier', ''));

        if ($code === '' || $clientId === '') {
            return response()->json([
                'error' => 'invalid_request',
                'error_description' => 'code dan client_id wajib diisi.',
            ], 400, $this->corsHeaders());
        }

        $client = CreatorMcpOAuthClient::where('client_id', $clientId)->first();
        if (!$client || !$this->verifyClientSecret($client, $clientSecret)) {
            return response()->json([
                'error' => 'invalid_client',
                'error_description' => 'Kredensial client_id/client_secret tidak valid.',
            ], 401, $this->corsHeaders());
        }

        $authCode = CreatorMcpAuthCode::where('code_hash', hash('sha256', $code))
            ->where('client_id', $clientId)
            ->first();

        if (!$authCode || !$authCode->isValid()) {
            return response()->json([
                'error' => 'invalid_grant',
                'error_description' => 'Authorization code tidak valid, sudah dipakai, atau kedaluwarsa.',
            ], 400, $this->corsHeaders());
        }

        if ($redirectUri !== '' && $redirectUri !== $authCode->redirect_uri) {
            return response()->json([
                'error' => 'invalid_grant',
                'error_description' => 'redirect_uri tidak cocok dengan otorisasi awal.',
            ], 400, $this->corsHeaders());
        }

        if (!empty($authCode->code_challenge)) {
            if ($codeVerifier === '') {
                return response()->json([
                    'error' => 'invalid_grant',
                    'error_description' => 'code_verifier (PKCE) wajib disertakan.',
                ], 400, $this->corsHeaders());
            }
            $computed = rtrim(strtr(base64_encode(hash('sha256', $codeVerifier, true)), '+/', '-_'), '=');
            if (!hash_equals($authCode->code_challenge, $computed)) {
                return response()->json([
                    'error' => 'invalid_grant',
                    'error_description' => 'Verifikasi PKCE gagal.',
                ], 400, $this->corsHeaders());
            }
        }

        $authCode->update(['used_at' => now()]);

        $plainToken = 'bmcp_' . Str::random(48);
        $plainRefresh = 'bmref_' . Str::random(48);
        $ttlSeconds = 60 * 60 * 24 * 30; // 30 hari
        $scopes = array_values(array_filter(explode(' ', (string) $authCode->scope))) ?: self::DEFAULT_SCOPES;

        CreatorMcpToken::create([
            'user_id' => $authCode->user_id,
            'client_id' => $client->client_id,
            'name' => $client->client_name,
            'token_hash' => hash('sha256', $plainToken),
            'refresh_token_hash' => hash('sha256', $plainRefresh),
            'scopes' => $scopes,
            'last_ip' => $request->ip(),
            'expires_at' => now()->addSeconds($ttlSeconds),
        ]);

        return response()->json([
            'access_token' => $plainToken,
            'token_type' => 'Bearer',
            'expires_in' => $ttlSeconds,
            'refresh_token' => $plainRefresh,
            'scope' => implode(' ', $scopes),
        ], 200, $this->corsHeaders());
    }

    private function handleRefreshTokenGrant(Request $request, string $clientId, ?string $clientSecret): JsonResponse
    {
        $refresh = trim((string) $request->input('refresh_token', ''));
        if ($refresh === '') {
            return response()->json([
                'error' => 'invalid_request',
                'error_description' => 'refresh_token wajib diisi.',
            ], 400, $this->corsHeaders());
        }

        $oldToken = CreatorMcpToken::where('refresh_token_hash', hash('sha256', $refresh))
            ->whereNull('revoked_at')
            ->first();

        if (!$oldToken) {
            return response()->json([
                'error' => 'invalid_grant',
                'error_description' => 'refresh_token tidak valid atau sudah dicabut.',
            ], 400, $this->corsHeaders());
        }

        if ($oldToken->client_id) {
            if ($clientId !== '' && $clientId !== $oldToken->client_id) {
                return response()->json(['error' => 'invalid_client'], 401, $this->corsHeaders());
            }
            $client = CreatorMcpOAuthClient::where('client_id', $oldToken->client_id)->first();
            if ($client && !$this->verifyClientSecret($client, $clientSecret)) {
                return response()->json(['error' => 'invalid_client'], 401, $this->corsHeaders());
            }
        }

        $oldToken->update(['revoked_at' => now()]);

        $plainToken = 'bmcp_' . Str::random(48);
        $plainRefresh = 'bmref_' . Str::random(48);
        $ttlSeconds = 60 * 60 * 24 * 30;
        $scopes = $oldToken->scopes ?: self::DEFAULT_SCOPES;

        CreatorMcpToken::create([
            'user_id' => $oldToken->user_id,
            'client_id' => $oldToken->client_id,
            'name' => $oldToken->name,
            'token_hash' => hash('sha256', $plainToken),
            'refresh_token_hash' => hash('sha256', $plainRefresh),
            'scopes' => $scopes,
            'last_ip' => $request->ip(),
            'expires_at' => now()->addSeconds($ttlSeconds),
        ]);

        return response()->json([
            'access_token' => $plainToken,
            'token_type' => 'Bearer',
            'expires_in' => $ttlSeconds,
            'refresh_token' => $plainRefresh,
            'scope' => implode(' ', $scopes),
        ], 200, $this->corsHeaders());
    }

    private function extractClientCredentials(Request $request): array
    {
        $authHeader = (string) $request->header('Authorization', '');
        if (str_starts_with(strtolower($authHeader), 'basic ')) {
            $decoded = base64_decode(substr($authHeader, 6), true);
            if ($decoded && str_contains($decoded, ':')) {
                [$id, $secret] = explode(':', $decoded, 2);
                return [urldecode($id), urldecode($secret)];
            }
        }

        return [
            trim((string) $request->input('client_id', '')),
            $request->filled('client_secret') ? (string) $request->input('client_secret') : null,
        ];
    }

    private function verifyClientSecret(CreatorMcpOAuthClient $client, ?string $plainSecret): bool
    {
        if ($client->is_public || !$client->client_secret_hash) {
            return true;
        }
        return $plainSecret !== null && Hash::check($plainSecret, $client->client_secret_hash);
    }

    private function isSafeRedirectUri(string $uri): bool
    {
        $parts = parse_url(trim($uri));
        if (!$parts || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }
        $scheme = strtolower($parts['scheme']);
        $host = strtolower($parts['host']);
        if ($scheme === 'https') {
            return !in_array($host, ['0.0.0.0'], true);
        }
        if ($scheme === 'http' && in_array($host, ['localhost', '127.0.0.1', '[::1]'], true)) {
            return true;
        }

        return false;
    }

    private function appendQuery(string $uri, array $params): string
    {
        $sep = str_contains($uri, '?') ? '&' : '?';
        return $uri . $sep . http_build_query($params);
    }

    private function renderOAuthError(string $message)
    {
        return response()->view('mcp.portal', [
            'mode' => 'oauth_error',
            'errorMessage' => $message,
            'user' => Auth::user(),
            'tokens' => collect(),
            'mcpEndpoint' => url('/mcp'),
        ], 400);
    }

    private function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Authorization, Content-Type, Accept, Mcp-Session-Id, Mcp-Protocol-Version',
        ];
    }
}
