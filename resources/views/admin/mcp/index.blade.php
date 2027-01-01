@extends('layouts.admin')
@section('title', 'AI MCP Monitor')
@section('page-title', 'AI MCP Monitor')
@section('content')

<style>
    .trx-page {
        font-family: 'Montserrat', sans-serif;
        color: #0F172A;
    }

    /* Page Header */
    .trx-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.25rem;
        flex-wrap: wrap;
    }
    .trx-title {
        font-size: 1.35rem;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 0.2rem;
    }
    .trx-subtitle {
        font-size: 0.8125rem;
        color: #64748B;
        margin: 0;
    }

    /* Filter Toolbar */
    .trx-period-bar {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        flex-wrap: wrap;
    }
    .trx-btn-filter {
        padding: 0.38rem 0.85rem;
        font-size: 0.775rem;
        font-weight: 600;
        border-radius: 50px;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #64748B;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .trx-btn-filter:hover {
        border-color: #CBD5E1;
        color: #0F172A;
    }
    .trx-btn-filter.active {
        background: #0F172A;
        border-color: #0F172A;
        color: #FFFFFF;
    }
    .trx-btn-download {
        background: #1eb349;
        border-color: #1eb349;
        color: #FFFFFF;
        cursor: pointer;
    }
    .trx-btn-download:hover {
        background: #16933c;
        border-color: #16933c;
        color: #FFFFFF;
    }

    /* 3 Top KPI Cards */
    .trx-kpi-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    @media (max-width: 900px) {
        .trx-kpi-grid {
            grid-template-columns: 1fr;
        }
    }
    .trx-kpi-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 1.15rem 1.25rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .trx-kpi-card.profit-card {
        background: #F0FDF4;
        border-color: #BBF7D0;
    }
    .trx-kpi-card.warn-card {
        background: #FFFBEB;
        border-color: #FDE68A;
    }
    .trx-kpi-card.danger-card {
        background: #FEF2F2;
        border-color: #FECACA;
    }
    .trx-kpi-label {
        font-size: 0.725rem;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 0.25rem;
    }
    .trx-kpi-val {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0F172A;
        line-height: 1.2;
    }
    .trx-kpi-val.green {
        color: #15803D;
    }
    .trx-kpi-sub {
        font-size: 0.725rem;
        color: #64748B;
        margin-top: 0.35rem;
    }

    /* Pillar Tabs */
    .trx-tabs-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
        overflow-x: auto;
        padding-bottom: 4px;
        -webkit-overflow-scrolling: touch;
    }
    .trx-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.55rem 1rem;
        border-radius: 10px;
        font-size: 0.8125rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #475569;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .trx-tab-btn:hover {
        border-color: #CBD5E1;
        background: #F8FAFC;
        color: #0F172A;
    }
    .trx-tab-btn.active {
        background: #0F172A;
        border-color: #0F172A;
        color: #FFFFFF;
    }
    .trx-tab-badge {
        font-size: 0.65rem;
        font-weight: 700;
        padding: 1px 6px;
        border-radius: 50px;
        background: #F1F5F9;
        color: #475569;
    }
    .trx-tab-btn.active .trx-tab-badge {
        background: #1eb349;
        color: #FFFFFF;
    }

    /* Substatus Pills */
    .trx-substatus-bar {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        margin-bottom: 1rem;
        overflow-x: auto;
        padding-bottom: 2px;
    }
    .trx-substatus-pill {
        padding: 0.3rem 0.75rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #64748B;
        white-space: nowrap;
    }
    .trx-substatus-pill:hover {
        color: #0F172A;
    }
    .trx-substatus-pill.active {
        background: #1eb349;
        border-color: #1eb349;
        color: #FFFFFF;
    }

    /* Search Bar */
    .trx-search-wrap {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 0.6rem 0.85rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    .trx-search-input {
        border: none;
        outline: none;
        font-size: 0.8125rem;
        color: #0F172A;
        width: 100%;
        background: transparent;
        font-family: inherit;
    }
    .trx-search-btn {
        padding: 0.35rem 0.85rem;
        border-radius: 8px;
        background: #0F172A;
        color: #FFFFFF;
        border: none;
        font-size: 0.75rem;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
    }
    .trx-reset-btn {
        font-size: 0.75rem;
        color: #64748B;
        text-decoration: underline;
        white-space: nowrap;
    }

    /* Table & Card Wrapper */
    .trx-table-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
    }
    .trx-table-scroll {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .trx-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.8125rem;
    }
    .trx-table th {
        background: #F8FAFC;
        padding: 0.75rem 1rem;
        text-align: left;
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-bottom: 1px solid #E2E8F0;
        white-space: nowrap;
    }
    .trx-table td {
        padding: 0.85rem 1rem;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
        white-space: nowrap;
    }
    .trx-table tr:hover td {
        background: #FAFBFA;
    }

    /* Code Tag Badges */
    .trx-tag {
        display: inline-block;
        padding: 2px 7px;
        border-radius: 6px;
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }
    .trx-tag-mkt { background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; }
    .trx-tag-tix { background: #FAF5FF; color: #7E22CE; border: 1px solid #E9D5FF; }
    .trx-tag-pos { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
    .trx-tag-amp { background: #FFF1F2; color: #BE123C; border: 1px solid #FECDD3; }
    .trx-tag-wd  { background: #F0FDF4; color: #15803D; border: 1px solid #BBF7D0; }

    /* Action Button */
    .trx-action-link {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        padding: 0.3rem 0.65rem;
        border-radius: 6px;
        border: 1px solid #E2E8F0;
        background: #FFFFFF;
        color: #0F172A;
        font-size: 0.725rem;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .trx-action-link:hover {
        background: #0F172A;
        color: #FFFFFF;
        border-color: #0F172A;
    }
    .trx-action-danger {
        border-color: #FECACA;
        color: #B91C1C;
    }
    .trx-action-danger:hover {
        background: #DC2626;
        border-color: #DC2626;
        color: #FFFFFF;
    }

    /* Empty State */
    .trx-empty {
        padding: 3rem 1.5rem;
        text-align: center;
        color: #64748B;
    }
    .trx-empty-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 0.25rem;
    }

    /* Modal Styling */
    .trx-modal-overlay {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(15, 23, 42, 0.5);
        backdrop-filter: blur(4px);
        display: none;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    }
    .trx-modal-box {
        background: #FFFFFF;
        border-radius: 16px;
        width: 100%;
        max-width: 460px;
        padding: 1.5rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
        margin: 1rem;
    }
    .trx-modal-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
        padding-bottom: 0.75rem;
        border-bottom: 1px solid #F1F5F9;
    }
</style>

<div class="trx-page">

    @if(session('success'))
        <div style="background:#F0FDF4;border:1px solid #BBF7D0;color:#15803D;padding:0.75rem 1rem;border-radius:10px;font-size:0.8125rem;font-weight:600;margin-bottom:1rem;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Header & Quick Period Filters (Uniform dengan Menu Orders) --}}
    <div class="trx-header">
        <div>
            <h1 class="trx-title">AI MCP Monitor</h1>
            <p class="trx-subtitle">Audit koneksi AI kreator, log tool call, radar keamanan, &amp; kendali global MCP Buyle.id &bull; {{ number_format($rows->total()) }} baris</p>
        </div>

        <div class="trx-period-bar">
            <a href="{{ route('admin.mcp.index', ['tab' => $tab, 'status' => $subStatus, 'period' => '7d', 'q' => $q]) }}"
               class="trx-btn-filter {{ $period === '7d' ? 'active' : '' }}">7 Hari</a>
            <a href="{{ route('admin.mcp.index', ['tab' => $tab, 'status' => $subStatus, 'period' => '30d', 'q' => $q]) }}"
               class="trx-btn-filter {{ $period === '30d' ? 'active' : '' }}">30 Hari</a>
            <a href="{{ route('admin.mcp.index', ['tab' => $tab, 'status' => $subStatus, 'period' => '1y', 'q' => $q]) }}"
               class="trx-btn-filter {{ $period === '1y' ? 'active' : '' }}">1 Tahun</a>

            <form method="GET" action="{{ route('admin.mcp.index') }}" style="display:flex;align-items:center;gap:0.35rem;">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="hidden" name="status" value="{{ $subStatus }}">
                <input type="date" name="start_date" value="{{ $start_date }}" style="padding:0.35rem 0.5rem;border:1px solid #E2E8F0;border-radius:6px;font-size:0.75rem;font-family:inherit;">
                <span style="font-size:0.75rem;color:#94A3B8;">s/d</span>
                <input type="date" name="end_date" value="{{ $end_date }}" style="padding:0.35rem 0.5rem;border:1px solid #E2E8F0;border-radius:6px;font-size:0.75rem;font-family:inherit;">
                <button type="submit" class="trx-btn-filter active">Filter</button>
            </form>

            <button type="button" onclick="openModeModal()" class="trx-btn-filter" style="border-color:#0F172A;color:#0F172A;">
                Kendali MCP
            </button>

            <a href="{{ route('admin.mcp.export', ['period' => $period, 'start_date' => $start_date, 'end_date' => $end_date]) }}" class="trx-btn-filter trx-btn-download">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
                Unduh CSV
            </a>
        </div>
    </div>

    {{-- Top 3 Clean KPI Cards --}}
    <div class="trx-kpi-grid">
        <div class="trx-kpi-card">
            <div class="trx-kpi-label">Total Pemanggilan Tool AI</div>
            <div class="trx-kpi-val">{{ number_format($kpi['total_calls']) }}</div>
            <div class="trx-kpi-sub">{{ number_format($kpi['success_calls']) }} sukses &bull; {{ number_format($kpi['failed_calls']) }} gagal / diblokir</div>
        </div>

        <div class="trx-kpi-card">
            <div class="trx-kpi-label">Koneksi Kreator Aktif</div>
            <div class="trx-kpi-val">{{ number_format($kpi['active_tokens']) }}</div>
            <div class="trx-kpi-sub">{{ number_format($kpi['unique_creators']) }} kreator unik terhubung (OAuth &amp; Manual)</div>
        </div>

        @php
            $modeCardClass = match($globalMode) {
                'read_only' => 'warn-card',
                'disabled'  => 'danger-card',
                default     => 'profit-card',
            };
            $modeTitle = match($globalMode) {
                'read_only' => 'READ-ONLY',
                'disabled'  => 'NONAKTIF',
                default     => 'AKTIF PENUH',
            };
            $modeColor = match($globalMode) {
                'read_only' => '#B45309',
                'disabled'  => '#B91C1C',
                default     => '#15803D',
            };
        @endphp
        <div class="trx-kpi-card {{ $modeCardClass }}">
            <div class="trx-kpi-label" style="color:{{ $modeColor }};">Status Global &amp; Radar Keamanan</div>
            <div class="trx-kpi-val" style="color:{{ $modeColor }};">{{ $modeTitle }}</div>
            <div class="trx-kpi-sub" style="color:{{ $modeColor }};">
                {{ number_format($kpi['security_alerts']) }} alert keamanan terblokir &bull;
                <button type="button" onclick="openModeModal()" style="background:none;border:none;padding:0;color:{{ $modeColor }};font-weight:700;text-decoration:underline;cursor:pointer;font-size:inherit;">Ubah Mode</button>
            </div>
        </div>
    </div>

    {{-- 4 Pillar Tabs --}}
    <div class="trx-tabs-container">
        @foreach($tabs as $key => $t)
            <a href="{{ route('admin.mcp.index', ['tab' => $key, 'period' => $period, 'start_date' => $start_date, 'end_date' => $end_date, 'q' => $q]) }}"
               class="trx-tab-btn {{ $tab === $key ? 'active' : '' }}">
                <span class="trx-tab-badge">{{ $t['code'] }}</span>
                <span>{{ $t['label'] }}</span>
                <span style="font-size:0.75rem;opacity:0.75;">({{ number_format($counts[$key] ?? 0) }})</span>
            </a>
        @endforeach
    </div>

    {{-- Substatus Filter Pills --}}
    @if($tab === 'logs')
        <div class="trx-substatus-bar">
            <span style="font-size:0.75rem;font-weight:700;color:#64748B;margin-right:0.25rem;">Status:</span>
            <a href="{{ route('admin.mcp.index', ['tab' => 'logs', 'status' => 'all', 'period' => $period, 'start_date' => $start_date, 'end_date' => $end_date, 'q' => $q]) }}"
               class="trx-substatus-pill {{ $subStatus === 'all' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('admin.mcp.index', ['tab' => 'logs', 'status' => 'success', 'period' => $period, 'start_date' => $start_date, 'end_date' => $end_date, 'q' => $q]) }}"
               class="trx-substatus-pill {{ $subStatus === 'success' ? 'active' : '' }}">Sukses</a>
            <a href="{{ route('admin.mcp.index', ['tab' => 'logs', 'status' => 'error', 'period' => $period, 'start_date' => $start_date, 'end_date' => $end_date, 'q' => $q]) }}"
               class="trx-substatus-pill {{ $subStatus === 'error' ? 'active' : '' }}">Error</a>
            <a href="{{ route('admin.mcp.index', ['tab' => 'logs', 'status' => 'blocked', 'period' => $period, 'start_date' => $start_date, 'end_date' => $end_date, 'q' => $q]) }}"
               class="trx-substatus-pill {{ $subStatus === 'blocked' ? 'active' : '' }}">Diblokir Keamanan</a>
        </div>
    @elseif($tab === 'tokens')
        <div class="trx-substatus-bar">
            <span style="font-size:0.75rem;font-weight:700;color:#64748B;margin-right:0.25rem;">Status Token:</span>
            <a href="{{ route('admin.mcp.index', ['tab' => 'tokens', 'status' => 'all', 'period' => $period, 'q' => $q]) }}"
               class="trx-substatus-pill {{ $subStatus === 'all' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('admin.mcp.index', ['tab' => 'tokens', 'status' => 'active', 'period' => $period, 'q' => $q]) }}"
               class="trx-substatus-pill {{ $subStatus === 'active' ? 'active' : '' }}">Aktif</a>
            <a href="{{ route('admin.mcp.index', ['tab' => 'tokens', 'status' => 'revoked', 'period' => $period, 'q' => $q]) }}"
               class="trx-substatus-pill {{ $subStatus === 'revoked' ? 'active' : '' }}">Dicabut</a>
        </div>
    @endif

    {{-- Search Bar --}}
    <form class="trx-search-wrap" method="GET" action="{{ route('admin.mcp.index') }}">
        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="hidden" name="status" value="{{ $subStatus }}">
        <input type="hidden" name="period" value="{{ $period }}">
        <input type="hidden" name="start_date" value="{{ $start_date }}">
        <input type="hidden" name="end_date" value="{{ $end_date }}">

        <svg width="16" height="16" fill="none" stroke="#94A3B8" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
        <input type="text" name="q" class="trx-search-input" placeholder="Cari nama kreator, email, aplikasi AI, tool, ringkasan, atau IP..." value="{{ $q }}">

        <button type="submit" class="trx-search-btn">Cari</button>
        @if($q)
            <a href="{{ route('admin.mcp.index', ['tab' => $tab, 'status' => $subStatus, 'period' => $period, 'start_date' => $start_date, 'end_date' => $end_date]) }}" class="trx-reset-btn">Reset</a>
        @endif
    </form>

    {{-- Main Responsive Table --}}
    <div class="trx-table-card">
        <div class="trx-table-scroll">
            @if($tab === 'logs' || $tab === 'alerts')
                <table class="trx-table">
                    <thead>
                        <tr>
                            <th>Event / Waktu</th>
                            <th>Kreator</th>
                            <th>Aplikasi AI</th>
                            <th>Tool / Aksi</th>
                            <th>Ringkasan &amp; Resource</th>
                            <th>IP / Durasi</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                            @php
                                $eventBadge = match($row->event_type) {
                                    'security_alert' => ['code' => 'SEC', 'cls' => 'trx-tag-amp'],
                                    'oauth_issue'    => ['code' => 'OAUTH', 'cls' => 'trx-tag-wd'],
                                    'token_revoke'   => ['code' => 'REV', 'cls' => 'trx-tag-pos'],
                                    default          => ['code' => 'MCP', 'cls' => 'trx-tag-mkt'],
                                };
                                $statusBadge = match($row->status) {
                                    'blocked' => ['label' => 'Diblokir', 'cls' => 'trx-tag-amp'],
                                    'error'   => ['label' => 'Error', 'cls' => 'trx-tag-pos'],
                                    default   => ['label' => 'Sukses', 'cls' => 'trx-tag-wd'],
                                };
                            @endphp
                            <tr>
                                <td>
                                    <span class="trx-tag {{ $eventBadge['cls'] }}">{{ $eventBadge['code'] }}</span>
                                    <div style="font-size:0.72rem;color:#64748B;margin-top:3px;">{{ $row->created_at?->format('d M Y H:i:s') }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:700;color:#0F172A;">{{ $row->user?->name ?? 'Guest / Unauth' }}</div>
                                    <div style="font-size:0.72rem;color:#64748B;">{{ $row->user?->email ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#0F172A;">{{ $row->client_name ?: 'System / Token' }}</div>
                                    @if($row->token_id)
                                        <div style="font-size:0.7rem;color:#64748B;">Token #{{ $row->token_id }}</div>
                                    @endif
                                </td>
                                <td>
                                    <code style="font-size:0.75rem;background:#F1F5F9;padding:2px 6px;border-radius:6px;color:#0F172A;">{{ $row->tool_name ?: '-' }}</code>
                                </td>
                                <td style="white-space:normal;min-width:240px;max-width:360px;">
                                    <div style="color:#334155;font-size:0.78rem;line-height:1.4;">{{ $row->summary }}</div>
                                    @if($row->resource_type && $row->resource_id)
                                        <div style="font-size:0.7rem;color:#64748B;margin-top:2px;">Resource: {{ $row->resource_type }} #{{ $row->resource_id }}</div>
                                    @endif
                                </td>
                                <td>
                                    <div style="font-size:0.75rem;color:#0F172A;font-family:ui-monospace,monospace;">{{ $row->ip_address ?: '-' }}</div>
                                    @if($row->duration_ms !== null)
                                        <div style="font-size:0.7rem;color:#64748B;">{{ $row->duration_ms }} ms</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="trx-tag {{ $statusBadge['cls'] }}">{{ $statusBadge['label'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="trx-empty">
                                        <div class="trx-empty-title">Belum ada catatan aktivitas MCP</div>
                                        <div>Log pemanggilan tool AI dan radar keamanan akan muncul otomatis di sini.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @elseif($tab === 'tokens')
                <table class="trx-table">
                    <thead>
                        <tr>
                            <th>Tipe / ID</th>
                            <th>Kreator</th>
                            <th>Aplikasi / Label</th>
                            <th>Scope</th>
                            <th style="text-align:right;">Total Call</th>
                            <th>Aktivitas Terakhir</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $tok)
                            @php
                                $isActive = $tok->isActive();
                            @endphp
                            <tr>
                                <td>
                                    <span class="trx-tag {{ $tok->client_id ? 'trx-tag-tix' : 'trx-tag-mkt' }}">
                                        {{ $tok->client_id ? 'OAUTH' : 'MANUAL' }}
                                    </span>
                                    <div style="font-size:0.72rem;color:#64748B;margin-top:3px;">#{{ $tok->id }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:700;color:#0F172A;">{{ $tok->user?->name ?? '-' }}</div>
                                    <div style="font-size:0.72rem;color:#64748B;">{{ $tok->user?->email ?? '-' }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#0F172A;">{{ $tok->name }}</div>
                                    @if($tok->client_id)
                                        <div style="font-size:0.7rem;color:#64748B;font-family:ui-monospace,monospace;">{{ $tok->client_id }}</div>
                                    @endif
                                </td>
                                <td style="white-space:normal;max-width:200px;">
                                    @foreach($tok->scopes ?? [] as $sc)
                                        <span class="trx-tag trx-tag-mkt" style="margin-bottom:2px;">{{ $sc }}</span>
                                    @endforeach
                                </td>
                                <td style="text-align:right;font-weight:700;">{{ number_format($tok->tool_calls_count) }}</td>
                                <td>
                                    <div style="font-size:0.75rem;color:#0F172A;">{{ $tok->last_used_at ? $tok->last_used_at->format('d M Y H:i') : 'Belum dipakai' }}</div>
                                    <div style="font-size:0.7rem;color:#64748B;">IP: {{ $tok->last_ip ?: '-' }}</div>
                                </td>
                                <td>
                                    @if($isActive)
                                        <span class="trx-tag trx-tag-wd">Aktif</span>
                                    @elseif($tok->revoked_at)
                                        <span class="trx-tag trx-tag-amp">Dicabut</span>
                                    @else
                                        <span class="trx-tag trx-tag-pos">Kedaluwarsa</span>
                                    @endif
                                </td>
                                <td style="text-align:center;">
                                    @if($isActive)
                                        <div style="display:inline-flex;gap:0.35rem;">
                                            <form method="POST" action="{{ route('admin.mcp.tokens.revoke', $tok->id) }}" onsubmit="return confirm('Cabut paksa koneksi token #{{ $tok->id }} ini?');">
                                                @csrf
                                                <button type="submit" class="trx-action-link trx-action-danger">Putuskan</button>
                                            </form>
                                            @if($tok->user_id)
                                                <form method="POST" action="{{ route('admin.mcp.users.revoke_all', $tok->user_id) }}" onsubmit="return confirm('Cabut SEMUA koneksi aktif milik kreator ini?');">
                                                    @csrf
                                                    <button type="submit" class="trx-action-link">Putuskan Semua</button>
                                                </form>
                                            @endif
                                        </div>
                                    @else
                                        <span style="font-size:0.72rem;color:#94A3B8;">{{ $tok->revoked_at?->format('d M H:i') ?? '-' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="trx-empty">
                                        <div class="trx-empty-title">Belum ada kreator terhubung</div>
                                        <div>Daftar token OAuth maupun manual akan tampil di sini.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="trx-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Kreator</th>
                            <th>Kategori</th>
                            <th>Link Digital</th>
                            <th style="text-align:right;">Harga</th>
                            <th>Status</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $prod)
                            <tr>
                                <td style="white-space:normal;min-width:200px;max-width:280px;">
                                    <div style="font-weight:700;color:#0F172A;">{{ $prod->name }}</div>
                                    <div style="font-size:0.7rem;color:#64748B;">#{{ $prod->id }} &bull; {{ $prod->created_at?->format('d M Y H:i') }}</div>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#0F172A;">{{ $prod->seller?->name ?? '-' }}</div>
                                    <div style="font-size:0.72rem;color:#64748B;">{{ $prod->seller?->email ?? '-' }}</div>
                                </td>
                                <td>
                                    <span class="trx-tag trx-tag-tix">{{ strtoupper($prod->product_type) }}</span>
                                    <div style="font-size:0.72rem;color:#64748B;margin-top:2px;">{{ $prod->category?->name ?? '-' }}</div>
                                </td>
                                <td style="max-width:220px;overflow:hidden;text-overflow:ellipsis;">
                                    @if($prod->digital_resource)
                                        <a href="{{ $prod->digital_resource }}" target="_blank" rel="noopener noreferrer" style="font-size:0.75rem;color:#1D4ED8;text-decoration:underline;">
                                            {{ \Illuminate\Support\Str::limit($prod->digital_resource, 36) }}
                                        </a>
                                    @else
                                        <span style="color:#94A3B8;font-size:0.75rem;">-</span>
                                    @endif
                                </td>
                                <td style="text-align:right;font-weight:700;">
                                    Rp {{ number_format((float) ($prod->sale_price ?: $prod->price), 0, ',', '.') }}
                                    @if($prod->sale_price)
                                        <div style="font-size:0.7rem;color:#94A3B8;text-decoration:line-through;font-weight:500;">Rp {{ number_format((float) $prod->price, 0, ',', '.') }}</div>
                                    @endif
                                </td>
                                <td>
                                    <span class="trx-tag {{ $prod->is_active ? 'trx-tag-wd' : 'trx-tag-pos' }}">
                                        {{ $prod->is_active ? 'Tayang' : 'Draft' }}
                                    </span>
                                </td>
                                <td style="text-align:center;">
                                    <a href="{{ url('/produk/' . $prod->slug) }}" target="_blank" class="trx-action-link">Lihat Produk</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="trx-empty">
                                        <div class="trx-empty-title">Belum ada produk hasil upload AI</div>
                                        <div>Produk digital yang dibuat kreator melalui Gemini/Claude MCP akan tercatat di sini.</div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        @if($rows && $rows->hasPages())
            <div style="padding:1rem 1.25rem;border-top:1px solid #F1F5F9;display:flex;justify-content:flex-end;">
                {{ $rows->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Kendali Global MCP --}}
<div class="trx-modal-overlay" id="mcpModeModal">
    <div class="trx-modal-box">
        <div class="trx-modal-head">
            <h3 style="margin:0;font-size:1.05rem;font-weight:700;color:#0F172A;">Kendali Operasional Global MCP</h3>
            <button type="button" onclick="closeModeModal()" style="background:none;border:none;cursor:pointer;color:#64748B;">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 6L6 18M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.mcp.mode') }}">
            @csrf
            <div style="display:flex;flex-direction:column;gap:0.65rem;margin-bottom:1.25rem;">
                <label style="display:flex;align-items:flex-start;gap:0.6rem;padding:0.75rem 0.9rem;border:1.5px solid {{ $globalMode === 'active' ? '#1eb349' : '#E2E8F0' }};border-radius:10px;cursor:pointer;">
                    <input type="radio" name="mode" value="active" {{ $globalMode === 'active' ? 'checked' : '' }} style="margin-top:3px;">
                    <div>
                        <strong style="font-size:0.8125rem;color:#15803D;">Aktif Penuh (Normal)</strong>
                        <div style="font-size:0.72rem;color:#64748B;">Semua fitur baca &amp; upload/edit produk via AI berjalan normal.</div>
                    </div>
                </label>

                <label style="display:flex;align-items:flex-start;gap:0.6rem;padding:0.75rem 0.9rem;border:1.5px solid {{ $globalMode === 'read_only' ? '#D97706' : '#E2E8F0' }};border-radius:10px;cursor:pointer;">
                    <input type="radio" name="mode" value="read_only" {{ $globalMode === 'read_only' ? 'checked' : '' }} style="margin-top:3px;">
                    <div>
                        <strong style="font-size:0.8125rem;color:#B45309;">Read-Only (Kunci Operasi Tulis)</strong>
                        <div style="font-size:0.72rem;color:#64748B;">AI tetap bisa membaca analitik &amp; produk, tetapi dilarang membuat/mengubah produk atau profil toko.</div>
                    </div>
                </label>

                <label style="display:flex;align-items:flex-start;gap:0.6rem;padding:0.75rem 0.9rem;border:1.5px solid {{ $globalMode === 'disabled' ? '#DC2626' : '#E2E8F0' }};border-radius:10px;cursor:pointer;">
                    <input type="radio" name="mode" value="disabled" {{ $globalMode === 'disabled' ? 'checked' : '' }} style="margin-top:3px;">
                    <div>
                        <strong style="font-size:0.8125rem;color:#B91C1C;">Nonaktif Sementara (Kill-Switch)</strong>
                        <div style="font-size:0.72rem;color:#64748B;">Hentikan seluruh akses API MCP &amp; OAuth baru seketika untuk keperluan darurat/maintenance.</div>
                    </div>
                </label>
            </div>

            <div style="display:flex;justify-content:flex-end;gap:0.5rem;">
                <button type="button" onclick="closeModeModal()" class="trx-btn-filter">Batal</button>
                <button type="submit" class="trx-btn-filter trx-btn-download">Simpan Mode MCP</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openModeModal() {
    document.getElementById('mcpModeModal').style.display = 'flex';
}
function closeModeModal() {
    document.getElementById('mcpModeModal').style.display = 'none';
}
document.getElementById('mcpModeModal').addEventListener('click', function(e) {
    if (e.target === this) closeModeModal();
});
</script>
@endpush

@endsection
