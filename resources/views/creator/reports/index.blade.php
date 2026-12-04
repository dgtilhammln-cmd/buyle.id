@extends('creator.layout')

@section('title', 'Laporan Penjualan – Creator Studio')
@section('page_title', 'Laporan Penjualan')
@section('page_subtitle', 'Pantau trafik visitor, sumber klik, dan data pembelian produkmu.')

@section('topbar_actions')
    @php $activeTab = request('tab', 'pembeli'); @endphp
    <div class="filter-bar">
        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['filter' => 'this_month', 'tab' => $activeTab])) }}"
            class="filter-btn {{ $filter === 'this_month' ? 'active' : '' }}" id="filterBtnThisMonth">Bulan Ini</a>
        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['filter' => '7', 'tab' => $activeTab])) }}"
            class="filter-btn {{ $filter === '7' ? 'active' : '' }}" id="filterBtn7">7 Hari</a>
        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['filter' => '30', 'tab' => $activeTab])) }}"
            class="filter-btn {{ $filter === '30' ? 'active' : '' }}" id="filterBtn30">30 Hari</a>
        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['filter' => 'this_year', 'tab' => $activeTab])) }}"
            class="filter-btn {{ $filter === 'this_year' ? 'active' : '' }}" id="filterBtnThisYear">Tahun Ini</a>
        <div class="filter-divider"></div>
        <button type="button" class="filter-custom-btn {{ $filter === 'custom' ? 'active' : '' }}" id="btnOpenCustomDate">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                <line x1="16" y1="2" x2="16" y2="6" />
                <line x1="8" y1="2" x2="8" y2="6" />
                <line x1="3" y1="10" x2="21" y2="10" />
            </svg>
            @if($filter === 'custom')
                {{ \Carbon\Carbon::parse($startDate)->format('d M') }} – {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}
            @else
                Custom
            @endif
        </button>
    </div>
@endsection

@section('styles')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <style>
        /* ════════════════════════════════════════
                                       Mobile Header – Laporan Penjualan
                                       100% SAMA PERSIS dengan Kelola Produk
                                    ════════════════════════════════════════ */
        .cr-mob-page-header {
            display: none;
        }

        @media (max-width: 991px) {
            .cr-mob-page-header {
                display: flex !important;
                align-items: center;
                justify-content: space-between;
                padding: max(0.65rem, calc(0.5rem + env(safe-area-inset-top, 0px))) 0 1rem;
                margin-bottom: 0.25rem;
            }

            .cr-mob-page-header .prod-mobile-btn {
                width: 40px;
                height: 40px;
                border-radius: 50%;
                background: #ffffff;
                border: 1.5px solid #f1ece4;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #0f172a;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
                cursor: pointer;
                text-decoration: none;
                transition: all 0.2s ease;
                flex-shrink: 0;
            }

            .cr-mob-page-header .prod-mobile-btn:active {
                transform: scale(0.92);
            }

            .cr-mob-page-header .prod-mobile-title {
                margin: 0;
                font-size: 1.1rem;
                font-weight: 800;
                color: #0f172a;
                letter-spacing: -0.01em;
                font-family: 'Montserrat', sans-serif;
            }

            /* Sembunyikan desktop topbar row di mobile */
            .cr-topbar-header-row {
                display: none !important;
            }

            /* Kompres padding atas konten */
            .cr-main-canvas {
                padding-top: 0 !important;
            }
        }

        * {
            font-family: 'Montserrat', sans-serif;
        }

        /* ── Header ─────────────────────────────────────────────── */
        .rp-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.75rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .rp-title {
            font-size: 1.6rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 0.2rem;
        }

        .rp-sub {
            font-size: 0.82rem;
            color: #64748b;
            margin: 0;
            font-weight: 400;
        }

        /* ── Filter Bar ──────────────────────────────────────────── */
        .filter-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            background: #fff;
            padding: 0.4rem;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.45rem 1rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            background: transparent;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .filter-btn:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            color: #fff;
        }

        .filter-divider {
            width: 1px;
            height: 20px;
            background: #e2e8f0;
        }

        .filter-custom-btn {
            padding: 0.45rem 0.9rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.4rem;
            transition: 0.2s;
        }

        .filter-custom-btn:hover {
            border-color: #1eb349;
            color: #1eb349;
        }

        .filter-custom-btn.active {
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            color: #fff;
            border-color: transparent;
        }

        /* ── Custom Date Modal ───────────────────────────────────── */
        .date-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
            z-index: 999;
            align-items: center;
            justify-content: center;
        }

        .date-modal-overlay.show {
            display: flex;
        }

        .date-modal {
            background: #fff;
            border-radius: 20px;
            padding: 1.75rem;
            width: 360px;
            max-width: 95vw;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.18);
        }

        .date-modal h4 {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0 0 1.25rem;
        }

        .date-input-group {
            margin-bottom: 1rem;
        }

        .date-input-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 0.35rem;
        }

        .date-input-group input {
            width: 100%;
            padding: 0.6rem 0.8rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.85rem;
            font-family: 'Montserrat', sans-serif;
            outline: none;
            transition: 0.2s;
            box-sizing: border-box;
        }

        .date-input-group input:focus {
            border-color: #1eb349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
        }

        .date-modal-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.25rem;
        }

        .btn-apply {
            flex: 1;
            padding: 0.65rem;
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
        }

        .btn-cancel {
            padding: 0.65rem 1rem;
            background: #f1f5f9;
            color: #475569;
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
        }

        /* ── Metric Cards & Luxury Banking Card ──────────────────── */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .metric-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .metric-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
            border-color: #cbd5e1;
        }

        .metric-card.dark {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: #ffffff;
            border-color: #334155;
        }

        .metric-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.6rem;
        }

        .metric-card.dark .metric-label {
            color: #94a3b8;
        }

        .metric-value {
            font-size: 1.75rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        .metric-card.dark .metric-value {
            color: #ffffff;
        }

        .rp-hero-section {
            display: grid;
            grid-template-columns: minmax(320px, 440px) 1fr;
            gap: 1.25rem;
            margin-bottom: 1.75rem;
            align-items: stretch;
        }

        @media (max-width: 960px) {
            .rp-hero-section {
                grid-template-columns: 1fr;
            }
        }

        .luxury-card-wrapper {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .luxury-card {
            position: relative;
            border-radius: 20px;
            padding: 1.4rem 1.6rem;
            min-height: 220px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.18);
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease;
            user-select: none;
            box-sizing: border-box;
        }

        .luxury-card:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 0 22px 45px rgba(0, 0, 0, 0.26);
        }

        .luxury-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(115deg,
                    rgba(255, 255, 255, 0) 30%,
                    rgba(255, 255, 255, 0.12) 48%,
                    rgba(255, 255, 255, 0.25) 50%,
                    rgba(255, 255, 255, 0.12) 52%,
                    rgba(255, 255, 255, 0) 70%);
            pointer-events: none;
            transform: rotate(25deg);
        }

        /* Tier 1: Perintis (Matte Silver / Brushed Steel) */
        .luxury-card.tier-silver {
            background: linear-gradient(135deg, #f1f5f9 0%, #cbd5e1 50%, #94a3b8 100%);
            border: 1px solid rgba(255, 255, 255, 0.75);
            color: #0f172a;
            box-shadow: 0 12px 30px rgba(148, 163, 184, 0.3);
        }

        .luxury-card.tier-silver .lc-label,
        .luxury-card.tier-silver .lc-holder-label {
            color: #475569;
        }

        .luxury-card.tier-silver .lc-amount {
            color: #0f172a;
            text-shadow: 0 1px 2px rgba(255, 255, 255, 0.7);
        }

        .luxury-card.tier-silver .lc-tier-badge {
            background: rgba(15, 23, 42, 0.08);
            color: #0f172a;
            border: 1px solid rgba(15, 23, 42, 0.15);
        }

        /* Tier 2: Hustler (Titanium Gray Card) */
        .luxury-card.tier-titanium {
            background: linear-gradient(135deg, #334155 0%, #1e293b 50%, #0f172a 100%);
            background-image: repeating-linear-gradient(45deg, rgba(255, 255, 255, 0.03) 0px, rgba(255, 255, 255, 0.03) 2px, transparent 2px, transparent 10px), linear-gradient(135deg, #334155 0%, #1e293b 50%, #0f172a 100%);
            border: 1px solid rgba(203, 213, 225, 0.35);
            color: #ffffff;
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.4);
        }

        .luxury-card.tier-titanium .lc-label,
        .luxury-card.tier-titanium .lc-holder-label {
            color: #94a3b8;
        }

        .luxury-card.tier-titanium .lc-amount {
            color: #ffffff;
        }

        .luxury-card.tier-titanium .lc-tier-badge {
            background: rgba(255, 255, 255, 0.12);
            color: #f1f5f9;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* Tier 3: Pengusaha Muda (Rose Gold / Champagne Gold Minimalist) */
        .luxury-card.tier-rosegold {
            background: linear-gradient(135deg, #f5d0c5 0%, #e6b8a2 40%, #d49b85 80%, #b87355 100%);
            border: 1px solid rgba(255, 255, 255, 0.75);
            color: #3b1609;
            box-shadow: 0 14px 35px rgba(212, 155, 133, 0.4);
        }

        .luxury-card.tier-rosegold .lc-label,
        .luxury-card.tier-rosegold .lc-holder-label {
            color: #6e331f;
        }

        .luxury-card.tier-rosegold .lc-amount {
            color: #2e0f05;
        }

        .luxury-card.tier-rosegold .lc-tier-badge {
            background: rgba(61, 22, 9, 0.12);
            color: #3b1609;
            border: 1px solid rgba(61, 22, 9, 0.22);
        }

        /* Tier 4: Eksekutif Muda (Deep Emerald Platinum Card) */
        .luxury-card.tier-emerald {
            background: linear-gradient(135deg, #064e3b 0%, #047857 40%, #022c22 100%);
            border: 1px solid rgba(52, 211, 153, 0.4);
            color: #ffffff;
            box-shadow: 0 14px 38px rgba(4, 120, 87, 0.4);
        }

        .luxury-card.tier-emerald .lc-label,
        .luxury-card.tier-emerald .lc-holder-label {
            color: #a7f3d0;
        }

        .luxury-card.tier-emerald .lc-amount {
            color: #ffffff;
            text-shadow: 0 0 12px rgba(52, 211, 153, 0.35);
        }

        .luxury-card.tier-emerald .lc-tier-badge {
            background: rgba(52, 211, 153, 0.18);
            color: #6ee7b7;
            border: 1px solid rgba(52, 211, 153, 0.35);
        }

        /* Tier 5: Eksekutif Senior (Obsidian Matte Black Silver Engraved) */
        .luxury-card.tier-obsidian {
            background: linear-gradient(135deg, #111827 0%, #030712 100%);
            border: 1px solid rgba(226, 232, 240, 0.3);
            color: #f8fafc;
            box-shadow: 0 16px 42px rgba(0, 0, 0, 0.65);
        }

        .luxury-card.tier-obsidian .lc-label,
        .luxury-card.tier-obsidian .lc-holder-label {
            color: #94a3b8;
        }

        .luxury-card.tier-obsidian .lc-amount {
            color: #f8fafc;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.9);
        }

        .luxury-card.tier-obsidian .lc-tier-badge {
            background: rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        /* Tier 6: Financial Freedom (Solid Carbon Fiber Ultra-Card) */
        .luxury-card.tier-carbon {
            background-color: #050505;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.09) 1px, transparent 0),
                radial-gradient(rgba(255, 255, 255, 0.09) 1px, #050505 1px);
            background-size: 8px 8px;
            background-position: 0 0, 4px 4px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            box-shadow: 0 18px 50px rgba(0, 0, 0, 0.85);
        }

        .luxury-card.tier-carbon .lc-label,
        .luxury-card.tier-carbon .lc-holder-label {
            color: #a1a1aa;
            letter-spacing: 0.1em;
        }

        .luxury-card.tier-carbon .lc-amount {
            color: #ffffff;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.95);
        }

        .luxury-card.tier-carbon .lc-tier-badge {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border: 1px solid rgba(255, 255, 255, 0.35);
            font-weight: 800;
            letter-spacing: 0.08em;
        }

        /* EMV Chip & NFC elements */
        .lc-chip-group {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .emv-chip {
            width: 36px;
            height: 26px;
            background: linear-gradient(135deg, #ffe066 0%, #d4af37 50%, #aa8c2c 100%);
            border-radius: 5px;
            position: relative;
            box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.4), 0 2px 4px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            flex-shrink: 0;
        }

        .luxury-card.tier-titanium .emv-chip,
        .luxury-card.tier-obsidian .emv-chip,
        .luxury-card.tier-carbon .emv-chip {
            background: linear-gradient(135deg, #f1f5f9 0%, #94a3b8 50%, #64748b 100%);
        }

        .chip-line.horizontal {
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(0, 0, 0, 0.25);
        }

        .chip-line.vertical {
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 1px;
            background: rgba(0, 0, 0, 0.25);
        }

        .nfc-icon {
            opacity: 0.65;
        }

        /* Card Rows */
        .lc-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 2;
            margin-bottom: 0.5rem;
        }

        .lc-brand {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .lc-brand-title {
            font-size: 1.15rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .lc-brand-dot {
            color: #1eb349;
        }

        .lc-middle {
            margin: 0.75rem 0;
            z-index: 2;
        }

        .lc-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.2rem;
        }

        .lc-amount-row {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .lc-amount {
            font-size: 1.65rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            line-height: 1.1;
            word-break: break-word;
            transition: opacity 0.25s cubic-bezier(0.4, 0, 0.2, 1), transform 0.25s ease;
        }

        .lc-amount.hidden-mask {
            opacity: 0.85;
            letter-spacing: 0.05em;
        }

        .lc-eye-toggle {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: inherit;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.22s cubic-bezier(0.34, 1.56, 0.64, 1);
            flex-shrink: 0;
            backdrop-filter: blur(4px);
            outline: none;
        }

        .luxury-card.tier-silver .lc-eye-toggle,
        .luxury-card.tier-rosegold .lc-eye-toggle {
            background: rgba(15, 23, 42, 0.08);
            border-color: rgba(15, 23, 42, 0.15);
            color: #0f172a;
        }

        .lc-eye-toggle:hover {
            transform: scale(1.1);
            background: rgba(255, 255, 255, 0.25);
        }

        .lc-bottom {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            z-index: 2;
            gap: 0.5rem;
        }

        .lc-tier-label {
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            opacity: 0.9;
            margin-bottom: 0.15rem;
        }

        .lc-holder-name {
            font-size: 0.85rem;
            font-weight: 800;
            letter-spacing: 0.03em;
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .lc-subtitle-badge {
            font-size: 0.68rem;
            font-weight: 600;
            opacity: 0.85;
            text-align: right;
        }

        /* Progress bar container below card */
        .lc-progress-container {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 0.85rem 1.15rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            gap: 0.55rem;
        }

        .lc-progress-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.76rem;
            color: #475569;
            font-weight: 500;
            flex-wrap: wrap;
            gap: 0.4rem;
        }

        .lc-progress-track {
            width: 100%;
            height: 9px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            position: relative;
        }

        .lc-progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #1eb349 0%, #a5cf37 100%);
            border-radius: 999px;
            transition: width 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 0 10px rgba(30, 179, 73, 0.35);
        }

        .lc-tier-info-btn {
            background: none;
            border: none;
            color: #1eb349;
            font-size: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            padding: 0;
            text-decoration: underline;
            font-family: 'Montserrat', sans-serif;
        }

        .lc-tier-info-btn:hover {
            color: #15803d;
        }

        /* ── Modern Horizontal Pill Tab Navigation ────────────────── */
        .rp-tab-nav-wrapper {
            margin-bottom: 1.25rem;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding-bottom: 2px;
        }

        .rp-tab-nav-wrapper::-webkit-scrollbar {
            display: none;
        }

        .rp-tab-nav-clean {
            display: flex;
            align-items: center;
            gap: 0.35rem;
            background: #f1f5f9;
            padding: 0.3rem 0.35rem;
            border-radius: 999px;
            white-space: nowrap;
            width: 100%;
            box-sizing: border-box;
        }

        .rp-pill-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.5rem 0.85rem;
            border: none;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #64748b;
            background: transparent;
            cursor: pointer;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            flex: 1 1 0;
            white-space: nowrap;
            text-decoration: none;
        }

        .rp-pill-btn:hover {
            color: #1e293b;
        }

        .rp-pill-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .rp-pill-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 18px;
            height: 18px;
            padding: 0 0.35rem;
            border-radius: 999px;
            font-size: 0.68rem;
            font-weight: 800;
            background: #e2e8f0;
            color: #475569;
            transition: all 0.2s ease;
        }

        .rp-pill-btn.active .rp-pill-badge {
            background: #10b981;
            color: #ffffff;
        }

        /* ── Compact Unified 4-Stat Box (Image 3) ─────────────────── */
        .stat-group-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 1rem 1.15rem;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .stat-group-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem;
        }

        .stat-group-item {
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 14px;
            padding: 0.85rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.2s ease;
        }

        .stat-group-item:hover {
            border-color: #e2e8f0;
            background: #f1f5f9;
        }

        .sgi-head {
            display: flex;
            align-items: center;
            gap: 0.45rem;
        }

        .sgi-icon {
            width: 26px;
            height: 26px;
            border-radius: 8px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sgi-label {
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sgi-value {
            font-size: 1.2rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            margin-top: 0.45rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sgi-subnote {
            font-size: 0.65rem;
            color: #10b981;
            font-weight: 600;
            margin-top: 0.2rem;
        }

        .sgi-action-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.15rem 0.5rem;
            background: #0f172a;
            color: #ffffff;
            border-radius: 999px;
            font-size: 0.65rem;
            font-weight: 800;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .sgi-action-pill:hover {
            background: #1e293b;
            color: #ffffff;
        }

        /* ── Unified Switchable Wave Chart (Image 4) ───────────────── */
        .chart-switch-group {
            display: inline-flex;
            align-items: center;
            background: #f1f5f9;
            padding: 0.25rem;
            border-radius: 999px;
            gap: 0.25rem;
        }

        .chart-switch-btn {
            border: none;
            background: transparent;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            color: #64748b;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s ease;
        }

        .chart-switch-btn:hover {
            color: #0f172a;
        }

        .chart-switch-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        }

        /* Mini Stats Grid (Legacy fallback) */
        .stats-mini-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.85rem;
        }

        @media (max-width: 540px) {
            .stats-mini-grid {
                grid-template-columns: 1fr;
            }
        }

        .stat-mini-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1rem 1.15rem;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.03);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-mini-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.06);
        }

        .sm-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sm-icon.green {
            background: #f0fdf4;
            color: #16a34a;
        }

        .sm-icon.blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .sm-icon.purple {
            background: #faf5ff;
            color: #9333ea;
        }

        .sm-icon.orange {
            background: #fff7ed;
            color: #ea580c;
        }

        .sm-label {
            font-size: 0.7rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0.15rem;
        }

        .sm-value {
            font-size: 1.3rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
        }

        /* ── TIER GUIDE MODAL ── */
        .tier-modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.7);
            backdrop-filter: blur(6px);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .tier-modal-overlay.show {
            display: flex;
            animation: tmFadeIn 0.25s ease;
        }

        @keyframes tmFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .tier-modal-card {
            background: #ffffff;
            border-radius: 24px;
            max-width: 680px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 1.75rem;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .tier-modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .tier-modal-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0;
        }

        .tier-modal-close {
            background: #f1f5f9;
            border: none;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            font-size: 18px;
            cursor: pointer;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tier-grid-preview {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1rem;
        }

        @media (max-width: 580px) {
            .tier-grid-preview {
                grid-template-columns: 1fr;
            }
        }

        .tier-item-box {
            border-radius: 14px;
            padding: 1rem;
            border: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            position: relative;
            overflow: hidden;
        }

        .tier-item-name {
            font-size: 0.85rem;
            font-weight: 800;
        }

        .tier-item-target {
            font-size: 0.78rem;
            font-weight: 700;
            opacity: 0.9;
        }

        .tier-item-desc {
            font-size: 0.72rem;
            opacity: 0.8;
            line-height: 1.4;
        }

        /* ── Traffic Wave Chart Card ─────────────────────────────── */
        /* ── Charts Grid (2 Cards) ─────────────────────────────────── */
        .charts-wave-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 900px) {
            .charts-wave-grid {
                grid-template-columns: 1fr;
            }
        }

        .wave-card {
            background: #fff;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
            margin-bottom: 1.5rem;
            min-width: 0;
            overflow: hidden;
        }

        .wave-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
        }

        .wave-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
        }

        .wave-live-badge {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            font-weight: 600;
            color: #1eb349;
            background: #dcfce7;
            padding: 0.25rem 0.65rem;
            border-radius: 20px;
        }

        .wave-live-dot {
            width: 7px;
            height: 7px;
            background: #1eb349;
            border-radius: 50%;
            animation: pulse-dot 1.5s infinite;
        }

        @keyframes pulse-dot {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.5;
                transform: scale(1.3);
            }
        }

        .chart-wrap {
            position: relative;
            height: 140px;
            min-width: 0;
            width: 100%;
        }

        /* ── Content Grid ────────────────────────────────────────── */
        .main-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 1.5rem;
            align-items: start;
            min-width: 0;
        }

        /* ── Panel Card ──────────────────────────────────────────── */
        .panel-card {
            background: #fff;
            border-radius: 20px;
            padding: 1.5rem;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            min-width: 0;
            overflow: hidden;
        }

        .panel-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .panel-title {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
        }

        .export-group {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .btn-export {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            background: #0f172a;
            padding: 0.4rem 0.85rem;
            border-radius: 8px;
            text-decoration: none;
            transition: 0.2s;
            white-space: nowrap;
        }

        .btn-export:hover {
            background: #1eb349;
        }

        .btn-export.red {
            background: #dc2626;
        }

        .btn-export.red:hover {
            background: #b91c1c;
        }

        /* ── Data Table ──────────────────────────────────────────── */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.82rem;
        }

        .data-table th {
            text-align: left;
            padding: 0.65rem 0.75rem;
            color: #64748b;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        .data-table td {
            padding: 0.75rem;
            color: #334155;
            border-bottom: 1px solid #f8fafc;
            font-weight: 500;
            vertical-align: middle;
        }

        .data-table tr:last-child td {
            border-bottom: none;
        }

        .data-table tr:hover td {
            background: #fafafa;
        }

        .td-user .name {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.82rem;
        }

        .td-user .email {
            font-size: 0.72rem;
            color: #94a3b8;
            margin-top: 1px;
        }

        .td-user .phone {
            font-size: 0.72rem;
            color: #94a3b8;
        }

        .badge {
            display: inline-block;
            padding: 0.2rem 0.55rem;
            border-radius: 5px;
            font-size: 0.72rem;
            font-weight: 600;
            background: #f1f5f9;
            color: #475569;
            margin: 1px;
        }

        .badge.green {
            background: #dcfce7;
            color: #166534;
        }

        /* ── Sidebar Lists ───────────────────────────────────────── */
        .side-panel {
            margin-bottom: 1.25rem;
        }

        .list-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 0.7rem 0;
            border-bottom: 1px dashed #e2e8f0;
            gap: 1rem;
        }

        .list-row:last-child {
            border-bottom: none;
        }

        .list-name {
            font-weight: 600;
            font-size: 0.82rem;
            color: #1e293b;
            flex: 1;
            min-width: 0;
        }

        .list-name small {
            display: block;
            font-weight: 400;
            color: #94a3b8;
            font-size: 0.7rem;
            margin-top: 1px;
        }

        .list-stat {
            font-weight: 700;
            font-size: 0.8rem;
            color: #1eb349;
            white-space: nowrap;
            flex-shrink: 0;
        }

        /* ── Responsive ──────────────────────────────────────────── */
        @media (max-width: 1100px) {
            .main-grid {
                grid-template-columns: 1fr;
            }

            .metrics-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .metrics-grid .dark[style*="span 4"] {
                grid-column: span 2 !important;
            }
        }

        @media (max-width: 600px) {
            .metrics-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.5rem;
            }

            .metrics-grid .dark[style*="span 4"] {
                grid-column: span 2 !important;
            }

            .metric-card {
                padding: 0.85rem 1rem;
            }

            .metric-value {
                font-size: 1.05rem;
            }

            .rp-title {
                font-size: 1.3rem;
            }

            .filter-bar {
                gap: 0.25rem;
            }

            .data-table {
                width: 100%;
            }

            .wave-card {
                padding: 1rem;
            }
        }

        @media (max-width: 420px) {
            .metrics-grid {
                grid-template-columns: 1fr;
            }

            .metrics-grid .dark[style*="span 4"] {
                grid-column: span 1 !important;
            }
        }

        /* ── Print Receipt Styles ────────────────────────────────────────── */
        #printableReceiptArea {
            display: none;
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            #printableReceiptArea,
            #printableReceiptArea * {
                visibility: visible !important;
            }

            #printableReceiptArea {
                display: block !important;
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                max-width: 480px !important;
                margin: 0 auto !important;
                padding: 24px !important;
                background: #ffffff !important;
                color: #0f172a !important;
                font-family: 'Montserrat', 'Segoe UI', Arial, sans-serif !important;
                box-sizing: border-box !important;
            }

            .date-modal-overlay,
            .sidebar,
            .topbar,
            header,
            footer,
            .main-grid,
            .metrics-grid,
            .charts-wave-grid {
                display: none !important;
            }
        }

        /* ── POS Tab & Neraca Styles (Compact, Proportional & Mobile-Friendly) ── */
        .pos-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 0.85rem;
            margin-bottom: 1.25rem;
        }

        @media (max-width: 1024px) {
            .pos-kpi-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.75rem;
            }
        }

        @media (max-width: 540px) {
            .pos-kpi-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.5rem;
            }

            .pos-kpi-grid .stat-mini-card {
                padding: 0.75rem 0.85rem !important;
                gap: 0.5rem !important;
            }

            .pos-kpi-grid .stat-mini-card .sm-icon {
                width: 36px !important;
                height: 36px !important;
            }

            .pos-kpi-grid .stat-mini-card .sm-icon svg {
                width: 18px !important;
                height: 18px !important;
            }

            .pos-kpi-grid .stat-mini-card .stat-val {
                font-size: 1rem !important;
            }

            .pos-kpi-grid .stat-mini-card .stat-title {
                font-size: 0.65rem !important;
            }

            .pos-kpi-grid .stat-mini-card .stat-sub {
                font-size: 0.62rem !important;
            }
        }

        @media (max-width: 360px) {
            .pos-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        .pos-neraca-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.15rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 860px) {
            .pos-neraca-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }

        .pos-neraca-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow: hidden;
        }

        .pos-neraca-head {
            padding: 1rem 1.35rem 0.85rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .pos-neraca-body {
            padding: 0.85rem 1.35rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .pos-neraca-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.55rem 0;
            border-bottom: 1px dashed #f1f5f9;
            font-size: 0.82rem;
        }

        .pos-neraca-row:last-child {
            border-bottom: none;
        }

        .pos-neraca-label {
            color: #64748b;
            font-weight: 600;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .pos-neraca-val {
            font-weight: 700;
            color: #0f172a;
            font-size: 0.84rem;
        }

        .pos-neraca-footer {
            background: #f8fafc;
            border-top: 1.5px solid #e2e8f0;
            padding: 0.85rem 1.35rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }


        /* ── POS Tab Premium Styling ─────────────────────────────────────── */
        .pos-kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.15rem;
            margin-bottom: 1.5rem;
        }

        .pos-kpi-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 1.1rem 1.25rem;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.03);
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: all 0.22s ease;
            position: relative;
            overflow: hidden;
        }

        .pos-kpi-card::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: #cbd5e1;
            transition: width 0.2s ease;
        }

        .pos-kpi-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
            border-color: #cbd5e1;
        }

        .pos-kpi-card.kpi-emerald::before {
            background: linear-gradient(180deg, #16a34a, #22c55e);
        }

        .pos-kpi-card.kpi-teal::before {
            background: linear-gradient(180deg, #0d9488, #14b8a6);
        }

        .pos-kpi-card.kpi-blue::before {
            background: linear-gradient(180deg, #2563eb, #3b82f6);
        }

        .pos-kpi-card.kpi-purple::before {
            background: linear-gradient(180deg, #7c3aed, #a855f7);
        }

        .pos-kpi-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pos-kpi-icon.emerald {
            background: #f0fdf4;
            color: #16a34a;
        }

        .pos-kpi-icon.teal {
            background: #f0fdfa;
            color: #0d9488;
        }

        .pos-kpi-icon.blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .pos-kpi-icon.purple {
            background: #faf5ff;
            color: #7c3aed;
        }

        .pos-kpi-title {
            font-size: 0.72rem;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 2px;
        }

        .pos-kpi-value {
            font-size: 1.28rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.2;
            font-feature-settings: "tnum";
        }

        .pos-kpi-sub {
            font-size: 0.72rem;
            color: #94a3b8;
            font-weight: 600;
            margin-top: 3px;
        }

        @media (max-width: 1024px) {
            .pos-kpi-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 580px) {
            .pos-kpi-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ── POS Card Table & Toolbar ─────────────────────────────────────── */
        .pos-report-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 22px;
            padding: 1.6rem;
            box-shadow: 0 4px 24px rgba(15, 23, 42, 0.04);
            margin-bottom: 2rem;
        }

        .pos-report-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.4rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .pos-header-info h3 {
            font-size: 1.18rem;
            font-weight: 800;
            color: #0f172a;
            margin: 0 0 0.25rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .pos-header-info p {
            font-size: 0.8rem;
            color: #64748b;
            margin: 0;
            font-weight: 500;
        }

        .pos-toolbar-actions {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .pos-search-wrapper {
            position: relative;
            min-width: 220px;
        }

        .pos-search-wrapper input {
            width: 100%;
            height: 38px;
            padding: 0 12px 0 34px;
            border-radius: 999px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            font-size: 0.78rem;
            font-family: 'Montserrat', sans-serif;
            color: #0f172a;
            outline: none;
            transition: all 0.2s ease;
        }

        .pos-search-wrapper input:focus {
            background: #ffffff;
            border-color: #1eb349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
        }

        .pos-search-wrapper svg {
            position: absolute;
            left: 11px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .pos-method-pill {
            padding: 0.44rem 0.95rem;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.18s ease;
            border: 1.5px solid #e2e8f0;
            color: #475569;
            background: #ffffff;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            white-space: nowrap;
        }

        .pos-method-pill:hover {
            border-color: #1eb349;
            color: #1eb349;
            background: #f0fdf4;
            transform: translateY(-1px);
        }

        .pos-method-pill.active {
            background: linear-gradient(135deg, #1eb349 0%, #16a34a 100%);
            color: #ffffff;
            border-color: transparent;
            box-shadow: 0 3px 12px rgba(30, 179, 73, 0.30);
        }

        .btn-pos-export-excel {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.46rem 1.05rem;
            background: #15803d;
            color: #ffffff;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 2px 8px rgba(21, 128, 61, 0.25);
            transition: all 0.18s ease;
            white-space: nowrap;
        }

        .btn-pos-export-excel:hover {
            background: #166534;
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(21, 128, 61, 0.35);
        }

        /* ── POS Table Custom Styling ─────────────────────────────────────── */
        .pos-data-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 0.8rem;
        }

        .pos-data-table th {
            background: #f8fafc;
            color: #475569;
            font-weight: 700;
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 12px 14px;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1.5px solid #e2e8f0;
            white-space: nowrap;
        }

        .pos-data-table td {
            padding: 13px 14px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #334155;
        }

        .pos-data-table tr.pos-order-row {
            transition: background 0.15s ease;
        }

        .pos-data-table tr.pos-order-row:hover {
            background: #f8fafc;
        }

        .pos-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #dcfce7;
            color: #15803d;
            font-weight: 800;
            font-size: 0.78rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid #bbf7d0;
        }

        .pos-empty-container {
            padding: 3.5rem 1.5rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .pos-empty-icon-bubble {
            width: 72px;
            height: 72px;
            border-radius: 22px;
            background: #f0fdf4;
            border: 1.5px solid #bbf7d0;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.25rem;
            box-shadow: 0 8px 24px rgba(30, 179, 73, 0.12);
        }

        .btn-pos-launch-cta {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 0.65rem 1.5rem;
            background: linear-gradient(135deg, #1eb349 0%, #16a34a 100%);
            color: #ffffff;
            font-size: 0.82rem;
            font-weight: 800;
            border-radius: 999px;
            text-decoration: none;
            box-shadow: 0 4px 14px rgba(30, 179, 73, 0.28);
            transition: all 0.2s ease;
        }

        .btn-pos-launch-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 179, 73, 0.38);
            color: #ffffff;
        }
    </style>
@endsection

@section('content')

    {{-- ════ Mobile Header (100% sama persis Kelola Produk) ════ --}}
    <div class="cr-mob-page-header">
        {{-- Kiri: Back button (line + polyline persis sama) --}}
        <button type="button" class="prod-mobile-btn" onclick="handleMobileBack()" title="Kembali">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </button>
        {{-- Tengah: Judul --}}
        <h2 class="prod-mobile-title">Laporan Penjualan</h2>
        <div style="width: 38px;"></div>
    </div>
    <script>
        function handleMobileBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = "{{ route('creator.app.index') }}";
            }
        }
    </script>

    @php
        $salesVal = (float) ($allTimeGmv ?? $totalSales ?? 0);
        $sellerStoreName = $config['name'] ?? $profile->store_name ?? auth()->user()->name ?? 'CREATOR';

        // Sync tier definitions with CreatorProfile::getTierInfo()
        if ($salesVal >= 500000000) {
            $tierName = 'FINANCIAL FREEDOM';
            $tierSubtitle = 'Solid Carbon Fiber Ultra-Card';
            $tierClass = 'tier-carbon';
            $tierBadge = 'Financial Freedom';
            $nextTierTarget = null;
            $nextTierName = null;
            $tierProgress = 100;
        } elseif ($salesVal >= 200000000) {
            $tierName = 'EKSEKUTIF SENIOR';
            $tierSubtitle = 'Obsidian Matte Black Silver';
            $tierClass = 'tier-obsidian';
            $tierBadge = 'Eksekutif Senior';
            $nextTierTarget = 500000000;
            $nextTierName = 'Financial Freedom (500 Juta)';
            $tierProgress = round(($salesVal / 500000000) * 100, 1);
        } elseif ($salesVal >= 100000000) {
            $tierName = 'EKSEKUTIF MUDA';
            $tierSubtitle = 'Deep Emerald Platinum';
            $tierClass = 'tier-emerald';
            $tierBadge = 'Enterprise';
            $nextTierTarget = 200000000;
            $nextTierName = 'Eksekutif Senior (200 Juta)';
            $tierProgress = round(($salesVal / 200000000) * 100, 1);
        } elseif ($salesVal >= 50000000) {
            $tierName = 'PENGUSAHA MUDA';
            $tierSubtitle = 'Rose Gold / Champagne Gold';
            $tierClass = 'tier-rosegold';
            $tierBadge = 'Pengusaha Muda';
            $nextTierTarget = 100000000;
            $nextTierName = 'Eksekutif Muda (100 Juta)';
            $tierProgress = round(($salesVal / 100000000) * 100, 1);
        } elseif ($salesVal >= 10000000) {
            $tierName = 'PEJUANG / HUSTLER';
            $tierSubtitle = 'Titanium Gray Metallic';
            $tierClass = 'tier-titanium';
            $tierBadge = 'Pejuang / Hustler';
            $nextTierTarget = 50000000;
            $nextTierName = 'Pengusaha Muda (50 Juta)';
            $tierProgress = round(($salesVal / 50000000) * 100, 1);
        } else {
            $tierName = 'PERINTIS';
            $tierSubtitle = 'Matte Silver / Brushed Steel';
            $tierClass = 'tier-silver';
            $tierBadge = 'Perintis';
            $nextTierTarget = 10000000;
            $nextTierName = 'Pejuang / Hustler (10 Juta)';
            $tierProgress = round(($salesVal / 10000000) * 100, 1);
        }
    @endphp

    {{-- ── Custom Date Modal ──────────────────────────────────────────── --}}
    <div class="date-modal-overlay" id="customDateModal">
        <div class="date-modal">
            <h4>Pilih Periode Custom</h4>
            <form method="GET" action="{{ route('creator.sales.report') }}" id="customDateForm">
                <input type="hidden" name="filter" value="custom">
                <input type="hidden" name="tab" id="modalTabInput" value="{{ $activeTab }}">
                <div class="date-input-group">
                    <label>Dari Tanggal</label>
                    <input type="date" name="start_date" id="inputStartDate"
                        value="{{ $filter === 'custom' ? \Carbon\Carbon::parse($startDate)->format('Y-m-d') : \Carbon\Carbon::now()->subDays(30)->format('Y-m-d') }}"
                        required>
                </div>
                <div class="date-input-group">
                    <label>Sampai Tanggal</label>
                    <input type="date" name="end_date" id="inputEndDate"
                        value="{{ $filter === 'custom' ? \Carbon\Carbon::parse($endDate)->format('Y-m-d') : \Carbon\Carbon::now()->format('Y-m-d') }}"
                        required>
                </div>
                <div class="date-modal-actions">
                    <button type="button" class="btn-cancel" id="btnCloseModal">Batal</button>
                    <button type="submit" class="btn-apply">Terapkan Filter</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ── MAIN TAB NAVIGATION (Horizontal Pill Bar) ────────────────────────── --}}
    <div class="rp-tab-nav-wrapper">
        <div class="rp-tab-nav-clean">
            <button type="button" class="rp-pill-btn {{ $activeTab === 'pembeli' ? 'active' : '' }}"
                onclick="switchReportTab('pembeli')" id="tabBtnPembeli">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M16 11V7a4 4 0 0 0-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
                <span>Produk &amp; Fisik</span>
                <span class="rp-pill-badge">{{ count($buyers ?? []) }}</span>
            </button>
            <button type="button" class="rp-pill-btn {{ $activeTab === 'leads' ? 'active' : '' }}"
                onclick="switchReportTab('leads')" id="tabBtnLeads">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 3-3.87" />
                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                </svg>
                <span>Data Leads</span>
                <span class="rp-pill-badge">{{ count($leads ?? []) }}</span>
            </button>
            <button type="button" class="rp-pill-btn {{ $activeTab === 'pos' ? 'active' : '' }}"
                onclick="switchReportTab('pos')" id="tabBtnPos">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="4" y="3" width="16" height="18" rx="2" />
                    <line x1="8" y1="7" x2="16" y2="7" />
                    <line x1="8" y1="11" x2="10" y2="11" />
                    <line x1="14" y1="11" x2="16" y2="11" />
                    <line x1="8" y1="15" x2="10" y2="15" />
                    <line x1="14" y1="15" x2="16" y2="15" />
                </svg>
                <span>Kasir POS</span>
                <span class="rp-pill-badge">{{ count($posOrders ?? []) }}</span>
            </button>
        </div>
    </div>

    {{-- ── TAB 1: DATA PEMBELI & ANALYTICS ─────────────────────────────── --}}
    <div id="tabContentPembeli" class="rp-tab-content" style="{{ $activeTab === 'pembeli' ? '' : 'display:none;' }}">
        {{-- ── ACHIEVEMENT CARD & STATS HERO SECTION ─────────────────────── --}}
        <div class="rp-hero-section">
            {{-- Left Column: Luxury Banking Achievement Card --}}
            <div class="luxury-card-wrapper">
                <div class="luxury-card {{ $tierClass }}">
                    <div class="lc-top">
                        <div class="lc-chip-group">
                            <div class="emv-chip">
                                <div class="chip-line horizontal"></div>
                                <div class="chip-line vertical"></div>
                            </div>
                            <svg class="nfc-icon" width="18" height="18" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2.2">
                                <path d="M12 2a10 10 0 0 1 10 10" />
                                <path d="M12 6a6 6 0 0 1 6 6" />
                                <path d="M12 10a2 2 0 0 1 2 2" />
                            </svg>
                        </div>
                        <div class="lc-brand">
                            @php $siteLogo = \App\Models\Setting::get('logo'); @endphp
                            @if($siteLogo)
                                <img src="{{ asset('storage/' . $siteLogo) }}" alt="buyle.id"
                                    style="height:24px; max-width:120px; object-fit:contain;">
                            @else
                                <span class="lc-brand-title">buyle<span class="lc-brand-dot">.id</span></span>
                            @endif
                        </div>
                    </div>

                    <div class="lc-middle">
                        <div class="lc-label">TOTAL INCOME</div>
                        <div class="lc-amount-row">
                            <div class="lc-amount" id="lcAmountText"
                                data-amount="Rp {{ number_format($totalSales, 0, ',', '.') }}">
                                Rp {{ number_format($totalSales, 0, ',', '.') }}
                            </div>
                            <button type="button" class="lc-eye-toggle" id="btnToggleSalesMask"
                                onclick="toggleSalesVisibility()" title="Tampilkan / Sembunyikan Nominal">
                                <svg id="eyeIconOpen" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                    <circle cx="12" cy="12" r="3"></circle>
                                </svg>
                                <svg id="eyeIconClosed" width="16" height="16" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"
                                    style="display:none;">
                                    <path
                                        d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24">
                                    </path>
                                    <line x1="1" y1="1" x2="23" y2="23"></line>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="lc-bottom">
                        <div>
                            <div class="lc-tier-label">{{ $tierName }}</div>
                            <div class="lc-holder-name">{{ strtoupper($sellerStoreName) }}</div>
                        </div>
                        <div class="lc-subtitle-badge">
                            {{ $tierSubtitle }}
                        </div>
                    </div>

                    @if($nextTierTarget)
                        <div class="lc-progress-bar-wrap" title="Progress ke Tier Berikutnya">
                            <div class="lc-progress-bar" style="width: {{ min(100, $tierProgress) }}%;"></div>
                        </div>
                    @endif
                </div>

                <div class="lc-progress-container">
                    <div class="lc-progress-header">
                        @if($nextTierTarget)
                            <span>Pencapaian: <strong>{{ $tierProgress }}%</strong> menuju {{ $nextTierName }}</span>
                        @else
                            <span>🏆 Selamat! Anda telah mencapai Tier Tertinggi (Financial Freedom)</span>
                        @endif
                        <button type="button" class="lc-tier-info-btn" onclick="openTierModal()">
                            Lihat 6 Tier Card ⓘ
                        </button>
                    </div>
                    @if($nextTierTarget)
                        <div class="lc-progress-track">
                            <div class="lc-progress-fill" style="width: {{ min(100, max(2, $tierProgress)) }}%;"></div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Right Column: Compact Unified 4-Stat Card --}}
            <div class="stat-group-card">
                <div class="stat-group-grid">
                    {{-- Stat 1: Total Visitor --}}
                    <div class="stat-group-item">
                        <div class="sgi-head">
                            <div class="sgi-icon">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                                    <path
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <span class="sgi-label">Total Visitor</span>
                        </div>
                        <div class="sgi-value">{{ number_format($totalVisitors) }}</div>
                    </div>

                    {{-- Stat 2: Saldo Siap Ditarik --}}
                    <a href="{{ route('creator.payout.settings') }}" class="stat-group-item" style="text-decoration:none;">
                        <div class="sgi-head" style="justify-content:space-between;">
                            <div style="display:flex;align-items:center;gap:0.45rem;">
                                <div class="sgi-icon">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <rect x="2" y="6" width="20" height="12" rx="2" />
                                        <circle cx="16" cy="12" r="2" />
                                        <path d="M6 12h.01" />
                                    </svg>
                                </div>
                                <span class="sgi-label">Saldo</span>
                            </div>
                            <span class="sgi-action-pill">Tarik</span>
                        </div>
                        <div class="sgi-value" style="font-size:0.95rem;">Rp
                            {{ number_format($availableBalance ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="sgi-subnote">100% Tanpa Potongan</div>
                    </a>

                    {{-- Stat 3: Total Transaksi --}}
                    <div class="stat-group-item">
                        <div class="sgi-head">
                            <div class="sgi-icon">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                                    <line x1="3" y1="6" x2="21" y2="6" />
                                    <path d="M16 10a4 4 0 0 1-8 0" />
                                </svg>
                            </div>
                            <span class="sgi-label">Transaksi</span>
                        </div>
                        <div class="sgi-value">{{ number_format($totalOrders) }}</div>
                    </div>

                    {{-- Stat 4: Klik Link Bio --}}
                    <div class="stat-group-item">
                        <div class="sgi-head">
                            <div class="sgi-icon">
                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                                    <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                                </svg>
                            </div>
                            <span class="sgi-label">Klik Bio</span>
                        </div>
                        <div class="sgi-value">{{ number_format($totalBioClicks) }}</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Single Switchable Wave Chart Card ─────────────────────────── --}}
        <div class="wave-card" style="margin-bottom:1.5rem;">
            <div class="wave-header">
                <div style="display:flex;flex-direction:column;gap:0.15rem;">
                    <span class="wave-title" id="mainChartTitle">Grafik Visitor</span>
                    <span style="font-size:0.7rem;color:#94a3b8;font-weight:500;">Kunjungan harian</span>
                </div>
                <div class="chart-switch-group">
                    <button type="button" class="chart-switch-btn active" id="chartBtnVisitor"
                        onclick="switchMainChart('visitor')">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0z" />
                            <path
                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        Visitor
                    </button>
                    <button type="button" class="chart-switch-btn" id="chartBtnOrder" onclick="switchMainChart('order')">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z" />
                            <line x1="3" y1="6" x2="21" y2="6" />
                            <path d="M16 10a4 4 0 0 1-8 0" />
                        </svg>
                        Order
                    </button>
                </div>
            </div>
            <div id="wrapTrafficChart" class="chart-wrap">
                <canvas id="trafficChart"></canvas>
            </div>
            <div id="wrapSalesChart" class="chart-wrap" style="display:none;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>

        {{-- ── Main Grid: Buyers + Sidebar ────────────────────────────────── --}}
        <div class="main-grid">

            {{-- Buyers Table --}}
            <div class="panel-card">
                <div class="panel-head" style="flex-wrap:wrap; gap:0.75rem;">
                    <div style="display:flex; align-items:center; flex-wrap:wrap; gap:0.6rem;">
                        <h3 class="panel-title">Daftar Transaksi Pembeli</h3>
                        <div style="display:inline-flex; gap:0.35rem; flex-wrap:wrap;" id="buyerTypeFilterBar">
                            <button type="button" class="rp-type-chip active" onclick="filterBuyerOrderType('all', this)" style="padding:0.25rem 0.65rem; border-radius:999px; border:1px solid #cbd5e1; background:#0f172a; color:#fff; font-size:0.7rem; font-weight:600; cursor:pointer;">Semua</button>
                            <button type="button" class="rp-type-chip" onclick="filterBuyerOrderType('physical', this)" style="padding:0.25rem 0.65rem; border-radius:999px; border:1px solid #cbd5e1; background:#fff; color:#475569; font-size:0.7rem; font-weight:600; cursor:pointer;">Produk Fisik</button>
                            <button type="button" class="rp-type-chip" onclick="filterBuyerOrderType('food', this)" style="padding:0.25rem 0.65rem; border-radius:999px; border:1px solid #cbd5e1; background:#fff; color:#475569; font-size:0.7rem; font-weight:600; cursor:pointer;">Kuliner / FnB</button>
                            <button type="button" class="rp-type-chip" onclick="filterBuyerOrderType('digital', this)" style="padding:0.25rem 0.65rem; border-radius:999px; border:1px solid #cbd5e1; background:#fff; color:#475569; font-size:0.7rem; font-weight:600; cursor:pointer;">Digital &amp; Tiket</button>
                        </div>
                    </div>
                    <div class="export-group">
                        <a href="{{ route('creator.sales.report.export', array_merge(request()->query(), ['type' => 'pembeli', 'format' => 'xls'])) }}"
                            class="btn-export">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            Export XLS
                        </a>
                        <a href="{{ route('creator.sales.report.export', array_merge(request()->query(), ['type' => 'pembeli', 'format' => 'pdf'])) }}"
                            class="btn-export red">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            Export PDF
                        </a>
                    </div>
                </div>
                <div style="overflow-x:auto;">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Tanggal & ID</th>
                                <th>Pembeli</th>
                                <th>Produk</th>
                                <th>Total</th>
                                <th>Status Pesanan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($buyers as $order)
                                @php
                                    $statusVal = is_object($order->status) ? $order->status->value : (string) $order->status;
                                    $statusLabel = is_object($order->status) && method_exists($order->status, 'label') ? $order->status->label() : ucfirst($statusVal);
                                    $statusBadgeStyle = match ($statusVal) {
                                        'completed', 'delivered' => 'background:#dcfce7;color:#166534;border:1px solid #bbf7d0;',
                                        'shipped' => 'background:#e0e7ff;color:#3730a3;border:1px solid #c7d2fe;',
                                        'processing' => 'background:#fef3c7;color:#92400e;border:1px solid #fde68a;',
                                        'cancelled' => 'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;',
                                        default => 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;',
                                    };
                                    $shipment = $order->shipment;
                                    $addr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address ?? '', true) ?? []);
                                    $isPhysicalRow = $order->items->contains(fn($i) => in_array(strtolower($i->product?->product_type ?? $i->product?->type ?? ''), ['physical', 'physical_product', 'barang', 'fisik', 'umkm']));
                                    $isFnbRow = !$isPhysicalRow && ($order->items->contains(fn($i) => in_array(strtolower($i->product?->product_type ?? $i->product?->type ?? ''), ['makanan', 'fnb', 'kuliner', 'food', 'pos'])) || !empty($addr['fnb_service_type']));
                                    $rowCategory = $isPhysicalRow ? 'physical' : ($isFnbRow ? 'food' : 'digital');
                                @endphp
                                <tr class="buyer-order-row" data-order-cat="{{ $rowCategory }}">
                                    <td style="white-space:nowrap; color:#64748b; font-size:0.75rem;">
                                        <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                                            <span
                                                style="font-weight:700;color:#0f172a;">#{{ $order->order_number ?? ('BYL-' . $order->id) }}</span>
                                            @if($isPhysicalRow)
                                                <span style="background:#dcfce7;color:#15803d;font-size:0.65rem;padding:1px 6px;border-radius:4px;font-weight:700;">Produk Fisik</span>
                                            @elseif(($order->source ?? '') === 'pos')
                                                <span
                                                    style="background:#e0e7ff;color:#3730a3;font-size:0.65rem;padding:1px 6px;border-radius:4px;font-weight:700;">POS</span>
                                            @else
                                                <span
                                                    style="background:#f1f5f9;color:#475569;font-size:0.65rem;padding:1px 6px;border-radius:4px;font-weight:600;">Bio / Web</span>
                                            @endif
                                        </div>
                                        <div>{{ $order->created_at->format('d M Y H:i') }}</div>
                                    </td>
                                    <td class="td-user">
                                        <div class="name" style="font-weight:700; color:#0f172a;">
                                            {{ $addr['receiver_name'] ?? $addr['name'] ?? $order->user?->name ?? 'Pembeli' }}
                                        </div>
                                        @if(!empty($addr['phone']) || !empty($order->user?->phone))
                                            <div class="phone" style="font-size:0.75rem;color:#1eb349;font-weight:600;">
                                                {{ $addr['phone'] ?? $order->user?->phone }}
                                            </div>
                                        @endif
                                        <div class="email" style="font-size:0.72rem;color:#94a3b8;">
                                            {{ $order->user?->email ?? ($order->customer_email ?? '') }}
                                        </div>
                                    </td>
                                    <td>
                                        @foreach($order->items as $item)
                                            <div style="display:flex;align-items:center;flex-wrap:wrap;gap:4px;margin-bottom:3px;">
                                                <span class="badge"
                                                    style="font-weight:600;">{{ Str::limit($item->product_name, 28) }}</span>
                                                @php
                                                    $vLabel = $item->variant_name ?? ($item->variantValue ? ($item->variantValue->option?->name ? $item->variantValue->option->name . ': ' : '') . $item->variantValue->value : null);
                                                @endphp
                                                @if($vLabel)
                                                    <span
                                                        style="font-size:0.65rem;color:#15803d;background:#ecfdf5;border:1px solid #bbf7d0;padding:1px 5px;border-radius:4px;font-weight:700;">
                                                        🏷 {{ $vLabel }}
                                                    </span>
                                                @endif
                                                <span style="font-size:0.68rem;color:#64748b;">(x{{ $item->quantity }})</span>
                                            </div>
                                        @endforeach
                                    </td>
                                    <td style="font-weight:800; white-space:nowrap; color:#0f172a;">Rp
                                        {{ number_format($order->items->sum('subtotal'), 0, ',', '.') }}
                                    </td>
                                    <td>
                                        <span id="badge-status-{{ $order->id }}" class="badge"
                                            style="{{ $statusBadgeStyle }} font-weight:700; padding:3px 8px; border-radius:6px; font-size:0.72rem;">
                                            {{ $statusLabel }}
                                        </span>
                                        @if(!empty($shipment?->tracking_number))
                                            <div id="resi-text-{{ $order->id }}"
                                                style="font-size:0.7rem; color:#2563eb; font-weight:700; margin-top:3px;">
                                                <i class="fas fa-truck"></i> {{ $shipment->tracking_number }}
                                            </div>
                                        @else
                                            <div id="resi-text-{{ $order->id }}"
                                                style="font-size:0.68rem; color:#94a3b8; margin-top:2px;">Belum ada resi</div>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $isFnbOrder = $order->items->contains(fn($i) => in_array($i->product?->product_type ?? $i->product?->type, ['makanan', 'fnb', 'kuliner', 'food', 'pos'])) || !empty($addr['fnb_service_type']);
                                            $orderDataJson = json_encode([
                                                'id' => $order->id,
                                                'order_number' => $order->order_number ?? ('BYL-' . $order->id),
                                                'date' => $order->created_at->format('d M Y H:i'),
                                                'status' => $statusVal,
                                                'status_label' => $statusLabel,
                                                'user_name' => $addr['receiver_name'] ?? $addr['name'] ?? $order->user?->name ?? 'Pembeli',
                                                'phone' => $addr['phone'] ?? $order->user?->phone ?? '',
                                                'email' => $order->user?->email ?? ($order->customer_email ?? ''),
                                                'notes' => $order->notes ?: ($addr['notes'] ?? ''),
                                                'shipping_address' => $addr,
                                                'items' => $order->items->map(fn($i) => [
                                                    'name' => $i->product_name,
                                                    'variant_name' => $i->variant_name ?? ($i->variantValue ? ($i->variantValue->option?->name ? $i->variantValue->option->name . ': ' : '') . $i->variantValue->value : null),
                                                    'quantity' => $i->quantity,
                                                    'price' => $i->price,
                                                    'subtotal' => $i->subtotal,
                                                    'product_type' => $i->product?->product_type ?? $i->product?->type ?? 'external_link',
                                                    'seller_id' => $i->seller_id,
                                                    'reseller_id' => $i->reseller_id,
                                                    'seller_name' => $i->seller?->name ?? '',
                                                    'reseller_name' => $i->reseller?->name ?? '',
                                                    'base_price' => (float) ($i->base_whitelabel_price ?? 0),
                                                    'reseller_margin' => (float) ($i->reseller_margin ?? 0),
                                                    'creator_earnings' => (float) ($i->creator_earnings ?? $i->subtotal),
                                                ])->values(),
                                                'subtotal' => $order->items->sum('subtotal'),
                                                'shipping_cost' => (float) ($order->shipping_cost ?? 0),
                                                'platform_fee' => (float) ($order->platform_fee ?? 0),
                                                'admin_fee' => (float) ($order->admin_fee ?? 0),
                                                'discount' => (float) ($order->discount ?? 0),
                                                'grand_total' => (float) ($order->total ?? $order->items->sum('subtotal')),
                                                'total' => (float) ($order->total ?? $order->items->sum('subtotal')),
                                                'seller_name' => auth()->user()->name ?? 'Kreator buyle.id',
                                                'courier_name' => $shipment?->courier_name ?? '',
                                                'tracking_number' => $shipment?->tracking_number ?? '',
                                                'update_url' => route('creator.sales.report.update_order', $order->id),
                                                'claim_proof' => $order->claim_proof ? (str_starts_with($order->claim_proof, 'http') ? $order->claim_proof : asset('storage/' . $order->claim_proof)) : null,
                                                'claim_proofs' => $order->claim_proofs_list,
                                            ]);
                                        @endphp
                                        <div style="display:flex; align-items:center; gap:0.4rem;">
                                            <button type="button" onclick="openOrderModal({{ $orderDataJson }})"
                                                class="btn-export"
                                                style="background:#0f172a; color:#fff; border:none; padding:0.4rem 0.65rem; font-size:0.75rem; border-radius:8px; cursor:pointer; font-weight:700; white-space:nowrap;">
                                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24" style="vertical-align:middle;margin-right:3px;">
                                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                                                </svg>
                                                Detail & Edit
                                            </button>
                                            @if($isFnbOrder)
                                                <button type="button" onclick="printReceipt({{ $orderDataJson }})"
                                                    class="btn-export"
                                                    style="background:#1eb349; color:#fff; border:none; padding:0.4rem 0.65rem; font-size:0.75rem; border-radius:8px; cursor:pointer; font-weight:700; white-space:nowrap;"
                                                    title="Cetak / Download e-Receipt Pesanan">
                                                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                                        viewBox="0 0 24 24" style="vertical-align:middle;margin-right:3px;">
                                                        <polyline points="6 9 6 2 18 2 18 9" />
                                                        <path
                                                            d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                                        <rect x="6" y="14" width="12" height="8" />
                                                    </svg>
                                                    e-Receipt
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        style="text-align:center; padding: 2.5rem; color:#94a3b8; font-size:0.85rem;">
                                        Belum ada data pembeli di rentang waktu ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Sidebar --}}
            <div>
                {{-- Top Products --}}
                <div class="panel-card side-panel">
                    <h3 class="panel-title" style="margin-bottom:1rem;">Produk Terpopuler</h3>
                    @forelse($topProducts as $prod)
                        <div class="list-row">
                            <div class="list-name">
                                {{ Str::limit($prod->name, 32) }}
                                <small>Rp {{ number_format($prod->sold_amount ?? 0, 0, ',', '.') }}</small>
                            </div>
                            <div class="list-stat">{{ number_format($prod->visits_count) }} klik</div>
                        </div>
                    @empty
                        <p style="font-size:0.82rem; color:#94a3b8; margin:0;">Belum ada data kunjungan produk.</p>
                    @endforelse
                </div>

                {{-- Top Bio Link Clicks --}}
                <div class="panel-card side-panel">
                    <h3 class="panel-title" style="margin-bottom:1rem;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                            style="vertical-align:middle;margin-right:4px;">
                            <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71" />
                            <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71" />
                        </svg>
                        Klik Link Bio
                    </h3>
                    @forelse($topBioLinks as $link)
                        <div class="list-row">
                            <div class="list-name">{{ Str::limit($link->page_title ?? 'Block #' . $link->bio_block_id, 32) }}
                            </div>
                            <div class="list-stat">{{ number_format($link->click_count) }} klik</div>
                        </div>
                    @empty
                        <p style="font-size:0.82rem; color:#94a3b8; margin:0;">Belum ada klik link bio tercatat.</p>
                    @endforelse
                </div>

                {{-- Bio UTM Sources --}}
                @if($bioUtmSources->isNotEmpty())
                    <div class="panel-card side-panel">
                        <h3 class="panel-title" style="margin-bottom:1rem;">Sumber Trafik Bio</h3>
                        @foreach($bioUtmSources as $utm)
                            <div class="list-row">
                                <div class="list-name">{{ $utm->utm_source }}</div>
                                <div class="list-stat">{{ number_format($utm->count) }} klik</div>
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- UTM Sources (orders) --}}
                <div class="panel-card">
                    <h3 class="panel-title" style="margin-bottom:1rem;">Sumber Trafik Order</h3>
                    @forelse($utmSources as $utm)
                        <div class="list-row">
                            <div class="list-name">{{ $utm->utm_source }}</div>
                            <div class="list-stat">{{ number_format($utm->count) }} transaksi</div>
                        </div>
                    @empty
                        <p style="font-size:0.82rem; color:#94a3b8; margin:0;">Belum ada data UTM tercatat.</p>
                    @endforelse
                </div>
            </div>

        </div>
    </div>

    {{-- ── TAB 2: DATA LEADS TRACKER ───────────────────────────────────── --}}
    <div id="tabContentLeads" class="rp-tab-content" style="{{ $activeTab === 'leads' ? '' : 'display:none;' }}">
        {{-- Leads Metric Cards --}}
        <div class="metrics-grid" style="margin-bottom:1.5rem;">
            <div class="metric-card">
                <div class="metric-label">Total Leads Masuk</div>
                <div class="metric-value">{{ number_format(count($leads ?? [])) }}</div>
            </div>
            <div class="metric-card">
                <div class="metric-label">Leads Hari Ini</div>
                <div class="metric-value">
                    {{ number_format(collect($leads ?? [])->filter(fn($l) => \Carbon\Carbon::parse($l->created_at)->isToday())->count()) }}
                </div>
            </div>
            <div class="metric-card dark">
                <div class="metric-label">Leads Bulan Ini</div>
                <div class="metric-value">
                    {{ number_format(collect($leads ?? [])->filter(fn($l) => \Carbon\Carbon::parse($l->created_at)->isCurrentMonth())->count()) }}
                </div>
            </div>
        </div>

        {{-- Leads Table Panel --}}
        <div class="panel-card" style="width:100%; box-sizing:border-box;">
            <div class="panel-head"
                style="margin-bottom:1.25rem; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                <div>
                    <h3 class="panel-title" style="margin:0 0 0.2rem;">Daftar Leads & Pesan Masuk</h3>
                    <p style="font-size:0.8rem; color:#64748b; margin:0;">Daftar calon klien & pembeli yang mengisi form
                        Hubungi Kami dari website Anda.</p>
                </div>
                <div class="export-group">
                    <a href="{{ route('creator.sales.report.export', array_merge(request()->query(), ['type' => 'leads', 'format' => 'xls'])) }}"
                        class="btn-export">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        Export XLS
                    </a>
                    <a href="{{ route('creator.sales.report.export', array_merge(request()->query(), ['type' => 'leads', 'format' => 'pdf'])) }}"
                        class="btn-export red">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                            <polyline points="7 10 12 15 17 10" />
                            <line x1="12" y1="15" x2="12" y2="3" />
                        </svg>
                        Export PDF
                    </a>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Waktu & Tanggal</th>
                            <th>Nama Lead</th>
                            <th>WhatsApp</th>
                            <th>Kota / Perusahaan</th>
                            <th>Kebutuhan / Pesan</th>
                            <th>Sumber</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leads ?? [] as $lead)
                            @php
                                $waClean = preg_replace('/[^0-9]/', '', $lead->phone);
                                if (str_starts_with($waClean, '0'))
                                    $waClean = '62' . substr($waClean, 1);
                                $waMsg = "Halo Kak {$lead->name}, terima kasih telah menghubungi kami mengenai kebutuhan: " . ($lead->message ?? $lead->product);
                            @endphp
                            <tr>
                                <td style="white-space:nowrap; color:#64748b; font-size:0.78rem;">
                                    <div style="font-weight:600; color:#0f172a;">
                                        {{ \Carbon\Carbon::parse($lead->created_at)->format('d M Y') }}
                                    </div>
                                    <div style="font-size:0.72rem; color:#94a3b8;">
                                        {{ \Carbon\Carbon::parse($lead->created_at)->format('H:i') }} WIB
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:700; color:#0f172a; font-size:0.88rem;">{{ $lead->name }}</div>
                                </td>
                                <td>
                                    @if($waClean)
                                        <a href="https://wa.me/{{ $waClean }}?text={{ urlencode($waMsg) }}" target="_blank"
                                            style="display:inline-flex; align-items:center; gap:4px; padding:0.25rem 0.65rem; background:#F0FDF4; border:1px solid #BBF7D0; color:#15803D; border-radius:6px; font-weight:700; font-size:0.78rem; text-decoration:none;">
                                            <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                            </svg>
                                            <span>{{ $lead->phone }}</span>
                                        </a>
                                    @else
                                        <span style="font-size:0.8rem; color:#64748b;">{{ $lead->phone }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span
                                        style="font-size:0.83rem; font-weight:600; color:#334155;">{{ $lead->city ?? $lead->company ?? '-' }}</span>
                                </td>
                                <td style="max-width:280px; font-size:0.82rem; color:#475569; line-height:1.4;">
                                    {{ $lead->message ?? $lead->product ?? '-' }}
                                </td>
                                <td>
                                    <span
                                        style="display:inline-block; padding:0.2rem 0.55rem; background:#EFF6FF; border:1px solid #BFDBFE; color:#1D4ED8; border-radius:6px; font-size:0.72rem; font-weight:600;">
                                        {{ $lead->source === 'theme5_footer' ? 'Footer5' : ucfirst($lead->source ?? 'Website') }}
                                    </span>
                                </td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:6px;">
                                        @if($waClean)
                                            <a href="https://wa.me/{{ $waClean }}?text={{ urlencode($waMsg) }}" target="_blank"
                                                title="Chat via WhatsApp"
                                                style="padding:0.35rem 0.65rem; background:#22c55e; color:#fff; border-radius:6px; font-size:0.75rem; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
                                                WA
                                            </a>
                                        @endif

                                        <form method="POST" action="{{ route('creator.sales.report.destroy_lead', $lead->id) }}"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus lead ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Hapus Lead"
                                                style="padding:0.35rem 0.55rem; background:#FEE2E2; border:1px solid #FCA5A5; color:#991B1B; border-radius:6px; font-size:0.75rem; font-weight:700; cursor:pointer;">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center; padding:2.5rem; color:#94a3b8; font-size:0.85rem;">
                                    Belum ada data leads masuk dari Website Anda.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ── TAB 3: KASIR DIGITAL (POS) & NERACA ────────────────────────── --}}
    <div id="tabContentPos" class="rp-tab-content" style="{{ $activeTab === 'pos' ? '' : 'display:none;' }}">

        {{-- ── 1. LUXURY KPI SUMMARY CARDS ────────────────────────────────── --}}
        <div class="pos-kpi-grid">
            {{-- Card 1: Total Omset POS --}}
            <div class="pos-kpi-card kpi-emerald">
                <div class="pos-kpi-icon emerald">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="5" width="20" height="14" rx="2" />
                        <line x1="2" y1="10" x2="22" y2="10" />
                        <circle cx="7" cy="15" r="1" />
                        <circle cx="12" cy="15" r="1" />
                        <circle cx="17" cy="15" r="1" />
                    </svg>
                </div>
                <div style="min-width:0; flex:1;">
                    <div class="pos-kpi-title">Total Omset Kasir POS</div>
                    <div class="pos-kpi-value" style="color:#15803d;">
                        Rp {{ number_format($posTotalSales, 0, ',', '.') }}
                    </div>
                    <div class="pos-kpi-sub">
                        <span style="color:#16a34a; font-weight:700;">{{ $posTotalTransactions }}</span> Transaksi Penjualan
                    </div>
                </div>
            </div>

            {{-- Card 2: Uang Tunai di Laci Kasir --}}
            <div class="pos-kpi-card kpi-teal">
                <div class="pos-kpi-icon teal">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="2" y="6" width="20" height="12" rx="2" />
                        <circle cx="12" cy="12" r="3" />
                        <path d="M6 12h.01M18 12h.01" />
                    </svg>
                </div>
                <div style="min-width:0; flex:1;">
                    <div class="pos-kpi-title">Uang Tunai di Laci (Cash)</div>
                    <div class="pos-kpi-value" style="color:#0f766e;">
                        Rp {{ number_format($posCashTotal, 0, ',', '.') }}
                    </div>
                    <div class="pos-kpi-sub">
                        Kas fisik tersimpan di laci toko
                    </div>
                </div>
            </div>

            {{-- Card 3: Pembayaran Digital --}}
            <div class="pos-kpi-card kpi-blue">
                <div class="pos-kpi-icon blue">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <rect x="5" y="2" width="14" height="20" rx="2" />
                        <line x1="12" y1="18" x2="12.01" y2="18" stroke-width="3" />
                    </svg>
                </div>
                <div style="min-width:0; flex:1;">
                    <div class="pos-kpi-title">Non-Tunai (Digital)</div>
                    <div class="pos-kpi-value" style="color:#1d4ed8;">
                        Rp {{ number_format($posDigitalTotal, 0, ',', '.') }}
                    </div>
                    <div class="pos-kpi-sub">
                        QRIS Dinamis & Transfer Bank
                    </div>
                </div>
            </div>

            {{-- Card 4: Rata-Rata Transaksi (AOV) --}}
            @php
                $posAov = $posTotalTransactions > 0 ? round($posTotalSales / $posTotalTransactions) : 0;
            @endphp
            <div class="pos-kpi-card kpi-purple">
                <div class="pos-kpi-icon purple">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18" />
                        <polyline points="17 6 23 6 23 12" />
                    </svg>
                </div>
                <div style="min-width:0; flex:1;">
                    <div class="pos-kpi-title">Rata-Rata Transaksi (AOV)</div>
                    <div class="pos-kpi-value" style="color:#6d28d9;">
                        Rp {{ number_format($posAov, 0, ',', '.') }}
                    </div>
                    <div class="pos-kpi-sub">
                        Rata-rata belanja per struk
                    </div>
                </div>
            </div>
        </div>

        {{-- ── 2. DUAL-COLUMN NERACA & SALDO DEPOSIT AUDIT ─────────────────── --}}
        <div class="pos-neraca-grid">
            {{-- Kolom Kiri: Neraca Arus Kas Kasir POS --}}
            <div class="pos-neraca-card">
                <div>
                    <div class="pos-neraca-head">
                        <div>
                            <h3 style="font-size:0.98rem; font-weight:800; color:#0f172a; margin:0 0 2px;">Neraca Arus Kas
                                Kasir</h3>
                            <p style="font-size:0.74rem; color:#64748b; margin:0;">Rekonsiliasi omset fisik & digital
                                periode ini</p>
                        </div>
                        <span
                            style="font-size:0.7rem; font-weight:700; color:#15803d; background:#F0FDF4; border:1px solid #BBF7D0; padding:2px 9px; border-radius:999px; white-space:nowrap;">
                            Buku Kasir
                        </span>
                    </div>

                    <div class="pos-neraca-body">
                        <div class="pos-neraca-row">
                            <span class="pos-neraca-label">
                                <span
                                    style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#16a34a; flex-shrink:0;"></span>
                                Penjualan Kasir (Gross Sales)
                            </span>
                            <span class="pos-neraca-val" style="color:#15803d;">
                                + Rp {{ number_format($posTotalSales, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="pos-neraca-row">
                            <span class="pos-neraca-label">
                                <span
                                    style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#0d9488; flex-shrink:0;"></span>
                                Uang Tunai di Laci Kasir (Cash)
                            </span>
                            <span class="pos-neraca-val" style="color:#0f766e;">
                                Rp {{ number_format($posCashTotal, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="pos-neraca-row">
                            <span class="pos-neraca-label">
                                <span
                                    style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#2563eb; flex-shrink:0;"></span>
                                Pembayaran Non-Tunai (QRIS & Transfer)
                            </span>
                            <span class="pos-neraca-val" style="color:#1d4ed8;">
                                Rp {{ number_format($posDigitalTotal, 0, ',', '.') }}
                            </span>
                        </div>
                        <div class="pos-neraca-row">
                            <span class="pos-neraca-label">
                                <span
                                    style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#64748b; flex-shrink:0;"></span>
                                Total Struk Penjualan Terlayani
                            </span>
                            <span class="pos-neraca-val" style="color:#0f172a;">
                                {{ $posTotalTransactions }} Transaksi
                            </span>
                        </div>
                    </div>
                </div>

                <div class="pos-neraca-footer">
                    <div>
                        <div
                            style="font-size:0.72rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.05em;">
                            Total Pemasukan Kasir</div>
                        <div style="font-size:0.68rem; color:#94a3b8; margin-top:1px;">(Akumulasi semua metode pembayaran)
                        </div>
                    </div>
                    <div style="font-size:1.25rem; font-weight:800; color:#15803d;">
                        Rp {{ number_format($posTotalSales, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Audit Saldo Deposit & Mutasi --}}
            <div class="pos-neraca-card">
                <div>
                    <div class="pos-neraca-head">
                        <div>
                            <h3 style="font-size:0.98rem; font-weight:800; color:#0f172a; margin:0 0 2px;">Saldo Deposit
                                Kasir POS</h3>
                            <p style="font-size:0.74rem; color:#64748b; margin:0;">Saldo cadangan operasional transaksi
                                kasir</p>
                        </div>
                        @if($posBalance > 5000)
                            <span
                                style="font-size:0.7rem; font-weight:700; color:#15803d; background:#F0FDF4; border:1px solid #BBF7D0; padding:2px 9px; border-radius:999px; white-space:nowrap;">
                                Saldo Aman
                            </span>
                        @else
                            <span
                                style="font-size:0.7rem; font-weight:700; color:#d97706; background:#FEF3C7; border:1px solid #FDE68A; padding:2px 9px; border-radius:999px; white-space:nowrap;">
                                Perlu Topup
                            </span>
                        @endif
                    </div>

                    <div class="pos-neraca-body">
                        {{-- Highlight Saldo --}}
                        <div
                            style="background:linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%); border:1.5px solid #bbf7d0; border-radius:14px; padding:0.85rem 1.1rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.6rem;">
                            <div>
                                <div
                                    style="font-size:0.68rem; font-weight:700; color:#166534; text-transform:uppercase; letter-spacing:0.04em;">
                                    Sisa Saldo Deposit Saat Ini</div>
                                <div style="font-size:1.3rem; font-weight:800; color:#14532d; margin-top:2px;">
                                    Rp {{ number_format($posBalance, 0, ',', '.') }}
                                </div>
                            </div>
                            <a href="{{ route('creator.pos.index') }}"
                                style="display:inline-flex; align-items:center; gap:0.35rem; padding:0.48rem 1rem; background:linear-gradient(135deg, #1eb349 0%, #16a34a 100%); color:#fff; border-radius:999px; font-weight:800; font-size:0.76rem; text-decoration:none; box-shadow:0 2px 8px rgba(30,179,73,0.25); transition:transform 0.15s;">
                                <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path d="M12 5v14M5 12h14" />
                                </svg>
                                <span>Buka Kasir &amp; Topup</span>
                            </a>
                        </div>

                        <div class="pos-neraca-row">
                            <span class="pos-neraca-label">
                                <span
                                    style="display:inline-block; width:8px; height:8px; border-radius:50%; background:#16a34a; flex-shrink:0;"></span>
                                Total Topup Deposit di Periode ini
                            </span>
                            <span class="pos-neraca-val" style="color:#16a34a;">
                                + Rp {{ number_format($posTotalTopup, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Riwayat Mutasi Terakhir --}}
                <div class="pos-neraca-footer" style="flex-direction:column; align-items:stretch; gap:0.4rem;">
                    <div
                        style="font-size:0.7rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.04em; display:flex; align-items:center; justify-content:space-between;">
                        <span>Mutasi Terakhir ({{ $posMutations->count() }} Aktivitas)</span>
                    </div>
                    @if($posMutations->count() > 0)
                        <div style="max-height:85px; overflow-y:auto; display:flex; flex-direction:column; gap:3px;">
                            @foreach($posMutations->take(4) as $mut)
                                <div
                                    style="display:flex; justify-content:space-between; align-items:center; font-size:0.72rem; padding:2px 0; color:#475569;">
                                    <div style="white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:65%;">
                                        <span
                                            style="font-weight:600; color:#0f172a;">{{ $mut->description ?? ($mut->type === 'topup' ? 'Topup Saldo POS' : 'Potong Biaya POS') }}</span>
                                        <span
                                            style="color:#94a3b8; font-size:0.65rem; margin-left:3px;">{{ $mut->created_at->format('d/m H:i') }}</span>
                                    </div>
                                    <span style="font-weight:700; color:{{ $mut->amount >= 0 ? '#16a34a' : '#e11d48' }};">
                                        {{ $mut->amount >= 0 ? '+' : '' }}Rp {{ number_format($mut->amount, 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div style="font-size:0.72rem; color:#94a3b8; font-style:italic;">
                            Belum ada catatan mutasi deposit di rentang tanggal ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- ── 3. TABEL DAFTAR TRANSAKSI KASIR POS (PREMIUM CARD) ──────────── --}}
        <div class="pos-report-card">
            <div class="pos-report-header">
                <div class="pos-header-info">
                    <h3>
                        <span>Riwayat Transaksi Kasir POS</span>
                        <span
                            style="background:#f0fdf4; color:#166534; border:1px solid #bbf7d0; font-size:0.72rem; font-weight:800; padding:2px 9px; border-radius:999px;">
                            {{ count($posOrders ?? []) }} Struk
                        </span>
                    </h3>
                    <p>Daftar lengkap struk transaksi penjualan kasir digital di toko Anda</p>
                </div>

                <div class="pos-toolbar-actions">
                    {{-- Pencarian Cepat Struk / Pelanggan --}}
                    <div class="pos-search-wrapper">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2"
                            viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8" />
                            <line x1="21" y1="21" x2="16.65" y2="16.65" />
                        </svg>
                        <input type="text" id="posOrderSearchInput" placeholder="Cari No. Struk / Pelanggan..."
                            onkeyup="filterPosReportTable()">
                    </div>

                    {{-- Filter Metode Pembayaran --}}
                    <div style="display:flex; align-items:center; gap:0.35rem; flex-wrap:wrap;">
                        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['tab' => 'pos', 'pos_method' => 'all'])) }}"
                            class="pos-method-pill {{ ($posPaymentMethod ?? 'all') === 'all' ? 'active' : '' }}">
                            Semua ({{ count($posOrders ?? []) }})
                        </a>
                        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['tab' => 'pos', 'pos_method' => 'cash'])) }}"
                            class="pos-method-pill {{ ($posPaymentMethod ?? '') === 'cash' ? 'active' : '' }}">
                            💵 Tunai (Cash)
                        </a>
                        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['tab' => 'pos', 'pos_method' => 'qris'])) }}"
                            class="pos-method-pill {{ ($posPaymentMethod ?? '') === 'qris' ? 'active' : '' }}">
                            📱 QRIS
                        </a>
                        <a href="{{ route('creator.sales.report', array_merge(request()->query(), ['tab' => 'pos', 'pos_method' => 'transfer'])) }}"
                            class="pos-method-pill {{ ($posPaymentMethod ?? '') === 'transfer' ? 'active' : '' }}">
                            🏦 Transfer
                        </a>
                    </div>

                    {{-- Tombol Export Excel POS --}}
                    <div>
                        <a href="{{ route('creator.sales.report.export_pos', array_merge(request()->query(), ['pos_method' => $posPaymentMethod ?? 'all'])) }}"
                            class="btn-pos-export-excel" title="Unduh data penjualan POS ke file Excel">
                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"
                                viewBox="0 0 24 24">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                <polyline points="7 10 12 15 17 10" />
                                <line x1="12" y1="15" x2="12" y2="3" />
                            </svg>
                            Export Excel (POS)
                        </a>
                    </div>
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="pos-data-table">
                    <thead>
                        <tr>
                            <th>Waktu &amp; No. Struk</th>
                            <th>Pelanggan</th>
                            <th>Item Penjualan</th>
                            <th>Metode Bayar</th>
                            <th>Total Penjualan</th>
                            <th style="text-align:right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="posOrdersTableBody">
                        @forelse($posOrders as $order)
                            @php
                                $addr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address ?? '', true) ?? []);
                                $customerName = $addr['name'] ?? $order->user?->name ?? 'Pelanggan Umum (Walk-in)';
                                $customerPhone = $addr['phone'] ?? $order->user?->phone ?? '-';
                                $methodRaw = strtolower($addr['payment_method'] ?? ($order->payment->method ?? 'cash'));

                                $statusVal = is_object($order->status) ? $order->status->value : (string) $order->status;
                                $statusLabel = is_object($order->status) && method_exists($order->status, 'label') ? $order->status->label() : ucfirst($statusVal);
                                $shipment = $order->shipment;

                                $orderDataJson = json_encode([
                                    'id' => $order->id,
                                    'order_number' => $order->order_number ?? ('BYL-' . $order->id),
                                    'date' => $order->created_at->format('d M Y H:i'),
                                    'status' => $statusVal,
                                    'status_label' => $statusLabel,
                                    'user_name' => $customerName,
                                    'phone' => $customerPhone,
                                    'email' => $order->user?->email ?? '',
                                    'notes' => $order->notes ?: ($addr['notes'] ?? ''),
                                    'shipping_address' => $addr,
                                    'items' => $order->items->map(fn($i) => [
                                        'name' => $i->product_name,
                                        'variant_name' => $i->variant_name ?? ($i->variantValue ? ($i->variantValue->option?->name ? $i->variantValue->option->name . ': ' : '') . $i->variantValue->value : null),
                                        'quantity' => $i->quantity,
                                        'price' => $i->price,
                                        'subtotal' => $i->subtotal,
                                        'product_type' => $i->product?->product_type ?? $i->product?->type ?? 'pos',
                                        'seller_id' => $i->seller_id,
                                        'reseller_id' => $i->reseller_id,
                                        'seller_name' => $i->seller?->name ?? '',
                                        'reseller_name' => $i->reseller?->name ?? '',
                                        'base_price' => (float) ($i->base_whitelabel_price ?? 0),
                                        'reseller_margin' => (float) ($i->reseller_margin ?? 0),
                                        'creator_earnings' => (float) ($i->creator_earnings ?? $i->subtotal),
                                    ])->values(),
                                    'subtotal' => $order->items->sum('subtotal'),
                                    'shipping_cost' => (float) ($order->shipping_cost ?? 0),
                                    'platform_fee' => (float) ($order->platform_fee ?? 0),
                                    'admin_fee' => (float) ($order->admin_fee ?? 0),
                                    'discount' => (float) ($order->discount ?? 0),
                                    'grand_total' => (float) ($order->total ?? $order->items->sum('subtotal')),
                                    'total' => (float) ($order->total ?? $order->items->sum('subtotal')),
                                    'seller_name' => auth()->user()->name ?? 'Kreator buyle.id',
                                    'courier_name' => $shipment?->courier_name ?? '',
                                    'tracking_number' => $shipment?->tracking_number ?? '',
                                    'update_url' => route('creator.sales.report.update_order', $order->id),
                                    'claim_proof' => $order->claim_proof ? (str_starts_with($order->claim_proof, 'http') ? $order->claim_proof : asset('storage/' . $order->claim_proof)) : null,
                                    'claim_proofs' => $order->claim_proofs_list,
                                ]);
                            @endphp
                            <tr class="pos-order-row">
                                <td style="white-space:nowrap;">
                                    <div style="display:flex; align-items:center; gap:6px;">
                                        <span style="font-weight:800; color:#0f172a; font-family:monospace; font-size:0.84rem;">
                                            #{{ $order->order_number ?? ('BYL-' . $order->id) }}
                                        </span>
                                        <span
                                            style="background:#e0e7ff; color:#3730a3; font-size:0.65rem; padding:1px 6px; border-radius:4px; font-weight:800;">
                                            POS
                                        </span>
                                    </div>
                                    <div style="font-size:0.72rem; color:#94a3b8; margin-top:2px;">
                                        {{ $order->created_at->format('d M Y H:i') }} WIB
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        <div class="pos-avatar">{{ strtoupper(substr($customerName, 0, 1)) }}</div>
                                        <div>
                                            <div style="font-weight:700; color:#0f172a; font-size:0.86rem;">
                                                {{ $customerName }}
                                            </div>
                                            @if(!empty($customerPhone) && $customerPhone !== '-')
                                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $customerPhone) }}"
                                                    target="_blank"
                                                    style="font-size:0.72rem; color:#16a34a; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:3px;">
                                                    <svg width="10" height="10" fill="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.275.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z" />
                                                    </svg>
                                                    {{ $customerPhone }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @foreach($order->items as $item)
                                        <div style="display:flex; align-items:center; flex-wrap:wrap; gap:4px; margin-bottom:2px;">
                                            <span style="font-weight:600; font-size:0.8rem; color:#1e293b;">
                                                {{ Str::limit($item->product_name, 28) }}
                                            </span>
                                            <span
                                                style="font-size:0.68rem; color:#15803d; background:#ecfdf5; border:1px solid #bbf7d0; padding:1px 5px; border-radius:4px; font-weight:800;">
                                                x{{ $item->quantity }}
                                            </span>
                                        </div>
                                    @endforeach
                                </td>
                                <td>
                                    @if($methodRaw === 'cash')
                                        <span
                                            style="display:inline-flex; align-items:center; gap:4px; padding:0.25rem 0.65rem; background:#DCFCE7; border:1px solid #BBF7D0; color:#166534; border-radius:999px; font-size:0.72rem; font-weight:700;">
                                            💵 Tunai (Cash)
                                        </span>
                                    @elseif($methodRaw === 'qris')
                                        <span
                                            style="display:inline-flex; align-items:center; gap:4px; padding:0.25rem 0.65rem; background:#DBEAFE; border:1px solid #BFDBFE; color:#1E40AF; border-radius:999px; font-size:0.72rem; font-weight:700;">
                                            📱 QRIS
                                        </span>
                                    @elseif(in_array($methodRaw, ['transfer', 'bank_transfer']))
                                        <span
                                            style="display:inline-flex; align-items:center; gap:4px; padding:0.25rem 0.65rem; background:#F3E8FF; border:1px solid #E9D5FF; color:#6B21A8; border-radius:999px; font-size:0.72rem; font-weight:700;">
                                            🏦 Transfer Bank
                                        </span>
                                    @else
                                        <span
                                            style="display:inline-flex; align-items:center; gap:4px; padding:0.25rem 0.65rem; background:#F1F5F9; border:1px solid #E2E8F0; color:#475569; border-radius:999px; font-size:0.72rem; font-weight:700;">
                                            {{ strtoupper($methodRaw) }}
                                        </span>
                                    @endif
                                </td>
                                <td style="font-weight:800; white-space:nowrap; color:#15803d; font-size:0.92rem;">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>
                                <td style="text-align:right;">
                                    <div style="display:inline-flex; align-items:center; gap:0.4rem;">
                                        <button type="button" onclick="printReceipt({{ $orderDataJson }})"
                                            style="background:#1eb349; color:#fff; border:none; padding:0.4rem 0.8rem; font-size:0.75rem; border-radius:8px; cursor:pointer; font-weight:700; white-space:nowrap; display:inline-flex; align-items:center; gap:4px; transition:transform 0.15s;"
                                            title="Cetak Ulang Struk">
                                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <polyline points="6 9 6 2 18 2 18 9" />
                                                <path
                                                    d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                                                <rect x="6" y="14" width="12" height="8" />
                                            </svg>
                                            Struk
                                        </button>
                                        <button type="button" onclick="openOrderModal({{ $orderDataJson }})"
                                            style="background:#0f172a; color:#fff; border:none; padding:0.4rem 0.75rem; font-size:0.75rem; border-radius:8px; cursor:pointer; font-weight:700; white-space:nowrap;">
                                            Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding:0; border:none;">
                                    <div class="pos-empty-container">
                                        <div class="pos-empty-icon-bubble">
                                            <svg width="34" height="34" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <rect x="2" y="5" width="20" height="14" rx="2" />
                                                <line x1="2" y1="10" x2="22" y2="10" />
                                                <circle cx="7" cy="15" r="1.5" />
                                                <circle cx="12" cy="15" r="1.5" />
                                                <circle cx="17" cy="15" r="1.5" />
                                            </svg>
                                        </div>
                                        <h4 style="font-size:1.15rem; font-weight:800; color:#0f172a; margin:0 0 0.35rem;">Belum
                                            Ada Transaksi Kasir POS</h4>
                                        <p
                                            style="font-size:0.82rem; color:#64748b; max-width:440px; margin:0 0 1.25rem; line-height:1.5;">
                                            Belum ada struk penjualan kasir di rentang tanggal dan metode pembayaran ini. Mulai
                                            layani pelanggan langsung melalui aplikasi POS Anda.
                                        </p>
                                        <a href="{{ route('creator.pos.index') }}" class="btn-pos-launch-cta">
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"
                                                viewBox="0 0 24 24">
                                                <polyline points="9 18 15 12 9 6" />
                                            </svg>
                                            Buka Aplikasi Kasir POS
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        <tr id="posOrderClientEmpty" style="display:none;">
                            <td colspan="6" style="text-align:center; padding:2.5rem; color:#94a3b8; font-size:0.85rem;">
                                Tidak ada struk transaksi yang cocok dengan kata kunci pencarian.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        function filterPosReportTable() {
            const query = (document.getElementById('posOrderSearchInput')?.value || '').toLowerCase().trim();
            const rows = document.querySelectorAll('#posOrdersTableBody tr.pos-order-row');
            let matchCount = 0;
            rows.forEach(r => {
                const text = r.innerText.toLowerCase();
                const matched = text.includes(query);
                r.style.display = matched ? '' : 'none';
                if (matched) matchCount++;
            });
            const emptyEl = document.getElementById('posOrderClientEmpty');
            if (emptyEl) {
                emptyEl.style.display = (matchCount === 0 && rows.length > 0) ? '' : 'none';
            }
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <script>
        function switchReportTab(tabName) {
            const pembeliContent = document.getElementById('tabContentPembeli');
            const leadsContent = document.getElementById('tabContentLeads');
            const posContent = document.getElementById('tabContentPos');
            const tabBtnPembeli = document.getElementById('tabBtnPembeli');
            const tabBtnLeads = document.getElementById('tabBtnLeads');
            const tabBtnPos = document.getElementById('tabBtnPos');
            const modalTabInput = document.getElementById('modalTabInput');

            // Hide all content
            [pembeliContent, leadsContent, posContent].forEach(el => { if (el) el.style.display = 'none'; });

            // Reset all pill buttons (remove .active)
            [tabBtnPembeli, tabBtnLeads, tabBtnPos].forEach(btn => {
                if (btn) btn.classList.remove('active');
            });

            if (tabName === 'leads') {
                if (leadsContent) leadsContent.style.display = 'block';
                if (tabBtnLeads) tabBtnLeads.classList.add('active');
            } else if (tabName === 'pos') {
                if (posContent) posContent.style.display = 'block';
                if (tabBtnPos) tabBtnPos.classList.add('active');
            } else {
                tabName = 'pembeli';
                if (pembeliContent) pembeliContent.style.display = 'block';
                if (tabBtnPembeli) tabBtnPembeli.classList.add('active');
            }

            if (modalTabInput) modalTabInput.value = tabName;
            updateFilterUrls(tabName);
        }

        function switchMainChart(mode) {
            const wrapTraffic = document.getElementById('wrapTrafficChart');
            const wrapSales = document.getElementById('wrapSalesChart');
            const btnVisitor = document.getElementById('chartBtnVisitor');
            const btnOrder = document.getElementById('chartBtnOrder');
            const titleEl = document.getElementById('mainChartTitle');

            if (mode === 'order') {
                if (wrapTraffic) wrapTraffic.style.display = 'none';
                if (wrapSales) wrapSales.style.display = 'block';
                if (btnVisitor) btnVisitor.classList.remove('active');
                if (btnOrder) btnOrder.classList.add('active');
                if (titleEl) titleEl.textContent = 'Grafik Order / Penjualan';
                // Trigger resize so Chart.js redraws correctly
                setTimeout(() => {
                    if (window.salesChartInstance) window.salesChartInstance.resize();
                }, 50);
            } else {
                if (wrapSales) wrapSales.style.display = 'none';
                if (wrapTraffic) wrapTraffic.style.display = 'block';
                if (btnOrder) btnOrder.classList.remove('active');
                if (btnVisitor) btnVisitor.classList.add('active');
                if (titleEl) titleEl.textContent = 'Grafik Visitor';
                setTimeout(() => {
                    if (window.trafficChartInstance) window.trafficChartInstance.resize();
                }, 50);
            }
        }

        function updateFilterUrls(currentTab) {
            try {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', currentTab);
                window.history.replaceState(null, '', url.toString());

                ['filterBtnThisMonth', 'filterBtn7', 'filterBtn30', 'filterBtnThisYear'].forEach(id => {
                    const btn = document.getElementById(id);
                    if (btn && btn.href) {
                        const btnUrl = new URL(btn.href);
                        btnUrl.searchParams.set('tab', currentTab);
                        btn.href = btnUrl.toString();
                    }
                });
            } catch (e) { }
        }
        // ── Traffic Wave Chart ────────────────────────────────────────────────
        (function () {
            const filter = @json($filter);
            const days = filter === '7' ? 7 : (filter === '90' ? 90 : 30);

            // Generate labels (day names or dates)
            const labels = [];
            const now = new Date();
            for (let i = days - 1; i >= 0; i--) {
                const d = new Date(now);
                d.setDate(d.getDate() - i);
                labels.push(days <= 7
                    ? d.toLocaleDateString('id-ID', { weekday: 'short' })
                    : d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' })
                );
            }

            // Visitor data from PHP — group by date
            const rawVisitors = @json($visitorsByDate ?? []);
            const data = labels.map((_, idx) => {
                const d = new Date(now);
                d.setDate(d.getDate() - (days - 1 - idx));
                const key = d.toISOString().split('T')[0];
                return rawVisitors[key] ?? 0;
            });

            const ctx = document.getElementById('trafficChart');
            if (!ctx) return;

            window.trafficChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data,
                        borderColor: '#1eb349',
                        backgroundColor: (context) => {
                            const g = context.chart.ctx.createLinearGradient(0, 0, 0, 130);
                            g.addColorStop(0, 'rgba(30,179,73,0.25)');
                            g.addColorStop(1, 'rgba(30,179,73,0)');
                            return g;
                        },
                        borderWidth: 2.5,
                        tension: 0.45,
                        fill: true,
                        pointRadius: days <= 7 ? 5 : 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#1eb349',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }, tooltip: {
                            callbacks: {
                                label: ctx => ` ${ctx.parsed.y} kunjungan`
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { family: 'Montserrat', size: 11 }, color: '#94a3b8' } },
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { family: 'Montserrat', size: 11 }, color: '#94a3b8', precision: 0 } }
                    }
                }
            });
        })();

        // ── Sales Wave Chart (Card Kanan) ────────────────────────────────────
        (function () {
            const filter = @json($filter);
            const days = filter === '7' ? 7 : (filter === '90' ? 90 : 30);
            const labels = [];
            const now = new Date();
            for (let i = days - 1; i >= 0; i--) {
                const d = new Date(now);
                d.setDate(d.getDate() - i);
                labels.push(days <= 7
                    ? d.toLocaleDateString('id-ID', { weekday: 'short' })
                    : d.toLocaleDateString('id-ID', { day: '2-digit', month: 'short' })
                );
            }
            const rawSales = @json($salesByDate ?? []);
            const data = labels.map((_, idx) => {
                const d = new Date(now);
                d.setDate(d.getDate() - (days - 1 - idx));
                const key = d.toISOString().split('T')[0];
                return rawSales[key] ?? 0;
            });

            const ctx = document.getElementById('salesChart');
            if (!ctx) return;

            window.salesChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        data,
                        borderColor: '#2563eb',
                        backgroundColor: (context) => {
                            const g = context.chart.ctx.createLinearGradient(0, 0, 0, 130);
                            g.addColorStop(0, 'rgba(37,99,235,0.25)');
                            g.addColorStop(1, 'rgba(37,99,235,0)');
                            return g;
                        },
                        borderWidth: 2.5,
                        tension: 0.45,
                        fill: true,
                        pointRadius: days <= 7 ? 5 : 3,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#2563eb',
                        pointBorderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: ctx => ` Rp ${Number(ctx.parsed.y).toLocaleString('id-ID')}`
                            }
                        }
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { font: { family: 'Montserrat', size: 11 }, color: '#94a3b8' } },
                        y: { beginAtZero: true, grid: { color: '#f1f5f9' }, ticks: { font: { family: 'Montserrat', size: 11 }, color: '#94a3b8', precision: 0, callback: v => 'Rp ' + Number(v).toLocaleString('id-ID') } }
                    }
                }
            });
        })();

        // ── Custom Date Modal ─────────────────────────────────────────────────
        const modal = document.getElementById('customDateModal');
        const btnOpen = document.getElementById('btnOpenCustomDate');
        const btnClose = document.getElementById('btnCloseModal');

        if (btnOpen && modal) {
            btnOpen.addEventListener('click', () => modal.classList.add('show'));
            btnClose.addEventListener('click', () => modal.classList.remove('show'));
            modal.addEventListener('click', e => { if (e.target === modal) modal.classList.remove('show'); });
        }

        // ── Order Detail & Edit Management Modal ────────────────────────────────
        let currentOrderData = null;

        function openOrderModal(data) {
            currentOrderData = data;
            document.getElementById('od_title').innerText = 'Detail #' + data.order_number;
            document.getElementById('od_date').innerText = 'Tanggal Transaksi: ' + data.date;
            document.getElementById('od_user_name').innerText = data.user_name;

            let contactInfo = [];
            if (data.phone) contactInfo.push(data.phone);
            if (data.email) contactInfo.push(data.email);
            document.getElementById('od_user_contact').innerText = contactInfo.join('  •  ');

            // Cetak e-Receipt button: Hanya tampil khusus produk tipe 3 (Makanan/Minuman/Kuliner/FnB/POS)
            const isFnbProduct = (data.items || []).some(item =>
                ['makanan', 'fnb', 'kuliner', 'food', 'pos'].includes(item.product_type)
            ) || (data.shipping_address && data.shipping_address.fnb_service_type);

            const printBtn = document.getElementById('od_btn_print_receipt');
            if (printBtn) {
                printBtn.style.display = isFnbProduct ? 'inline-flex' : 'none';
            }

            // Check if order contains physical items vs digital/service/ticket
            const isPhysical = (data.items || []).some(item => ['physical', 'physical_product', 'barang', 'fisik', 'umkm'].includes((item.product_type || '').toLowerCase()));

            // Shipping Address Box
            const addrBox = document.getElementById('od_address_box');
            const addrContent = document.getElementById('od_address_content');
            const sa = data.shipping_address || {};
            const saFullAddr = sa.address || sa.full_address || '';
            const saRecvName = sa.receiver_name || sa.name || data.user_name;
            const saRecvPhone = sa.phone || data.phone || '';

            if ((isPhysical || saFullAddr || sa.city || sa.province || sa.district) && !sa.fnb_service_type) {
                let lines = [];
                if (saRecvName) lines.push(`<strong>Penerima:</strong> ${saRecvName}${saRecvPhone ? ' (' + saRecvPhone + ')' : ''}`);
                if (saFullAddr) lines.push(saFullAddr);
                let locParts = [sa.village, sa.district, sa.city, sa.province, sa.postal_code].filter(Boolean);
                if (locParts.length) lines.push(locParts.join(', '));
                if (sa.latitude && sa.longitude) {
                    lines.push(`<a href="https://maps.google.com/?q=${sa.latitude},${sa.longitude}" target="_blank" rel="noopener noreferrer" style="display:inline-flex;align-items:center;gap:4px;margin-top:4px;color:#15803d;font-weight:700;text-decoration:none;">📍 Buka Pin Lokasi GPS di Google Maps →</a>`);
                }

                addrContent.innerHTML = lines.join('<br>');
                addrBox.style.display = 'block';
            } else {
                addrBox.style.display = 'none';
            }

            // Catatan Pesanan / Pembeli Box
            const notesBox = document.getElementById('od_notes_box');
            const notesContent = document.getElementById('od_notes_content');
            const noteVal = data.notes || sa.notes;
            if (notesBox && notesContent) {
                if (noteVal && noteVal.toString().trim()) {
                    notesContent.innerText = noteVal.toString().trim();
                    notesBox.style.display = 'block';
                } else {
                    notesBox.style.display = 'none';
                }
            }

            // Bukti Screenshot Klaim Gratis Box (Multi-sosmed support)
            const claimProofBox = document.getElementById('od_claim_proof_box');
            const claimProofsContainer = document.getElementById('od_claim_proofs_container');
            const claimProofCount = document.getElementById('od_claim_proof_count');
            if (claimProofBox) {
                const proofs = (data.claim_proofs && data.claim_proofs.length > 0)
                    ? data.claim_proofs
                    : (data.claim_proof ? [{ platform: 'Syarat Klaim', label: 'Bukti Follow/Join', url: data.claim_proof }] : []);

                if (proofs.length > 0) {
                    if (claimProofCount) claimProofCount.textContent = proofs.length;
                    if (claimProofsContainer) {
                        claimProofsContainer.innerHTML = proofs.map(item => `
                                                        <div style="background:#fff; border:1.5px solid #BBF7D0; border-radius:10px; padding:0.65rem 0.85rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem; flex-wrap:wrap;">
                                                            <div style="display:flex; align-items:center; gap:0.75rem;">
                                                                <a href="${item.url}" target="_blank" rel="noopener" style="flex-shrink:0;">
                                                                    <img src="${item.url}" alt="${item.platform || 'Bukti'}"
                                                                        style="width:44px; height:44px; object-fit:cover; border-radius:8px; border:1px solid #86EFAC; display:block; cursor:zoom-in;">
                                                                </a>
                                                                <div>
                                                                    <div style="font-size:0.82rem; font-weight:700; color:#15803D;">${item.platform || 'Platform'}</div>
                                                                    <div style="font-size:0.72rem; color:#64748B;">${item.label || 'Bukti Screenshot'}</div>
                                                                </div>
                                                            </div>
                                                            <div style="display:flex; gap:0.4rem; flex-shrink:0;">
                                                                <a href="${item.url}" download target="_blank"
                                                                    style="font-size:0.72rem; font-weight:700; color:#15803D; background:#DCFCE7; border:1px solid #86EFAC; padding:4px 9px; border-radius:6px; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
                                                                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                                                    Unduh
                                                                </a>
                                                                <a href="${item.url}" target="_blank"
                                                                    style="font-size:0.72rem; font-weight:700; color:#1D4ED8; background:#EFF6FF; border:1px solid #BFDBFE; padding:4px 9px; border-radius:6px; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
                                                                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                                                                    Buka
                                                                </a>
                                                            </div>
                                                        </div>
                                                    `).join('');
                    }
                    claimProofBox.style.display = 'block';
                } else {
                    claimProofBox.style.display = 'none';
                }
            }

            // Toggle status & shipping form for physical products only (digital/service/ticket auto-completed)
            const odForm = document.getElementById('od_form');
            if (isPhysical) {
                if (odForm) odForm.style.display = 'block';
            } else {
                if (odForm) odForm.style.display = 'none';
            }

            // Render Ordered Items
            const itemsList = document.getElementById('od_items_list');
            let itemsHtml = '';
            (data.items || []).forEach(item => {
                let wlBadges = '';
                if (item.seller_name) {
                    wlBadges += `<span style="background:#F1F5F9;color:#475569;padding:2px 7px;border-radius:4px;font-size:0.7rem;font-weight:600;display:inline-flex;align-items:center;gap:3px;margin-top:4px;">
                                                                <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                                                Pemilik Produk: ${item.seller_name}</span>`;
                }
                if (item.reseller_name) {
                    wlBadges += `<span style="background:#EFF6FF;color:#2563EB;padding:2px 7px;border-radius:4px;font-size:0.7rem;font-weight:600;display:inline-flex;align-items:center;gap:3px;margin-top:4px;margin-left:4px;">
                                                                <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                                                                Reseller Whitelabel: ${item.reseller_name}</span>`;
                }
                let wlBreakdown = '';
                if (item.reseller_margin > 0) {
                    wlBreakdown = `<div style="margin-top:5px;background:#F0FDF4;border:1px dashed #86EFAC;color:#166534;padding:4px 8px;border-radius:6px;font-size:0.7rem;line-height:1.8;">
                                                                <div style="display:flex;align-items:center;gap:3px;"><svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg> Harga Dasar Whitelabel: Rp ${Number(item.base_price).toLocaleString('id-ID')}</div>
                                                                <div style="display:flex;align-items:center;gap:3px;"><svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg> Margin Reseller Whitelabel: <strong>+ Rp ${Number(item.reseller_margin).toLocaleString('id-ID')}</strong></div>
                                                                <div style="display:flex;align-items:center;gap:3px;"><svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg> Hak Pemilik Produk: <strong>Rp ${Number(item.creator_earnings).toLocaleString('id-ID')}</strong></div>
                                                            </div>`;
                }
                let variantBadge = '';
                if (item.variant_name) {
                    variantBadge = `<span style="background:#ecfdf5;color:#15803d;border:1px solid #bbf7d0;padding:1px 6px;border-radius:4px;font-size:0.7rem;font-weight:700;display:inline-flex;align-items:center;gap:3px;margin-left:4px;">🏷 ${item.variant_name}</span>`;
                }

                itemsHtml += `
                                                        <div style="padding:0.6rem 0.85rem; border-bottom:1px solid #f1f5f9; font-size:0.82rem;">
                                                            <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                                                                <div>
                                                                    <div style="display:flex;align-items:center;flex-wrap:wrap;gap:4px;">
                                                                        <strong style="color:#0f172a;">${item.name}</strong>
                                                                        ${variantBadge}
                                                                    </div>
                                                                    <div style="font-size:0.72rem; color:#64748b; margin-top:2px;">Rp ${Number(item.price).toLocaleString('id-ID')} x ${item.quantity}</div>
                                                                    <div style="display:flex;flex-wrap:wrap;gap:3px;">${wlBadges}</div>
                                                                    ${wlBreakdown}
                                                                </div>
                                                                <div style="font-weight:700; color:#0f172a; white-space:nowrap; margin-left:1rem;">Rp ${Number(item.subtotal).toLocaleString('id-ID')}</div>
                                                            </div>
                                                        </div>
                                                    `;
            });
            itemsList.innerHTML = itemsHtml;
            document.getElementById('od_total_price').innerText = 'Rp ' + Number(data.total).toLocaleString('id-ID');

            // Set Form values
            document.getElementById('od_order_id').value = data.id;
            document.getElementById('od_update_url').value = data.update_url;
            document.getElementById('od_input_status').value = (data.status === 'completed' ? 'delivered' : (data.status || 'processing'));
            document.getElementById('od_input_courier').value = data.courier_name || '';
            document.getElementById('od_input_resi').value = data.tracking_number || '';

            document.getElementById('orderDetailModal').classList.add('show');
        }

        function closeOrderModal() {
            document.getElementById('orderDetailModal').classList.remove('show');
        }

        function saveOrderData(e) {
            e.preventDefault();
            const btn = document.getElementById('od_btn_save');
            const orderId = document.getElementById('od_order_id').value;
            const url = document.getElementById('od_update_url').value;
            const statusVal = document.getElementById('od_input_status').value;
            const courierVal = document.getElementById('od_input_courier').value;
            const resiVal = document.getElementById('od_input_resi').value;

            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    order_status: statusVal,
                    courier_name: courierVal,
                    tracking_number: resiVal
                })
            })
                .then(res => res.json())
                .then(res => {
                    btn.disabled = false;
                    btn.innerText = 'Simpan Perubahan';
                    if (res.success) {
                        // Update table row badges live
                        const badge = document.getElementById('badge-status-' + orderId);
                        const resiText = document.getElementById('resi-text-' + orderId);

                        if (badge) {
                            badge.innerText = res.status_label;
                            const bgStyles = {
                                'completed': 'background:#dcfce7;color:#166534;border:1px solid #bbf7d0;',
                                'shipped': 'background:#e0e7ff;color:#3730a3;border:1px solid #c7d2fe;',
                                'processing': 'background:#fef3c7;color:#92400e;border:1px solid #fde68a;',
                                'cancelled': 'background:#fee2e2;color:#991b1b;border:1px solid #fca5a5;',
                            };
                            badge.style.cssText = (bgStyles[res.status] || 'background:#f1f5f9;color:#475569;border:1px solid #e2e8f0;') + ' font-weight:700; padding:3px 8px; border-radius:6px; font-size:0.72rem;';
                        }

                        if (resiText) {
                            if (res.tracking_number) {
                                resiText.innerHTML = `<i class="fas fa-truck"></i> ${res.tracking_number}`;
                                resiText.style.color = '#2563eb';
                                resiText.style.fontWeight = '700';
                            } else {
                                resiText.innerText = 'Belum ada resi';
                                resiText.style.color = '#94a3b8';
                            }
                        }

                        closeOrderModal();
                        showReportToast(res.message || 'Status pesanan & resi berhasil disimpan!', 'success');
                    } else {
                        showReportToast('Gagal memperbarui: ' + (res.message || 'Terjadi kesalahan'), 'error');
                    }
                })
                .catch(err => {
                    btn.disabled = false;
                    btn.innerText = 'Simpan Perubahan';
                    showReportToast('Terjadi kesalahan jaringan!', 'error');
                });
        }

        function filterBuyerOrderType(cat, el) {
            document.querySelectorAll('#buyerTypeFilterBar .rp-type-chip').forEach(btn => {
                btn.style.background = '#fff';
                btn.style.color = '#475569';
            });
            if (el) {
                el.style.background = '#0f172a';
                el.style.color = '#fff';
            }
            document.querySelectorAll('.buyer-order-row').forEach(row => {
                row.style.display = (cat === 'all' || row.dataset.orderCat === cat) ? '' : 'none';
            });
        }

        function showReportToast(msg, type = 'success') {
            let t = document.getElementById('rpFloatingToast');
            if (!t) {
                t = document.createElement('div');
                t.id = 'rpFloatingToast';
                t.style.cssText = 'position:fixed;right:1.25rem;bottom:1.25rem;z-index:99999;padding:0.85rem 1.2rem;border-radius:12px;color:#fff;font-size:0.84rem;font-weight:600;box-shadow:0 12px 30px rgba(15,23,42,0.22);display:flex;align-items:center;gap:0.5rem;';
                document.body.appendChild(t);
            }
            t.style.background = type === 'error' ? '#b91c1c' : '#15803d';
            t.textContent = (type === 'error' ? '⚠ ' : '✓ ') + msg;
            t.style.display = 'flex';
            clearTimeout(window._rpToastTimer);
            window._rpToastTimer = setTimeout(() => { t.style.display = 'none'; }, 3600);
        }

        function printReceipt(data) {
            if (!data) return;

            document.getElementById('pr_seller_name').innerText = data.seller_name || 'Kreator buyle.id';
            document.getElementById('pr_order_number').innerText = '#' + (data.order_number || ('BYL-' + data.id));
            document.getElementById('pr_order_date').innerText = data.date || '';

            document.getElementById('pr_customer_name').innerText = data.user_name || 'Pembeli';

            const phoneRow = document.getElementById('pr_phone_row');
            if (data.phone) {
                document.getElementById('pr_customer_phone').innerText = data.phone;
                phoneRow.style.display = 'flex';
            } else {
                phoneRow.style.display = 'none';
            }

            const emailRow = document.getElementById('pr_email_row');
            if (data.email) {
                document.getElementById('pr_customer_email').innerText = data.email;
                emailRow.style.display = 'flex';
            } else {
                emailRow.style.display = 'none';
            }

            // Fulfillment & Address Details
            const fulBox = document.getElementById('pr_fulfillment_box');
            const fulTitle = document.getElementById('pr_fulfillment_title');
            const fulDetail = document.getElementById('pr_fulfillment_detail');
            const sa = data.shipping_address || {};

            if (sa.fnb_service_type || sa.table_number || sa.pickup_time || sa.delivery_address || sa.address) {
                fulBox.style.display = 'block';
                if (sa.fnb_service_type === 'dine_in' || sa.table_number) {
                    fulTitle.innerHTML = '<svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="vertical-align:-1px;margin-right:4px;"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/></svg> Layanan FnB / Resto: DINE-IN (Makan di Tempat)';
                    fulDetail.innerHTML = `<strong>Nomor Meja:</strong> Meja #${sa.table_number || '-'} ${sa.notes ? '<br><em>Catatan: ' + sa.notes + '</em>' : ''}`;
                } else if (sa.fnb_service_type === 'takeaway' || sa.pickup_time) {
                    fulTitle.innerHTML = '<svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="vertical-align:-1px;margin-right:4px;"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg> Layanan FnB / Resto: TAKEAWAY (Ambil Sendiri)';
                    fulDetail.innerHTML = `<strong>Waktu Pengambilan:</strong> ${sa.pickup_time || '-'} ${sa.notes ? '<br><em>Catatan: ' + sa.notes + '</em>' : ''}`;
                } else if (sa.fnb_service_type === 'delivery') {
                    fulTitle.innerHTML = '<svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="vertical-align:-1px;margin-right:4px;"><rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/><circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/></svg> Layanan FnB / Resto: DELIVERY (Antar ke Rumah)';
                    fulDetail.innerHTML = `<strong>Alamat Pengantaran:</strong> ${sa.delivery_address || sa.address || '-'} ${sa.notes ? '<br><em>Catatan: ' + sa.notes + '</em>' : ''}`;
                } else {
                    fulTitle.innerHTML = '<svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="vertical-align:-1px;margin-right:4px;"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg> Pengiriman:';
                    let addrStr = [sa.name ? 'Penerima: ' + sa.name : null, sa.address, sa.district, sa.city, sa.province, sa.postal_code].filter(Boolean).join(', ');
                    if (data.courier_name || data.tracking_number) {
                        addrStr += `<br><strong>Kurir:</strong> ${data.courier_name || '-'} (Resi: ${data.tracking_number || '-'})`;
                    }
                    fulDetail.innerHTML = addrStr;
                }
            } else {
                fulBox.style.display = 'block';
                fulTitle.innerHTML = '<svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="vertical-align:-1px;margin-right:4px;"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg> Akses / Produk Digital:';
                fulDetail.innerText = 'Produk digital / tiket dikirimkan otomatis secara sistem.';
            }

            // Items list
            const itemsBody = document.getElementById('pr_items_body');
            let itemsHtml = '';
            (data.items || []).forEach(item => {
                itemsHtml += `
                                                        <tr style="border-bottom:1px solid #f1f5f9;">
                                                            <td style="padding:8px 0; color:#0f172a; font-weight:600;">${item.name}</td>
                                                            <td style="padding:8px 0; text-align:center; color:#475569;">${item.quantity}</td>
                                                            <td style="padding:8px 0; text-align:right; color:#64748b;">Rp ${Number(item.price).toLocaleString('id-ID')}</td>
                                                            <td style="padding:8px 0; text-align:right; color:#0f172a; font-weight:700;">Rp ${Number(item.subtotal).toLocaleString('id-ID')}</td>
                                                        </tr>
                                                    `;
            });
            itemsBody.innerHTML = itemsHtml;

            // Financials
            document.getElementById('pr_subtotal').innerText = 'Rp ' + Number(data.subtotal || 0).toLocaleString('id-ID');

            const shipRow = document.getElementById('pr_shipping_row');
            if (data.shipping_cost > 0) {
                document.getElementById('pr_shipping_cost').innerText = 'Rp ' + Number(data.shipping_cost).toLocaleString('id-ID');
                shipRow.style.display = 'flex';
            } else {
                shipRow.style.display = 'none';
            }

            const adminRow = document.getElementById('pr_admin_fee_row');
            const feeSum = (data.platform_fee || 0) + (data.admin_fee || 0);
            if (feeSum > 0) {
                document.getElementById('pr_admin_fee').innerText = 'Rp ' + Number(feeSum).toLocaleString('id-ID');
                adminRow.style.display = 'flex';
            } else {
                adminRow.style.display = 'none';
            }

            const discRow = document.getElementById('pr_discount_row');
            if (data.discount > 0) {
                document.getElementById('pr_discount').innerText = '- Rp ' + Number(data.discount).toLocaleString('id-ID');
                discRow.style.display = 'flex';
            } else {
                discRow.style.display = 'none';
            }

            document.getElementById('pr_grand_total').innerText = 'Rp ' + Number(data.grand_total || data.total || 0).toLocaleString('id-ID');

            // Status badge
            const statusBadge = document.getElementById('pr_status_badge');
            const statusVal = data.status || 'processing';
            statusBadge.innerText = (data.status_label || statusVal).toUpperCase();
            if (statusVal === 'completed') {
                statusBadge.style.cssText = 'display:inline-block; padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:800; background:#dcfce7; color:#166534; border:1px solid #bbf7d0;';
            } else if (statusVal === 'shipped' || statusVal === 'processing') {
                statusBadge.style.cssText = 'display:inline-block; padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:800; background:#e0e7ff; color:#3730a3; border:1px solid #c7d2fe;';
            } else {
                statusBadge.style.cssText = 'display:inline-block; padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:800; background:#f1f5f9; color:#475569; border:1px solid #e2e8f0;';
            }

            // Trigger Print
            window.print();
        }
    </script>

    <!-- Modal Order Detail & Manajemen Pesanan -->
    <div class="date-modal-overlay" id="orderDetailModal">
        <div class="date-modal" style="width:580px; max-width:95vw; border-radius:24px; padding:1.75rem;">
            <div
                style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.25rem; border-bottom:1px solid #f1f5f9; padding-bottom:0.85rem;">
                <div>
                    <h4 style="font-size:1.1rem; font-weight:800; color:#0f172a; margin:0;" id="od_title">Detail Pesanan
                    </h4>
                    <div style="font-size:0.75rem; color:#64748b; margin-top:2px;" id="od_date"></div>
                </div>
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <button type="button" id="od_btn_print_receipt" onclick="printReceipt(currentOrderData)"
                        style="display:none; background:#1eb349; color:#fff; border:none; padding:0.4rem 0.75rem; border-radius:8px; font-size:0.78rem; font-weight:700; cursor:pointer; align-items:center; gap:4px;"
                        title="Cetak / Download e-Receipt">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <polyline points="6 9 6 2 18 2 18 9" />
                            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                            <rect x="6" y="14" width="12" height="8" />
                        </svg>
                        Cetak e-Receipt
                    </button>
                    <button type="button" class="btn-cancel" onclick="closeOrderModal()"
                        style="padding:0.35rem 0.75rem; border-radius:8px;">✕</button>
                </div>
            </div>

            <div style="max-height:75vh; overflow-y:auto; padding-right:4px;">
                <!-- Customer Info -->
                <div
                    style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:14px; padding:1rem; margin-bottom:1rem;">
                    <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                        <div>
                            <div
                                style="font-size:0.72rem; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.5px;">
                                Data Pembeli</div>
                            <div style="font-size:0.95rem; font-weight:800; color:#0f172a; margin-top:2px;"
                                id="od_user_name"></div>
                            <div style="font-size:0.8rem; color:#475569; margin-top:1px;" id="od_user_contact"></div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Address (if available) -->
                <div id="od_address_box"
                    style="display:none; background:#fff; border:1px dashed #cbd5e1; border-radius:14px; padding:1rem; margin-bottom:1rem;">
                    <div
                        style="font-size:0.72rem; font-weight:800; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.4rem; display:flex; align-items:center; gap:4px;">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                            <circle cx="12" cy="10" r="3" />
                        </svg>
                        Alamat Pengiriman
                    </div>
                    <div id="od_address_content" style="font-size:0.82rem; color:#1e293b; line-height:1.5;"></div>
                </div>

                <!-- Order Notes / Catatan Pembeli (if available) -->
                <div id="od_notes_box"
                    style="display:none; background:#fffbeb; border:1.5px solid #fde68a; border-radius:14px; padding:1rem; margin-bottom:1rem;">
                    <div
                        style="font-size:0.72rem; font-weight:800; color:#d97706; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.35rem; display:flex; align-items:center; gap:5px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                            <line x1="16" y1="13" x2="8" y2="13" />
                            <line x1="16" y1="17" x2="8" y2="17" />
                        </svg>
                        Catatan Pesanan / Pembeli
                    </div>
                    <div id="od_notes_content" style="font-size:0.85rem; color:#78350f; font-weight:600; line-height:1.5;">
                    </div>
                </div>

                <!-- Bukti Screenshot Klaim Gratis (Multi-Sosmed Support) -->
                <div id="od_claim_proof_box"
                    style="display:none; background:#F0FDF4; border:1.5px solid #86EFAC; border-radius:14px; padding:1rem; margin-bottom:1rem;">
                    <div
                        style="font-size:0.72rem; font-weight:800; color:#15803D; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.75rem; display:flex; align-items:center; justify-content:space-between;">
                        <span style="display:flex; align-items:center; gap:5px;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="2" />
                                <circle cx="8.5" cy="8.5" r="1.5" />
                                <path d="M21 15l-5-5L5 21" />
                            </svg>
                            Bukti (<span id="od_claim_proof_count">0</span>)
                        </span>
                    </div>
                    <div id="od_claim_proofs_container" style="display:flex; flex-direction:column; gap:0.65rem;">
                        <!-- Dynamically filled by JS -->
                    </div>
                </div>

                <!-- Products List -->
                <div style="margin-bottom:1.25rem;">
                    <div
                        style="font-size:0.72rem; font-weight:800; color:#94a3b8; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:0.5rem;">
                        Rincian:</div>
                    <div id="od_items_list" style="border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;"></div>
                    <div
                        style="display:flex; justify-content:space-between; align-items:center; padding:0.75rem 1rem; background:#f8fafc; border-top:1px solid #e2e8f0; font-weight:800; font-size:0.9rem; color:#0f172a;">
                        <span>Total Pembayaran</span>
                        <span id="od_total_price" style="color:#1eb349;"></span>
                    </div>
                </div>

                <!-- Form Edit Status & Resi -->
                <form id="od_form" onsubmit="saveOrderData(event)">
                    <input type="hidden" id="od_order_id">
                    <input type="hidden" id="od_update_url">

                    <div
                        style="background:#fff; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.1rem; box-shadow:0 4px 14px rgba(0,0,0,0.03);">
                        <div id="od_management_title"
                            style="font-size:0.85rem; font-weight:800; color:#0f172a; margin-bottom:0.85rem; display:flex; align-items:center; gap:6px;">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Manajemen Status & Pengiriman
                        </div>

                        <div id="od_status_grid"
                            style="display:grid; grid-template-columns:1fr 1fr; gap:0.85rem; margin-bottom:0.85rem;">
                            <div>
                                <label
                                    style="display:block; font-size:0.75rem; font-weight:700; color:#475569; margin-bottom:0.3rem;">Status
                                    Pesanan</label>
                                <select id="od_input_status"
                                    style="width:100%; padding:0.55rem 0.75rem; border:1px solid #cbd5e1; border-radius:10px; font-size:0.82rem; font-weight:600; outline:none; font-family:'Montserrat',sans-serif;">
                                    <option value="pending">Menunggu Pembayaran</option>
                                    <option value="processing">Diproses / Dikemas</option>
                                    <option value="shipped">Dikirim (Dalam Pengiriman)</option>
                                    <option value="delivered">Selesai (Diterima)</option>
                                    <option value="cancelled">Dibatalkan</option>
                                </select>
                            </div>
                            <div id="od_shipping_fields_wrap">
                                <label
                                    style="display:block; font-size:0.75rem; font-weight:700; color:#475569; margin-bottom:0.3rem;">Ekspedisi
                                    / Kurir</label>
                                <input type="text" id="od_input_courier" placeholder="Misal: J&T, JNE, SiCepat, Express"
                                    style="width:100%; padding:0.55rem 0.75rem; border:1px solid #cbd5e1; border-radius:10px; font-size:0.82rem; outline:none; font-family:'Montserrat',sans-serif; margin-bottom:0.85rem;">
                                <label
                                    style="display:block; font-size:0.75rem; font-weight:700; color:#475569; margin-bottom:0.3rem;">Nomor
                                    Resi Pengiriman (AWB)</label>
                                <input type="text" id="od_input_resi"
                                    placeholder="Masukkan No Resi... (contoh: JY1241520391)"
                                    style="width:100%; padding:0.6rem 0.8rem; border:1.5px solid #94a3b8; border-radius:10px; font-size:0.85rem; font-weight:700; color:#0f172a; outline:none; font-family:monospace;">
                            </div>
                        </div>

                        <button type="submit" id="od_btn_save"
                            style="width:100%; padding:0.75rem; background:linear-gradient(135deg,#0f172a,#1e293b); color:#fff; border:none; border-radius:12px; font-size:0.85rem; font-weight:800; cursor:pointer; font-family:'Montserrat',sans-serif; transition:all 0.2s; box-shadow:0 4px 12px rgba(15,23,42,0.2); display:flex; align-items:center; justify-content:center; gap:6px;">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                                <polyline points="17 21 17 13 7 13 7 21" />
                                <polyline points="7 3 7 8 15 8" />
                            </svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @php
        $logoSetting = \App\Models\Setting::get('logo');
        $siteLogoUrl = $logoSetting ? Storage::url($logoSetting) : null;
    @endphp

    <!-- Printable Receipt Template Container (Clean White Dominant Header & Footer buyle.id) -->
    <div id="printableReceiptArea"
        style="background:#ffffff; color:#0f172a; border:1px solid #e2e8f0; border-radius:16px; padding:24px; font-family:'Montserrat', sans-serif;">
        <!-- Receipt Header with buyle.id Logo -->
        <div style="text-align:center; padding-bottom:16px; border-bottom:2px dashed #e2e8f0; margin-bottom:16px;">
            @if($siteLogoUrl)
                <img src="{{ asset($siteLogoUrl) }}" alt="buyle.id"
                    style="max-height:48px; width:auto; margin-bottom:6px; display:inline-block;">
            @else
                <div style="font-weight:900; font-size:1.6rem; color:#0f172a; letter-spacing:-0.5px; margin-bottom:4px;">
                    buyle<span style="color:#1eb349;">.id</span>
                </div>
            @endif
            <div style="font-size:0.75rem; color:#64748b; font-weight:600; text-transform:uppercase; letter-spacing:1px;"
                id="pr_seller_name">
                {{ auth()->user()->name ?? 'Kreator buyle.id' }}
            </div>
            <div style="font-size:1.1rem; font-weight:800; color:#0f172a; margin-top:8px;">E-RECEIPT PENJUALAN</div>
            <div style="font-size:0.8rem; font-weight:700; color:#1eb349; margin-top:2px;" id="pr_order_number">#BYL-0000
            </div>
            <div style="font-size:0.72rem; color:#94a3b8; margin-top:2px;" id="pr_order_date">15 Sep 2026 00:00</div>
        </div>

        <!-- Order Metadata / Buyer Info -->
        <div
            style="margin-bottom:16px; font-size:0.8rem; line-height:1.6; border-bottom:1px solid #f1f5f9; padding-bottom:14px;">
            <div style="display:flex; justify-content:space-between;">
                <span style="color:#64748b;">Pembeli:</span>
                <strong style="color:#0f172a;" id="pr_customer_name">-</strong>
            </div>
            <div style="display:flex; justify-content:space-between;" id="pr_phone_row">
                <span style="color:#64748b;">No. HP / WA:</span>
                <span style="color:#0f172a; font-weight:600;" id="pr_customer_phone">-</span>
            </div>
            <div style="display:flex; justify-content:space-between;" id="pr_email_row">
                <span style="color:#64748b;">Email:</span>
                <span style="color:#0f172a;" id="pr_customer_email">-</span>
            </div>
            <div style="margin-top:8px; background:#f8fafc; padding:8px 10px; border-radius:8px; border:1px solid #e2e8f0; font-size:0.75rem;"
                id="pr_fulfillment_box">
                <div style="font-weight:700; color:#475569; margin-bottom:2px;" id="pr_fulfillment_title">Tipe Layanan /
                    Pengiriman:</div>
                <div style="color:#0f172a;" id="pr_fulfillment_detail">-</div>
            </div>
        </div>

        <!-- Itemized List Table -->
        <div style="margin-bottom:16px;">
            <table style="width:100%; border-collapse:collapse; font-size:0.8rem;">
                <thead>
                    <tr style="border-bottom:1.5px solid #0f172a; text-align:left; color:#475569;">
                        <th style="padding:6px 0; font-weight:700;">Item / Produk</th>
                        <th style="padding:6px 0; text-align:center; font-weight:700;">Qty</th>
                        <th style="padding:6px 0; text-align:right; font-weight:700;">Harga</th>
                        <th style="padding:6px 0; text-align:right; font-weight:700;">Total</th>
                    </tr>
                </thead>
                <tbody id="pr_items_body">
                    <!-- Dynamically populated -->
                </tbody>
            </table>
        </div>

        <!-- Financial Summary Breakdown -->
        <div
            style="border-top:1.5px solid #0f172a; padding-top:12px; margin-bottom:20px; font-size:0.82rem; line-height:1.8;">
            <div style="display:flex; justify-content:space-between;">
                <span style="color:#64748b;">Subtotal Produk:</span>
                <span style="font-weight:600; color:#0f172a;" id="pr_subtotal">Rp 0</span>
            </div>
            <div style="display:flex; justify-content:space-between;" id="pr_shipping_row">
                <span style="color:#64748b;">Ongkos Kirim:</span>
                <span style="font-weight:600; color:#0f172a;" id="pr_shipping_cost">Rp 0</span>
            </div>
            <div style="display:flex; justify-content:space-between;" id="pr_admin_fee_row">
                <span style="color:#64748b;">Biaya Layanan / Penanganan:</span>
                <span style="font-weight:600; color:#0f172a;" id="pr_admin_fee">Rp 0</span>
            </div>
            <div style="display:flex; justify-content:space-between; color:#dc2626;" id="pr_discount_row">
                <span>Diskon:</span>
                <span style="font-weight:600;" id="pr_discount">- Rp 0</span>
            </div>
            <div
                style="display:flex; justify-content:space-between; border-top:2px solid #0f172a; padding-top:8px; margin-top:6px; font-size:1rem; font-weight:800; color:#0f172a;">
                <span>TOTAL BAYAR:</span>
                <span style="color:#1eb349;" id="pr_grand_total">Rp 0</span>
            </div>
            <div style="margin-top:10px; text-align:center;">
                <span id="pr_status_badge"
                    style="display:inline-block; padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:800; background:#dcfce7; color:#166534; border:1px solid #bbf7d0;">
                    LUNAS
                </span>
            </div>
        </div>

        <!-- Footer buyle.id Branding -->
        <div
            style="text-align:center; border-top:2px dashed #e2e8f0; padding-top:16px; font-size:0.72rem; color:#64748b; line-height:1.5;">
            <div style="font-weight:700; color:#0f172a; margin-bottom:2px;">Terima kasih atas pesanan Anda!</div>
            <div>Bukti transaksi resmi yang diterbitkan via <strong style="color:#1eb349;">buyle.id</strong></div>
            <div style="font-size:0.68rem; color:#94a3b8; margin-top:4px;">https://buyle.id • Digital Creator Center</div>
        </div>
    </div>

    {{-- TIER PREVIEW MODAL --}}
    <div id="tierModalOverlay" class="tier-modal-overlay" onclick="closeTierModal(event)">
        <div class="tier-modal-card" onclick="event.stopPropagation()">
            <div class="tier-modal-head">
                <h3 class="tier-modal-title">🏆 6 Tingkat Kasta Achievement Card</h3>
                <button type="button" class="tier-modal-close" onclick="closeTierModal()">&times;</button>
            </div>
            <p style="font-size:0.8rem; color:#64748b; margin-bottom:1.25rem; line-height:1.5;">
                Tingkatkan omzet penjualan buyle.id Anda untuk membuka tampilan kartu digital bernilai tinggi dengan
                finishing material eksklusif ala luxury priority banking.
            </p>

            <div class="tier-grid-preview">
                {{-- Tier 1 --}}
                <div class="tier-item-box"
                    style="background: linear-gradient(135deg, #f1f5f9, #cbd5e1); color:#0f172a; border-color:#cbd5e1;">
                    <div class="tier-item-name">1. PERINTIS (Rp 1 Juta+)</div>
                    <div class="tier-item-target">Matte Silver / Brushed Steel Card</div>
                    <div class="tier-item-desc">Tampilan bersih industrial steel, menandakan langkah awal fondasi bisnis
                        yang kokoh.</div>
                </div>

                {{-- Tier 2 --}}
                <div class="tier-item-box"
                    style="background: linear-gradient(135deg, #334155, #0f172a); color:#ffffff; border-color:#475569;">
                    <div class="tier-item-name">2. PEJUANG / HUSTLER (Rp 10 Juta+)</div>
                    <div class="tier-item-target">Titanium Gray Metallic Card</div>
                    <div class="tier-item-desc">Titanium gray dengan garis metalik, menyimbolkan tempaan awal bisnis yang
                        berputar kencang.</div>
                </div>

                {{-- Tier 3 --}}
                <div class="tier-item-box"
                    style="background: linear-gradient(135deg, #f5d0c5, #d49b85); color:#3b1609; border-color:#e6b8a2;">
                    <div class="tier-item-name">3. PENGUSAHA MUDA (Rp 50 Juta+)</div>
                    <div class="tier-item-target">Rose Gold / Champagne Gold Card</div>
                    <div class="tier-item-desc">Estetika hangat champagne gold minimalist yang elegan dan berkelas.</div>
                </div>

                {{-- Tier 4 --}}
                <div class="tier-item-box"
                    style="background: linear-gradient(135deg, #064e3b, #022c22); color:#ffffff; border-color:#047857;">
                    <div class="tier-item-name">4. EKSEKUTIF MUDA (Rp 100 Juta+)</div>
                    <div class="tier-item-target">Deep Emerald Platinum Card</div>
                    <div class="tier-item-desc">Emerald green & platinum dengan chip hologram, menggambarkan pertumbuhan
                        korporat matang.</div>
                </div>

                {{-- Tier 5 --}}
                <div class="tier-item-box"
                    style="background: linear-gradient(135deg, #111827, #030712); color:#f8fafc; border-color:#334155;">
                    <div class="tier-item-name">5. EKSEKUTIF SENIOR (Rp 200 Juta+)</div>
                    <div class="tier-item-target">Obsidian Matte Black Silver Engraved</div>
                    <div class="tier-item-desc">Warna gelap obsidian misterius ala kartu prioritas perbankan papan atas
                        dengan ukiran perak.</div>
                </div>

                {{-- Tier 6 --}}
                <div class="tier-item-box" style="background:#080808; color:#ffffff; border-color:#3f3f46;">
                    <div class="tier-item-name">6. FINANCIAL FREEDOM (Rp 500 Juta+)</div>
                    <div class="tier-item-target">Solid Carbon Fiber Ultra-Card</div>
                    <div class="tier-item-desc">Pure Carbon Fiber & laser platinum matte, memancarkan prestise mutlak ala
                        Amex Centurion.</div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openTierModal() {
            const m = document.getElementById('tierModalOverlay');
            if (m) m.classList.add('show');
        }
        function closeTierModal(e) {
            if (!e || e.target.id === 'tierModalOverlay' || e.target.classList.contains('tier-modal-close')) {
                const m = document.getElementById('tierModalOverlay');
                if (m) m.classList.remove('show');
            }
        }

        // ── Smooth Eye Toggle for Sales Nominal ──
        function toggleSalesVisibility() {
            const amtEl = document.getElementById('lcAmountText');
            const eyeOpen = document.getElementById('eyeIconOpen');
            const eyeClosed = document.getElementById('eyeIconClosed');
            if (!amtEl) return;

            const isHidden = amtEl.classList.contains('hidden-mask');
            const fullAmount = amtEl.getAttribute('data-amount');

            amtEl.style.opacity = '0';
            amtEl.style.transform = 'translateY(-2px)';

            setTimeout(function () {
                if (isHidden) {
                    amtEl.innerText = fullAmount;
                    amtEl.classList.remove('hidden-mask');
                    if (eyeOpen) eyeOpen.style.display = 'block';
                    if (eyeClosed) eyeClosed.style.display = 'none';
                    localStorage.setItem('buyle_sales_hidden', 'false');
                } else {
                    amtEl.innerText = 'Rp ••••••••';
                    amtEl.classList.add('hidden-mask');
                    if (eyeOpen) eyeOpen.style.display = 'none';
                    if (eyeClosed) eyeClosed.style.display = 'block';
                    localStorage.setItem('buyle_sales_hidden', 'true');
                }
                amtEl.style.opacity = '1';
                amtEl.style.transform = 'translateY(0)';
            }, 150);
        }

        // ── Safe & Non-blocking Anti-Tamper Text Guard ──
        document.addEventListener('DOMContentLoaded', function () {
            if (localStorage.getItem('buyle_sales_hidden') === 'true') {
                const amtEl = document.getElementById('lcAmountText');
                const eyeOpen = document.getElementById('eyeIconOpen');
                const eyeClosed = document.getElementById('eyeIconClosed');
                if (amtEl) {
                    amtEl.innerText = 'Rp ••••••••';
                    amtEl.classList.add('hidden-mask');
                    if (eyeOpen) eyeOpen.style.display = 'none';
                    if (eyeClosed) eyeClosed.style.display = 'block';
                }
            }

            // Verify and restore text if modified via Inspect Element
            setInterval(function () {
                const amtEl = document.getElementById('lcAmountText');
                if (!amtEl) return;
                const isHidden = amtEl.classList.contains('hidden-mask');
                const validAmount = amtEl.getAttribute('data-amount');
                const expected = isHidden ? 'Rp ••••••••' : validAmount;

                if (amtEl.innerText.trim() !== expected) {
                    amtEl.innerText = expected;
                }
            }, 1000);
        });
    </script>
@endsection