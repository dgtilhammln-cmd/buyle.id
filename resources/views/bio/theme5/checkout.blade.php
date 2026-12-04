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
        :root {
            --t5-emerald: #1eb349;
            --t5-emerald-dark: #15803d;
            --t5-emerald-light: #f0fdf4;
            --t5-emerald-border: #bbf7d0;
            --t5-slate-900: #0f172a;
            --t5-slate-800: #1e293b;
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
        @keyframes t5PulseErr {
            0%, 100% { box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.28); }
            50% { box-shadow: 0 0 0 6px rgba(239, 68, 68, 0.12); }
        }
        .t5-field-error {
            border-color: #ef4444 !important;
            animation: t5PulseErr 1.2s ease-in-out 2;
        }

        .t5-co-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 1.5rem 1.25rem 6rem;
            min-height: 65vh;
        }
        .t5-co-steps {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            font-size: 0.78rem;
            color: var(--t5-slate-500);
        }
        .t5-co-steps a {
            color: var(--t5-slate-600);
            text-decoration: none;
            font-weight: 500;
        }
        .t5-co-steps a:hover { color: var(--t5-emerald-dark); }
        .t5-co-step-active {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.7rem;
            border-radius: 999px;
            background: var(--t5-emerald-light);
            border: 1px solid var(--t5-emerald-border);
            color: var(--t5-emerald-dark);
            font-weight: 600;
        }
        .t5-co-title {
            font-size: 1.28rem;
            font-weight: 700;
            margin: 0 0 0.28rem;
            letter-spacing: -0.015em;
            color: var(--t5-slate-900);
        }
        .t5-co-sub {
            font-size: 0.84rem;
            font-weight: 400;
            color: var(--t5-slate-500);
            margin: 0 0 1.35rem;
            line-height: 1.5;
        }
        .t5-co-alert {
            padding: 0.9rem 1.1rem;
            border-radius: 12px;
            font-size: 0.84rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            line-height: 1.5;
        }

        .t5-co-layout {
            display: grid;
            grid-template-columns: minmax(0, 1.55fr) minmax(0, 1fr);
            gap: 1.5rem;
            align-items: start;
        }
        .t5-co-card {
            background: #ffffff;
            border: 1px solid var(--t5-slate-200);
            border-radius: 16px;
            padding: 1.3rem;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            margin-bottom: 1.2rem;
            min-width: 0;
        }
        .t5-co-card-title {
            display: flex;
            align-items: center;
            gap: 0.55rem;
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--t5-slate-900);
            margin: 0 0 1rem;
            padding-bottom: 0.7rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .t5-co-card-icon {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--t5-emerald-light);
            color: var(--t5-emerald-dark);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .t5-form-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.95rem;
        }
        .t5-field { margin-bottom: 0.95rem; min-width: 0; }
        .t5-field:last-child { margin-bottom: 0; }
        .t5-label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--t5-slate-700);
            margin-bottom: 0.4rem;
        }
        .t5-req { color: #ef4444; }
        .t5-input, .t5-select, .t5-textarea {
            width: 100%;
            min-height: 44px;
            padding: 0.65rem 0.9rem;
            border: 1.5px solid var(--t5-slate-200);
            border-radius: 11px;
            background: #ffffff;
            color: var(--t5-slate-900);
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 500;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .t5-input:focus, .t5-select:focus, .t5-textarea:focus {
            border-color: var(--t5-emerald);
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.14);
        }
        .t5-select:disabled {
            background: #f1f5f9;
            color: var(--t5-slate-500);
            cursor: not-allowed;
        }
        .t5-textarea { min-height: 88px; resize: vertical; }

        /* GPS Location Card */
        .t5-gps-box {
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 100%);
            border: 1.5px dashed #86efac;
            border-radius: 13px;
            padding: 0.95rem 1rem;
            margin-bottom: 1.1rem;
        }
        .t5-gps-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.85rem;
            flex-wrap: wrap;
        }
        .t5-gps-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            min-height: 42px;
            padding: 0.55rem 1rem;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(30, 179, 73, 0.22);
            white-space: nowrap;
        }
        .t5-gps-btn:hover { opacity: 0.94; }
        .t5-gps-status {
            margin-top: 0.6rem;
            font-size: 0.78rem;
            font-weight: 500;
            line-height: 1.45;
            display: none;
        }

        /* Saved Addresses */
        .t5-addr-opt {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.9rem 1rem;
            border: 1.5px solid var(--t5-slate-200);
            border-radius: 12px;
            margin-bottom: 0.65rem;
            cursor: pointer;
            transition: all 0.2s ease;
            background: #ffffff;
        }
        .t5-addr-opt.selected {
            border-color: var(--t5-emerald);
            background: var(--t5-emerald-light);
        }
        .t5-addr-opt input[type="radio"] {
            margin-top: 3px;
            accent-color: var(--t5-emerald);
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* Courier Cards */
        .t5-origin-pill {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.4rem;
            padding: 0.45rem 0.8rem;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--t5-slate-200);
            font-size: 0.78rem;
            font-weight: 500;
            color: var(--t5-slate-700);
            margin-bottom: 0.95rem;
        }
        .t5-service-card {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 0.85rem 1rem;
            border: 1.5px solid var(--t5-slate-200);
            border-radius: 12px;
            background: #ffffff;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .t5-service-card.selected {
            border-color: var(--t5-emerald);
            background: var(--t5-emerald-light);
        }
        .t5-service-card input[type="radio"] {
            accent-color: var(--t5-emerald);
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        /* Summary Sidebar */
        .t5-summary-sticky { position: sticky; top: 86px; }
        .t5-sum-item {
            display: flex;
            gap: 0.75rem;
            padding: 0.7rem 0;
            border-bottom: 1px solid #f1f5f9;
            align-items: center;
        }
        .t5-sum-item:last-child { border-bottom: none; }
        .t5-sum-thumb {
            width: 52px;
            height: 52px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--t5-slate-200);
            flex-shrink: 0;
        }
        .t5-sum-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.83rem;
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
            font-size: 0.94rem;
            font-weight: 700;
        }
        .t5-sum-total-price { font-size: 1.12rem; font-weight: 700; color: var(--t5-emerald-dark); }

        .t5-voucher-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            min-height: 44px;
            padding: 0.68rem 0.9rem;
            border: 1.5px dashed #86efac;
            border-radius: 11px;
            background: #f0fdf4;
            color: var(--t5-emerald-dark);
            font-family: inherit;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            margin: 0.85rem 0;
        }
        .t5-voucher-applied {
            display: none;
            align-items: center;
            justify-content: space-between;
            padding: 0.65rem 0.9rem;
            border-radius: 11px;
            background: #ecfdf5;
            border: 1px solid #86efac;
            margin: 0.85rem 0;
        }

        .t5-btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
            width: 100%;
            min-height: 48px;
            padding: 0.85rem 1.25rem;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #1eb349 0%, #15803d 100%);
            color: #ffffff;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(30, 179, 73, 0.25);
            margin-top: 1rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .t5-btn-submit:hover { transform: translateY(-1px); box-shadow: 0 12px 24px rgba(30, 179, 73, 0.32); }
        .t5-btn-submit:disabled { opacity: 0.7; cursor: wait; transform: none; }

        .t5-mobile-bar { display: none; }

        /* Modals (Voucher + Interactive Alert Popup + Corner Toast) */
        .t5-v-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            z-index: 99990;
        }
        .t5-v-modal {
            display: none;
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: min(460px, calc(100vw - 1.5rem));
            max-height: 82vh;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
            z-index: 99995;
            flex-direction: column;
            overflow: hidden;
        }
        .t5-popup-modal {
            display: none;
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            width: min(420px, calc(100vw - 1.75rem));
            background: #ffffff;
            border-radius: 18px;
            padding: 1.35rem;
            box-shadow: 0 24px 64px rgba(15, 23, 42, 0.28);
            z-index: 99998;
            border: 1px solid var(--t5-slate-200);
        }
        .t5-corner-toast {
            position: fixed;
            right: 1rem;
            bottom: 5.25rem;
            max-width: min(360px, calc(100vw - 2rem));
            background: #0f172a;
            color: #ffffff;
            border-radius: 12px;
            padding: 0.78rem 1rem;
            font-size: 0.82rem;
            font-weight: 500;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.25);
            z-index: 99999;
            display: none;
            align-items: center;
            gap: 0.6rem;
            line-height: 1.45;
        }
        .t5-corner-toast.is-success { background: #15803d; }
        .t5-corner-toast.is-error { background: #b91c1c; }

        @media (max-width: 940px) {
            .t5-co-layout { grid-template-columns: 1fr; }
            .t5-summary-sticky { position: static; }
            .t5-desktop-submit-wrap { display: none; }
            .t5-co-wrap { padding-bottom: 6.5rem; }
            .t5-mobile-bar {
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
            .t5-mobile-bar .t5-btn-submit {
                margin-top: 0;
                width: auto;
                flex: 1;
                max-width: 225px;
                min-height: 46px;
                font-size: 0.88rem;
                padding: 0.7rem 1rem;
            }
        }
        @media (max-width: 640px) {
            .t5-co-wrap { padding: 1.1rem 0.85rem 6.5rem; }
            .t5-co-title { font-size: 1.18rem; }
            .t5-co-card { padding: 1.05rem; border-radius: 14px; }
            .t5-form-grid-2 { grid-template-columns: 1fr; gap: 0.8rem; }
            .t5-input, .t5-select, .t5-textarea { font-size: 16px; }
            .t5-gps-btn { width: 100%; }
        }
    </style>
</head>

<body>
    @include('bio.theme5.header', ['products' => $products, 'blocks' => $blocks, 'config' => $config, 'profile' => $profile, 'username' => $username])

    @php
        $pfRate = (float) (\App\Models\Setting::get('platform_fee_rate', 5));
        $afRate = (float) (\App\Models\Setting::get('admin_fee_rate', 5));
        $ticketAdminFeeFlat = (float) (\App\Models\Setting::get('ticket_admin_fee_per_qty', 0));
        $ticketPlatformFeeRate = (float) (\App\Models\Setting::get('ticket_platform_fee_rate', 0));

        $pfAmt = 0;
        $afAmt = 0;
        $ticketTaxTotal = 0;

        foreach ($summary['items'] as $ci) {
            $pt = strtolower($ci->product->product_type ?? $ci->product->type ?? '');
            $isTicket = (method_exists($ci->product, 'isTicketProduct') && $ci->product->isTicketProduct()) || $pt === 'ticket';
            if ($isTicket) {
                $ciPax = max(1, (int) ($ci->variantValue?->ticket_pax ?: ($ci->product?->ticket_pax ?: 1)));
                $effQty = $ci->qty * $ciPax;
                $sProf = $ci->product->seller?->creatorProfile ?? $profile;
                if ($sProf && $sProf->has_custom_fee) {
                    $tFee = $sProf->calculateTicketFees($ci->subtotal, $effQty);
                    $pfAmt += $tFee['platform_fee'];
                    $afAmt += $tFee['admin_fee'];
                } else {
                    $pfAmt += round($ci->subtotal * $ticketPlatformFeeRate / 100);
                    $afAmt += $ticketAdminFeeFlat * $effQty;
                }
                if (!empty($ci->product->tax_enabled)) {
                    $taxesList = $ci->product->ticket_taxes_list ?? [];
                    if (!empty($taxesList) && is_array($taxesList)) {
                        foreach ($taxesList as $tx) {
                            $r = (float) ($tx['rate'] ?? 0);
                            if ($r > 0) $ticketTaxTotal += round(($ci->subtotal * $r) / 100);
                        }
                    } elseif (($tR = (float) ($ci->product->ticket_tax_rate ?? 0)) > 0) {
                        $ticketTaxTotal += round(($ci->subtotal * $tR) / 100);
                    }
                }
            } else {
                $pfAmt += round($ci->subtotal * $pfRate / 100);
                $afAmt += round($ci->subtotal * $afRate / 100);
            }
        }
        $totalAdminAndTax = round($afAmt) + round($ticketTaxTotal);
        $pfAmt = round($pfAmt);
        $needsShipping = ($summary['has_physical_product'] || $summary['checkout_type'] === 'goods');
        $isFoodOrder = ($summary['checkout_type'] === 'food');
    @endphp

    <main class="t5-co-wrap">
        <div class="t5-co-steps">
            <a href="{{ $cartUrl }}">1. Keranjang</a>
            <span>&rarr;</span>
            <span class="t5-co-step-active">2. Pengiriman &amp; Checkout</span>
            <span>&rarr;</span>
            <span>3. Pembayaran</span>
        </div>

        <h1 class="t5-co-title">Checkout Pesanan | {{ $bioName }}</h1>
        <p class="t5-co-sub">Lengkapi data pemesan, alamat pengiriman, dan pilihan ekspedisi untuk menyelesaikan order Anda.</p>

        @if(session('error'))
            <div class="t5-co-alert">⚠ {{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="t5-co-alert">
                <strong>Mohon periksa kembali data Anda:</strong>
                <ul style="margin:0.35rem 0 0 1.1rem; padding:0;">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="t5CheckoutForm" action="{{ $checkoutPostUrl }}" method="POST" novalidate>
            @csrf
            <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', 't5_' . \Illuminate\Support\Str::uuid()->toString()) }}">
            @if(request('buy_now') || session('buy_now_cart_id'))
                <input type="hidden" name="buy_now" value="{{ request('buy_now') ?: session('buy_now_cart_id') }}">
            @endif
            <input type="hidden" name="shipping_cost" id="shipping_cost_input" value="{{ old('shipping_cost', 0) }}">
            <input type="hidden" name="coupon_code" id="coupon_code_input" value="{{ old('coupon_code', '') }}">

            <div class="t5-co-layout">
                {{-- LEFT COLUMN: BUYER + SHIPPING + COURIER --}}
                <div>
                    {{-- 1. INFORMASI KONTAK PEMESAN --}}
                    <div class="t5-co-card">
                        <h2 class="t5-co-card-title">
                            <span class="t5-co-card-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                                </svg>
                            </span>
                            Data Kontak Pemesan
                        </h2>

                        @guest
                            <div class="t5-form-grid-2">
                                <div class="t5-field">
                                    <label class="t5-label">Nama Lengkap Pemesan <span class="t5-req">*</span></label>
                                    <input type="text" name="guest_name" id="guest_name_input" class="t5-input"
                                           value="{{ old('guest_name') }}" placeholder="Nama lengkap Anda">
                                </div>
                                <div class="t5-field">
                                    <label class="t5-label">No. WhatsApp / HP <span class="t5-req">*</span></label>
                                    <input type="tel" name="guest_phone" id="guest_phone_input" class="t5-input"
                                           value="{{ old('guest_phone') }}" placeholder="0812xxxxxxxx">
                                </div>
                            </div>
                            <div class="t5-field">
                                <label class="t5-label">Email Aktif (Notifikasi &amp; Resi) <span class="t5-req">*</span></label>
                                <input type="email" name="guest_email" id="guest_email_input" class="t5-input"
                                       value="{{ old('guest_email') }}" placeholder="email@contoh.com">
                            </div>
                        @else
                            <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem; background:#f8fafc; border:1px solid var(--t5-slate-200); border-radius:12px; padding:0.85rem 1rem;">
                                <div>
                                    <div style="font-size:0.88rem; font-weight:600; color:var(--t5-slate-900);">{{ auth()->user()->name }}</div>
                                    <div style="font-size:0.78rem; color:var(--t5-slate-500); margin-top:2px;">
                                        {{ auth()->user()->email }}
                                        @if(auth()->user()->phone) &middot; {{ auth()->user()->phone }} @endif
                                    </div>
                                </div>
                                <span style="font-size:0.72rem; font-weight:600; color:var(--t5-emerald-dark); background:#dcfce7; padding:0.25rem 0.65rem; border-radius:999px;">Akun Terlogin</span>
                            </div>
                        @endguest
                    </div>

                    {{-- 2. PENGIRIMAN PRODUK FISIK (ALAMAT + GPS + RAJAONGKIR) --}}
                    @if($needsShipping)
                        <div class="t5-co-card">
                            <h2 class="t5-co-card-title">
                                <span class="t5-co-card-icon">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                                    </svg>
                                </span>
                                Alamat Pengiriman Produk Fisik
                            </h2>

                            @if($addresses->count() > 0)
                                <div style="margin-bottom:1rem;">
                                    <div style="font-size:0.78rem; font-weight:600; color:var(--t5-slate-600); margin-bottom:0.5rem;">Pilih Alamat Tersimpan:</div>
                                    @php
                                        $oldAddrId = old('address_id');
                                        $isOldNewAddr = ($oldAddrId === 'new');
                                    @endphp
                                    @foreach($addresses as $idx => $addr)
                                        @php
                                            $isAddrChecked = $oldAddrId !== null ? ((string)$oldAddrId === (string)$addr->id) : ($idx === 0);
                                        @endphp
                                        <label class="t5-addr-opt {{ $isAddrChecked ? 'selected' : '' }}" data-addr-label>
                                            <input type="radio" name="address_id" value="{{ $addr->id }}"
                                                   {{ $isAddrChecked ? 'checked' : '' }}
                                                   data-city-name="{{ $addr->city }}"
                                                   data-province-name="{{ $addr->province }}"
                                                   data-district-name="{{ $addr->district ?? '' }}"
                                                   data-village-name="{{ $addr->village ?? '' }}"
                                                   data-postal-code="{{ $addr->postal_code ?? '' }}"
                                                   onchange="toggleT5AddressMode(false, this)">
                                            <div style="flex:1; min-width:0;">
                                                <div style="font-size:0.86rem; font-weight:600; color:var(--t5-slate-900);">
                                                    {{ $addr->label ?: 'Alamat' }} ({{ $addr->receiver_name }})
                                                </div>
                                                <div style="font-size:0.78rem; color:var(--t5-slate-600); margin-top:2px;">{{ $addr->phone }}</div>
                                                <div style="font-size:0.79rem; color:var(--t5-slate-500); margin-top:3px; line-height:1.45;">
                                                    {{ $addr->full_address ?? $addr->address }}, {{ $addr->village ? $addr->village . ', ' : '' }}{{ $addr->district }}, {{ $addr->city }}, {{ $addr->province }} {{ $addr->postal_code }}
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach

                                    <label class="t5-addr-opt {{ !empty($isOldNewAddr) ? 'selected' : '' }}" data-addr-label>
                                        <input type="radio" name="address_id" value="new" {{ !empty($isOldNewAddr) ? 'checked' : '' }} onchange="toggleT5AddressMode(true, this)">
                                        <div style="font-size:0.86rem; font-weight:600; color:var(--t5-emerald-dark);">+ Gunakan Alamat Baru / Ambil Lokasi GPS</div>
                                    </label>
                                </div>
                            @else
                                <input type="hidden" name="address_id" value="new">
                            @endif

                            <div id="t5NewAddressPanel" style="{{ ($addresses->count() > 0 && empty($isOldNewAddr)) ? 'display:none;' : '' }}">
                                {{-- GPS PERMISSION + AUTOFILL BOX --}}
                                <div class="t5-gps-box">
                                    <div class="t5-gps-top">
                                        <div style="flex:1; min-width:210px;">
                                            <div style="font-size:0.84rem; font-weight:700; color:#166534;">Isi Wilayah &amp; Alamat Otomatis via Lokasi GPS</div>
                                            <div style="font-size:0.75rem; color:#15803d; margin-top:2px; line-height:1.4;">
                                                Izinkan lokasi perangkat agar Provinsi, Kota/Kab, Kecamatan, Kelurahan/Desa, Kode Pos, Alamat, dan Pin Maps terisi otomatis.
                                            </div>
                                        </div>
                                        <button type="button" class="t5-gps-btn" id="t5GpsBtn" onclick="requestT5GpsLocation()">
                                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                <circle cx="12" cy="12" r="3"/><path d="M12 2v4m0 12v4m10-10h-4M6 12H2"/>
                                            </svg>
                                            Lokasi via GPS
                                        </button>
                                    </div>
                                    <div id="t5GpsStatus" class="t5-gps-status"></div>
                                    <div id="t5GpsPinWrap" style="display:none; margin-top:0.45rem; font-size:0.76rem; font-weight:600;">
                                        <a id="t5GpsMapLink" href="#" target="_blank" rel="noopener noreferrer" style="color:#15803d; text-decoration:none;">
                                            📍 Pin GPS tersimpan, Lihat di Google Maps →
                                        </a>
                                    </div>
                                </div>

                                <input type="hidden" name="new_address_lat" id="new_address_lat" value="{{ old('new_address_lat') }}">
                                <input type="hidden" name="new_address_lng" id="new_address_lng" value="{{ old('new_address_lng') }}">
                                <input type="hidden" name="new_address_province" id="new_address_province" value="{{ old('new_address_province') }}">
                                <input type="hidden" name="new_address_city" id="new_address_city" value="{{ old('new_address_city') }}">
                                <input type="hidden" name="new_address_district" id="new_address_district" value="{{ old('new_address_district') }}">
                                <input type="hidden" name="new_address_village" id="new_address_village" value="{{ old('new_address_village') }}">

                                <div class="t5-form-grid-2">
                                    <div class="t5-field">
                                        <label class="t5-label">Nama Lengkap Penerima <span class="t5-req">*</span></label>
                                        <input type="text" name="new_address_receiver" id="new_address_receiver" class="t5-input"
                                               value="{{ old('new_address_receiver', auth()->user()->name ?? '') }}" placeholder="Nama penerima paket">
                                    </div>
                                    <div class="t5-field">
                                        <label class="t5-label">No. HP / WhatsApp Penerima <span class="t5-req">*</span></label>
                                        <input type="tel" name="new_address_phone" id="new_address_phone" class="t5-input"
                                               value="{{ old('new_address_phone', auth()->user()->phone ?? '') }}" placeholder="0812xxxxxxxx">
                                    </div>
                                </div>

                                <div class="t5-form-grid-2">
                                    <div class="t5-field">
                                        <label class="t5-label">Provinsi <span class="t5-req">*</span></label>
                                        <select id="province_select" class="t5-select">
                                            <option value="">Memuat Provinsi...</option>
                                        </select>
                                    </div>
                                    <div class="t5-field">
                                        <label class="t5-label">Kota / Kabupaten <span class="t5-req">*</span></label>
                                        <select id="city_select" class="t5-select" disabled>
                                            <option value="">Pilih Provinsi Dulu</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="t5-form-grid-2">
                                    <div class="t5-field">
                                        <label class="t5-label">Kecamatan <span class="t5-req">*</span></label>
                                        <select id="district_select" class="t5-select" disabled>
                                            <option value="">Pilih Kota/Kab Dulu</option>
                                        </select>
                                    </div>
                                    <div class="t5-field">
                                        <label class="t5-label">Kelurahan / Desa</label>
                                        <select id="village_select" class="t5-select" disabled>
                                            <option value="">Pilih Kecamatan Dulu</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="t5-form-grid-2">
                                    <div class="t5-field">
                                        <label class="t5-label">Label Alamat</label>
                                        <input type="text" name="new_address_label" class="t5-input"
                                               value="{{ old('new_address_label', 'Rumah') }}" placeholder="Rumah / Kantor / Toko">
                                    </div>
                                    <div class="t5-field">
                                        <label class="t5-label">Kode Pos <span class="t5-req">*</span></label>
                                        <input type="text" name="new_address_postal" id="new_address_postal" class="t5-input"
                                               value="{{ old('new_address_postal') }}" placeholder="Contoh: 60111" inputmode="numeric">
                                    </div>
                                </div>

                                <div class="t5-field">
                                    <label class="t5-label">Alamat Lengkap (Nama Jalan, No. Rumah, RT/RW, Patokan) <span class="t5-req">*</span></label>
                                    <textarea name="new_address_full" id="new_address_full" class="t5-textarea"
                                              placeholder="Contoh: Jl. Merdeka No. 12B, RT 03/RW 02, dekat masjid...">{{ old('new_address_full') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- 3. PILIHAN KURIR & ONGKIR RAJAONGKIR --}}
                        <div class="t5-co-card">
                            <h2 class="t5-co-card-title">
                                <span class="t5-co-card-icon">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                                    </svg>
                                </span>
                                Metode Pengiriman &amp; Ongkos Kirim
                            </h2>

                            <div class="t5-origin-pill">
                                <span>📦 Dikirim dari: <strong>{{ $sellerOriginCity }}</strong></span>
                                <span>&middot;</span>
                                <span>Berat total: <strong>{{ $summary['total_weight'] >= 1000 ? number_format($summary['total_weight'] / 1000, 2) . ' kg' : $summary['total_weight'] . ' gr' }}</strong></span>
                            </div>

                            <div class="t5-field">
                                <label class="t5-label">Pilih Kurir / Ekspedisi <span class="t5-req">*</span></label>
                                <select name="courier_name" id="courier_name_select" class="t5-select">
                                    <option value="">Pilih Ekspedisi</option>
                                    @forelse($couriers ?? [] as $courier)
                                        <option value="{{ $courier->code }}" {{ old('courier_name') === $courier->code ? 'selected' : '' }}>{{ $courier->name }}</option>
                                    @empty
                                        <option value="jne">JNE Express</option>
                                        <option value="jnt">J&amp;T Express</option>
                                        <option value="sicepat">SiCepat Express</option>
                                        <option value="pos">POS Indonesia</option>
                                    @endforelse
                                </select>
                            </div>

                            <div id="ongkir_loading" style="display:none; align-items:center; gap:0.5rem; font-size:0.83rem; font-weight:600; color:var(--t5-emerald-dark); margin:0.75rem 0;">
                                <svg style="animation:spin 1s linear infinite;" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                                </svg>
                                Menghitung ongkir RajaOngkir / Komerce...
                            </div>

                            <div id="courier_service_container" style="display:flex; flex-direction:column; gap:0.55rem; margin-top:0.65rem;">
                                <div style="padding:0.9rem; border:1.5px dashed #cbd5e1; border-radius:11px; background:#f8fafc; color:var(--t5-slate-500); font-size:0.82rem;">
                                    Pilih kota tujuan &amp; kurir ekspedisi untuk melihat tarif ongkos kirim.
                                </div>
                            </div>

                            <input type="hidden" name="courier_service" id="courier_service_hidden" value="{{ old('courier_service') }}">
                        </div>

                    @elseif($isFoodOrder)
                        {{-- PENGANTARAN KULINER / FNB --}}
                        <div class="t5-co-card">
                            <h2 class="t5-co-card-title">
                                <span class="t5-co-card-icon">🍽</span>
                                Opsi Pengiriman / Layanan Pesanan
                            </h2>
                            <div class="t5-field">
                                <label class="t5-label">Metode Pesanan <span class="t5-req">*</span></label>
                                <select name="fnb_service_type" id="fnb_service_type_select" class="t5-select" onchange="toggleT5FnbFields(this.value)">
                                    <option value="delivery" selected>Delivery / Antar ke Alamat</option>
                                    <option value="takeaway">Takeaway / Ambil Sendiri di Toko</option>
                                    <option value="dine_in">Makan di Tempat (Dine-In)</option>
                                </select>
                            </div>
                            <div id="t5FnbDeliveryField" class="t5-field">
                                <div class="t5-gps-box" style="margin-bottom:0.75rem;">
                                    <div class="t5-gps-top">
                                        <span style="font-size:0.8rem; font-weight:600; color:#166534;">Sematkan Titik GPS &amp; Alamat Delivery</span>
                                        <button type="button" class="t5-gps-btn" id="t5GpsBtn" onclick="requestT5GpsLocation(true)">Ambil Lokasi GPS</button>
                                    </div>
                                    <div id="t5GpsStatus" class="t5-gps-status"></div>
                                </div>
                                <input type="hidden" name="new_address_lat" id="new_address_lat" value="">
                                <input type="hidden" name="new_address_lng" id="new_address_lng" value="">
                                <label class="t5-label">Alamat Pengantaran Lengkap <span class="t5-req">*</span></label>
                                <textarea name="new_address_full" id="fnb_delivery_addr" class="t5-textarea" placeholder="Tulis alamat lengkap &amp; patokan pengantaran...">{{ old('new_address_full') }}</textarea>
                            </div>
                            <div id="t5FnbDineInField" class="t5-field" style="display:none;">
                                <label class="t5-label">Nomor Meja / Area</label>
                                <input type="text" name="fnb_table_number" class="t5-input" placeholder="Contoh: Meja No. 05">
                            </div>
                            <div id="t5FnbTakeawayField" class="t5-field" style="display:none;">
                                <label class="t5-label">Estimasi Jam Pengambilan</label>
                                <input type="text" name="fnb_pickup_time" class="t5-input" placeholder="Contoh: 15 menit lagi / 17:30 WIB">
                            </div>
                        </div>
                    @endif

                    {{-- CATATAN PENJUAL --}}
                    <div class="t5-co-card">
                        <h2 class="t5-co-card-title">
                            <span class="t5-co-card-icon">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </span>
                            Catatan untuk Penjual (Opsional)
                        </h2>
                        <div class="t5-field">
                            <textarea name="notes" class="t5-textarea" style="min-height:72px;" placeholder="Catatan warna, ukuran, jam kirim, atau pesan khusus untuk {{ $bioName }}...">{{ old('notes') }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: RINGKASAN PESANAN & BAYAR --}}
                <div class="t5-summary-sticky">
                    <div class="t5-co-card">
                        <h2 class="t5-co-card-title">Ringkasan Pesanan</h2>

                        <div>
                            @foreach($summary['items'] as $item)
                                @php
                                    $p = $item->product;
                                    $thumbRaw = $item->variantValue?->image ?: ($p?->image ?? null);
                                    $thumbUrl = $thumbRaw
                                        ? (\Illuminate\Support\Str::startsWith($thumbRaw, ['http://', 'https://']) ? $thumbRaw : asset('storage/' . ltrim($thumbRaw, '/')))
                                        : asset('images/buyle-placeholder.svg');
                                @endphp
                                <div class="t5-sum-item">
                                    <img src="{{ $thumbUrl }}" alt="{{ $p?->name ?? 'Produk' }}" class="t5-sum-thumb">
                                    <div style="flex:1; min-width:0;">
                                        <div style="font-size:0.84rem; font-weight:600; color:var(--t5-slate-900); line-height:1.3;">{{ $p?->name ?? 'Produk' }}</div>
                                        @if($item->variantValue)
                                            <div style="font-size:0.74rem; color:var(--t5-emerald-dark); font-weight:600; margin-top:2px;">{{ $item->variantValue->value }}</div>
                                        @endif
                                        <div style="font-size:0.75rem; color:var(--t5-slate-500); margin-top:2px;">
                                            {{ $item->qty }} &times; Rp {{ number_format($item->unit_price, 0, ',', '.') }}
                                        </div>
                                    </div>
                                    <div style="font-size:0.84rem; font-weight:700; white-space:nowrap;">
                                        Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- VOUCHER --}}
                        <div id="voucher-applied-state" class="t5-voucher-applied">
                            <div>
                                <div id="voucher-applied-code" style="font-size:0.8rem; font-weight:700; color:#15803d;"></div>
                                <div id="voucher-applied-save" style="font-size:0.74rem; color:#16a34a; font-weight:600;"></div>
                            </div>
                            <button type="button" onclick="removeT5Voucher()" style="border:none; background:#fee2e2; color:#dc2626; font-size:0.74rem; font-weight:600; padding:0.35rem 0.65rem; border-radius:8px; cursor:pointer;">Lepas</button>
                        </div>

                        <button type="button" id="voucher-picker-btn" onclick="openT5VoucherModal()" class="t5-voucher-btn">
                            <span>🏷 Pilih atau Masukkan Voucher</span>
                            <span>&rsaquo;</span>
                        </button>

                        <div class="t5-sum-row">
                            <span>Total Harga Produk</span>
                            <strong>Rp {{ number_format($summary['subtotal'], 0, ',', '.') }}</strong>
                        </div>
                        @if($needsShipping)
                            <div class="t5-sum-row">
                                <span>Ongkos Kirim</span>
                                <strong id="t5ShippingDisplay">Rp 0</strong>
                            </div>
                        @endif
                        @if($pfAmt > 0)
                            <div class="t5-sum-row">
                                <span>Platform Fee</span>
                                <span>+ Rp {{ number_format($pfAmt, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        @if($totalAdminAndTax > 0)
                            <div class="t5-sum-row">
                                <span>Admin Fee</span>
                                <span>+ Rp {{ number_format($totalAdminAndTax, 0, ',', '.') }}</span>
                            </div>
                        @endif
                        <div class="t5-sum-row" id="t5DiscountRow" style="display:none; color:var(--t5-emerald-dark); font-weight:600;">
                            <span>Diskon Voucher</span>
                            <span id="t5DiscountDisplay">- Rp 0</span>
                        </div>

                        <div class="t5-sum-total">
                            <span>Total Pembayaran</span>
                            <span class="t5-sum-total-price" id="t5GrandTotalDisplay">
                                Rp {{ number_format($summary['subtotal'] + $pfAmt + $totalAdminAndTax, 0, ',', '.') }}
                            </span>
                        </div>

                        <div class="t5-desktop-submit-wrap">
                            <button type="button" class="t5-btn-submit" onclick="submitT5Checkout()">
                                Lanjut ke Pembayaran
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                                </svg>
                            </button>
                        </div>
                        <div style="display:flex; align-items:center; justify-content:center; gap:0.4rem; margin-top:0.85rem; font-size:0.74rem; color:var(--t5-slate-500); font-weight:500;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                            Pembayaran Aman &amp; Terenkripsi
                        </div>
                    </div>
                </div>
            </div>

            {{-- STICKY MOBILE BOTTOM SUBMIT BAR --}}
            <div class="t5-mobile-bar">
                <div>
                    <div style="font-size:0.7rem; font-weight:500; color:var(--t5-slate-500);">Total Bayar</div>
                    <div id="t5MobileTotalDisplay" style="font-size:1.04rem; font-weight:700; color:var(--t5-emerald-dark);">
                        Rp {{ number_format($summary['subtotal'] + $pfAmt + $totalAdminAndTax, 0, ',', '.') }}
                    </div>
                </div>
                <button type="button" class="t5-btn-submit" onclick="submitT5Checkout()">
                    Bayar Sekarang →
                </button>
            </div>
        </form>
    </main>

    {{-- VOUCHER MODAL --}}
    <div id="t5VoucherOverlay" class="t5-v-overlay" onclick="closeT5VoucherModal()"></div>
    <div id="t5VoucherModal" class="t5-v-modal">
        <div style="padding:1rem 1.25rem; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; justify-content:space-between;">
            <strong style="font-size:0.94rem; font-weight:700;">Pilih atau Masukkan Voucher</strong>
            <button type="button" onclick="closeT5VoucherModal()" style="border:none; background:#f1f5f9; width:32px; height:32px; border-radius:8px; font-size:1.1rem; cursor:pointer;">&times;</button>
        </div>
        <div style="padding:0.9rem 1.25rem; border-bottom:1px solid #f1f5f9; display:flex; gap:0.5rem;">
            <input type="text" id="t5VoucherInput" class="t5-input" style="min-height:40px; flex:1;" placeholder="Masukkan kode voucher...">
            <button type="button" onclick="applyManualT5Voucher()" style="border:none; background:var(--t5-emerald); color:#fff; border-radius:10px; padding:0 1rem; font-family:inherit; font-weight:600; cursor:pointer;">Pakai</button>
        </div>
        <div id="t5VoucherManualMsg" style="padding:0.4rem 1.25rem 0; font-size:0.78rem; color:#dc2626; display:none;"></div>
        <div id="t5VoucherList" style="padding:0.9rem 1.25rem; overflow-y:auto; flex:1; font-size:0.84rem; color:var(--t5-slate-500);">
            Memuat voucher...
        </div>
    </div>

    {{-- INTERACTIVE VALIDATION / NOTIFICATION POPUP --}}
    <div id="t5PopupOverlay" class="t5-v-overlay" onclick="closeT5PopupModal()" style="z-index:99996;"></div>
    <div id="t5PopupModal" class="t5-popup-modal" role="dialog" aria-modal="true">
        <div style="display:flex; align-items:flex-start; gap:0.75rem; margin-bottom:0.85rem;">
            <div id="t5PopupIcon" style="width:40px; height:40px; border-radius:12px; background:#fef2f2; color:#dc2626; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:1.2rem;">⚠</div>
            <div style="flex:1; min-width:0;">
                <h3 id="t5PopupTitle" style="margin:0 0 0.25rem; font-size:1rem; font-weight:700; color:var(--t5-slate-900);">Data Belum Lengkap</h3>
                <div id="t5PopupBody" style="font-size:0.83rem; color:var(--t5-slate-600); line-height:1.5;"></div>
            </div>
        </div>
        <div style="display:flex; gap:0.55rem; justify-content:flex-end;">
            <button type="button" onclick="closeT5PopupModal()" style="min-height:40px; padding:0.5rem 1rem; border-radius:10px; border:1px solid var(--t5-slate-200); background:#fff; color:var(--t5-slate-700); font-family:inherit; font-size:0.82rem; font-weight:600; cursor:pointer;">Tutup</button>
            <button type="button" id="t5PopupActionBtn" onclick="focusT5PopupTarget()" style="min-height:40px; padding:0.5rem 1.1rem; border-radius:10px; border:none; background:linear-gradient(135deg,#1eb349,#15803d); color:#fff; font-family:inherit; font-size:0.82rem; font-weight:600; cursor:pointer;">Lengkapi Sekarang</button>
        </div>
    </div>

    {{-- FLOATING CORNER TOAST --}}
    <div id="t5CornerToast" class="t5-corner-toast"></div>

    @include('bio.theme5.footer', ['products' => $products, 'config' => $config, 'profile' => $profile, 'username' => $username])

    <script>
        const t5NeedsShipping = @json($needsShipping);
        const t5IsFoodOrder   = @json($isFoodOrder);
        const t5SellerId = {{ (int) ($profile->user_id ?? 0) }};
        const t5CreatorId = {{ (int) ($profile->id ?? 0) }};
        const t5Subtotal = {{ (float) $summary['subtotal'] }};
        const t5BaseFee = {{ (float) ($pfAmt + $totalAdminAndTax) }};
        const t5TotalWeight = {{ max(1, (int) ($summary['total_weight'] ?? 1000)) }};

        let t5SelectedShipping = Number(document.getElementById('shipping_cost_input')?.value || 0);
        let t5DiscountAmt = 0;
        let t5PopupFocusTarget = null;
        let t5ToastTimer = null;

        function fmtRp(num) {
            return 'Rp ' + Math.max(0, Math.round(num)).toLocaleString('id-ID');
        }

        function showT5Toast(message, type = 'info') {
            const toast = document.getElementById('t5CornerToast');
            if (!toast) return;
            toast.className = 't5-corner-toast' + (type === 'success' ? ' is-success' : (type === 'error' ? ' is-error' : ''));
            toast.innerHTML = (type === 'success' ? '✓ ' : (type === 'error' ? '⚠ ' : 'ℹ ')) + message;
            toast.style.display = 'flex';
            clearTimeout(t5ToastTimer);
            t5ToastTimer = setTimeout(() => { toast.style.display = 'none'; }, 3800);
        }

        function showT5InteractivePopup(title, itemsHtml, focusEl = null, iconType = 'warn') {
            t5PopupFocusTarget = focusEl;
            document.querySelectorAll('.t5-field-error').forEach(el => el.classList.remove('t5-field-error'));
            if (focusEl) focusEl.classList.add('t5-field-error');

            const iconEl = document.getElementById('t5PopupIcon');
            if (iconEl) {
                if (iconType === 'success') {
                    iconEl.style.background = '#dcfce7';
                    iconEl.style.color = '#15803d';
                    iconEl.textContent = '✓';
                } else {
                    iconEl.style.background = '#fef2f2';
                    iconEl.style.color = '#dc2626';
                    iconEl.textContent = '⚠';
                }
            }
            document.getElementById('t5PopupTitle').textContent = title;
            document.getElementById('t5PopupBody').innerHTML = itemsHtml;

            const actBtn = document.getElementById('t5PopupActionBtn');
            if (actBtn) actBtn.style.display = focusEl ? 'inline-flex' : 'none';

            document.getElementById('t5PopupOverlay').style.display = 'block';
            document.getElementById('t5PopupModal').style.display = 'block';
        }

        function closeT5PopupModal() {
            document.getElementById('t5PopupOverlay').style.display = 'none';
            document.getElementById('t5PopupModal').style.display = 'none';
        }

        function focusT5PopupTarget() {
            closeT5PopupModal();
            if (t5PopupFocusTarget) {
                t5PopupFocusTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
                setTimeout(() => {
                    if (typeof t5PopupFocusTarget.focus === 'function') t5PopupFocusTarget.focus();
                }, 350);
            }
        }

        function updateT5Totals() {
            const grand = Math.max(0, t5Subtotal + t5BaseFee + t5SelectedShipping - t5DiscountAmt);
            const shipEl = document.getElementById('t5ShippingDisplay');
            if (shipEl) shipEl.textContent = fmtRp(t5SelectedShipping);

            const shipInput = document.getElementById('shipping_cost_input');
            if (shipInput) shipInput.value = Math.round(t5SelectedShipping);

            const discRow = document.getElementById('t5DiscountRow');
            const discEl  = document.getElementById('t5DiscountDisplay');
            if (discRow && discEl) {
                if (t5DiscountAmt > 0) {
                    discRow.style.display = 'flex';
                    discEl.textContent = '- ' + fmtRp(t5DiscountAmt);
                } else {
                    discRow.style.display = 'none';
                }
            }

            const desktopTotal = document.getElementById('t5GrandTotalDisplay');
            const mobileTotal  = document.getElementById('t5MobileTotalDisplay');
            if (desktopTotal) desktopTotal.textContent = fmtRp(grand);
            if (mobileTotal)  mobileTotal.textContent  = fmtRp(grand);
        }

        function toggleT5FnbFields(val) {
            const deliv = document.getElementById('t5FnbDeliveryField');
            const dine  = document.getElementById('t5FnbDineInField');
            const take  = document.getElementById('t5FnbTakeawayField');
            if (deliv) deliv.style.display = (val === 'delivery') ? 'block' : 'none';
            if (dine)  dine.style.display  = (val === 'dine_in') ? 'block' : 'none';
            if (take)  take.style.display  = (val === 'takeaway') ? 'block' : 'none';
        }

        function toggleT5AddressMode(isNew, radioEl) {
            document.querySelectorAll('[data-addr-label]').forEach(el => el.classList.remove('selected'));
            if (radioEl) radioEl.closest('[data-addr-label]')?.classList.add('selected');

            const panel = document.getElementById('t5NewAddressPanel');
            if (panel) panel.style.display = isNew ? 'block' : 'none';

            if (!isNew && radioEl) {
                const savedCityName = radioEl.dataset.cityName || '';
                const savedProvName = radioEl.dataset.provinceName || '';
                if (savedCityName && typeof matchSavedRegionForCost === 'function') {
                    matchSavedRegionForCost(savedProvName, savedCityName);
                }
            } else if (isNew && document.getElementById('courier_name_select')?.value && citySel?.value) {
                checkT5ShippingCost();
            }
        }

        // ── REGION & RAJAONGKIR LOGIC ─────────────────────────────────────────────
        const provSel = document.getElementById('province_select');
        const citySel = document.getElementById('city_select');
        const distSel = document.getElementById('district_select');
        const villSel = document.getElementById('village_select');
        let t5MatchedCityIdForSavedAddr = null;
        let t5MatchedCityNameForSavedAddr = '';

        function resetRegionDropdown(level) {
            if (level <= 1 && citySel) {
                citySel.innerHTML = '<option value="">Pilih Kota / Kabupaten</option>';
                citySel.disabled = true;
                document.getElementById('new_address_city').value = '';
            }
            if (level <= 2 && distSel) {
                distSel.innerHTML = '<option value="">Pilih Kecamatan</option>';
                distSel.disabled = true;
                document.getElementById('new_address_district').value = '';
            }
            if (level <= 3 && villSel) {
                villSel.innerHTML = '<option value="">Pilih Kelurahan / Desa</option>';
                villSel.disabled = true;
                document.getElementById('new_address_village').value = '';
            }
        }

        async function loadProvinces() {
            if (!provSel) return;
            try {
                const res = await fetch(`{{ route('api.rajaongkir.provinces') }}`);
                const data = await res.json();
                provSel.innerHTML = '<option value="">Pilih Provinsi</option>';
                data.forEach(p => {
                    provSel.add(new Option(p.province, p.province_id));
                });

                const checkedAddr = document.querySelector('input[name="address_id"]:checked');
                const isNewAddr = !checkedAddr || checkedAddr.value === 'new';
                if (!isNewAddr) {
                    matchSavedRegionForCost(checkedAddr.dataset.provinceName || '', checkedAddr.dataset.cityName || '');
                    return;
                }

                // Restore old(...) input wilayah setelah redirect validasi / error agar tidak kosong kembali
                const oldProv = (document.getElementById('new_address_province')?.value || '').trim();
                const oldCity = (document.getElementById('new_address_city')?.value || '').trim();
                const oldDist = (document.getElementById('new_address_district')?.value || '').trim();
                const oldVill = (document.getElementById('new_address_village')?.value || '').trim();

                const oldLat = (document.getElementById('new_address_lat')?.value || '').trim();
                const oldLng = (document.getElementById('new_address_lng')?.value || '').trim();
                if (oldLat && oldLng) {
                    const pinWrap = document.getElementById('t5GpsPinWrap');
                    const mapLink = document.getElementById('t5GpsMapLink');
                    if (mapLink) mapLink.href = `https://www.google.com/maps?q=${oldLat},${oldLng}`;
                    if (pinWrap) pinWrap.style.display = 'block';
                }

                if (oldProv) {
                    const targetP = oldProv.toLowerCase().replace(/^(provinsi|daerah istimewa|dki|daerah khusus)\s*/i, '').trim();
                    let matchedProvId = null;
                    for (const opt of provSel.options) {
                        const op = (opt.text || '').toLowerCase().replace(/^(provinsi|daerah istimewa|dki|daerah khusus)\s*/i, '').trim();
                        if (op && (op === targetP || op.includes(targetP) || targetP.includes(op))) {
                            matchedProvId = opt.value;
                            break;
                        }
                    }
                    if (matchedProvId) {
                        provSel.value = matchedProvId;
                        document.getElementById('new_address_province').value = provSel.options[provSel.selectedIndex]?.text || oldProv;
                        const matchedCityId = await loadCities(matchedProvId, oldCity || null);
                        if (matchedCityId) {
                            const chosenCityText = citySel.options[citySel.selectedIndex]?.text || oldCity;
                            await loadDistricts(matchedCityId, matchedProvId, chosenCityText, oldDist || null, oldVill || null);
                            if (document.getElementById('courier_name_select')?.value) {
                                await checkT5ShippingCost();
                            }
                        }
                    }
                }
            } catch (e) {
                provSel.innerHTML = '<option value="">Gagal memuat provinsi</option>';
            }
        }

        async function loadCities(provId, autoCityName = null) {
            if (!citySel || !provId) return null;
            citySel.innerHTML = '<option value="">Memuat kota...</option>';
            citySel.disabled = true;
            try {
                const pName = provSel?.selectedIndex > 0 ? provSel.options[provSel.selectedIndex].text : (document.getElementById('new_address_province')?.value || '');
                const res = await fetch(`{{ url('/api/rajaongkir/cities') }}/${provId}?province_name=${encodeURIComponent(pName)}`);
                const data = await res.json();
                citySel.innerHTML = '<option value="">Pilih Kota / Kabupaten</option>';
                let matchedVal = null;
                data.forEach(c => {
                    const label = c.type && c.type !== 'Kota/Kabupaten' ? `${c.type} ${c.city_name}` : c.city_name;
                    const opt = new Option(label, c.city_id);
                    citySel.add(opt);
                    if (autoCityName) {
                        const cleanAuto = autoCityName.toLowerCase().replace(/^(kota|kabupaten|kab\.)\s*/i, '').trim();
                        const cleanC = (c.city_name || '').toLowerCase().replace(/^(kota|kabupaten|kab\.)\s*/i, '').trim();
                        if (cleanC === cleanAuto || (cleanAuto && (cleanC.includes(cleanAuto) || cleanAuto.includes(cleanC)))) {
                            matchedVal = c.city_id;
                        }
                    }
                });
                citySel.disabled = false;
                if (matchedVal) {
                    citySel.value = matchedVal;
                    document.getElementById('new_address_city').value = citySel.options[citySel.selectedIndex]?.text || '';
                    if (document.getElementById('courier_name_select')?.value) checkT5ShippingCost();
                }
                return matchedVal;
            } catch (e) {
                citySel.innerHTML = '<option value="">Gagal memuat kota</option>';
                citySel.disabled = false;
                return null;
            }
        }

        async function loadDistricts(cityId, provId, cityName, autoDistName = null, autoVillName = null) {
            if (!distSel || !cityId) return null;
            distSel.innerHTML = '<option value="">Memuat kecamatan...</option>';
            distSel.disabled = true;
            try {
                const res = await fetch(`{{ url('/api/rajaongkir/districts') }}/${cityId}?city_name=${encodeURIComponent(cityName || '')}&province_id=${encodeURIComponent(provId || '')}`);
                const data = await res.json();
                distSel.innerHTML = '<option value="">Pilih Kecamatan</option>';
                let matchedDist = null;
                data.forEach(d => {
                    const opt = new Option(d.district_name, d.district_id);
                    if (d.postal_code) opt.dataset.postal = d.postal_code;
                    distSel.add(opt);
                    if (autoDistName) {
                        const cleanD = (d.district_name || '').toLowerCase().replace(/^kecamatan\s*/i, '').trim();
                        const cleanA = autoDistName.toLowerCase().replace(/^kecamatan\s*/i, '').trim();
                        if (cleanD === cleanA || (cleanA && (cleanD.includes(cleanA) || cleanA.includes(cleanD)))) {
                            matchedDist = d.district_id;
                        }
                    }
                });
                distSel.disabled = false;
                if (matchedDist) {
                    distSel.value = matchedDist;
                    const sOpt = distSel.options[distSel.selectedIndex];
                    const chosenDistName = sOpt?.text || '';
                    document.getElementById('new_address_district').value = chosenDistName;
                    if (sOpt?.dataset?.postal && !document.getElementById('new_address_postal').value) {
                        document.getElementById('new_address_postal').value = sOpt.dataset.postal;
                    }
                    await loadVillages(matchedDist, chosenDistName, cityName, provId, cityId, autoVillName);
                }
                return matchedDist;
            } catch (e) {
                distSel.innerHTML = '<option value="">Gagal memuat kecamatan</option>';
                distSel.disabled = false;
                return null;
            }
        }

        async function loadVillages(districtId, districtName = '', cityName = '', provId = '', cityId = '', autoVillName = null) {
            if (!villSel || !districtId) return;
            villSel.innerHTML = '<option value="">Memuat kelurahan...</option>';
            villSel.disabled = true;
            try {
                const q = `?district_name=${encodeURIComponent(districtName)}&city_name=${encodeURIComponent(cityName)}&province_id=${encodeURIComponent(provId)}&city_id=${encodeURIComponent(cityId)}`;
                const res = await fetch(`{{ url('/api/rajaongkir/subdistricts') }}/${districtId}${q}`);
                const data = await res.json();
                villSel.innerHTML = '<option value="">Pilih Kelurahan / Desa</option>';
                let matchedVill = null;
                data.forEach(v => {
                    const opt = new Option(v.village_name, v.village_id);
                    villSel.add(opt);
                    if (autoVillName) {
                        const vn = (v.village_name || '').toLowerCase().replace(/^(kelurahan|desa|kel\.?)\s*/i, '').trim();
                        const an = autoVillName.toLowerCase().replace(/^(kelurahan|desa|kel\.?)\s*/i, '').trim();
                        if (vn === an || (an && (vn.includes(an) || an.includes(vn)))) {
                            matchedVill = v.village_id;
                        }
                    }
                });
                villSel.disabled = false;
                if (matchedVill) {
                    villSel.value = matchedVill;
                    document.getElementById('new_address_village').value = villSel.options[villSel.selectedIndex]?.text || autoVillName;
                }
            } catch (e) {
                villSel.innerHTML = '<option value="">Kelurahan tidak tersedia</option>';
                villSel.disabled = false;
            }
        }

        async function matchSavedRegionForCost(provName, cityName) {
            if (!provSel || !provName || !cityName) return;
            const targetP = provName.toLowerCase().replace(/^(provinsi|daerah istimewa|dki|daerah khusus)\s*/i, '').trim();
            let pid = null;
            for (const opt of provSel.options) {
                const op = opt.text.toLowerCase().replace(/^(provinsi|daerah istimewa|dki|daerah khusus)\s*/i, '').trim();
                if (op && (op === targetP || op.includes(targetP) || targetP.includes(op))) {
                    pid = opt.value;
                    break;
                }
            }
            if (!pid) return;
            try {
                const res = await fetch(`{{ url('/api/rajaongkir/cities') }}/${pid}?province_name=${encodeURIComponent(provName || '')}`);
                const data = await res.json();
                const cleanAuto = cityName.toLowerCase().replace(/^(kota|kabupaten|kab\.)\s*/i, '').trim();
                const found = data.find(c => {
                    const cn = (c.city_name || '').toLowerCase().replace(/^(kota|kabupaten|kab\.)\s*/i, '').trim();
                    return cn === cleanAuto || cn.includes(cleanAuto) || cleanAuto.includes(cn);
                });
                if (found) {
                    t5MatchedCityIdForSavedAddr = found.city_id;
                    t5MatchedCityNameForSavedAddr = found.city_name || cityName;
                    if (document.getElementById('courier_name_select')?.value) {
                        checkT5ShippingCost();
                    }
                }
            } catch (e) {}
        }

        if (provSel) {
            provSel.addEventListener('change', function () {
                this.classList.remove('t5-field-error');
                resetRegionDropdown(1);
                document.getElementById('new_address_province').value = this.selectedIndex > 0 ? this.options[this.selectedIndex].text : '';
                if (this.value) loadCities(this.value);
            });
        }
        if (citySel) {
            citySel.addEventListener('change', function () {
                this.classList.remove('t5-field-error');
                resetRegionDropdown(2);
                const opt = this.options[this.selectedIndex];
                document.getElementById('new_address_city').value = opt?.value ? opt.text : '';
                if (this.value) {
                    loadDistricts(this.value, provSel?.value || '', opt?.text || '');
                    if (document.getElementById('courier_name_select')?.value) checkT5ShippingCost();
                }
            });
        }
        if (distSel) {
            distSel.addEventListener('change', function () {
                this.classList.remove('t5-field-error');
                resetRegionDropdown(3);
                const opt = this.options[this.selectedIndex];
                const dName = opt?.value ? opt.text : '';
                document.getElementById('new_address_district').value = dName;
                if (opt?.dataset?.postal && !document.getElementById('new_address_postal').value) {
                    document.getElementById('new_address_postal').value = opt.dataset.postal;
                }
                if (this.value) {
                    loadVillages(this.value, dName, citySel?.options[citySel.selectedIndex]?.text || '', provSel?.value || '', citySel?.value || '');
                    if (document.getElementById('courier_name_select')?.value) checkT5ShippingCost();
                }
            });
        }
        if (villSel) {
            villSel.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                document.getElementById('new_address_village').value = opt?.value ? opt.text : '';
                if (this.value && document.getElementById('courier_name_select')?.value) checkT5ShippingCost();
            });
        }

        function getActiveDestinationInfo() {
            const checkedAddr = document.querySelector('input[name="address_id"]:checked');
            if (checkedAddr && checkedAddr.value !== 'new') {
                return {
                    id: t5MatchedCityIdForSavedAddr || (checkedAddr.dataset.cityName ? 9999 : null),
                    province: checkedAddr.dataset.provinceName || '',
                    name: t5MatchedCityNameForSavedAddr || checkedAddr.dataset.cityName || '',
                    district: checkedAddr.dataset.districtName || '',
                    village: checkedAddr.dataset.villageName || '',
                    postal: checkedAddr.dataset.postalCode || ''
                };
            }
            return {
                id: citySel?.value || null,
                province: (provSel?.selectedIndex > 0 ? provSel.options[provSel.selectedIndex]?.text : '') || document.getElementById('new_address_province')?.value || '',
                name: (citySel?.selectedIndex > 0 ? citySel.options[citySel.selectedIndex]?.text : '') || document.getElementById('new_address_city')?.value || '',
                district: (distSel?.selectedIndex > 0 ? distSel.options[distSel.selectedIndex]?.text : '') || document.getElementById('new_address_district')?.value || '',
                village: (villSel?.selectedIndex > 0 ? villSel.options[villSel.selectedIndex]?.text : '') || document.getElementById('new_address_village')?.value || '',
                postal: document.getElementById('new_address_postal')?.value || ''
            };
        }

        document.getElementById('courier_name_select')?.addEventListener('change', function () {
            this.classList.remove('t5-field-error');
            checkT5ShippingCost();
        });

        async function checkT5ShippingCost() {
            const courier = document.getElementById('courier_name_select')?.value;
            const destInfo = getActiveDestinationInfo();
            const container = document.getElementById('courier_service_container');
            const hiddenSvc = document.getElementById('courier_service_hidden');
            const loadingEl = document.getElementById('ongkir_loading');

            if (!courier) return;
            if (!destInfo.id) {
                container.innerHTML = '<div style="padding:0.9rem; border:1.5px dashed #f59e0b; border-radius:11px; background:#fffbeb; color:#b45309; font-size:0.82rem; font-weight:600;">Silakan pilih Provinsi &amp; Kota/Kabupaten tujuan terlebih dahulu.</div>';
                return;
            }

            const preferredSvc = (hiddenSvc?.value || '').trim();
            if (loadingEl) loadingEl.style.display = 'flex';
            hiddenSvc.value = '';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                const res = await fetch(`{{ route('api.rajaongkir.cost') }}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({
                        destination: parseInt(destInfo.id),
                        destination_province: destInfo.province || '',
                        destination_name: destInfo.name,
                        destination_district: destInfo.district || '',
                        destination_village: destInfo.village || '',
                        destination_postal: destInfo.postal || '',
                        weight: t5TotalWeight,
                        courier: courier,
                        seller_id: t5SellerId,
                        creator_id: t5CreatorId
                    })
                });
                const data = await res.json();
                if (loadingEl) loadingEl.style.display = 'none';

                if (data.manual) {
                    container.innerHTML = `
                        <label class="t5-service-card selected">
                            <input type="radio" name="courier_service_radio" value="manual" data-cost="0" checked onchange="onSelectT5Service(this)">
                            <div style="flex:1;">
                                <div style="font-size:0.88rem; font-weight:600;">Kurir Toko / Manual</div>
                                <div style="font-size:0.76rem; color:var(--t5-slate-500);">Ongkir dikonfirmasi langsung oleh penjual</div>
                            </div>
                            <div style="font-weight:700; color:var(--t5-emerald-dark);">Rp 0</div>
                        </label>
                    `;
                    hiddenSvc.value = 'manual';
                    t5SelectedShipping = 0;
                    updateT5Totals();
                    return;
                }

                if (!Array.isArray(data) || data.length === 0) {
                    container.innerHTML = '<div style="padding:0.9rem; border:1px solid #fecaca; border-radius:11px; background:#fef2f2; color:#991b1b; font-size:0.82rem;">Layanan pengiriman untuk kurir ini belum tersedia ke tujuan Anda. Silakan pilih kurir lain.</div>';
                    t5SelectedShipping = 0;
                    updateT5Totals();
                    return;
                }

                container.innerHTML = data.map((svc, idx) => {
                    const costVal = svc.cost?.[0]?.value ?? 0;
                    const etdVal  = svc.cost?.[0]?.etd ? `Estimasi ${svc.cost[0].etd} hari` : 'Estimasi standar';
                    const isMatch = preferredSvc ? (String(svc.service) === preferredSvc) : (idx === 0);
                    const checked = isMatch ? 'checked' : '';
                    const selCls  = isMatch ? 'selected' : '';
                    return `
                        <label class="t5-service-card ${selCls}">
                            <input type="radio" name="courier_service_radio" value="${svc.service}" data-cost="${costVal}" ${checked} onchange="onSelectT5Service(this)">
                            <div style="flex:1; min-width:0;">
                                <div style="font-size:0.86rem; font-weight:600; color:var(--t5-slate-900);">${svc.service} <span style="font-weight:400; color:var(--t5-slate-500);">(${svc.description || 'Reguler'})</span></div>
                                <div style="font-size:0.74rem; color:var(--t5-slate-500); margin-top:2px;">${etdVal}</div>
                            </div>
                            <div style="font-size:0.9rem; font-weight:700; color:var(--t5-emerald-dark); white-space:nowrap;">${fmtRp(costVal)}</div>
                        </label>
                    `;
                }).join('');

                const selectedRadio = container.querySelector('input[name="courier_service_radio"]:checked')
                    || container.querySelector('input[name="courier_service_radio"]');
                if (selectedRadio) {
                    selectedRadio.checked = true;
                    selectedRadio.closest('.t5-service-card')?.classList.add('selected');
                    onSelectT5Service(selectedRadio);
                }
            } catch (e) {
                if (loadingEl) loadingEl.style.display = 'none';
                container.innerHTML = '<div style="padding:0.9rem; border:1px solid #fecaca; border-radius:11px; background:#fef2f2; color:#991b1b; font-size:0.82rem;">Gagal menghitung ongkos kirim. Silakan coba lagi.</div>';
                showT5Toast('Gagal menghitung ongkos kirim.', 'error');
            }
        }

        function onSelectT5Service(radio) {
            document.querySelectorAll('.t5-service-card').forEach(el => el.classList.remove('selected'));
            radio.closest('.t5-service-card')?.classList.add('selected');
            document.getElementById('courier_service_hidden').value = radio.value;
            t5SelectedShipping = parseFloat(radio.dataset.cost || 0);
            updateT5Totals();
        }

        // ── GPS GEOLOCATION (Minta Izin + Kelurahan + Alamat Lengkap) ──────────
        function requestT5GpsLocation(isFnbOnly = false) {
            const statusEl = document.getElementById('t5GpsStatus');
            const btnEl = document.getElementById('t5GpsBtn');
            if (!statusEl) return;

            statusEl.style.display = 'block';
            statusEl.style.color = '#334155';
            statusEl.textContent = '📡 Meminta izin lokasi GPS dari browser/perangkat Anda...';

            if (!navigator.geolocation) {
                showT5InteractivePopup('Browser Tidak Mendukung GPS', 'Perangkat atau browser Anda tidak mendukung akses lokasi GPS. Silakan pilih alamat pengiriman secara manual.');
                statusEl.style.color = '#dc2626';
                statusEl.textContent = '⚠ Browser Anda tidak mendukung fitur lokasi GPS.';
                return;
            }

            if (btnEl) btnEl.disabled = true;

            navigator.geolocation.getCurrentPosition(
                async function (pos) {
                    const lat = pos.coords.latitude;
                    const lon = pos.coords.longitude;
                    document.getElementById('new_address_lat').value = lat;
                    document.getElementById('new_address_lng').value = lon;

                    const pinWrap = document.getElementById('t5GpsPinWrap');
                    const mapLink = document.getElementById('t5GpsMapLink');
                    if (pinWrap && mapLink) {
                        mapLink.href = `https://maps.google.com/?q=${lat},${lon}`;
                        pinWrap.style.display = 'block';
                    }

                    statusEl.textContent = '⏳ Mengonversi koordinat GPS menjadi provinsi, kota, kecamatan, kelurahan & alamat lengkap...';
                    try {
                        const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lon}&zoom=18&addressdetails=1&accept-language=id`);
                        const geo = await res.json();
                        const addr = geo?.address || {};

                        const rawProv = (addr.state || '').toLowerCase().replace(/^(provinsi|daerah istimewa|dki|daerah khusus)\s*/i, '').trim();
                        const rawCity = addr.city || addr.county || addr.town || addr.municipality || '';
                        const rawDist = addr.city_district || addr.suburb || addr.district || '';
                        const rawVill = addr.village || addr.neighbourhood || addr.quarter || addr.hamlet || '';

                        const roadParts = [
                            addr.road,
                            addr.house_number ? 'No. ' + addr.house_number : null,
                            addr.neighbourhood && addr.neighbourhood !== rawVill ? addr.neighbourhood : null,
                            rawVill,
                            rawDist && rawDist !== rawVill ? 'Kec. ' + rawDist : null,
                            rawCity,
                            addr.postcode
                        ].filter(Boolean);
                        const composedAddr = roadParts.length >= 2 ? roadParts.join(', ') : (geo?.display_name || roadParts.join(', '));

                        if (isFnbOnly) {
                            const fnbField = document.getElementById('fnb_delivery_addr');
                            if (fnbField && composedAddr) fnbField.value = composedAddr;
                            statusEl.style.color = '#15803d';
                            statusEl.textContent = '✓ Lokasi GPS & alamat lengkap berhasil diisi otomatis.';
                            showT5Toast('Lokasi GPS & alamat berhasil disematkan', 'success');
                            if (btnEl) btnEl.disabled = false;
                            return;
                        }

                        if (addr.postcode && document.getElementById('new_address_postal')) {
                            document.getElementById('new_address_postal').value = addr.postcode;
                        }
                        if (composedAddr && document.getElementById('new_address_full')) {
                            document.getElementById('new_address_full').value = composedAddr;
                        }

                        if (provSel && rawProv) {
                            let matchedProvId = null;
                            for (const opt of provSel.options) {
                                const op = opt.text.toLowerCase().replace(/^(provinsi|daerah istimewa|dki|daerah khusus)\s*/i, '').trim();
                                if (op && (op === rawProv || op.includes(rawProv) || rawProv.includes(op))) {
                                    matchedProvId = opt.value;
                                    break;
                                }
                            }
                            if (matchedProvId) {
                                provSel.value = matchedProvId;
                                document.getElementById('new_address_province').value = provSel.options[provSel.selectedIndex]?.text || '';
                                const matchedCityId = await loadCities(matchedProvId, rawCity);
                                if (matchedCityId) {
                                    const matchedCityText = citySel.options[citySel.selectedIndex]?.text || rawCity;
                                    await loadDistricts(matchedCityId, matchedProvId, matchedCityText, rawDist, rawVill);
                                }
                            }
                        }

                        statusEl.style.color = '#15803d';
                        statusEl.textContent = '✓ Lokasi GPS ditemukan! Provinsi, Kota/Kab, Kecamatan, Kelurahan/Desa, Kode Pos & Alamat Lengkap telah terisi otomatis.';
                        showT5Toast('Alamat & wilayah berhasil diisi otomatis via GPS', 'success');
                    } catch (e) {
                        statusEl.style.color = '#b45309';
                        statusEl.textContent = '✓ Koordinat GPS tersimpan, namun gagal membaca detail wilayah otomatis. Silakan pilih wilayah secara manual.';
                        showT5Toast('Koordinat GPS tersimpan, silakan pilih wilayah manual', 'info');
                    } finally {
                        if (btnEl) btnEl.disabled = false;
                    }
                },
                function (err) {
                    if (btnEl) btnEl.disabled = false;
                    statusEl.style.color = '#dc2626';
                    if (err.code === 1) {
                        const msg = 'Izin akses lokasi GPS ditolak oleh browser Anda. Klik ikon gembok di bilah URL, izinkan <strong>Lokasi</strong>, lalu coba lagi.';
                        statusEl.innerHTML = '⚠ ' + msg;
                        showT5InteractivePopup('Izin Lokasi GPS Diperlukan', msg);
                    } else {
                        const msg = 'Gagal mendeteksi lokasi GPS (' + (err.message || 'timeout') + '). Pastikan GPS perangkat aktif atau pilih wilayah secara manual.';
                        statusEl.textContent = '⚠ ' + msg;
                        showT5InteractivePopup('Lokasi GPS Tidak Terjangkau', msg);
                    }
                },
                { enableHighAccuracy: true, timeout: 15000 }
            );
        }

        // ── VOUCHER LOGIC ────────────────────────────────────────────────────────
        function openT5VoucherModal() {
            document.getElementById('t5VoucherOverlay').style.display = 'block';
            document.getElementById('t5VoucherModal').style.display = 'flex';
            const listEl = document.getElementById('t5VoucherList');
            listEl.innerHTML = 'Memuat voucher...';
            fetch(`{{ route('api.coupons.index') }}?subtotal=${t5Subtotal}`)
                .then(r => r.json())
                .then(vouchers => {
                    if (!Array.isArray(vouchers) || vouchers.length === 0) {
                        listEl.innerHTML = '<div style="text-align:center; padding:1.5rem; color:#94a3b8;">Belum ada voucher tersedia.</div>';
                        return;
                    }
                    listEl.innerHTML = vouchers.map(v => `
                        <div style="border:1.5px solid ${v.eligible ? '#86efac' : '#e2e8f0'}; background:${v.eligible ? '#f0fdf4' : '#f8fafc'}; border-radius:12px; padding:0.85rem 1rem; margin-bottom:0.65rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem;">
                            <div style="min-width:0;">
                                <div style="font-weight:700; color:#0f172a; font-size:0.86rem;">${v.code}</div>
                                <div style="font-size:0.75rem; color:#475569; margin-top:2px;">${v.name || v.description || ''}</div>
                            </div>
                            ${v.eligible
                                ? `<button type="button" onclick="applyT5VoucherCode('${v.code}', ${v.estimated_discount || 0}, '${v.estimated_discount_fmt || ''}')" style="border:none; background:#1eb349; color:#fff; padding:0.45rem 0.85rem; border-radius:8px; font-weight:600; font-size:0.78rem; cursor:pointer; flex-shrink:0;">Pakai</button>`
                                : `<span style="font-size:0.72rem; color:#94a3b8; font-weight:600;">Belum memenuhi syarat</span>`
                            }
                        </div>
                    `).join('');
                })
                .catch(() => {
                    listEl.innerHTML = '<div style="text-align:center; padding:1.5rem; color:#dc2626;">Gagal memuat daftar voucher.</div>';
                });
        }

        function closeT5VoucherModal() {
            document.getElementById('t5VoucherOverlay').style.display = 'none';
            document.getElementById('t5VoucherModal').style.display = 'none';
        }

        async function applyManualT5Voucher() {
            const code = document.getElementById('t5VoucherInput').value.trim();
            const msgEl = document.getElementById('t5VoucherManualMsg');
            if (!code) return;
            msgEl.style.display = 'block';
            msgEl.style.color = '#64748b';
            msgEl.textContent = 'Memvalidasi voucher...';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';
                const res = await fetch(`{{ route('api.coupons.validate') }}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
                    body: JSON.stringify({ code: code, subtotal: t5Subtotal })
                });
                const data = await res.json();
                if (data.valid) {
                    applyT5VoucherCode(data.code || code, data.discount || 0, data.discount_fmt || '');
                    msgEl.style.display = 'none';
                } else {
                    msgEl.style.color = '#dc2626';
                    msgEl.textContent = data.message || 'Kode voucher tidak valid.';
                }
            } catch (e) {
                msgEl.style.color = '#dc2626';
                msgEl.textContent = 'Gagal memvalidasi voucher.';
            }
        }

        function applyT5VoucherCode(code, discountAmt, fmtSave) {
            document.getElementById('coupon_code_input').value = code;
            t5DiscountAmt = Number(discountAmt || 0);
            document.getElementById('voucher-applied-code').textContent = '✓ Voucher: ' + code;
            document.getElementById('voucher-applied-save').textContent = fmtSave || ('Hemat ' + fmtRp(t5DiscountAmt));
            document.getElementById('voucher-applied-state').style.display = 'flex';
            document.getElementById('voucher-picker-btn').style.display = 'none';
            updateT5Totals();
            closeT5VoucherModal();
            showT5Toast('Voucher ' + code + ' berhasil diterapkan', 'success');
        }

        function removeT5Voucher() {
            document.getElementById('coupon_code_input').value = '';
            t5DiscountAmt = 0;
            document.getElementById('voucher-applied-state').style.display = 'none';
            document.getElementById('voucher-picker-btn').style.display = 'flex';
            updateT5Totals();
            showT5Toast('Voucher dilepas', 'info');
        }

        // ── SUBMIT CHECKOUT VALIDATION (POP-UP INTERAKTIF + SCROLL KE FIELD) ─────
        function submitT5Checkout() {
            const form = document.getElementById('t5CheckoutForm');
            if (!form) return;

            const missing = [];
            let firstTarget = null;
            const addMissing = (label, el) => {
                missing.push(label);
                if (!firstTarget && el) firstTarget = el;
            };

            @guest
                const gName  = document.getElementById('guest_name_input');
                const gPhone = document.getElementById('guest_phone_input');
                const gEmail = document.getElementById('guest_email_input');
                if (!gName?.value.trim())  addMissing('Nama Lengkap Pemesan', gName);
                if (!gPhone?.value.trim()) addMissing('No. WhatsApp / HP Pemesan', gPhone);
                if (!gEmail?.value.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(gEmail.value.trim())) {
                    addMissing('Email Aktif Pemesan yang valid', gEmail);
                }
            @endguest

            if (t5NeedsShipping) {
                const checkedAddr = document.querySelector('input[name="address_id"]:checked');
                const isNewAddr = !checkedAddr || checkedAddr.value === 'new';

                if (isNewAddr) {
                    const rec  = document.getElementById('new_address_receiver');
                    const ph   = document.getElementById('new_address_phone');
                    const prov = document.getElementById('new_address_province');
                    const city = document.getElementById('new_address_city');
                    const dist = document.getElementById('new_address_district');
                    const post = document.getElementById('new_address_postal');
                    const full = document.getElementById('new_address_full');

                    if (!rec?.value.trim())  addMissing('Nama Lengkap Penerima', rec);
                    if (!ph?.value.trim())   addMissing('No. HP Penerima', ph);
                    if (!prov?.value.trim()) addMissing('Provinsi Tujuan', provSel);
                    if (!city?.value.trim()) addMissing('Kota / Kabupaten Tujuan', citySel);
                    if (!dist?.value.trim()) addMissing('Kecamatan Tujuan', distSel);
                    if (!post?.value.trim()) addMissing('Kode Pos', post);
                    if (!full?.value.trim()) addMissing('Alamat Lengkap (Jalan / No. Rumah)', full);
                }

                const courierSel = document.getElementById('courier_name_select');
                const svcHidden  = document.getElementById('courier_service_hidden');
                if (!courierSel?.value) {
                    addMissing('Kurir / Ekspedisi Pengiriman', courierSel);
                } else if (!svcHidden?.value) {
                    addMissing('Layanan Pengiriman & Ongkos Kirim', document.getElementById('courier_service_container'));
                }
            } else if (t5IsFoodOrder) {
                const fnbType = document.getElementById('fnb_service_type_select')?.value;
                const fnbAddr = document.getElementById('fnb_delivery_addr');
                if (fnbType === 'delivery' && !fnbAddr?.value.trim()) {
                    addMissing('Alamat Pengantaran Lengkap', fnbAddr);
                }
            }

            if (missing.length > 0) {
                const listHtml = '<div style="margin-bottom:0.4rem;">Mohon lengkapi bagian berikut sebelum melanjutkan pembayaran:</div><ul style="margin:0; padding-left:1.15rem; color:#991b1b;">'
                    + missing.map(m => `<li style="margin-bottom:2px;"><strong>${m}</strong></li>`).join('')
                    + '</ul>';
                showT5InteractivePopup('Data Checkout Belum Lengkap', listHtml, firstTarget, 'warn');
                return;
            }

            document.querySelectorAll('.t5-btn-submit').forEach(b => {
                b.disabled = true;
                b.textContent = 'Memproses Pesanan...';
            });
            form.submit();
        }

        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.t5-input, .t5-select, .t5-textarea').forEach(el => {
                el.addEventListener('input', () => el.classList.remove('t5-field-error'));
                el.addEventListener('change', () => el.classList.remove('t5-field-error'));
            });
            if (t5NeedsShipping) loadProvinces();
            updateT5Totals();
        });
    </script>
</body>

</html>
