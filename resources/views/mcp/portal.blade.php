@extends('layouts.app')

@section('title', 'Konektor AI (MCP) - Buyle.id')

@section('content')
<style>
    .bmcp-wrap {
        min-height: calc(100vh - 140px);
        background: #f8fafc;
        padding: 40px 20px 64px;
        font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
        color: #0f172a;
    }
    .bmcp-container {
        max-width: 780px;
        margin: 0 auto;
    }
    .bmcp-topbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 24px;
    }
    .bmcp-back {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        text-decoration: none;
        transition: color 0.15s;
    }
    .bmcp-back:hover {
        color: #16a34a;
    }
    .bmcp-user-pill {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 999px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        color: #334155;
    }
    .bmcp-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #1eb349;
    }
    .bmcp-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 28px;
        margin-bottom: 18px;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
    }
    .bmcp-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #15803d;
        border: 1px solid #bbf7d0;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-transform: uppercase;
        padding: 5px 10px;
        border-radius: 999px;
        margin-bottom: 12px;
    }
    .bmcp-title {
        font-size: 24px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 8px;
        line-height: 1.3;
    }
    .bmcp-subtitle {
        font-size: 14px;
        color: #64748b;
        margin: 0;
        line-height: 1.6;
    }
    .bmcp-url-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 20px;
        padding: 12px 14px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
    }
    .bmcp-url-text {
        font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        word-break: break-all;
    }
    .bmcp-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
        border-radius: 10px;
        padding: 10px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: all 0.15s;
        white-space: nowrap;
        font-family: inherit;
    }
    .bmcp-btn-primary {
        background: #1eb349;
        color: #ffffff;
    }
    .bmcp-btn-primary:hover {
        background: #16a34a;
    }
    .bmcp-btn-outline {
        background: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
    }
    .bmcp-btn-outline:hover {
        background: #f1f5f9;
    }
    .bmcp-btn-danger-ghost {
        background: transparent;
        color: #dc2626;
        border: 1px solid #fecaca;
        padding: 6px 12px;
        font-size: 12px;
    }
    .bmcp-btn-danger-ghost:hover {
        background: #fef2f2;
    }
    .bmcp-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-top: 16px;
    }
    @media (max-width: 640px) {
        .bmcp-grid {
            grid-template-columns: 1fr;
        }
        .bmcp-card {
            padding: 20px;
        }
        .bmcp-url-box {
            flex-direction: column;
            align-items: stretch;
        }
    }
    .bmcp-feature {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        background: #ffffff;
    }
    .bmcp-feature-head {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 6px;
    }
    .bmcp-feature-desc {
        font-size: 12.5px;
        color: #64748b;
        line-height: 1.55;
        margin: 0;
    }
    .bmcp-section-title {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 6px;
    }
    .bmcp-alert {
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 13px;
        margin-bottom: 18px;
        border: 1px solid;
    }
    .bmcp-alert-success {
        background: #ecfdf5;
        border-color: #86efac;
        color: #14532d;
    }
    .bmcp-alert-error {
        background: #fef2f2;
        border-color: #fca5a5;
        color: #7f1d1d;
    }
    .bmcp-consent-box {
        border: 1.5px solid #1eb349;
        background: #ffffff;
    }
    .bmcp-perm-list {
        list-style: none;
        padding: 0;
        margin: 16px 0;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }
    .bmcp-perm-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 13px;
        color: #334155;
        line-height: 1.5;
    }
    .bmcp-steps {
        display: flex;
        flex-direction: column;
        gap: 10px;
        margin-top: 12px;
    }
    .bmcp-step {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        font-size: 13px;
        color: #475569;
        line-height: 1.55;
    }
    .bmcp-step-num {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: #ecfdf5;
        color: #16a34a;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .bmcp-input-row {
        display: flex;
        gap: 10px;
        margin-top: 12px;
    }
    .bmcp-input {
        flex: 1;
        min-width: 0;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        font-family: inherit;
        color: #0f172a;
        background: #ffffff;
    }
    .bmcp-input:focus {
        outline: none;
        border-color: #1eb349;
    }
    .bmcp-token-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 0;
        border-top: 1px solid #f1f5f9;
    }
    .bmcp-token-row:first-child {
        border-top: none;
    }
</style>

<div class="bmcp-wrap">
    <div class="bmcp-container">
        <div class="bmcp-topbar">
            <a href="{{ url('/creator/dashboard') }}" class="bmcp-back">
                ← Kembali ke Dashboard Kreator
            </a>
            @if(!empty($user))
                <div class="bmcp-user-pill">
                    <span class="bmcp-dot"></span>
                    <span>{{ $user->name }} ({{ $user->email }})</span>
                </div>
            @endif
        </div>

        @if(session('mcp_notice'))
            <div class="bmcp-alert bmcp-alert-success">
                {{ session('mcp_notice') }}
            </div>
        @endif

        @if(session('mcp_new_token'))
            <div class="bmcp-alert bmcp-alert-success">
                <div style="font-weight:700;margin-bottom:6px;">Bearer Token Baru Anda (simpan sekarang, tidak ditampilkan lagi):</div>
                <div class="bmcp-url-box" style="margin-top:8px;background:#ffffff;">
                    <span class="bmcp-url-text" id="mcpNewTokenVal">{{ session('mcp_new_token') }}</span>
                    <button type="button" class="bmcp-btn bmcp-btn-primary" onclick="copyText('mcpNewTokenVal', this)">Salin Token</button>
                </div>
            </div>
        @endif

        @if(($mode ?? '') === 'oauth_error')
            <div class="bmcp-card">
                <div class="bmcp-badge" style="background:#fef2f2;color:#b91c1c;border-color:#fecaca;">Permintaan Ditolak</div>
                <h1 class="bmcp-title">Koneksi OAuth Tidak Valid</h1>
                <p class="bmcp-subtitle">{{ $errorMessage ?? 'Permintaan otorisasi tidak dapat diproses.' }}</p>
                <div style="margin-top:20px;">
                    <a href="{{ route('mcp.endpoint') }}" class="bmcp-btn bmcp-btn-outline">Kembali ke Halaman Konektor MCP</a>
                </div>
            </div>
        @endif

        @if(($mode ?? '') === 'oauth_consent' && !empty($oauthClient))
            <div class="bmcp-card bmcp-consent-box">
                <div class="bmcp-badge">Persetujuan Koneksi AI</div>
                <h1 class="bmcp-title">Hubungkan {{ $oauthClient->client_name }} ke Akun Kreator Anda?</h1>
                <p class="bmcp-subtitle">
                    Dengan menyetujui, Anda mengizinkan <strong>{{ $oauthClient->client_name }}</strong> mengakses fitur kreator pada akun <strong>{{ $user->name }}</strong> saja.
                </p>

                <ul class="bmcp-perm-list">
                    <li class="bmcp-perm-item">
                        <span style="color:#16a34a;font-weight:700;">✓</span>
                        <span>Membuat &amp; memperbarui produk digital Anda (judul, kategori, harga, harga diskon, deskripsi, FAQ, thumbnail WebP otomatis, &amp; link Google Drive / Cloud).</span>
                    </li>
                    <li class="bmcp-perm-item">
                        <span style="color:#16a34a;font-weight:700;">✓</span>
                        <span>Membaca analitik penjualan, total order, kunjungan produk, serta ringkasan saldo toko Anda.</span>
                    </li>
                    <li class="bmcp-perm-item">
                        <span style="color:#16a34a;font-weight:700;">✓</span>
                        <span>Membaca &amp; mengubah pengaturan dasar storefront (nama toko, deskripsi, tautan sosial media, SEO).</span>
                    </li>
                    <li class="bmcp-perm-item">
                        <span style="color:#dc2626;font-weight:700;">✕</span>
                        <span><strong>Terkunci:</strong> AI tidak dapat mengakses penarikan saldo, rekening bank, password, PIN, admin panel, atau akun kreator lain.</span>
                    </li>
                </ul>

                <form method="POST" action="{{ route('mcp.oauth.approve') }}" style="display:flex;gap:10px;flex-wrap:wrap;margin-top:20px;">
                    @csrf
                    @foreach($oauthParams as $k => $v)
                        @if($v !== null)
                            <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                        @endif
                    @endforeach
                    <button type="submit" name="decision" value="approve" class="bmcp-btn bmcp-btn-primary">
                        Setujui &amp; Hubungkan AI
                    </button>
                    <button type="submit" name="decision" value="deny" class="bmcp-btn bmcp-btn-outline">
                        Batal
                    </button>
                </form>
            </div>
        @endif

        <div class="bmcp-card">
            <div class="bmcp-badge">MCP Creator Connector</div>
            <h1 class="bmcp-title">Integrasi AI untuk Kreator Buyle.id</h1>
            <p class="bmcp-subtitle">
                Hubungkan akun kreator Anda dengan <strong>Gemini, Claude, ChatGPT, atau klien MCP lainnya</strong>. Upload produk digital, salin link Google Drive dari AI, pantau penjualan, dan atur profil toko langsung lewat percakapan.
            </p>

            <div class="bmcp-url-box">
                <div>
                    <div style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;margin-bottom:2px;">URL Konektor MCP Khusus</div>
                    <div class="bmcp-url-text" id="mcpEndpointUrl">{{ $mcpEndpoint }}</div>
                </div>
                <button type="button" class="bmcp-btn bmcp-btn-primary" onclick="copyText('mcpEndpointUrl', this)">Salin URL</button>
            </div>

            <div class="bmcp-grid">
                <div class="bmcp-feature">
                    <div class="bmcp-feature-head">📦 Upload Produk Digital</div>
                    <p class="bmcp-feature-desc">Isi otomatis judul, tipe produk, skema harga, diskon, kategori, kelompok produk, deskripsi lengkap, FAQ, thumbnail WebP, hingga link akses Google Drive.</p>
                </div>
                <div class="bmcp-feature">
                    <div class="bmcp-feature-head">📊 Analitik &amp; Order</div>
                    <p class="bmcp-feature-desc">Tanyakan total order, GMV, produk terlaris, kunjungan halaman, serta ringkasan saldo tersedia tanpa membuka dashboard manual.</p>
                </div>
                <div class="bmcp-feature">
                    <div class="bmcp-feature-head">⚙️ Pengaturan Dasar Toko</div>
                    <p class="bmcp-feature-desc">Kelola kelompok produk, ubah nama toko, deskripsi kreator, status toko aktif, sosial media, dan metadata SEO secara instan.</p>
                </div>
                <div class="bmcp-feature">
                    <div class="bmcp-feature-head">🛡️ Isolasi Keamanan Berlapis</div>
                    <p class="bmcp-feature-desc">Akses dibatasi ketat hanya untuk akun kreator Anda. Penarikan dana, data bank, password/PIN, dan sistem inti tidak dapat disentuh AI.</p>
                </div>
            </div>
        </div>

        <div class="bmcp-card">
            <h2 class="bmcp-section-title">Cara Menghubungkan ke AI</h2>
            <p class="bmcp-subtitle">Cukup masukkan satu URL konektor tanpa perlu konfigurasi rumit.</p>
            <div class="bmcp-steps">
                <div class="bmcp-step">
                    <span class="bmcp-step-num">1</span>
                    <span>Buka pengaturan <strong>Custom Connector / MCP</strong> di Gemini, Claude, atau AI pilihan Anda, lalu masukkan URL <code>{{ $mcpEndpoint }}</code>.</span>
                </div>
                <div class="bmcp-step">
                    <span class="bmcp-step-num">2</span>
                    <span>Saat diminta autentikasi, login menggunakan akun Buyle.id Anda (email atau Google) lalu klik <strong>Setujui &amp; Hubungkan AI</strong>.</span>
                </div>
                <div class="bmcp-step">
                    <span class="bmcp-step-num">3</span>
                    <span>Mulai perintahkan AI, misalnya: <em>&ldquo;Upload produk digital E-Book Laravel harga Rp79.000 diskon Rp49.000 dengan link Google Drive saya berikut...&rdquo;</em></span>
                </div>
            </div>
        </div>

        <div class="bmcp-card">
            <h2 class="bmcp-section-title">Token Manual &amp; Koneksi Aktif</h2>
            <p class="bmcp-subtitle">Opsional: buat Bearer Token langsung jika klien AI Anda memakai header Authorization manual, atau cabut koneksi AI kapan saja.</p>

            <form method="POST" action="{{ route('mcp.tokens.store') }}" class="bmcp-input-row">
                @csrf
                <input type="text" name="name" class="bmcp-input" placeholder="Nama perangkat / AI (mis. Gemini Workspace)" required maxlength="80">
                <button type="submit" class="bmcp-btn bmcp-btn-outline">+ Buat Token</button>
            </form>

            @if($tokens->isNotEmpty())
                <div style="margin-top:18px;">
                    @foreach($tokens as $tok)
                        <div class="bmcp-token-row">
                            <div>
                                <div style="font-size:13.5px;font-weight:700;color:#0f172a;">{{ $tok->name }}</div>
                                <div style="font-size:12px;color:#64748b;margin-top:2px;">
                                    {{ $tok->client_id ? 'OAuth Connector' : 'Token Manual' }}
                                    · {{ number_format($tok->tool_calls_count) }} pemanggilan
                                    @if($tok->last_used_at)
                                        · Terakhir aktif {{ $tok->last_used_at->diffForHumans() }}
                                    @endif
                                </div>
                            </div>
                            <form method="POST" action="{{ route('mcp.tokens.destroy', $tok->id) }}" onsubmit="return confirm('Cabut akses konektor ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="bmcp-btn bmcp-btn-danger-ghost">Putuskan</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p style="font-size:12.5px;color:#94a3b8;margin:16px 0 0;">Belum ada AI yang terhubung ke akun Anda.</p>
            @endif
        </div>
    </div>
</div>

<script>
    function copyText(elId, btn) {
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
