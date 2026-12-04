@extends('creator.layout')
@section('title', 'Ticket System Management · Creator Studio')
@section('page_title', 'Ticket System Management')

@section('topbar_actions')
    <a href="{{ route('creator.app.index') }}"
        style="display:inline-flex; align-items:center; gap:0.4rem; padding:0.45rem 0.95rem; font-size:0.8rem; font-weight:700; color:#475569; background:#ffffff; border:1.5px solid #e2e8f0; border-radius:999px; text-decoration:none; transition:all 0.15s ease; font-family:'Montserrat',sans-serif; box-shadow:0 2px 6px rgba(0,0,0,0.03);"
        onmouseover="this.style.borderColor='#1eb349';this.style.color='#166534';"
        onmouseout="this.style.borderColor='#e2e8f0';this.style.color='#475569';">
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
            <polyline points="15 18 9 12 15 6" />
        </svg>
        Kembali ke Aplikasi
    </a>
@endsection

@section('styles')
    <style>
        /* ── Keyframes ── */
        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(6px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.4;
            }
        }

        /* ── Bright Light Gray Scrollbar ── */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-button {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
        }

        ::-webkit-scrollbar-corner {
            background: transparent !important;
        }

        ::-webkit-scrollbar-track {
            background: #f8fafc;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
            border: 2px solid #f8fafc;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        * {
            scrollbar-width: auto;
            scrollbar-color: #cbd5e1 #f8fafc;
        }

        @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap');

        .bio-layout,
        .bio-layout *,
        .scanner-mobile-top-header,
        .scanner-bottom-nav-wrap,
        .scanner-modal,
        .menu-hub-container,
        .event-profile-modal,
        .event-profile-modal * {
            font-family: 'Montserrat', sans-serif !important;
        }

        .bio-layout {
            display: flex;
            gap: 1.5rem;
            align-items: flex-start;
            font-family: 'Montserrat', sans-serif !important;
        }

        .bio-sidebar-wrapper {
            width: 68px;
            flex-shrink: 0;
            position: relative;
        }

        .bio-sidebar {
            width: 68px;
            background: #ffffff;
            border-radius: 20px;
            padding: 0.9rem 0.5rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1.5px solid #e2e8f0;
            position: sticky;
            top: 1.5rem;
            z-index: 100;
            transition: width 0.28s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.28s ease, border-color 0.2s ease;
            overflow: hidden;
            box-sizing: border-box;
            white-space: nowrap;
        }

        .bio-sidebar:hover {
            width: 250px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
            border-color: #cbd5e1;
        }

        .bio-tabs-list {
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            width: 100%;
        }

        .bio-content {
            flex: 1;
            min-width: 0;
            max-width: 100%;
        }

        /* ── Home Hero Desktop Row (Side-by-side Calendar + Event Card) ── */
        .home-hero-row {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.25rem;
            margin-bottom: 1.25rem;
            align-items: stretch;
        }

        @media (min-width: 992px) {
            .home-hero-row {
                grid-template-columns: 365px 1fr;
            }
        }

        .home-calendar-month-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 22px;
            padding: 1.15rem 1.25rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .home-calendar-month-card .cal-day-cell {
            aspect-ratio: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            position: relative;
            transition: all 0.15s ease;
            user-select: none;
            color: #1e293b;
            padding: 2px;
        }

        .home-calendar-month-card .cal-day-cell:hover:not(.is-other-month) {
            background: #f1f5f9;
        }

        .home-calendar-month-card .cal-day-cell.is-today {
            background: #1eb349 !important;
            color: #ffffff !important;
            font-weight: 700 !important;
            box-shadow: 0 3px 10px rgba(30, 179, 73, 0.35);
        }

        .home-calendar-month-card .cal-day-cell.is-event {
            background: #f0fdf4;
            border: 1.5px solid #86efac;
            color: #15803d;
            font-weight: 700;
        }

        .home-calendar-month-card .cal-day-cell.is-other-month {
            color: #cbd5e1;
            cursor: default;
        }

        .home-calendar-month-card .cal-event-dot {
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: #16a34a;
            position: absolute;
            bottom: 3px;
        }

        .home-calendar-month-card .cal-day-cell.is-today .cal-event-dot {
            background: #ffffff;
        }

        /* ── TAB BUTTONS (Dynamic Collapsible Sidebar) ── */
        .tab-btn {
            width: 100%;
            height: 46px;
            display: flex;
            align-items: center;
            border: 1.5px solid transparent;
            background: transparent;
            color: #64748b;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.84rem;
            font-weight: 600;
            border-radius: 14px;
            cursor: pointer;
            text-align: left;
            transition: all 0.2s ease;
            text-decoration: none;
            padding: 0;
            overflow: hidden;
            box-sizing: border-box;
        }

        .tab-icon-wrap {
            width: 48px;
            min-width: 48px;
            height: 46px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .tab-text-full {
            opacity: 0;
            max-width: 0;
            overflow: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, max-width 0.25s ease;
            font-size: 0.84rem;
            white-space: nowrap;
        }

        .tab-badge {
            opacity: 0;
            max-width: 0;
            overflow: hidden;
            pointer-events: none;
            transition: opacity 0.2s ease, max-width 0.25s ease;
            white-space: nowrap;
        }

        .bio-sidebar:hover .tab-text-full {
            opacity: 1;
            max-width: 160px;
            pointer-events: auto;
        }

        .bio-sidebar:hover .tab-badge {
            opacity: 1;
            max-width: 70px;
            margin-right: 0.6rem;
            pointer-events: auto;
        }

        .tab-btn:hover {
            background: #f0fdf4;
            color: #1eb349;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            color: #ffffff !important;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(30, 179, 73, 0.3);
        }

        .tab-btn.active svg {
            stroke: #ffffff !important;
        }

        /* ── UNIFORM LIGHT CARDS ── */
        .prof-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1.5px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02);
            margin-bottom: 1.5rem;
            overflow: hidden;
            max-width: 100%;
            box-sizing: border-box;
        }

        .prof-card-head {
            padding: 1.25rem 1.5rem;
            border-bottom: 1.5px solid #f1f5f9;
            font-size: 0.92rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
            background: #ffffff;
        }

        .form-body {
            padding: 1.5rem;
            max-width: 100%;
            box-sizing: border-box;
        }

        /* ── SCANNER 2-COLUMN WORKSPACE (COMPACT & PROPORTIONAL) ── */
        .scanner-workspace-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 1.25rem;
            align-items: stretch;
            margin-top: 0.25rem;
        }

        @media (max-width: 991px) {
            .scanner-workspace-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }

        @media (max-width: 768px) {

            /* Khusus Mobile: Info hasil scan tampil sebagai pop up modal, bukan di bawah kamera */
            .scanner-data-col {
                display: none !important;
            }
        }

        .scanner-camera-col {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .scanner-data-col {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* ── SCANNER VIEWPORT (SHARP & PROPORTIONAL — NO BLUR) ── */
        #reader {
            width: 100% !important;
            max-width: 100% !important;
            border-radius: 18px !important;
            overflow: hidden !important;
            border: 2px dashed #bbf7d0 !important;
            background: #0f172a !important;
            padding: 0.65rem !important;
            text-align: center;
            margin: 0 !important;
            box-sizing: border-box !important;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        /* VIDEO: JANGAN pakai object-fit:cover / max-height ketat = penyebab BLUR */
        #reader video {
            width: 100% !important;
            height: auto !important;
            max-height: 420px !important;
            object-fit: contain !important;
            border-radius: 14px !important;
            display: block !important;
            margin: 0 auto !important;
        }

        /* Mirror mode toggle via class */
        #reader.mirror-on video {
            transform: scaleX(-1) !important;
        }

        #reader__scan_region {
            border-radius: 14px !important;
            overflow: hidden !important;
            background: #020617 !important;
        }

        #reader__scan_region img {
            max-height: 240px !important;
            object-fit: contain !important;
        }

        #reader__dashboard {
            padding: 0.6rem 0.5rem 0.25rem !important;
            background: #ffffff !important;
            border-radius: 14px !important;
            margin-top: 0.5rem !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        #reader select {
            height: 40px;
            padding: 0 2rem 0 0.85rem;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0 !important;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            margin: 0.35rem 0;
            cursor: pointer;
            transition: all 0.2s;
            max-width: 100% !important;
            width: 100% !important;
            box-sizing: border-box !important;
            display: block;
        }

        #reader select:focus {
            border-color: #1eb349 !important;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
        }

        #reader button {
            height: 40px;
            padding: 0 1.25rem !important;
            border-radius: 999px !important;
            background: linear-gradient(135deg, #1eb349, #a5cf37) !important;
            border: none !important;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 700;
            color: #ffffff !important;
            cursor: pointer;
            margin: 0.35rem auto;
            box-shadow: 0 4px 14px rgba(30, 179, 73, 0.35) !important;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            text-decoration: none !important;
            max-width: 100% !important;
        }

        /* ── REAL-TIME SMART GUIDANCE OVERLAY (Pencahayaan & Jarak QR Presisi) ── */
        .smart-guide-banner {
            margin-bottom: 0.65rem;
            padding: 0.55rem 0.85rem;
            border-radius: 12px;
            font-size: 0.76rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.55rem;
            transition: all 0.25s ease;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.03);
        }

        .smart-guide-banner.guide-dark {
            background: #fffbeb !important;
            border-color: #fde68a !important;
            color: #b45309 !important;
        }

        .smart-guide-banner.guide-glare {
            background: #fef2f2 !important;
            border-color: #fecaca !important;
            color: #b91c1c !important;
        }

        .smart-guide-banner.guide-far {
            background: #fff7ed !important;
            border-color: #fed7aa !important;
            color: #c2410c !important;
        }

        .smart-guide-banner.guide-close {
            background: #fff7ed !important;
            border-color: #fed7aa !important;
            color: #c2410c !important;
        }

        .smart-guide-banner.guide-optimal {
            background: #f0fdf4 !important;
            border-color: #86efac !important;
            color: #15803d !important;
        }

        /* ── SCANNER RESULT PANEL (RIGHT COLUMN COMPACT) ── */
        .scanner-result-panel {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 1.25rem;
            height: 100%;
            min-height: 360px;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            transition: all 0.25s ease;
            position: relative;
            overflow: hidden;
        }

        .scanner-result-panel.status-valid {
            border-color: #86efac;
            background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 100%);
            box-shadow: 0 8px 30px rgba(34, 197, 94, 0.14);
        }

        .scanner-result-panel.status-used {
            border-color: #fde68a;
            background: linear-gradient(180deg, #fffbeb 0%, #ffffff 100%);
            box-shadow: 0 8px 30px rgba(245, 158, 11, 0.14);
        }

        .scanner-result-panel.status-invalid {
            border-color: #fca5a5;
            background: linear-gradient(180deg, #fef2f2 0%, #ffffff 100%);
            box-shadow: 0 8px 30px rgba(239, 68, 68, 0.14);
        }

        .form-input-code {
            height: 44px;
            padding: 0 1rem;
            border: 1.5px solid #e2e8f0;
            border-radius: 12px 0 0 12px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.83rem;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            flex: 1;
            min-width: 0;
            transition: all 0.2s;
            box-sizing: border-box;
        }

        .form-input-code:focus {
            border-color: #1eb349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
        }

        .btn-submit-scan {
            height: 44px;
            padding: 0 1.25rem;
            border-radius: 0 12px 12px 0;
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            border: none;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.83rem;
            font-weight: 700;
            color: #ffffff;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(30, 179, 73, 0.2);
        }

        /* ── FILTER PANEL ── */
        .filter-panel {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 1.15rem;
            margin-bottom: 1.5rem;
        }

        /* ── ATTENDANCE HEADER (DESKTOP) ── */
        .attendance-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .att-head-left {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 700;
            font-size: 0.95rem;
            color: #0f172a;
        }

        .att-head-title {
            white-space: nowrap;
        }

        .att-head-extra {
            color: #64748b;
            font-weight: 500;
            font-size: 0.85rem;
            white-space: nowrap;
        }

        .att-head-extra::before {
            content: '·';
            margin-right: 0.4rem;
            color: #cbd5e1;
        }

        .att-head-actions {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }

        .att-cache-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 999px;
            font-size: 0.75rem;
            color: #166534;
            font-weight: 700;
            white-space: nowrap;
        }

        .cache-green-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #16a34a;
            display: inline-block;
            flex-shrink: 0;
        }

        .cache-pill-text {
            display: inline;
        }

        .btn-export-sm {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 0.4rem 0.9rem;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 700;
            color: #334155;
            text-decoration: none;
            transition: all 0.18s;
            white-space: nowrap;
        }

        .btn-export-sm:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            color: #0f172a;
        }

        /* ─── EXPORT DROPDOWN MENU ─── */
        .export-dropdown-wrap {
            position: relative;
            display: inline-block;
        }
        .export-menu-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: calc(100% + 6px);
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 12px 36px rgba(15, 23, 42, 0.12);
            min-width: 250px;
            z-index: 200;
            overflow: hidden;
            padding: 6px;
            animation: exportFadeIn 0.18s ease-out;
        }
        @keyframes exportFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .export-menu-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 12px;
            border-radius: 10px;
            text-decoration: none;
            color: #0f172a;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.15s ease;
        }
        .export-menu-item:hover {
            background: #f8fafc;
        }

        /* ─── VISITOR CARDS (CARD TERPISAH PER PENGUNJUNG) ─── */
        .attendance-cards-wrap {
            display: flex;
            flex-direction: column;
            gap: 0.65rem;
        }
        .visitor-card {
            background: #ffffff;
            border: 1.5px solid #f1f5f9;
            border-radius: 16px;
            padding: 0.85rem 1.15rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
        }
        .visitor-card:hover {
            border-color: #cbd5e1;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(0,0,0,0.04);
        }
        .visitor-card-main {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
            flex: 1;
        }
        .visitor-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            border: 1.5px solid #bbf7d0;
            color: #16a34a;
            font-weight: 800;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .visitor-info {
            min-width: 0;
        }
        .visitor-name {
            font-size: 0.88rem;
            font-weight: 600;
            color: #0f172a;
            line-height: 1.35;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .visitor-meta {
            display: flex;
            align-items: center;
            gap: 6px;
            margin-top: 3px;
            font-size: 0.75rem;
            color: #64748b;
            flex-wrap: wrap;
        }
        .visitor-code {
            font-family: monospace;
            font-weight: 700;
            color: #0f172a;
            background: #f8fafc;
            padding: 1px 6px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            font-size: 0.72rem;
        }
        .visitor-dot {
            color: #cbd5e1;
        }
        .visitor-event {
            color: #64748b;
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            max-width: 220px;
        }
        .visitor-card-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-shrink: 0;
        }
        .btn-view-visitor {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #ffffff;
            color: #0f172a;
            border: 1.5px solid #e2e8f0;
            padding: 0.45rem 0.95rem;
            border-radius: 10px;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
        .btn-view-visitor:hover {
            background: #0f172a;
            color: #ffffff;
            border-color: #0f172a;
            box-shadow: 0 4px 10px rgba(15,23,42,0.15);
        }
        .btn-view-visitor:active {
            transform: scale(0.95);
        }

        /* ─── MODAL DETAIL TIKET ─── */
        .ticket-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            z-index: 100050;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            animation: modalFadeIn 0.2s ease-out;
        }
        @keyframes modalFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .ticket-modal-card {
            background: #ffffff;
            border-radius: 20px;
            max-width: 480px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.16);
            border: 1px solid #e2e8f0;
            padding: 1.25rem 1.35rem;
            box-sizing: border-box;
            animation: cardScaleIn 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
            font-family: 'Montserrat', sans-serif;
        }
        @media (max-width: 480px) {
            .ticket-modal-card {
                padding: 1rem;
                border-radius: 18px;
                max-width: 95vw;
            }
        }
        @keyframes cardScaleIn {
            from { transform: scale(0.95) translateY(10px); opacity: 0; }
            to { transform: scale(1) translateY(0); opacity: 1; }
        }
        .ticket-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.9rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #f1f5f9;
        }
        .ticket-modal-close {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .ticket-modal-close:hover {
            background: #fee2e2;
            color: #ef4444;
            border-color: #fca5a5;
        }
        .detail-field-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 0.6rem 0.85rem;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .detail-field-label {
            font-size: 0.68rem;
            font-weight: 500;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .detail-field-value {
            font-size: 0.84rem;
            font-weight: 500;
            color: #1e293b;
            word-break: break-all;
        }
        .ticket-modal-footer {
            margin-top: 1.15rem;
            padding-top: 0.9rem;
            border-top: 1px solid #f1f5f9;
        }
        .btn-modal-close-wide {
            width: 100%;
            height: 42px;
            border-radius: 999px;
            background: #0f172a;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.85rem;
            border: none;
            cursor: pointer;
            font-family: 'Montserrat', sans-serif;
            transition: all 0.15s ease;
        }
        .btn-modal-close-wide:hover {
            background: #1e293b;
        }

        @media (max-width: 640px) {
            .visitor-card {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
                gap: 0.5rem;
                padding: 0.65rem 0.85rem;
            }
            .visitor-card-main {
                min-width: 0;
                flex: 1;
            }
            .visitor-card-actions {
                flex-shrink: 0;
                gap: 0.4rem;
                border-top: none;
                padding-top: 0;
                width: auto;
            }
            .btn-view-visitor {
                width: 34px;
                height: 34px;
                padding: 0;
                border-radius: 10px;
                justify-content: center;
            }
            .btn-view-visitor span { display: none; }
        }

        /* ─── ICON-ONLY STATUS BUTTON ─── */
        .btn-status-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            background: #f8fafc;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            font-family: 'Montserrat', sans-serif;
            padding: 0;
        }
        .btn-status-icon.hadir {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #16a34a;
        }
        .btn-status-icon.belum {
            background: #fff7ed;
            border-color: #fed7aa;
            color: #ea580c;
        }
        .btn-status-icon.cancelled {
            background: #fef2f2;
            border-color: #fecaca;
            color: #dc2626;
        }
        .btn-detail-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            border: 1.5px solid #e2e8f0;
            background: #0f172a;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s ease;
            padding: 0;
        }
        .btn-detail-icon:hover {
            background: #1e293b;
        }

        /* ─── VARIANT MINI CHIPS (COMPACT & REAKTIF) ─── */
        .variant-chips-wrap {
            margin-top: 0.75rem;
            padding-top: 0.65rem;
            border-top: 1px dashed #e2e8f0;
        }
        .variant-chips-scroll {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            overflow-x: auto;
            padding-bottom: 2px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .variant-chips-scroll::-webkit-scrollbar {
            display: none;
        }
        .variant-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 999px;
            padding: 0.3rem 0.65rem;
            font-size: 0.75rem;
            white-space: nowrap;
            flex-shrink: 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
            transition: all 0.15s ease;
        }
        .variant-chip-name {
            font-weight: 700;
            color: #0f172a;
        }
        .variant-chip-badge {
            background: #f1f5f9;
            color: #0f172a;
            font-weight: 800;
            font-size: 0.7rem;
            padding: 1px 6px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
        }
        .variant-chip-badge.has-sold {
            background: #f0fdf4;
            color: #16a34a;
            border-color: #bbf7d0;
        }
        .variant-chip-rem {
            font-size: 0.68rem;
            color: #64748b;
            font-weight: 500;
        }

        /* ─── FILTER 1-ROW GRID ─── */
        .filter-selects-row {
            display: grid !important;
            grid-template-columns: 1fr 1fr !important;
            gap: 0.5rem !important;
            width: 100% !important;
        }
        .filter-selects-row .filter-select-wrap {
            width: 100% !important;
            min-width: 0 !important;
        }
        .filter-selects-row .filter-select {
            width: 100% !important;
            min-width: 0 !important;
            text-overflow: ellipsis !important;
            white-space: nowrap !important;
            overflow: hidden !important;
        }

        .filter-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            align-items: center;
        }

        .filter-search-wrap {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex: 2 1 260px;
            min-width: 0;
        }

        .filter-select-wrap {
            flex: 1 1 150px;
            min-width: 130px;
        }

        .input-icon-wrap {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .input-icon-wrap svg.icon-left {
            position: absolute;
            left: 0.85rem;
            color: #64748b;
            pointer-events: none;
            flex-shrink: 0;
        }

        .filter-select,
        .filter-input {
            width: 100%;
            height: 44px;
            padding: 0 0.85rem 0 2.5rem;
            border-radius: 12px;
            border: 1.5px solid #e2e8f0;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.83rem;
            font-weight: 600;
            color: #0f172a;
            background: #ffffff;
            outline: none;
            transition: all 0.2s;
            box-sizing: border-box;

            appearance: none;
            -webkit-appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%64748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.85rem center;
            background-size: 16px;
        }

        .filter-input {
            padding-right: 0.85rem;
            background-image: none;
        }

        .filter-select:focus,
        .filter-input:focus {
            border-color: #1eb349;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
            background-color: #ffffff;
        }

        .btn-search {
            height: 44px;
            padding: 0 1.25rem;
            border-radius: 12px;
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            border: none;
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.83rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            box-shadow: 0 4px 12px rgba(30, 179, 73, 0.25);
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .btn-search:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(30, 179, 73, 0.35);
        }

        .btn-reset {
            height: 44px;
            padding: 0 0.9rem;
            border-radius: 12px;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            color: #64748b;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.8rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .btn-reset:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        /* ── DAFTAR CREW FORM (SEJAJAR & BALANCED) ── */
        .staff-add-grid {
            display: grid;
            grid-template-columns: 1.4fr 1.1fr 1.1fr auto;
            gap: 0.75rem;
            align-items: start;
        }

        /* ── DESKTOP: sembunyikan bottom navbar di layar lebar ── */
        @media (min-width: 992px) {
            .scanner-bottom-nav-wrap {
                display: none !important;
            }
        }

        .staff-field-group {
            display: flex;
            flex-direction: column;
            min-width: 0;
            position: relative;
        }

        .staff-field-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 0.35rem;
            height: 18px;
            line-height: 18px;
            font-family: 'Montserrat', sans-serif;
            white-space: nowrap;
        }

        .staff-btn-group {
            display: flex;
            flex-direction: column;
            padding-top: 0;
        }

        .staff-form-control {
            width: 100%;
            height: 42px;
            padding: 0 0.75rem;
            border: 1.5px solid #cbd5e1;
            border-radius: 9px;
            font-family: 'Montserrat', sans-serif !important;
            font-size: 0.78rem !important;
            font-weight: 600;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
            box-sizing: border-box;
        }

        .staff-form-control:focus {
            border-color: #1eb349;
            background-color: #ffffff;
            box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.12);
        }

        .staff-form-select {
            appearance: none !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            padding-right: 2.2rem !important;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 14px !important;
            cursor: pointer;
        }

        .staff-submit-btn {
            height: 42px;
            padding: 0 1.25rem;
            background: linear-gradient(135deg, #1eb349 0%, #a5cf37 100%);
            color: #ffffff;
            border: none;
            border-radius: 9px;
            font-family: 'Montserrat', sans-serif;
            font-size: 0.78rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            white-space: nowrap;
            box-shadow: 0 3px 10px rgba(30, 179, 73, 0.25);
            transition: all 0.2s ease;
            box-sizing: border-box;
        }

        .staff-submit-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(30, 179, 73, 0.35);
        }

        @media (max-width: 900px) {
            .staff-add-grid {
                grid-template-columns: 1fr;
                gap: 0.65rem;
            }

            .staff-submit-btn {
                width: 100%;
                margin-top: 0.15rem;
            }
        }

        /* ── STATS GRID (5 UNIFORM THEME CARDS) ── */
        .stat-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 0.85rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 1200px) {
            .stat-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stat-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 0.65rem;
            }
        }

        @media (max-width: 480px) {
            .stat-grid {
                grid-template-columns: 1fr;
            }
        }

        .stat-card {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: all 0.2s;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.02);
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.04);
            border-color: #cbd5e1;
        }

        .stat-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.6rem;
        }

        .stat-icon-bubble {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0fdf4;
            color: #1eb349;
            border: 1px solid #bbf7d0;
            flex-shrink: 0;
        }

        .stat-title {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #64748b;
        }

        .stat-val {
            font-size: 1.65rem;
            font-weight: 700;
            line-height: 1.1;
            letter-spacing: -0.02em;
            color: #0f172a;
        }

        .stat-sub {
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 0.4rem;
            color: #64748b;
        }

        .pill-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            border-radius: 99px;
            font-size: 0.72rem;
            font-weight: 700;
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        /* ── TABLE DESIGN ── */
        .table-container {
            width: 100%;
            overflow-x: auto;
            border-radius: 16px;
            border: 1.5px solid #e2e8f0;
            background: #ffffff;
        }

        .custom-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.83rem;
            text-align: left;
        }

        .custom-table th {
            background: #f8fafc;
            padding: 0.9rem 1.1rem;
            font-weight: 700;
            color: #475569;
            border-bottom: 1.5px solid #e2e8f0;
            white-space: nowrap;
            font-size: 0.76rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .custom-table td {
            padding: 0.95rem 1.1rem;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #1e293b;
        }

        .custom-table tr:last-child td {
            border-bottom: none;
        }

        .custom-table tr:hover {
            background: #f8fafc;
        }

        .badge-status {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.3rem 0.8rem;
            border-radius: 99px;
            font-size: 0.74rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .badge-used {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .badge-valid {
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e2e8f0;
        }

        .badge-cancelled {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .btn-action-sm {
            padding: 0.45rem 0.95rem;
            border-radius: 999px;
            font-size: 0.76rem;
            font-weight: 700;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            transition: all 0.2s;
            text-decoration: none;
        }

        .btn-toggle-checkin {
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            color: #ffffff;
            box-shadow: 0 3px 10px rgba(30, 179, 73, 0.25);
        }

        .btn-toggle-checkin:hover {
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(30, 179, 73, 0.35);
        }

        .btn-toggle-undo {
            background: #ffffff;
            color: #475569;
            border: 1.5px solid #e2e8f0;
        }

        .btn-toggle-undo:hover {
            background: #f8fafc;
            color: #0f172a;
        }

        .btn-export {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            color: #0f172a;
            padding: 0.5rem 1.1rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-export:hover {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #1eb349;
        }

        .tab-text-full {
            display: inline-block;
        }

        .tab-text-mob {
            display: none;
        }

        /* ── RESPONSIVE MOBILE FIXES ── */
        @media (max-width: 991px) {
            .bio-layout {
                flex-direction: column;
                width: 100%;
                gap: 0.75rem;
            }

            .bio-sidebar,
            .bio-sidebar-wrapper {
                display: none !important;
            }

            .bio-content {
                width: 100%;
                max-width: 100%;
                box-sizing: border-box;
                padding-bottom: 90px !important;
            }

            .prof-card {
                border-radius: 16px !important;
                margin-bottom: 0.85rem !important;
                border: 1.5px solid #f1f5f9 !important;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02) !important;
            }

            .prof-card-head {
                padding: 0.75rem 0.9rem !important;
                font-size: 0.86rem !important;
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                gap: 0.5rem !important;
                flex-direction: row !important;
                min-height: unset !important;
            }

            .form-body {
                padding: 0.75rem 0.85rem !important;
            }

            .prof-card-body {
                padding: 0.75rem 0.85rem !important;
            }

            .sidebar-info-card,
            .sidebar-tips-card {
                display: none !important;
            }

            .bio-tabs-list {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 3px;
                background: #f8fafc;
                padding: 3px;
                border-radius: 12px;
            }

            .tab-btn {
                flex-direction: column;
                justify-content: center;
                align-items: center;
                padding: 0.45rem 0.2rem;
                gap: 3px;
                border-radius: 8px;
                margin-bottom: 0;
                width: 100%;
            }

            .tab-btn svg {
                width: 18px;
                height: 18px;
            }

            .tab-text-full {
                display: none !important;
            }

            .tab-text-mob {
                display: block !important;
                font-size: 0.65rem;
                font-weight: 600;
                text-align: center;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                max-width: 100%;
            }

            /* ── TAB KEHADIRAN: Header Minimalis & Elegan ── */
            .attendance-card-head {
                display: flex !important;
                align-items: center !important;
                justify-content: space-between !important;
                flex-direction: row !important;
                padding: 0.75rem 0.85rem !important;
                border-bottom: 1.5px solid #f1f5f9 !important;
            }

            .att-head-left {
                display: flex !important;
                align-items: center !important;
                gap: 0.45rem !important;
                font-weight: 700 !important;
                font-size: 0.88rem !important;
                color: #0f172a !important;
            }

            .att-head-title {
                white-space: nowrap !important;
            }

            .att-head-extra {
                display: none !important;
            }

            .att-head-actions {
                display: flex !important;
                align-items: center !important;
                gap: 0.4rem !important;
            }

            .att-cache-pill {
                display: inline-flex !important;
                align-items: center !important;
                gap: 4px !important;
                padding: 3px 8px !important;
                background: #f0fdf4 !important;
                border: 1px solid #bbf7d0 !important;
                border-radius: 999px !important;
                font-size: 0.68rem !important;
                color: #166534 !important;
                font-weight: 700 !important;
            }

            .cache-green-dot {
                width: 6px !important;
                height: 6px !important;
                border-radius: 50% !important;
                background: #16a34a !important;
                display: inline-block !important;
            }

            .cache-pill-text {
                display: none !important;
            }

            .btn-export-sm {
                display: inline-flex !important;
                align-items: center !important;
                gap: 4px !important;
                padding: 0.35rem 0.65rem !important;
                background: #ffffff !important;
                border: 1.5px solid #e2e8f0 !important;
                border-radius: 8px !important;
                color: #0f172a !important;
                font-size: 0.72rem !important;
                font-weight: 700 !important;
                text-decoration: none !important;
                height: 30px !important;
                box-sizing: border-box !important;
                white-space: nowrap !important;
            }

            /* ── TAB KEHADIRAN: Filter Minimalis ── */
            .filter-panel {
                padding: 0.55rem 0.65rem !important;
                border-radius: 14px !important;
                background: #f8fafc !important;
                border: 1.5px solid #f1f5f9 !important;
                margin-bottom: 0.75rem !important;
            }

            .filter-grid {
                flex-direction: column !important;
                gap: 0.45rem !important;
            }

            .filter-search-wrap {
                width: 100% !important;
                flex: unset !important;
            }

            .filter-selects-row {
                display: grid !important;
                grid-template-columns: 1fr 1fr !important;
                gap: 0.4rem !important;
                width: 100% !important;
            }

            .filter-selects-row .filter-select-wrap {
                width: 100% !important;
                min-width: 0 !important;
                flex: unset !important;
            }

            .filter-selects-row .filter-select {
                width: 100% !important;
                min-width: 0 !important;
                text-overflow: ellipsis !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                font-size: 0.72rem !important;
                padding: 0 0.4rem 0 1.6rem !important;
            }

            .filter-select,
            .filter-input {
                height: 34px !important;
                font-size: 0.75rem !important;
                padding: 0 0.5rem 0 1.85rem !important;
                border-radius: 8px !important;
                border: 1px solid #cbd5e1 !important;
                background-color: #ffffff !important;
            }

            .filter-input {
                height: 38px !important;
                font-size: 0.78rem !important;
                padding: 0 0.5rem 0 2rem !important;
                border-radius: 10px !important;
                border: 1.5px solid #e2e8f0 !important;
                background-color: #ffffff !important;
            }

            .btn-reset {
                height: 38px !important;
                padding: 0 0.85rem !important;
                font-size: 0.76rem !important;
                font-weight: 700 !important;
                border-radius: 10px !important;
                background: #f1f5f9 !important;
                border: 1.5px solid #e2e8f0 !important;
                color: #475569 !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                box-sizing: border-box !important;
            }

            .filter-select {
                height: 38px !important;
                padding: 0 0.5rem 0 1.85rem !important;
                font-size: 0.76rem !important;
                border-radius: 10px !important;
                border: 1.5px solid #e2e8f0 !important;
                background-color: #ffffff !important;
            }

            .input-icon-wrap .icon-left {
                width: 14px !important;
                height: 14px !important;
                left: 0.5rem !important;
            }

            /* ── TAB KEHADIRAN: 2x2 Clean Minimalist Stat Cards (Never 1-Column) ── */
            .stat-grid {
                display: grid !important;
                grid-template-columns: repeat(2, 1fr) !important;
                gap: 0.45rem !important;
                margin-bottom: 0.75rem !important;
            }

            .stat-card {
                padding: 0.55rem 0.65rem !important;
                border-radius: 12px !important;
                border: 1.5px solid #f1f5f9 !important;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.02) !important;
            }

            .stat-head {
                margin-bottom: 0.25rem !important;
            }

            .stat-icon-bubble {
                width: 26px !important;
                height: 26px !important;
                border-radius: 7px !important;
            }

            .stat-icon-bubble svg {
                width: 13px !important;
                height: 13px !important;
            }

            .stat-title {
                font-size: 0.62rem !important;
                font-weight: 700 !important;
                color: #64748b !important;
                letter-spacing: 0.01em !important;
            }

            .stat-val {
                font-size: 1.15rem !important;
                font-weight: 700 !important;
                line-height: 1.15 !important;
                letter-spacing: -0.02em !important;
            }

            .stat-sub {
                font-size: 0.62rem !important;
                margin-top: 0.15rem !important;
                color: #64748b !important;
                white-space: nowrap !important;
                overflow: hidden !important;
                text-overflow: ellipsis !important;
            }

            .pill-badge {
                padding: 1px 6px !important;
                font-size: 0.62rem !important;
            }

            /* ── TAB KEHADIRAN: Responsive Mobile Card List ── */
            .table-container {
                border: none !important;
                background: transparent !important;
                overflow: visible !important;
                box-shadow: none !important;
            }

            .custom-table {
                border: none !important;
                background: transparent !important;
                display: block !important;
                width: 100% !important;
            }

            .custom-table thead {
                display: none !important;
            }

            .custom-table tbody {
                display: block !important;
                width: 100% !important;
            }

            .custom-table tr {
                display: grid !important;
                grid-template-columns: 1fr auto !important;
                gap: 0.35rem 0.5rem !important;
                align-items: center !important;
                background: #ffffff !important;
                border: 1.5px solid #f1f5f9 !important;
                border-radius: 14px !important;
                padding: 0.75rem 0.85rem !important;
                margin-bottom: 0.55rem !important;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02) !important;
            }

            .custom-table td {
                border: none !important;
                padding: 0 !important;
            }

            .custom-table td.row-index {
                display: none !important;
            }

            .custom-table td.row-code {
                grid-column: 1 / 2 !important;
                order: 1 !important;
                min-width: 0 !important;
                overflow: hidden !important;
            }

            .custom-table td.row-code span {
                white-space: nowrap !important;
                font-size: 0.74rem !important;
                font-family: monospace !important;
                font-weight: 700 !important;
                color: #0f172a !important;
                background: #f8fafc !important;
                padding: 0.22rem 0.55rem !important;
                border-radius: 8px !important;
                border: 1px solid #e2e8f0 !important;
                display: inline-block !important;
                letter-spacing: -0.01em !important;
            }

            .custom-table td.row-status {
                grid-column: 2 / 3 !important;
                order: 2 !important;
                text-align: right !important;
                white-space: nowrap !important;
            }

            .custom-table td.row-status .badge-status {
                font-size: 0.71rem !important;
                font-weight: 700 !important;
                padding: 0.22rem 0.6rem !important;
                border-radius: 8px !important;
                white-space: nowrap !important;
            }

            .custom-table .btn-toggle-checkin {
                background: linear-gradient(135deg, #1eb349 0%, #a5cf37 100%) !important;
                color: #ffffff !important;
                border: none !important;
                border-radius: 8px !important;
                padding: 0.38rem 0.85rem !important;
                font-size: 0.76rem !important;
                font-weight: 700 !important;
                box-shadow: 0 2px 8px rgba(30, 179, 73, 0.25) !important;
                display: inline-flex !important;
                align-items: center !important;
                gap: 0.35rem !important;
            }

            .custom-table .btn-toggle-undo {
                background: #fef2f2 !important;
                color: #dc2626 !important;
                border: 1.5px solid #fecaca !important;
                border-radius: 8px !important;
                padding: 0.38rem 0.85rem !important;
                font-size: 0.76rem !important;
                font-weight: 700 !important;
                display: inline-flex !important;
                align-items: center !important;
                gap: 0.35rem !important;
            }

            .custom-table td.row-holder {
                grid-column: 1 / 3 !important;
                order: 3 !important;
                padding-top: 0.15rem !important;
            }

            .custom-table td.row-event {
                grid-column: 1 / 3 !important;
                order: 4 !important;
                font-size: 0.74rem !important;
                color: #64748b !important;
            }

            .custom-table td.row-time {
                grid-column: 1 / 2 !important;
                order: 5 !important;
                padding-top: 0.2rem !important;
                font-size: 0.72rem !important;
            }

            .custom-table td.row-action {
                grid-column: 2 / 3 !important;
                order: 6 !important;
                text-align: right !important;
                padding-top: 0.2rem !important;
            }

            .btn-action-sm {
                padding: 0.35rem 0.65rem !important;
                font-size: 0.74rem !important;
                border-radius: 8px !important;
                font-weight: 700 !important;
            }

            /* ── TAB GATE: Gate Staff Pass Kompak di Mobile ── */
            .gate-event-card {
                padding: 0.75rem 0.85rem !important;
                border-radius: 14px !important;
            }

            .gate-v-divider {
                display: none !important;
            }

            .gate-pin-box,
            .gate-sched-box {
                flex: 1 1 100% !important;
                min-width: 0 !important;
            }

            /* ── TAB e-KYC: Compact Styling di Mobile ── */
            .kyc-verified-box,
            .kyc-pending-box {
                padding: 0.85rem !important;
                gap: 0.75rem !important;
                border-radius: 14px !important;
            }

            .verified-icon-wrap,
            .pending-icon-wrap {
                width: 38px !important;
                height: 38px !important;
            }

            .verified-icon-wrap svg,
            .pending-icon-wrap svg {
                width: 20px !important;
                height: 20px !important;
            }

            .verified-meta-grid,
            .pending-meta-grid {
                grid-template-columns: 1fr !important;
                gap: 0.35rem !important;
                font-size: 0.78rem !important;
                padding-top: 0.65rem !important;
                margin-top: 0.65rem !important;
            }

            .kyc-intro-card {
                padding: 0.75rem !important;
                border-radius: 12px !important;
            }

            .kyc-intro-title {
                font-size: 0.82rem !important;
            }

            .kyc-intro-text {
                font-size: 0.75rem !important;
                line-height: 1.45 !important;
            }

            .kyc-badge-pill {
                font-size: 0.68rem !important;
                padding: 2px 8px !important;
            }
        }

        /* ══════════════════════════════════════════════════════════════════════
                                       MOBILE BOTTOM NAVIGATION BAR (Identical style to /pos page)
                                    ══════════════════════════════════════════════════════════════════════ */
        /* Prevent duplicate superapp navbar on event-attendance */
        #superappBottomNav {
            display: none !important;
        }

        .scanner-bottom-nav-wrap {
            display: none;
        }

        @media (max-width: 991px) {
            .scanner-bottom-nav-wrap {
                display: flex !important;
                position: fixed !important;
                bottom: 12px !important;
                left: 12px !important;
                right: 12px !important;
                max-width: 420px !important;
                margin: 0 auto !important;
                z-index: 10000 !important;
                pointer-events: none !important;
                justify-content: center !important;
                background: transparent !important;
                padding: 0 !important;
            }

            .scanner-bottom-nav-bar {
                pointer-events: auto !important;
                width: 100% !important;
                height: 56px !important;
                background: #ffffff !important;
                border-radius: 999px !important;
                display: grid !important;
                grid-template-columns: 1fr 1fr 52px 1fr 1fr !important;
                align-items: center !important;
                justify-items: center !important;
                padding: 0 0.5rem !important;
                box-shadow: 0 10px 28px rgba(0, 0, 0, 0.12), 0 2px 8px rgba(0, 0, 0, 0.04) !important;
                border: 1.5px solid #f1f5f9 !important;
                box-sizing: border-box !important;
            }

            .scanner-nav-item {
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                border: none !important;
                background: transparent !important;
                cursor: pointer !important;
                color: #64748b !important;
                padding: 0 !important;
                outline: none !important;
                width: 44px !important;
                height: 44px !important;
                border-radius: 50% !important;
                text-decoration: none !important;
                -webkit-tap-highlight-color: transparent !important;
                transition: none !important;
                position: relative !important;
                flex-shrink: 0 !important;
            }

            .scanner-nav-item.active:not(.scanner-nav-center) {
                background: transparent !important;
                color: #16a34a !important;
                box-shadow: none !important;
                width: 44px !important;
                height: 44px !important;
                padding: 0 !important;
            }

            .scanner-nav-item.active:not(.scanner-nav-center)::after {
                content: '';
                position: absolute;
                bottom: 5px;
                width: 4px;
                height: 4px;
                background: #16a34a;
                border-radius: 50%;
            }

            .scanner-nav-label {
                display: none !important;
            }

            /* Center Floating Scanner Button (STABLE PERMANENT CENTER) */
            .scanner-nav-center {
                width: 52px !important;
                height: 52px !important;
                border-radius: 50% !important;
                background: linear-gradient(135deg, #1eb349 0%, #a5cf37 100%) !important;
                color: #ffffff !important;
                margin-top: -18px !important;
                box-shadow: 0 8px 20px rgba(30, 179, 73, 0.45) !important;
                border: 3.5px solid #ffffff !important;
                display: flex !important;
                align-items: center !important;
                justify-content: center !important;
                flex-shrink: 0 !important;
                transition: none !important;
            }

            .scanner-nav-center.active {
                box-shadow: 0 8px 24px rgba(30, 179, 73, 0.6) !important;
            }
        }

        /* ── Responsive Menu Hub Container (Identical to /creator/pos/profile) ── */
        .menu-hub-container {
            width: 100% !important;
            margin: 0 auto !important;
            padding: 0 !important;
            box-sizing: border-box !important;
        }

        @media (max-width: 767px) {
            .menu-hub-container {
                max-width: 100% !important;
            }
        }

        @media (min-width: 768px) and (max-width: 1024px) {
            .menu-hub-container {
                max-width: 720px !important;
            }
        }

        @media (min-width: 1025px) {
            .menu-hub-container {
                max-width: 780px !important;
            }
        }

        .menu-header-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-top: 0 !important;
        }

        .menu-header-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            letter-spacing: -0.01em;
        }

        .menu-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #334155;
            text-decoration: none;
            transition: all 0.18s ease;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            cursor: pointer;
        }

        .menu-icon-btn:hover {
            background: #f1f5f9;
            color: #0f172a;
        }

        /* ── iOS Profile & Menu Hub Styling (Identical to /creator/pos/profile) ── */
        .profile-touch-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            padding: 1.1rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 1rem;
            font-family: 'Montserrat', sans-serif !important;
        }

        .profile-info-group {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            min-width: 0;
        }

        .profile-avatar-wrap {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #1eb349 0%, #a5cf37 100%);
            overflow: hidden;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-weight: 700;
            font-size: 1.1rem;
            border: 2px solid #ffffff;
            box-shadow: 0 2px 8px rgba(30, 179, 73, 0.25);
        }

        .profile-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-user-name {
            font-size: 1.02rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }

        .profile-user-email {
            font-size: 0.78rem;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-top: 2px;
        }

        .tier-modern-banner {
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            border-radius: 20px;
            padding: 1.1rem 1.25rem;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.15rem;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.03);
            font-family: 'Montserrat', sans-serif !important;
        }

        .tier-sparkle-box {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #16a34a;
            flex-shrink: 0;
        }

        .tier-title-text {
            font-size: 0.75rem;
            font-weight: 600;
            color: #64748b;
            line-height: 1.2;
            margin-bottom: 3px;
        }

        .tier-sub-text {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
        }

        .tier-pill-btn {
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            color: #334155;
            border-radius: 24px;
            padding: 0.45rem 0.85rem;
            font-size: 0.74rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            font-family: inherit;
        }

        .menu-group-card {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.02);
            margin-bottom: 1rem;
            font-family: 'Montserrat', sans-serif !important;
        }

        .menu-group-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.92rem 1.15rem;
            text-decoration: none;
            color: #1e293b;
            transition: background 0.15s ease;
            border-bottom: 1px solid #f1f5f9;
            background: #ffffff;
            cursor: pointer;
            border-left: none;
            border-right: none;
            border-top: none;
            width: 100%;
            box-sizing: border-box;
            text-align: left;
            font-family: inherit;
        }

        .menu-group-item:last-child {
            border-bottom: none;
        }

        .menu-group-item:hover,
        .menu-group-item:active {
            background: #f8fafc;
        }

        .menu-item-left {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .menu-item-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #475569;
            flex-shrink: 0;
        }

        .menu-item-icon.highlight {
            background: #ecfdf5;
            color: #16a34a;
        }

        .menu-item-icon.blue {
            background: #eff6ff;
            color: #2563eb;
        }

        .menu-item-icon.amber {
            background: #fffbeb;
            color: #d97706;
        }

        .menu-item-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #0f172a;
        }

        .menu-item-sub {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 1px;
        }

        .menu-item-right {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #94a3b8;
            flex-shrink: 0;
        }

        .menu-item-badge {
            font-size: 0.7rem;
            font-weight: 700;
            padding: 0.2rem 0.6rem;
            border-radius: 10px;
            background: #f1f5f9;
            color: #64748b;
        }

        .menu-item-badge.badge-green {
            background: #dcfce7;
            color: #15803d;
        }

        .menu-logout-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.95rem 1.15rem;
            background: none;
            border: none;
            color: #dc2626;
            cursor: pointer;
            text-align: left;
            font-family: inherit;
            transition: background 0.15s ease;
        }

        .menu-logout-btn:hover {
            background: #fef2f2;
        }

        .menu-logout-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #fee2e2;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #dc2626;
            flex-shrink: 0;
        }

        /* Add padding to content to prevent nav overlap */
        .bio-content {
            padding-bottom: 90px !important;
        }

        .bio-layout {
            padding-bottom: 90px !important;
        }

        /* ── SAFE ZONE MOBILE HEADER (Matching /pos mobile quality) ── */
        .scanner-mobile-top-header {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
            padding-top: max(env(safe-area-inset-top, 0px), 8px);
            padding-bottom: 0.65rem;
            margin-bottom: 0.5rem;
            position: sticky;
            top: 0;
            z-index: 40;
            background: #f8fafc !important;
            border: none !important;
            box-shadow: none !important;
        }

        .scanner-mobile-top-header.header-hidden-home {
            display: none !important;
        }

        /* ── POPUP MODAL STYLING FOR REKENING & KYC ── */
        .event-profile-modal {
            position: fixed !important;
            inset: 0 !important;
            z-index: 99999 !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            padding: 1rem !important;
            box-sizing: border-box !important;
        }

        .event-profile-modal-backdrop {
            position: absolute !important;
            inset: 0 !important;
            background: rgba(15, 23, 42, 0.6) !important;
            backdrop-filter: blur(4px) !important;
            -webkit-backdrop-filter: blur(4px) !important;
        }

        .event-profile-modal-content {
            position: relative !important;
            background: #ffffff !important;
            border-radius: 24px !important;
            width: 100% !important;
            max-width: 520px !important;
            padding: 1.35rem 1.45rem !important;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2) !important;
            box-sizing: border-box !important;
            animation: modalPop 0.22s ease-out !important;
            max-height: 88vh !important;
            overflow-y: auto !important;
        }

        @keyframes modalPop {
            from {
                opacity: 0;
                transform: scale(0.95) translateY(10px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .smh-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            text-align: center;
            letter-spacing: -0.01em;
            line-height: 1.2;
        }

        .smh-badge {
            font-size: 0.65rem;
            font-weight: 700;
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 2px 8px;
            border-radius: 999px;
            text-transform: uppercase;
            display: inline-block;
            margin-top: 2px;
        }

        .smh-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #ffffff;
            border: 1.5px solid #e2e8f0;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
            text-decoration: none;
            transition: all 0.15s ease;
            -webkit-tap-highlight-color: transparent;
        }

        .smh-icon-btn:active {
            transform: scale(0.92);
            background: #f8fafc;
        }

        .smh-scan-trigger {
            background: linear-gradient(135deg, #1eb349 0%, #a5cf37 100%) !important;
            border: none !important;
            color: #ffffff !important;
            box-shadow: 0 4px 12px rgba(30, 179, 73, 0.35) !important;
        }

        /* Quick Mobile Stats Row (Hadir & Total Tiket, like POS Deposit & Revenue cards) */
        .scanner-mobile-stats-row {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 0.65rem;
            margin-bottom: 0.85rem;
        }

        .sm-stat-card {
            background: #ffffff;
            border: 1.5px solid #f1f5f9;
            border-radius: 16px;
            padding: 0.75rem 0.85rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.02);
        }

        .sm-stat-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .sm-stat-content {
            min-width: 0;
            flex: 1;
        }

        .sm-stat-label {
            font-size: 0.65rem;
            font-weight: 700;
            color: #64748b;
            display: block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sm-stat-val {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.2;
            display: block;
        }
        }

        .scanner-mobile-top-header {
            display: none;
        }

        .scanner-mobile-stats-row {
            display: none;
        }

        /* ══════════════════════════════════════════════════════════════════════
                                       FULLSCREEN QR SCANNER MODE (Mobile-only, superapp quality)
                                    ══════════════════════════════════════════════════════════════════════ */
        @keyframes slideUpCard {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes scanLineAnim {
            0% {
                transform: translateY(8px);
                opacity: 0.65;
            }

            50% {
                transform: translateY(calc(min(260px, 72vw) - 16px));
                opacity: 1;
            }

            100% {
                transform: translateY(8px);
                opacity: 0.65;
            }
        }

        @keyframes pulseGreen {

            0%,
            100% {
                box-shadow: 0 0 0 0 rgba(30, 179, 73, 0.4);
            }

            50% {
                box-shadow: 0 0 0 16px rgba(30, 179, 73, 0);
            }
        }

        /* Fullscreen overlay */
        #fullscreenScannerOverlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 99990;
            background: #000;
            flex-direction: column;
        }

        #fullscreenScannerOverlay.active {
            display: flex !important;
        }

        /* Camera fullscreen video */
        #fsVideoWrapper {
            position: relative;
            width: 100%;
            flex: 1;
            overflow: hidden;
            background: #000;
        }

        #fsVideoEl {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        /* Green tint overlay */
        #fsGreenTint {
            position: absolute;
            inset: 0;
            background: rgba(30, 179, 73, 0.08);
            pointer-events: none;
        }

        /* Scan frame corners */
        #fsScanFrame {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -55%);
            width: min(260px, 72vw);
            height: min(260px, 72vw);
            pointer-events: none;
        }

        .fs-corner {
            position: absolute;
            width: 38px;
            height: 38px;
            border-color: #ffffff;
            border-style: solid;
            filter: drop-shadow(0 2px 6px rgba(0, 0, 0, 0.4));
        }

        .fs-corner.tl {
            top: 0;
            left: 0;
            border-width: 4px 0 0 4px;
            border-radius: 18px 0 0 0;
        }

        .fs-corner.tr {
            top: 0;
            right: 0;
            border-width: 4px 4px 0 0;
            border-radius: 0 18px 0 0;
        }

        .fs-corner.bl {
            bottom: 0;
            left: 0;
            border-width: 0 0 4px 4px;
            border-radius: 0 0 0 18px;
        }

        .fs-corner.br {
            bottom: 0;
            right: 0;
            border-width: 0 4px 4px 0;
            border-radius: 0 0 18px 0;
        }

        /* Scan line (hardware GPU accelerated, buttery smooth 60-120fps) */
        #fsScanLine {
            position: absolute;
            top: 0;
            left: 6px;
            right: 6px;
            height: 3px;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), #ffffff, #86efac, #ffffff, rgba(255, 255, 255, 0.4), transparent);
            border-radius: 999px;
            animation: scanLineAnim 2.4s cubic-bezier(0.45, 0.05, 0.55, 0.95) infinite;
            box-shadow: 0 0 14px rgba(255, 255, 255, 0.95), 0 0 24px rgba(34, 197, 94, 0.7);
            will-change: transform;
            pointer-events: none;
        }

        /* Top bar in fullscreen: safe-zone-aware */
        #fsTopBar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            padding-top: max(env(safe-area-inset-top, 0px), 14px);
            padding-left: 16px;
            padding-right: 16px;
            padding-bottom: 14px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 10;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0%, transparent 100%);
        }

        #fsBackBtn {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            outline: none;
            -webkit-tap-highlight-color: transparent;
            transition: all 0.15s;
        }

        #fsBackBtn:active {
            transform: scale(0.9);
        }

        #fsTopRight {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* Signal widget in fullscreen */
        #fsSignalWidget {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0.3rem 0.65rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-size: 0.7rem;
            font-weight: 700;
            color: #fff;
        }

        #fsFlashBtn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.18);
            border: 1.5px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            cursor: pointer;
            outline: none;
            -webkit-tap-highlight-color: transparent;
            transition: all 0.2s;
        }

        #fsFlashBtn.on {
            background: rgba(255, 220, 0, 0.3);
            border-color: rgba(255, 220, 0, 0.5);
            color: #fde68a;
        }

        #fsFlashBtn:active {
            transform: scale(0.95);
        }

        /* Guide text below frame */
        #fsGuideText {
            position: absolute;
            bottom: 42%;
            left: 50%;
            transform: translateX(-50%);
            font-size: 0.75rem;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.85);
            text-align: center;
            white-space: nowrap;
            pointer-events: none;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
        }

        /* ── Fullscreen Scan Result Card (curved floating card, 100% like Doritos reference) ── */
        #fsScanResultCard {
            position: absolute;
            bottom: max(env(safe-area-inset-bottom, 0px), 18px);
            left: 14px;
            right: 14px;
            max-width: 430px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 26px;
            padding: 1rem 1.15rem 1.15rem;
            box-shadow: 0 16px 45px rgba(0, 0, 0, 0.35);
            display: none;
            animation: slideUpCard 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            z-index: 20;
        }

        #fsScanResultCard.show {
            display: block;
        }

        .fs-card-drag-pill {
            width: 36px;
            height: 4px;
            background: #cbd5e1;
            border-radius: 999px;
            margin: 0 auto 0.75rem;
        }

        .fs-card-event-row {
            display: flex;
            align-items: center;
            gap: 0.85rem;
            margin-bottom: 0.75rem;
        }

        .fs-card-event-img {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            object-fit: cover;
            background: #f1f5f9;
            flex-shrink: 0;
            border: 1.5px solid #f1f5f9;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.06);
        }

        .fs-card-event-img-placeholder {
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f0fdf4, #dcfce7);
            border: 1.5px solid #bbf7d0;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1eb349;
            box-shadow: 0 4px 12px rgba(30, 179, 73, 0.12);
        }

        .fs-card-event-info {
            flex: 1;
            min-width: 0;
        }

        .fs-card-status-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
        }

        .fs-card-status-badge.valid {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .fs-card-status-badge.used {
            background: #fffbeb;
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .fs-card-status-badge.invalid {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        .fs-card-event-name {
            font-size: 0.95rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            margin-bottom: 0.1rem;
        }

        .fs-card-event-date {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 500;
        }

        /* Guest data rows */
        .fs-card-data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
            margin-bottom: 0.9rem;
        }

        .fs-card-data-item {
            background: #f8fafc;
            border-radius: 10px;
            padding: 0.5rem 0.65rem;
        }

        .fs-card-data-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #94a3b8;
            margin-bottom: 2px;
        }

        .fs-card-data-value {
            font-size: 0.8rem;
            font-weight: 700;
            color: #0f172a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .fs-card-next-btn {
            width: 100%;
            height: 50px;
            border-radius: 999px;
            background: linear-gradient(135deg, #1eb349, #a5cf37);
            border: none;
            color: #ffffff;
            font-size: 0.9rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 16px rgba(30, 179, 73, 0.4);
            transition: all 0.15s;
            -webkit-tap-highlight-color: transparent;
        }

        .fs-card-next-btn:active {
            transform: scale(0.97);
        }

        .fs-card-next-btn.error-btn {
            background: #0f172a;
            box-shadow: none;
        }

        /* Fullscreen button (shows in normal scanner mode on mobile) */
        #openFullscreenBtn {
            display: none;
        }

        @media (max-width: 991px) {
            #openFullscreenBtn {
                display: flex !important;
                width: 100%;
                align-items: center;
                justify-content: center;
                gap: 8px;
                padding: 0.75rem 1rem;
                background: linear-gradient(135deg, #0f172a, #1e293b);
                color: #ffffff;
                border: none;
                border-radius: 14px;
                font-size: 0.88rem;
                font-weight: 700;
                cursor: pointer;
                margin-top: 0.75rem;
                box-shadow: 0 4px 16px rgba(15, 23, 42, 0.3);
                transition: all 0.2s;
                -webkit-tap-highlight-color: transparent;
                font-family: 'Montserrat', sans-serif;
            }

            #openFullscreenBtn:active {
                transform: scale(0.98);
            }
        }

        /* ── UNIFIED SCANNER & DATA CONTROLS ── */
        .scanner-controls-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
        }

        .sc-bar-left {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .sc-bar-title {
            font-size: 0.84rem;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 6px;
            letter-spacing: -0.01em;
        }

        .sc-signal-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.7rem;
            font-weight: 700;
            height: 30px;
            padding: 0 0.55rem;
            border-radius: 9999px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            cursor: default;
            user-select: none;
            transition: all 0.3s;
        }

        .sc-bar-right {
            display: flex;
            align-items: center;
            gap: 0.4rem;
            flex-wrap: wrap;
        }

        .sc-pill-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.72rem;
            font-weight: 700;
            color: #166534;
            background: #f0fdf4;
            border: 1.5px solid #bbf7d0;
            height: 30px;
            padding: 0 0.65rem;
            border-radius: 9999px;
            cursor: pointer;
            user-select: none;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .sc-pill-btn:hover {
            background: #dcfce7;
            border-color: #86efac;
        }
    </style>
@endsection

@section('content')
    {{-- ══ MOBILE TOP HEADER WITH SAFE ZONE (Identical standard to /pos) ══ --}}
    <div class="scanner-mobile-top-header {{ $activeTab === 'home' ? 'header-hidden-home' : '' }}"
        id="scannerMobileTopHeader" style="{{ $activeTab === 'home' ? 'display: none !important;' : '' }}">
        <a href="{{ route('creator.app.index') }}" class="smh-icon-btn" title="Kembali ke Aplikasi">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
        </a>
        <div style="text-align:center;">
            <h2 class="smh-title">Gatekeeper Scanner</h2>
        </div>
        <button type="button" class="smh-icon-btn smh-scan-trigger" onclick="openFullscreenScanner()"
            title="Buka Mode Fullscreen Scanner">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                <rect x="7" y="7" width="10" height="10" rx="1" />
            </svg>
        </button>
    </div>

    <div class="bio-layout">

        {{-- SUB SIDEBAR NAV --}}
        <div class="bio-sidebar-wrapper">
            <div class="bio-sidebar">
                <div class="bio-tabs-list">
                    <button type="button" class="tab-btn {{ $activeTab === 'home' ? 'active' : '' }}"
                        onclick="switchTab('tab-home', this)" title="Home Event">
                        <span class="tab-icon-wrap">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                                <polyline points="9 22 9 12 15 12 15 22" />
                            </svg>
                        </span>
                        <span class="tab-text-full">Home Event</span>
                    </button>
                    @if(!($isCrewMode ?? false) && ($isKycVerified ?? false))
                    <button type="button" class="tab-btn {{ $activeTab === 'data' ? 'active' : '' }}"
                        onclick="switchTab('tab-data', this)" title="Data Pengunjung">
                        <span class="tab-icon-wrap">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                                <rect x="9" y="3" width="6" height="4" rx="1" />
                                <path d="m9 14 2 2 4-4" />
                            </svg>
                        </span>
                        <span class="tab-text-full">Data Pengunjung</span>
                    </button>
                    @endif
                    <button type="button" class="tab-btn {{ $activeTab === 'scanner' ? 'active' : '' }}"
                        onclick="switchTab('tab-scanner', this)" title="Quick Scanner">
                        <span class="tab-icon-wrap">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path
                                    d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                                <rect x="7" y="7" width="10" height="10" rx="1" />
                            </svg>
                        </span>
                        <span class="tab-text-full">Quick Scanner</span>
                    </button>
                    @if(!($isCrewMode ?? false) && ($isKycVerified ?? false))
                    <button type="button" class="tab-btn {{ $activeTab === 'gate' ? 'active' : '' }}"
                        onclick="switchTab('tab-gate', this)" title="Akses Gate Crew">
                        <span class="tab-icon-wrap">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M10 2h4a1 1 0 0 1 1 1v2H9V3a1 1 0 0 1 1-1z" />
                                <rect x="4" y="5" width="16" height="15" rx="3" />
                                <circle cx="12" cy="11" r="2.5" />
                                <path d="M8 16h8" />
                            </svg>
                        </span>
                        <span class="tab-text-full">Akses Gate Crew</span>
                    </button>
                    @endif
                    <button type="button" class="tab-btn {{ $activeTab === 'ots' ? 'active' : '' }}"
                        onclick="switchTab('tab-ots', this)" title="Kasir Loket OTS">
                        <span class="tab-icon-wrap">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="2" y="4" width="20" height="16" rx="3" />
                                <line x1="2" y1="10" x2="22" y2="10" />
                                <circle cx="7" cy="15" r="1.5" />
                                <line x1="12" y1="15" x2="17" y2="15" />
                            </svg>
                        </span>
                        <span class="tab-text-full">Kasir Loket OTS</span>
                    </button>
                    <a href="{{ route('creator.ticket.profile') }}" class="tab-btn" title="Menu & Profil">
                        <span class="tab-icon-wrap">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                            </svg>
                        </span>
                        <span class="tab-text-full">Menu & Profil</span>
                        @if(isset($kyc) && $kyc->status === 'verified')
                            <span class="tab-badge"
                                style="margin-left:auto; font-size:0.68rem; font-weight:700; background:#dcfce7; color:#166534; padding:2px 7px; border-radius:999px;">Verified</span>
                        @elseif(isset($kyc) && $kyc->status === 'pending')
                            <span class="tab-badge"
                                style="margin-left:auto; font-size:0.68rem; font-weight:700; background:#fef3c7; color:#92400e; padding:2px 7px; border-radius:999px;">Review</span>
                        @else
                            <span class="tab-badge"
                                style="margin-left:auto; font-size:0.68rem; font-weight:700; background:#f1f5f9; color:#475569; padding:2px 7px; border-radius:999px;">KYC</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>

        {{-- CONTENT AREA --}}
        <div class="bio-content">

            @if(session('error'))
                <div
                    style="background:#fef2f2; border:1.5px solid #fca5a5; color:#991b1b; padding:0.9rem 1.25rem; border-radius:16px; font-weight:600; font-size:0.85rem; margin-bottom:1.25rem; display:flex; align-items:center; gap:0.5rem;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <line x1="15" y1="9" x2="9" y2="15" />
                        <line x1="9" y1="9" x2="15" y2="15" />
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{-- TAB 0: HOME EVENT (Super App Dashboard - Inspired by Reference Image) --}}
            <div id="tab-home" class="payout-tab-pane" style="display: {{ $activeTab === 'home' ? 'block' : 'none' }};">

                {{-- 1. Mobile Superapp Profile & Greeting Header --}}
                @php
                    $homeUserAvatar = auth()->user()->avatar ?? auth()->user()->creatorProfile?->avatar ?? null;
                    $homeAvatarUrl = null;
                    if ($homeUserAvatar) {
                        $homeAvatarUrl = \Illuminate\Support\Str::startsWith($homeUserAvatar, ['http://','https://'])
                            ? $homeUserAvatar
                            : asset('storage/' . $homeUserAvatar);
                    }
                    $homeStoreName = auth()->user()->creatorProfile?->store_name ?? auth()->user()->name;
                @endphp
                <div class="home-user-header-card"
                    style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.15rem; padding:0.25rem 0.2rem;">
                    <div style="display:flex; align-items:center; gap:0.75rem;">
                        <div
                            style="width:46px; height:46px; border-radius:50%; overflow:hidden; background:linear-gradient(135deg, #1eb349 0%, #a5cf37 100%); display:flex; align-items:center; justify-content:center; color:#fff; font-weight:700; font-size:1.1rem; border:2.5px solid #fff; box-shadow:0 3px 10px rgba(30,179,73,0.25); flex-shrink:0;">
                            @if($homeAvatarUrl)
                                <img src="{{ $homeAvatarUrl }}" alt="{{ $homeStoreName }}"
                                    style="width:100%; height:100%; object-fit:cover;">
                            @else
                                {{ strtoupper(substr($homeStoreName, 0, 2)) }}
                            @endif
                        </div>
                        <div>
                            <span
                                style="font-size:0.75rem; color:#64748b; font-weight:600; display:block; line-height:1.2;">
                                Halo, Selamat
                                {{ now()->format('H') < 11 ? 'Pagi' : (now()->format('H') < 15 ? 'Siang' : (now()->format('H') < 18 ? 'Sore' : 'Malam')) }}!
                                👋
                            </span>
                            <h3
                                style="font-size:1.05rem; font-weight:700; color:#0f172a; margin:0; line-height:1.25; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:210px;">
                                {{ $homeStoreName }}
                            </h3>
                        </div>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.5rem;">
                        @if(!($isCrewMode ?? false))
                            {{-- Add Ticket / Event Plus Button (Hanya tampil di Mode Creator) --}}
                            @if($isKycVerified ?? false)
                                <a href="{{ route('creator.products.create', ['from' => 'ticketing', 'type' => 'ticket']) }}"
                                    style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; color:#0f172a; box-shadow:0 2px 6px rgba(0,0,0,0.03); text-decoration:none; transition:all 0.15s ease;"
                                    title="Tambah Tiket / Event Baru">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                </a>
                            @else
                                <a href="{{ route('creator.kyc.index') }}"
                                    style="width:38px; height:38px; border-radius:50%; background:#fffbeb; border:1.5px solid #fcd34d; display:flex; align-items:center; justify-content:center; color:#d97706; box-shadow:0 2px 6px rgba(217,119,6,0.15); text-decoration:none; transition:all 0.15s ease;"
                                    title="Verifikasi e-KYC Diperlukan untuk Tambah Tiket">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"
                                        viewBox="0 0 24 24">
                                        <line x1="12" y1="5" x2="12" y2="19"></line>
                                        <line x1="5" y1="12" x2="19" y2="12"></line>
                                    </svg>
                                </a>
                            @endif
                        @endif
                        {{-- Back to Dashboard --}}
                        <a href="{{ route('creator.dashboard') }}"
                            style="width:38px; height:38px; border-radius:50%; background:#ffffff; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; color:#0f172a; box-shadow:0 2px 6px rgba(0,0,0,0.03); text-decoration:none; transition:all 0.15s ease;"
                            title="Kembali ke Dashboard">
                            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <polyline points="15 18 9 12 15 6"></polyline>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Banner Status Mode Kru / Creator (Selalu Tampil untuk Semua User agar bisa Switch Kapan Saja) --}}
                <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:14px; padding:0.75rem 0.95rem; margin-bottom:1.15rem; display:flex; align-items:center; justify-content:space-between; gap:0.65rem;">
                    <div style="display:flex; align-items:center; gap:0.55rem; min-width:0;">
                        <div style="width:30px; height:30px; border-radius:50%; background:#dcfce7; display:flex; align-items:center; justify-content:center; color:#16a34a; flex-shrink:0;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <polyline points="9 12 11 14 15 10" />
                            </svg>
                        </div>
                        <div style="min-width:0;">
                            <div style="font-size:0.8rem; font-weight:800; color:#166534; line-height:1.2; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ $isCrewMode ? 'Mode Kru Event' : 'Mode Event Creator' }}
                            </div>
                            <div style="font-size:0.68rem; color:#15803d; line-height:1.2; margin-top:2px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ $isCrewMode ? 'Bebas e-KYC untuk scan tiket' : 'Tampilan penuh penyelenggara event' }}
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('creator.ticket.scanner.switch-mode') }}" style="margin:0; flex-shrink:0;">
                        @csrf
                        <input type="hidden" name="tab" value="{{ $activeTab }}">
                        <button type="submit"
                            style="background:#ffffff; color:#15803d; border:1.5px solid #86efac; padding:0.35rem 0.65rem; border-radius:999px; font-size:0.68rem; font-weight:700; cursor:pointer; display:flex; align-items:center; gap:4px; box-shadow:0 1px 3px rgba(0,0,0,0.03); white-space:nowrap;">
                            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path d="M7 16V4m0 0L3 8m4-4l4 4m6 4v12m0 0l4-4m-4 4l-4-4"/>
                            </svg>
                            <span>{{ $isCrewMode ? 'Mode Creator' : 'Mode Kru' }}</span>
                        </button>
                    </form>
                </div>

                {{-- Peringatan e-KYC (Hanya tampil jika sedang di Mode Creator DAN belum verifikasi e-KYC) --}}
                @if(!$isCrewMode && !($isKycVerified ?? false))
                    <div
                        style="background:linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border:1.5px solid #fcd34d; border-radius:16px; padding:0.9rem 1.1rem; margin-bottom:1.15rem; display:flex; align-items:center; justify-content:space-between; gap:0.75rem;">
                        <div style="display:flex; align-items:center; gap:0.65rem;">
                            <div
                                style="width:34px; height:34px; border-radius:50%; background:#fde68a; display:flex; align-items:center; justify-content:center; color:#d97706; flex-shrink:0;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                    <circle cx="12" cy="11" r="3" />
                                </svg>
                            </div>
                            <div>
                                <strong style="font-size:0.82rem; color:#92400e; display:block; font-weight:800;">Verifikasi Identitas e-KYC</strong>
                                <span style="font-size:0.72rem; color:#b45309; line-height:1.4; display:block;">Wajib untuk membuat dan menjual tiket event konser, pameran, atau festival Anda.</span>
                            </div>
                        </div>
                        <a href="{{ route('creator.kyc.index') }}"
                            style="background:#d97706; color:#fff; border:none; padding:0.4rem 0.75rem; border-radius:8px; font-size:0.72rem; font-weight:700; text-decoration:none; display:inline-block; flex-shrink:0;">
                            Verifikasi
                        </a>
                    </div>
                @endif

                {{-- Cards khusus KYC verified atau kru event yang ditugaskan --}}
                @if($hasKycBypass ?? (isset($kyc) && $kyc->status === 'verified'))

                {{-- 2. Highlight Card (Your Weekly Progress style from Image 2) --}}
                <div class="home-highlight-card"
                    style="background:#eaf8ed; border:1px solid #c8eccf; border-radius:22px; padding:1.25rem 1.35rem; margin-bottom:1.15rem; display:flex; align-items:center; justify-content:space-between; gap:1rem; position:relative; overflow:hidden; box-shadow:0 3px 12px rgba(30,179,73,0.06);">
                    <div style="flex:1; min-width:0; z-index:2;">
                        <h4
                            style="font-size:1.15rem; font-weight:700; color:#0f172a; margin:0 0 0.35rem; line-height:1.25; letter-spacing:-0.02em;">
                            Event Terdekat Anda!
                        </h4>
                        <p style="font-size:0.75rem; color:#475569; margin:0; line-height:1.4;">
                            @if(isset($primaryEvent) && $primaryEvent && $primaryEvent->event_date)
                                {{ $primaryEvent->name }} · {{ $primaryEvent->event_date->translatedFormat('d M Y') }}
                            @else
                                Kelola gate & pemindaian tiket secara real-time.
                            @endif
                        </p>
                    </div>

                    {{-- Circular Ring Progress (Exact style as Image 2) --}}
                    <div
                        style="flex-shrink:0; position:relative; width:86px; height:86px; display:flex; align-items:center; justify-content:center;">
                        <svg width="86" height="86" viewBox="0 0 86 86" style="transform:rotate(-90deg);">
                            <circle cx="43" cy="43" r="35" stroke="#ffffff" stroke-width="7" fill="none" />
                            <circle cx="43" cy="43" r="35" stroke="#84cc16" stroke-width="7" stroke-dasharray="220"
                                stroke-dashoffset="{{ max(15, 220 - (min(100, max(10, 100 - (($daysUntilEvent ?? 0) * 10))) / 100) * 220) }}"
                                stroke-linecap="round" fill="none" />
                        </svg>
                        <div
                            style="position:absolute; text-align:center; display:flex; flex-direction:column; align-items:center; justify-content:center;">
                            <span style="font-size:1.25rem; font-weight:700; color:#0f172a; line-height:1;">
                                {{ $daysUntilEvent !== null ? $daysUntilEvent : '0' }}
                            </span>
                            <span style="font-size:0.65rem; color:#64748b; font-weight:600; margin-top:2px;">
                                hari lagi
                            </span>
                        </div>
                    </div>
                </div>

                {{-- 3. Side-by-Side Metric Cards --}}
                @if(!($isCrewMode ?? false))
                {{-- EO/Promotor: tampilkan statistik event keseluruhan --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.85rem; margin-bottom:1.25rem;">
                    {{-- Card 1: Total Tiket --}}
                    <div
                        style="background:#ffffff; border:1px solid #e2e8f0; border-radius:18px; padding:1rem 1.1rem; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
                        <div
                            style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
                            <span style="font-size:0.74rem; font-weight:700; color:#64748b; line-height:1.2;">Total
                                Tiket<br>Terbit</span>
                            <div
                                style="width:32px; height:32px; border-radius:50%; background:#fff7ed; display:flex; align-items:center; justify-content:center; color:#ea580c; flex-shrink:0;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z" />
                                </svg>
                            </div>
                        </div>
                        <div style="display:flex; align-items:baseline; gap:0.35rem;">
                            <span
                                style="font-size:1.4rem; font-weight:700; color:#0f172a; line-height:1;">{{ number_format($stats['total']) }}</span>
                            <span style="font-size:0.72rem; color:#64748b; font-weight:600;">tiket</span>
                        </div>
                    </div>

                    {{-- Card 2: Hadir (Check-In) --}}
                    <div
                        style="background:#ffffff; border:1px solid #e2e8f0; border-radius:18px; padding:1rem 1.1rem; box-shadow:0 2px 8px rgba(0,0,0,0.02);">
                        <div
                            style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
                            <span
                                style="font-size:0.74rem; font-weight:700; color:#64748b; line-height:1.2;">Hadir<br>(Checked-In)</span>
                            <div
                                style="width:32px; height:32px; border-radius:50%; background:#f0fdf4; display:flex; align-items:center; justify-content:center; color:#16a34a; flex-shrink:0;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12" />
                                </svg>
                            </div>
                        </div>
                        <div style="display:flex; align-items:baseline; gap:0.35rem;">
                            <span
                                style="font-size:1.4rem; font-weight:700; color:#16a34a; line-height:1;">{{ number_format($stats['checked_in']) }}</span>
                            <span style="font-size:0.72rem; color:#64748b; font-weight:600;">({{ $stats['rate'] }}%)</span>
                        </div>
                    </div>
                </div>
                @else
                {{-- Volunteer/Crew: hanya tampilkan jumlah scan SENDIRI --}}
                <div style="margin-bottom:1.25rem;">
                    <div style="background: linear-gradient(135deg, #f0fdf4, #dcfce7); border:1px solid #bbf7d0; border-radius:18px; padding:1.1rem 1.25rem; display:flex; align-items:center; gap:1rem; box-shadow:0 2px 8px rgba(30,179,73,0.07);">
                        <div style="width:48px; height:48px; border-radius:50%; background:#1eb349; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 3px 10px rgba(30,179,73,0.3);">
                            <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                <polyline points="22 4 12 14.01 9 11.01"/>
                            </svg>
                        </div>
                        <div style="flex:1;">
                            <div style="font-size:0.72rem; font-weight:700; color:#166534; text-transform:uppercase; letter-spacing:0.05em; margin-bottom:3px;">Scan Tiket Saya</div>
                            <div style="display:flex; align-items:baseline; gap:0.4rem;">
                                <span style="font-size:2rem; font-weight:800; color:#15803d; line-height:1;">{{ number_format($myPersonalScanCount ?? 0) }}</span>
                                <span style="font-size:0.8rem; color:#166534; font-weight:600;">tiket berhasil</span>
                            </div>
                            <div style="font-size:0.68rem; color:#4ade80; font-weight:500; margin-top:2px;">Produktivitas Anda hari ini</div>
                        </div>
                        <div style="flex-shrink:0; text-align:center;">
                            <div style="font-size:0.65rem; color:#166534; font-weight:600; margin-bottom:4px;">RANK</div>
                            <div style="font-size:1.5rem;">🏆</div>
                        </div>
                    </div>
                </div>
                @endif

                {{-- 4 & 5. Side-by-Side Hero Section on Desktop: Full 1-Month Calendar & Event Poster --}}
                <div class="home-hero-row">
                    {{-- 4. Interactive Full 1-Month Calendar Card (Compact, Proportional, Matching Event Card) --}}
                    <div class="home-calendar-month-card">
                        <div>
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
                                <div>
                                    <div style="font-size:0.72rem; font-weight:700; color:#16a34a; text-transform:uppercase; letter-spacing:0.04em; display:flex; align-items:center; gap:0.35rem;">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <rect x="3" y="4" width="18" height="18" rx="2" />
                                            <line x1="16" y1="2" x2="16" y2="6" />
                                            <line x1="8" y1="2" x2="8" y2="6" />
                                            <line x1="3" y1="10" x2="21" y2="10" />
                                        </svg>
                                        <span>Kalender Event</span>
                                    </div>
                                    <h5 id="homeCalendarMonthLabel"
                                        style="margin:2px 0 0; font-size:1.02rem; font-weight:700; color:#0f172a; font-family:'Montserrat',sans-serif;">
                                        {{ now()->translatedFormat('F Y') }}
                                    </h5>
                                </div>
                                <div style="display:flex; align-items:center; gap:0.3rem;">
                                    <button type="button" onclick="shiftHomeMonth(-1)"
                                        style="width:28px; height:28px; border-radius:50%; background:#f8fafc; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; color:#64748b; cursor:pointer;"
                                        title="Bulan Sebelumnya">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <polyline points="15 18 9 12 15 6" />
                                        </svg>
                                    </button>
                                    <button type="button" onclick="resetHomeMonthToday()"
                                        style="padding:0.2rem 0.55rem; border-radius:999px; background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; font-size:0.7rem; font-weight:700; cursor:pointer;"
                                        title="Bulan Ini">
                                        Bulan Ini
                                    </button>
                                    <button type="button" onclick="shiftHomeMonth(1)"
                                        style="width:28px; height:28px; border-radius:50%; background:#f8fafc; border:1px solid #e2e8f0; display:flex; align-items:center; justify-content:center; color:#64748b; cursor:pointer;"
                                        title="Bulan Selanjutnya">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <polyline points="9 18 15 12 9 6" />
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            {{-- Weekday Row: Min, Sen, Sel, Rab, Kam, Jum, Sab --}}
                            <div style="display:grid; grid-template-columns:repeat(7, 1fr); text-align:center; font-size:0.72rem; font-weight:700; color:#94a3b8; margin-bottom:0.4rem; padding-bottom:0.35rem; border-bottom:1px solid #f1f5f9;">
                                <span style="color:#ef4444;">Min</span>
                                <span>Sen</span>
                                <span>Sel</span>
                                <span>Rab</span>
                                <span>Kam</span>
                                <span>Jum</span>
                                <span>Sab</span>
                            </div>

                            {{-- 1-Month Days Grid Container --}}
                            <div id="homeCalendarMonthGrid" style="display:grid; grid-template-columns:repeat(7, 1fr); gap:0.22rem; text-align:center;">
                                {{-- Populated dynamically by JS --}}
                            </div>
                        </div>

                        {{-- Calendar Footer Legend --}}
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-top:0.75rem; padding-top:0.5rem; border-top:1px dashed #e2e8f0; font-size:0.7rem; color:#64748b;">
                            <div style="display:flex; align-items:center; gap:0.35rem;">
                                <span style="width:6px; height:6px; border-radius:50%; background:#16a34a; display:inline-block;"></span>
                                <span>Ada Jadwal Event</span>
                            </div>
                            <div style="display:flex; align-items:center; gap:0.35rem;">
                                <span style="width:8px; height:8px; border-radius:3px; background:#1eb349; display:inline-block;"></span>
                                <span style="font-weight:600; color:#14532d;">Hari Ini</span>
                            </div>
                        </div>
                    </div>

                {{-- 5. Landscape Event Poster & Countdown Section (Requested by User) --}}
                <div class="home-poster-card"
                    style="background:#ffffff; border:1px solid #e2e8f0; border-radius:22px; overflow:hidden; margin-bottom:1.25rem; box-shadow:0 4px 16px rgba(0,0,0,0.03);">
                    {{-- Landscape Banner Image Container --}}
                    <div
                        style="position:relative; width:100%; height:180px; background:linear-gradient(135deg, #0f172a 0%, #1e293b 100%); overflow:hidden;">
                        @php
                            $imgSrc = null;
                            if (isset($primaryEvent) && $primaryEvent) {
                                if (!empty($primaryEvent->og_image)) {
                                    $imgSrc = \Illuminate\Support\Str::startsWith($primaryEvent->og_image, 'http')
                                        ? $primaryEvent->og_image
                                        : asset('storage/' . $primaryEvent->og_image);
                                } elseif (!empty($primaryEvent->featured_image)) {
                                    $imgSrc = \Illuminate\Support\Str::startsWith($primaryEvent->featured_image, 'http')
                                        ? $primaryEvent->featured_image
                                        : asset('storage/' . $primaryEvent->featured_image);
                                } elseif (!empty($primaryEvent->image)) {
                                    $imgSrc = \Illuminate\Support\Str::startsWith($primaryEvent->image, 'http')
                                        ? $primaryEvent->image
                                        : asset('storage/' . $primaryEvent->image);
                                }
                            }
                        @endphp
                        @if($imgSrc)
                            <img src="{{ $imgSrc }}" alt="{{ $primaryEvent->name ?? 'Event Poster' }}"
                                style="width:100%; height:100%; object-fit:cover; object-position:center; opacity:0.92;">
                        @else
                            <div
                                style="width:100%; height:100%; background:linear-gradient(135deg, #052e16 0%, #15803d 50%, #166534 100%); display:flex; align-items:center; justify-content:center; position:relative;">
                                <svg width="64" height="64" fill="none" stroke="rgba(255,255,255,0.18)" stroke-width="1.5"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z" />
                                </svg>
                            </div>
                        @endif

                        {{-- Dark Gradient Overlay for Typography Contrast --}}
                        <div
                            style="position:absolute; inset:0; background:linear-gradient(180deg, rgba(0,0,0,0.1) 0%, rgba(0,0,0,0.78) 100%);">
                        </div>

                        {{-- Top Badge: Event Type --}}
                        <div
                            style="position:absolute; top:12px; left:12px; display:inline-flex; align-items:center; gap:0.35rem; background:rgba(0,0,0,0.55); backdrop-filter:blur(8px); border:1px solid rgba(255,255,255,0.2); padding:0.25rem 0.65rem; border-radius:999px; color:#ffffff; font-size:0.72rem; font-weight:700;">
                            <svg width="12" height="12" fill="none" stroke="#86efac" stroke-width="2.5" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <polyline points="12 6 12 12 16 14" />
                            </svg>
                            <span>{{ (isset($primaryEvent) && $primaryEvent && $primaryEvent->event_type) ? ucfirst($primaryEvent->event_type) : 'Offline Event' }}</span>
                        </div>

                        {{-- Bottom Banner Content: Title & Location --}}
                        <div style="position:absolute; bottom:12px; left:14px; right:14px; color:#ffffff;">
                            <h4
                                style="margin:0 0 3px; font-size:1.05rem; font-weight:700; line-height:1.25; color:#ffffff; text-shadow:0 1px 3px rgba(0,0,0,0.5); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                {{ (isset($primaryEvent) && $primaryEvent) ? $primaryEvent->name : 'Event Tiket Buyle.id' }}
                            </h4>
                            <div
                                style="display:flex; align-items:center; gap:0.5rem; font-size:0.75rem; color:rgba(255,255,255,0.85); flex-wrap:wrap;">
                                <span>📅
                                    {{ (isset($primaryEvent) && $primaryEvent && $primaryEvent->event_date) ? $primaryEvent->event_date->translatedFormat('d M Y') : 'Jadwal Ditentukan' }}</span>
                                <span>•</span>
                                <span>📍
                                    {{ (isset($primaryEvent) && $primaryEvent) ? ($primaryEvent->event_location ?? 'Main Venue') : 'Main Venue' }}</span>
                            </div>
                        </div>
                    </div>

                    {{-- Countdown Bar Container --}}
                    <div style="padding:1.15rem 1.25rem;">
                        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.5rem;">
                            <span
                                style="font-size:0.76rem; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:0.35rem;">
                                <svg width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                                Hitung Mundur Hari H
                            </span>
                            <span id="homeCountdownPill"
                                style="font-size:0.74rem; font-weight:700; color:#166534; background:#dcfce7; border:1px solid #bbf7d0; padding:0.2rem 0.55rem; border-radius:999px;">
                                H-{{ $daysUntilEvent !== null ? $daysUntilEvent : '0' }}
                            </span>
                        </div>

                        {{-- Progress Bar Countdown --}}
                        <div
                            style="width:100%; height:8px; background:#f1f5f9; border-radius:999px; overflow:hidden; margin-bottom:1rem; position:relative;">
                            @php
                                $progressPct = $daysUntilEvent !== null ? min(100, max(8, 100 - ($daysUntilEvent * 7))) : 100;
                            @endphp
                            <div
                                style="width:{{ $progressPct }}%; height:100%; background:linear-gradient(90deg, #1eb349 0%, #a5cf37 100%); border-radius:999px; transition:width 0.4s ease;">
                            </div>
                        </div>

                        {{-- Quick Action Buttons --}}
                        @if($isCrewMode ?? false)
                            {{-- Mode Kru: Disesuaikan dengan divisi/penugasan panitia --}}
                            @if($isGateDivision ?? true)
                                {{-- Divisi Gate / Scanner: Tombol Buka Live Scanner Full Width & Info Gate --}}
                                <div style="display:flex; flex-direction:column; gap:0.5rem;">
                                    <button type="button" onclick="switchTab('tab-scanner', document.querySelector('.tab-btn[onclick*=\'tab-scanner\']')); if(typeof updateBottomNav==='function') updateBottomNav('scanner');"
                                        style="width:100%; background:linear-gradient(135deg, #1eb349 0%, #a5cf37 100%); color:#ffffff; border:none; padding:0.75rem 1rem; border-radius:12px; font-size:0.82rem; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:0.45rem; box-shadow:0 3px 10px rgba(30,179,73,0.25);">
                                        <svg width="17" height="17" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                            <path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                                            <rect x="7" y="7" width="10" height="10" rx="1" />
                                        </svg>
                                        <span>Buka Live Scanner</span>
                                    </button>
                                    <div style="display:flex; align-items:center; justify-content:space-between; padding:0.4rem 0.75rem; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; font-size:0.72rem; color:#166534;">
                                        <span style="font-weight:700;">Tugas: {{ $myStaffPosition ?? 'Gate Scanner' }}</span>
                                        <span style="background:#dcfce7; padding:2px 8px; border-radius:999px; font-weight:700;">Gate #{{ $myStaffRecord?->gate_number ?? 1 }}</span>
                                    </div>
                                </div>
                            @else
                                {{-- Bukan Divisi Gate (Keamanan/Konsumsi/Stage): Tampilkan Penugasan Resmi Clean & Elegant --}}
                                <div style="display:flex; flex-direction:column; gap:0.5rem;">
                                    <div style="display:flex; align-items:center; justify-content:space-between; padding:0.65rem 0.85rem; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;">
                                        <div>
                                            <div style="font-size:0.68rem; color:#64748b; font-weight:600;">Posisi Penugasan</div>
                                            <div style="font-size:0.84rem; font-weight:800; color:#0f172a;">{{ $myStaffPosition ?? 'Kru Event' }}</div>
                                        </div>
                                        <span style="background:#e0f2fe; color:#0369a1; font-size:0.68rem; font-weight:700; padding:3px 9px; border-radius:999px;">
                                            Kru Aktif
                                        </span>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:0.45rem; padding:0.55rem 0.75rem; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:10px; font-size:0.72rem; color:#15803d; font-weight:600;">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                                        <span>Status operasional Anda terverifikasi oleh penyelenggara event.</span>
                                    </div>
                                </div>
                            @endif
                        @else
                            {{-- Mode Creator Event --}}
                            @if($isKycVerified ?? false)
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.65rem;">
                                    <button type="button" onclick="switchTab('tab-scanner')"
                                        style="background:linear-gradient(135deg, #1eb349 0%, #a5cf37 100%); color:#ffffff; border:none; padding:0.65rem 0.85rem; border-radius:12px; font-size:0.78rem; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:0.4rem; box-shadow:0 3px 10px rgba(30,179,73,0.25);">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                                            <rect x="7" y="7" width="10" height="10" rx="1" />
                                        </svg>
                                        <span>Buka Scanner</span>
                                    </button>
                                    <button type="button" onclick="switchTab('tab-data')"
                                        style="background:#f8fafc; color:#334155; border:1.5px solid #e2e8f0; padding:0.65rem 0.85rem; border-radius:12px; font-size:0.78rem; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:0.4rem;">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                        <span>Data Kehadiran</span>
                                    </button>
                                </div>
                            @else
                                <div style="display:grid; grid-template-columns:1fr 1fr; gap:0.65rem;">
                                    <button type="button" onclick="switchTab('tab-scanner')"
                                        style="background:#f8fafc; color:#334155; border:1.5px solid #e2e8f0; padding:0.65rem 0.85rem; border-radius:12px; font-size:0.78rem; font-weight:700; cursor:pointer; display:flex; align-items:center; justify-content:center; gap:0.4rem;">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                                            <rect x="7" y="7" width="10" height="10" rx="1" />
                                        </svg>
                                        <span>Buka Scanner</span>
                                    </button>
                                    <a href="{{ route('creator.kyc.index') }}"
                                        style="background:linear-gradient(135deg, #d97706 0%, #f59e0b 100%); color:#ffffff; border:none; padding:0.65rem 0.85rem; border-radius:12px; font-size:0.78rem; font-weight:700; text-decoration:none; display:flex; align-items:center; justify-content:center; gap:0.4rem; box-shadow:0 3px 10px rgba(217,119,6,0.25);">
                                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                            <circle cx="12" cy="11" r="3"/>
                                        </svg>
                                        <span>Verifikasi e-KYC</span>
                                    </a>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
                </div> {{-- Close .home-hero-row (Side-by-side Calendar & Event Card) --}}

                @else
                {{-- Card: Khusus Mode Kru saat belum ada penugasan / belum KYC — Eksplor Event & Lowongan Kru --}}
                @if(($isCrewMode ?? false) && isset($allTicketEvents) && $allTicketEvents->count() > 0)
                <div style="margin-bottom:1.25rem;">
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
                        <div style="display:flex; align-items:center; gap:0.4rem;">
                            <span style="font-size:1.1rem;">🎪</span>
                            <h5 style="margin:0; font-size:0.95rem; font-weight:800; color:#0f172a;">Eksplor Event & Lowongan Kru</h5>
                        </div>
                        <span style="font-size:0.72rem; color:#64748b; font-weight:600;">Swipe &rarr;</span>
                    </div>
                    <div style="display:flex; gap:0.85rem; overflow-x:auto; padding-bottom:0.5rem; scrollbar-width:none; -webkit-overflow-scrolling:touch; scroll-snap-type:x mandatory;">
                        @foreach($allTicketEvents as $ev)
                        @php
                            $evImg = null;
                            if (!empty($ev->og_image)) {
                                $evImg = \Illuminate\Support\Str::startsWith($ev->og_image, 'http') ? $ev->og_image : asset('storage/' . $ev->og_image);
                            } elseif (!empty($ev->featured_image)) {
                                $evImg = \Illuminate\Support\Str::startsWith($ev->featured_image, 'http') ? $ev->featured_image : asset('storage/' . $ev->featured_image);
                            } elseif (!empty($ev->image)) {
                                $evImg = \Illuminate\Support\Str::startsWith($ev->image, 'http') ? $ev->image : asset('storage/' . $ev->image);
                            }
                            $orgName = $ev->seller?->creatorProfile?->store_name ?: ($ev->seller?->name ?? 'Penyelenggara');
                        @endphp
                        <div style="flex:0 0 250px; scroll-snap-align:start; background:#ffffff; border:1px solid #e2e8f0; border-radius:20px; overflow:hidden; box-shadow:0 3px 12px rgba(0,0,0,0.04); display:flex; flex-direction:column; justify-content:space-between;">
                            <div>
                                <div style="position:relative; height:120px; background:linear-gradient(135deg,#052e16,#15803d); overflow:hidden;">
                                    @if($evImg)
                                        <img src="{{ $evImg }}" alt="{{ $ev->name }}" style="width:100%;height:100%;object-fit:cover;opacity:0.9;">
                                    @else
                                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;">
                                            <svg width="36" height="36" fill="none" stroke="rgba(255,255,255,0.3)" stroke-width="1.5" viewBox="0 0 24 24"><path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/></svg>
                                        </div>
                                    @endif
                                    <div style="position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,0.05) 0%,rgba(0,0,0,0.7) 100%);"></div>
                                    <span style="position:absolute;top:8px;left:8px;background:rgba(16,185,129,0.95);backdrop-filter:blur(4px);color:#fff;font-size:0.65rem;font-weight:700;padding:2px 8px;border-radius:999px;">Open Crew / Volunteer</span>
                                    @if($ev->event_date)
                                        <span style="position:absolute;bottom:8px;left:10px;font-size:0.68rem;font-weight:700;color:#fff;">📅 {{ $ev->event_date->translatedFormat('d M Y') }}</span>
                                    @endif
                                </div>
                                <div style="padding:0.75rem 0.9rem 0.4rem;">
                                    <div style="font-size:0.84rem;font-weight:700;color:#0f172a;line-height:1.3;margin-bottom:0.25rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $ev->name }}">{{ $ev->name }}</div>
                                    <div style="font-size:0.68rem;color:#64748b;margin-bottom:0.25rem;">📍 {{ $ev->event_location ?? 'Venue TBA' }}</div>
                                    <div style="font-size:0.68rem;color:#059669;font-weight:600;margin-bottom:0.65rem;">
                                        Penyelenggara: {{ $orgName }}
                                    </div>
                                </div>
                            </div>
                            <div style="padding:0 0.9rem 0.85rem;">
                                <a href="mailto:creator@buyle.id?subject={{ urlencode('Pendaftaran Volunteer / Kru Event - ' . $ev->name) }}&body={{ urlencode('Halo Admin & Penyelenggara ' . $orgName . ',' . "\n\n" . 'Saya tertarik untuk mengajukan diri sebagai volunteer / kru resmi pada event: ' . $ev->name . '.' . "\n\n" . 'Nama: ' . (auth()->user()->name ?? '') . "\n" . 'Email: ' . (auth()->user()->email ?? '')) }}"
                                   style="display:inline-flex;align-items:center;gap:0.35rem;background:linear-gradient(135deg,#1eb349,#a5cf37);color:#fff;font-size:0.72rem;font-weight:700;padding:0.45rem 0.75rem;border-radius:10px;text-decoration:none;width:100%;justify-content:center;box-shadow:0 3px 8px rgba(30,179,73,0.25);">
                                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>
                                    <span>Apply Volunteer / Crew</span>
                                </a>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @endif
                {{-- End KYC conditional --}}

            </div>

            {{-- TAB 1: SCANNER --}}
            <div id="tab-scanner" class="payout-tab-pane"
                style="display: {{ $activeTab === 'scanner' ? 'block' : 'none' }};">

                @if(!($hasKycBypass ?? (isset($kyc) && $kyc && $kyc->status === 'verified')))
                    <div
                        style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border: 1.5px solid #fcd34d; border-radius: 18px; padding: 1.75rem 1.5rem; text-align: center; margin-top: 0.5rem;">
                        <div
                            style="width: 52px; height: 52px; background: #fef3c7; border: 2px solid #fcd34d; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 0.85rem;">
                            <svg width="26" height="26" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <circle cx="12" cy="11" r="3" />
                            </svg>
                        </div>
                        <h3 style="font-size: 0.98rem; font-weight: 700; color: #92400e; margin: 0 0 0.4rem;">Verifikasi e-KYC
                            Diperlukan</h3>
                        <p style="font-size: 0.8rem; color: #b45309; line-height: 1.55; margin: 0 0 1.15rem;">Fitur <strong>Live
                                QR Scanner</strong> membutuhkan verifikasi e-KYC aktif demi keamanan sistem tiket event Anda.
                        </p>
                        <a href="{{ route('creator.ticket.profile') }}"
                            style="background: linear-gradient(135deg, #1eb349 0%, #a5cf37 100%); color: #fff; border: none; padding: 0.55rem 1.25rem; border-radius: 9px; font-size: 0.82rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem; box-shadow: 0 4px 12px rgba(30,179,73,0.3);">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5"
                                viewBox="0 0 24 24">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                                <circle cx="12" cy="11" r="3" />
                            </svg>
                            <span>Lengkapi e-KYC di Profil</span>
                        </a>
                    </div>
                @else
                    @if(!empty($isAssignedStaff) && (!isset($kyc) || is_null($kyc) || $kyc->status !== 'verified'))
                        <div style="background:#f0fdf4; border:1px solid #bbf7d0; border-radius:12px; padding:0.55rem 0.85rem; margin-bottom:0.85rem; display:flex; align-items:center; gap:0.5rem;">
                            <svg width="15" height="15" fill="none" stroke="#16a34a" stroke-width="2.4" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
                            <span style="font-size:0.72rem; color:#15803d; font-weight:700;">{{ $isCrewMode ? 'Mode Kru: Bebas e-KYC untuk scan tiket' : 'Mode Creator: Scan tiket event' }}</span>
                        </div>
                    @endif

                    {{-- Quick Mobile Stats Chips (Hanya tampil di tab scanner) --}}
                    @if(!($isCrewMode ?? false))
                    {{-- EO/Promotor: total event stats --}}
                    <div class="scanner-mobile-stats-row">
                        <div class="sm-stat-card">
                            <div class="sm-stat-icon" style="background:#f0fdf4; color:#166534; border:1px solid #bbf7d0;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <div class="sm-stat-content">
                                <span class="sm-stat-label">Hadir (Checked-In)</span>
                                <span class="sm-stat-val" id="smStatCheckedIn">{{ number_format($stats['checked_in']) }}</span>
                            </div>
                        </div>
                        <div class="sm-stat-card">
                            <div class="sm-stat-icon" style="background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe;">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v2z" />
                                    <path d="M13 5v14" />
                                </svg>
                            </div>
                            <div class="sm-stat-content">
                                <span class="sm-stat-label">Total Tiket</span>
                                <span class="sm-stat-val" id="smStatTotal">{{ number_format($stats['total']) }}</span>
                            </div>
                        </div>
                    </div>
                    @else
                    {{-- Volunteer/Crew: hanya tampilkan scan pribadi --}}
                    <div class="scanner-mobile-stats-row">
                        <div class="sm-stat-card" style="flex:1; background:linear-gradient(135deg,#f0fdf4,#dcfce7); border:1px solid #bbf7d0;">
                            <div class="sm-stat-icon" style="background:#1eb349; color:#fff; border:none; box-shadow:0 2px 8px rgba(30,179,73,0.3);">
                                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                                    <polyline points="22 4 12 14.01 9 11.01"/>
                                </svg>
                            </div>
                            <div class="sm-stat-content">
                                <span class="sm-stat-label" style="color:#166534; font-weight:700;">Scan Tiket Saya</span>
                                <span class="sm-stat-val" style="color:#15803d;">{{ number_format($myPersonalScanCount ?? 0) }}</span>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="prof-card">
                        <div class="prof-card-head">
                            <div style="display:flex; align-items:center; gap:0.5rem;">
                                <svg width="20" height="20" fill="none" stroke="#1eb349" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path
                                        d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                                    <rect x="7" y="7" width="10" height="10" rx="1" />
                                </svg>
                                Live Camera QR Ticket Scanner
                            </div>
                        </div>

                        <div class="form-body">
                            {{-- Input Manual (Full Width di Atas) --}}
                            <form id="manualScanForm" style="margin-bottom: 1.25rem;" onsubmit="handleManualSubmit(event)">
                                <label class="form-label"
                                    style="font-size:0.82rem; font-weight:700; color:#334155; margin-bottom:0.5rem; display:block;">Pemeriksaan
                                    Kode Tiket / Token (Manual)</label>
                                <div style="display: flex;">
                                    <input type="text" id="manualCodeInput" class="form-input-code"
                                        placeholder="Ketik Kode Tiket (misal: TKT-20260905-XXXX)...">
                                    <button class="btn-submit-scan" type="submit">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="M21 21l-4.35-4.35" />
                                        </svg>
                                        Periksa
                                    </button>
                                </div>
                            </form>

                            {{-- Header & Camera Switch Control --}}
                            <div class="scanner-controls-bar">
                                <div class="sc-bar-left">
                                    <div class="sc-bar-title">
                                        <svg width="16" height="16" fill="none" stroke="#1eb349" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        <span>Viewport Live Scanner</span>
                                    </div>
                                    <div id="signalWidget" title="Kekuatan Sinyal Internet" class="sc-signal-pill">
                                        <div id="signalBars"
                                            style="display:flex; align-items:flex-end; gap:1.5px; height:12px;">
                                            <div id="bar1"
                                                style="width:2.5px; height:3px; border-radius:1px; background:#cbd5e1;"></div>
                                            <div id="bar2"
                                                style="width:2.5px; height:5px; border-radius:1px; background:#cbd5e1;"></div>
                                            <div id="bar3"
                                                style="width:2.5px; height:7px; border-radius:1px; background:#cbd5e1;"></div>
                                            <div id="bar4"
                                                style="width:2.5px; height:9.5px; border-radius:1px; background:#cbd5e1;"></div>
                                            <div id="bar5"
                                                style="width:2.5px; height:12px; border-radius:1px; background:#cbd5e1;"></div>
                                        </div>
                                        <span id="signalLabel">Cepat</span>
                                    </div>
                                </div>
                                <div class="sc-bar-right">
                                    <label class="sc-pill-btn" title="Scan cepat otomatis tanpa popup modal yang memblokir">
                                        <input type="checkbox" id="autoScanToggle" checked
                                            style="accent-color:#1eb349; width:14px; height:14px; margin:0; cursor:pointer;"
                                            onchange="handleFastModeChange(this.checked)">
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5"
                                            viewBox="0 0 24 24">
                                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                                        </svg>
                                        <span>Fast Mode</span>
                                    </label>
                                    <button type="button" id="mirrorToggleBtn" onclick="toggleMirror()" class="sc-pill-btn"
                                        title="Cerminkan tampilan kamera">
                                        <svg id="mirrorIcon" width="13" height="13" fill="none" stroke="currentColor"
                                            stroke-width="2.2" viewBox="0 0 24 24">
                                            <path
                                                d="M8 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h3M16 3h3a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-3M12 2v20" />
                                        </svg>
                                        <span id="mirrorLabel">Mirror: ON</span>
                                    </button>
                                </div>
                            </div>

                            {{-- 2-COLUMN WORKSPACE: KIRI KAMERA, KANAN HASIL SCAN (COMPACT & PROPORTIONAL) --}}
                            <div class="scanner-workspace-grid">
                                {{-- Kolom Kiri: Kamera Viewport --}}
                                <div class="scanner-camera-col">
                                    {{-- Smart Real-Time Video Guidance Banner (Pencahayaan & Jarak QR Presisi) --}}
                                    <div id="smartGuideBanner" class="smart-guide-banner">
                                        <svg id="smartGuideIcon" width="16" height="16" fill="none" stroke="currentColor"
                                            stroke-width="2.2" viewBox="0 0 24 24" style="flex-shrink:0;">
                                            <circle cx="12" cy="12" r="10"></circle>
                                            <line x1="12" y1="16" x2="12" y2="12"></line>
                                            <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                        </svg>
                                        <span id="smartGuideText" style="flex:1;">Pencahayaan Baik: Arahkan QR Code ke
                                            kamera</span>
                                    </div>
                                    <div id="reader"></div>

                                    {{-- Fullscreen Button (Mobile Only) --}}
                                    <button type="button" id="openFullscreenBtn" onclick="openFullscreenScanner()">
                                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"
                                            viewBox="0 0 24 24">
                                            <path
                                                d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3" />
                                        </svg>
                                        Buka Mode Fullscreen Scanner
                                    </button>
                                </div>

                                {{-- Kolom Kanan: Live Data Hasil Scan --}}
                                <div class="scanner-data-col">
                                    <div id="scannerResultPanel" class="scanner-result-panel">

                                        {{-- 1. State Idle (Menunggu Scan) --}}
                                        <div id="resStateIdle"
                                            style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 1.25rem 0.75rem;">
                                            <div
                                                style="width: 64px; height: 64px; border-radius: 20px; background: #f0fdf4; border: 1.5px solid #bbf7d0; display: flex; align-items: center; justify-content: center; color: #1eb349; margin-bottom: 1rem; box-shadow: 0 8px 20px rgba(30, 179, 73, 0.12);">
                                                <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2"
                                                    viewBox="0 0 24 24">
                                                    <path
                                                        d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                                                    <rect x="7" y="7" width="10" height="10" rx="1.5" />
                                                </svg>
                                            </div>
                                            <div
                                                style="display: inline-flex; align-items: center; gap: 6px; padding: 0.25rem 0.75rem; border-radius: 999px; background: #e0f2fe; color: #0369a1; font-size: 0.73rem; font-weight: 700; margin-bottom: 0.65rem;">
                                                <span
                                                    style="width: 7px; height: 7px; border-radius: 50%; background: #0284c7; display: inline-block;"></span>
                                                Kamera Siap Memindai
                                            </div>
                                            <h4
                                                style="font-size: 1.05rem; font-weight: 700; color: #0f172a; margin: 0 0 0.35rem 0;">
                                                Menunggu Scan Tiket</h4>
                                            <p
                                                style="font-size: 0.8rem; color: #64748b; line-height: 1.5; margin: 0 0 1.25rem 0; max-width: 300px;">
                                                Arahkan QR Code pengunjung ke kamera di sebelah kiri, atau ketik kode tiket pada
                                                kolom di atas.
                                            </p>
                                            <div
                                                style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 12px; padding: 0.75rem 0.85rem; width: 100%; box-sizing: border-box; text-align: left;">
                                                <div
                                                    style="font-size: 0.74rem; font-weight: 700; color: #334155; margin-bottom: 0.25rem; display: flex; align-items: center; gap: 5px;">
                                                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#1eb349"
                                                        stroke-width="2.2">
                                                        <circle cx="12" cy="12" r="10" />
                                                        <line x1="12" y1="16" x2="12" y2="12" />
                                                        <line x1="12" y1="8" x2="12.01" y2="8" />
                                                    </svg>
                                                    Tips Verifikasi Cepat:
                                                </div>
                                                <div style="font-size: 0.73rem; color: #64748b; line-height: 1.4;">
                                                    Posisikan layar pengunjung lurus dengan kamera. Tiket valid akan langsung
                                                    tercatat dan berbunyi lonceng sukses.
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 2. State Loading --}}
                                        <div id="resStateLoading"
                                            style="display: none; flex-direction: column; align-items: center; text-align: center; padding: 2.5rem 1rem;">
                                            <svg width="44" height="44" stroke="#1eb349" stroke-width="2.5" fill="none"
                                                viewBox="0 0 24 24"
                                                style="animation:spin 1s linear infinite; margin-bottom: 1rem;">
                                                <circle cx="12" cy="12" r="10" stroke-dasharray="31" stroke-dashoffset="10" />
                                            </svg>
                                            <h4
                                                style="font-size: 1rem; font-weight: 700; color: #0f172a; margin-bottom: 0.35rem;">
                                                Memverifikasi Tiket...</h4>
                                            <p id="resLoadingCode"
                                                style="font-size: 0.82rem; color: #64748b; font-family: monospace;"></p>
                                        </div>

                                        {{-- 3. State Active Result (Muncul Data Saat Scan) --}}
                                        <div id="resStateActive"
                                            style="display: none; flex-direction: column; justify-content: space-between; height: 100%;">
                                            <div>
                                                {{-- Status Banner --}}
                                                <div id="resActiveBanner"
                                                    style="display: flex; align-items: center; gap: 0.75rem; padding: 0.85rem 1rem; border-radius: 14px; margin-bottom: 0.85rem;">
                                                    <div id="resActiveIcon" style="flex-shrink: 0;"></div>
                                                    <div style="flex: 1; min-width: 0;">
                                                        <div id="resActiveStatusTag"
                                                            style="font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2px;">
                                                        </div>
                                                        <h4 id="resActiveTitle"
                                                            style="font-size: 0.96rem; font-weight: 700; margin: 0; line-height: 1.25;">
                                                        </h4>
                                                    </div>
                                                </div>

                                                {{-- Message --}}
                                                <p id="resActiveMsg"
                                                    style="font-size: 0.8rem; color: #475569; line-height: 1.45; margin: 0 0 0.85rem 0;">
                                                </p>

                                                {{-- Ticket Details Card --}}
                                                <div id="resActiveDetailsCard"
                                                    style="background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 0.85rem 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; flex-direction: column; gap: 0.6rem;">
                                                    <div
                                                        style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px dashed #f1f5f9; padding-bottom: 0.45rem;">
                                                        <span style="font-size: 0.74rem; font-weight: 600; color: #64748b;">Kode
                                                            Tiket</span>
                                                        <code id="resActiveCode"
                                                            style="font-size: 0.83rem; font-weight: 700; color: #166534; background: #f0fdf4; padding: 0.2rem 0.5rem; border-radius: 6px; border: 1px solid #bbf7d0;">-</code>
                                                    </div>
                                                    <div
                                                        style="display: flex; justify-content: space-between; align-items: flex-start; gap: 0.5rem;">
                                                        <span
                                                            style="font-size: 0.74rem; font-weight: 600; color: #64748b; flex-shrink: 0;">Event</span>
                                                        <span id="resActiveEvent"
                                                            style="font-size: 0.78rem; font-weight: 700; color: #334155; text-align: right;">-</span>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- Footer Controls & Auto Next Indicator --}}
                                            <div
                                                style="margin-top: 1rem; padding-top: 0.75rem; border-top: 1px solid #f1f5f9; display: flex; align-items: center; justify-content: space-between;">
                                                <span id="resActiveNextIndicator"
                                                    style="font-size: 0.74rem; color: #166534; font-weight: 600; display: flex; align-items: center; gap: 5px;">
                                                    <span
                                                        style="display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #16a34a;"></span>
                                                    Siap scan berikutnya
                                                </span>
                                                <button type="button" onclick="resetToIdleState()"
                                                    style="background: #f8fafc; border: 1px solid #e2e8f0; font-size: 0.73rem; font-weight: 700; color: #475569; border-radius: 999px; padding: 0.3rem 0.75rem; cursor: pointer; transition: all 0.2s;">
                                                    Reset View
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            {{-- TAB 2: DATA KEHADIRAN & EVENT --}}
            <div id="tab-data" class="payout-tab-pane" style="display: {{ $activeTab === 'data' ? 'block' : 'none' }};">
                
                {{-- CARD 1: FILTER & EXPORT --}}
                <div class="prof-card" style="margin-bottom: 1.25rem;">
                    <div class="prof-card-head attendance-card-head">
                        <div class="att-head-left">
                            <svg width="18" height="18" fill="none" stroke="#1eb349" stroke-width="2.2" viewBox="0 0 24 24">
                                <path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                            </svg>
                            <span class="att-head-title">Filter & Ekspor Data</span>
                            <span class="att-head-extra">Presensi & Percetakan</span>
                        </div>
                        <div class="att-head-actions">
                            {{-- Dropdown Export Modern --}}
                            <div class="export-dropdown-wrap">
                                <button type="button" class="btn-export-sm" onclick="toggleExportMenu(event)" title="Pilihan Ekspor Data">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                        <polyline points="7 10 12 15 17 10" />
                                        <line x1="12" y1="15" x2="12" y2="3" />
                                    </svg>
                                    <span>Export Data</span>
                                    <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="margin-left: 2px;">
                                        <polyline points="6 9 12 15 18 9"/>
                                    </svg>
                                </button>
                                <div id="exportMenuDropdown" class="export-menu-dropdown">
                                    <a id="btnExportExcel" href="{{ route('creator.ticket.scanner.export', request()->all()) }}" class="export-menu-item">
                                        <div style="width: 28px; height: 28px; border-radius: 8px; background: #f0fdf4; color: #16a34a; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                                <polyline points="14 2 14 8 20 8"/>
                                                <line x1="8" y1="13" x2="16" y2="13"/>
                                                <line x1="8" y1="17" x2="16" y2="17"/>
                                            </svg>
                                        </div>
                                        <div style="flex: 1;">
                                            <div style="color: #0f172a; font-weight: 700; font-size: 0.8rem;">Export Excel / CSV</div>
                                            <div style="color: #64748b; font-size: 0.7rem; font-weight: 500;">Rekap data pengunjung & presensi</div>
                                        </div>
                                    </a>
                                    <a id="btnExportPdfWristbands" href="{{ route('creator.ticket.scanner.export-wristbands-pdf', request()->all()) }}" target="_blank" class="export-menu-item" style="border-top: 1px solid #f1f5f9;">
                                        <div style="width: 28px; height: 28px; border-radius: 8px; background: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                                <line x1="7" y1="8" x2="7" y2="16"/>
                                                <line x1="10" y1="8" x2="10" y2="16"/>
                                                <line x1="14" y1="8" x2="14" y2="16"/>
                                                <line x1="17" y1="8" x2="17" y2="16"/>
                                            </svg>
                                        </div>
                                        <div style="flex: 1;">
                                            <div style="display: flex; align-items: center; gap: 5px;">
                                                <span style="color: #0f172a; font-weight: 700; font-size: 0.8rem;">Export PDF Gelang Fisik</span>
                                                <span style="background: #eff6ff; color: #2563eb; font-size: 0.65rem; padding: 1px 5px; border-radius: 4px; font-weight: 700;">Vendor</span>
                                            </div>
                                            <div style="color: #64748b; font-size: 0.7rem; font-weight: 500;">Barcode 1D & No. Tiket cetak gelang</div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-body" style="padding-top: 1rem;">
                        <div class="filter-panel" style="margin-bottom: 0;">
                            <div class="filter-grid">
                                {{-- Search Input (0ms Live Filter, Tanpa Loading Page) --}}
                                <div class="filter-search-wrap">
                                    <div class="input-icon-wrap" style="flex: 1;">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24" class="icon-left">
                                            <circle cx="11" cy="11" r="8" />
                                            <path d="M21 21l-4.35-4.35" />
                                        </svg>
                                        <input type="text" id="instantSearchInput" value="{{ $search }}"
                                            class="filter-input" placeholder="Ketik nama, email, no HP, kode tiket..."
                                            oninput="runInstantFilter()" autocomplete="off">
                                    </div>

                                    <button type="button" onclick="resetInstantFilter()" class="btn-reset"
                                        title="Reset Pencarian & Filter">
                                        Reset
                                    </button>
                                </div>

                                {{-- Event Selector --}}
                                <div class="filter-selects-row">
                                <div class="input-icon-wrap filter-select-wrap">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" class="icon-left">
                                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                                        <line x1="16" y1="2" x2="16" y2="6" />
                                        <line x1="8" y1="2" x2="8" y2="6" />
                                        <line x1="3" y1="10" x2="21" y2="10" />
                                    </svg>
                                    <select id="instantEventFilter" class="filter-select" onchange="runInstantFilter()">
                                        <option value="">Semua Event</option>
                                        @foreach($events as $event)
                                            <option value="{{ $event->id }}" {{ (string) $selectedEventId === (string) $event->id ? 'selected' : '' }}>
                                                {{ $event->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                {{-- Status Filter --}}
                                <div class="input-icon-wrap filter-select-wrap">
                                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" class="icon-left">
                                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                        <polyline points="22 4 12 14.01 9 11.01" />
                                    </svg>
                                    <select id="instantStatusFilter" class="filter-select" onchange="runInstantFilter()">
                                        <option value="">Semua Status</option>
                                        <option value="used" {{ $statusFilter === 'used' ? 'selected' : '' }}>Checked-In
                                            (Hadir)</option>
                                        <option value="valid" {{ $statusFilter === 'valid' ? 'selected' : '' }}>Belum Hadir
                                        </option>
                                        <option value="cancelled" {{ $statusFilter === 'cancelled' ? 'selected' : '' }}>
                                            Dibatalkan</option>
                                    </select>
                                </div>
                                </div>
                            </div>

                            {{-- MINI CHIPS VARIASI TIKET (COMPACT & HANYA MUNCUL KETIKA EVENT DIPILIH) --}}
                            <div id="eventVariantChipsWrap" class="variant-chips-wrap" style="display: none;">
                                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.45rem;">
                                    <span style="font-size: 0.7rem; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em;">
                                        Variasi Tiket
                                    </span>
                                    <span id="variantChipsEventName" style="font-size: 0.7rem; font-weight: 600; color: #16a34a;"></span>
                                </div>
                                <div id="eventVariantChipsList" class="variant-chips-scroll">
                                    {{-- Diisi secara dinamis via JS sesuai event yang dipilih --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- CARD 2: RINGKASAN STATISTIK --}}
                <div class="stat-grid" style="margin-bottom: 1.25rem;">
                    {{-- Card 1: Total Tiket --}}
                    <div class="stat-card">
                        <div class="stat-head">
                            <span class="stat-title">Tiket Terjual</span>
                            <div class="stat-icon-bubble">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v2z" />
                                    <path d="M13 5v14" />
                                </svg>
                            </div>
                        </div>
                        <div class="stat-val" id="statTotalVal">
                            {{ number_format($stats['total_sold']) }}<span id="statRemainingVal" style="font-size: 0.55em; font-weight: 600; color: #64748b;">/{{ number_format($stats['remaining']) }}</span>
                        </div>
                        <div class="stat-sub">
                            <span>Tiket Terjual / Sisa</span>
                        </div>
                    </div>

                    {{-- Card 2: Total Penjualan / Omzet (Menggantikan Tiket Dibatalkan) --}}
                    <div class="stat-card">
                        <div class="stat-head">
                            <span class="stat-title">Total Penjualan</span>
                            <div class="stat-icon-bubble" style="background:#ecfdf5; color:#059669; border-color:#a7f3d0;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-val" id="statRevenueVal" style="font-size:1.15rem; color:#0f172a; letter-spacing:-0.5px;">
                            Rp {{ number_format($stats['revenue'] ?? 0, 0, ',', '.') }}
                        </div>
                        <div class="stat-sub">
                            <span style="color:#059669; font-weight:700;">Omzet Tiket Masuk</span>
                        </div>
                    </div>

                    {{-- Card 3: Checked-In (Hadir) --}}
                    <div class="stat-card">
                        <div class="stat-head">
                            <span class="stat-title">Sudah Hadir</span>
                            <div class="stat-icon-bubble">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5"
                                    viewBox="0 0 24 24">
                                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14" />
                                    <polyline points="22 4 12 14.01 9 11.01" />
                                </svg>
                            </div>
                        </div>
                        <div class="stat-val" id="statCheckedInVal">{{ number_format($stats['checked_in']) }}</div>
                        <div class="stat-sub">
                            <span>Tiket Sudah Discan</span>
                        </div>
                    </div>

                    {{-- Card 4: Belum Check-In --}}
                    <div class="stat-card">
                        <div class="stat-head">
                            <span class="stat-title">Belum Check-In</span>
                            <div class="stat-icon-bubble">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2"
                                    viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10" />
                                    <polyline points="12 6 12 12 16 14" />
                                </svg>
                            </div>
                        </div>
                        <div class="stat-val" id="statUncheckedVal">{{ number_format($stats['unchecked']) }}</div>
                        <div class="stat-sub">
                            <span>Menunggu Masuk Gate</span>
                        </div>
                    </div>

                    {{-- Card 5: Tingkat Kehadiran (% Rate) --}}
                    <div class="stat-card">
                        <div class="stat-head">
                            <span class="stat-title">Kehadiran</span>
                            <div class="stat-icon-bubble" style="background:#f0fdf4; color:#16a34a; border-color:#bbf7d0;">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="8.5" cy="7" r="4"></circle>
                                    <polyline points="17 11 19 13 23 9"></polyline>
                                </svg>
                            </div>
                        </div>
                        <div class="stat-val" id="statAttendanceRateVal">{{ $stats['rate'] }}%</div>
                        <div class="stat-sub">
                            <span class="pill-badge" id="statCheckedInRate">Persentase Hadir</span>
                        </div>
                    </div>
                </div>

                {{-- CARD 3: DAFTAR PENGUNJUNG EVENT (CARD TERPISAH MURNI OVERVIEW + DETAIL) --}}
                <div class="prof-card">
                    <div class="prof-card-head attendance-card-head">
                        <div class="att-head-left">
                            <svg width="18" height="18" fill="none" stroke="#1eb349" stroke-width="2.2" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span class="att-head-title">Daftar Pengunjung Event</span>
                            <span class="att-head-extra" id="cardListTotalSubtitle">{{ $tickets->total() }} Pengunjung</span>
                        </div>
                    </div>

                    <div class="form-body" style="padding-top: 1.15rem;">
                        <div id="attendanceCardsList" class="attendance-cards-wrap">
                            @forelse($tickets as $ticket)
                                <div class="visitor-card"
                                     data-event-id="{{ $ticket->product_id }}"
                                     data-status="{{ $ticket->status }}"
                                     data-search="{{ strtolower(($ticket->holder_name ?? '') . ' ' . ($ticket->ticket_code ?? '') . ' ' . ($ticket->holder_email ?? '') . ' ' . ($ticket->holder_phone ?? '') . ' ' . ($ticket->product?->name ?? '') . ' ' . implode(' ', is_array($ticket->extra_data) ? array_values($ticket->extra_data) : [])) }}">
                                    <div class="visitor-card-main">
                                        <div class="visitor-avatar">
                                            {{ strtoupper(substr($ticket->holder_name ?? 'P', 0, 1)) }}
                                        </div>
                                        <div class="visitor-info">
                                            <div class="visitor-name">{{ $ticket->holder_name ?: 'Pengunjung' }}</div>
                                            <div class="visitor-meta">
                                                <span class="visitor-code">{{ $ticket->ticket_code }}</span>
                                                <span class="visitor-dot">•</span>
                                                <span class="visitor-event" title="{{ $ticket->product?->name }}">{{ $ticket->product?->name ?? 'Event' }}</span>
                                                @if($ticket->checked_in_at)
                                                    <span class="visitor-dot">•</span>
                                                    <span style="color: #16a34a; font-weight: 600;">Hadir {{ $ticket->checked_in_at->format('H:i') }}</span>
                                                @endif
                                            </div>
                                            @if(!empty($ticket->extra_data) && is_array($ticket->extra_data))
                                                <div style="display:flex; flex-wrap:wrap; gap:4px; margin-top:4px;">
                                                    @foreach($ticket->extra_data as $ek => $ev)
                                                        @if($ev !== null && $ev !== '')
                                                            <span style="display:inline-block; font-size:0.65rem; background:#F0FDF4; border:1px solid #BBF7D0; border-radius:6px; padding:1px 6px; color:#166534; font-weight:600;">
                                                                {{ ucfirst(str_replace('_', ' ', $ek)) }}: {{ $ev }}
                                                            </span>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="visitor-card-actions">
                                        @if($ticket->status === 'used')
                                            <button type="button" class="btn-status-icon hadir" title="Hadir (Checked-In)" onclick="toggleCheckinStatus({{ $ticket->id }}, this)">
                                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                            </button>
                                        @elseif($ticket->status === 'cancelled')
                                            <button type="button" class="btn-status-icon cancelled" title="Dibatalkan">
                                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
                                            </button>
                                        @else
                                            <button type="button" class="btn-status-icon belum" title="Belum Hadir" onclick="toggleCheckinStatus({{ $ticket->id }}, this)">
                                                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                            </button>
                                        @endif
                                        <button type="button" class="btn-detail-icon" onclick="openTicketDetailModal({{ $ticket->id }})" title="Lihat Detail">
                                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div style="text-align: center; padding: 3rem 1rem; color: #94a3b8;">
                                    <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin-bottom: 0.75rem; opacity: 0.4;">
                                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                        <circle cx="9" cy="7" r="4" />
                                    </svg>
                                    <div style="font-weight: 700; color: #334155; margin-bottom: 0.25rem; font-size: 0.95rem;">Belum Ada Data Tiket / Kehadiran</div>
                                    <div style="font-size: 0.8rem; color: #64748b;">Tiket pembeli yang sudah lunas akan otomatis tercantum pada daftar pengunjung ini.</div>
                                </div>
                            @endforelse
                        </div>

                        @if($tickets->hasPages())
                            <div id="attendancePaginationWrap" style="margin-top: 1.25rem;">
                                {{ $tickets->links() }}
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- TAB 3: GATE SCANNER ACCESS (SIMPLIFIED: NAMA & PASSWORD CREW + BUYLE.ID/LOGIN-TICKETING) --}}
            <div id="tab-gate" class="payout-tab-pane" style="display: {{ $activeTab === 'gate' ? 'block' : 'none' }};">
                <div class="prof-card">
                    <div class="prof-card-head"
                        style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:0.75rem;">
                        <div
                            style="display:flex; align-items:center; gap:0.5rem; font-weight:700; font-size:1rem; color:#0f172a;">
                            <svg width="20" height="20" fill="none" stroke="#1eb349" stroke-width="2.2" viewBox="0 0 24 24">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <line x1="19" y1="8" x2="19" y2="14" />
                                <line x1="22" y1="11" x2="16" y2="11" />
                            </svg>
                            <span>Akses Crew Gate</span>
                        </div>
                    </div>

                    <div class="prof-card-body" style="padding:1.25rem 1.5rem;">

                        @if($events->count() === 0)
                            <div style="text-align:center; padding:2.5rem 1rem; color:#94a3b8;">
                                <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5"
                                    viewBox="0 0 24 24" style="margin-bottom:0.5rem;">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <div style="font-weight:600; color:#334155; font-size:0.9rem;">Belum Ada Event Tiket</div>
                                <p style="font-size:0.8rem; margin-top:0.2rem;">Buat produk bertipe tiket untuk mengaktifkan
                                    Gate Scanner.</p>
                            </div>
                        @else
                                        {{-- FORM TAMBAH CREW BARU (SEJAJAR & COMPACT) --}}
                                        <div
                                            style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:16px; padding:1.15rem; margin-bottom:1.5rem; box-shadow:0 2px 10px rgba(0,0,0,0.02);">
                                            <div
                                                style="display:flex; align-items:center; gap:0.45rem; font-size:0.85rem; font-weight:700; color:#0f172a; margin-bottom:0.85rem;">
                                                <svg width="15" height="15" fill="none" stroke="#1eb349" stroke-width="2.5"
                                                    viewBox="0 0 24 24">
                                                    <line x1="12" y1="5" x2="12" y2="19" />
                                                    <line x1="5" y1="12" x2="19" y2="12" />
                                                </svg>
                                                <span>Daftarkan Crew Baru</span>
                                            </div>

                                            <form id="formAddStaffSimple" onsubmit="submitSimpleAddStaff(event)">
                                                <div class="staff-add-grid">
                                                    {{-- Event Selector --}}
                                                    <div class="staff-field-group">
                                                        <label class="staff-field-label">
                                                            Pilih Event Tiket
                                                        </label>
                                                        <select id="simpleStaffProductId" required class="staff-form-control staff-form-select" onchange="checkStaffUsernameLive()">
                                                            @foreach($events as $ev)
                                                                <option value="{{ $ev->id }}">{{ $ev->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    {{-- Input Cari via Username --}}
                                                    <div class="staff-field-group">
                                                        <label class="staff-field-label">
                                                            Username Crew (@...)
                                                        </label>
                                                        <div style="position:relative; display:flex; align-items:center;">
                                                            <span style="position:absolute; left:0.75rem; color:#94a3b8; font-weight:700; font-size:0.85rem; pointer-events:none;">@</span>
                                                            <input type="text" id="simpleStaffUsername" required
                                                                placeholder="username akun"
                                                                autocomplete="off"
                                                                oninput="checkStaffUsernameLive()"
                                                                class="staff-form-control"
                                                                style="padding-left: 1.8rem; padding-right: 2rem;">
                                                            <div id="simpleStaffUsernameSpinner" style="position:absolute; right:0.65rem; display:none;">
                                                                <svg style="animation:spin 1s linear infinite; width:14px; height:14px; color:#1eb349;" fill="none" viewBox="0 0 24 24"><circle style="opacity:0.25;" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path style="opacity:0.75;" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path></svg>
                                                            </div>
                                                        </div>
                                                        <div id="simpleStaffUserPreview" style="position:absolute; top:calc(100% + 2px); left:0; right:0; font-size:0.72rem; z-index:10;"></div>
                                                    </div>

                                                    {{-- Input Posisi / Divisi Crew --}}
                                                    <div class="staff-field-group">
                                                        <label class="staff-field-label">
                                                            Posisi / Divisi
                                                        </label>
                                                        <select id="simpleStaffRolePosition" required class="staff-form-control staff-form-select">
                                                            <option value="Gate Scanner" selected>Gate Scanner (Pemeriksa Tiket)</option>
                                                            <option value="Ticketing">Ticketing & Loket</option>
                                                            <option value="Registrasi">Registrasi & Akreditasi</option>
                                                            <option value="Perlengkapan">Perlengkapan & Stage</option>
                                                            <option value="Keamanan">Keamanan & Crowd Control</option>
                                                            <option value="Lainnya">Lainnya / Umum</option>
                                                        </select>
                                                    </div>

                                                    {{-- Submit Button (Identical Height & Baseline) --}}
                                                    <div class="staff-btn-group">
                                                        <label class="staff-field-label" style="visibility:hidden; user-select:none;">&nbsp;</label>
                                                        <button type="submit" id="btnSubmitSimpleStaff" class="staff-submit-btn">
                                                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                                                                viewBox="0 0 24 24">
                                                                <line x1="12" y1="5" x2="12" y2="19" />
                                                                <line x1="5" y1="12" x2="19" y2="12" />
                                                            </svg>
                                                            <span>Daftarkan Crew</span>
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>

                            {{-- DAFTAR CREW TERDAFTAR --}}
                            <div>
                                <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:0.75rem;">
                                    <div
                                        style="font-size:0.84rem; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:0.4rem;">
                                        <svg width="15" height="15" fill="none" stroke="#1eb349" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                        <span>Crew Terdaftar (<span
                                                id="simpleStaffTotalCount">{{ isset($gateStaffList) ? $gateStaffList->count() : 0 }}</span>)</span>
                                    </div>
                                    <button type="button" onclick="loadAllStaff(true)" id="btnSyncStaff"
                                        style="background:#f0fdf4; border:1px solid #bbf7d0; color:#166534; font-size:0.75rem; font-weight:700; cursor:pointer; display:inline-flex; align-items:center; gap:0.3rem; padding:4px 10px; border-radius:8px; transition:all 0.15s ease;">
                                        <svg id="syncStaffIcon" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2"
                                            viewBox="0 0 24 24" style="transition:transform 0.5s ease;">
                                            <polyline points="23 4 23 10 17 10"></polyline>
                                            <path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"></path>
                                        </svg>
                                        <span>Sinkronkan</span>
                                    </button>
                                </div>

                                <div id="simpleStaffListContainer" style="display:flex; flex-direction:column; gap:0.5rem;">
                                    @if(isset($gateStaffList) && $gateStaffList->count() > 0)
                                        @foreach($gateStaffList as $st)
                                            <div id="staff-row-{{ $st->id }}"
                                                style="display:flex; align-items:center; justify-content:space-between; gap:0.75rem; background:#ffffff; border:1.5px solid #e2e8f0; border-radius:12px; padding:0.75rem 1rem; box-shadow:0 2px 6px rgba(0,0,0,0.02);">
                                                <div style="display:flex; align-items:center; gap:0.75rem; min-width:0; flex:1;">
                                                    <div
                                                        style="width:36px; height:36px; border-radius:10px; background:#f0fdf4; border:1px solid #bbf7d0; color:#1eb349; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem; flex-shrink:0; overflow:hidden;">
                                                        <img src="{{ $st->avatar_url }}" alt="{{ $st->name }}"
                                                            style="width:100%; height:100%; object-fit:cover;"
                                                            onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($st->name) }}&background=1eb349&color=ffffff&bold=true&size=128';">
                                                    </div>
                                                    <div style="min-width:0;">
                                                        <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                                                            <strong
                                                                style="color:#0f172a; font-size:0.86rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                                {{ $st->name }}
                                                            </strong>
                                                            @if($st->user && $st->user->username)
                                                                <span style="font-size:0.74rem; color:#64748b; font-weight:500;">({{ '@' . $st->user->username }})</span>
                                                            @endif
                                                        </div>
                                                        <div style="font-size:0.75rem; color:#64748b; margin-top:2px; display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                                                            <span>Divisi: <strong style="color:#0f172a; font-weight:700;">{{ $st->role_position ?? 'Gate Scanner' }}</strong> | {{ $st->product ? $st->product->name : 'Event' }}</span>
                                                            @if(stripos($st->role_position ?? 'Gate Scanner', 'scanner') !== false || stripos($st->role_position ?? '', 'gate') !== false)
                                                                <span style="display:inline-flex; align-items:center; gap:3px; background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; padding:1px 8px; border-radius:999px; font-weight:700; font-size:0.7rem;">
                                                                    <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg>
                                                                    {{ number_format($st->scans_count ?? 0) }} Tiket Discan
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                                <div style="display:flex; align-items:center; gap:0.6rem; flex-shrink:0;">
                                                    <button type="button" onclick="toggleStaffSimple('{{ $st->product_id }}', {{ $st->id }}, this)"
                                                        class="badge-status {{ $st->is_active ? 'badge-used' : 'badge-cancelled' }}"
                                                        style="cursor:pointer; border:none; font-size:0.72rem; padding:0.25rem 0.65rem; font-weight:700;">
                                                        {{ $st->is_active ? 'Aktif' : 'Nonaktif' }}
                                                    </button>
                                                    <button type="button"
                                                        onclick="deleteStaffSimple('{{ $st->product_id }}', {{ $st->id }}, '{{ addslashes($st->name) }}')"
                                                        title="Hapus Crew"
                                                        style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; border-radius:8px; padding:0.35rem 0.5rem; cursor:pointer; display:inline-flex; align-items:center;">
                                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"
                                                            viewBox="0 0 24 24">
                                                            <polyline points="3 6 5 6 21 6"></polyline>
                                                            <path
                                                                d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2">
                                                            </path>
                                                        </svg>
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    @else
                                        <div
                                            style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:12px; padding:1.5rem; text-align:center; color:#94a3b8; font-size:0.8rem;">
                                            Belum ada crew gate terdaftar. Gunakan formulir di atas untuk mendaftarkan akun crew baru.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

        </div>
    </div>
    </div>

        @include('creator.ticket_ots_tab')

    </div> {{-- Close .bio-content --}}

    </div> {{-- Close .bio-layout --}}

    {{-- ══ MOBILE BOTTOM NAVIGATION BAR (like /pos page) ══ --}}
    @php
        $isKycVerified = isset($kyc) && $kyc && $kyc->status === 'verified';
        // Tab Data Kehadiran & Akses Panitia Gate HANYA untuk Mode Creator yang sudah terverifikasi e-KYC
        $showCreatorAdminTabs = !($isCrewMode ?? false) && $isKycVerified;
    @endphp
    <div class="scanner-bottom-nav-wrap" id="scannerBottomNavWrap">
        <div class="scanner-bottom-nav-bar" style="{{ !$showCreatorAdminTabs ? 'grid-template-columns: 1fr 1fr 52px 1fr !important;' : 'grid-template-columns: 1fr 1fr 52px 1fr 1fr 1fr !important;' }}">
            {{-- 1. Home (Pojok Kiri) --}}
            <button type="button" class="scanner-nav-item {{ $activeTab === 'home' ? 'active' : '' }}" id="scanNavHome"
                onclick="switchTab('tab-home', this); updateBottomNav('home')" title="Home Event">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                    <polyline points="9 22 9 12 15 12 15 22" />
                </svg>
            </button>

            @if($showCreatorAdminTabs)
            {{-- 2. Data Kehadiran (Clipboard Checklist - Hanya Creator Mode) --}}
            <button type="button" class="scanner-nav-item {{ $activeTab === 'data' ? 'active' : '' }}" id="scanNavData"
                onclick="switchTab('tab-data', this); updateBottomNav('data')" title="Data Kehadiran">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2" />
                    <rect x="9" y="3" width="6" height="4" rx="2" />
                    <path d="m9 14 2 2 4-4" />
                </svg>
            </button>
            @endif

            {{-- 3. Center Scanner (Larger Prominent Floating Circle Button) --}}
            <button type="button" class="scanner-nav-item scanner-nav-center {{ $activeTab === 'scanner' ? 'active' : '' }}"
                id="scanNavScanner" onclick="switchTab('tab-scanner', this); updateBottomNav('scanner')"
                title="Live QR Scanner">
                <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path
                        d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2" />
                    <rect x="7" y="7" width="10" height="10" rx="1" />
                </svg>
            </button>

            {{-- 4. Kasir Loket OTS --}}
            <button type="button" class="scanner-nav-item {{ $activeTab === 'ots' ? 'active' : '' }}" id="scanNavOts"
                onclick="switchTab('tab-ots', this); updateBottomNav('ots')" title="Kasir Loket OTS">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <rect x="2" y="4" width="20" height="16" rx="3" />
                    <line x1="2" y1="10" x2="22" y2="10" />
                    <circle cx="7" cy="15" r="1.5" />
                    <line x1="12" y1="15" x2="17" y2="15" />
                </svg>
            </button>

            @if($showCreatorAdminTabs)
            {{-- 5. Akses Gate Panitia (Hanya Creator Mode) --}}
            <button type="button" class="scanner-nav-item {{ $activeTab === 'gate' ? 'active' : '' }}" id="scanNavGate"
                onclick="switchTab('tab-gate', this); updateBottomNav('gate')" title="Akses Gate Panitia">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path d="M10 2h4a1 1 0 0 1 1 1v2H9V3a1 1 0 0 1 1-1z" />
                    <rect x="4" y="5" width="16" height="15" rx="3" />
                    <circle cx="12" cy="11" r="2.5" />
                    <path d="M8 16h8" />
                </svg>
            </button>
            @endif

            {{-- 6. Menu & Profil (Pojok Kanan) --}}
            <a href="{{ route('creator.ticket.profile') }}" class="scanner-nav-item" id="scanNavProfile"
                title="Menu & Profil">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="3" />
                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                </svg>
            </a>
        </div>
    </div>

    {{-- ══ FULLSCREEN QR SCANNER OVERLAY (Mobile Superapp Style) ══ --}}
    <div id="fullscreenScannerOverlay">
        {{-- Camera Video Area --}}
        <div id="fsVideoWrapper">
            <video id="fsVideoEl" autoplay playsinline muted></video>
            {{-- Green tint overlay --}}
            <div id="fsGreenTint"></div>

            {{-- Scan frame with animated corners --}}
            <div id="fsScanFrame">
                <div class="fs-corner tl"></div>
                <div class="fs-corner tr"></div>
                <div class="fs-corner bl"></div>
                <div class="fs-corner br"></div>
                <div id="fsScanLine"></div>
            </div>

            {{-- Top bar: back + signal + flash --}}
            <div id="fsTopBar">
                {{-- Back button (left) --}}
                <button type="button" id="fsBackBtn" onclick="closeFullscreenScanner()" aria-label="Kembali">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <polyline points="15 18 9 12 15 6" />
                    </svg>
                </button>

                {{-- Right: Signal + Flash --}}
                <div id="fsTopRight">
                    {{-- Signal widget --}}
                    <div id="fsSignalWidget">
                        <div id="fsSignalBars" style="display:flex; align-items:flex-end; gap:1.5px; height:12px;">
                            <div id="fsBar1"
                                style="width:2.5px; height:3px; border-radius:1.5px; background:rgba(255,255,255,0.4);">
                            </div>
                            <div id="fsBar2"
                                style="width:2.5px; height:5px; border-radius:1.5px; background:rgba(255,255,255,0.4);">
                            </div>
                            <div id="fsBar3"
                                style="width:2.5px; height:7.5px; border-radius:1.5px; background:rgba(255,255,255,0.4);">
                            </div>
                            <div id="fsBar4"
                                style="width:2.5px; height:10px; border-radius:1.5px; background:rgba(255,255,255,0.4);">
                            </div>
                            <div id="fsBar5"
                                style="width:2.5px; height:12px; border-radius:1.5px; background:rgba(255,255,255,0.4);">
                            </div>
                        </div>
                        <span id="fsSignalLabel" style="font-size:0.68rem;">--</span>
                    </div>
                    {{-- Flash toggle --}}
                    <button type="button" id="fsFlashBtn" onclick="toggleFsFlash()" aria-label="Flash">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5"
                            viewBox="0 0 24 24">
                            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"></polygon>
                        </svg>
                        <span id="fsFlashLabel">Flash off</span>
                    </button>
                </div>
            </div>

            {{-- Guide text --}}
            <div id="fsGuideText">Arahkan QR Code ke dalam bingkai</div>

            {{-- Scan Result Card (curved bottom, slides up on success) --}}
            <div id="fsScanResultCard">
                <div class="fs-card-drag-pill"></div>

                {{-- Event Row: Image + Name + Status --}}
                <div class="fs-card-event-row">
                    <div id="fsCardEventImgWrap" class="fs-card-event-img-placeholder">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="3" y="4" width="18" height="18" rx="2" ry="2" />
                            <line x1="16" y1="2" x2="16" y2="6" />
                            <line x1="8" y1="2" x2="8" y2="6" />
                            <line x1="3" y1="10" x2="21" y2="10" />
                        </svg>
                    </div>
                    <div class="fs-card-event-info">
                        <div id="fsCardStatusBadge" class="fs-card-status-badge valid">
                            <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="3"
                                viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12" />
                            </svg>
                            CHECK-IN BERHASIL
                        </div>
                        <div id="fsCardEventName" class="fs-card-event-name">—</div>
                        <div id="fsCardEventDate" class="fs-card-event-date">—</div>
                    </div>
                </div>

                {{-- Guest Data Grid --}}
                <div class="fs-card-data-grid">
                    <div class="fs-card-data-item">
                        <div class="fs-card-data-label">Pemegang Tiket</div>
                        <div id="fsCardHolderName" class="fs-card-data-value">—</div>
                    </div>
                    <div class="fs-card-data-item">
                        <div class="fs-card-data-label">Kode Tiket</div>
                        <div id="fsCardTicketCode" class="fs-card-data-value" style="font-family:monospace; color:#1eb349;">
                            —</div>
                    </div>
                    <div class="fs-card-data-item">
                        <div class="fs-card-data-label">No. Identitas</div>
                        <div id="fsCardNik" class="fs-card-data-value" style="font-size:0.72rem; letter-spacing:0.5px;">—</div>
                    </div>
                    <div class="fs-card-data-item">
                        <div class="fs-card-data-label">Waktu Check-In</div>
                        <div id="fsCardTime" class="fs-card-data-value">—</div>
                    </div>
                </div>

                {{-- Action button --}}
                <button type="button" class="fs-card-next-btn" id="fsCardNextBtn" onclick="closeFsScanCard()">
                    <span id="fsCardNextLabel">Scan Berikutnya</span>
                    <svg id="fsCardNextIcon" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6" />
                    </svg>
                </button>
            </div>

            {{-- Hidden canvas for QR processing --}}
            <canvas id="fsCanvas" style="display:none;"></canvas>
        </div>
    </div>

    {{-- POPUP MODAL RESULT SCANNER (KHUSUS MOBILE: INFO POP UP BUKAN DI BAWAH & TOMBOL KECIL NEXT) --}}
    <div id="scanResultModal" onclick="if(event.target===this)closeScanModal()"
        style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.72); backdrop-filter:blur(6px); z-index:99999; align-items:center; justify-content:center; padding:1rem; opacity:0; transition:all 0.25s ease;">
        <div id="scanResultModalBox"
            style="background:#ffffff; border-radius:22px; padding:1.35rem 1.25rem; width:100%; max-width:350px; text-align:center; box-shadow:0 25px 50px -12px rgba(0,0,0,0.35); transform:scale(0.92); transition:all 0.25s cubic-bezier(0.34,1.56,0.64,1);">

            {{-- Icon Bubble --}}
            <div id="modalIconBubble"
                style="width:54px; height:54px; border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 0.85rem;">
            </div>

            {{-- Status Title & Message --}}
            <h3 id="modalTitle"
                style="font-size:1.18rem; font-weight:700; margin:0 0 0.25rem; font-family:'Montserrat',sans-serif;"></h3>
            <p id="modalMsg" style="font-size:0.8rem; color:#64748B; margin:0 0 0.85rem; line-height:1.45;"></p>

            {{-- Ticket Detail Card --}}
            <div id="modalDetailsCard"
                style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:12px; padding:0.85rem; text-align:left; margin-bottom:1.15rem; font-size:0.82rem; display:none;">
            </div>

            {{-- Action Button (Khusus Mobile: Button Kecil Next Saat Scan Berhasil) --}}
            <div style="display:flex; justify-content:center; align-items:center;">
                <button type="button" id="modalNextBtn" onclick="closeScanModal()"
                    style="display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:0.45rem 1.35rem; background:linear-gradient(135deg, #1eb349, #15803d); color:#fff; border:none; border-radius:999px; font-weight:700; font-size:0.82rem; cursor:pointer; box-shadow:0 3px 12px rgba(30,179,73,0.3); transition:all 0.15s ease;">
                    <span id="modalBtnText">Next</span>
                    <svg id="modalBtnIcon" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5"
                        viewBox="0 0 24 24">
                        <polyline points="9 18 15 12 9 6"></polyline>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL QR CODE UNTUK LINK PANITIA --}}
    <div id="gateQrModal"
        style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); backdrop-filter:blur(4px); z-index:9999; align-items:center; justify-content:center; padding:1rem;"
        onclick="if(event.target===this) closeGateQrModal()">
        <div
            style="background:#ffffff; border-radius:20px; padding:2rem; max-width:380px; width:100%; text-align:center; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25);">
            <div style="font-weight:700; font-size:1.15rem; color:#0f172a; margin-bottom:0.25rem;">Scan untuk Buka Scanner
                Panitia</div>
            <div id="gateQrEventTitle" style="font-size:0.85rem; color:#64748b; margin-bottom:1.25rem; font-weight:600;">
            </div>
            <div
                style="background:#ffffff; padding:0.75rem; border:2px solid #e2e8f0; border-radius:16px; display:inline-block; margin-bottom:1.25rem;">
                <img id="gateQrImg" src="" alt="QR Gate Link" style="width:200px; height:200px; display:block;">
            </div>
            <p style="font-size:0.78rem; color:#64748b; line-height:1.5; margin-bottom:1.5rem;">
                Arahkan kamera HP panitia ke QR Code di layar ini untuk langsung membuka scanner tanpa harus login atau
                memasukkan password.
            </p>
            <button type="button" onclick="closeGateQrModal()"
                style="width:100%; padding:0.75rem; background:#0f172a; color:#ffffff; border:none; border-radius:999px; font-weight:700; font-size:0.88rem; cursor:pointer;">
                Tutup
            </button>
        </div>
    </div>

    {{-- MODAL DETAIL DATA PENGUNJUNG (Minimalis ala /creator/dashboard, Tanpa Barcode) --}}
    <div id="ticketDetailModal" class="ticket-modal-overlay" style="display: none;" onclick="if(event.target === this) closeTicketDetailModal()">
        <div class="ticket-modal-card">
            <div class="ticket-modal-header">
                <div>
                    <h3 style="margin: 0; font-size: 1rem; font-weight: 600; color: #0f172a; font-family:'Montserrat',sans-serif;">Detail Pengunjung & Tiket</h3>
                    <p style="margin: 2px 0 0; font-size: 0.72rem; color: #64748b; font-family:'Montserrat',sans-serif;">Informasi lengkap pemegang tiket</p>
                </div>
                <button type="button" class="ticket-modal-close" onclick="closeTicketDetailModal()" title="Tutup Modal">&times;</button>
            </div>

            {{-- Compact Kode Tiket & Status Badge (Tanpa Barcode) --}}
            <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 0.6rem 0.85rem; margin-bottom: 0.75rem;">
                <div style="display: flex; align-items: center; gap: 0.45rem; min-width: 0;">
                    <svg width="15" height="15" fill="none" stroke="#1eb349" stroke-width="2.2" viewBox="0 0 24 24" style="flex-shrink:0;">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/>
                    </svg>
                    <span id="modalTicketCode" style="font-family: monospace; font-size: 0.88rem; font-weight: 600; color: #0f172a; letter-spacing: 0.03em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        —
                    </span>
                </div>
                <div id="modalStatusBadge" style="flex-shrink: 0;"></div>
            </div>

            {{-- Box Waktu Check-In bila sudah hadir --}}
            <div id="modalCheckinTimeBox" style="margin-bottom: 0.75rem; background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 0.6rem 0.85rem; display: none;">
                <div style="display: flex; align-items: center; justify-content: space-between; gap: 0.5rem; margin-bottom: 2px;">
                    <span style="font-size: 0.68rem; font-weight: 600; color: #166534; text-transform: uppercase; letter-spacing: 0.03em;">Waktu Presensi (Check-In)</span>
                    <span id="modalScannedBy" style="font-size: 0.7rem; color: #15803d; font-weight: 400;"></span>
                </div>
                <div id="modalCheckinTime" style="font-size: 0.85rem; font-weight: 600; color: #15803d; font-family: 'Montserrat', sans-serif;">-</div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr; gap: 0.65rem;">
                <div class="detail-field-box">
                    <span class="detail-field-label">Nama Pemegang Tiket</span>
                    <span id="modalHolderName" class="detail-field-value">—</span>
                </div>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.65rem;">
                    <div class="detail-field-box">
                        <span class="detail-field-label">NIK (Masked)</span>
                        <span id="modalHolderNik" class="detail-field-value" style="font-family: monospace;">—</span>
                    </div>
                    <div class="detail-field-box">
                        <span class="detail-field-label">No. WhatsApp / HP</span>
                        <span id="modalHolderPhone" class="detail-field-value">—</span>
                    </div>
                </div>
                <div class="detail-field-box">
                    <span class="detail-field-label">Email Pemegang</span>
                    <span id="modalHolderEmail" class="detail-field-value">—</span>
                </div>
                <div class="detail-field-box">
                    <span class="detail-field-label">Event & Tanggal</span>
                    <span id="modalEventName" class="detail-field-value">—</span>
                    <span id="modalEventDate" style="font-size: 0.74rem; color: #64748b; margin-top: 1px;">—</span>
                </div>
                <div class="detail-field-box">
                    <span class="detail-field-label">No. Pesanan (Order ID)</span>
                    <span id="modalOrderNumber" class="detail-field-value" style="font-family: monospace;">—</span>
                </div>
            </div>

            {{-- Data Tambahan Peserta Event (Lari / Seminar / Olahraga / Wisata) --}}
            <div id="modalExtraDataBox" style="display:none; background:#F0FDF4; border:1px solid #BBF7D0; border-radius:12px; padding:0.75rem 0.85rem; margin-top:0.75rem;">
                <div style="font-size:0.7rem; font-weight:700; color:#166534; text-transform:uppercase; letter-spacing:0.3px; margin-bottom:0.5rem;">
                    Data Tambahan Peserta
                </div>
                <div id="modalExtraDataGrid" style="display:grid; grid-template-columns:1fr 1fr; gap:0.5rem;">
                </div>
            </div>

            {{-- Bukti Screenshot Klaim Tiket Gratis --}}
            <div id="modalClaimProofBox" style="display:none; background:#F0FDF4; border:1px solid #86EFAC; border-radius:12px; padding:0.75rem 0.85rem; margin-top:0.75rem;">
                <div style="font-size:0.7rem; font-weight:600; color:#15803D; text-transform:uppercase; letter-spacing:0.3px; margin-bottom:0.6rem; display:flex; align-items:center; justify-content:space-between;">
                    <span style="display:flex; align-items:center; gap:5px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
                        Bukti Klaim Tiket Gratis (<span id="modalClaimProofCount">0</span>)
                    </span>
                    <span style="font-size:0.65rem; font-weight:500; color:#166534; background:#DCFCE7; padding:2px 6px; border-radius:4px; border:1px solid #86EFAC;">1 per Platform</span>
                </div>
                <div id="modalClaimProofsContainer" style="display:flex; flex-direction:column; gap:0.5rem;">
                    {{-- Dynamically filled by JS --}}
                </div>
            </div>

            <div class="ticket-modal-footer">
                <button type="button" class="btn-modal-close-wide" onclick="closeTicketDetailModal()">Tutup</button>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js" type="text/javascript"></script>
    <script>
        // ══════════════════════════════════════════════════════════════════════
        // DATA CACHE & OFFLINE-READY DATASET (CROWDED & LOW INTERNET SHIELD)
        // ══════════════════════════════════════════════════════════════════════
        const CREATOR_ID = "{{ auth()->id() }}";
        const INITIAL_ACTIVE_TAB = "{{ $activeTab }}";
        const CACHE_STORAGE_KEY = 'buyle_tickets_cache_' + CREATOR_ID;

        // Ambil data server atau fallback ke LocalStorage jika offline
        let ALL_TICKETS = @json($allTicketsCached ?? []);
        try {
            if (ALL_TICKETS && ALL_TICKETS.length > 0) {
                localStorage.setItem(CACHE_STORAGE_KEY, JSON.stringify(ALL_TICKETS));
            } else {
                const localSaved = localStorage.getItem(CACHE_STORAGE_KEY);
                if (localSaved) {
                    ALL_TICKETS = JSON.parse(localSaved);
                }
            }
        } catch (e) {
            console.warn('[Cache] LocalStorage error:', e);
        }
        window.ALL_TICKETS = ALL_TICKETS;

        // ══════════════════════════════════════════════════════════════════════
        // STATE SCANNER & KAMERA
        // ══════════════════════════════════════════════════════════════════════
        let html5QrcodeScanner = null;
        let isProcessing = false;

        // Fast Mode (Default ON & Tersimpan di LocalStorage)
        let isFastMode = true;
        try {
            const savedFast = localStorage.getItem('buyle_scanner_fast_mode');
            isFastMode = (savedFast !== null) ? (savedFast === '1') : true;
        } catch (e) { }

        function switchTab(tabId, btn) {
            if (tabId === 'tab-settings' || tabId === 'tab-rekening' || tabId === 'tab-profile') {
                window.location.href = "{{ route('creator.ticket.profile') }}";
                return;
            }

            document.querySelectorAll('.payout-tab-pane').forEach(el => el.style.display = 'none');
            document.querySelectorAll('.tab-btn').forEach(el => el.classList.remove('active'));
            document.querySelectorAll('.scanner-nav-item').forEach(el => el.classList.remove('active'));

            const targetPane = document.getElementById(tabId);
            if (targetPane) targetPane.style.display = 'block';

            if (btn && btn.classList) {
                btn.classList.add('active');
            }

            const mobHeader = document.getElementById('scannerMobileTopHeader');
            if (mobHeader) {
                if (tabId === 'tab-home') {
                    mobHeader.classList.add('header-hidden-home');
                    mobHeader.style.setProperty('display', 'none', 'important');
                } else {
                    mobHeader.classList.remove('header-hidden-home');
                    mobHeader.style.setProperty('display', 'flex', 'important');
                }
            }

            let tabName = 'home';
            if (tabId === 'tab-home') tabName = 'home';
            else if (tabId === 'tab-data') tabName = 'data';
            else if (tabId === 'tab-scanner') tabName = 'scanner';
            else if (tabId === 'tab-gate') tabName = 'gate';
            else if (tabId === 'tab-ots') tabName = 'ots';
            else if (tabId === 'tab-profile') tabName = 'profile';

            // Sync both desktop sidebar tabs and mobile bottom navbar
            const desktopBtn = document.querySelector(`.tab-btn[onclick*="${tabId}"]`);
            if (desktopBtn) desktopBtn.classList.add('active');

            if (typeof updateBottomNav === 'function') {
                updateBottomNav(tabName);
            }

            const url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            window.history.pushState({}, '', url);

            if (typeof openModalFn === 'function') {
                setTimeout(openModalFn, 100);
            }

            if (tabId !== 'tab-profile') {
                if (typeof stopKtpCamera === 'function') stopKtpCamera();
                if (typeof stopFaceCamera === 'function') stopFaceCamera();
            }

            if (tabId === 'tab-data') {
                runInstantFilter();
            }
            if (tabId === 'tab-gate') {
                loadAllStaff();
            }
        }

        // ── Full 1-Month Calendar Engine (Side-by-side with Event Card) ──
        let calCurrentYear = new Date().getFullYear();
        let calCurrentMonth = new Date().getMonth();
        const calMonthNamesIndo = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        // Set tanggal event dari PHP (semua event creator)
        const calEventDates = new Set({!! json_encode($eventDates ?? []) !!});

        function renderMonthlyCalendar(year, month) {
            const grid = document.getElementById('homeCalendarMonthGrid');
            const label = document.getElementById('homeCalendarMonthLabel');
            if (!grid) return;

            if (label) {
                label.textContent = `${calMonthNamesIndo[month]} ${year}`;
            }

            const firstDayIndex = new Date(year, month, 1).getDay(); // 0 is Sunday
            const totalDaysInMonth = new Date(year, month + 1, 0).getDate();
            const prevMonthDays = new Date(year, month, 0).getDate();

            const today = new Date();
            const todayStr = `${today.getFullYear()}-${String(today.getMonth() + 1).padStart(2, '0')}-${String(today.getDate()).padStart(2, '0')}`;

            let cells = '';

            // 1. Previous month trailing days
            for (let i = firstDayIndex - 1; i >= 0; i--) {
                const dayNum = prevMonthDays - i;
                cells += `<div class="cal-day-cell is-other-month">${dayNum}</div>`;
            }

            // 2. Current month days
            for (let day = 1; day <= totalDaysInMonth; day++) {
                const mStr = String(month + 1).padStart(2, '0');
                const dStr = String(day).padStart(2, '0');
                const dateKey = `${year}-${mStr}-${dStr}`;

                const isToday = (dateKey === todayStr);
                const hasEvent = calEventDates.has(dateKey);

                let cellClass = 'cal-day-cell';
                if (isToday) cellClass += ' is-today';
                else if (hasEvent) cellClass += ' is-event';

                const dot = hasEvent ? '<span class="cal-event-dot"></span>' : '';
                const titleAttr = hasEvent ? 'Ada Jadwal Event' : (isToday ? 'Hari Ini' : '');

                cells += `<div class="${cellClass}" title="${titleAttr}" data-date="${dateKey}">
                    <span>${day}</span>
                    ${dot}
                </div>`;
            }

            // 3. Next month leading days to complete row of 7
            const totalFilled = firstDayIndex + totalDaysInMonth;
            const remaining = (7 - (totalFilled % 7)) % 7;
            for (let j = 1; j <= remaining; j++) {
                cells += `<div class="cal-day-cell is-other-month">${j}</div>`;
            }

            grid.innerHTML = cells;
        }

        function shiftHomeMonth(delta) {
            calCurrentMonth += delta;
            if (calCurrentMonth < 0) {
                calCurrentMonth = 11;
                calCurrentYear--;
            } else if (calCurrentMonth > 11) {
                calCurrentMonth = 0;
                calCurrentYear++;
            }
            renderMonthlyCalendar(calCurrentYear, calCurrentMonth);
        }

        function resetHomeMonthToday() {
            const now = new Date();
            calCurrentYear = now.getFullYear();
            calCurrentMonth = now.getMonth();
            renderMonthlyCalendar(calCurrentYear, calCurrentMonth);
        }

        // ── Helper Gate Link & Modal ──
        function copyGateUrl(inputId, btn) {
            const input = document.getElementById(inputId);
            input.select();
            input.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(input.value).then(() => {
                const origHtml = btn.innerHTML;
                btn.innerHTML = '✓ Disalin!';
                btn.style.background = '#059669';
                setTimeout(() => {
                    btn.innerHTML = origHtml;
                    btn.style.background = '#10b981';
                }, 2000);
            }).catch(() => {
                document.execCommand('copy');
                alert('Link berhasil disalin ke clipboard!');
            });
        }

        function showGateQrModal(name, url, qrUrl) {
            document.getElementById('gateQrEventTitle').innerText = name;
            document.getElementById('gateQrImg').src = qrUrl;
            document.getElementById('gateQrModal').style.display = 'flex';
        }

        function closeGateQrModal() {
            document.getElementById('gateQrModal').style.display = 'none';
        }

        async function toggleGateEnabled(eventId, checkbox) {
            const originalChecked = !checkbox.checked;
            try {
                const res = await fetch(`/creator/scanner/toggle-gate-enabled/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    const badge = document.getElementById(`gate-status-badge-${eventId}`);
                    if (badge) {
                        badge.className = `badge-status ${data.enabled ? 'badge-used' : 'badge-cancelled'}`;
                        badge.innerText = data.enabled ? 'Gate Aktif' : 'Gate Dinonaktifkan';
                    }
                } else {
                    checkbox.checked = originalChecked;
                    alert(data.message || 'Gagal mengubah status gate.');
                }
            } catch (e) {
                checkbox.checked = originalChecked;
                alert('Terjadi kesalahan jaringan.');
            }
        }

        async function resetGateKey(eventId) {
            if (!confirm('PERINGATAN: Mengganti kunci akan memutuskan akses SEMUA panitia lama yang sedang membuka link ini. Lanjutkan buat link baru?')) {
                return;
            }

            try {
                const res = await fetch(`/creator/scanner/reset-gate-key/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    const input = document.getElementById(`gate-url-${eventId}`);
                    if (input) input.value = data.new_url;
                    alert('Kunci Gate berhasil diperbarui! Bagikan link baru ke panitia.');
                } else {
                    alert(data.message || 'Gagal mereset kunci.');
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
            }
        }

        async function saveGatePin(eventId, btn) {
            const pinInput = document.getElementById(`gate-pin-${eventId}`);
            const pinVal = pinInput ? pinInput.value.trim() : '';
            const origText = btn.innerText;

            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            try {
                const res = await fetch(`/creator/scanner/update-pin/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ pin: pinVal })
                });
                const data = await res.json();
                if (data.success) {
                    btn.innerText = 'Tersimpan!';
                    btn.style.background = '#10b981';
                    setTimeout(() => {
                        btn.innerText = origText;
                        btn.style.background = '#0f172a';
                        btn.disabled = false;
                    }, 1800);
                } else {
                    alert(data.message || 'Gagal menyimpan PIN.');
                    btn.innerText = origText;
                    btn.disabled = false;
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
                btn.innerText = origText;
                btn.disabled = false;
            }
        }

        async function saveGateSchedule(eventId, btn) {
            const openInput = document.getElementById(`gate-open-${eventId}`);
            const closeInput = document.getElementById(`gate-close-${eventId}`);
            const openVal = openInput ? openInput.value : '';
            const closeVal = closeInput ? closeInput.value : '';
            const origText = btn.innerText;

            btn.disabled = true;
            btn.innerText = 'Menyimpan...';

            try {
                const res = await fetch(`/creator/scanner/update-schedule/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ open_time: openVal, close_time: closeVal })
                });
                const data = await res.json();
                if (data.success) {
                    btn.innerText = 'Tersimpan!';
                    if (data.gate_status) {
                        const badge = document.getElementById(`gate-status-badge-${eventId}`);
                        if (badge) {
                            badge.className = `badge-status ${data.gate_status.is_open ? 'badge-used' : 'badge-cancelled'}`;
                            badge.innerText = data.gate_status.reason;
                        }
                    }
                    setTimeout(() => {
                        btn.innerText = origText;
                        btn.disabled = false;
                    }, 1800);
                } else {
                    alert(data.message || 'Gagal menyimpan jadwal gate.');
                    btn.innerText = origText;
                    btn.disabled = false;
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
                btn.innerText = origText;
                btn.disabled = false;
            }
        }

        async function quickExtendGate(eventId, btn) {
            const origText = btn.innerHTML;
            btn.disabled = true;

            try {
                const res = await fetch(`/creator/scanner/extend-gate/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    const closeInput = document.getElementById(`gate-close-${eventId}`);
                    if (closeInput && data.new_close_time) {
                        closeInput.value = data.new_close_time;
                    }
                    if (data.gate_status) {
                        const badge = document.getElementById(`gate-status-badge-${eventId}`);
                        if (badge) {
                            badge.className = `badge-status ${data.gate_status.is_open ? 'badge-used' : 'badge-cancelled'}`;
                            badge.innerText = data.gate_status.reason;
                        }
                    }
                    alert(data.message);
                } else {
                    alert(data.message || 'Gagal memperpanjang waktu gate.');
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = origText;
            }
        }

        async function toggleGateBypass(eventId, checkbox) {
            try {
                const res = await fetch(`/creator/scanner/toggle-bypass/${eventId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success && data.gate_status) {
                    const badge = document.getElementById(`gate-status-badge-${eventId}`);
                    if (badge) {
                        badge.className = `badge-status ${data.gate_status.is_open ? 'badge-used' : 'badge-cancelled'}`;
                        badge.innerText = data.gate_status.reason;
                    }
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan saat mengubah mode bypass.');
            }
        }

        // ══════════════════════════════════════════════════════════════════════
        // GATE STAFF PANITIA MANAGEMENT (SIMPLIFIED: NAMA & PASSWORD)
        // ══════════════════════════════════════════════════════════════════
        function copyPortalUrl(btn) {
            const url = 'https://buyle.id/login-ticketing';
            navigator.clipboard.writeText(url).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '✓ Disalin!';
                btn.style.background = '#059669';
                setTimeout(() => {
                    btn.innerHTML = orig;
                    btn.style.background = '';
                }, 2000);
            }).catch(() => {
                prompt('Salin link portal berikut:', url);
            });
        }

        let _staffCheckTimer = null;

        function checkStaffUsernameLive() {
            clearTimeout(_staffCheckTimer);
            const input = document.getElementById('simpleStaffUsername');
            const preview = document.getElementById('simpleStaffUserPreview');
            const spinner = document.getElementById('simpleStaffUsernameSpinner');
            const productSelect = document.getElementById('simpleStaffProductId');
            if (!input || !preview) return;

            const val = input.value.trim().replace(/^@/, '');
            if (!val) {
                preview.innerHTML = '';
                if (spinner) spinner.style.display = 'none';
                return;
            }

            if (spinner) spinner.style.display = 'block';

            _staffCheckTimer = setTimeout(async () => {
                const productId = productSelect ? productSelect.value : '';
                try {
                    const res = await fetch(`/creator/scanner/check-staff-username?username=${encodeURIComponent(val)}&product_id=${encodeURIComponent(productId)}`, {
                        headers: { 'Accept': 'application/json' }
                    });
                    const data = await res.json();
                    if (data.success && data.user) {
                        const fallbackAv = `https://ui-avatars.com/api/?name=${encodeURIComponent(data.user.name)}&background=1eb349&color=ffffff&bold=true&size=64`;
                        const av = data.user.avatar || fallbackAv;
                        preview.innerHTML = `
                            <div style="display:inline-flex; align-items:center; gap:6px; background:#ecfdf5; border:1px solid #a7f3d0; padding:4px 8px; border-radius:6px; margin-top:3px;">
                                <img src="${av}" alt="${data.user.name}" style="width:20px; height:20px; border-radius:50%; object-fit:cover;" onerror="this.onerror=null; this.src='${fallbackAv}';">
                                <span style="color:#15803d; font-size:0.75rem; font-weight:700;">${data.user.name} (@${data.user.username})</span>
                                <span style="background:#16a34a; color:#fff; font-size:0.62rem; font-weight:700; padding:1px 6px; border-radius:999px; display:inline-flex; align-items:center; gap:2px;"><svg width="8" height="8" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg> Tersinkron</span>
                            </div>
                        `;
                    } else {
                        preview.innerHTML = `
                            <span style="color:#dc2626; font-weight:500;">
                                ${data.message || 'Akun tidak ditemukan.'}
                            </span>
                        `;
                    }
                } catch (e) {
                    preview.innerHTML = `<span style="color:#94a3b8;">Gagal memeriksa username.</span>`;
                } finally {
                    if (spinner) spinner.style.display = 'none';
                }
            }, 350);
        }

        async function submitSimpleAddStaff(e) {
            if (e) e.preventDefault();
            const productId = document.getElementById('simpleStaffProductId') ? document.getElementById('simpleStaffProductId').value : null;
            const usernameInput = document.getElementById('simpleStaffUsername');
            const roleSelect = document.getElementById('simpleStaffRolePosition');
            const btn = document.getElementById('btnSubmitSimpleStaff');

            if (!productId) return alert('Pilih event tiket terlebih dahulu.');
            const username = usernameInput ? usernameInput.value.trim().replace(/^@/, '') : '';
            const rolePosition = roleSelect ? roleSelect.value : 'Gate Scanner';

            if (!username) return alert('Username panitia wajib diisi.');

            btn.disabled = true;
            btn.innerHTML = 'Mendaftarkan...';

            try {
                const res = await fetch(`/creator/scanner/staff/${productId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ username: username, role_position: rolePosition })
                });
                const data = await res.json();
                if (data.success) {
                    usernameInput.value = '';
                    const preview = document.getElementById('simpleStaffUserPreview');
                    if (preview) preview.innerHTML = '';
                    loadAllStaff();
                    alert(data.message || 'Crew berhasil ditambahkan.');
                } else {
                    alert(data.message || 'Gagal menambahkan crew.');
                }
            } catch (err) {
                alert('Terjadi kesalahan koneksi.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = `<svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg><span>Daftarkan Crew</span>`;
            }
        }

        async function loadAllStaff(isManualSync = false) {
            const container = document.getElementById('simpleStaffListContainer');
            const countBadge = document.getElementById('simpleStaffTotalCount');
            const syncIcon = document.getElementById('syncStaffIcon');
            if (syncIcon) {
                syncIcon.style.transform = 'rotate(360deg)';
                setTimeout(() => { if (syncIcon) syncIcon.style.transform = ''; }, 600);
            }
            if (!container) return;

            try {
                const res = await fetch('/creator/scanner/all-staff', {
                    headers: { 'Accept': 'application/json' }
                });
                const data = await res.json();
                if (data.success && data.staff) {
                    if (countBadge) countBadge.innerText = data.staff.length;
                    if (data.staff.length === 0) {
                        container.innerHTML = `<div style="background:#f8fafc; border:1px dashed #cbd5e1; border-radius:12px; padding:1.5rem; text-align:center; color:#94a3b8; font-size:0.8rem;">Belum ada crew gate terdaftar. Gunakan formulir di atas untuk mendaftarkan akun crew baru.</div>`;
                        return;
                    }

                    let html = '';
                    data.staff.forEach(st => {
                        const statusClass = st.is_active ? 'badge-used' : 'badge-cancelled';
                        const statusText = st.is_active ? 'Aktif' : 'Nonaktif';
                        const evName = st.product ? st.product.name : 'Event Tiket';
                        const uHandle = st.user && st.user.username ? `(@${st.user.username})` : '';
                        const pos = st.role_position || 'Gate Scanner';
                        const isScanner = pos.toLowerCase().includes('scanner') || pos.toLowerCase().includes('gate');
                        const scanBadge = isScanner
                            ? `<span style="display:inline-flex; align-items:center; gap:3px; background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; padding:1px 8px; border-radius:999px; font-weight:700; font-size:0.7rem;"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg> ${new Intl.NumberFormat('id-ID').format(st.scans_count || 0)} Tiket Discan</span>`
                            : '';

                        const fallbackAvatar = `https://ui-avatars.com/api/?name=${encodeURIComponent(st.name || 'Staff')}&background=1eb349&color=ffffff&bold=true&size=128`;
                        const avatarSrc = st.avatar_url || (st.user && st.user.avatar 
                            ? (st.user.avatar.startsWith('http') ? st.user.avatar : `/storage/${st.user.avatar.replace(/^storage\//, '')}`)
                            : fallbackAvatar);

                        const avatarHtml = `<img src="${avatarSrc}" alt="${st.name}" style="width:100%; height:100%; object-fit:cover;" onerror="this.onerror=null; this.src='${fallbackAvatar}';">`;

                        html += `
                            <div id="staff-row-${st.id}" style="display:flex; align-items:center; justify-content:space-between; gap:0.75rem; background:#ffffff; border:1.5px solid #e2e8f0; border-radius:12px; padding:0.75rem 1rem; box-shadow:0 2px 6px rgba(0,0,0,0.02);">
                                <div style="display:flex; align-items:center; gap:0.75rem; min-width:0; flex:1;">
                                    <div style="width:36px; height:36px; border-radius:10px; background:#f0fdf4; border:1px solid #bbf7d0; color:#1eb349; display:flex; align-items:center; justify-content:center; font-weight:700; font-size:0.8rem; flex-shrink:0; overflow:hidden;">
                                        ${avatarHtml}
                                    </div>
                                    <div style="min-width:0;">
                                        <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                                            <strong style="color:#0f172a; font-size:0.86rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                ${st.name}
                                            </strong>
                                            ${uHandle ? `<span style="font-size:0.74rem; color:#64748b; font-weight:500;">${uHandle}</span>` : ''}
                                        </div>
                                        <div style="font-size:0.75rem; color:#64748b; margin-top:2px; display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                                            <span>Divisi: <strong style="color:#0f172a; font-weight:700;">${pos}</strong> | ${evName}</span>
                                            ${scanBadge}
                                        </div>
                                    </div>
                                </div>
                                <div style="display:flex; align-items:center; gap:0.6rem; flex-shrink:0;">
                                    <button type="button" onclick="toggleStaffSimple('${st.product_id}', ${st.id}, this)"
                                        class="badge-status ${statusClass}"
                                        style="cursor:pointer; border:none; font-size:0.72rem; padding:0.25rem 0.65rem; font-weight:700;">
                                        ${statusText}
                                    </button>
                                    <button type="button" onclick="deleteStaffSimple('${st.product_id}', ${st.id}, '${st.name.replace(/'/g, "\\'")}')"
                                        title="Hapus Crew"
                                        style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; border-radius:8px; padding:0.35rem 0.5rem; cursor:pointer; display:inline-flex; align-items:center;">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        `;
                    });
                    container.innerHTML = html;
                }
            } catch (e) {
                console.error('Error load all staff:', e);
            }
        }

        async function toggleStaffSimple(productId, staffId, btn) {
            try {
                const res = await fetch(`/creator/scanner/staff/${productId}/${staffId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    loadAllStaff();
                } else {
                    alert(data.message || 'Gagal mengubah status.');
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
            }
        }

        async function deleteStaffSimple(productId, staffId, staffName) {
            if (!confirm(`Hapus panitia "${staffName}"? Akses gate panitia ini akan dicabut permanen.`)) return;

            try {
                const res = await fetch(`/creator/scanner/staff/${productId}/${staffId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    loadAllStaff();
                } else {
                    alert(data.message || 'Gagal menghapus panitia.');
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
            }
        }

        // ══════════════════════════════════════════════════════════════════════
        // EXPORT MENU DROPDOWN
        // ══════════════════════════════════════════════════════════════════════
        function toggleExportMenu(e) {
            if (e) e.stopPropagation();
            const menu = document.getElementById('exportMenuDropdown');
            if (!menu) return;
            const isOpen = menu.style.display === 'block';
            menu.style.display = isOpen ? 'none' : 'block';
            if (!isOpen) {
                setTimeout(() => {
                    document.addEventListener('click', function closeMenu(ev) {
                        if (!menu.contains(ev.target)) {
                            menu.style.display = 'none';
                            document.removeEventListener('click', closeMenu);
                        }
                    });
                }, 10);
            }
        }

        // ══════════════════════════════════════════════════════════════════════
        // MODAL DETAIL TIKET
        // ══════════════════════════════════════════════════════════════════════
        async function openTicketDetailModal(ticketId) {
            const modal = document.getElementById('ticketDetailModal');
            if (!modal) return;

            // Reset fields safely
            const setVal = (id, val) => {
                const el = document.getElementById(id);
                if (el) el.textContent = val;
            };
            setVal('modalTicketCode', '...');
            setVal('modalHolderName', '...');
            setVal('modalHolderNik', '...');
            setVal('modalHolderPhone', '...');
            setVal('modalHolderEmail', '...');
            setVal('modalEventName', '...');
            setVal('modalEventDate', '');
            setVal('modalOrderNumber', '...');
            const statusBadgeEl = document.getElementById('modalStatusBadge');
            if (statusBadgeEl) statusBadgeEl.innerHTML = '';
            const checkinTimeBoxEl = document.getElementById('modalCheckinTimeBox');
            if (checkinTimeBoxEl) checkinTimeBoxEl.style.display = 'none';

            modal.style.display = 'flex';

            // Try local cache first
            const cached = (window.ALL_TICKETS || []).find(t => String(t.id) === String(ticketId));
            if (cached) {
                fillTicketModal(cached);
            }

            // Fetch fresh from server
            try {
                const res = await fetch(`/creator/scanner/ticket-detail/${ticketId}`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    if (data.ticket) fillTicketModal(data.ticket);
                }
            } catch (e) {
                if (!cached) {
                    document.getElementById('modalHolderName').textContent = 'Gagal memuat data.';
                }
            }
        }

        function fillTicketModal(t) {
            const codeEl = document.getElementById('modalTicketCode');
            const nameEl = document.getElementById('modalHolderName');
            const nikEl = document.getElementById('modalHolderNik');
            const phoneEl = document.getElementById('modalHolderPhone');
            const emailEl = document.getElementById('modalHolderEmail');
            const eventEl = document.getElementById('modalEventName');
            const eventDateEl = document.getElementById('modalEventDate');
            const orderEl = document.getElementById('modalOrderNumber');
            const statusEl = document.getElementById('modalStatusBadge');
            const checkinBox = document.getElementById('modalCheckinTimeBox');
            const checkinTimeEl = document.getElementById('modalCheckinTime');
            const scannedByEl = document.getElementById('modalScannedBy');

            if (codeEl) codeEl.textContent = t.code || t.ticket_code || '—';
            if (nameEl) nameEl.textContent = t.holder_name || '—';
            if (nikEl) nikEl.textContent = t.holder_nik || t.nik || '—';
            if (phoneEl) phoneEl.textContent = t.holder_phone || '—';
            if (emailEl) emailEl.textContent = t.holder_email || '—';
            if (eventEl) eventEl.textContent = t.event_name || (t.product ? t.product.name : '—');
            if (eventDateEl) eventDateEl.textContent = t.event_date || '';
            if (orderEl) orderEl.textContent = t.order_number || t.order_id || '—';

            const status = t.status || 'valid';
            if (statusEl) {
                if (status === 'used') {
                    statusEl.innerHTML = `<span class="badge-status badge-used"><svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" style="vertical-align:-1px;margin-right:2px;"><polyline points="20 6 9 17 4 12"/></svg>Checked-In</span>`;
                } else if (status === 'cancelled') {
                    statusEl.innerHTML = `<span class="badge-status badge-cancelled">Dibatalkan</span>`;
                } else {
                    statusEl.innerHTML = `<span class="badge-status badge-valid">Belum Hadir</span>`;
                }
            }

            if (status === 'used' && t.checked_in_at) {
                if (checkinBox) checkinBox.style.display = 'block';
                if (checkinTimeEl) checkinTimeEl.textContent = t.checked_in_at;
                if (scannedByEl) scannedByEl.textContent = t.scanned_by ? ('Oleh: ' + t.scanned_by) : '';
            } else {
                if (checkinBox) checkinBox.style.display = 'none';
            }

            // Render Data Tambahan Peserta (extra_data)
            const extraBox = document.getElementById('modalExtraDataBox');
            const extraGrid = document.getElementById('modalExtraDataGrid');
            if (extraBox && extraGrid) {
                const ed = t.extra_data && typeof t.extra_data === 'object' ? t.extra_data : {};
                const edKeys = Object.keys(ed).filter(k => ed[k] !== null && ed[k] !== '');
                if (edKeys.length > 0) {
                    const labelMap = {
                        gender: 'Gender',
                        tgl_lahir: 'Tanggal Lahir',
                        ukuran_jersey: 'Ukuran Jersey',
                        divisi_lari: 'Divisi / Kategori Lari',
                        kontak_darurat: 'Kontak Darurat',
                        institusi: 'Institusi / Perusahaan',
                        jabatan: 'Divisi / Jabatan',
                        nama_tim: 'Nama Tim',
                        posisi: 'Posisi / Nomor',
                        kebutuhan_khusus: 'Kebutuhan Khusus'
                    };
                    extraGrid.innerHTML = edKeys.map(k => {
                        const lbl = labelMap[k] || k.replace(/_/g, ' ');
                        const val = String(ed[k]).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
                        return `<div style="background:#fff;border:1px solid #DCFCE7;border-radius:8px;padding:0.4rem 0.6rem;">
                            <div style="font-size:0.65rem;color:#64748B;font-weight:600;text-transform:uppercase;">${lbl}</div>
                            <div style="font-size:0.78rem;color:#0F172A;font-weight:700;margin-top:1px;">${val}</div>
                        </div>`;
                    }).join('');
                    extraBox.style.display = 'block';
                } else {
                    extraGrid.innerHTML = '';
                    extraBox.style.display = 'none';
                }
            }

            // Render Bukti Screenshot Klaim Tiket Gratis (Multi-Sosmed Support)
            const claimBox = document.getElementById('modalClaimProofBox');
            const claimContainer = document.getElementById('modalClaimProofsContainer');
            const claimCountEl = document.getElementById('modalClaimProofCount');
            if (claimBox && claimContainer) {
                const proofs = (t.claim_proofs && t.claim_proofs.length > 0)
                    ? t.claim_proofs
                    : (t.claim_proof ? [{ platform: 'Syarat Klaim', label: 'Bukti Follow / Gabung', url: t.claim_proof }] : []);

                if (proofs.length > 0) {
                    if (claimCountEl) claimCountEl.textContent = proofs.length;
                    claimContainer.innerHTML = proofs.map(item => `
                        <div style="background:#fff; border:1px solid #BBF7D0; border-radius:10px; padding:0.5rem 0.7rem; display:flex; align-items:center; justify-content:space-between; gap:0.6rem; flex-wrap:wrap;">
                            <div style="display:flex; align-items:center; gap:0.65rem;">
                                <a href="${item.url}" target="_blank" rel="noopener" style="flex-shrink:0;">
                                    <img src="${item.url}" alt="${item.platform || 'Bukti'}"
                                        style="width:38px; height:38px; object-fit:cover; border-radius:8px; border:1px solid #86EFAC; display:block; cursor:zoom-in;">
                                </a>
                                <div>
                                    <div style="font-size:0.78rem; font-weight:600; color:#15803D; font-family:'Montserrat',sans-serif;">${item.platform || 'Platform'}</div>
                                    <div style="font-size:0.68rem; color:#64748B; font-family:'Montserrat',sans-serif; font-weight:400;">${item.label || 'Bukti Screenshot'}</div>
                                </div>
                            </div>
                            <div style="display:flex; gap:0.35rem; flex-shrink:0;">
                                <a href="${item.url}" download target="_blank"
                                    style="font-size:0.68rem; font-weight:600; color:#15803D; background:#DCFCE7; border:1px solid #86EFAC; padding:3px 8px; border-radius:6px; text-decoration:none; display:inline-flex; align-items:center; gap:3px; font-family:'Montserrat',sans-serif;">
                                    <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                    Unduh
                                </a>
                                <a href="${item.url}" target="_blank"
                                    style="font-size:0.68rem; font-weight:600; color:#1D4ED8; background:#EFF6FF; border:1px solid #BFDBFE; padding:3px 8px; border-radius:6px; text-decoration:none; display:inline-flex; align-items:center; gap:3px; font-family:'Montserrat',sans-serif;">
                                    <svg width="10" height="10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/></svg>
                                    Buka
                                </a>
                            </div>
                        </div>
                    `).join('');
                    claimBox.style.display = 'block';
                } else {
                    claimBox.style.display = 'none';
                }
            }
        }

        function closeTicketDetailModal() {
            const modal = document.getElementById('ticketDetailModal');
            if (modal) modal.style.display = 'none';
        }

        // Expose modal and export handlers explicitly to window
        window.toggleExportMenu = toggleExportMenu;
        window.openTicketDetailModal = openTicketDetailModal;
        window.closeTicketDetailModal = closeTicketDetailModal;
        window.fillTicketModal = fillTicketModal;
        window.toggleCheckinStatus = toggleCheckinStatus;

        // ══════════════════════════════════════════════════════════════════════
        // TOGGLE CHECKIN STATUS VIA ICON BUTTON (di card pengunjung)
        // ══════════════════════════════════════════════════════════════════════
        async function toggleCheckinStatus(ticketId, btn) {
            btn.disabled = true;
            try {
                const res = await fetch(`/creator/scanner/toggle-checkin/${ticketId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const data = await res.json();
                if (data.success) {
                    // Refresh halaman agar data terkini
                    window.location.reload();
                } else {
                    alert(data.message || 'Gagal mengubah status kehadiran.');
                    btn.disabled = false;
                }
            } catch (e) {
                alert('Terjadi kesalahan jaringan.');
                btn.disabled = false;
            }
        }

        // ══════════════════════════════════════════════════════════════════════
        // INSTANT FILTER \u0026 STATS UI (DATA TAB)
        // ══════════════════════════════════════════════════════════════════════
        const EVENT_STOCK_MAP = {!! json_encode($eventStockMap ?? []) !!};
        const EVENT_VARIANTS_MAP = {!! json_encode($eventVariantsMap ?? []) !!};

        function renderVariantChips(eventId) {
            const wrap = document.getElementById('eventVariantChipsWrap');
            const list = document.getElementById('eventVariantChipsList');
            const nameEl = document.getElementById('variantChipsEventName');
            if (!wrap || !list) return;

            // Sembunyikan jika "Semua Event" atau event tidak punya variasi
            if (!eventId || !EVENT_VARIANTS_MAP[eventId] || EVENT_VARIANTS_MAP[eventId].length === 0) {
                wrap.style.display = 'none';
                list.innerHTML = '';
                return;
            }

            const variants = EVENT_VARIANTS_MAP[eventId];
            const eventSelect = document.getElementById('instantEventFilter');
            const selectedOpt = eventSelect ? eventSelect.options[eventSelect.selectedIndex] : null;
            if (nameEl && selectedOpt) {
                nameEl.textContent = selectedOpt.text;
            }

            let html = '';
            variants.forEach(v => {
                const hasSold = v.sold > 0;
                const badgeClass = hasSold ? 'has-sold' : '';
                html += `
                    <div class="variant-chip">
                        <span class="variant-chip-name">${v.name}</span>
                        <span class="variant-chip-badge ${badgeClass}">${v.sold}<span style="font-size:0.85em;color:#64748b;font-weight:600;">/${v.remaining}</span></span>
                        <span class="variant-chip-rem">sisa ${v.remaining}</span>
                    </div>
                `;
            });

            list.innerHTML = html;
            wrap.style.display = 'block';
        }

        function runInstantFilter() {
            const searchVal   = (document.getElementById('instantSearchInput')?.value || '').toLowerCase().trim();
            const eventFilter = document.getElementById('instantEventFilter')?.value || '';
            const statFilter  = document.getElementById('instantStatusFilter')?.value || '';

            // Render mini-chips variasi untuk event terpilih
            renderVariantChips(eventFilter);

            // Update export link hrefs
            const csvBtn = document.getElementById('btnExportExcel');
            const pdfBtn = document.getElementById('btnExportPdfWristbands');
            if (csvBtn) {
                const u = new URL(csvBtn.href || '{{ route("creator.ticket.scanner.export") }}', window.location.origin);
                if (eventFilter) u.searchParams.set('event_id', eventFilter); else u.searchParams.delete('event_id');
                if (statFilter) u.searchParams.set('status', statFilter); else u.searchParams.delete('status');
                csvBtn.href = u.toString();
            }
            if (pdfBtn) {
                const u2 = new URL(pdfBtn.href || '{{ route("creator.ticket.scanner.export-wristbands-pdf") }}', window.location.origin);
                if (eventFilter) u2.searchParams.set('event_id', eventFilter); else u2.searchParams.delete('event_id');
                if (statFilter) u2.searchParams.set('status', statFilter); else u2.searchParams.delete('status');
                pdfBtn.href = u2.toString();
            }

            updateStatsUI(eventFilter);

            // Client-side card filter
            const cards = document.querySelectorAll('#attendanceCardsList .visitor-card');
            let visibleCount = 0;
            cards.forEach(card => {
                const text    = card.dataset.search || card.textContent.toLowerCase();
                const evId    = card.dataset.eventId || '';
                const status  = card.dataset.status || '';

                const matchSearch = !searchVal || text.includes(searchVal);
                const matchEvent  = !eventFilter || evId === eventFilter;
                const matchStatus = !statFilter || status === statFilter;

                const show = matchSearch && matchEvent && matchStatus;
                card.style.display = show ? '' : 'none';
                if (show) visibleCount++;
            });

            const subtitle = document.getElementById('cardListTotalSubtitle');
            if (subtitle && cards.length > 0) {
                subtitle.textContent = visibleCount + ' Pengunjung';
            }
        }

        function updateStatsUI(eventFilter) {
            eventFilter = eventFilter !== undefined ? eventFilter : (document.getElementById('instantEventFilter')?.value || '');

            const src = window.ALL_TICKETS || [];
            const filtered = eventFilter ? src.filter(t => String(t.product_id) === String(eventFilter)) : src;

            const totalSold    = filtered.filter(t => t.status !== 'cancelled').length;
            const checkedIn    = filtered.filter(t => t.status === 'used').length;
            const unchecked    = filtered.filter(t => t.status === 'valid').length;
            const cancelled    = filtered.filter(t => t.status === 'cancelled').length;
            const rate         = totalSold > 0 ? Math.round(checkedIn / totalSold * 100 * 10) / 10 : 0;

            // Remaining stock
            let remaining = 0;
            if (eventFilter && EVENT_STOCK_MAP[eventFilter]) {
                remaining = EVENT_STOCK_MAP[eventFilter].remaining ?? 0;
            } else {
                Object.values(EVENT_STOCK_MAP).forEach(v => { remaining += (v.remaining ?? 0); });
            }

            const soldEl = document.getElementById('statTotalVal');
            if (soldEl) {
                soldEl.innerHTML = `${totalSold}<span id="statRemainingVal" style="font-size:0.55em;font-weight:600;color:#64748b;">/${remaining}</span>`;
            }

            const ciEl   = document.getElementById('statCheckedInVal');
            const rateEl = document.getElementById('statCheckedInRate');
            const ucEl   = document.getElementById('statUncheckedVal');
            const caEl   = document.getElementById('statCancelledVal');

            if (ciEl)   ciEl.textContent   = checkedIn;
            if (rateEl) rateEl.textContent  = `Tingkat Kehadiran: ${rate}%`;
            if (ucEl)   ucEl.textContent    = unchecked;
            if (caEl)   caEl.textContent    = cancelled;
        }

        function resetInstantFilter() {
            const si = document.getElementById('instantSearchInput');
            const ef = document.getElementById('instantEventFilter');
            const sf = document.getElementById('instantStatusFilter');
            if (si) si.value = '';
            if (ef) ef.value = '';
            if (sf) sf.value = '';
            runInstantFilter();
        }

        document.addEventListener("DOMContentLoaded", function () {
            // Inisialisasi checkbox Fast Mode
            const fastToggle = document.getElementById('autoScanToggle');
            if (fastToggle) {
                fastToggle.checked = isFastMode;
            }

            // Aktifkan Original Html5QrcodeScanner (Resmi & Terbukti Stabil di Desktop & HP)
            startOriginalScanner();

            // Inisialisasi Full 1-Month Calendar
            renderMonthlyCalendar(calCurrentYear, calCurrentMonth);

            // Load data staff untuk semua event
            loadAllStaff();

            if (INITIAL_ACTIVE_TAB === 'data') {
                runInstantFilter();
            }
        });

        function handleFastModeChange(checked) {
            isFastMode = checked;
            try {
                localStorage.setItem('buyle_scanner_fast_mode', checked ? '1' : '0');
            } catch (e) { }
        }

        // ══════════════════════════════════════════════════════════════════════
        // TRIPLE-ENGINE TICKETING SCANNER (NATIVE GPU + HTML5-QRCODE + JSQR GLARER)
        // ══════════════════════════════════════════════════════════════════════
        let jsQrAssistInterval = null;
        let isSwitchingCamera = false;
        let nativeBarcodeDetector = null;

        // Inisialisasi Native BarcodeDetector (Akselerasi GPU Browser Super Cepat & Tahan Silau)
        if ('BarcodeDetector' in window) {
            try {
                nativeBarcodeDetector = new window.BarcodeDetector({ formats: ['qr_code'] });
                console.log('[Scanner] Native BarcodeDetector engine ready');
            } catch (e) {
                console.warn('[Scanner] Native BarcodeDetector not supported:', e);
            }
        }

        async function startOriginalScanner() {
            try {
                if (jsQrAssistInterval) {
                    clearInterval(jsQrAssistInterval);
                    jsQrAssistInterval = null;
                }

                if (html5QrcodeScanner) {
                    try { html5QrcodeScanner.clear(); } catch (e) { }
                    html5QrcodeScanner = null;
                }

                // 1. Deteksi dan prioritaskan Kamera Eksternal USB (seperti JETE-W7)
                try {
                    const devices = await Html5Qrcode.getCameras();
                    if (devices && devices.length > 0) {
                        let savedCam = localStorage.getItem('buyle_chosen_camera_id');
                        let chosenDev = devices.find(d => d.id === savedCam);

                        // Jika belum ada preferensi, cari kamera eksternal USB (misal JETE-W7 / USB Webcam)
                        if (!chosenDev) {
                            chosenDev = devices.find(d => /jete|external|usb\s*webcam|webcam/i.test(d.label) && !/integrated|built-?in|internal|lsvcam|obs/i.test(d.label));
                        }

                        if (chosenDev) {
                            localStorage.setItem('buyle_chosen_camera_id', chosenDev.id);
                            try {
                                localStorage.setItem('HTML5_QRCODE_DATA', JSON.stringify({
                                    hasCameraPermission: true,
                                    lastUsedCameraId: chosenDev.id
                                }));
                            } catch (e) { }
                        }
                    }
                } catch (e) { }

                // Inisialisasi Full-Frame Scanner dengan akselerasi hardware
                html5QrcodeScanner = new Html5QrcodeScanner("reader", {
                    fps: 15,                             // 15 FPS = frame capture lebih responsif
                    disableFlip: false,
                    rememberLastUsedCamera: true,
                    showTorchButtonIfSupported: true,
                    showZoomSliderIfSupported: true,
                    experimentalFeatures: {
                        useBarCodeDetectorIfSupported: true
                    },
                    videoConstraints: {
                        width: { ideal: 1280, min: 640 },
                        height: { ideal: 720, min: 480 },
                    }
                }, false);

                html5QrcodeScanner.render(onScanSuccess, onScanFailure);

                // Pasang hook pengawas pergantian kamera live agar USB Camera (seperti JETE-W7) langsung switch
                setupCameraPersistence();

                // Jalankan Engine Assist: Native BarcodeDetector + jsQR Contrast Glare Enhancer
                startJsQrAssistLoop();

                setTimeout(() => {
                    applyMirrorState();
                }, 1000);
            } catch (err) {
                console.error('[Scanner] Initialization failed:', err);
                try {
                    html5QrcodeScanner = new Html5QrcodeScanner("reader", {
                        fps: 15,
                        disableFlip: false,
                        rememberLastUsedCamera: true,
                    }, false);
                    html5QrcodeScanner.render(onScanSuccess, onScanFailure);
                    setupCameraPersistence();
                    startJsQrAssistLoop();
                    setTimeout(() => { applyMirrorState(); }, 1000);
                } catch (e2) {
                    console.error('[Scanner] Fallback failed:', e2);
                }
            }
        }

        /**
         * Memastikan pergantian kamera di dropdown langsung mengaktifkan kamera baru (Release USB lama -> Nyalakan USB baru)
         */
        function setupCameraPersistence() {
            const readerEl = document.getElementById('reader');
            if (!readerEl) return;

            const observer = new MutationObserver(() => {
                const sel = readerEl.querySelector('select');
                if (sel && !sel._buyleHooked) {
                    sel._buyleHooked = true;

                    // Sync ke kamera yang tersimpan jika dropdown belum sinkron
                    const savedCam = localStorage.getItem('buyle_chosen_camera_id');
                    if (savedCam && sel.value !== savedCam) {
                        const optExists = Array.from(sel.options).some(o => o.value === savedCam);
                        if (optExists) {
                            sel.value = savedCam;
                        }
                    }

                    // EVENT PERGANTIAN KAMERA LIVE: Langsung ganti stream hardware tanpa perlu refresh
                    sel.addEventListener('change', async function () {
                        const chosenId = this.value;
                        if (!chosenId) return;
                        await switchScannerCamera(chosenId);
                    });
                }
            });
            observer.observe(readerEl, { childList: true, subtree: true });
        }

        /**
         * Switch Kamera Hardware Bersih (Stop Stream Lama -> Release Lock Windows USB -> Nyalakan Kamera Terpilih)
         */
        async function switchScannerCamera(newCameraId) {
            if (!newCameraId || isSwitchingCamera) return;
            isSwitchingCamera = true;
            console.log('[Scanner] Switching hardware camera to:', newCameraId);

            localStorage.setItem('buyle_chosen_camera_id', newCameraId);
            try {
                localStorage.setItem('HTML5_QRCODE_DATA', JSON.stringify({
                    hasCameraPermission: true,
                    lastUsedCameraId: newCameraId
                }));
            } catch (e) { }

            // 1. Jeda assist loop sementara saat switch
            if (jsQrAssistInterval) {
                clearInterval(jsQrAssistInterval);
                jsQrAssistInterval = null;
            }

            // 2. Hentikan scanner aktif
            if (html5QrcodeScanner && html5QrcodeScanner.html5Qrcode) {
                try {
                    if (html5QrcodeScanner.html5Qrcode.isScanning) {
                        await html5QrcodeScanner.html5Qrcode.stop();
                    }
                } catch (e) {
                    console.warn('[Scanner] Stop warning:', e);
                }
            }

            // 3. RELEASE HARDWARE MEDIA TRACKS (Kritis di Windows agar USB webcam tidak terkunci)
            const vids = document.querySelectorAll('#reader video');
            vids.forEach(v => {
                if (v.srcObject) {
                    try {
                        v.srcObject.getTracks().forEach(t => {
                            t.stop();
                            console.log('[Scanner] Released hardware track:', t.label);
                        });
                        v.srcObject = null;
                    } catch (e) { }
                }
            });

            // Beri jeda 180ms agar driver USB Windows merilis handle kamera
            await new Promise(r => setTimeout(r, 180));

            // 4. Nyalakan kamera baru dengan deviceId terpilih
            if (html5QrcodeScanner && html5QrcodeScanner.html5Qrcode) {
                try {
                    await html5QrcodeScanner.html5Qrcode.start(
                        newCameraId,
                        {
                            fps: 15,
                            disableFlip: false,
                            videoConstraints: {
                                deviceId: { exact: newCameraId },
                                width: { ideal: 1280, min: 640 },
                                height: { ideal: 720, min: 480 }
                            }
                        },
                        onScanSuccess,
                        onScanFailure
                    );
                    console.log('[Scanner] Kamera aktif:', newCameraId);
                } catch (err1) {
                    console.warn('[Scanner] Constraint exact gagal, mencoba start standar:', err1);
                    try {
                        await html5QrcodeScanner.html5Qrcode.start(
                            newCameraId,
                            { fps: 15, disableFlip: false },
                            onScanSuccess,
                            onScanFailure
                        );
                    } catch (err2) {
                        console.error('[Scanner] Gagal menyalakan kamera baru:', err2);
                        alert('Gagal menyalakan kamera yang dipilih. Pastikan kabel USB terhubung dengan baik.');
                    }
                }
            }

            applyMirrorState();
            startJsQrAssistLoop();
            isSwitchingCamera = false;
        }

        /**
         * Update Tampilan Smart Real-Time Video Guidance (Pencahayaan & Jarak QR Presisi)
         */
        let lastGuideType = '';
        let guideThrottleTimer = 0;

        function updateSmartGuide(className, type, message) {
            const now = Date.now();
            if (type !== lastGuideType && (now - guideThrottleTimer > 250)) {
                lastGuideType = type;
                guideThrottleTimer = now;

                const banner = document.getElementById('smartGuideBanner');
                const txt = document.getElementById('smartGuideText');
                const icon = document.getElementById('smartGuideIcon');
                if (!banner || !txt) return;

                banner.className = `smart-guide-banner ${className}`;
                txt.textContent = message;

                // Ikon presisi dinamis
                if (icon) {
                    if (type === 'dark') {
                        icon.innerHTML = '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>';
                    } else if (type === 'far') {
                        icon.innerHTML = '<polyline points="15 3 21 3 21 9"/><polyline points="9 21 3 21 3 15"/><line x1="21" y1="3" x2="14" y2="10"/><line x1="3" y1="21" x2="10" y2="14"/>';
                    } else if (type === 'close') {
                        icon.innerHTML = '<polyline points="4 14 10 14 10 20"/><polyline points="20 10 14 10 14 4"/><line x1="14" y1="10" x2="21" y2="3"/><line x1="3" y1="21" x2="10" y2="14"/>';
                    } else if (type === 'optimal') {
                        icon.innerHTML = '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>';
                    } else {
                        icon.innerHTML = '<circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/>';
                    }
                }
            }
        }

        /**
         * Multi-Engine Assist Loop: Native BarcodeDetector (GPU) + jsQR Adaptive Glare Normalizer
         * Memecahkan masalah "layar HP silau / overexposed" sehingga pemindaian 100% instan seperti upload file
         */
        function startJsQrAssistLoop() {
            if (jsQrAssistInterval) clearInterval(jsQrAssistInterval);

            let assistCanvas = null;
            let assistCtx = null;

            jsQrAssistInterval = setInterval(async () => {
                if (isProcessing || isSwitchingCamera) return;

                const video = document.querySelector('#reader video');
                if (!video || video.readyState < 2 || video.paused || video.ended) return;

                const vw = video.videoWidth;
                const vh = video.videoHeight;
                if (!vw || !vh || vw < 50 || vh < 50) return;

                // ══════════════════════════════════════════════════════════════════
                // ENGINE 1: NATIVE BROWSER BARCODE DETECTOR (GPU ACCELERATED)
                // Membaca langsung dari video buffer — super cepat 2-5ms, tahan silau HP & pantulan
                // ══════════════════════════════════════════════════════════════════
                if (nativeBarcodeDetector && !isProcessing) {
                    try {
                        const barcodes = await nativeBarcodeDetector.detect(video);
                        if (barcodes && barcodes.length > 0 && barcodes[0].rawValue && !isProcessing) {
                            console.log('[Native BarcodeDetector Detected QR]:', barcodes[0].rawValue);
                            updateSmartGuide('guide-optimal', 'optimal', 'Jarak Pas & Presisi! Memindai...');
                            onScanSuccess(barcodes[0].rawValue);
                            return;
                        }
                    } catch (e) { }
                }

                // ══════════════════════════════════════════════════════════════════
                // ENGINE 2: jsQR + ADAPTIVE HIGH-CONTRAST FOR PHONE SCREENS
                // ══════════════════════════════════════════════════════════════════
                if (typeof window.jsQR !== 'function') return;

                if (!assistCanvas) {
                    assistCanvas = document.createElement('canvas');
                    assistCtx = assistCanvas.getContext('2d', { willReadFrequently: true });
                }

                assistCanvas.width = vw;
                assistCanvas.height = vh;
                assistCtx.drawImage(video, 0, 0, vw, vh);

                try {
                    const imgData = assistCtx.getImageData(0, 0, vw, vh);
                    const data = imgData.data;

                    // 1. Analisis Pencahayaan Real-Time (Luminance ITU-R BT.601)
                    const totalPixels = vw * vh;
                    const step = Math.max(1, Math.floor(totalPixels / 1000));
                    let sumLum = 0;
                    let sampleCount = 0;
                    for (let p = 0; p < data.length; p += step * 4) {
                        sumLum += (0.299 * data[p] + 0.587 * data[p + 1] + 0.114 * data[p + 2]);
                        sampleCount++;
                    }
                    const avgLum = sampleCount > 0 ? (sumLum / sampleCount) : 128;

                    // 2. Normal Scan jsQR
                    const code = window.jsQR(data, vw, vh, {
                        inversionAttempts: "attemptBoth"
                    });

                    if (code && code.location) {
                        const loc = code.location;
                        const wTop = Math.hypot(loc.topRightCorner.x - loc.topLeftCorner.x, loc.topRightCorner.y - loc.topLeftCorner.y);
                        const wBot = Math.hypot(loc.bottomRightCorner.x - loc.bottomLeftCorner.x, loc.bottomRightCorner.y - loc.bottomLeftCorner.y);
                        const qrWidth = (wTop + wBot) / 2;
                        const ratio = qrWidth / vw;

                        if (ratio < 0.20) {
                            updateSmartGuide('guide-far', 'far', 'QR Terlalu Jauh: Dekatkan layar HP ke arah kamera');
                        } else if (ratio > 0.82) {
                            updateSmartGuide('guide-close', 'close', 'QR Terlalu Dekat: Mundurkan sedikit HP agar seluruh QR terlihat');
                        } else {
                            updateSmartGuide('guide-optimal', 'optimal', 'Jarak Pas & Presisi! Memindai...');
                        }

                        if (code.data && !isProcessing) {
                            console.log('[Dual-Engine jsQR Detected]:', code.data);
                            onScanSuccess(code.data);
                            return;
                        }
                    } else {
                        // 3. Fallback High-Contrast Binarizer khusus layar HP yang memantulkan cahaya / overexposed
                        if (avgLum > 100 && !isProcessing) {
                            const contrastData = new Uint8ClampedArray(data);
                            // Stretch contrast agar modul QR hitam yang pudar akibat backlight HP tetap terbaca tajam
                            for (let i = 0; i < contrastData.length; i += 4) {
                                const gray = 0.299 * contrastData[i] + 0.587 * contrastData[i + 1] + 0.114 * contrastData[i + 2];
                                const boosted = gray < 135 ? 0 : 255;
                                contrastData[i] = boosted;
                                contrastData[i + 1] = boosted;
                                contrastData[i + 2] = boosted;
                            }
                            const contrastCode = window.jsQR(contrastData, vw, vh, { inversionAttempts: "attemptBoth" });
                            if (contrastCode && contrastCode.data && !isProcessing) {
                                console.log('[Contrast-Boosted jsQR Caught Glare QR]:', contrastCode.data);
                                updateSmartGuide('guide-optimal', 'optimal', 'Jarak Pas & Presisi! Memindai...');
                                onScanSuccess(contrastCode.data);
                                return;
                            }
                        }

                        // Status Pencahayaan
                        if (avgLum < 45) {
                            updateSmartGuide('guide-dark', 'dark', 'Kamera Terlalu Gelap: Pastikan pencahayaan cukup atau nyalakan lampu');
                        } else if (avgLum > 225) {
                            updateSmartGuide('guide-glare', 'glare', 'Layar Terlalu Silau: Kurangi kecerahan layar HP pengunjung');
                        } else {
                            updateSmartGuide('guide-idle', 'idle', 'Pencahayaan Baik: Arahkan QR Code ke kamera');
                        }
                    }
                } catch (err) {
                    // Abaikan frame drop saat transisi
                }
            }, 80);
        }

        // ══════════════════════════════════════════════════════════════════════
        // MIRROR CAMERA TOGGLE (WEBCAM DESKTOP BUTUH MIRROR AGAR NATURAL)
        // ══════════════════════════════════════════════════════════════════════
        let isMirrorOn = true;
        try {
            const savedMirror = localStorage.getItem('buyle_scanner_mirror');
            isMirrorOn = (savedMirror !== null) ? (savedMirror === '1') : true;
        } catch (e) { }

        function toggleMirror() {
            isMirrorOn = !isMirrorOn;
            try { localStorage.setItem('buyle_scanner_mirror', isMirrorOn ? '1' : '0'); } catch (e) { }
            applyMirrorState();
        }

        function applyMirrorState() {
            const readerEl = document.getElementById('reader');
            const mirrorBtn = document.getElementById('mirrorToggleBtn');
            if (readerEl) {
                if (isMirrorOn) {
                    readerEl.classList.add('mirror-on');
                } else {
                    readerEl.classList.remove('mirror-on');
                }
            }
            const mirrorLabel = document.getElementById('mirrorLabel');
            if (mirrorLabel) {
                mirrorLabel.textContent = isMirrorOn ? 'Mirror: ON' : 'Mirror: OFF';
            }
            if (mirrorBtn) {
                mirrorBtn.style.background = isMirrorOn ? '#f0fdf4' : '#f8fafc';
                mirrorBtn.style.borderColor = isMirrorOn ? '#bbf7d0' : '#e2e8f0';
                mirrorBtn.style.color = isMirrorOn ? '#166534' : '#64748b';
            }
        }

        // ══════════════════════════════════════════════════════════════════════
        // RESET PANEL HASIL SCAN KE IDLE (MENUNGGU SCAN)
        // ══════════════════════════════════════════════════════════════════════
        function resetToIdleState() {
            const panel = document.getElementById('scannerResultPanel');
            const stateIdle = document.getElementById('resStateIdle');
            const stateLoading = document.getElementById('resStateLoading');
            const stateActive = document.getElementById('resStateActive');

            if (panel) {
                panel.className = 'scanner-result-panel';
            }
            if (stateLoading) stateLoading.style.display = 'none';
            if (stateActive) stateActive.style.display = 'none';
            if (stateIdle) stateIdle.style.display = 'flex';
            isProcessing = false;
        }

        // ══════════════════════════════════════════════════════════════════════
        // PARSING & VERIFIKASI QR CODE / KODE TIKET
        // ══════════════════════════════════════════════════════════════════════
        function parseScannedToken(rawText) {
            if (!rawText) return '';
            let str = String(rawText).trim();

            if (str.startsWith('{') && str.endsWith('}')) {
                try {
                    const json = JSON.parse(str);
                    str = json.code || json.qr_token || json.token || json.ticket_code || json.id || str;
                } catch (e) { }
            }

            if (str.startsWith('http://') || str.startsWith('https://')) {
                try {
                    const url = new URL(str);
                    const p = url.searchParams;
                    const tokenParam = p.get('code') || p.get('qr_token') || p.get('token') || p.get('t') || p.get('ticket');
                    if (tokenParam) return tokenParam.trim();
                    const segments = url.pathname.split('/').filter(Boolean);
                    if (segments.length > 0) {
                        const last = segments[segments.length - 1];
                        if (last.length > 3) return last.trim();
                    }
                } catch (e) { }
            }

            return str.replace(/^["']|["']$/g, '').trim();
        }

        function onScanSuccess(decodedText) {
            if (isProcessing) return;
            const cleanToken = parseScannedToken(decodedText);
            verifyCode(cleanToken || decodedText);
        }

        function onScanFailure() {
            // Abaikan frame gagal saat kamera mencari QR
        }

        function handleManualSubmit(e) {
            e.preventDefault();
            if (isProcessing) return;
            const raw = document.getElementById('manualCodeInput').value.trim();
            const cleanToken = parseScannedToken(raw);
            if (cleanToken) verifyCode(cleanToken);
        }

        function verifyCode(code) {
            if (isProcessing) return;
            isProcessing = true;

            const panel = document.getElementById('scannerResultPanel');
            const stateIdle = document.getElementById('resStateIdle');
            const stateLoading = document.getElementById('resStateLoading');
            const stateActive = document.getElementById('resStateActive');
            const loadingCode = document.getElementById('resLoadingCode');

            if (panel) {
                panel.className = 'scanner-result-panel';
                if (stateIdle) stateIdle.style.display = 'none';
                if (stateActive) stateActive.style.display = 'none';
                if (stateLoading) {
                    stateLoading.style.display = 'flex';
                    if (loadingCode) loadingCode.textContent = code;
                }
            }

            fetch("{{ route('creator.ticket.scanner.verify') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ code: code })
            })
                .then(res => res.json())
                .then(data => {
                    // Update cache lokal langsung agar sinkron
                    if (data.status === 'valid' && data.ticket && data.ticket.code) {
                        const targetInCache = ALL_TICKETS.find(t => t.code === data.ticket.code);
                        if (targetInCache) {
                            targetInCache.status = 'used';
                            targetInCache.checked_in_at = data.ticket.checked_in_at || 'Baru saja';
                            try { localStorage.setItem(CACHE_STORAGE_KEY, JSON.stringify(ALL_TICKETS)); } catch (e) { }
                            updateStatsUI();
                        }
                    }
                    renderResult(data);
                })
                .catch(err => {
                    renderResult({
                        status: 'invalid',
                        title: 'Koneksi Lemot / Terputus',
                        message: 'Gagal terhubung ke server. Silakan periksa kembali koneksi internet Anda.'
                    });
                });
        }

        // ══════════════════════════════════════════════════════════════════════
        // FEEDBACK SUARA (WEB AUDIO SYNTHESIZER — ZERO ASSET LAG & MOBILE UNLOCKED)
        // ══════════════════════════════════════════════════════════════════════
        let sharedAudioCtx = null;

        function unlockAudio() {
            try {
                if (!sharedAudioCtx) {
                    const AudioCtx = window.AudioContext || window.webkitAudioContext;
                    if (AudioCtx) sharedAudioCtx = new AudioCtx();
                }
                if (sharedAudioCtx && sharedAudioCtx.state === 'suspended') {
                    sharedAudioCtx.resume();
                }
            } catch (e) {
                console.warn('[Audio] unlock warning:', e);
            }
        }

        // Unlock audio context on any user touch/click on screen
        document.addEventListener('touchstart', unlockAudio, { passive: true });
        document.addEventListener('click', unlockAudio, { passive: true });

        function playScanBeep(status = 'valid') {
            unlockAudio();

            // Haptic vibration feedback
            if (navigator.vibrate) {
                try {
                    navigator.vibrate(status === 'valid' ? [80, 40, 80] : [200, 90, 250]);
                } catch (e) { }
            }

            try {
                if (!sharedAudioCtx) unlockAudio();
                const ctx = sharedAudioCtx;
                if (!ctx) return;

                if (ctx.state === 'suspended') {
                    ctx.resume().then(() => playTones(ctx, status)).catch(() => { });
                } else {
                    playTones(ctx, status);
                }
            } catch (e) {
                console.warn('[Audio] play error:', e);
            }
        }

        function playTones(ctx, status) {
            const now = ctx.currentTime;

            if (status === 'valid') {
                // ── SUARA BERHASIL: Chime Ding Dua Nada Kristal yang Sangat Nyaring & Renyah ──
                // Nada 1: C7 (~2093 Hz)
                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sine';
                osc1.frequency.setValueAtTime(2093, now);
                osc1.frequency.exponentialRampToValueAtTime(2060, now + 0.35);

                gain1.gain.setValueAtTime(0.55, now);
                gain1.gain.exponentialRampToValueAtTime(0.0001, now + 0.45);

                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.45);

                // Nada 2: Overtone E7 (~2637 Hz) meluncur harmonis
                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'sine';
                osc2.frequency.setValueAtTime(2637, now + 0.08);
                osc2.frequency.exponentialRampToValueAtTime(2600, now + 0.4);

                gain2.gain.setValueAtTime(0.0001, now);
                gain2.gain.setValueAtTime(0.45, now + 0.08);
                gain2.gain.exponentialRampToValueAtTime(0.0001, now + 0.5);

                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.08);
                osc2.stop(now + 0.5);

            } else {
                // ── SUARA GAGAL / SUDAH CHECK-IN: Double-Pulse Error Buzzer (Wah-Wah Rendah Tegas) ──
                // Pulse 1: 220Hz (A3)
                const osc1 = ctx.createOscillator();
                const gain1 = ctx.createGain();
                osc1.type = 'sawtooth';
                osc1.frequency.setValueAtTime(220, now);
                osc1.frequency.exponentialRampToValueAtTime(180, now + 0.16);

                gain1.gain.setValueAtTime(0.45, now);
                gain1.gain.exponentialRampToValueAtTime(0.0001, now + 0.18);

                osc1.connect(gain1);
                gain1.connect(ctx.destination);
                osc1.start(now);
                osc1.stop(now + 0.18);

                // Pulse 2: 150Hz (D3) lebih rendah, tanda penolakan tegas
                const osc2 = ctx.createOscillator();
                const gain2 = ctx.createGain();
                osc2.type = 'sawtooth';
                osc2.frequency.setValueAtTime(160, now + 0.22);
                osc2.frequency.exponentialRampToValueAtTime(130, now + 0.45);

                gain2.gain.setValueAtTime(0.0001, now);
                gain2.gain.setValueAtTime(0.5, now + 0.22);
                gain2.gain.exponentialRampToValueAtTime(0.0001, now + 0.48);

                osc2.connect(gain2);
                gain2.connect(ctx.destination);
                osc2.start(now + 0.22);
                osc2.stop(now + 0.48);
            }
        }

        // ══════════════════════════════════════════════════════════════════════
        // RENDER HASIL SCAN (SIDE-BY-SIDE PANEL TANPA POPUP BLOCKING)
        // ══════════════════════════════════════════════════════════════════════
        function renderResult(data) {
            playScanBeep(data.status);

            const isMobile = window.innerWidth <= 768;
            const isFast = document.getElementById('autoScanToggle')?.checked ?? true;
            const panel = document.getElementById('scannerResultPanel');
            const stateIdle = document.getElementById('resStateIdle');
            const stateLoading = document.getElementById('resStateLoading');
            const stateActive = document.getElementById('resStateActive');

            // DESKTOP ONLY: Update side-by-side result panel
            if (!isMobile && panel && stateActive) {
                if (stateIdle) stateIdle.style.display = 'none';
                if (stateLoading) stateLoading.style.display = 'none';
                stateActive.style.display = 'flex';

                let statusClass = 'status-invalid';
                let statusTagText = 'TIKET DITOLAK';
                let iconSvg = '';
                let bannerBg = '#fef2f2';
                let bannerBorder = '1.5px solid #fecaca';
                let tagColor = '#991b1b';

                if (data.status === 'valid') {
                    statusClass = 'status-valid';
                    statusTagText = 'CHECK-IN BERHASIL';
                    bannerBg = '#f0fdf4';
                    bannerBorder = '1.5px solid #bbf7d0';
                    tagColor = '#166534';
                    iconSvg = `<svg width="34" height="34" fill="none" stroke="#166534" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`;
                } else if (data.status === 'used') {
                    statusClass = 'status-used';
                    statusTagText = 'SUDAH DIGUNAKAN';
                    bannerBg = '#fffbeb';
                    bannerBorder = '1.5px solid #fde68a';
                    tagColor = '#b45309';
                    iconSvg = `<svg width="34" height="34" fill="none" stroke="#b45309" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`;
                } else {
                    statusClass = 'status-invalid';
                    statusTagText = 'TIKET TIDAK VALID';
                    bannerBg = '#fef2f2';
                    bannerBorder = '1.5px solid #fecaca';
                    tagColor = '#991b1b';
                    iconSvg = `<svg width="34" height="34" fill="none" stroke="#991B1B" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`;
                }

                panel.className = 'scanner-result-panel ' + statusClass;

                const banner = document.getElementById('resActiveBanner');
                if (banner) {
                    banner.style.background = bannerBg;
                    banner.style.border = bannerBorder;
                }
                const tag = document.getElementById('resActiveStatusTag');
                if (tag) {
                    tag.textContent = statusTagText;
                    tag.style.color = tagColor;
                }
                const iconWrap = document.getElementById('resActiveIcon');
                if (iconWrap) iconWrap.innerHTML = iconSvg;

                const titleEl = document.getElementById('resActiveTitle');
                if (titleEl) {
                    titleEl.textContent = data.title || (data.status === 'valid' ? 'Tiket Valid' : (data.status === 'used' ? 'Tiket Sudah Check-In' : 'Tiket Tidak Valid'));
                    titleEl.style.color = tagColor;
                }

                const msgEl = document.getElementById('resActiveMsg');
                if (msgEl) msgEl.textContent = data.message || '';

                const detailsCard = document.getElementById('resActiveDetailsCard');
                if (data.ticket) {
                    if (detailsCard) detailsCard.style.display = 'flex';
                    const nameEl = document.getElementById('resActiveName');
                    if (nameEl) nameEl.textContent = data.ticket.holder_name || '-';

                    const codeEl = document.getElementById('resActiveCode');
                    if (codeEl) codeEl.textContent = data.ticket.code || '-';

                    const eventEl = document.getElementById('resActiveEvent');
                    if (eventEl) eventEl.textContent = data.ticket.event_name || '-';

                    const timeEl = document.getElementById('resActiveTime');
                    if (timeEl) timeEl.textContent = data.ticket.checked_in_at || 'Baru saja';
                } else {
                    if (detailsCard) detailsCard.style.display = 'none';
                }

                const nextIndicator = document.getElementById('resActiveNextIndicator');
                if (nextIndicator) {
                    nextIndicator.innerHTML = isFast ?
                        `<span style="display:inline-block;width:6px;height:6px;border-radius:50%;background:#16a34a;animation:pulse 1s infinite;"></span> Siap scan berikutnya (Auto)` :
                        `<span style="color:#64748b;">Mode Manual Aktif</span>`;
                }
            }

            // KHUSUS MOBILE:
            // Info hasil scan dimunculkan dalam bentuk POPUP (bukan di bawahnya),
            // lengkap dengan button kecil "Next" untuk melanjutkan scan jika berhasil.
            if (isMobile) {
                openScanModal(data);
            } else {
                // DESKTOP: Side-by-side mode
                if (isFast) {
                    setTimeout(() => {
                        isProcessing = false;
                    }, 900);
                } else {
                    openScanModal(data);
                }
            }
        }

        function openScanModal(data) {
            const overlay = document.getElementById('scanResultModal');
            const box = document.getElementById('scanResultModalBox');
            const bubble = document.getElementById('modalIconBubble');
            const titleEl = document.getElementById('modalTitle');
            const msgEl = document.getElementById('modalMsg');
            const card = document.getElementById('modalDetailsCard');
            const nextBtn = document.getElementById('modalNextBtn');
            const btnText = document.getElementById('modalBtnText');
            const btnIcon = document.getElementById('modalBtnIcon');

            const isValid = (data.status === 'valid');

            if (isValid) {
                bubble.style.background = '#F0FDF4';
                bubble.style.border = '1.5px solid #BBF7D0';
                bubble.innerHTML = `<svg width="30" height="30" fill="none" stroke="#166534" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>`;
                titleEl.style.color = '#166534';

                // Button kecil Next khusus mobile jika scan berhasil
                if (nextBtn) {
                    nextBtn.style.background = 'linear-gradient(135deg, #1eb349, #15803d)';
                    nextBtn.style.boxShadow = '0 3px 12px rgba(30,179,73,0.3)';
                }
                if (btnText) btnText.textContent = 'Next';
                if (btnIcon) btnIcon.style.display = 'inline-block';
            } else if (data.status === 'used') {
                bubble.style.background = '#FEF3C7';
                bubble.style.border = '1.5px solid #FDE68A';
                bubble.innerHTML = `<svg width="30" height="30" fill="none" stroke="#B45309" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`;
                titleEl.style.color = '#B45309';

                if (nextBtn) {
                    nextBtn.style.background = '#0F172A';
                    nextBtn.style.boxShadow = 'none';
                }
                if (btnText) btnText.textContent = 'Tutup';
                if (btnIcon) btnIcon.style.display = 'none';
            } else {
                bubble.style.background = '#FEE2E2';
                bubble.style.border = '1.5px solid #FECACA';
                bubble.innerHTML = `<svg width="30" height="30" fill="none" stroke="#DC2626" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>`;
                titleEl.style.color = '#DC2626';

                if (nextBtn) {
                    nextBtn.style.background = '#0F172A';
                    nextBtn.style.boxShadow = 'none';
                }
                if (btnText) btnText.textContent = 'Tutup';
                if (btnIcon) btnIcon.style.display = 'none';
            }

            titleEl.textContent = data.title || (isValid ? 'Tiket Valid' : (data.status === 'used' ? 'Sudah Check-In' : 'Tiket Tidak Valid'));
            msgEl.textContent = data.message || '';

            if (data.ticket) {
                card.style.display = 'block';
                const t = data.ticket;
                card.innerHTML = `
                                                                <div style="margin-bottom:6px;display:flex;justify-content:space-between;align-items:center;">
                                                                    <span style="color:#64748B;font-size:0.78rem;">Kode Tiket</span>
                                                                    <strong style="color:#166534;font-family:monospace;font-size:0.83rem;background:#f0fdf4;padding:2px 6px;border-radius:4px;border:1px solid #bbf7d0;">${t.code || '-'}</strong>
                                                                </div>
                                                                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;">
                                                                    <span style="color:#64748B;font-size:0.78rem;flex-shrink:0;">Nama Event</span>
                                                                    <strong style="color:#0F172A;font-size:0.8rem;text-align:right;">${t.event_name || '-'}</strong>
                                                                </div>
                                                            `;
            } else {
                card.style.display = 'none';
            }

            overlay.style.display = 'flex';
            setTimeout(() => {
                overlay.style.opacity = '1';
                box.style.transform = 'scale(1)';
            }, 20);
        }

        function closeScanModal() {
            const overlay = document.getElementById('scanResultModal');
            const box = document.getElementById('scanResultModalBox');

            if (overlay && box) {
                overlay.style.opacity = '0';
                box.style.transform = 'scale(0.92)';
                setTimeout(() => {
                    overlay.style.display = 'none';
                    isProcessing = false;
                }, 200);
            } else {
                isProcessing = false;
            }
        }

        // ══════════════════════════════════════════════════════════════════════
        // BOTTOM NAV SYNC HELPER (ZERO ANIMATION, NO JUMP)
        // ══════════════════════════════════════════════════════════════════════
        function updateBottomNav(activeKey) {
            const activeId = (activeKey === 'profile' || activeKey === 'settings' || activeKey === 'rekening')
                ? 'scanNavProfile'
                : (activeKey === 'data' ? 'scanNavData'
                    : (activeKey === 'scanner' ? 'scanNavScanner'
                        : (activeKey === 'ots' ? 'scanNavOts'
                            : (activeKey === 'gate' ? 'scanNavGate' : 'scanNavHome'))));

            ['scanNavHome', 'scanNavData', 'scanNavScanner', 'scanNavOts', 'scanNavGate', 'scanNavProfile'].forEach(id => {
                const el = document.getElementById(id);
                if (!el) return;
                if (id === activeId) {
                    el.classList.add('active');
                } else {
                    el.classList.remove('active');
                }
            });
        }

        // Override switchTab to also sync bottom nav
        const _origSwitchTab = switchTab;
        // Already defined above; just add bottom nav sync inside DOMContentLoaded

        // ══════════════════════════════════════════════════════════════════════
        // FULLSCREEN SCANNER — Variables
        // ══════════════════════════════════════════════════════════════════════
        let fsStream = null;
        let fsTorchTrack = null;
        let fsFlashOn = false;
        let fsQrInterval = null;
        let fsNativeDetector = null;
        let fsScanCard = null;
        let fsIsProcessing = false;

        if ('BarcodeDetector' in window) {
            try { fsNativeDetector = new window.BarcodeDetector({ formats: ['qr_code'] }); } catch (e) { }
        }

        // ── Open Fullscreen Scanner ──
        async function openFullscreenScanner() {
            unlockAudio();
            const overlay = document.getElementById('fullscreenScannerOverlay');
            const videoEl = document.getElementById('fsVideoEl');
            if (!overlay || !videoEl) return;

            overlay.classList.add('active');
            document.body.style.overflow = 'hidden';

            // Lock screen orientation to portrait if possible
            try {
                if (screen.orientation && screen.orientation.lock) {
                    await screen.orientation.lock('portrait').catch(() => { });
                }
            } catch (e) { }

            fsFlashOn = false;
            fsIsProcessing = false;
            document.getElementById('fsFlashLabel').textContent = 'Flash off';
            document.getElementById('fsFlashBtn').classList.remove('on');
            closeFsScanCard();

            try {
                // Prefer rear camera
                const constraints = {
                    video: {
                        facingMode: { ideal: 'environment' },
                        width: { ideal: 1280 },
                        height: { ideal: 720 }
                    }
                };
                fsStream = await navigator.mediaDevices.getUserMedia(constraints);
                videoEl.srcObject = fsStream;
                await videoEl.play();

                // Check torch capability
                const tracks = fsStream.getVideoTracks();
                if (tracks.length > 0) {
                    fsTorchTrack = tracks[0];
                    const caps = fsTorchTrack.getCapabilities ? fsTorchTrack.getCapabilities() : {};
                    if (!caps.torch) {
                        document.getElementById('fsFlashBtn').style.opacity = '0.5';
                        document.getElementById('fsFlashBtn').style.pointerEvents = 'none';
                    } else {
                        document.getElementById('fsFlashBtn').style.opacity = '1';
                        document.getElementById('fsFlashBtn').style.pointerEvents = 'auto';
                    }
                }

                startFsQrLoop();
            } catch (err) {
                console.error('[FS Scanner] Camera error:', err);
                alert('Gagal mengakses kamera. Pastikan izin kamera telah diberikan.');
                closeFullscreenScanner();
            }
        }

        // ── Close Fullscreen Scanner ──
        function closeFullscreenScanner() {
            const overlay = document.getElementById('fullscreenScannerOverlay');
            if (overlay) overlay.classList.remove('active');
            document.body.style.overflow = '';

            stopFsCamera();
            stopFsQrLoop();
            closeFsScanCard();
        }

        function stopFsCamera() {
            const videoEl = document.getElementById('fsVideoEl');
            if (videoEl) { videoEl.pause(); videoEl.srcObject = null; }
            if (fsStream) {
                fsStream.getTracks().forEach(t => t.stop());
                fsStream = null;
                fsTorchTrack = null;
            }
        }

        // ── Flash Toggle ──
        async function toggleFsFlash() {
            if (!fsTorchTrack) return;
            fsFlashOn = !fsFlashOn;
            try {
                await fsTorchTrack.applyConstraints({ advanced: [{ torch: fsFlashOn }] });
                const btn = document.getElementById('fsFlashBtn');
                const lbl = document.getElementById('fsFlashLabel');
                if (fsFlashOn) {
                    btn.classList.add('on');
                    lbl.textContent = 'Flash on';
                } else {
                    btn.classList.remove('on');
                    lbl.textContent = 'Flash off';
                }
            } catch (e) {
                console.warn('[FS Flash] torch not supported:', e);
            }
        }

        // ── QR Scan Loop for Fullscreen ──
        function startFsQrLoop() {
            stopFsQrLoop();
            const video = document.getElementById('fsVideoEl');
            const canvas = document.getElementById('fsCanvas');
            const ctx = canvas.getContext('2d', { willReadFrequently: true });
            const guideEl = document.getElementById('fsGuideText');

            fsQrInterval = setInterval(async () => {
                if (fsIsProcessing) return;
                if (!video || video.readyState < 2 || video.paused) return;
                const vw = video.videoWidth, vh = video.videoHeight;
                if (!vw || !vh) return;

                // Engine 1: Native BarcodeDetector (fastest)
                if (fsNativeDetector) {
                    try {
                        const barcodes = await fsNativeDetector.detect(video);
                        if (barcodes && barcodes.length > 0 && barcodes[0].rawValue) {
                            if (guideEl) guideEl.textContent = 'QR ditemukan! Memverifikasi...';
                            fsScanSuccess(barcodes[0].rawValue);
                            return;
                        }
                    } catch (e) { }
                }

                // Engine 2: jsQR with contrast boost
                if (typeof window.jsQR !== 'function') return;
                canvas.width = vw;
                canvas.height = vh;
                ctx.drawImage(video, 0, 0, vw, vh);
                try {
                    const imgData = ctx.getImageData(0, 0, vw, vh);
                    const code = window.jsQR(imgData.data, vw, vh, { inversionAttempts: 'attemptBoth' });
                    if (code && code.data) {
                        if (guideEl) guideEl.textContent = 'QR ditemukan! Memverifikasi...';
                        fsScanSuccess(code.data);
                        return;
                    }
                    // Contrast boost for glare
                    const d = new Uint8ClampedArray(imgData.data);
                    for (let i = 0; i < d.length; i += 4) {
                        const g = 0.299 * d[i] + 0.587 * d[i + 1] + 0.114 * d[i + 2];
                        const b = g < 128 ? 0 : 255;
                        d[i] = d[i + 1] = d[i + 2] = b;
                    }
                    const code2 = window.jsQR(d, vw, vh, { inversionAttempts: 'attemptBoth' });
                    if (code2 && code2.data) {
                        fsScanSuccess(code2.data);
                        return;
                    }
                    if (guideEl) guideEl.textContent = 'Arahkan QR Code ke dalam bingkai';
                } catch (e) { }
            }, 80);
        }

        function stopFsQrLoop() {
            if (fsQrInterval) { clearInterval(fsQrInterval); fsQrInterval = null; }
        }

        // ── Handle Scan Result in Fullscreen Mode ──
        function fsScanSuccess(decodedText) {
            if (fsIsProcessing) return;
            fsIsProcessing = true;
            stopFsQrLoop();

            const cleanToken = parseScannedToken(decodedText);
            const code = cleanToken || decodedText;

            // Vibrate
            if (navigator.vibrate) {
                try { navigator.vibrate([60, 30, 60]); } catch (e) { }
            }

            // Show loading state in card
            showFsScanCard({
                status: 'loading',
                title: 'Memverifikasi...',
                ticket: null
            });

            fetch("{{ route('creator.ticket.scanner.verify') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ code: code })
            })
                .then(r => r.json())
                .then(data => {
                    // Update cache
                    if (data.status === 'valid' && data.ticket && data.ticket.code) {
                        const t = ALL_TICKETS.find(x => x.code === data.ticket.code);
                        if (t) {
                            t.status = 'used';
                            t.checked_in_at = data.ticket.checked_in_at || 'Baru saja';
                            try { localStorage.setItem(CACHE_STORAGE_KEY, JSON.stringify(ALL_TICKETS)); } catch (e) { }
                            updateStatsUI();
                        }
                    }
                    playScanBeep(data.status);
                    showFsScanCard(data);
                })
                .catch(() => {
                    playScanBeep('invalid');
                    showFsScanCard({
                        status: 'invalid',
                        title: 'Koneksi Bermasalah',
                        message: 'Gagal terhubung ke server. Periksa koneksi internet.'
                    });
                });
        }

        function showFsScanCard(data) {
            const card = document.getElementById('fsScanResultCard');
            const statusBadge = document.getElementById('fsCardStatusBadge');
            const eventNameEl = document.getElementById('fsCardEventName');
            const eventDateEl = document.getElementById('fsCardEventDate');
            const holderEl = document.getElementById('fsCardHolderName');
            const codeEl = document.getElementById('fsCardTicketCode');
            const nikEl = document.getElementById('fsCardNik');
            const timeEl = document.getElementById('fsCardTime');
            const imgWrap = document.getElementById('fsCardEventImgWrap');
            const nextBtn = document.getElementById('fsCardNextBtn');
            const nextLabel = document.getElementById('fsCardNextLabel');
            const nextIcon = document.getElementById('fsCardNextIcon');
            if (!card) return;

            // Loading state
            if (data.status === 'loading') {
                card.classList.add('show');
                if (statusBadge) {
                    statusBadge.style.background = '#f8fafc';
                    statusBadge.style.color = '#64748b';
                    statusBadge.style.border = '1px solid #e2e8f0';
                    statusBadge.innerHTML = `<span style="animation:spin 1s linear infinite;display:inline-block;">⏳</span> Memverifikasi...`;
                }
                if (eventNameEl) eventNameEl.textContent = 'Sedang memeriksa tiket...';
                if (eventDateEl) eventDateEl.textContent = '';
                if (holderEl) holderEl.textContent = '—';
                if (codeEl) codeEl.textContent = '—';
                if (nikEl) nikEl.textContent = '—';
                if (timeEl) timeEl.textContent = '—';
                return;
            }

            const isValid = data.status === 'valid';
            const isUsed = data.status === 'used';

            // Status badge (Hijau untuk Berhasil, Kuning untuk Sudah Check-In, Merah untuk Tidak Valid)
            if (statusBadge) {
                statusBadge.className = 'fs-card-status-badge ' + (isValid ? 'valid' : (isUsed ? 'used' : 'invalid'));
                if (isValid) {
                    statusBadge.style.background = '#dcfce7';
                    statusBadge.style.color = '#15803d';
                    statusBadge.style.border = '1.5px solid #86efac';
                    statusBadge.innerHTML = `<svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg> CHECK-IN BERHASIL`;
                } else if (isUsed) {
                    statusBadge.style.background = '#fef3c7';
                    statusBadge.style.color = '#b45309';
                    statusBadge.style.border = '1.5px solid #fde68a';
                    statusBadge.innerHTML = `<svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg> SUDAH CHECK-IN`;
                } else {
                    statusBadge.style.background = '#fee2e2';
                    statusBadge.style.color = '#b91c1c';
                    statusBadge.style.border = '1.5px solid #fca5a5';
                    statusBadge.innerHTML = `<svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg> TIKET TIDAK VALID`;
                }
            }

            // Event image
            if (imgWrap && data.ticket && data.ticket.event_image) {
                imgWrap.innerHTML = `<img src="${data.ticket.event_image}" class="fs-card-event-img" alt="Event" onerror="this.parentElement.innerHTML='<svg width=24 height=24 fill=none stroke=currentColor stroke-width=2 viewBox=\\'0 0 24 24\\'><rect x=3 y=4 width=18 height=18 rx=2/><line x1=16 y1=2 x2=16 y2=6/><line x1=8 y1=2 x2=8 y2=6/><line x1=3 y1=10 x2=21 y2=10/></svg>'">`;
            } else if (imgWrap) {
                imgWrap.className = 'fs-card-event-img-placeholder';
                imgWrap.innerHTML = `<svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`;
            }

            // Event & ticket data
            if (eventNameEl) eventNameEl.textContent = (data.ticket && data.ticket.event_name) ? data.ticket.event_name : (data.title || 'Tiket Tidak Valid');
            if (eventDateEl) eventDateEl.textContent = (data.ticket && data.ticket.event_date) ? data.ticket.event_date : (data.message || '');
            if (holderEl) holderEl.textContent = (data.ticket && data.ticket.holder_name) ? data.ticket.holder_name : '—';
            if (codeEl) { codeEl.textContent = (data.ticket && data.ticket.code) ? data.ticket.code : '—'; codeEl.style.color = isValid ? '#1eb349' : '#64748b'; }
            if (nikEl) nikEl.textContent = (data.ticket && (data.ticket.holder_nik || data.ticket.holder_nik_masked)) ? (data.ticket.holder_nik || data.ticket.holder_nik_masked) : '—';
            if (timeEl) timeEl.textContent = (data.ticket && data.ticket.checked_in_at) ? data.ticket.checked_in_at : (isValid ? 'Baru saja' : '—');

            // Button
            if (nextBtn) {
                nextBtn.className = 'fs-card-next-btn' + (!isValid ? ' error-btn' : '');
            }
            if (nextLabel) nextLabel.textContent = isValid ? 'Scan Berikutnya' : 'Tutup';
            if (nextIcon) nextIcon.style.display = isValid ? 'block' : 'none';

            card.classList.add('show');

            // Auto-dismiss after 4s for valid scans
            if (isValid) {
                setTimeout(() => closeFsScanCard(), 4000);
            }
        }

        function closeFsScanCard() {
            const card = document.getElementById('fsScanResultCard');
            if (card) card.classList.remove('show');
            fsIsProcessing = false;
            // Restart scan loop
            const overlay = document.getElementById('fullscreenScannerOverlay');
            if (overlay && overlay.classList.contains('active')) {
                setTimeout(() => startFsQrLoop(), 500);
            }
        }

        // ── Sync fullscreen signal bars with main signal widget ──
        function syncFsSignalBars(level) {
            const fsBars = [1, 2, 3, 4, 5].map(i => document.getElementById('fsBar' + i));
            const fsLabel = document.getElementById('fsSignalLabel');
            const colors = ['#ef4444', '#ef4444', '#f59e0b', '#f59e0b', '#4ade80', '#4ade80'];
            const labels = ['Offline', 'Sangat Lemot', 'Lemot', 'Standar', 'Cepat', 'Sangat Cepat'];
            fsBars.forEach((bar, i) => {
                if (!bar) return;
                bar.style.background = i < level ? (colors[level] || '#4ade80') : 'rgba(255,255,255,0.3)';
            });
            if (fsLabel) fsLabel.textContent = labels[level] || '--';
        }

        // ══════════════════════════════════════════════════════════════════════
        // PENCARIAN & FILTERING INSTAN 0ms (NO PAGE RELOAD / OFFLINE CACHE)
        // Legacy functions replaced by new ones above — keeping toggleCheckinInstant
        // ══════════════════════════════════════════════════════════════════════

        // ══════════════════════════════════════════════════════════════════════
        // CHECK-IN MANUAL INSTAN (OPTIMISTIC UI UPDATE)
        // ══════════════════════════════════════════════════════════════════════
        async function toggleCheckinInstant(ticketId, toggleUrl, btn) {
            const ticket = ALL_TICKETS.find(t => t.id === ticketId);
            if (!ticket) return;

            const prevStatus = ticket.status;
            const newStatus = (prevStatus === 'used') ? 'valid' : 'used';

            // Optimistic UI update langsung 0ms
            ticket.status = newStatus;
            if (newStatus === 'used') {
                const now = new Date();
                ticket.checked_in_at = now.toLocaleTimeString('id-ID') + ' WIB';
            } else {
                ticket.checked_in_at = null;
            }

            try {
                localStorage.setItem(CACHE_STORAGE_KEY, JSON.stringify(ALL_TICKETS));
            } catch (e) { }

            runInstantFilter();

            // Background sync ke server
            try {
                const res = await fetch(toggleUrl, {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "Accept": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    }
                });
                const data = await res.json();
                if (!data.success) {
                    // Rollback jika server tolak
                    ticket.status = prevStatus;
                    runInstantFilter();
                    alert(data.message || 'Gagal mengubah status check-in.');
                }
            } catch (err) {
                console.warn('[Sync] Offline toggle recorded, will keep in cache');
            }
        }

        const style = document.createElement('style');
        style.textContent = '@keyframes spin { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }';
        document.head.appendChild(style);

        // ══════════════════════════════════════════════════════════════════════
        // SIGNAL STRENGTH INDICATOR (navigator.connection + favicon ping fallback)
        // Interval: 8s, bandwidth overhead minimal (favicon cached by browser)
        // ══════════════════════════════════════════════════════════════════════
        (function initSignalStrength() {
            const BARS = [1, 2, 3, 4, 5].map(i => document.getElementById('bar' + i));
            const LABEL = document.getElementById('signalLabel');
            const WIDGET = document.getElementById('signalWidget');

            // level: 0=offline, 1=sangat lemot, 2=lemot, 3=standar, 4=cepat, 5=sangat cepat
            function applyLevel(level) {
                if (!WIDGET) return;
                const configs = [
                    { label: 'Tidak Ada Koneksi', barColor: '#ef4444', bgColor: '#fef2f2', borderColor: '#fecaca', textColor: '#dc2626' },
                    { label: 'Sangat Lemot', barColor: '#ef4444', bgColor: '#fef2f2', borderColor: '#fecaca', textColor: '#dc2626' },
                    { label: 'Lemot', barColor: '#f59e0b', bgColor: '#fffbeb', borderColor: '#fde68a', textColor: '#d97706' },
                    { label: 'Standar', barColor: '#f59e0b', bgColor: '#fffbeb', borderColor: '#fde68a', textColor: '#d97706' },
                    { label: 'Cepat', barColor: '#1eb349', bgColor: '#f0fdf4', borderColor: '#bbf7d0', textColor: '#166534' },
                    { label: 'Sangat Cepat', barColor: '#1eb349', bgColor: '#f0fdf4', borderColor: '#bbf7d0', textColor: '#166534' },
                ];
                const c = configs[level] || configs[3];
                BARS.forEach((bar, i) => {
                    if (!bar) return;
                    bar.style.background = (i < level) ? c.barColor : '#e2e8f0';
                });
                if (LABEL) { LABEL.textContent = c.label; LABEL.style.color = c.textColor; }
                WIDGET.style.background = c.bgColor;
                WIDGET.style.borderColor = c.borderColor;

                if (typeof syncFsSignalBars === 'function') {
                    syncFsSignalBars(level);
                }
            }

            function rttToLevel(rttMs) {
                if (rttMs === null) return 3; // unknown = standar
                if (rttMs >= 2000) return 1; // sangat lemot
                if (rttMs >= 600) return 2; // lemot
                if (rttMs >= 200) return 3; // standar
                if (rttMs >= 80) return 4; // cepat
                return 5;                      // sangat cepat
            }

            function fromConnection() {
                const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
                if (!conn) return null;
                // effectiveType: slow-2g=1, 2g=2, 3g=3, 4g=5
                const typeMap = { 'slow-2g': 1, '2g': 2, '3g': 3, '4g': 5 };
                if (conn.effectiveType && typeMap[conn.effectiveType] !== undefined) {
                    return typeMap[conn.effectiveType];
                }
                if (typeof conn.rtt === 'number') return rttToLevel(conn.rtt);
                return null;
            }

            let _pingUrl = '/favicon.ico?_s=' + Date.now();
            async function pingServer() {
                if (!navigator.onLine) return 0;
                try {
                    const t0 = performance.now();
                    await fetch('/favicon.ico?_p=' + Date.now(), { method: 'GET', cache: 'no-store', mode: 'no-cors' });
                    const rtt = performance.now() - t0;
                    return rttToLevel(rtt);
                } catch (e) { return 0; }
            }

            async function measure() {
                if (!navigator.onLine) { applyLevel(0); return; }
                const fromConn = fromConnection();
                if (fromConn !== null) {
                    applyLevel(fromConn);
                    // Also run ping in background for better accuracy
                    pingServer().then(l => applyLevel(l)).catch(() => { });
                } else {
                    const l = await pingServer();
                    applyLevel(l);
                }
            }

            // Listen to connection changes (Chrome/Android)
            const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
            if (conn) conn.addEventListener('change', measure);
            window.addEventListener('online', () => measure());
            window.addEventListener('offline', () => applyLevel(0));

            // Initial measurement + repeat every 8s
            measure();
            setInterval(measure, 8000);
        })();
    </script>
@endsection