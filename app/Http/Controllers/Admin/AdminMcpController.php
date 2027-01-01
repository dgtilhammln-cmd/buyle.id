<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreatorMcpAuditLog;
use App\Models\CreatorMcpToken;
use App\Models\Product;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMcpController extends Controller
{
    private array $tabs = [
        'logs'     => ['label' => 'Aktivitas AI',    'code' => 'LOG'],
        'tokens'   => ['label' => 'Koneksi Kreator', 'code' => 'TOK'],
        'alerts'   => ['label' => 'Radar Keamanan',  'code' => 'SEC'],
        'products' => ['label' => 'Produk Hasil AI', 'code' => 'PRD'],
    ];

    public function index(Request $request)
    {
        $tab = (string) $request->get('tab', 'logs');
        if (!array_key_exists($tab, $this->tabs)) {
            $tab = 'logs';
        }

        $period = (string) $request->get('period', '30d');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $q = trim((string) $request->get('q', ''));
        $subStatus = (string) $request->get('status', 'all');

        $applyDate = function ($query, string $column = 'created_at') use ($period, $startDate, $endDate) {
            if ($startDate && $endDate) {
                $from = Carbon::parse($startDate)->startOfDay();
                $to = Carbon::parse($endDate)->endOfDay();
                $query->whereBetween($column, [$from, $to]);
            } elseif ($period === '7d') {
                $query->where($column, '>=', now()->subDays(7));
            } elseif ($period === '1y') {
                $query->where($column, '>=', now()->subYears(1));
            } else {
                $query->where($column, '>=', now()->subDays(30));
            }
        };

        // KPI Metrics
        $logsBase = CreatorMcpAuditLog::query();
        $applyDate($logsBase);

        $totalToolCalls = (clone $logsBase)->where('event_type', 'tool_call')->count();
        $successCalls = (clone $logsBase)->where('event_type', 'tool_call')->where('status', 'success')->count();
        $failedOrBlockedCalls = (clone $logsBase)->whereIn('status', ['error', 'blocked'])->count();
        $securityAlertCount = (clone $logsBase)
            ->where(function ($sub) {
                $sub->where('event_type', 'security_alert')->orWhere('status', 'blocked');
            })
            ->count();

        $activeTokensBase = CreatorMcpToken::whereNull('revoked_at')
            ->where(function ($qExp) {
                $qExp->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });
        $activeTokensCount = (clone $activeTokensBase)->count();
        $uniqueCreatorsCount = (clone $activeTokensBase)->distinct('user_id')->count('user_id');

        $globalMode = (string) Setting::get('mcp_global_mode', 'active');

        $kpi = [
            'total_calls' => $totalToolCalls,
            'success_calls' => $successCalls,
            'failed_calls' => $failedOrBlockedCalls,
            'active_tokens' => $activeTokensCount,
            'unique_creators' => $uniqueCreatorsCount,
            'security_alerts' => $securityAlertCount,
        ];

        // Tab Badge Counts
        $aiProductIds = CreatorMcpAuditLog::where('tool_name', 'create_digital_product')
            ->where('status', 'success')
            ->whereNotNull('resource_id')
            ->pluck('resource_id')
            ->unique()
            ->values();

        $productsCountQuery = Product::where(function ($pq) use ($aiProductIds) {
            if ($aiProductIds->isNotEmpty()) {
                $pq->whereIn('id', $aiProductIds)
                   ->orWhere('image', 'like', 'products/mcp_%');
            } else {
                $pq->where('image', 'like', 'products/mcp_%');
            }
        });

        $counts = [
            'logs' => (clone $logsBase)->count(),
            'tokens' => CreatorMcpToken::count(),
            'alerts' => $securityAlertCount,
            'products' => $productsCountQuery->count(),
        ];

        // Active Tab Data
        $rows = null;
        if ($tab === 'logs' || $tab === 'alerts') {
            $query = CreatorMcpAuditLog::with('user:id,name,email,avatar')
                ->orderByDesc('id');
            $applyDate($query);

            if ($tab === 'alerts') {
                $query->where(function ($sub) {
                    $sub->where('event_type', 'security_alert')->orWhere('status', 'blocked');
                });
            } elseif (in_array($subStatus, ['success', 'error', 'blocked'], true)) {
                $query->where('status', $subStatus);
            }

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('tool_name', 'like', "%{$q}%")
                        ->orWhere('client_name', 'like', "%{$q}%")
                        ->orWhere('summary', 'like', "%{$q}%")
                        ->orWhere('ip_address', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            }

            $rows = $query->paginate(20)->withQueryString();
        } elseif ($tab === 'tokens') {
            $query = CreatorMcpToken::with('user:id,name,email,avatar')
                ->orderByRaw('CASE WHEN revoked_at IS NULL THEN 0 ELSE 1 END')
                ->orderByDesc('last_used_at')
                ->orderByDesc('id');

            if ($subStatus === 'active') {
                $query->whereNull('revoked_at')->where(fn ($qe) => $qe->whereNull('expires_at')->orWhere('expires_at', '>', now()));
            } elseif ($subStatus === 'revoked') {
                $query->whereNotNull('revoked_at');
            }

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('client_id', 'like', "%{$q}%")
                        ->orWhere('last_ip', 'like', "%{$q}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            }

            $rows = $query->paginate(20)->withQueryString();
        } else {
            // products created/uploaded via MCP
            $query = Product::with(['seller:id,name,email', 'category:id,name'])
                ->where(function ($pq) use ($aiProductIds) {
                    if ($aiProductIds->isNotEmpty()) {
                        $pq->whereIn('id', $aiProductIds)
                           ->orWhere('image', 'like', 'products/mcp_%');
                    } else {
                        $pq->where('image', 'like', 'products/mcp_%');
                    }
                })
                ->orderByDesc('id');

            if ($q !== '') {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('digital_resource', 'like', "%{$q}%")
                        ->orWhereHas('seller', fn ($u) => $u->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"));
                });
            }

            $rows = $query->paginate(20)->withQueryString();
        }

        return view('admin.mcp.index', [
            'tabs' => $this->tabs,
            'tab' => $tab,
            'subStatus' => $subStatus,
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'q' => $q,
            'kpi' => $kpi,
            'counts' => $counts,
            'rows' => $rows,
            'globalMode' => $globalMode,
        ]);
    }

    public function updateMode(Request $request)
    {
        $data = $request->validate([
            'mode' => 'required|in:active,read_only,disabled',
        ]);

        Setting::set('mcp_global_mode', $data['mode'], 'text', 'mcp');

        CreatorMcpAuditLog::record([
            'user_id' => Auth::id(),
            'event_type' => 'security_alert',
            'tool_name' => 'admin_mode_switch',
            'status' => 'success',
            'summary' => 'Administrator mengubah mode global MCP menjadi: ' . $data['mode'],
            'ip_address' => $request->ip(),
        ]);

        $labels = [
            'active' => 'Aktif Penuh',
            'read_only' => 'Read-Only (Kunci Tulis Produk)',
            'disabled' => 'Nonaktif Sementara',
        ];

        return back()->with('success', 'Mode MCP berhasil diubah ke: ' . ($labels[$data['mode']] ?? $data['mode']));
    }

    public function revokeToken(Request $request, int $id)
    {
        $token = CreatorMcpToken::findOrFail($id);
        if ($token->revoked_at === null) {
            $token->update(['revoked_at' => now()]);
            CreatorMcpAuditLog::record([
                'user_id' => $token->user_id,
                'token_id' => $token->id,
                'client_id' => $token->client_id,
                'client_name' => $token->name,
                'event_type' => 'token_revoke',
                'tool_name' => 'admin_force_revoke',
                'status' => 'success',
                'summary' => "Administrator mencabut paksa koneksi #{$token->id} ({$token->name}).",
                'ip_address' => $request->ip(),
            ]);
        }

        return back()->with('success', "Koneksi #{$token->id} berhasil diputuskan paksa.");
    }

    public function revokeUserTokens(Request $request, int $userId)
    {
        $count = CreatorMcpToken::where('user_id', $userId)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        CreatorMcpAuditLog::record([
            'user_id' => $userId,
            'event_type' => 'token_revoke',
            'tool_name' => 'admin_force_revoke_user',
            'status' => 'success',
            'summary' => "Administrator mencabut {$count} koneksi aktif milik User #{$userId}.",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', "Sebanyak {$count} koneksi aktif milik kreator tersebut telah diputuskan.");
    }

    public function export(Request $request)
    {
        $period = (string) $request->get('period', '30d');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = CreatorMcpAuditLog::with('user:id,name,email')->orderByDesc('id');
        if ($startDate && $endDate) {
            $query->whereBetween('created_at', [Carbon::parse($startDate)->startOfDay(), Carbon::parse($endDate)->endOfDay()]);
        } elseif ($period === '7d') {
            $query->where('created_at', '>=', now()->subDays(7));
        } elseif ($period === '1y') {
            $query->where('created_at', '>=', now()->subYears(1));
        } else {
            $query->where('created_at', '>=', now()->subDays(30));
        }

        $logs = $query->limit(2000)->get();
        $filename = 'mcp-audit-log-' . now()->format('Ymd-His') . '.csv';

        $sanitizeCsv = function (?string $val): string {
            $str = (string) $val;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                return "'" . $str;
            }
            return $str;
        };

        return response()->streamDownload(function () use ($logs, $sanitizeCsv) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Waktu', 'Kreator', 'Email', 'Aplikasi AI', 'Event', 'Tool', 'Status', 'Resource', 'Ringkasan', 'IP Address', 'Durasi (ms)']);
            foreach ($logs as $row) {
                fputcsv($out, [
                    $row->id,
                    $row->created_at?->format('Y-m-d H:i:s'),
                    $sanitizeCsv($row->user?->name ?? '-'),
                    $sanitizeCsv($row->user?->email ?? '-'),
                    $sanitizeCsv($row->client_name ?? 'Token/System'),
                    $row->event_type,
                    $row->tool_name ?? '-',
                    $row->status,
                    $row->resource_type ? ($row->resource_type . '#' . $row->resource_id) : '-',
                    $sanitizeCsv($row->summary),
                    $row->ip_address ?? '-',
                    $row->duration_ms ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
