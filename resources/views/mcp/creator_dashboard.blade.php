@extends('creator.layout')

@section('title', 'Konektor AI (MCP) – buyle.id')
@section('page_title', 'Konektor AI (MCP)')
@section('page_subtitle', 'Hubungkan akun kreator Anda ke Gemini, Claude, atau AI lainnya')

@php
    $creatorProfile = $user->creatorProfile;
    $displayName = $creatorProfile?->store_name ?: $user->name;
    $avatarUrl = $user->avatar_url;
@endphp

@section('styles')
<style>
    .mcp-cr-root {
        width: 100%;
        max-width: 1140px;
        margin: 0 auto;
        padding-bottom: 2rem;
    }

    .mcp-cr-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.15rem;
    }

    @media (min-width: 992px) {
        .mcp-cr-grid {
            grid-template-columns: 1.15fr 0.85fr;
            gap: 1.5rem;
            align-items: start;
        }
    }

    .mcp-cr-col {
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
        min-width: 0;
    }

    /* Sama persis dengan .nina-balance-card di creator/dashboard */
    .mcp-hero-card {
        background: linear-gradient(180deg, #ffffff 0%, #f0fdf4 100%);
        border-radius: 28px;
        padding: 1.5rem 1.4rem;
        box-shadow: 0 4px 20px rgba(30, 179, 73, 0.05), 0 1px 3px rgba(0, 0, 0, 0.02);
        border: 1px solid rgba(187, 247, 208, 0.75);
    }

    .mcp-card {
        background: #ffffff;
        border-radius: 26px;
        padding: 1.35rem 1.35rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 4px 16px rgba(15, 23, 42, 0.03);
    }

    .mcp-profile-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1.1rem;
        flex-wrap: wrap;
    }

    .mcp-profile-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 0;
    }

    .mcp-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #bbf7d0;
        flex-shrink: 0;
    }

    .mcp-avatar-initial {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #1eb349;
        color: #ffffff;
        font-weight: 700;
        font-size: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .mcp-badge-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: #dcfce7;
        color: #15803d;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.32rem 0.75rem;
        border-radius: 999px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .mcp-url-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 16px;
        padding: 0.75rem 0.9rem;
        margin-top: 1rem;
    }

    .mcp-url-meta {
        min-width: 0;
        flex: 1;
    }

    .mcp-url-lbl {
        font-size: 0.65rem;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-bottom: 2px;
    }

    .mcp-url-val {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 0.85rem;
        font-weight: 700;
        color: #0f172a;
        word-break: break-all;
    }

    .mcp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        border: none;
        border-radius: 999px;
        padding: 0.65rem 1.15rem;
        font-size: 0.8rem;
        font-weight: 700;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
    }

    .mcp-btn-green {
        background: #1eb349;
        color: #ffffff;
    }
    .mcp-btn-green:hover {
        background: #16933c;
    }

    .mcp-btn-dark {
        background: #181d27;
        color: #ffffff;
    }
    .mcp-btn-dark:hover {
        background: #0f172a;
    }

    .mcp-btn-revoke {
        background: #ffffff;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 0.45rem 0.85rem;
        font-size: 0.75rem;
    }
    .mcp-btn-revoke:hover {
        background: #fef2f2;
    }

    .mcp-feat-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 0.75rem;
        margin-top: 1.15rem;
    }

    .mcp-feat-item {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.9rem;
    }

    .mcp-feat-title {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.35rem;
    }

    .mcp-feat-desc {
        font-size: 0.73rem;
        color: #64748b;
        line-height: 1.5;
        margin: 0;
    }

    .mcp-sec-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 0.25rem;
    }

    .mcp-sec-sub {
        font-size: 0.76rem;
        color: #64748b;
        line-height: 1.5;
        margin: 0;
    }

    .mcp-steps {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        margin-top: 0.95rem;
    }

    .mcp-step {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        font-size: 0.78rem;
        color: #334155;
        line-height: 1.5;
    }

    .mcp-step-num {
        width: 22px;
        height: 22px;
        border-radius: 50%;
        background: #dcfce7;
        color: #15803d;
        font-size: 0.72rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .mcp-form-row {
        display: flex;
        gap: 0.6rem;
        margin-top: 0.95rem;
    }

    .mcp-input {
        flex: 1;
        min-width: 0;
        border: 1.5px solid #cbd5e1;
        border-radius: 14px;
        padding: 0.65rem 0.9rem;
        font-size: 0.82rem;
        font-family: inherit;
        color: #0f172a;
        background: #ffffff;
    }
    .mcp-input:focus {
        outline: none;
        border-color: #1eb349;
    }

    .mcp-token-list {
        margin-top: 1rem;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .mcp-token-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.8rem 0.95rem;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .mcp-alert {
        border-radius: 18px;
        padding: 0.9rem 1.1rem;
        font-size: 0.8rem;
        font-weight: 600;
        margin-bottom: 1rem;
        border: 1px solid #86efac;
        background: #ecfdf5;
        color: #14532d;
    }

    @media (max-width: 640px) {
        .mcp-hero-card,
        .mcp-card {
            padding: 1.15rem 1rem;
            border-radius: 22px;
        }
        .mcp-feat-grid {
            grid-template-columns: 1fr;
        }
        .mcp-url-bar,
        .mcp-form-row,
        .mcp-token-item {
            flex-direction: column;
            align-items: stretch;
        }
        .mcp-btn {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')
<div class="mcp-cr-root">

    @if(session('mcp_notice'))
        <div class="mcp-alert">{{ session('mcp_notice') }}</div>
    @endif

    @if(session('mcp_new_token'))
        <div class="mcp-alert">
            <div style="margin-bottom:6px;">Bearer Token Baru Anda (salin sekarang, hanya tampil sekali):</div>
            <div class="mcp-url-bar" style="margin-top:0;">
                <div class="mcp-url-meta">
                    <div class="mcp-url-val" id="mcpNewTokenVal">{{ session('mcp_new_token') }}</div>
                </div>
                <button type="button" class="mcp-btn mcp-btn-green" onclick="copyMcpText('mcpNewTokenVal', this)">Salin Token</button>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="mcp-alert" style="background:#fef2f2;border-color:#fecaca;color:#991b1b;">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="mcp-cr-grid">
        {{-- Kolom Kiri: Hero & Kemampuan MCP --}}
        <div class="mcp-cr-col">
            <div class="mcp-hero-card">
                <div class="mcp-profile-row">
                    <div class="mcp-profile-left">
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="mcp-avatar" referrerpolicy="no-referrer"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <div class="mcp-avatar-initial" style="display:none;">{{ strtoupper(substr($displayName, 0, 1)) }}</div>
                        @else
                            <div class="mcp-avatar-initial">{{ strtoupper(substr($displayName, 0, 1)) }}</div>
                        @endif
                        <div style="min-width:0;">
                            <div style="font-size:0.95rem;font-weight:700;color:#0f172a;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $displayName }}</div>
                            <div style="font-size:0.74rem;color:#64748b;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $user->email }}</div>
                        </div>
                    </div>
                    <span class="mcp-badge-pill">MCP Aktif</span>
                </div>

                <h2 style="font-size:1.15rem;font-weight:800;color:#0f172a;margin:0 0 0.35rem;">Integrasi AI untuk Kreator Buyle.id</h2>
                <p class="mcp-sec-sub">
                    Hubungkan akun Anda ke <strong>Gemini, Claude, atau ChatGPT</strong>. Upload produk digital (termasuk cover &amp; file dari Google Drive), pantau penjualan, serta kelola Web &amp; Link-in-Bio langsung lewat percakapan AI.
                </p>

                <div class="mcp-url-bar">
                    <div class="mcp-url-meta">
                        <div class="mcp-url-lbl">URL Konektor MCP Khusus</div>
                        <div class="mcp-url-val" id="mcpEndpointUrl">{{ $mcpEndpoint }}</div>
                    </div>
                    <button type="button" class="mcp-btn mcp-btn-green" onclick="copyMcpText('mcpEndpointUrl', this)">Salin URL</button>
                </div>

                <div class="mcp-feat-grid">
                    <div class="mcp-feat-item">
                        <div class="mcp-feat-title">
                            <i class="ph-bold ph-package" style="color:#1eb349;"></i>
                            Upload Produk Digital
                        </div>
                        <p class="mcp-feat-desc">Judul, kategori, harga, diskon, deskripsi, FAQ, cover Google Drive / WebP otomatis, &amp; link produk.</p>
                    </div>

                    <div class="mcp-feat-item">
                        <div class="mcp-feat-title">
                            <i class="ph-bold ph-chart-line-up" style="color:#1eb349;"></i>
                            Analitik &amp; Order
                        </div>
                        <p class="mcp-feat-desc">Cek total order, GMV, produk terlaris, kunjungan halaman, &amp; saldo tersedia akun Anda.</p>
                    </div>

                    <div class="mcp-feat-item">
                        <div class="mcp-feat-title">
                            <i class="ph-bold ph-browser" style="color:#1eb349;"></i>
                            Web &amp; Link-in-Bio
                        </div>
                        <p class="mcp-feat-desc">Atur tema (theme1–5), tambah/ubah blok link &amp; produk bio, warna, sosmed, &amp; SEO toko.</p>
                    </div>

                    <div class="mcp-feat-item">
                        <div class="mcp-feat-title">
                            <i class="ph-bold ph-shield-check" style="color:#1eb349;"></i>
                            Khusus Akun Anda
                        </div>
                        <p class="mcp-feat-desc">Terhubung eksklusif ke akun kreator Anda dan dapat diputuskan kapan saja dalam 1 klik.</p>
                    </div>
                </div>
            </div>

            <div class="mcp-card">
                <h3 class="mcp-sec-title">Cara Menghubungkan ke AI</h3>
                <p class="mcp-sec-sub">Gunakan akun Buyle Anda tanpa perlu mendaftar akun baru.</p>
                <div class="mcp-steps">
                    <div class="mcp-step">
                        <span class="mcp-step-num">1</span>
                        <span>Buka pengaturan <strong>Custom Connector / MCP</strong> di Gemini, Claude, atau AI Anda, lalu masukkan URL <code style="background:#f1f5f9;padding:1px 6px;border-radius:6px;word-break:break-all;">{{ $mcpEndpoint }}</code>.</span>
                    </div>
                    <div class="mcp-step">
                        <span class="mcp-step-num">2</span>
                        <span>Login dengan akun Buyle.id Anda (Email atau Google) lalu klik <strong>Setujui &amp; Hubungkan</strong>.</span>
                    </div>
                    <div class="mcp-step">
                        <span class="mcp-step-num">3</span>
                        <span>Perintahkan AI mengupload produk, memasang cover Google Drive, atau mengatur Link-in-Bio Anda secara otomatis.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Token Manual & Koneksi Aktif --}}
        <div class="mcp-cr-col">
            <div class="mcp-card">
                <h3 class="mcp-sec-title">Token Manual &amp; Koneksi Aktif</h3>
                <p class="mcp-sec-sub">Buat Bearer Token untuk klien AI manual atau cabut koneksi AI yang sedang aktif.</p>

                <form method="POST" action="{{ route('mcp.tokens.store') }}" class="mcp-form-row">
                    @csrf
                    <input type="text" name="name" class="mcp-input" placeholder="Nama AI / perangkat (mis. Claude Desktop)" required maxlength="80">
                    <button type="submit" class="mcp-btn mcp-btn-dark">+ Buat Token</button>
                </form>

                @if($tokens->isNotEmpty())
                    <div class="mcp-token-list">
                        @foreach($tokens as $tok)
                            <div class="mcp-token-item">
                                <div style="min-width:0;">
                                    <div style="font-size:0.83rem;font-weight:700;color:#0f172a;word-break:break-word;">{{ $tok->name }}</div>
                                    <div style="font-size:0.72rem;color:#64748b;margin-top:2px;">
                                        {{ $tok->client_id ? 'OAuth Connector' : 'Token Manual' }}
                                        &bull; {{ number_format($tok->tool_calls_count) }} pemanggilan
                                        @if($tok->last_used_at)
                                            &bull; Aktif {{ $tok->last_used_at->diffForHumans() }}
                                        @endif
                                    </div>
                                </div>
                                <form method="POST" action="{{ route('mcp.tokens.destroy', $tok->id) }}" onsubmit="return confirm('Putuskan koneksi AI ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="mcp-btn mcp-btn-revoke">Putuskan</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="margin-top:1.15rem;padding:1.25rem;text-align:center;border:1px dashed #cbd5e1;border-radius:16px;font-size:0.78rem;color:#94a3b8;">
                        Belum ada AI yang terhubung ke akun Anda.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function copyMcpText(elId, btn) {
        var el = document.getElementById(elId);
        if (!el) return;
        navigator.clipboard.writeText(el.textContent.trim()).then(function () {
            var old = btn.textContent;
            btn.textContent = 'Tersalin!';
            setTimeout(function () { btn.textContent = old; }, 1600);
        });
    }
</script>
@endsection
