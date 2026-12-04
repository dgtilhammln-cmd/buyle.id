<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDesc }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="canonical" href="{{ $canonical }}">

    @if(!empty($config['theme5_favicon']))
        <link rel="icon" href="{{ asset('storage/' . $config['theme5_favicon']) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}?v=4">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=4">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --t5-emerald: #1eb349;
            --t5-emerald-dark: #15803d;
            --t5-emerald-light: #f0fdf4;
            --t5-emerald-border: #bbf7d0;
            --t5-slate-900: #0f172a;
            --t5-slate-700: #334155;
            --t5-slate-600: #475569;
            --t5-slate-500: #64748b;
            --t5-slate-200: #e2e8f0;
            --t5-bg: #f8fafc;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Montserrat', system-ui, -apple-system, sans-serif;
            background: var(--t5-bg);
            color: var(--t5-slate-900);
            -webkit-font-smoothing: antialiased;
        }
        .t5-cart-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.75rem 1.25rem 5.5rem;
            min-height: 62vh;
        }
        .t5-breadcrumb {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.45rem;
            font-size: 0.8rem;
            color: var(--t5-slate-500);
            margin-bottom: 1.25rem;
        }
        .t5-breadcrumb a {
            color: var(--t5-slate-600);
            text-decoration: none;
            font-weight: 500;
        }
        .t5-breadcrumb a:hover { color: var(--t5-emerald-dark); }
        .t5-page-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--t5-slate-900);
            letter-spacing: -0.015em;
            margin: 0 0 0.3rem;
        }
        .t5-page-sub {
            font-size: 0.86rem;
            color: var(--t5-slate-500);
            margin: 0 0 1.5rem;
        }
        .t5-alert {
            padding: 0.9rem 1.1rem;
            border-radius: 12px;
            font-size: 0.86rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }
        .t5-alert-success { background: #ecfdf5; border: 1px solid #a7f3d0; color: #065f46; }
        .t5-alert-error { background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; }

        .t5-cart-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.65fr) minmax(0, 1fr);
            gap: 1.5rem;
            align-items: start;
        }
        .t5-card {
            background: #ffffff;
            border: 1px solid var(--t5-slate-200);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }
        .t5-cart-item {
            display: flex;
            gap: 1rem;
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid #f1f5f9;
            align-items: flex-start;
        }
        .t5-cart-item:last-child { border-bottom: none; }
        .t5-item-thumb {
            width: 82px;
            height: 82px;
            border-radius: 12px;
            object-fit: cover;
            background: #f1f5f9;
            border: 1px solid var(--t5-slate-200);
            flex-shrink: 0;
        }
        .t5-item-body { flex: 1; min-width: 0; }
        .t5-item-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--t5-slate-900);
            margin: 0 0 0.3rem;
            line-height: 1.35;
        }
        .t5-item-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.35rem;
            margin-bottom: 0.45rem;
        }
        .t5-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.2rem 0.55rem;
            border-radius: 999px;
            background: #f1f5f9;
            color: var(--t5-slate-700);
        }
        .t5-badge-green {
            background: var(--t5-emerald-light);
            color: var(--t5-emerald-dark);
            border: 1px solid var(--t5-emerald-border);
        }
        .t5-item-price {
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--t5-emerald-dark);
        }
        .t5-item-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            margin-top: 0.75rem;
            flex-wrap: wrap;
        }
        .t5-qty-group {
            display: inline-flex;
            align-items: center;
            border: 1px solid var(--t5-slate-200);
            border-radius: 10px;
            overflow: hidden;
            background: #f8fafc;
        }
        .t5-qty-btn {
            width: 36px;
            height: 36px;
            border: none;
            background: transparent;
            font-size: 1rem;
            font-weight: 700;
            color: var(--t5-slate-700);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .t5-qty-btn:hover { background: #e2e8f0; }
        .t5-qty-val {
            min-width: 34px;
            text-align: center;
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--t5-slate-900);
        }
        .t5-remove-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            border: 1px solid #fee2e2;
            background: #fef2f2;
            color: #dc2626;
            border-radius: 8px;
            padding: 0.42rem 0.7rem;
            font-family: inherit;
            font-size: 0.76rem;
            font-weight: 600;
            cursor: pointer;
        }
        .t5-remove-btn:hover { background: #fee2e2; }

        .t5-summary-card { padding: 1.35rem; position: sticky; top: 88px; }
        .t5-summary-title {
            font-size: 0.98rem;
            font-weight: 700;
            margin: 0 0 0.9rem;
            padding-bottom: 0.7rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .t5-sum-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.84rem;
            color: var(--t5-slate-600);
            margin-bottom: 0.6rem;
        }
        .t5-sum-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.85rem;
            margin-top: 0.85rem;
            border-top: 1px dashed var(--t5-slate-200);
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--t5-slate-900);
        }
        .t5-sum-total-val { font-size: 1.08rem; font-weight: 700; color: var(--t5-emerald-dark); }
        .t5-btn-primary {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            width: 100%;
            min-height: 48px;
            padding: 0.85rem 1.25rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.94rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(30, 179, 73, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            margin-top: 1.15rem;
        }
        .t5-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(30, 179, 73, 0.32); }
        .t5-btn-outline {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            width: 100%;
            min-height: 44px;
            padding: 0.72rem 1rem;
            border: 1.5px solid var(--t5-slate-200);
            border-radius: 12px;
            background: #ffffff;
            color: var(--t5-slate-700);
            font-family: inherit;
            font-size: 0.86rem;
            font-weight: 600;
            text-decoration: none;
            margin-top: 0.65rem;
        }
        .t5-btn-outline:hover { border-color: var(--t5-emerald); color: var(--t5-emerald-dark); }

        .t5-empty-box {
            text-align: center;
            padding: 3.5rem 1.5rem;
            background: #ffffff;
            border: 1px solid var(--t5-slate-200);
            border-radius: 18px;
        }
        .t5-empty-ico {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            background: var(--t5-emerald-light);
            color: var(--t5-emerald);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .t5-mobile-sticky { display: none; }

        @media (max-width: 900px) {
            .t5-cart-grid { grid-template-columns: 1fr; }
            .t5-summary-card { position: static; }
        }
        @media (max-width: 640px) {
            .t5-cart-wrap { padding: 1.15rem 0.9rem 6.5rem; }
            .t5-page-title { font-size: 1.3rem; }
            .t5-cart-item { padding: 1rem; gap: 0.8rem; }
            .t5-item-thumb { width: 68px; height: 68px; }
            .t5-desktop-checkout-btn { display: none; }
            .t5-mobile-sticky {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 0.85rem;
                position: fixed;
                bottom: 0;
                left: 0;
                right: 0;
                background: rgba(255, 255, 255, 0.98);
                backdrop-filter: blur(10px);
                border-top: 1px solid var(--t5-slate-200);
                padding: 0.75rem 1rem calc(0.75rem + env(safe-area-inset-bottom, 0px));
                z-index: 9990;
                box-shadow: 0 -6px 24px rgba(15, 23, 42, 0.08);
            }
            .t5-mobile-sticky .t5-btn-primary {
                margin-top: 0;
                width: auto;
                flex: 1;
                max-width: 210px;
                min-height: 44px;
                font-size: 0.88rem;
            }
        }
    </style>
</head>

<body>
    @include('bio.theme5.header', ['products' => $products, 'blocks' => $blocks, 'config' => $config, 'profile' => $profile, 'username' => $username])

    <main class="t5-cart-wrap">
        <div class="t5-breadcrumb">
            <a href="{{ !empty($profile->custom_domain) ? 'https://' . rtrim($profile->custom_domain, '/') : url('/' . $username) }}">Beranda</a>
            <span>/</span>
            <a href="{{ $productsUrl }}">Produk</a>
            <span>/</span>
            <strong style="color:var(--t5-slate-900);">Keranjang Belanja</strong>
        </div>

        <h1 class="t5-page-title">Keranjang Belanja | {{ $bioName }}</h1>
        <p class="t5-page-sub">Periksa kembali item pesanan Anda sebelum melanjutkan ke pengiriman & pembayaran.</p>

        @if(session('success'))
            <div class="t5-alert t5-alert-success">✓ {{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="t5-alert t5-alert-error">⚠ {{ session('error') }}</div>
        @endif

        @if($summary['items']->isEmpty())
            <div class="t5-empty-box">
                <div class="t5-empty-ico">
                    <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="9" cy="21" r="1"></circle>
                        <circle cx="20" cy="21" r="1"></circle>
                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                    </svg>
                </div>
                <h2 style="margin:0 0 0.45rem; font-size:1.1rem; font-weight:700;">Keranjang Toko Masih Kosong</h2>
                <p style="margin:0 auto 1.35rem; max-width:380px; font-size:0.86rem; color:var(--t5-slate-500);">
                    Jelajahi katalog produk dari {{ $bioName }} dan tambahkan produk pilihan Anda ke keranjang.
                </p>
                <a href="{{ $productsUrl }}" class="t5-btn-primary" style="max-width:260px; margin:0 auto;">
                    Lihat Katalog Produk
                </a>
            </div>
        @else
            <div class="t5-cart-grid">
                <div class="t5-card">
                    @foreach($summary['items'] as $item)
                        @php
                            $prod = $item->product;
                            $imgRaw = $item->variantValue?->image ?: ($prod?->image ?? null);
                            $imgUrl = $imgRaw
                                ? (\Illuminate\Support\Str::startsWith($imgRaw, ['http://', 'https://']) ? $imgRaw : asset('storage/' . ltrim($imgRaw, '/')))
                                : asset('images/buyle-placeholder.svg');
                            $isPhysItem = $prod && in_array(strtolower($prod->product_type ?? ''), ['physical', 'barang', 'fisik', 'umkm']);
                            $itemWeight = $prod ? (int) ($prod->effective_weight ?? 1000) : 1000;
                        @endphp
                        <div class="t5-cart-item">
                            <img src="{{ $imgUrl }}" alt="{{ $prod?->name ?? 'Produk' }}" class="t5-item-thumb">
                            <div class="t5-item-body">
                                <h3 class="t5-item-title">{{ $prod?->name ?? 'Produk' }}</h3>
                                <div class="t5-item-badges">
                                    @if($item->variantValue)
                                        <span class="t5-badge t5-badge-green">
                                            {{ $item->variantValue->option?->name ?? 'Variasi' }}: {{ $item->variantValue->value }}
                                        </span>
                                    @endif
                                    @if($isPhysItem)
                                        <span class="t5-badge">Produk Fisik &middot; {{ $itemWeight }} gr/pcs</span>
                                    @endif
                                </div>
                                <div class="t5-item-price">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    <span style="font-size:0.75rem; font-weight:500; color:var(--t5-slate-500);">
                                        ({{ $item->qty }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }})
                                    </span>
                                </div>
                                <div class="t5-item-actions">
                                    <div class="t5-qty-group">
                                        <form action="{{ route('cart.update') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="bio_store" value="{{ $username }}">
                                            <input type="hidden" name="cart_id" value="{{ $item->id }}">
                                            <input type="hidden" name="qty" value="{{ max(0, $item->qty - 1) }}">
                                            <button type="submit" class="t5-qty-btn" title="Kurangi jumlah">−</button>
                                        </form>
                                        <span class="t5-qty-val">{{ $item->qty }}</span>
                                        <form action="{{ route('cart.update') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="bio_store" value="{{ $username }}">
                                            <input type="hidden" name="cart_id" value="{{ $item->id }}">
                                            <input type="hidden" name="qty" value="{{ $item->qty + 1 }}">
                                            <button type="submit" class="t5-qty-btn" title="Tambah jumlah">+</button>
                                        </form>
                                    </div>

                                    <form action="{{ route('cart.remove') }}" method="POST" style="display:inline;">
                                        @csrf
                                        <input type="hidden" name="bio_store" value="{{ $username }}">
                                        <input type="hidden" name="cart_id" value="{{ $item->id }}">
                                        <button type="submit" class="t5-remove-btn">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="t5-card t5-summary-card">
                    <h2 class="t5-summary-title">Ringkasan Belanja</h2>
                    <div class="t5-sum-row">
                        <span>Total Item</span>
                        <strong>{{ $summary['count'] }} item</strong>
                    </div>
                    @if($summary['has_physical_product'])
                        <div class="t5-sum-row">
                            <span>Estimasi Berat</span>
                            <strong>{{ $summary['total_weight'] >= 1000 ? number_format($summary['total_weight'] / 1000, 2) . ' kg' : $summary['total_weight'] . ' gr' }}</strong>
                        </div>
                    @endif
                    <div class="t5-sum-row">
                        <span>Subtotal Produk</span>
                        <strong>Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</strong>
                    </div>
                    <div class="t5-sum-total">
                        <span>Subtotal</span>
                        <span class="t5-sum-total-val">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</span>
                    </div>
                    <p style="font-size:0.75rem; color:var(--t5-slate-500); margin:0.6rem 0 0; line-height:1.45;">
                        @if($summary['has_physical_product'])
                            Ongkos kirim &amp; pilihan kurir dihitung di halaman checkout berdasarkan alamat tujuan.
                        @else
                            Biaya layanan &amp; kode voucher dapat diatur pada tahap checkout.
                        @endif
                    </p>

                    <div class="t5-desktop-checkout-btn">
                        <a href="{{ $checkoutUrl }}" class="t5-btn-primary">
                            Lanjut ke Checkout
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                            </svg>
                        </a>
                    </div>
                    <a href="{{ $productsUrl }}" class="t5-btn-outline">← Tambah Produk Lain</a>
                </div>
            </div>

            <div class="t5-mobile-sticky">
                <div>
                    <div style="font-size:0.7rem; font-weight:600; color:var(--t5-slate-500);">Subtotal ({{ $summary['count'] }} item)</div>
                    <div style="font-size:1.05rem; font-weight:700; color:var(--t5-emerald-dark);">Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</div>
                </div>
                <a href="{{ $checkoutUrl }}" class="t5-btn-primary">
                    Checkout ({{ $summary['count'] }})
                </a>
            </div>
        @endif
    </main>

    @include('bio.theme5.footer', ['products' => $products, 'config' => $config, 'profile' => $profile, 'username' => $username])
</body>

</html>
