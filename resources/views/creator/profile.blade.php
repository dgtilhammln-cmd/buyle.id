@extends('creator.layout')

@section('title', 'Profil Creator')
@section('page_title', 'Profil Creator')
@section('page_subtitle', 'Kelola identitas, media sosial, lokasi, dan metadata SEO Anda.')

@section('styles')
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/bold/style.css" />
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/@phosphor-icons/web@2.1.1/src/regular/style.css" />
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <style>
        /* ════════════════════════════════════════
                                                                                                                                                                                           Mobile Header – Profil & Toko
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

        /* ── Page Header ─────────────────────────────────────────── */
        .pg-header {
            margin-bottom: 1.75rem;
        }

        .pg-title {
            font-size: 1.6rem;
            font-weight: 500;
            color: #0f172a;
            margin: 0 0 0.2rem;
        }

        .pg-sub {
            font-size: 0.82rem;
            color: #64748b;
            margin: 0;
            font-weight: 400;
        }

        /* ── Alert ───────────────────────────────────────────────── */
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: 0.85rem 1.25rem;
            font-size: 0.82rem;
            font-weight: 600;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ── Tab System ──────────────────────────────────────────── */
        .tab-nav {
            display: flex;
            gap: 0.25rem;
            background: #fff;
            padding: 0.35rem;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            overflow-x: auto;
        }

        .tab-btn {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.1rem;
            border: none;
            border-radius: 10px;
            background: transparent;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .tab-btn:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            color: #fff;
            box-shadow: 0 2px 10px rgba(30, 179, 73, 0.25);
        }

        .tab-pane {
            display: none;
        }

        .tab-pane.active {
            display: block;
        }

        /* ── Card ────────────────────────────────────────────────── */
        .prof-card {
            background: #fff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            margin-bottom: 1.25rem;
        }

        .prof-card-head {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.9rem 1.5rem;
            border-bottom: 1px solid #f1f5f9;
            background: #fafbfa;
            font-size: 0.72rem;
            font-weight: 500;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .prof-card-head svg {
            color: #1eb349;
        }

        .prof-card-body {
            padding: 1.5rem;
        }

        /* ── Form Elements ───────────────────────────────────────── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.1rem;
        }

        .form-grid.cols-3 {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            color: #475569;
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .form-input {
            height: 38px;
            padding: 0 0.8rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 9px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.76rem;
            font-weight: 400;
            color: #1a1a1a;
            background: #f8fafc;
            outline: none;
            transition: all 0.2s;
            width: 100%;
            box-sizing: border-box;
        }

        .form-input::placeholder,
        input::placeholder,
        textarea::placeholder {
            font-size: 0.72rem !important;
            color: #94a3b8 !important;
            font-weight: 400 !important;
        }

        .form-input:focus {
            border-color: #1eb349;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.1);
        }

        textarea.form-input {
            height: auto;
            padding: 0.75rem 0.9rem;
            resize: vertical;
            min-height: 90px;
        }

        select.form-input {
            cursor: pointer;
        }

        .form-hint {
            font-size: 0.7rem;
            color: #94a3b8;
        }

        .form-error {
            font-size: 0.7rem;
            color: #ef4444;
        }

        /* ── Social Input ────────────────────────────────────────── */
        .social-wrap {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            overflow: hidden;
            transition: all 0.2s;
        }

        .social-wrap:focus-within {
            border-color: #1eb349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.1);
            background: #fff;
        }

        .social-prefix {
            padding: 0 0.7rem;
            font-size: 0.75rem;
            color: #94a3b8;
            background: #f1f5f9;
            border-right: 1px solid #e2e8f0;
            height: 38px;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .social-field {
            border: none !important;
            background: transparent !important;
            height: 38px !important;
            padding: 0 0.75rem !important;
            flex: 1;
            outline: none;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.82rem;
            box-shadow: none !important;
            min-width: 0;
        }

        /* ── Slug Input ──────────────────────────────────────────── */
        .slug-wrap {
            display: flex;
            align-items: center;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            background: #f8fafc;
            overflow: hidden;
            transition: all 0.2s;
        }

        .slug-wrap:focus-within {
            border-color: #1eb349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.1);
        }

        .slug-prefix {
            padding: 0 0.75rem;
            font-size: 0.78rem;
            color: #94a3b8;
            background: #f1f5f9;
            border-right: 1px solid #e2e8f0;
            height: 38px;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .slug-input {
            border: none !important;
            background: transparent !important;
            height: 38px !important;
            padding: 0 0.75rem !important;
            flex: 1;
            outline: none;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.82rem;
        }

        /* ── Avatar & Banner ─────────────────────────────────────── */
        .avatar-section {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 1.25rem;
            background: #f8fafc;
            border-radius: 14px;
            border: 1px solid #e2e8f0;
            margin-bottom: 1.25rem;
        }

        .avatar-img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #e2e8f0;
            flex-shrink: 0;
        }

        .avatar-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            font-weight: 600;
            color: #fff;
            flex-shrink: 0;
        }

        .avatar-info {
            flex: 1;
        }

        .avatar-info h4 {
            font-size: 0.9rem;
            font-weight: 500;
            color: #0f172a;
            margin: 0 0 0.2rem;
        }

        .avatar-info p {
            font-size: 0.75rem;
            color: #64748b;
            margin: 0 0 0.75rem;
        }

        .banner-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .banner-slot {
            border: 1.5px dashed #cbd5e1;
            padding: 1rem;
            border-radius: 12px;
            background: #f8fafc;
            transition: border-color 0.2s;
        }

        .banner-slot:hover {
            border-color: #1eb349;
        }

        .banner-label {
            font-size: 0.78rem;
            font-weight: 500;
            color: #475569;
            margin-bottom: 0.5rem;
        }

        .banner-preview {
            width: 100%;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        /* ── SEO Preview ─────────────────────────────────────────── */
        .seo-preview {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1rem 1.25rem;
            margin-top: 1rem;
            font-family: sans-serif;
        }

        .seo-preview-url {
            font-size: 0.8rem;
            color: #006621;
            margin-bottom: 0.2rem;
        }

        .seo-preview-title {
            font-size: 1rem;
            color: #1a0dab;
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .seo-preview-desc {
            font-size: 0.82rem;
            color: #545454;
            line-height: 1.4;
        }

        /* ── Submit Bar ──────────────────────────────────────────── */
        .submit-bar {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 1rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.04);
            margin-top: 0.5rem;
        }

        .submit-bar-info {
            font-size: 0.78rem;
            color: #94a3b8;
        }

        .btn-save {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.65rem 1.5rem;
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            box-shadow: 0 2px 10px rgba(30, 179, 73, 0.3);
            transition: all 0.2s;
        }

        .btn-save:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 16px rgba(30, 179, 73, 0.4);
        }

        .btn-save:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .spinner {
            display: inline-block;
            width: 14px;
            height: 14px;
            border: 2px solid rgba(255, 255, 255, 0.4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }

        /* ── Responsive ──────────────────────────────────────────── */
        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-grid.cols-3 {
                grid-template-columns: 1fr 1fr;
            }

            .banner-grid {
                grid-template-columns: 1fr;
            }

            .avatar-section {
                flex-direction: column;
                text-align: center;
            }

            .tab-nav {
                display: flex;
                gap: 0.35rem;
                padding: 0.35rem;
                background: #ffffff;
                border-radius: 14px;
                border: 1px solid #e2e8f0;
                overflow-x: auto;
                scrollbar-width: none;
                -webkit-overflow-scrolling: touch;
            }

            .tab-nav::-webkit-scrollbar {
                display: none;
            }

            .tab-btn {
                padding: 0.45rem 0.75rem;
                font-size: 0.75rem;
                gap: 0.35rem;
                border-radius: 10px;
                flex-shrink: 0;
                white-space: nowrap;
            }

            .tab-btn span.tab-label {
                display: inline-block !important;
                font-size: 0.75rem;
                font-weight: 600;
            }

            .submit-bar {
                display: none;
            }
        }

        /* Floating Save Button di pojok kanan diatas bottom navbar (Mobile Minimalist) */
        .floating-save-btn {
            position: fixed;
            right: 18px;
            bottom: 84px;
            z-index: 990;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.65rem 1.15rem;
            background: linear-gradient(135deg, #1eb349 0%, #16a34a 100%);
            color: #ffffff;
            border: none;
            border-radius: 999px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            box-shadow: 0 6px 20px rgba(30, 179, 73, 0.42), 0 2px 6px rgba(0, 0, 0, 0.08);
            cursor: pointer;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }

        .floating-save-btn:active {
            transform: scale(0.95);
        }

        @media (min-width: 1025px) {
            .floating-save-btn {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .form-grid.cols-3 {
                grid-template-columns: 1fr;
            }

            .pg-title {
                font-size: 1.3rem;
            }
        }

        .switch-box {
            position: relative;
            display: inline-block;
            width: 50px;
            height: 26px;
            flex-shrink: 0;
        }

        .switch-box input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .switch-slider {
            position: absolute;
            cursor: pointer;
            inset: 0;
            background-color: #cbd5e1;
            transition: .3s;
            border-radius: 34px;
        }

        .switch-slider:before {
            position: absolute;
            content: "";
            height: 18px;
            width: 18px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        .switch-box input:checked+.switch-slider {
            background-color: #1eb349;
        }

        .switch-box input:checked+.switch-slider:before {
            transform: translateX(24px);
        }

        /* ── Searchable Role Selector ── */
        .role-searchable-wrap {
            position: relative;
            width: 100%;
        }

        .role-selected-trigger {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.65rem 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.02);
        }

        .role-selected-trigger:hover,
        .role-selected-trigger.active {
            border-color: #1eb349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
        }

        .role-trigger-left {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            min-width: 0;
            flex: 1;
        }

        .role-trigger-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #f0fdf4;
            color: #16a34a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .role-trigger-text {
            font-size: 0.85rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .role-trigger-sub {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 500;
        }

        .role-dropdown-menu {
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.12);
            z-index: 9999;
            padding: 0.75rem;
            display: none;
        }

        .role-search-box {
            position: relative;
            margin-bottom: 0.65rem;
        }

        .role-search-input {
            width: 100%;
            height: 38px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            padding: 0 0.75rem 0 2.2rem;
            font-size: 0.82rem;
            color: #0f172a;
            outline: none;
            font-family: 'Montserrat', sans-serif;
            box-sizing: border-box;
        }

        .role-search-input:focus {
            border-color: #1eb349;
            background: #ffffff;
        }

        .role-search-icon {
            position: absolute;
            left: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            pointer-events: none;
        }

        .role-options-list {
            max-height: 250px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding-right: 2px;
            scrollbar-width: thin;
        }

        .role-option-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.55rem 0.75rem;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .role-option-item:hover {
            background: #f1f5f9;
        }

        .role-option-item.selected {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .role-option-item.selected .role-option-name {
            color: #166534;
        }

        .role-option-name {
            font-size: 0.82rem;
            font-weight: 700;
            color: #0f172a;
        }

        .role-option-desc {
            font-size: 0.7rem;
            color: #64748b;
            font-weight: 500;
        }
    </style>
@endsection

@section('content')

    {{-- ════ Mobile Header (100% sama persis Kelola Produk, aman Notch & Dynamic Island) ════ --}}
    <div class="cr-mob-page-header">
        {{-- Kiri: Back button (line + polyline persis sama) --}}
        <button type="button" class="prod-mobile-btn" onclick="handleProfileMobileBack()" title="Kembali">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
        </button>
        {{-- Tengah: Judul --}}
        <h2 class="prod-mobile-title">Profil Creator</h2>
        {{-- Kanan: Bell notif (sama persis) --}}
        <button type="button" class="prod-mobile-btn" onclick="window.location.href='{{ route('creator.app.index') }}'"
            title="Notifikasi">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
            </svg>
        </button>
    </div>
    <script>
        function handleProfileMobileBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = "{{ route('creator.app.index') }}";
            }
        }
    </script>

    <form action="{{ route('creator.profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm" novalidate>
        @csrf
        @method('PUT')

        {{-- ── Tab Navigation ───────────────────────────────────────────── --}}
        <div class="tab-nav">
            <button type="button" class="tab-btn active" data-tab="tab-identity">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                </svg>
                <span class="tab-label">Creator</span>
            </button>
            <button type="button" class="tab-btn" data-tab="tab-media">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="18" rx="2" />
                    <circle cx="8.5" cy="8.5" r="1.5" />
                    <polyline points="21 15 16 10 5 21" />
                </svg>
                <span class="tab-label">Media</span>
            </button>
            <button type="button" class="tab-btn" data-tab="tab-social">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                </svg>
                <span class="tab-label">Medsos</span>
            </button>
            <button type="button" class="tab-btn" data-tab="tab-location">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                    <circle cx="12" cy="10" r="3" />
                </svg>
                <span class="tab-label">Lokasi</span>
            </button>
            <button type="button" class="tab-btn" data-tab="tab-seo">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8" />
                    <line x1="21" y1="21" x2="16.65" y2="16.65" />
                </svg>
                <span class="tab-label">SEO</span>
            </button>
        </div>

        {{-- ══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 1: IDENTITAS TOKO --}}
        {{-- ══════════════════════════════════════════════════════════════ --}}
        <div class="tab-pane active" id="tab-identity">
            <div class="prof-card">
                <div class="prof-card-head">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                        <polyline points="9 22 9 12 15 12 15 22" />
                    </svg>
                    Informasi Profil
                </div>
                <div class="prof-card-body">
                    <div class="form-grid">
                        <div class="form-group full">
                            <label class="form-label">Nama Creator / Perusahaan <span style="color:#ef4444">*</span></label>
                            <input type="text" name="store_name" value="{{ old('store_name', $profile->store_name) }}"
                                class="form-input" placeholder="Misal: HVM Digital Studio" required>
                            @error('store_name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        {{-- Nama Pemilik Sesuai Kartu Identitas --}}
                        <div class="form-group full">
                            <label class="form-label">Nama Pemilik (Sesuai Kartu Identitas) <span
                                    style="color:#ef4444">*</span></label>
                            <input type="text" name="owner_name" value="{{ old('owner_name', $profile->owner_name ?? '') }}"
                                class="form-input" placeholder="Nama lengkap sesuai KTP / Paspor" required>
                            <span class="form-hint">Digunakan untuk verifikasi identitas resmi, penarikan saldo, dan
                                legalitas akun.</span>
                            @error('owner_name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        {{-- Usia & Status Pekerjaan (Grid 2 Kolom) --}}
                        <div class="form-group full" style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.85rem;">
                            <div>
                                <label class="form-label">Usia (Tahun) <span style="color:#ef4444">*</span></label>
                                <input type="number" name="age" value="{{ old('age', $profile->age ?? '') }}"
                                    class="form-input" placeholder="Contoh: 24" min="10" max="100" required>
                                @error('age')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                            <div>
                                <label class="form-label">Profesi <span style="color:#ef4444">*</span></label>
                                @php
                                    $statuses = [
                                        'Pelajar / Mahasiswa' => 'Pelajar / Mahasiswa',
                                        'Pekerja / Karyawan' => 'Pekerja / Karyawan',
                                        'Freelancer / Pekerja Lepas' => 'Freelancer / Pekerja Lepas',
                                        'Wirausaha / Pebisnis' => 'Wirausaha / Pebisnis',
                                        'Profesional / Praktisi' => 'Profesional / Praktisi',
                                        'Lainnya' => 'Lainnya / Belum Bekerja',
                                    ];
                                    $selectedStatus = old('occupation_status', $profile->occupation_status ?? '');
                                @endphp
                                <select name="occupation_status" class="form-input" required>
                                    <option value="" disabled {{ empty($selectedStatus) ? 'selected' : '' }}>— Pilih Status
                                        —</option>
                                    @foreach($statuses as $stKey => $stLabel)
                                        <option value="{{ $stKey }}" {{ $selectedStatus === $stKey ? 'selected' : '' }}>
                                            {{ $stLabel }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('occupation_status')<span class="form-error">{{ $message }}</span>@enderror
                            </div>
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Username &amp; Slug URL <span style="color:#ef4444">*</span></label>
                            <div class="slug-wrap"
                                style="{{ !$user->canChangeUsername() ? 'background:#F1F5F9; opacity:0.85;' : '' }}">
                                <span class="slug-prefix">buyle.id/</span>
                                <input type="text" name="username" class="slug-input"
                                    value="{{ old('username', $profile->store_slug ?: $user->username) }}"
                                    placeholder="username-anda" maxlength="30" {{ !$user->canChangeUsername() ? 'readonly' : '' }}
                                    style="{{ !$user->canChangeUsername() ? 'cursor:not-allowed; color:#64748B;' : '' }}">
                            </div>
                            <input type="hidden" name="store_slug" value="{{ $profile->store_slug ?: $user->username }}">

                            @if(!$user->canChangeUsername())
                                <div
                                    style="margin-top:0.35rem; display:flex; align-items:center; gap:0.4rem; font-size:0.75rem; color:#B45309; background:#FEF3C7; padding:0.35rem 0.65rem; border-radius:8px;">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                    </svg>
                                    <span>Username terkunci (aturan platform: hanya boleh diganti 1x dalam 30 hari). Bisa
                                        diganti kembali pada <strong>{{ $user->nextUsernameChangeDate() }}</strong>
                                        ({{ $user->daysUntilUsernameChange() }} hari lagi).</span>
                                </div>
                            @else
                                <span class="form-hint">Slug URL Digital Store dan Web otomatis mengikuti username ini.
                                    <strong>Catatan: Hanya boleh diganti 1x dalam 1 bulan.</strong></span>
                            @endif
                            @error('username')<span class="form-error">{{ $message }}</span>@enderror
                            @error('store_slug')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        @if(!empty($profile->custom_domain))
                            <div class="form-group full">
                                <label class="form-label">Custom Domain / Bio Page</label>
                                <div
                                    style="background:#F0FDF4; border:1px solid #BBF7D0; border-radius:10px; padding:0.75rem 1rem; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.5rem;">
                                    <div style="display:flex; align-items:center; gap:0.5rem;">
                                        <span
                                            style="background:#166534; color:#fff; font-size:0.7rem; font-weight: 500; padding:0.2rem 0.5rem; border-radius:6px;">ACTIVE
                                            DOMAIN</span>
                                        <strong
                                            style="color:#166534; font-size:0.875rem;">https://{{ $profile->custom_domain }}</strong>
                                    </div>
                                    <span style="font-size:0.75rem; color:#15803D;">Pengaturan & pemetaan domain dikelola oleh
                                        Admin Platform.</span>
                                </div>
                            </div>
                        @endif

                        {{-- TIPE / PERAN CREATOR (SEARCHABLE & SINKRON DENGAN ONBOARDING) --}}
                        <div class="form-group full">
                            <label class="form-label">Tipe / Peran Creator <span style="color:#ef4444">*</span></label>
                            @php
                                $creatorRoles = [
                                    'event_organizer' => [
                                        'name' => 'Event Organizer / Promotor',
                                        'desc' => 'Konser, Festival, Acara, Seminar & Pengelola Tiket',
                                        'icon' => 'ph-ticket',
                                    ],
                                    'vendor' => [
                                        'name' => 'Vendor Acara & Perlengkapan',
                                        'desc' => 'Vendor Sound, Panggung, Percetakan, Souvenir & Supplier',
                                        'icon' => 'ph-storefront',
                                    ],
                                    'wedding_organizer' => [
                                        'name' => 'Wedding Organizer & Planner',
                                        'desc' => 'Perencana Pernikahan, MUA, Dekorasi & Undangan Digital',
                                        'icon' => 'ph-heart',
                                    ],
                                    'creator_digital' => [
                                        'name' => 'Produk Digital & Template',
                                        'desc' => 'E-book, Template Notion/Canva, Preset, Software & Aset Digital',
                                        'icon' => 'ph-file-code',
                                    ],
                                    'content_creator' => [
                                        'name' => 'Content Creator & Influencer',
                                        'desc' => 'Kreator Video, YouTuber, TikToker, Podcaster & Bio Link',
                                        'icon' => 'ph-video-camera',
                                    ],
                                    'musisi_artis' => [
                                        'name' => 'Musisi, Band & Artis',
                                        'desc' => 'Musisi, Band Musik, Penyanyi, DJ, Audio Producer & Lagu',
                                        'icon' => 'ph-music-notes',
                                    ],
                                    'fotografer_videografer' => [
                                        'name' => 'Fotografer & Videografer',
                                        'desc' => 'Jasa Dokumentasi Foto, Video Shooting, Studio & Editing',
                                        'icon' => 'ph-camera',
                                    ],
                                    'jasa_digital' => [
                                        'name' => 'Jasa & Freelance Kreatif',
                                        'desc' => 'Desainer Grafis, UI/UX, Video Editor, Copywriter & Translator',
                                        'icon' => 'ph-briefcase',
                                    ],
                                    'developer_software' => [
                                        'name' => 'Software & Web Developer',
                                        'desc' => 'Programmer, Web Developer, Pembuat Aplikasi & IT Consultant',
                                        'icon' => 'ph-code',
                                    ],
                                    'penulis_edukator' => [
                                        'name' => 'Penulis, Edukator & Mentor',
                                        'desc' => 'Penulis Buku, Pengajar Kursus Online, Guru, Dosen & Coach',
                                        'icon' => 'ph-graduation-cap',
                                    ],
                                    'fnb_resto' => [
                                        'name' => 'F&B, Kafe & Restoran',
                                        'desc' => 'Resto, Kafe, Katering, Kasir POS & Menu Pesanan Digital',
                                        'icon' => 'ph-fork-knife',
                                    ],
                                    'umkm_brand' => [
                                        'name' => 'UMKM & Brand Owner',
                                        'desc' => 'Pemilik Brand Fisik, Fashion, Retail, Merchandise & Kerajinan',
                                        'icon' => 'ph-tag',
                                    ],
                                    'agency_studio' => [
                                        'name' => 'Agensi & Studio Kreatif',
                                        'desc' => 'Creative Agency, Production House, Digital Agency & Advertising',
                                        'icon' => 'ph-buildings',
                                    ],
                                    'media_partner' => [
                                        'name' => 'Media Partner & Publikasi',
                                        'desc' => 'Media Info Kota, Portal Berita, Radio & Media Publikasi Event',
                                        'icon' => 'ph-broadcast',
                                    ],
                                    'komunitas_organisasi' => [
                                        'name' => 'Komunitas & Organisasi',
                                        'desc' => 'Komunitas Kreatif, Hobi, Komunitas Musik, Fans Club & Yayasan',
                                        'icon' => 'ph-users-three',
                                    ],
                                    'affiliate_marketer' => [
                                        'name' => 'Affiliate Marketer',
                                        'desc' => 'Affiliator Digital, Reviewer Produk & Digital Marketer',
                                        'icon' => 'ph-chart-line-up',
                                    ],
                                    'b2b_corporate' => [
                                        'name' => 'B2B & Korporasi',
                                        'desc' => 'Perusahaan, Distributor, Grosir & Penyedia Solusi Bisnis',
                                        'icon' => 'ph-cube',
                                    ],
                                    'lainnya' => [
                                        'name' => 'Lainnya / Umum',
                                        'desc' => 'Kreator atau Model Bisnis Lainnya',
                                        'icon' => 'ph-sparkle',
                                    ],
                                ];

                                $selectedRoleKey = old('creator_type', $profile->creator_type ?: ($user->business_persona ?? ''));
                                if (!isset($creatorRoles[$selectedRoleKey])) {
                                    foreach ($creatorRoles as $k => $info) {
                                        if (strcasecmp($selectedRoleKey, $info['name']) === 0 || strcasecmp($selectedRoleKey, $k) === 0) {
                                            $selectedRoleKey = $k;
                                            break;
                                        }
                                    }
                                }
                                $currentRole = $creatorRoles[$selectedRoleKey] ?? null;
                            @endphp

                            {{-- Hidden Input yang disubmit --}}
                            <input type="hidden" name="creator_type" id="creatorTypeInput" value="{{ $selectedRoleKey }}"
                                required>

                            {{-- Searchable Dropdown Trigger & Panel --}}
                            <div class="role-searchable-wrap" id="roleSearchableWrap">
                                <div class="role-selected-trigger" id="roleTriggerBtn" onclick="toggleRoleDropdown(event)">
                                    <div class="role-trigger-left">
                                        <div class="role-trigger-icon" id="roleTriggerIcon">
                                            <i class="ph-bold {{ $currentRole['icon'] ?? 'ph-user' }}"></i>
                                        </div>
                                        <div style="min-width: 0;">
                                            <div class="role-trigger-text" id="roleTriggerTitle">
                                                {{ $currentRole['name'] ?? '— Pilih Tipe / Peran Creator —' }}
                                            </div>
                                            <div class="role-trigger-sub" id="roleTriggerDesc">
                                                {{ $currentRole['desc'] ?? 'Klik untuk mencari dan memilih peran Anda' }}
                                            </div>
                                        </div>
                                    </div>
                                    <div style="color: #64748b; font-size: 0.9rem; flex-shrink: 0; margin-left: 0.5rem;">
                                        <i class="ph-bold ph-caret-down" id="roleCaretIcon"></i>
                                    </div>
                                </div>

                                {{-- Dropdown Search Menu --}}
                                <div class="role-dropdown-menu" id="roleDropdownMenu">
                                    <div class="role-search-box">
                                        <i class="ph-bold ph-magnifying-glass role-search-icon"></i>
                                        <input type="text" id="roleSearchInput" class="role-search-input"
                                            placeholder="Ketik cari peran (misal: event, vendor, musik, desain...)"
                                            oninput="filterRoleOptions(this.value)" autocomplete="off">
                                    </div>
                                    <div class="role-options-list" id="roleOptionsList">
                                        @foreach($creatorRoles as $rKey => $rInfo)
                                            <div class="role-option-item {{ $selectedRoleKey === $rKey ? 'selected' : '' }}"
                                                data-key="{{ $rKey }}" data-name="{{ $rInfo['name'] }}"
                                                data-desc="{{ $rInfo['desc'] }}" data-icon="{{ $rInfo['icon'] }}"
                                                onclick="selectCreatorRole('{{ $rKey }}', '{{ addslashes($rInfo['name']) }}', '{{ addslashes($rInfo['desc']) }}', '{{ $rInfo['icon'] }}')">
                                                <div
                                                    style="display: flex; align-items: center; gap: 0.75rem; min-width: 0; flex: 1;">
                                                    <div
                                                        style="width: 32px; height: 32px; border-radius: 8px; background: #f0fdf4; border: 1px solid #bbf7d0; display: flex; align-items: center; justify-content: center; color: #16a34a; font-size: 1.05rem; flex-shrink: 0;">
                                                        <i class="ph-bold {{ $rInfo['icon'] }}"></i>
                                                    </div>
                                                    <div style="min-width: 0;">
                                                        <div class="role-option-name">{{ $rInfo['name'] }}</div>
                                                        <div class="role-option-desc">{{ $rInfo['desc'] }}</div>
                                                    </div>
                                                </div>
                                                @if($selectedRoleKey === $rKey)
                                                    <span
                                                        style="color: #16a34a; font-size: 1rem; flex-shrink: 0; margin-left: 0.5rem;">
                                                        <i class="ph-bold ph-check"></i>
                                                    </span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="form-group full"
                                style="margin-top: 0.75rem; padding: 1.1rem 1.25rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px;">
                                <div
                                    style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; margin-bottom: 0.75rem;">
                                    <div>
                                        <div
                                            style="font-size: 0.88rem; font-weight: 500; color: #0f172a; margin-bottom: 0.15rem;">
                                            Aktifkan Online Store di Marketplace Buyle.id
                                        </div>
                                    </div>
                                    <label class="switch-box">
                                        <input type="checkbox" name="is_store_active" value="1" {{ old('is_store_active', $profile->bio_config['is_store_active'] ?? true) ? 'checked' : '' }}>
                                        <span class="switch-slider"></span>
                                    </label>
                                </div>

                                {{-- Catatan Ringkas --}}
                                <div
                                    style="background: #f0fdf4; border: 1px solid #bbf7d0; padding: 0.55rem 0.8rem; border-radius: 9px; font-size: 0.74rem; color: #166534; display: flex; align-items: center; gap: 0.45rem;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24">
                                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    </svg>
                                    <span>Aktifkan jika anda Creator Produk/Jasa Digital, Content Creator, dan
                                        Freelancer.</span>
                                </div>
                            </div>
                            @error('creator_type')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Deskripsikan Profil Anda <span style="color:#ef4444;">*</span></label>
                            <textarea name="store_description" id="storeDescTextarea" class="form-input" rows="4"
                                minlength="40" maxlength="300"
                                placeholder="Ceritakan tentang Anda, spesialisasi, dan produk unggulan... (min. 40 - 300 karakter)"
                                required>{{ old('store_description', $profile->store_description) }}</textarea>
                            <div style="display:flex; justify-content:space-between; align-items:center; margin-top:4px;">
                                <span class="form-hint" style="margin:0;">Minimal <strong>40</strong> karakter, maksimal
                                    <strong>300</strong> </span>
                                <span id="storeDescCount"
                                    style="font-size:0.75rem; color:#94a3b8; white-space:nowrap; margin-left:0.5rem;">0/300</span>
                            </div>
                            @error('store_description')<span class="form-error">{{ $message }}</span>@enderror
                        </div>
                        <script>
                            (function () {
                                var ta = document.getElementById('storeDescTextarea');
                                var ct = document.getElementById('storeDescCount');
                                function update() {
                                    var len = ta.value.length;
                                    ct.textContent = len + '/300';
                                    ct.style.color = len < 40 ? '#ef4444' : (len > 280 ? '#f59e0b' : '#94a3b8');
                                }
                                ta.addEventListener('input', update);
                                update();
                            })();
                        </script>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 2: FOTO & BANNER --}}
        {{-- ══════════════════════════════════════════════════════════════ --}}
        <div class="tab-pane" id="tab-media">
            <div class="prof-card">
                <div class="prof-card-head">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                    Foto Profil
                </div>
                <div class="prof-card-body">
                    <div class="avatar-section">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar" class="avatar-img">
                        @else
                            <div class="avatar-placeholder">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="avatar-info">
                            <h4>{{ auth()->user()->name }}</h4>
                            <p>Foto digunakan sebagai identitas di seluruh platform buyle.id</p>
                            <input type="file" name="avatar" class="form-input" style="height:auto;padding:0.5rem;"
                                accept="image/*"
                                onchange="initImageCropper(this, {aspectRatio: 1, width: 400, height: 400, title: 'Crop Foto Profil (1:1 Square)', previewTarget: '.avatar-img'})">
                        </div>
                    </div>
                    <span class="form-hint">Rekomendasi: 400×400 px. Maks 10MB. Dikonversi otomatis ke WebP.</span>
                    @error('avatar')
                    <div class="form-error" style="margin-top:0.35rem;">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="prof-card">
                <div class="prof-card-head">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <circle cx="8.5" cy="8.5" r="1.5" />
                        <polyline points="21 15 16 10 5 21" />
                    </svg>
                    Banner (Maks 2 Slide)
                </div>
                <div class="prof-card-body">
                    <div class="banner-grid">
                        <div class="banner-slot">
                            <div class="banner-label">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" style="display:inline-block;vertical-align:-2px;margin-right:4px;">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <polyline points="21 15 16 10 5 21" />
                                </svg>
                                Slide 1 <span style="font-weight:400;color:#94a3b8;">(Utama)</span>
                            </div>
                            @if($profile->store_banner_1)
                                <img src="{{ asset('storage/' . $profile->store_banner_1) }}" class="banner-preview">
                            @endif
                            <input type="file" name="store_banner_1" class="form-input"
                                style="height:auto;padding:0.5rem;font-size:0.75rem;" accept="image/*"
                                onchange="initImageCropper(this, {aspectRatio: 3, width: 1200, height: 400, title: 'Crop Banner Utama (3:1 Landscape)', previewTarget: '.banner-slot:nth-child(1) .banner-preview'})">
                        </div>
                        <div class="banner-slot">
                            <div class="banner-label">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" style="display:inline-block;vertical-align:-2px;margin-right:4px;">
                                    <rect x="3" y="3" width="18" height="18" rx="2" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <polyline points="21 15 16 10 5 21" />
                                </svg>
                                Slide 2 <span style="font-weight:400;color:#94a3b8;">(Opsional)</span>
                            </div>
                            @if($profile->store_banner_2)
                                <img src="{{ asset('storage/' . $profile->store_banner_2) }}" class="banner-preview">
                            @endif
                            <input type="file" name="store_banner_2" class="form-input"
                                style="height:auto;padding:0.5rem;font-size:0.75rem;" accept="image/*"
                                onchange="initImageCropper(this, {aspectRatio: 3, width: 1200, height: 400, title: 'Crop Banner Slide 2 (3:1 Landscape)', previewTarget: '.banner-slot:nth-child(2) .banner-preview'})">
                        </div>
                    </div>
                    <span class="form-hint" style="display:block;margin-top:0.75rem;">Rekomendasi: 1200×600 px (rasio 2:1).
                        Maks 10MB per slide. Dikonversi otomatis ke WebP.</span>
                    @error('store_banner_1')
                    <div class="form-error">{{ $message }}</div>@enderror
                    @error('store_banner_2')
                    <div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 3: SOSIAL MEDIA --}}
        {{-- ══════════════════════════════════════════════════════════════ --}}
        <div class="tab-pane" id="tab-social">
            @php
                // Always use DB values after save (PRG pattern — no withInput used)
                // old() is only used if validation fails and redirects back with input
                $socials = $errors->any() ? old('social_links', $profile->social_links ?? []) : ($profile->social_links ?? []);
            @endphp

            <div class="prof-card">
                <div class="prof-card-head">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                    </svg>
                    Akun Sosial Media
                </div>
                <div class="prof-card-body">
                    @error('social_links')
                        <div
                            style="background:#FEF2F2; color:#DC2626; border:1px solid #FECACA; border-radius:12px; padding:0.85rem 1.25rem; margin-bottom:1.25rem; font-size:0.82rem; font-weight:700; display:flex; align-items:center; gap:0.6rem;">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <line x1="12" y1="8" x2="12" y2="12" />
                                <line x1="12" y1="16" x2="12.01" y2="16" />
                            </svg>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror

                    <div
                        style="background:#F0FDF4;border:1px solid #BBF7D0;border-radius:10px;padding:12px 16px;margin-bottom:20px;display:flex;align-items:flex-start;gap:12px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2"
                            style="flex-shrink:0;margin-top:2px;">
                            <circle cx="12" cy="12" r="10" />
                            <line x1="12" y1="16" x2="12" y2="12" />
                            <line x1="12" y1="8" x2="12.01" y2="8" />
                        </svg>
                        <div style="font-size:0.85rem;color:#166534;line-height:1.5;">
                            <strong
                                style="display:flex;align-items:center;gap:4px;margin-bottom:2px;font-size:0.9rem;color:#15803D;">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#15803D"
                                    stroke-width="2">
                                    <path
                                        d="M15 14c.2-1 .7-1.7 1.5-2.5 1-.9 1.5-2.2 1.5-3.5A6 6 0 0 0 6 8c0 1.3.5 2.6 1.5 3.5.8.7 1.3 1.5 1.5 2.5" />
                                    <path d="M9 18h6" />
                                    <path d="M10 22h4" />
                                </svg>
                                Penting!
                            </strong>
                            <strong>wajib diisi minimal 1 dan maksimal 3 akun utama</strong> (rekomendasi
                            terbaik: WhatsApp, Instagram, dan TikTok).
                        </div>
                    </div>

                    <div class="form-grid">
                        {{-- WhatsApp --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#25D366">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z" />
                                    <path
                                        d="M12 0C5.373 0 0 5.373 0 12c0 2.124.556 4.117 1.528 5.849L0 24l6.335-1.508A11.948 11.948 0 0 0 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.885 0-3.65-.52-5.154-1.422l-.37-.218-3.764.896.924-3.667-.243-.381A9.953 9.953 0 0 1 2 12c0-5.514 4.486-10 10-10s10 4.486 10 10-4.486 10-10 10z" />
                                </svg>
                                WhatsApp
                            </label>
                            <div class="social-wrap">
                                <span class="social-prefix">+62</span>
                                <input type="text" name="social_links[wa]" value="{{ $socials['wa'] ?? '' }}"
                                    class="social-field" placeholder="8123456789 (tanpa 0 di depan)">
                            </div>
                        </div>

                        {{-- Instagram --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#E1306C"
                                    stroke-width="2">
                                    <rect x="2" y="2" width="20" height="20" rx="5" />
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z" />
                                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" />
                                </svg>
                                Instagram
                            </label>
                            <div class="social-wrap">
                                <span class="social-prefix">instagram.com/</span>
                                <input type="text" name="social_links[instagram]" value="{{ $socials['instagram'] ?? '' }}"
                                    class="social-field" placeholder="username_anda">
                            </div>
                        </div>

                        {{-- TikTok --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64c.298-.002.595.042.88.13V9.4a6.33 6.33 0 0 0-1-.08A6.34 6.34 0 0 0 3 15.66a6.34 6.34 0 0 0 10.86 4.43 6.2 6.2 0 0 0 1.91-4.42V8.92a8.28 8.28 0 0 0 4.82 1.55v-3.47a4.91 4.91 0 0 1-1-.31z" />
                                </svg>
                                TikTok
                            </label>
                            <div class="social-wrap">
                                <span class="social-prefix">tiktok.com/@</span>
                                <input type="text" name="social_links[tiktok]" value="{{ $socials['tiktok'] ?? '' }}"
                                    class="social-field" placeholder="username_anda">
                            </div>
                        </div>

                        {{-- YouTube --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#FF0000"
                                    stroke-width="2">
                                    <path
                                        d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z" />
                                    <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" />
                                </svg>
                                YouTube
                            </label>
                            <input type="text" name="social_links[youtube]" value="{{ $socials['youtube'] ?? '' }}"
                                class="form-input" placeholder="https://youtube.com/@channel">
                        </div>

                        {{-- X / Twitter --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                </svg>
                                X / Twitter
                            </label>
                            <input type="text" name="social_links[x]" value="{{ $socials['x'] ?? '' }}" class="form-input"
                                placeholder="https://x.com/username">
                        </div>

                        {{-- LinkedIn --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#0A66C2"
                                    stroke-width="2">
                                    <path
                                        d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z" />
                                    <rect x="2" y="9" width="4" height="12" />
                                    <circle cx="4" cy="4" r="2" />
                                </svg>
                                LinkedIn
                            </label>
                            <input type="text" name="social_links[linkedin]" value="{{ $socials['linkedin'] ?? '' }}"
                                class="form-input" placeholder="https://linkedin.com/in/username">
                        </div>

                        {{-- Facebook --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#1877F2"
                                    stroke-width="2">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
                                </svg>
                                Facebook
                            </label>
                            <input type="text" name="social_links[facebook]" value="{{ $socials['facebook'] ?? '' }}"
                                class="form-input" placeholder="https://facebook.com/username">
                        </div>

                        {{-- Pinterest --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#E60023">
                                    <path
                                        d="M12 0C5.373 0 0 5.373 0 12c0 5.084 3.163 9.426 7.627 11.174-.105-.949-.2-2.405.042-3.441.218-.937 1.407-5.965 1.407-5.965s-.359-.719-.359-1.782c0-1.668.967-2.914 2.171-2.914 1.023 0 1.518.769 1.518 1.69 0 1.029-.655 2.568-.994 3.995-.283 1.194.599 2.169 1.777 2.169 2.133 0 3.772-2.249 3.772-5.495 0-2.873-2.064-4.882-5.012-4.882-3.414 0-5.418 2.561-5.418 5.207 0 1.031.397 2.138.893 2.738a.36.36 0 0 1 .083.345l-.333 1.36c-.053.22-.174.267-.402.161-1.499-.698-2.436-2.889-2.436-4.649 0-3.785 2.75-7.262 7.929-7.262 4.163 0 7.398 2.967 7.398 6.931 0 4.136-2.607 7.464-6.227 7.464-1.216 0-2.359-.632-2.75-1.378l-.748 2.853c-.271 1.043-1.002 2.35-1.492 3.146C9.57 23.812 10.763 24 12 24c6.627 0 12-5.373 12-12S18.627 0 12 0z" />
                                </svg>
                                Pinterest
                            </label>
                            <div class="social-wrap">
                                <span class="social-prefix">pinterest.com/</span>
                                <input type="text" name="social_links[pinterest]" value="{{ $socials['pinterest'] ?? '' }}"
                                    class="social-field" placeholder="username">
                            </div>
                        </div>

                        {{-- Threads --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.5 12.068c0-3.507.857-6.355 2.49-8.414C5.845 1.348 8.6.166 12.18.142h.014c2.746.019 5.037.744 6.811 2.154 1.828 1.454 3.02 3.552 3.547 6.236l-2.937.578c-.39-2.013-1.252-3.59-2.565-4.684-1.266-1.055-2.985-1.601-5.114-1.609-2.468.017-4.39.763-5.714 2.219C4.886 6.484 4.217 8.677 4.217 12.07c0 3.4.665 5.59 1.997 7.038 1.327 1.455 3.252 2.2 5.725 2.218 1.832-.011 3.38-.419 4.6-1.213 1.332-.867 2.093-2.14 2.261-3.785.17-1.65-.22-2.985-.937-3.76-.607-.657-1.485-1.032-2.523-1.087-.164 2.044-.741 3.51-1.717 4.366a4.06 4.06 0 0 1-2.757.974c-1.072 0-2.006-.341-2.703-1.007-.742-.706-1.12-1.712-1.062-2.833.11-2.152 1.792-3.676 4.382-3.676.5 0 .978.046 1.43.135a9.1 9.1 0 0 0-.014-.613c-.105-1.52-.885-2.314-2.316-2.361a3.43 3.43 0 0 0-.238-.008c-.921 0-1.76.341-2.375.96l-2.036-2.036C8.26 5.54 9.715 4.94 11.424 4.85a9.92 9.92 0 0 1 .388-.007c2.698 0 4.576 1.46 4.762 4.314.033.502.045 1.017.037 1.535a7.7 7.7 0 0 1 2.085.903c1.404.906 2.175 2.319 2.147 3.963-.005.26-.023.525-.055.793-.366 3.16-1.878 5.282-4.494 6.307-1.196.473-2.564.72-4.108.742z" />
                                </svg>
                                Threads
                            </label>
                            <div class="social-wrap">
                                <span class="social-prefix">threads.net/@</span>
                                <input type="text" name="social_links[threads]" value="{{ $socials['threads'] ?? '' }}"
                                    class="social-field" placeholder="username">
                            </div>
                        </div>

                        {{-- Telegram --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#26A5E4">
                                    <path
                                        d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z" />
                                </svg>
                                Telegram
                            </label>
                            <div class="social-wrap">
                                <span class="social-prefix">t.me/</span>
                                <input type="text" name="social_links[telegram]" value="{{ $socials['telegram'] ?? '' }}"
                                    class="social-field" placeholder="username_atau_group">
                            </div>
                        </div>

                        {{-- Discord --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="#5865F2">
                                    <path
                                        d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057c.002.022.015.043.033.054a19.824 19.824 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 0 0-.041-.106 13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.892.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.03zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z" />
                                </svg>
                                Discord
                            </label>
                            <input type="text" name="social_links[discord]" value="{{ $socials['discord'] ?? '' }}"
                                class="form-input" placeholder="https://discord.gg/invite-code">
                        </div>

                        {{-- Snapchat --}}
                        <div class="form-group">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="12" fill="#FFFC00" />
                                    <path
                                        d="M12.206 5.293c.99 0 4.347.276 5.93 3.821.529 1.193.403 3.219.299 4.847l-.003.06c.053.022.11.03.171.03.317 0 .68-.13 1.038-.325.134-.073.36-.159.587-.159.14 0 .519.032.703.386.132.26.05.542-.23.77-.11.09-.699.51-1.599.933.12.343.25.7.42 1.035.49 1.013 1.244 1.814 2.298 2.404a.93.93 0 0 1-.24 1.742c-.374.062-.744.103-1.117.145-.49.055-.988.112-1.47.195-.5.087-.962.273-1.37.554-.415.286-.836.71-.836 1.436 0 .38.081.681.152.897-.137.12-.31.17-.484.17-.225 0-.44-.07-.62-.161-.376-.19-.739-.296-1.107-.296a3.02 3.02 0 0 0-.734.087c-.396.098-.792.302-1.213.54-.394.224-.809.462-1.306.548a2.8 2.8 0 0 1-.442.036c-.464 0-.9-.114-1.28-.319-.426-.23-.786-.42-1.163-.507a3.11 3.11 0 0 0-.728-.083c-.367 0-.73.104-1.102.292-.177.09-.383.16-.59.16-.186 0-.374-.054-.52-.18-.232-.196-.152-.432-.054-.725.074-.217.156-.518.156-.9 0-.71-.41-1.13-.817-1.417a4.45 4.45 0 0 0-1.361-.558c-.48-.088-.976-.146-1.463-.202a11.7 11.7 0 0 1-1.14-.148.935.935 0 0 1-.23-1.744c1.053-.591 1.809-1.392 2.297-2.405.172-.333.3-.694.42-1.035-.905-.425-1.492-.842-1.6-.932-.28-.228-.36-.51-.23-.77.184-.355.563-.387.703-.387.225 0 .455.086.587.16.353.193.712.323 1.027.323.064 0 .124-.009.18-.032l-.033-.569c-.104-1.628-.23-3.655.299-4.847C7.86 5.57 11.217 5.294 12.206 5.293z"
                                        fill="#000" />
                                </svg>
                                Snapchat
                            </label>
                            <div class="social-wrap">
                                <span class="social-prefix">snapchat.com/add/</span>
                                <input type="text" name="social_links[snapchat]" value="{{ $socials['snapchat'] ?? '' }}"
                                    class="social-field" placeholder="username">
                            </div>
                        </div>

                        {{-- Website --}}
                        <div class="form-group full">
                            <label class="form-label">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#1eb349"
                                    stroke-width="2">
                                    <circle cx="12" cy="12" r="10" />
                                    <line x1="2" y1="12" x2="22" y2="12" />
                                    <path
                                        d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z" />
                                </svg>
                                Website / Portofolio / Linktree
                            </label>
                            <input type="url" name="social_links[website]" value="{{ $socials['website'] ?? '' }}"
                                class="form-input" placeholder="https://portofolio-anda.com">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 4: LOKASI --}}
        {{-- ══════════════════════════════════════════════════════════════ --}}
        <div class="tab-pane" id="tab-location">
            <div class="prof-card">
                <div class="prof-card-head">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                    Lokasi & Alamat Anda
                </div>
                <div class="prof-card-body">

                    {{-- Silent GPS & IP Location Auto-Detect Banner for Creator --}}
                    <div class="form-group full"
                        style="margin-bottom:1.25rem; padding:1.25rem; background:#F8FAFC; border:1.5px solid #E2E8F0; border-radius:16px;">
                        <div
                            style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
                            <div>
                                <div
                                    style="font-size:0.9rem; font-weight: 600; color:#0F172A; display:flex; align-items:center; gap:0.4rem;">
                                    <svg width="18" height="18" fill="none" stroke="#1EB349" stroke-width="2.2"
                                        viewBox="0 0 24 24">
                                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                        <circle cx="12" cy="10" r="3" />
                                    </svg>
                                    Isi Otomatis
                                </div>
                                <div style="font-size:0.78rem; color:#64748B; margin-top:0.2rem;">
                                    Izinkan lokasi browser untuk mengisi Provinsi, Kabupaten/Kota, dan Alamat secara
                                    otomatis.
                                </div>
                            </div>
                            <button type="button" id="btnDetectGps" onclick="detectGpsLocation()"
                                style="background:#0F172A; color:#ffffff; border:none; border-radius:12px; padding:0.65rem 1.25rem; font-size:0.8rem; font-weight: 500; cursor:pointer; display:inline-flex; align-items:center; gap:0.4rem; font-family:inherit; transition:background 0.2s;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                                    <circle cx="12" cy="10" r="3" />
                                </svg>
                                Isi Alamat Otomatis
                            </button>
                        </div>

                        <div id="gpsStatusBadge"
                            style="display:none; margin-top:0.85rem; padding:0.65rem 0.85rem; border-radius:10px; font-size:0.78rem; font-weight:600;">
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Provinsi <span style="color:#ef4444">*</span></label>
                            <select name="province_id" id="province" class="form-input">
                                <option value="">— Pilih Provinsi —</option>
                            </select>
                            @error('province_name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kabupaten / Kota <span style="color:#ef4444">*</span></label>
                            <select name="city_id" id="city" class="form-input" disabled>
                                <option value="">— Pilih Kabupaten/Kota —</option>
                            </select>
                            @error('city_name')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Kecamatan</label>
                            <select name="subdistrict_id" id="subdistrict" class="form-input" disabled>
                                <option value="">— Pilih Kecamatan —</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kelurahan / Desa</label>
                            <select name="village_id" id="village" class="form-input" disabled>
                                <option value="">— Pilih Kelurahan/Desa —</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Kode Pos</label>
                            <input type="text" name="postal_code" id="postal_code" class="form-input"
                                value="{{ old('postal_code', $profile->postal_code) }}" placeholder="12345" maxlength="10"
                                inputmode="numeric">
                        </div>

                        <div class="form-group full">
                            <label class="form-label">Alamat Lengkap <span style="color:#ef4444">*</span></label>
                            <textarea name="address" class="form-input" rows="3"
                                placeholder="Nama jalan, gedung, nomor rumah/ruko...">{{ old('address', $profile->address) }}</textarea>
                            @error('address')<span class="form-error">{{ $message }}</span>@enderror
                        </div>

                        <input type="hidden" id="provId_val" value="{{ old('province_id', $profile->province_id) }}">
                        <input type="hidden" id="cityId_val" value="{{ old('city_id', $profile->city_id) }}">
                        <input type="hidden" id="rajaCityId_val"
                            value="{{ old('raja_city_id', $profile->raja_city_id ?? '') }}">
                        <input type="hidden" id="distId_val" value="{{ old('subdistrict_id', $profile->subdistrict_id) }}">
                        <input type="hidden" id="rajaDistId_val"
                            value="{{ old('raja_district_id', $profile->raja_district_id ?? '') }}">
                        <input type="hidden" id="villId_val" value="{{ old('village_id', '') }}">
                        <input type="hidden" name="province_name" id="province_name"
                            value="{{ old('province_name', $profile->province_name) }}">
                        <input type="hidden" name="city_name" id="city_name"
                            value="{{ old('city_name', $profile->city_name) }}">
                        <input type="hidden" name="subdistrict_name" id="subdistrict_name"
                            value="{{ old('subdistrict_name', $profile->subdistrict_name ?? '') }}">
                        <input type="hidden" name="village_name" id="village_name"
                            value="{{ old('village_name', $profile->village_name ?? '') }}">
                        <input type="hidden" name="raja_city_id" id="raja_city_id"
                            value="{{ old('raja_city_id', $profile->raja_city_id ?? '') }}">
                        <input type="hidden" name="raja_district_id" id="raja_district_id"
                            value="{{ old('raja_district_id', $profile->raja_district_id ?? '') }}">
                        <input type="hidden" name="latitude" id="latitude"
                            value="{{ old('latitude', $profile->latitude) }}">
                        <input type="hidden" name="longitude" id="longitude"
                            value="{{ old('longitude', $profile->longitude) }}">
                        <input type="hidden" name="detected_ip" id="detected_ip"
                            value="{{ old('detected_ip', $profile->detected_ip) }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- ══════════════════════════════════════════════════════════════ --}}
        {{-- TAB 5: SEO --}}
        {{-- ══════════════════════════════════════════════════════════════ --}}
        <div class="tab-pane" id="tab-seo">
            <div class="prof-card">
                <div class="prof-card-head">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                    Metadata SEO Digital Store
                </div>
                <div class="prof-card-body">
                    <div class="form-group" style="margin-bottom:1.1rem;">
                        <label class="form-label">Meta Title <span style="font-weight:400;color:#94a3b8;">(maks 60
                                karakter)</span></label>
                        <input type="text" name="meta_title" id="metaTitle"
                            value="{{ old('meta_title', $profile->meta_title) }}" class="form-input"
                            placeholder="Nama Creator | Buyle.id" maxlength="70">
                        <span class="form-hint">Kosongkan untuk fallback ke nama Creator.</span>
                    </div>
                    <div class="form-group" style="margin-bottom:1.1rem;">
                        <label class="form-label">Meta Description <span style="font-weight:400;color:#94a3b8;">(maks 160
                                karakter)</span></label>
                        <textarea name="meta_desc" id="metaDesc" class="form-input" rows="3"
                            placeholder="Deskripsi singkat yang muncul di hasil pencarian Google..."
                            maxlength="160">{{ old('meta_desc', $profile->meta_desc) }}</textarea>
                        <span class="form-hint">Kosongkan untuk fallback ke deskripsi Digital Store.</span>
                    </div>
                    <div class="form-group" style="margin-bottom:1.25rem;">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $profile->meta_keywords) }}"
                            class="form-input" placeholder="template canva, desain grafis, jasa cv, ...">
                        <span class="form-hint">Pisahkan dengan koma.</span>
                    </div>

                    {{-- Live SEO Preview --}}
                    <div class="prof-card-head"
                        style="border-radius:10px 10px 0 0; margin: 0 -1.5rem; padding: 0.75rem 1.5rem; border-top: 1px solid #f1f5f9;">
                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        Preview di Google
                    </div>
                    <div class="seo-preview"
                        style="border-radius:0 0 12px 12px; border-top:none; margin: 0 -1.5rem -1.5rem; padding: 1rem 1.5rem;">
                        <div class="seo-preview-url">buyle.id/c/{{ $profile->store_slug ?? 'nama-creator' }}</div>
                        <div class="seo-preview-title" id="seoPreviewTitle">
                            {{ $profile->meta_title ?? $profile->store_name ?? 'Nama Creator' }}
                        </div>
                        <div class="seo-preview-desc" id="seoPreviewDesc">
                            {{ $profile->meta_desc ?? $profile->store_description ?? 'Deskripsi Anda akan muncul di sini.' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Submit Bar (Desktop) ───────────────────────────────────────── --}}
        <div class="submit-bar">
            <span class="submit-bar-info">Semua perubahan disimpan secara bersamaan.</span>
            <button type="submit" class="btn-save" id="btnSave">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                    <polyline points="17 21 17 13 7 13 7 21" />
                </svg>
                Simpan Perubahan
            </button>
        </div>

        {{-- ── Floating Save Button (Mobile Minimalist di pojok kanan diatas bottom nav) ── --}}
        <button type="submit" class="floating-save-btn" id="floatingSaveBtn" title="Simpan Perubahan">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z" />
                <polyline points="17 21 17 13 7 13 7 21" />
            </svg>
            <span>Simpan</span>
        </button>

    </form>

@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // ── Tab switching ──────────────────────────────────────────────────
            const tabBtns = document.querySelectorAll('.tab-btn');
            const tabPanes = document.querySelectorAll('.tab-pane');

            // Restore active tab: prioritas URL ?tab=xxx, lalu hash, lalu localStorage
            const urlParams = new URLSearchParams(window.location.search);
            const tabFromUrl = urlParams.get('tab');
            // Mapping nama pendek → tab id
            const tabAliases = { 'lokasi': 'tab-location', 'identitas': 'tab-identity', 'seo': 'tab-seo', 'bio': 'tab-bio', 'pengiriman': 'tab-location', 'location': 'tab-location' };
            const resolvedTab = tabFromUrl ? (tabAliases[tabFromUrl] || `tab-${tabFromUrl}`) : null;
            const savedTab = resolvedTab || localStorage.getItem('prof_active_tab') || 'tab-identity';

            @if($errors->has('username') || $errors->has('store_name') || $errors->has('store_description') || $errors->has('owner_name') || $errors->has('age') || $errors->has('occupation_status') || $errors->has('creator_type'))
                activateTab('tab-identity');
            @elseif($errors->has('social_links'))
                activateTab('tab-social');
            @elseif($errors->has('address') || $errors->has('province_name') || $errors->has('city_name'))
                activateTab('tab-location');
            @else
                activateTab(savedTab);
            @endif

            tabBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    activateTab(this.dataset.tab);
                    localStorage.setItem('prof_active_tab', this.dataset.tab);
                });
            });

            function activateTab(id) {
                tabBtns.forEach(b => b.classList.toggle('active', b.dataset.tab === id));
                tabPanes.forEach(p => p.classList.toggle('active', p.id === id));
            }

            // ── Searchable Role Selector Functions ──
            window.toggleRoleDropdown = function (e) {
                if (e) e.stopPropagation();
                const menu = document.getElementById('roleDropdownMenu');
                const trigger = document.getElementById('roleTriggerBtn');
                if (!menu) return;
                const isOpen = menu.style.display === 'block';
                menu.style.display = isOpen ? 'none' : 'block';
                if (trigger) trigger.classList.toggle('active', !isOpen);
                if (!isOpen) {
                    const searchInput = document.getElementById('roleSearchInput');
                    if (searchInput) {
                        searchInput.value = '';
                        filterRoleOptions('');
                        setTimeout(() => searchInput.focus(), 60);
                    }
                    setTimeout(() => {
                        document.addEventListener('click', function closeRoleMenu(ev) {
                            const wrap = document.getElementById('roleSearchableWrap');
                            if (wrap && !wrap.contains(ev.target)) {
                                menu.style.display = 'none';
                                if (trigger) trigger.classList.remove('active');
                                document.removeEventListener('click', closeRoleMenu);
                            }
                        });
                    }, 20);
                }
            };

            window.filterRoleOptions = function (query) {
                const q = (query || '').toLowerCase().trim();
                const items = document.querySelectorAll('#roleOptionsList .role-option-item');
                let found = 0;
                items.forEach(item => {
                    const name = (item.dataset.name || '').toLowerCase();
                    const desc = (item.dataset.desc || '').toLowerCase();
                    const key = (item.dataset.key || '').toLowerCase();
                    const match = !q || name.includes(q) || desc.includes(q) || key.includes(q);
                    item.style.display = match ? 'flex' : 'none';
                    if (match) found++;
                });
            };

            window.selectCreatorRole = function (key, name, desc, icon) {
                const hiddenInput = document.getElementById('creatorTypeInput');
                if (hiddenInput) hiddenInput.value = key;
                const titleEl = document.getElementById('roleTriggerTitle');
                if (titleEl) titleEl.textContent = name;
                const descEl = document.getElementById('roleTriggerDesc');
                if (descEl) descEl.textContent = desc;
                const iconEl = document.getElementById('roleTriggerIcon');
                if (iconEl) iconEl.innerHTML = `<i class="ph-bold ${icon}"></i>`;

                // Update selected class di item list
                document.querySelectorAll('#roleOptionsList .role-option-item').forEach(el => {
                    el.classList.toggle('selected', el.dataset.key === key);
                });

                // Tutup dropdown
                const menu = document.getElementById('roleDropdownMenu');
                const trigger = document.getElementById('roleTriggerBtn');
                if (menu) menu.style.display = 'none';
                if (trigger) trigger.classList.remove('active');
            };

            // Toast notifikasi interaktif (tanpa native browser alert)
            function showProfileToast(msg, type = 'error') {
                let toast = document.getElementById('profileInteractiveToast');
                if (!toast) {
                    toast = document.createElement('div');
                    toast.id = 'profileInteractiveToast';
                    toast.style.cssText = 'position:fixed;bottom:24px;right:20px;z-index:99999;max-width:380px;padding:13px 16px;border-radius:14px;font-size:0.84rem;font-weight:600;line-height:1.45;box-shadow:0 16px 36px rgba(15,23,42,0.22);display:flex;align-items:flex-start;gap:10px;transition:all .25s ease;';
                    document.body.appendChild(toast);
                }
                const isErr = type === 'error';
                toast.style.background = isErr ? '#fef2f2' : '#f0fdf4';
                toast.style.color = isErr ? '#991b1b' : '#166534';
                toast.style.border = isErr ? '1px solid #fecaca' : '1px solid #bbf7d0';
                toast.innerHTML = `<span style="font-size:1rem;line-height:1.2;">${isErr ? '⚠️' : '✅'}</span><div style="flex:1;">${msg}</div><button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:none;color:inherit;font-size:1rem;cursor:pointer;padding:0;line-height:1;">&times;</button>`;
                toast.style.display = 'flex';
                clearTimeout(window._profToastTimer);
                window._profToastTimer = setTimeout(() => { if (toast) toast.style.display = 'none'; }, 5500);
            }

            // ── SEO Live Preview ───────────────────────────────────────────────
            const titleInput = document.getElementById('metaTitle');
            const descInput = document.getElementById('metaDesc');
            const prevTitle = document.getElementById('seoPreviewTitle');
            const prevDesc = document.getElementById('seoPreviewDesc');

            function updateSeoPreview() {
                if (titleInput && prevTitle) {
                    prevTitle.textContent = titleInput.value || 'Nama Creator';
                }
                if (descInput && prevDesc) {
                    prevDesc.textContent = descInput.value || 'Deskripsi akan muncul di sini.';
                }
            }
            titleInput?.addEventListener('input', updateSeoPreview);
            descInput?.addEventListener('input', updateSeoPreview);

            // ── Wilayah API (pakai route RajaOngkir internal, bukan EMSIFA langsung)
            // Ini penting agar city_id yang tersimpan konsisten dengan CheckoutApiController
            // ─────────────────────────────────────────────────────────────────────────────
            const provSel = document.getElementById('province');
            const citySel = document.getElementById('city');
            const distSel = document.getElementById('subdistrict');
            const villSel = document.getElementById('village');
            const selProv = document.getElementById('provId_val').value;
            const selCity = document.getElementById('cityId_val').value;   // RajaOngkir city_id
            const selDist = document.getElementById('distId_val').value;
            const selVill = document.getElementById('villId_val').value;

            // Helper reset + disable downstream selects
            function resetBelow(from) {
                if (from <= 1) { citySel.innerHTML = '<option value="">— Pilih Kabupaten/Kota —</option>'; citySel.disabled = true; document.getElementById('city_name').value = ''; document.getElementById('raja_city_id').value = ''; }
                if (from <= 2) { distSel.innerHTML = '<option value="">— Pilih Kecamatan —</option>'; distSel.disabled = true; document.getElementById('subdistrict_name').value = ''; document.getElementById('raja_district_id').value = ''; }
                if (from <= 3) { villSel.innerHTML = '<option value="">— Pilih Kelurahan/Desa —</option>'; villSel.disabled = true; document.getElementById('village_name').value = ''; }
            }

            // Load Provinces — pakai route internal RajaOngkir
            fetch('{{ route("api.rajaongkir.provinces") }}')
                .then(r => r.json())
                .then(data => {
                    data.forEach(p => {
                        const opt = new Option(p.province, p.province_id);
                        if (p.province_id == selProv) opt.selected = true;
                        provSel.add(opt);
                    });
                    if (selProv) loadCities(selProv, selCity);
                })
                .catch(() => {
                    // Fallback: tampilkan pesan error ringan
                    provSel.innerHTML = '<option value="">⚠ Gagal memuat provinsi</option>';
                });

            provSel.addEventListener('change', function () {
                resetBelow(1);
                document.getElementById('province_name').value = this.selectedIndex > 0 ? this.options[this.selectedIndex].text : '';
                const provId = this.value;
                // Simpan province_id (= RajaOngkir province_id) ke hidden input
                this.name = 'province_id'; // pastikan name attribute benar
                if (provId) loadCities(provId);
            });

            citySel.addEventListener('change', function () {
                resetBelow(2);
                const selectedOpt = this.options[this.selectedIndex];
                if (selectedOpt && selectedOpt.value) {
                    document.getElementById('city_name').value = selectedOpt.text;
                    // raja_city_id = RajaOngkir city_id (sama dengan city_id dari API ini)
                    document.getElementById('raja_city_id').value = selectedOpt.value;
                }
                const cityId = this.value;
                const cityName = selectedOpt?.text || '';
                if (cityId) loadDistricts(cityId, null, cityName);
            });

            distSel.addEventListener('change', function () {
                resetBelow(3);
                const selectedOpt = this.options[this.selectedIndex];
                if (selectedOpt && selectedOpt.value) {
                    document.getElementById('subdistrict_name').value = selectedOpt.text;
                    document.getElementById('raja_district_id').value = selectedOpt.value;
                    // Kode pos dari district (jika tersedia di data-postal)
                    const postal = selectedOpt.dataset.postal;
                    if (postal && !document.getElementById('postal_code').value) {
                        document.getElementById('postal_code').value = postal;
                    }
                }
                if (this.value) loadVillages(this.value);
            });

            villSel.addEventListener('change', function () {
                const selectedOpt = this.options[this.selectedIndex];
                if (selectedOpt && selectedOpt.value) {
                    document.getElementById('village_name').value = selectedOpt.text;
                }
            });

            // Load Cities (Kabupaten/Kota) — pakai route RajaOngkir
            function loadCities(provId, selectedId = null) {
                citySel.innerHTML = '<option value="">⏳ Memuat...</option>';
                citySel.disabled = true;
                const pName = provSel.selectedIndex > 0 ? provSel.options[provSel.selectedIndex].text : (document.getElementById('province_name')?.value || '');
                fetch(`/api/rajaongkir/cities/${provId}?province_name=${encodeURIComponent(pName)}`)
                    .then(r => r.json())
                    .then(data => {
                        citySel.innerHTML = '<option value="">— Pilih Kabupaten/Kota —</option>';
                        data.forEach(c => {
                            const label = c.type ? `${c.type} ${c.city_name}` : c.city_name;
                            const opt = new Option(label, c.city_id);
                            // selectedId bisa dari raja_city_id (RajaOngkir) atau city_id EMSIFA
                            if (c.city_id == selectedId || (document.getElementById('rajaCityId_val').value && c.city_id == document.getElementById('rajaCityId_val').value)) {
                                opt.selected = true;
                                document.getElementById('city_name').value = label;
                                document.getElementById('raja_city_id').value = c.city_id;
                            }
                            citySel.add(opt);
                        });
                        citySel.disabled = false;
                        // Auto-pilih berdasarkan raja_city_id yg tersimpan
                        const savedRajaCity = document.getElementById('rajaCityId_val').value;
                        if (!citySel.value && savedRajaCity) {
                            for (const opt of citySel.options) {
                                if (opt.value == savedRajaCity) { opt.selected = true; break; }
                            }
                        }
                        const activeCityId = citySel.value;
                        if (activeCityId && selDist) {
                            const activeCityName = citySel.options[citySel.selectedIndex]?.text || '';
                            loadDistricts(activeCityId, selDist, activeCityName);
                        }
                    })
                    .catch(() => {
                        citySel.innerHTML = '<option value="">⚠ Gagal memuat kota</option>';
                        citySel.disabled = false;
                    });
            }

            // Load Districts (Kecamatan) — pakai route RajaOngkir
            function loadDistricts(cityId, selectedId = null, cityName = '') {
                distSel.innerHTML = '<option value="">⏳ Memuat...</option>';
                distSel.disabled = true;
                const params = cityName ? `?city_name=${encodeURIComponent(cityName)}&province_id=${provSel.value}` : '';
                fetch(`/api/rajaongkir/districts/${cityId}${params}`)
                    .then(r => r.json())
                    .then(data => {
                        distSel.innerHTML = '<option value="">— Pilih Kecamatan —</option>';
                        const savedRajaDist = document.getElementById('rajaDistId_val').value;
                        data.forEach(d => {
                            const opt = new Option(d.district_name, d.district_id);
                            if (d.postal_code) opt.dataset.postal = d.postal_code;
                            if (d.district_id == selectedId || d.district_id == savedRajaDist) {
                                opt.selected = true;
                                document.getElementById('subdistrict_name').value = d.district_name;
                                document.getElementById('raja_district_id').value = d.district_id;
                                if (d.postal_code && !document.getElementById('postal_code').value) {
                                    document.getElementById('postal_code').value = d.postal_code;
                                }
                            }
                            distSel.add(opt);
                        });
                        distSel.disabled = false;
                        const activeDistId = distSel.value;
                        if (activeDistId && selVill) loadVillages(activeDistId, selVill);
                    })
                    .catch(() => {
                        distSel.innerHTML = '<option value="">⚠ Gagal memuat kecamatan</option>';
                        distSel.disabled = false;
                    });
            }

            // Load Villages (Kelurahan/Desa) — pakai route RajaOngkir (auto-resolve EMSIFA via nama kecamatan & kota)
            function loadVillages(districtId, selectedId = null) {
                villSel.innerHTML = '<option value="">⏳ Memuat...</option>';
                villSel.disabled = true;
                const dName = distSel.options[distSel.selectedIndex]?.text || '';
                const cName = citySel.options[citySel.selectedIndex]?.text || '';
                const pId = provSel.value || '';
                const q = `?district_name=${encodeURIComponent(dName)}&city_name=${encodeURIComponent(cName)}&province_id=${encodeURIComponent(pId)}&city_id=${encodeURIComponent(citySel.value || '')}`;
                fetch(`/api/rajaongkir/subdistricts/${districtId}${q}`)
                    .then(r => r.json())
                    .then(data => {
                        villSel.innerHTML = '<option value="">Pilih Kelurahan/Desa</option>';
                        const savedVillName = (document.getElementById('village_name')?.value || '').toLowerCase().trim();
                        data.forEach(v => {
                            const name = v.village_name || v.name || '';
                            const id = v.village_id || v.id || '';
                            const opt = new Option(name, id);
                            if (id == selectedId || (savedVillName && name.toLowerCase().trim() === savedVillName)) {
                                opt.selected = true;
                                document.getElementById('village_name').value = name;
                            }
                            villSel.add(opt);
                        });
                        villSel.disabled = false;
                    })
                    .catch(() => {
                        villSel.innerHTML = '<option value="">Kelurahan tidak tersedia</option>';
                        villSel.disabled = false;
                    });
            }

            // ── Image Compression on Submit ────────────────────────────────────
            const form = document.getElementById('profileForm');
            const saveBtn = document.getElementById('btnSave');

            async function compressImage(file, maxW = 1200, maxH = 1200) {
                if (!file.type.match(/image.*/) || file.type === 'image/webp') return file;
                return new Promise(resolve => {
                    const reader = new FileReader();
                    reader.onload = e => {
                        const img = new Image();
                        img.onload = () => {
                            let w = img.width, h = img.height;
                            const ratio = Math.min(maxW / w, maxH / h);
                            if (ratio < 1) { w *= ratio; h *= ratio; }
                            const canvas = document.createElement('canvas');
                            canvas.width = w; canvas.height = h;
                            canvas.getContext('2d').drawImage(img, 0, 0, w, h);
                            canvas.toBlob(blob => {
                                resolve(new File([blob], file.name.replace(/\.[^/.]+$/, '.webp'), { type: 'image/webp', lastModified: Date.now() }));
                            }, 'image/webp', 0.85);
                        };
                        img.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                });
            }

            function validateProfileFormBeforeSubmit() {
                // Sinkronkan hidden region fields dari dropdown yang terpilih jika belum terisi
                if (provSel && provSel.selectedIndex > 0) {
                    document.getElementById('province_name').value = provSel.options[provSel.selectedIndex].text;
                }
                if (citySel && citySel.selectedIndex > 0) {
                    document.getElementById('city_name').value = citySel.options[citySel.selectedIndex].text;
                    document.getElementById('raja_city_id').value = citySel.value;
                }
                if (distSel && distSel.selectedIndex > 0) {
                    document.getElementById('subdistrict_name').value = distSel.options[distSel.selectedIndex].text;
                    document.getElementById('raja_district_id').value = distSel.value;
                }
                if (villSel && villSel.selectedIndex > 0) {
                    document.getElementById('village_name').value = villSel.options[villSel.selectedIndex].text;
                }

                const failField = (tabId, el, message, openRole = false) => {
                    activateTab(tabId);
                    if (openRole) {
                        const trigger = document.getElementById('roleTriggerBtn');
                        const menu = document.getElementById('roleDropdownMenu');
                        if (trigger) trigger.classList.add('active');
                        if (menu) menu.style.display = 'block';
                    }
                    setTimeout(() => {
                        if (el) {
                            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                            if (typeof el.focus === 'function') el.focus();
                        }
                    }, 80);
                    showProfileToast(message, 'error');
                    return false;
                };

                const storeName = form.querySelector('input[name="store_name"]');
                if (!storeName || !storeName.value.trim()) {
                    return failField('tab-identity', storeName, 'Nama Creator / Perusahaan wajib diisi.');
                }
                const ownerName = form.querySelector('input[name="owner_name"]');
                if (!ownerName || !ownerName.value.trim()) {
                    return failField('tab-identity', ownerName, 'Nama Pemilik (sesuai kartu identitas) wajib diisi.');
                }
                const ageEl = form.querySelector('input[name="age"]');
                const ageVal = parseInt(ageEl?.value || '0', 10);
                if (!ageEl || isNaN(ageVal) || ageVal < 10 || ageVal > 100) {
                    return failField('tab-identity', ageEl, 'Usia wajib diisi antara 10 hingga 100 tahun.');
                }
                const occEl = form.querySelector('select[name="occupation_status"]');
                if (!occEl || !occEl.value) {
                    return failField('tab-identity', occEl, 'Profesi / Status Aktivitas wajib dipilih.');
                }
                const slugEl = form.querySelector('input[name="store_slug"]');
                if (!slugEl || !slugEl.value.trim()) {
                    return failField('tab-identity', slugEl, 'Username & Slug URL wajib diisi.');
                }
                const creatorType = document.getElementById('creatorTypeInput')?.value;
                if (!creatorType) {
                    return failField('tab-identity', document.getElementById('roleTriggerBtn'), 'Silakan pilih Tipe / Peran Creator Anda terlebih dahulu.', true);
                }
                const descEl = document.getElementById('storeDescTextarea');
                const descLen = (descEl?.value || '').trim().length;
                if (descLen < 40) {
                    return failField('tab-identity', descEl, `Deskripsi Profil minimal 40 karakter (saat ini ${descLen} karakter).`);
                }
                if (descLen > 300) {
                    return failField('tab-identity', descEl, 'Deskripsi Profil maksimal 300 karakter.');
                }
                const provName = document.getElementById('province_name')?.value.trim();
                if (!provName) {
                    return failField('tab-location', provSel, 'Provinsi pada tab Lokasi wajib dipilih.');
                }
                const cityName = document.getElementById('city_name')?.value.trim();
                if (!cityName) {
                    return failField('tab-location', citySel, 'Kabupaten / Kota pada tab Lokasi wajib dipilih.');
                }
                const addrEl = form.querySelector('textarea[name="address"]');
                if (!addrEl || addrEl.value.trim().length < 5) {
                    return failField('tab-location', addrEl, 'Alamat Lengkap pada tab Lokasi minimal 5 karakter.');
                }
                return true;
            }

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (!validateProfileFormBeforeSubmit()) return;

                if (saveBtn) {
                    saveBtn.disabled = true;
                    saveBtn.innerHTML = '<span class="spinner"></span> Menyimpan...';
                }

                try {
                    const slots = [
                        { input: 'avatar', maxW: 800, maxH: 800 },
                        { input: 'store_banner_1', maxW: 1200, maxH: 600 },
                        { input: 'store_banner_2', maxW: 1200, maxH: 600 },
                    ];
                    for (const slot of slots) {
                        const el = form.querySelector(`input[name="${slot.input}"]`);
                        if (el?.files?.[0]) {
                            try {
                                const compressed = await compressImage(el.files[0], slot.maxW, slot.maxH);
                                const dt = new DataTransfer();
                                dt.items.add(compressed);
                                el.files = dt.files;
                            } catch (imgErr) {
                                console.warn('Compress skip for ' + slot.input, imgErr);
                            }
                        }
                    }
                } catch (err) {
                    console.error(err);
                }

                HTMLFormElement.prototype.submit.call(form);
            });

            // ── GPS Location Auto-Detect (prioritas GPS akurat, bukan IP) ─────────
            window.detectGpsLocation = async function () {
                const btn = document.getElementById('btnDetectGps');
                const badge = document.getElementById('gpsStatusBadge');

                const setBtn = (txt, dis = false) => { if (btn) { btn.disabled = dis; btn.innerText = txt; } };
                const setBadge = (bg, color, border, html) => {
                    if (!badge) return;
                    badge.style.display = 'block'; badge.style.background = bg;
                    badge.style.color = color; badge.style.border = '1px solid ' + border;
                    badge.innerHTML = html;
                };
                setBtn('Mendeteksi...', true);
                setBadge('#F8FAFC', '#475569', '#E2E8F0', 'Mengisi alamat otomatis...');

                // ── Tabel Mapping nama provinsi EN → ID (sesuai nama di emsifa API) ──
                const EN_ID = {
                    'aceh': true, 'nanggroe aceh darussalam': 'aceh',
                    'north sumatra': 'sumatera utara', 'sumatera utara': true,
                    'west sumatra': 'sumatera barat', 'sumatera barat': true,
                    'riau': true, 'riau islands': 'kepulauan riau', 'kepulauan riau': true,
                    'jambi': true, 'south sumatra': 'sumatera selatan', 'sumatera selatan': true,
                    'bengkulu': true, 'lampung': true,
                    'bangka belitung islands': 'kepulauan bangka belitung',
                    'bangka belitung': 'kepulauan bangka belitung', 'kepulauan bangka belitung': true,
                    'jakarta': 'dki jakarta', 'dki jakarta': true,
                    'special capital region of jakarta': 'dki jakarta',
                    'west java': 'jawa barat', 'jawa barat': true,
                    'central java': 'jawa tengah', 'jawa tengah': true,
                    'east java': 'jawa timur', 'jawa timur': true,
                    'yogyakarta': 'di yogyakarta', 'di yogyakarta': true,
                    'special region of yogyakarta': 'di yogyakarta',
                    'banten': true, 'bali': true,
                    'west nusa tenggara': 'nusa tenggara barat', 'nusa tenggara barat': true,
                    'east nusa tenggara': 'nusa tenggara timur', 'nusa tenggara timur': true,
                    'west kalimantan': 'kalimantan barat', 'kalimantan barat': true,
                    'central kalimantan': 'kalimantan tengah', 'kalimantan tengah': true,
                    'south kalimantan': 'kalimantan selatan', 'kalimantan selatan': true,
                    'east kalimantan': 'kalimantan timur', 'kalimantan timur': true,
                    'north kalimantan': 'kalimantan utara', 'kalimantan utara': true,
                    'north sulawesi': 'sulawesi utara', 'sulawesi utara': true,
                    'gorontalo': true, 'central sulawesi': 'sulawesi tengah', 'sulawesi tengah': true,
                    'west sulawesi': 'sulawesi barat', 'sulawesi barat': true,
                    'south sulawesi': 'sulawesi selatan', 'sulawesi selatan': true,
                    'southeast sulawesi': 'sulawesi tenggara', 'sulawesi tenggara': true,
                    'maluku': true, 'north maluku': 'maluku utara', 'maluku utara': true,
                    'west papua': 'papua barat', 'papua barat': true, 'papua': true,
                    'central papua': 'papua tengah', 'south papua': 'papua selatan',
                    'papua highlands': 'papua pegunungan', 'southwest papua': 'papua barat daya',
                };

                /** Translate nama EN → ID jika ada di mapping */
                function translateName(name) {
                    const k = name.toLowerCase().trim();
                    const v = EN_ID[k];
                    return (v === true) ? k : (v || k);
                }

                /** Pilih option <select> berdasarkan nama (support ID + EN), returns value atau null */
                function selectByName(selectEl, rawName) {
                    if (!selectEl || !rawName) return null;
                    const mapped = translateName(rawName);
                    const orig = rawName.toLowerCase().trim();

                    let best = null, bestScore = 0;
                    for (const opt of selectEl.options) {
                        if (!opt.value) continue;
                        const hay = opt.text.toLowerCase()
                            .replace(/^(kota|kabupaten|kab\.?|kep\.?)\s+/, '').trim();
                        const hayRaw = opt.text.toLowerCase().trim();

                        // Exact match
                        if (hay === mapped || hayRaw === mapped || hay === orig || hayRaw === orig) {
                            opt.selected = true;
                            selectEl.dispatchEvent(new Event('change'));
                            return opt.value;
                        }
                        // Contains (mapped)
                        let score = 0;
                        if (hay.includes(mapped) || mapped.includes(hay)) score = hay.length * 2;
                        else if (hay.includes(orig) || orig.includes(hay)) score = hay.length;
                        if (score > bestScore) { bestScore = score; best = opt; }
                    }
                    if (best) {
                        best.selected = true;
                        selectEl.dispatchEvent(new Event('change'));
                        return best.value;
                    }
                    return null;
                }

                /** Tunggu select punya min opsi, max maxMs ms */
                async function waitOpts(sel, min = 2, maxMs = 8000) {
                    let t = 0;
                    while (sel.options.length < min && t < maxMs) {
                        await new Promise(r => setTimeout(r, 250)); t += 250;
                    }
                    return sel.options.length >= min;
                }

                /** Isi Provinsi → Kota → Kecamatan → opsional Kelurahan */
                async function fillDropdowns(stateName, cityName, distName = '', villName = '') {
                    if (!await waitOpts(provSel, 2, 8000)) return;
                    const provVal = selectByName(provSel, stateName);
                    if (!provVal) return;
                    document.getElementById('province_name').value =
                        provSel.options[provSel.selectedIndex]?.text || stateName;

                    if (!cityName) return;
                    if (!await waitOpts(citySel, 2, 8000)) return;
                    const cityVal = selectByName(citySel, cityName);
                    if (cityVal) {
                        document.getElementById('city_name').value =
                            citySel.options[citySel.selectedIndex]?.text || cityName;
                    }
                    if (distName && await waitOpts(distSel, 2, 5000)) {
                        const distVal = selectByName(distSel, distName);
                        if (distVal) {
                            document.getElementById('subdistrict_name').value =
                                distSel.options[distSel.selectedIndex]?.text || distName;
                            // Load villages after district is selected
                            if (villName && await waitOpts(villSel, 2, 5000)) {
                                const villVal = selectByName(villSel, villName);
                                if (villVal) {
                                    document.getElementById('village_name').value =
                                        villSel.options[villSel.selectedIndex]?.text || villName;
                                }
                            }
                        }
                    }
                }

                // ═══════════════════════════════════════════════════════════════════
                // DETEKSI LOKASI GPS (WAJIB MINTA IZIN AKSES GPS BROWSER)
                // ═══════════════════════════════════════════════════════════════════
                if (!navigator.geolocation) {
                    setBadge('#FEF2F2', '#991B1B', '#FECACA', '✕ Browser ini tidak mendukung fitur lokasi GPS.');
                    setBtn('Coba Lagi');
                    return;
                }

                // Tampilkan status meminta izin GPS
                setBadge('#EFF6FF', '#1D4ED8', '#BFDBFE',
                    '📡 <strong>Meminta Izin Lokasi GPS...</strong> Harap klik "Allow" atau "Izinkan" pada pop-up izin lokasi browser Anda.');

                navigator.geolocation.getCurrentPosition(
                    async function (pos) {
                        // GPS DISETUJUI & BERHASIL DIDAPATKAN
                        const lat = pos.coords.latitude;
                        const lng = pos.coords.longitude;
                        if (document.getElementById('latitude')) document.getElementById('latitude').value = lat;
                        if (document.getElementById('longitude')) document.getElementById('longitude').value = lng;

                        setBadge('#EFF6FF', '#1E40AF', '#BFDBFE',
                            '📍 <strong>Koordinat GPS Diterima!</strong> Sedang menyinkronkan nama jalan, kelurahan, kecamatan, dan kota...');

                        try {
                            // Reverse geocoding presisi Bahasa Indonesia
                            const res = await fetch(
                                `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&accept-language=id&zoom=18&addressdetails=1`
                            );
                            const data = await res.json();
                            if (data?.address) {
                                const a = data.address;
                                const stateName = a.state || a.province || a.region || '';
                                const cityName = a.city || a.regency || a.county || a.town || '';
                                const distName = a.city_district || a.suburb || a.district || '';
                                const villName = a.village || a.neighbourhood || a.quarter || a.hamlet || a.suburb || '';
                                const postCode = a.postcode || '';

                                // Susun alamat lengkap detail level jalan
                                const parts = [
                                    a.road,
                                    a.house_number ? 'No. ' + a.house_number : null,
                                    a.neighbourhood && a.neighbourhood !== villName ? a.neighbourhood : null,
                                    villName,
                                    distName && distName !== villName ? distName : null,
                                    cityName,
                                    stateName,
                                    postCode
                                ].filter(Boolean);
                                const fullAddr = parts.length > 2 ? parts.join(', ') : (data.display_name || parts.join(', '));
                                const af = document.querySelector('textarea[name="address"]');
                                if (af && fullAddr) af.value = fullAddr;

                                // Isi Kode Pos
                                if (postCode) {
                                    const pcEl = document.getElementById('postal_code');
                                    if (pcEl) pcEl.value = postCode;
                                }

                                // Sinkronkan dropdown wilayah otomatis
                                await fillDropdowns(stateName, cityName, distName, villName);

                                setBadge('#F0FDF4', '#15803D', '#BBF7D0',
                                    '✔ <strong>Alamat Berhasil Terisi Akurat via GPS!</strong> (Provinsi, Kota, Kecamatan, Kelurahan &amp; Alamat jalan telah disinkronkan). Anda dapat mengeditnya jika diperlukan.');
                                setBtn('Isi Ulang Alamat Otomatis');
                            } else {
                                throw new Error('Data alamat tidak ditemukan');
                            }
                        } catch (err) {
                            // Fallback jika reverse nominatim terkendala rate-limit
                            setBadge('#FEF3C7', '#92400E', '#FDE68A',
                                '✔ Koordinat GPS perangkat Anda berhasil disimpan (' + lat.toFixed(5) + ', ' + lng.toFixed(5) + '). Silakan periksa dropdown kota/kabupaten.');
                            setBtn('Isi Ulang Alamat Otomatis');
                        }
                    },
                    function (error) {
                        // JIKA IZIN DITOLAK ATAU GPS NONAKTIF
                        if (error.code === error.PERMISSION_DENIED) {
                            setBadge('#FEF2F2', '#991B1B', '#FECACA',
                                '✕ <strong>Izin Akses Lokasi GPS Ditolak!</strong> Harap izinkan akses lokasi pada ikon gembok / pengaturan browser Anda, lalu klik tombol ini kembali.');
                        } else if (error.code === error.TIMEOUT) {
                            setBadge('#FEF2F2', '#991B1B', '#FECACA',
                                '✕ <strong>Waktu Pencarian GPS Habis.</strong> Pastikan GPS pada perangkat HP / laptop Anda telah diaktifkan, lalu coba lagi.');
                        } else {
                            setBadge('#FEF2F2', '#991B1B', '#FECACA',
                                '✕ <strong>Gagal Mengakses GPS:</strong> ' + (error.message || 'Perangkat tidak merespons. Periksa pengaturan lokasi perangkat Anda.'));
                        }
                        setBtn('Coba Lagi');
                    },
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            };



            // Silently capture coordinates if browser allows
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function (pos) {
                    if (document.getElementById('latitude')) document.getElementById('latitude').value = pos.coords.latitude;
                    if (document.getElementById('longitude')) document.getElementById('longitude').value = pos.coords.longitude;
                }, function () { }, { timeout: 5000 });
            }

        });
    </script>
@endsection