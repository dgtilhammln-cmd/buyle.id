<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Konektor AI (MCP) – buyle.id</title>

    @php
        $layoutSettings = \App\Models\Setting::getAllAsArray();
        $logo = $layoutSettings['logo'] ?? null;
        $favicon = !empty($layoutSettings['favicon'])
            ? asset('storage/' . ltrim($layoutSettings['favicon'], '/'))
            : asset('favicon.ico');
        $isConsentMode = in_array($mode ?? 'dashboard', ['oauth_consent', 'oauth_error'], true);
        $avatarUrl = !empty($user) ? $user->avatar_url : null;
        $displayName = !empty($user) ? ($user->creatorProfile?->store_name ?: $user->name) : 'Kreator';
    @endphp

    <link rel="icon" href="{{ $favicon }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html, body {
            min-height: 100%;
            width: 100%;
            background-color: #F0F9FF;
            color: #0F172A;
            font-family: 'Montserrat', -apple-system, BlinkMacSystemFont, sans-serif;
            overflow-x: hidden;
            -webkit-text-size-adjust: 100%;
        }

        body {
            position: relative;
            padding: 24px 16px 48px;
            @if($isConsentMode)
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            @endif
        }

        .bmcp-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            background:
                radial-gradient(circle at 0% 0%, rgba(56, 189, 248, 0.22) 0%, transparent 55%),
                radial-gradient(circle at 100% 100%, rgba(30, 179, 73, 0.18) 0%, transparent 55%);
        }

        .bmcp-container {
            position: relative;
            z-index: 1;
            width: 100%;
            margin: 0 auto;
            max-width: {{ $isConsentMode ? '460px' : '720px' }};
        }

        .bmcp-logo-wrap {
            text-align: center;
            margin-bottom: 18px;
        }
        .bmcp-logo-wrap img {
            height: 36px;
            width: auto;
            object-fit: contain;
        }
        .bmcp-logo-text {
            font-size: 26px;
            font-weight: 800;
            color: #0F172A;
            text-decoration: none;
            letter-spacing: -0.02em;
        }

        .bmcp-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 18px;
            flex-wrap: wrap;
        }
        .bmcp-brand-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }
        .bmcp-brand-left img {
            height: 30px;
            width: auto;
            display: block;
        }
        .bmcp-back {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 12.5px;
            font-weight: 600;
            color: #475569;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid #E2E8F0;
            transition: all 0.15s;
        }
        .bmcp-back:hover {
            color: #16A34A;
            border-color: #BBF7D0;
        }

        .bmcp-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            max-width: 100%;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            color: #334155;
        }
        .bmcp-user-pill span.bmcp-email {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            max-width: 220px;
        }
        .bmcp-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #1EB349;
            flex-shrink: 0;
        }

        .bmcp-card {
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-radius: 22px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 18px 40px rgba(30, 179, 73, 0.06), 0 4px 12px rgba(15, 23, 42, 0.03);
        }
        .bmcp-consent-card {
            border-color: #BBF7D0;
            padding: 26px 24px;
        }

        .bmcp-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #ECFDF5;
            color: #15803D;
            border: 1px solid #BBF7D0;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            padding: 5px 11px;
            border-radius: 999px;
            margin-bottom: 12px;
        }

        .bmcp-title {
            font-size: 20px;
            font-weight: 700;
            color: #0F172A;
            line-height: 1.3;
            margin-bottom: 8px;
        }
        .bmcp-subtitle {
            font-size: 13.5px;
            color: #64748B;
            line-height: 1.6;
        }

        .bmcp-account-chip {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #F8FAFC;
            border: 1px solid #E2E8F0;
            border-radius: 12px;
            padding: 10px 12px;
            margin-top: 14px;
        }
        .bmcp-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #1EB349;
            color: #FFFFFF;
            font-size: 14px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
            border: 1.5px solid #E2E8F0;
        }
        .bmcp-avatar-img {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            flex-shrink: 0;
            border: 1.5px solid #E2E8F0;
        }
        .bmcp-pill-avatar {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        .bmcp-pill-initial {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #1EB349;
            color: #FFFFFF;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .bmcp-account-meta {
            min-width: 0;
        }
        .bmcp-account-name {
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .bmcp-account-email {
            font-size: 11.5px;
            color: #64748B;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .bmcp-perm-list {
            list-style: none;
            margin: 16px 0 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .bmcp-perm-item {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12.5px;
            color: #334155;
            line-height: 1.5;
        }
        .bmcp-perm-icon {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .bmcp-perm-allow { background: #DCFCE7; color: #15803D; }
        .bmcp-perm-deny { background: #FEE2E2; color: #B91C1C; }

        .bmcp-btn-row {
            display: flex;
            gap: 10px;
        }
        .bmcp-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border: none;
            border-radius: 12px;
            padding: 12px 18px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.15s;
            font-family: inherit;
            white-space: nowrap;
        }
        .bmcp-btn-primary {
            background: #1EB349;
            color: #FFFFFF;
            flex: 1;
        }
        .bmcp-btn-primary:hover { background: #16A34A; }
        .bmcp-btn-outline {
            background: #FFFFFF;
            color: #334155;
            border: 1px solid #CBD5E1;
        }
        .bmcp-btn-outline:hover { background: #F1F5F9; }
        .bmcp-btn-danger-ghost {
            background: #FFFFFF;
            color: #DC2626;
            border: 1px solid #FECACA;
            padding: 8px 12px;
            font-size: 12px;
            border-radius: 10px;
        }
        .bmcp-btn-danger-ghost:hover { background: #FEF2F2; }

        .bmcp-url-box {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-top: 18px;
            padding: 12px 14px;
            background: #F8FAFC;
            border: 1px solid #CBD5E1;
            border-radius: 14px;
        }
        .bmcp-url-meta {
            min-width: 0;
            flex: 1;
        }
        .bmcp-url-label {
            font-size: 10.5px;
            font-weight: 700;
            color: #64748B;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 3px;
        }
        .bmcp-url-text {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 13px;
            font-weight: 600;
            color: #0F172A;
            word-break: break-all;
        }

        .bmcp-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            margin-top: 18px;
        }
        .bmcp-feature {
            border: 1px solid #E2E8F0;
            border-radius: 14px;
            padding: 14px 15px;
            background: #FAFCFF;
        }
        .bmcp-feature-head {
            font-size: 13.5px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 5px;
        }
        .bmcp-feature-desc {
            font-size: 12px;
            color: #64748B;
            line-height: 1.55;
        }

        .bmcp-section-title {
            font-size: 15px;
            font-weight: 700;
            color: #0F172A;
            margin-bottom: 4px;
        }
        .bmcp-steps {
            display: flex;
            flex-direction: column;
            gap: 11px;
            margin-top: 14px;
        }
        .bmcp-step {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 12.5px;
            color: #475569;
            line-height: 1.55;
        }
        .bmcp-step-num {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #ECFDF5;
            color: #16A34A;
            font-size: 11.5px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .bmcp-step code {
            background: #F1F5F9;
            padding: 1px 6px;
            border-radius: 6px;
            font-size: 11.5px;
            word-break: break-all;
        }

        .bmcp-alert {
            border-radius: 14px;
            padding: 13px 15px;
            font-size: 12.5px;
            margin-bottom: 16px;
            border: 1px solid #86EFAC;
            background: #ECFDF5;
            color: #14532D;
        }

        .bmcp-input-row {
            display: flex;
            gap: 10px;
            margin-top: 14px;
        }
        .bmcp-input {
            flex: 1;
            min-width: 0;
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            padding: 11px 14px;
            font-size: 13.5px;
            font-family: inherit;
            color: #0F172A;
            background: #FFFFFF;
        }
        .bmcp-input:focus {
            outline: none;
            border-color: #1EB349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
        }

        .bmcp-token-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 12px 0;
            border-top: 1px solid #F1F5F9;
        }
        .bmcp-token-row:first-child { border-top: none; }
        .bmcp-token-info { min-width: 0; }
        .bmcp-token-name {
            font-size: 13px;
            font-weight: 700;
            color: #0F172A;
            word-break: break-word;
        }
        .bmcp-token-meta {
            font-size: 11.5px;
            color: #64748B;
            margin-top: 2px;
            line-height: 1.45;
        }

        .bmcp-footer-note {
            text-align: center;
            font-size: 11.5px;
            color: #64748B;
            margin-top: 14px;
        }
        .bmcp-footer-note a {
            color: #16A34A;
            font-weight: 600;
            text-decoration: none;
        }

        @media (max-width: 600px) {
            body {
                padding: 16px 12px 36px;
            }
            .bmcp-card, .bmcp-consent-card {
                padding: 18px 16px;
                border-radius: 18px;
            }
            .bmcp-title {
                font-size: 18px;
            }
            .bmcp-grid {
                grid-template-columns: 1fr;
            }
            .bmcp-url-box,
            .bmcp-input-row,
            .bmcp-btn-row,
            .bmcp-token-row {
                flex-direction: column;
                align-items: stretch;
            }
            .bmcp-input {
                font-size: 16px;
            }
            .bmcp-user-pill {
                width: 100%;
                justify-content: flex-start;
            }
            .bmcp-user-pill span.bmcp-email {
                max-width: none;
            }
            .bmcp-btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="bmcp-bg"></div>

    <div class="bmcp-container">
        @if($isConsentMode)
            <div class="bmcp-logo-wrap">
                @if($logo)
                    <img src="{{ asset('storage/' . $logo) }}" alt="buyle.id">
                @else
                    <a href="{{ url('/') }}" class="bmcp-logo-text">buyle<span style="color:#1EB349;">.id</span></a>
                @endif
            </div>

            @if($errors->any())
                <div class="bmcp-alert" style="background:#FEF2F2;border-color:#FECACA;color:#991B1B;">
                    @foreach($errors->all() as $err)
                        <div>{{ $err }}</div>
                    @endforeach
                </div>
            @endif

            @if(($mode ?? '') === 'oauth_error')
                <div class="bmcp-card bmcp-consent-card">
                    <div class="bmcp-badge" style="background:#FEF2F2;color:#B91C1C;border-color:#FECACA;">Permintaan Ditolak</div>
                    <h1 class="bmcp-title">Koneksi OAuth Tidak Valid</h1>
                    <p class="bmcp-subtitle">{{ $errorMessage ?? 'Permintaan otorisasi tidak dapat diproses.' }}</p>
                    <div style="margin-top:18px;">
                        <a href="{{ route('mcp.endpoint') }}" class="bmcp-btn bmcp-btn-outline" style="width:100%;">Ke Halaman Konektor MCP</a>
                    </div>
                </div>
            @elseif(($mode ?? '') === 'oauth_consent' && !empty($oauthClient))
                <div class="bmcp-card bmcp-consent-card">
                    <div class="bmcp-badge">Persetujuan Koneksi AI</div>
                    <h1 class="bmcp-title">Hubungkan {{ $oauthClient->client_name }} ke Akun Kreator?</h1>
                    <p class="bmcp-subtitle">
                        Anda akan memberi akses kreator kepada <strong>{{ $oauthClient->client_name }}</strong> untuk mengelola produk digital &amp; memantau toko Anda.
                    </p>

                    @if(!empty($user))
                        <div class="bmcp-account-chip">
                            @if($avatarUrl)
                                <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="bmcp-avatar-img" referrerpolicy="no-referrer"
                                     onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                                <div class="bmcp-avatar" style="display:none;">{{ strtoupper(substr($displayName, 0, 1)) }}</div>
                            @else
                                <div class="bmcp-avatar">{{ strtoupper(substr($displayName, 0, 1)) }}</div>
                            @endif
                            <div class="bmcp-account-meta">
                                <div class="bmcp-account-name">{{ $displayName }}</div>
                                <div class="bmcp-account-email">{{ $user->email }}</div>
                            </div>
                        </div>
                    @endif

                    <ul class="bmcp-perm-list">
                        <li class="bmcp-perm-item">
                            <span class="bmcp-perm-icon bmcp-perm-allow">✓</span>
                            <span>Buat &amp; ubah produk digital Anda (kategori, harga, diskon, deskripsi, thumbnail WebP, &amp; link Google Drive).</span>
                        </li>
                        <li class="bmcp-perm-item">
                            <span class="bmcp-perm-icon bmcp-perm-allow">✓</span>
                            <span>Lihat analitik penjualan, total order, kunjungan, dan ringkasan saldo toko Anda.</span>
                        </li>
                        <li class="bmcp-perm-item">
                            <span class="bmcp-perm-icon bmcp-perm-allow">✓</span>
                            <span>Ubah info dasar storefront (nama toko, deskripsi, sosial media, SEO).</span>
                        </li>
                    </ul>

                    <form method="POST" action="{{ route('mcp.oauth.approve') }}" class="bmcp-btn-row">
                        @csrf
                        @foreach($oauthParams as $k => $v)
                            @if($v !== null)
                                <input type="hidden" name="{{ $k }}" value="{{ $v }}">
                            @endif
                        @endforeach
                        <button type="submit" name="decision" value="approve" class="bmcp-btn bmcp-btn-primary">
                            Setujui &amp; Hubungkan
                        </button>
                        <button type="submit" name="decision" value="deny" class="bmcp-btn bmcp-btn-outline">
                            Batal
                        </button>
                    </form>
                </div>
            @endif

            <div class="bmcp-footer-note">
                Kelola koneksi AI kapan saja di <a href="{{ route('mcp.endpoint') }}">buyle.id/mcp</a>
            </div>
        @else
            <div class="bmcp-topbar">
                <div class="bmcp-brand-left">
                    @if($logo)
                        <a href="{{ url('/') }}">
                            <img src="{{ asset('storage/' . $logo) }}" alt="buyle.id">
                        </a>
                    @else
                        <a href="{{ url('/') }}" class="bmcp-logo-text" style="font-size:20px;">buyle<span style="color:#1EB349;">.id</span></a>
                    @endif
                    <a href="{{ url('/creator/dashboard') }}" class="bmcp-back">← Dashboard</a>
                </div>
                @if(!empty($user))
                    <div class="bmcp-user-pill">
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="{{ $displayName }}" class="bmcp-pill-avatar" referrerpolicy="no-referrer"
                                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex';">
                            <span class="bmcp-pill-initial" style="display:none;">{{ strtoupper(substr($displayName, 0, 1)) }}</span>
                        @else
                            <span class="bmcp-pill-initial">{{ strtoupper(substr($displayName, 0, 1)) }}</span>
                        @endif
                        <span class="bmcp-email">{{ $displayName }} · {{ $user->email }}</span>
                    </div>
                @endif
            </div>

            @if(session('mcp_notice'))
                <div class="bmcp-alert">{{ session('mcp_notice') }}</div>
            @endif

            @if(session('mcp_new_token'))
                <div class="bmcp-alert">
                    <div style="font-weight:700;margin-bottom:6px;">Bearer Token Baru Anda (salin sekarang, hanya tampil sekali):</div>
                    <div class="bmcp-url-box" style="margin-top:8px;background:#FFFFFF;">
                        <div class="bmcp-url-meta">
                            <div class="bmcp-url-text" id="mcpNewTokenVal">{{ session('mcp_new_token') }}</div>
                        </div>
                        <button type="button" class="bmcp-btn bmcp-btn-primary" style="flex:0 0 auto;" onclick="copyText('mcpNewTokenVal', this)">Salin Token</button>
                    </div>
                </div>
            @endif

            <div class="bmcp-card">
                <div class="bmcp-badge">MCP Creator Connector</div>
                <h1 class="bmcp-title">Integrasi AI untuk Kreator Buyle.id</h1>
                <p class="bmcp-subtitle">
                    Hubungkan akun kreator Anda ke <strong>Gemini, Claude, ChatGPT, atau klien MCP</strong>. Upload produk digital lengkap beserta link Google Drive cukup lewat chat.
                </p>

                <div class="bmcp-url-box">
                    <div class="bmcp-url-meta">
                        <div class="bmcp-url-label">URL Konektor MCP Khusus</div>
                        <div class="bmcp-url-text" id="mcpEndpointUrl">{{ $mcpEndpoint }}</div>
                    </div>
                    <button type="button" class="bmcp-btn bmcp-btn-primary" style="flex:0 0 auto;" onclick="copyText('mcpEndpointUrl', this)">Salin URL</button>
                </div>

                <div class="bmcp-grid">
                    <div class="bmcp-feature">
                        <div class="bmcp-feature-head">📦 Upload Produk Digital</div>
                        <p class="bmcp-feature-desc">Isi judul, kategori, harga, diskon, deskripsi, FAQ, thumbnail WebP otomatis, &amp; link Google Drive tervalidasi.</p>
                    </div>
                    <div class="bmcp-feature">
                        <div class="bmcp-feature-head">📊 Analitik &amp; Order</div>
                        <p class="bmcp-feature-desc">Cek total order, GMV, produk terlaris, kunjungan, &amp; saldo tersedia akun Anda secara langsung.</p>
                    </div>
                    <div class="bmcp-feature">
                        <div class="bmcp-feature-head">⚙️ Pengaturan Web &amp; Bio</div>
                        <p class="bmcp-feature-desc">Kelola tema Link-in-Bio &amp; Website (theme1–5), tambah/ubah blok link, atur warna, sosmed, &amp; SEO toko.</p>
                    </div>
                    <div class="bmcp-feature">
                        <div class="bmcp-feature-head">🛡️ Khusus Akun Anda</div>
                        <p class="bmcp-feature-desc">Koneksi terhubung langsung ke akun kreator Anda dan dapat diputuskan kapan saja.</p>
                    </div>
                </div>
            </div>

            <div class="bmcp-card">
                <h2 class="bmcp-section-title">Cara Menghubungkan</h2>
                <p class="bmcp-subtitle">Masuk dengan akun Buyle Anda tanpa perlu setup akun baru.</p>
                <div class="bmcp-steps">
                    <div class="bmcp-step">
                        <span class="bmcp-step-num">1</span>
                        <span>Masukkan URL <code>{{ $mcpEndpoint }}</code> ke menu Custom Connector / MCP di Gemini, Claude, atau AI Anda.</span>
                    </div>
                    <div class="bmcp-step">
                        <span class="bmcp-step-num">2</span>
                        <span>Login dengan akun Buyle.id Anda (Email atau Google) lalu klik <strong>Setujui &amp; Hubungkan</strong>.</span>
                    </div>
                    <div class="bmcp-step">
                        <span class="bmcp-step-num">3</span>
                        <span>Perintahkan AI mengupload produk beserta link Google Drive Anda untuk dipublikasikan otomatis.</span>
                    </div>
                </div>
            </div>

            <div class="bmcp-card">
                <h2 class="bmcp-section-title">Token Manual &amp; Koneksi Aktif</h2>
                <p class="bmcp-subtitle">Opsional untuk AI yang memakai header Authorization manual, atau putuskan koneksi kapan saja.</p>

                <form method="POST" action="{{ route('mcp.tokens.store') }}" class="bmcp-input-row">
                    @csrf
                    <input type="text" name="name" class="bmcp-input" placeholder="Nama perangkat / AI (mis. Gemini Studio)" required maxlength="80">
                    <button type="submit" class="bmcp-btn bmcp-btn-outline">+ Buat Token</button>
                </form>

                @if($tokens->isNotEmpty())
                    <div style="margin-top:16px;">
                        @foreach($tokens as $tok)
                            <div class="bmcp-token-row">
                                <div class="bmcp-token-info">
                                    <div class="bmcp-token-name">{{ $tok->name }}</div>
                                    <div class="bmcp-token-meta">
                                        {{ $tok->client_id ? 'OAuth Connector' : 'Token Manual' }}
                                        · {{ number_format($tok->tool_calls_count) }} pemanggilan
                                        @if($tok->last_used_at)
                                            · Aktif {{ $tok->last_used_at->diffForHumans() }}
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
                    <p style="font-size:12.5px;color:#94A3B8;margin-top:14px;">Belum ada AI yang terhubung ke akun Anda.</p>
                @endif
            </div>
        @endif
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
</body>
</html>
