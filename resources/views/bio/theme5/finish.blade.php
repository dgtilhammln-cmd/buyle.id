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
        @keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        .t5-fin-wrap {
            max-width: 1120px;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 4rem;
            min-height: 62vh;
        }
        .t5-co-steps {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            margin-bottom: 1.35rem;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--t5-slate-500);
            flex-wrap: wrap;
        }
        .t5-co-steps a {
            color: var(--t5-slate-500);
            text-decoration: none;
        }
        .t5-co-steps a:hover { color: var(--t5-emerald-dark); }
        .t5-co-step-active {
            color: var(--t5-emerald-dark);
            background: var(--t5-emerald-light);
            border: 1px solid var(--t5-emerald-border);
            padding: 0.25rem 0.65rem;
            border-radius: 999px;
        }
        .t5-fin-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(0, 1fr);
            gap: 1.4rem;
            align-items: start;
        }
        .t5-col-stack {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .t5-card {
            background: #ffffff;
            border: 1px solid var(--t5-slate-200);
            border-radius: 18px;
            padding: 1.55rem;
            box-shadow: 0 4px 22px rgba(15, 23, 42, 0.04);
        }
        .t5-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.36rem 0.9rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        .t5-pill-paid { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
        .t5-pill-pending { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .t5-pill-failed { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

        .t5-fin-title {
            font-size: 1.22rem;
            font-weight: 700;
            margin: 0 0 0.45rem;
            letter-spacing: -0.015em;
            color: var(--t5-slate-900);
        }
        .t5-fin-sub {
            font-size: 0.88rem;
            color: var(--t5-slate-600);
            line-height: 1.55;
            margin: 0 0 1.4rem;
        }
        .btn-pay {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            width: 100%;
            min-height: 50px;
            padding: 0.9rem 1.4rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.96rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(30, 179, 73, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .btn-pay:hover { transform: translateY(-1px); box-shadow: 0 14px 28px rgba(30, 179, 73, 0.34); }
        .t5-btn-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
            margin-top: 0.75rem;
        }
        .t5-btn-outline {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            width: 100%;
            min-height: 44px;
            padding: 0.68rem 0.9rem;
            border: 1.5px solid var(--t5-slate-200);
            border-radius: 12px;
            background: #ffffff;
            color: var(--t5-slate-700);
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            text-align: center;
            transition: border-color 0.18s ease, color 0.18s ease, background 0.18s ease;
        }
        .t5-btn-outline:hover { border-color: var(--t5-emerald); color: var(--t5-emerald-dark); background: #f8fafc; }

        .t5-order-chip {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid var(--t5-slate-200);
            margin-bottom: 1.15rem;
        }
        .t5-copy-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.34rem 0.7rem;
            border-radius: 8px;
            border: 1px solid var(--t5-slate-200);
            background: #ffffff;
            color: var(--t5-slate-700);
            font-family: inherit;
            font-size: 0.74rem;
            font-weight: 600;
            cursor: pointer;
        }
        .t5-copy-btn:hover { border-color: var(--t5-emerald); color: var(--t5-emerald-dark); }
        .t5-pay-methods {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
            margin-top: 1.15rem;
            padding-top: 1rem;
            border-top: 1px dashed var(--t5-slate-200);
        }
        .t5-method-badge {
            font-size: 0.71rem;
            font-weight: 600;
            color: var(--t5-slate-600);
            background: #f8fafc;
            border: 1px solid var(--t5-slate-200);
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
        }

        .t5-info-box {
            background: #f8fafc;
            border: 1px solid var(--t5-slate-200);
            border-radius: 12px;
            padding: 1rem 1.1rem;
            margin-top: 1.25rem;
        }
        .t5-info-head {
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--t5-slate-500);
            margin-bottom: 0.55rem;
        }
        .t5-info-line {
            font-size: 0.84rem;
            color: var(--t5-slate-700);
            line-height: 1.5;
            margin-bottom: 0.25rem;
        }
        .t5-sum-row {
            display: flex;
            justify-content: space-between;
            gap: 0.75rem;
            font-size: 0.84rem;
            color: var(--t5-slate-600);
            margin-bottom: 0.55rem;
        }
        .t5-sum-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 0.85rem;
            margin-top: 0.85rem;
            border-top: 1px dashed var(--t5-slate-200);
            font-size: 0.96rem;
            font-weight: 700;
        }
        .t5-item-row {
            display: flex;
            gap: 0.75rem;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f1f5f9;
            align-items: center;
        }
        .t5-item-row:last-child { border-bottom: none; }
        .t5-item-img {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--t5-slate-200);
            flex-shrink: 0;
        }
        .t5-secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            margin-top: 1.25rem;
            font-size: 0.76rem;
            font-weight: 600;
            color: var(--t5-slate-500);
        }

        @media (max-width: 860px) {
            .t5-fin-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .t5-fin-wrap { padding: 1.15rem 0.9rem 3rem; }
            .t5-card { padding: 1.2rem; border-radius: 14px; }
            .t5-fin-title { font-size: 1.15rem; }
            .t5-btn-row { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>
    @include('bio.theme5.header', ['products' => $products, 'blocks' => $blocks, 'config' => $config, 'profile' => $profile, 'username' => $username])

    @php
        $paymentStatus = $order->payment?->status;
        $orderStatus   = $order->status;
        $isPaid = ($paymentStatus === \App\Enums\PaymentStatus::Success)
            || in_array($orderStatus, [\App\Enums\OrderStatus::Confirmed, \App\Enums\OrderStatus::Processing, \App\Enums\OrderStatus::Delivered])
            || $order->total <= 0;
        $isExpiredOrFailed = in_array($orderStatus, [\App\Enums\OrderStatus::Cancelled])
            || in_array($paymentStatus, [\App\Enums\PaymentStatus::Failed, \App\Enums\PaymentStatus::Expired]);
        $isPending = !$isPaid && !$isExpiredOrFailed;
        $addr = is_array($order->shipping_address) ? $order->shipping_address : [];
    @endphp

    <main class="t5-fin-wrap">
        <div class="t5-co-steps">
            <a href="{{ $productsUrl }}">1. Keranjang</a>
            <span>&rarr;</span>
            <span>2. Pengiriman &amp; Checkout</span>
            <span>&rarr;</span>
            <span class="t5-co-step-active">3. Pembayaran</span>
        </div>

        <div class="t5-fin-grid">
            {{-- KOLOM KIRI: STATUS & AKSI PEMBAYARAN --}}
            <div class="t5-card">
                @if($isPaid)
                    <span class="t5-status-pill t5-pill-paid">✓ Pembayaran Berhasil</span>
                    <h1 class="t5-fin-title">Terima Kasih! Pesanan Diterima</h1>

                    <div class="t5-order-chip">
                        <div>
                            <div style="font-size:0.7rem; font-weight:600; color:var(--t5-slate-500); text-transform:uppercase;">Nomor Pesanan</div>
                            <div style="font-size:0.9rem; font-weight:700; color:var(--t5-slate-900); margin-top:2px;">#{{ $order->order_number }}</div>
                        </div>
                        <button type="button" class="t5-copy-btn" onclick="copyT5OrderNo('{{ $order->order_number }}', this)">Salin</button>
                    </div>

                    <p class="t5-fin-sub">
                        Pembayaran di <strong>{{ $bioName }}</strong> telah terkonfirmasi. Penjual akan segera memproses dan menyiapkan pesanan Anda.
                    </p>

                    @foreach($order->items as $item)
                        @if($item->product && !empty($item->product->digital_resource))
                            <div class="t5-info-box" style="background:#ecfdf5; border-color:#bbf7d0; margin-bottom:0.85rem;">
                                <div class="t5-info-head" style="color:#15803d;">Akses Produk Digital: {{ $item->product->name }}</div>
                                <a href="{{ $item->product->digital_resource }}" target="_blank" class="btn-pay" style="min-height:42px; font-size:0.85rem;">
                                    Buka Akses Produk →
                                </a>
                            </div>
                        @endif
                    @endforeach

                    @if(auth()->check())
                        <a href="{{ !empty($username) ? url('/pembeli') : route('account.orders') }}" class="btn-pay">Lihat Riwayat Pesanan Saya</a>
                    @endif
                    <a href="{{ $productsUrl }}" class="t5-btn-outline" style="margin-top:0.75rem;">Lanjut Belanja di {{ $bioName }}</a>

                @elseif($isPending)
                    <span class="t5-status-pill t5-pill-pending">● Menunggu Pembayaran</span>
                    <h1 class="t5-fin-title">Selesaikan Pembayaran Anda</h1>

                    <div class="t5-order-chip">
                        <div>
                            <div style="font-size:0.7rem; font-weight:600; color:var(--t5-slate-500); text-transform:uppercase;">Nomor Pesanan</div>
                            <div style="font-size:0.9rem; font-weight:700; color:var(--t5-slate-900); margin-top:2px;">#{{ $order->order_number }}</div>
                        </div>
                        <button type="button" class="t5-copy-btn" onclick="copyT5OrderNo('{{ $order->order_number }}', this)">Salin</button>
                    </div>

                    <p class="t5-fin-sub">
                        Klik tombol di bawah untuk memilih metode pembayaran instan yang terverifikasi otomatis oleh sistem.
                    </p>

                    @if($order->payment && $order->payment->midtrans_token)
                        @php
                            $midtransIsProd = \App\Models\Setting::get('midtrans_is_production', config('midtrans.is_production'));
                            $midtransClientKey = \App\Models\Setting::get('midtrans_client_key') ?: config('midtrans.client_key');
                            $snapUrl = $midtransIsProd ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
                        @endphp

                        <button id="pay-button" class="btn-pay" data-snap-token="{{ $order->payment->midtrans_token }}">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="5" width="20" height="14" rx="2" ry="2"/>
                                <line x1="2" y1="10" x2="22" y2="10"/>
                            </svg>
                            Bayar Sekarang (Rp {{ number_format($order->total, 0, ',', '.') }})
                        </button>

                        <script src="{{ $snapUrl }}" data-client-key="{{ $midtransClientKey }}"></script>
                        <script src="{{ asset('js/snap-pay.js') }}" defer></script>

                        <div class="t5-btn-row">
                            <button type="button" class="t5-btn-outline" onclick="window.location.reload()">
                                ↻ Cek Status Terbaru
                            </button>
                            <a href="{{ $storeHomeUrl }}" class="t5-btn-outline">Kembali ke Toko</a>
                        </div>
                    @else
                        <div class="t5-info-box" style="background:#fef2f2; border-color:#fecaca; color:#991b1b;">
                            Token pembayaran tidak tersedia atau perlu dibuat ulang. Silakan hubungi admin toko.
                        </div>
                        <a href="{{ $storeHomeUrl }}" class="t5-btn-outline" style="margin-top:0.75rem;">Kembali ke Halaman Toko</a>
                    @endif

                    <div class="t5-pay-methods">
                        <span class="t5-method-badge">QRIS</span>
                        <span class="t5-method-badge">Virtual Account</span>
                        <span class="t5-method-badge">GoPay / OVO / ShopeePay</span>
                        <span class="t5-method-badge">Kartu Kredit / Debit</span>
                    </div>

                @else
                    <span class="t5-status-pill t5-pill-failed">✕ Pesanan Dibatalkan / Kadaluarsa</span>
                    <h1 class="t5-fin-title">Pembayaran Tidak Terselesaikan</h1>
                    <div class="t5-order-chip">
                        <div>
                            <div style="font-size:0.7rem; font-weight:600; color:var(--t5-slate-500); text-transform:uppercase;">Nomor Pesanan</div>
                            <div style="font-size:0.9rem; font-weight:700; color:var(--t5-slate-900); margin-top:2px;">#{{ $order->order_number }}</div>
                        </div>
                    </div>
                    <p class="t5-fin-sub">
                        Status saat ini: <strong>{{ $orderStatus->label() }}</strong>. Anda dapat memesan ulang dari katalog toko {{ $bioName }}.
                    </p>
                    <a href="{{ $productsUrl }}" class="btn-pay">Kembali ke Katalog Produk</a>
                @endif

                <div class="t5-secure">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                    100% Secure &amp; Encrypted Payment via Midtrans &amp; buyle.id
                </div>
            </div>

            {{-- KOLOM KANAN: RINGKASAN PESANAN & INFORMASI PENGIRIMAN (PROPORSIONAL) --}}
            <div class="t5-col-stack">
                <div class="t5-card">
                    <h2 style="font-size:1rem; font-weight:700; margin:0 0 0.85rem; padding-bottom:0.75rem; border-bottom:1px solid #f1f5f9;">
                        Ringkasan Pesanan
                    </h2>

                    <div>
                        @foreach($order->items as $item)
                            @php
                                $pImg = $item->product?->image
                                    ? (\Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . ltrim($item->product->image, '/')))
                                    : asset('images/buyle-placeholder.svg');
                            @endphp
                            <div class="t5-item-row">
                                <img src="{{ $pImg }}" alt="{{ $item->product?->name ?? 'Produk' }}" class="t5-item-img">
                                <div style="flex:1; min-width:0;">
                                    <div style="font-size:0.86rem; font-weight:600; color:var(--t5-slate-900); line-height:1.3;">{{ $item->product?->name ?? 'Produk' }}</div>
                                    @if($item->variantValue)
                                        <div style="font-size:0.74rem; color:var(--t5-emerald-dark); font-weight:600;">{{ $item->variantValue->value }}</div>
                                    @endif
                                    <div style="font-size:0.76rem; color:var(--t5-slate-500); margin-top:2px;">
                                        {{ $item->qty }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}
                                    </div>
                                </div>
                                <div style="font-size:0.86rem; font-weight:700; color:var(--t5-slate-900); white-space:nowrap;">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div style="margin-top:1rem; padding-top:0.9rem; border-top:1px solid #f1f5f9;">
                        <div class="t5-sum-row">
                            <span>Subtotal Produk</span>
                            <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @if($order->shipping_cost > 0 || $order->shipment)
                            <div class="t5-sum-row">
                                <span>Ongkos Kirim</span>
                                <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($order->platform_fee > 0)
                            <div class="t5-sum-row">
                                <span>Platform Fee</span>
                                <span>Rp {{ number_format($order->platform_fee, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($order->admin_fee > 0)
                            <div class="t5-sum-row">
                                <span>Admin Fee</span>
                                <span>Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($order->discount > 0)
                            <div class="t5-sum-row" style="color:var(--t5-emerald-dark); font-weight:700;">
                                <span>Diskon Voucher</span>
                                <span>− Rp {{ number_format($order->discount, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="t5-sum-total">
                            <span>Total Pembayaran</span>
                            <span style="font-size:1.08rem; font-weight:700; color:var(--t5-emerald-dark);">Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                @if(!empty($addr['receiver_name']) || !empty($addr['address']) || !empty($order->notes))
                    <div class="t5-card" style="padding:1.3rem 1.55rem;">
                        <h3 class="t5-info-head" style="margin:0 0 0.75rem; font-size:0.76rem;">Informasi Pengiriman &amp; Penerima</h3>
                        @if(!empty($addr['receiver_name']))
                            <div class="t5-info-line"><strong>{{ $addr['receiver_name'] }}</strong> {{ !empty($addr['phone']) ? '· ' . $addr['phone'] : '' }}</div>
                        @endif
                        @if(!empty($order->customer_email))
                            <div class="t5-info-line" style="color:var(--t5-slate-500); font-size:0.8rem;">{{ $order->customer_email }}</div>
                        @endif
                        @if(!empty($addr['address']))
                            <div class="t5-info-line" style="margin-top:0.35rem;">{{ $addr['address'] }}</div>
                        @endif
                        @if(!empty($addr['district']) || !empty($addr['city']) || !empty($addr['province']))
                            <div class="t5-info-line">
                                {{ collect([$addr['village'] ?? null, $addr['district'] ?? null, $addr['city'] ?? null, $addr['province'] ?? null, $addr['postal_code'] ?? null])->filter()->implode(', ') }}
                            </div>
                        @endif
                        @if(!empty($addr['latitude']) && !empty($addr['longitude']))
                            <div class="t5-info-line" style="margin-top:0.45rem;">
                                <a href="https://maps.google.com/?q={{ $addr['latitude'] }},{{ $addr['longitude'] }}" target="_blank" rel="noopener noreferrer"
                                   style="color:var(--t5-emerald-dark); font-weight:600; text-decoration:none;">
                                    📍 Pin Lokasi GPS di Google Maps →
                                </a>
                            </div>
                        @endif
                        @if($order->shipment)
                            <div class="t5-info-line" style="margin-top:0.65rem; padding-top:0.65rem; border-top:1px dashed var(--t5-slate-200); display:flex; flex-wrap:wrap; justify-content:space-between; gap:0.5rem;">
                                <span>Kurir: <strong>{{ strtoupper($order->shipment->courier_name) }} {{ strtoupper($order->shipment->courier_service) }}</strong></span>
                                @if(!empty($order->shipment->tracking_number))
                                    <span>Resi: <strong>{{ $order->shipment->tracking_number }}</strong></span>
                                @endif
                            </div>
                        @endif
                        @if(!empty($order->notes))
                            <div class="t5-info-line" style="margin-top:0.55rem; padding-top:0.55rem; border-top:1px dashed var(--t5-slate-200); color:var(--t5-slate-600);">
                                Catatan: <em>{{ $order->notes }}</em>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </main>

    <script>
        function copyT5OrderNo(orderNo, btn) {
            if (navigator.clipboard && orderNo) {
                navigator.clipboard.writeText(orderNo).then(() => {
                    if (btn) {
                        const prev = btn.textContent;
                        btn.textContent = 'Tersalin ✓';
                        setTimeout(() => { btn.textContent = prev; }, 2000);
                    }
                }).catch(() => {});
            }
        }
    </script>

    @include('bio.theme5.footer', ['products' => $products, 'config' => $config, 'profile' => $profile, 'username' => $username])
</body>

</html>
