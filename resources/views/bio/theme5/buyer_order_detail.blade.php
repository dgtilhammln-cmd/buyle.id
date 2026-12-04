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
        .t5-od-wrap {
            max-width: 980px;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 4rem;
            min-height: 62vh;
        }
        .t5-od-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            margin-bottom: 1.15rem;
            overflow: hidden;
            box-shadow: 0 3px 16px rgba(15, 23, 42, 0.03);
        }
        .t5-od-head {
            background: #f8fafc;
            padding: 0.9rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }
        .t5-od-body { padding: 1.25rem; }
        .t5-od-status {
            font-size: 0.74rem;
            font-weight: 600;
            padding: 0.28rem 0.75rem;
            border-radius: 999px;
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
        .t5-od-item {
            display: flex;
            gap: 0.85rem;
            padding: 0.85rem 0;
            border-bottom: 1px dashed #e2e8f0;
            align-items: center;
        }
        .t5-od-item:last-child { border-bottom: none; padding-bottom: 0; }
        .t5-od-img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
        }
        .t5-od-row {
            display: flex;
            justify-content: space-between;
            font-size: 0.84rem;
            color: #475569;
            margin-bottom: 0.5rem;
        }
        .t5-od-total {
            display: flex;
            justify-content: space-between;
            padding-top: 0.8rem;
            margin-top: 0.8rem;
            border-top: 1px solid #e2e8f0;
            font-size: 1rem;
            font-weight: 700;
            color: #15803d;
        }
        .t5-track-step {
            position: relative;
            padding-left: 1.4rem;
            padding-bottom: 1rem;
            border-left: 2px solid #bbf7d0;
            margin-left: 0.5rem;
        }
        .t5-track-step:last-child { border-left-color: transparent; padding-bottom: 0; }
        .t5-track-dot {
            position: absolute;
            left: -7px;
            top: 2px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #1eb349;
            border: 2px solid #ffffff;
        }
        @media (max-width: 640px) {
            .t5-od-wrap { padding: 1.1rem 0.9rem 3rem; }
            .t5-od-head, .t5-od-body { padding: 1rem; }
        }
    </style>
</head>

<body>
    @include('bio.theme5.header', ['products' => $products, 'blocks' => $blocks, 'config' => $config, 'profile' => $profile, 'username' => $username])

    @php
        $statusVal = is_object($order->status) ? $order->status->value : (string) $order->status;
        $statusLabel = is_object($order->status) && method_exists($order->status, 'label') ? $order->status->label() : ucfirst($statusVal);
        $addr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address ?? '[]', true) ?: []);
    @endphp

    <main class="t5-od-wrap">
        <div style="margin-bottom:1rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem;">
            <a href="{{ $portalUrl }}" style="color:#15803d; font-size:0.84rem; font-weight:600; text-decoration:none;">
                ← Kembali ke Daftar Pesanan
            </a>
            @if($statusVal === 'pending')
                <a href="{{ $finishUrl }}" style="display:inline-flex; align-items:center; padding:0.55rem 1.1rem; border-radius:10px; background:linear-gradient(135deg,#1eb349,#15803d); color:#fff; font-size:0.82rem; font-weight:600; text-decoration:none;">
                    Bayar Sekarang →
                </a>
            @elseif($statusVal === 'shipped')
                <form action="{{ $completeUrl }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="border:none; padding:0.55rem 1.1rem; border-radius:10px; background:linear-gradient(135deg,#1eb349,#15803d); color:#fff; font-family:inherit; font-size:0.82rem; font-weight:600; cursor:pointer;">
                        ✓ Pesanan Diterima (Selesai)
                    </button>
                </form>
            @endif
        </div>

        @if(session('success'))
            <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#065f46; padding:0.8rem 1rem; border-radius:12px; font-size:0.84rem; font-weight:600; margin-bottom:1rem;">
                ✓ {{ session('success') }}
            </div>
        @endif

        <div class="t5-od-card">
            <div class="t5-od-head">
                <div>
                    <div style="font-size:0.95rem; font-weight:700;">Pesanan #{{ $order->order_number }}</div>
                    <div style="font-size:0.78rem; color:#64748b; margin-top:2px;">{{ $order->created_at->format('d M Y, H:i') }} WIB</div>
                </div>
                <span class="t5-od-status">{{ $statusLabel }}</span>
            </div>
            <div class="t5-od-body">
                @foreach($order->items as $item)
                    @php
                        $pImg = $item->product?->image
                            ? (\Illuminate\Support\Str::startsWith($item->product->image, ['http://', 'https://']) ? $item->product->image : asset('storage/' . ltrim($item->product->image, '/')))
                            : asset('images/buyle-placeholder.svg');
                    @endphp
                    <div class="t5-od-item">
                        <img src="{{ $pImg }}" alt="{{ $item->product_name }}" class="t5-od-img">
                        <div style="flex:1; min-width:0;">
                            <div style="font-size:0.9rem; font-weight:600; color:#0f172a;">{{ $item->product_name }}</div>
                            @if($item->variant_name)
                                <div style="font-size:0.75rem; color:#15803d; font-weight:600; margin-top:2px;">{{ $item->variant_name }}</div>
                            @endif
                            <div style="font-size:0.78rem; color:#64748b; margin-top:2px;">
                                {{ $item->qty }} &times; Rp {{ number_format($item->price, 0, ',', '.') }}
                            </div>
                        </div>
                        <div style="font-size:0.9rem; font-weight:700; white-space:nowrap;">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach

                <div style="margin-top:1.15rem; padding-top:0.95rem; border-top:1px solid #f1f5f9;">
                    <div class="t5-od-row"><span>Subtotal Produk</span><span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span></div>
                    @if($order->shipping_cost > 0 || $order->shipment)
                        <div class="t5-od-row"><span>Ongkos Kirim</span><span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span></div>
                    @endif
                    @if($order->platform_fee > 0)
                        <div class="t5-od-row"><span>Platform Fee</span><span>Rp {{ number_format($order->platform_fee, 0, ',', '.') }}</span></div>
                    @endif
                    @if($order->admin_fee > 0)
                        <div class="t5-od-row"><span>Admin Fee</span><span>Rp {{ number_format($order->admin_fee, 0, ',', '.') }}</span></div>
                    @endif
                    @if($order->discount > 0)
                        <div class="t5-od-row" style="color:#15803d; font-weight:600;"><span>Diskon Voucher</span><span>- Rp {{ number_format($order->discount, 0, ',', '.') }}</span></div>
                    @endif
                    <div class="t5-od-total">
                        <span>Total Pembayaran</span>
                        <span>Rp {{ number_format($order->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ALAMAT PENGIRIMAN & LACAK RESI --}}
        <div class="t5-od-card">
            <div class="t5-od-head">
                <div style="font-size:0.92rem; font-weight:700;">Informasi Pengiriman &amp; Lacak Resi</div>
                @if($order->shipment?->tracking_number)
                    <span style="font-size:0.76rem; font-weight:700; color:#1d4ed8; background:#eff6ff; padding:0.25rem 0.7rem; border-radius:999px;">
                        {{ strtoupper($order->shipment->courier_name) }} | Resi: {{ $order->shipment->tracking_number }}
                    </span>
                @endif
            </div>
            <div class="t5-od-body">
                @if(!empty($addr['receiver_name']) || !empty($addr['address']) || !empty($addr['full_address']))
                    <div style="margin-bottom:1.1rem; font-size:0.84rem; color:#334155; line-height:1.55;">
                        <div><strong>{{ $addr['receiver_name'] ?? $addr['name'] ?? $user->name ?? '' }}</strong> {{ !empty($addr['phone']) ? '· ' . $addr['phone'] : '' }}</div>
                        @if(!empty($addr['address']) || !empty($addr['full_address']))
                            <div>{{ $addr['address'] ?? $addr['full_address'] }}</div>
                        @endif
                        @if(!empty($addr['district']) || !empty($addr['city']) || !empty($addr['province']))
                            <div>{{ collect([$addr['village'] ?? null, $addr['district'] ?? null, $addr['city'] ?? null, $addr['province'] ?? null, $addr['postal_code'] ?? null])->filter()->implode(', ') }}</div>
                        @endif
                        @if(!empty($addr['latitude']) && !empty($addr['longitude']))
                            <div style="margin-top:0.35rem;">
                                <a href="https://maps.google.com/?q={{ $addr['latitude'] }},{{ $addr['longitude'] }}" target="_blank" rel="noopener noreferrer" style="color:#15803d; font-weight:600; text-decoration:none;">
                                    📍 Pin Lokasi GPS di Google Maps →
                                </a>
                            </div>
                        @endif
                    </div>
                @endif

                @if($order->shipment && $order->shipment->tracking_number)
                    @if(!empty($tracking['manifest']))
                        <div style="font-size:0.8rem; font-weight:700; color:#0f172a; margin-bottom:0.75rem;">
                            Riwayat Pengiriman ({{ $tracking['status'] ?: 'Dalam Proses' }}):
                        </div>
                        <div>
                            @foreach($tracking['manifest'] as $step)
                                <div class="t5-track-step">
                                    <div class="t5-track-dot"></div>
                                    <div style="font-size:0.82rem; font-weight:600; color:#0f172a;">{{ $step['desc'] }}</div>
                                    <div style="font-size:0.74rem; color:#64748b; margin-top:2px;">
                                        {{ $step['date'] }} {{ $step['city'] ? '· ' . $step['city'] : '' }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:10px; padding:0.85rem; font-size:0.82rem; color:#475569;">
                            Nomor resi <strong>{{ $order->shipment->tracking_number }}</strong> ({{ strtoupper($order->shipment->courier_name) }}) sudah diinput penjual. Riwayat pelacakan akan tampil otomatis setelah dipindai pihak ekspedisi.
                        </div>
                    @endif
                @else
                    <div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:10px; padding:0.85rem; font-size:0.82rem; color:#64748b;">
                        Penjual belum menginput nomor resi pengiriman. Setelah resi diinput, Anda dapat memantau perjalanan paket di halaman ini.
                    </div>
                @endif
            </div>
        </div>
    </main>

    @include('bio.theme5.footer', ['products' => $products, 'config' => $config, 'profile' => $profile, 'username' => $username])
</body>

</html>
