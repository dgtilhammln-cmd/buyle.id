<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <link rel="canonical" href="{{ $canonical }}">

    @if(!empty($config['theme5_favicon']))
        <link rel="icon" href="{{ asset('storage/' . $config['theme5_favicon']) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=4">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            -webkit-font-smoothing: antialiased;
        }
        .t5-auth-wrap {
            max-width: 480px;
            margin: 0 auto;
            padding: 3rem 1.15rem 4rem;
            min-height: 62vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .t5-auth-card {
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 2rem 1.65rem;
            box-shadow: 0 10px 32px rgba(15, 23, 42, 0.06);
            text-align: center;
        }
        .t5-auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.8rem;
            border-radius: 999px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #15803d;
            font-size: 0.74rem;
            font-weight: 600;
            margin-bottom: 1rem;
        }
        .t5-auth-title {
            font-size: 1.3rem;
            font-weight: 700;
            margin: 0 0 0.45rem;
            color: #0f172a;
            letter-spacing: -0.01em;
        }
        .t5-auth-sub {
            font-size: 0.84rem;
            color: #64748b;
            line-height: 1.55;
            margin: 0 0 1.5rem;
        }
        .t5-google-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            width: 100%;
            min-height: 50px;
            padding: 0.85rem 1.2rem;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            color: #0f172a;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.05);
            transition: all 0.2s ease;
        }
        .t5-google-btn:hover {
            border-color: #1eb349;
            background: #f0fdf4;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(30, 179, 73, 0.14);
        }
        .t5-auth-switch {
            margin-top: 1.25rem;
            padding-top: 1.1rem;
            border-top: 1px solid #f1f5f9;
            font-size: 0.8rem;
            color: #64748b;
        }
        .t5-auth-switch a {
            color: #15803d;
            font-weight: 600;
            text-decoration: none;
        }
        .t5-auth-switch a:hover { text-decoration: underline; }
        @media (max-width: 640px) {
            .t5-auth-wrap { padding: 2rem 0.9rem 3rem; }
            .t5-auth-card { padding: 1.5rem 1.2rem; }
        }
    </style>
</head>

<body>
    @include('bio.theme5.header', ['products' => $products, 'blocks' => $blocks, 'config' => $config, 'profile' => $profile, 'username' => $username])

    <main class="t5-auth-wrap">
        <div class="t5-auth-card">
            <span class="t5-auth-badge">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                Autentikasi Cepat &amp; Aman
            </span>

            <h1 class="t5-auth-title">
                {{ $mode === 'register' ? 'Daftar Akun Pembeli' : 'Masuk ke Akun Pembeli' }}
            </h1>
            <p class="t5-auth-sub">
                {{ $mode === 'register' ? 'Buat akun pembeli di ' . $bioName . ' cukup satu klik dengan Google untuk melacak pesanan & pengiriman Anda.' : 'Masuk ke portal pembeli ' . $bioName . ' menggunakan akun Google Anda untuk melihat profil dan status pesanan.' }}
            </p>

            @if(session('error'))
                <div style="background:#fef2f2; border:1px solid #fecaca; color:#991b1b; padding:0.75rem 0.9rem; border-radius:10px; font-size:0.8rem; margin-bottom:1rem; text-align:left;">
                    ⚠ {{ session('error') }}
                </div>
            @endif

            <a href="{{ $googleAuthUrl }}" class="t5-google-btn">
                <svg width="20" height="20" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96z"/>
                </svg>
                <span>{{ $mode === 'register' ? 'Daftar dengan Google' : 'Masuk dengan Google' }}</span>
            </a>

            <div class="t5-auth-switch">
                @if($mode === 'register')
                    Sudah punya akun? <a href="{{ $loginUrl }}">Masuk di sini</a>
                @else
                    Belum punya akun? <a href="{{ $registerUrl }}">Daftar dengan Google</a>
                @endif
            </div>
        </div>
    </main>

    @include('bio.theme5.footer', ['products' => $products, 'config' => $config, 'profile' => $profile, 'username' => $username])
</body>

</html>
