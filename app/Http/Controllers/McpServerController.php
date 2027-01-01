<?php

namespace App\Http\Controllers;

use App\Models\CreatorMcpToken;
use App\Services\McpCreatorToolService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class McpServerController extends Controller
{
    public function __construct(private readonly McpCreatorToolService $toolService)
    {
    }

    /**
     * Endpoint tunggal MCP:
     * - OPTIONS: CORS preflight
     * - GET tanpa Bearer (akses browser): wajib login via route('login') existing, lalu tampilkan portal info MCP minimalis
     * - GET dengan Bearer / Accept text/event-stream: 405 / info SSE
     * - POST: MCP Streamable HTTP JSON-RPC 2.0 (Bearer token wajib, else 401 WWW-Authenticate ke RFC 9728)
     * - DELETE: Tutup sesi MCP dengan rapi
     */
    public function handle(Request $request)
    {
        if ($request->isMethod('options')) {
            return response('', 204, $this->corsHeaders());
        }

        if ($request->isMethod('get')) {
            $bearer = $this->extractBearerToken($request);
            if ($bearer !== null) {
                $token = CreatorMcpToken::findActiveByPlain($bearer);
                if (!$token) {
                    return $this->unauthorizedResponse();
                }

                // Streamable HTTP optional GET SSE stream: return 405 when client asks SSE on stateless endpoint
                if (str_contains((string) $request->header('Accept', ''), 'text/event-stream')) {
                    return response()->json([
                        'jsonrpc' => '2.0',
                        'error' => [
                            'code' => -32000,
                            'message' => 'Use POST /mcp for JSON-RPC requests on this stateless Streamable HTTP MCP server.',
                        ],
                    ], 405, $this->corsHeaders());
                }

                return response()->json([
                    'name' => 'Buyle.id Creator MCP Server',
                    'protocolVersion' => McpCreatorToolService::PROTOCOL_VERSION,
                    'status' => 'connected',
                    'creator' => [
                        'id' => $token->user?->id,
                        'name' => $token->user?->name,
                    ],
                ], 200, $this->corsHeaders());
            }

            if (str_contains((string) $request->header('Accept', ''), 'text/event-stream')) {
                return $this->unauthorizedResponse();
            }

            // Akses browser ke https://buyle.id/mcp -> wajib masuk ke halaman login yang sudah ada
            if (!Auth::check()) {
                session()->put('url.intended', $request->fullUrl());
                return redirect()->route('login');
            }

            $user = Auth::user();
            $tokens = CreatorMcpToken::where('user_id', $user->id)
                ->whereNull('revoked_at')
                ->orderByDesc('id')
                ->get();

            return view('mcp.portal', [
                'mode' => 'dashboard',
                'user' => $user,
                'tokens' => $tokens,
                'mcpEndpoint' => url('/mcp'),
            ]);
        }

        if ($request->isMethod('delete')) {
            return response()->json(['closed' => true], 200, $this->corsHeaders());
        }

        // POST /mcp -> MCP JSON-RPC 2.0
        $bearer = $this->extractBearerToken($request);
        if ($bearer === null) {
            return $this->unauthorizedResponse();
        }

        $token = CreatorMcpToken::findActiveByPlain($bearer);
        if (!$token || !$token->user) {
            return $this->unauthorizedResponse();
        }

        $token->forceFill([
            'last_used_at' => now(),
            'last_ip' => $request->ip(),
        ])->saveQuietly();

        $payload = json_decode((string) $request->getContent(), true);
        if (!is_array($payload)) {
            return response()->json([
                'jsonrpc' => '2.0',
                'id' => null,
                'error' => ['code' => -32700, 'message' => 'Parse error: body harus JSON valid.'],
            ], 400, $this->corsHeaders());
        }

        $sessionId = (string) ($request->header('Mcp-Session-Id') ?: Str::uuid()->toString());
        $headers = array_merge($this->corsHeaders(), [
            'Mcp-Session-Id' => $sessionId,
        ]);

        // Support single JSON-RPC object atau JSON-RPC batch array
        $isBatch = array_is_list($payload);
        if ($isBatch) {
            $responses = [];
            foreach ($payload as $item) {
                if (!is_array($item)) {
                    continue;
                }
                $res = $this->dispatchJsonRpc($item, $token);
                if ($res !== null) {
                    $responses[] = $res;
                }
            }
            if (empty($responses)) {
                return response('', 202, $headers);
            }
            return response()->json($responses, 200, $headers);
        }

        $res = $this->dispatchJsonRpc($payload, $token);
        if ($res === null) {
            return response('', 202, $headers);
        }

        return response()->json($res, 200, $headers);
    }

    private function dispatchJsonRpc(array $message, CreatorMcpToken $token): ?array
    {
        $id = $message['id'] ?? null;
        $method = (string) ($message['method'] ?? '');
        $params = isset($message['params']) && is_array($message['params']) ? $message['params'] : [];

        // Notifications (tanpa id, misal notifications/initialized) tidak mengembalikan body JSON-RPC
        if (!array_key_exists('id', $message) && str_starts_with($method, 'notifications/')) {
            return null;
        }

        try {
            $result = match ($method) {
                'initialize' => [
                    'protocolVersion' => McpCreatorToolService::PROTOCOL_VERSION,
                    'capabilities' => [
                        'tools' => ['listChanged' => false],
                        'resources' => ['subscribe' => false, 'listChanged' => false],
                    ],
                    'serverInfo' => [
                        'name' => 'buyle-creator-mcp',
                        'title' => 'Buyle.id Creator Connector',
                        'version' => '1.0.0',
                    ],
                    'instructions' => 'Konektor resmi Buyle.id untuk mengelola produk digital, link akses (Google Drive/cloud), harga & diskon, kelompok produk, analitik penjualan, serta pengaturan dasar toko milik kreator yang sedang terhubung.',
                ],
                'ping' => (object) [],
                'tools/list' => [
                    'tools' => $this->toolService->getToolDefinitions(),
                ],
                'tools/call' => $this->executeToolCall($token, $params),
                'resources/list' => [
                    'resources' => $this->toolService->getResourceDefinitions(),
                ],
                'resources/read' => $this->toolService->readResource(
                    $token->user,
                    (string) ($params['uri'] ?? '')
                ),
                default => null,
            };

            if ($result === null) {
                return [
                    'jsonrpc' => '2.0',
                    'id' => $id,
                    'error' => ['code' => -32601, 'message' => "Method '{$method}' tidak didukung."],
                ];
            }

            return [
                'jsonrpc' => '2.0',
                'id' => $id,
                'result' => $result,
            ];
        } catch (\Throwable $e) {
            return [
                'jsonrpc' => '2.0',
                'id' => $id,
                'error' => ['code' => -32602, 'message' => $e->getMessage()],
            ];
        }
    }

    private function executeToolCall(CreatorMcpToken $token, array $params): array
    {
        $toolName = (string) ($params['name'] ?? '');
        $args = isset($params['arguments']) && is_array($params['arguments']) ? $params['arguments'] : [];

        $token->increment('tool_calls_count');

        return $this->toolService->callTool(
            $token->user,
            $toolName,
            $args,
            is_array($token->scopes) ? $token->scopes : []
        );
    }

    private function extractBearerToken(Request $request): ?string
    {
        $header = $request->bearerToken();
        if ($header) {
            return trim($header);
        }

        $raw = (string) $request->server('HTTP_AUTHORIZATION', $request->header('Authorization', ''));
        if (preg_match('/^\s*Bearer\s+(.+)\s*$/i', $raw, $m)) {
            return trim($m[1]);
        }

        return null;
    }

    private function unauthorizedResponse()
    {
        $resourceMetaUrl = url('/.well-known/oauth-protected-resource');

        return response()->json([
            'error' => 'unauthorized',
            'error_description' => 'Autentikasi OAuth Bearer token diperlukan untuk terhubung ke Buyle.id MCP.',
        ], 401, array_merge($this->corsHeaders(), [
            'WWW-Authenticate' => 'Bearer resource_metadata="' . $resourceMetaUrl . '", scope="creator:read creator:products creator:analytics creator:settings"',
        ]));
    }

    private function corsHeaders(): array
    {
        return [
            'Access-Control-Allow-Origin' => '*',
            'Access-Control-Allow-Methods' => 'GET, POST, DELETE, OPTIONS',
            'Access-Control-Allow-Headers' => 'Authorization, Content-Type, Accept, Mcp-Session-Id, Mcp-Protocol-Version',
            'Access-Control-Expose-Headers' => 'Mcp-Session-Id, WWW-Authenticate',
        ];
    }
}
