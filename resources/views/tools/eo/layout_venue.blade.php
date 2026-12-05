@extends('layouts.app')

@section('title', $seo['title'] ?? 'Desainer Layout Venue Event 2D, 3D & Street View Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
@include('tools.partials._eo_three_helpers')
<style>
    /* Full-Width Workspace Layout */
    .lv-top-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.65rem;
        margin-bottom: 0.85rem;
    }
    .lv-top-group {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.45rem;
    }
    .lv-venue-select {
        min-width: 200px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        padding: 0.46rem 0.75rem;
        font-size: 0.8rem;
        font-weight: 700;
        font-family: 'Montserrat', sans-serif;
        color: #0f172a;
        cursor: pointer;
    }
    .lv-venue-select:focus { border-color: #1eb349; outline: none; }

    /* Compact Categorized Icon Palette Strip Above Canvas */
    .lv-palette-wrap {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 0.55rem;
        margin-bottom: 0.85rem;
    }
    .lv-palette-tabs {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 0.3rem;
        margin-bottom: 0.45rem;
        padding-bottom: 0.4rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .lv-pal-tab {
        border: 1px solid transparent;
        background: transparent;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.25rem 0.6rem;
        border-radius: 999px;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
    }
    .lv-pal-tab:hover { background: #e2e8f0; color: #0f172a; }
    .lv-pal-tab.active { background: #18181b; color: #b4e33d; }
    .lv-palette-strip {
        display: flex;
        flex-wrap: wrap;
        gap: 0.34rem;
    }
    .lv-add-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.34rem;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 0.34rem 0.58rem;
        font-size: 0.71rem;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
        transition: all 0.15s ease;
        white-space: nowrap;
    }
    .lv-add-btn.lv-pal-hidden { display: none !important; }
    .lv-add-btn svg { color: #1eb349; flex-shrink: 0; }
    .lv-add-btn:hover { border-color: #1eb349; background: #f0fdf4; color: #15803d; }

    /* Full-Width Canvas Container */
    .lv-canvas-stage-wrap {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 16px;
        padding: 0.85rem;
        margin-bottom: 0.9rem;
        overflow: hidden;
    }
    .lv-canvas {
        position: relative;
        width: 100%;
        margin: 0 auto;
        background-color: #ffffff;
        background-image:
            linear-gradient(to right, #f1f5f9 1px, transparent 1px),
            linear-gradient(to bottom, #f1f5f9 1px, transparent 1px);
        background-size: 20px 20px;
        border: 2px solid #0f172a;
        border-radius: 8px;
        overflow: hidden;
        touch-action: none;
        user-select: none;
    }
    .lv-blueprint-svg {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 1;
    }
    .lv-item {
        position: absolute;
        z-index: 5;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 6px;
        cursor: grab;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.2rem;
        line-height: 1.15;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.14);
        border: 1.5px solid rgba(15, 23, 42, 0.28);
        touch-action: none;
        overflow: hidden;
    }
    .lv-item.selected {
        outline: 2.5px solid #1eb349;
        outline-offset: 2px;
        z-index: 30;
    }
    .lv-item small { font-size: 0.6rem; opacity: 0.85; font-weight: 600; }
    .lv-item[data-type="tenda"]::after,
    .lv-item[data-type="backstage"]::after {
        content: '';
        position: absolute;
        inset: 3px;
        border: 1px dashed rgba(15, 23, 42, 0.25);
        pointer-events: none;
        border-radius: 3px;
    }
    .lv-item[data-type="stage"] {
        border: 2px solid #0f172a;
        box-shadow: inset 0 -4px 0 #1eb349, 0 3px 8px rgba(15,23,42,0.2);
    }
    .lv-seat-2d-dots {
        position: absolute;
        inset: 3px;
        display: grid;
        gap: 2px;
        opacity: 0.45;
        pointer-events: none;
        z-index: 0;
    }
    .lv-seat-2d-dot {
        background: #ffffff;
        border: 1px solid #1e40af;
        border-radius: 2px;
    }

    /* Bottom Docked Inspector Grid */
    .lv-bottom-grid {
        display: grid;
        grid-template-columns: 230px 1fr;
        gap: 0.9rem;
        align-items: start;
    }
    .lv-inspector {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 0.9rem;
    }
    .lv-inspect-fields {
        display: grid;
        grid-template-columns: 1.4fr repeat(4, 0.8fr) 1.2fr;
        gap: 0.55rem;
        align-items: end;
    }

    /* Context Menu */
    .lv-ctx-menu {
        position: fixed;
        z-index: 999999;
        min-width: 210px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.2);
        padding: 0.45rem;
        display: none;
        font-family: 'Montserrat', sans-serif;
    }
    .lv-ctx-menu.show { display: block; }
    .lv-ctx-head { padding: 0.4rem 0.6rem; border-bottom: 1px solid #f1f5f9; margin-bottom: 0.25rem; }
    .lv-ctx-title { font-size: 0.78rem; font-weight: 800; color: #0f172a; }
    .lv-ctx-sub { font-size: 0.68rem; font-weight: 600; color: #64748b; }
    .lv-ctx-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.45rem 0.65rem;
        border: none;
        background: transparent;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
    }
    .lv-ctx-btn:hover { background: #f1f5f9; }
    .lv-ctx-btn.danger { color: #dc2626; }
    .lv-ctx-btn.danger:hover { background: #fef2f2; }

    /* 3D POV & Walk Controls */
    .lv-3d-pov-bar {
        display: none;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.65rem;
        padding: 0.45rem 0.65rem;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
    }
    .lv-3d-pov-bar.show { display: flex; }
    .lv-walk-pad {
        position: absolute;
        bottom: 0.85rem;
        left: 0.85rem;
        z-index: 8;
        display: none;
        grid-template-columns: repeat(3, 40px);
        grid-template-rows: repeat(2, 40px);
        gap: 4px;
        pointer-events: auto;
    }
    .lv-walk-pad.show { display: grid; }
    .lv-walk-btn {
        background: rgba(24, 24, 27, 0.86);
        color: #ffffff;
        border: 1px solid rgba(255,255,255,0.22);
        border-radius: 10px;
        font-weight: 800;
        font-size: 0.85rem;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        user-select: none;
        touch-action: none;
    }
    .lv-walk-btn:active { background: #1eb349; }

    /* Lock Badge & State */
    .lv-lock-btn.locked {
        background: #fef2f2 !important;
        color: #dc2626 !important;
        border-color: #fca5a5 !important;
    }
    .lv-canvas.is-locked .lv-item {
        cursor: not-allowed;
    }

    /* Blender / Meshy AI Orientation & Transform Gizmo (Bottom Right) */
    .lv-3d-gizmo-wrap {
        position: absolute;
        bottom: 0.75rem;
        right: 0.75rem;
        z-index: 9;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 0.45rem;
        pointer-events: none;
    }
    .lv-gizmo-actions {
        display: none;
        align-items: center;
        gap: 0.25rem;
        background: rgba(255, 255, 255, 0.94);
        backdrop-filter: blur(8px);
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 0.22rem 0.45rem;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.14);
        pointer-events: auto;
    }
    .lv-gizmo-actions.show { display: inline-flex; }
    .lv-gizmo-mini-btn {
        border: none;
        background: #f1f5f9;
        color: #0f172a;
        font-size: 0.68rem;
        font-weight: 800;
        padding: 0.22rem 0.48rem;
        border-radius: 999px;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
    }
    .lv-gizmo-mini-btn:hover { background: #18181b; color: #b4e33d; }
    .lv-3d-gizmo-ball {
        position: relative;
        width: 96px;
        height: 96px;
        border-radius: 50%;
        pointer-events: auto;
        cursor: grab;
        touch-action: none;
        user-select: none;
    }
    .lv-3d-gizmo-ball:active { cursor: grabbing; }
    .lv-3d-gizmo-ball canvas {
        width: 96px;
        height: 96px;
        display: block;
        border-radius: 50%;
    }

    .lv-floor-tabs {
        display: none;
        align-items: center;
        gap: 0.25rem;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        padding: 3px;
        border-radius: 10px;
    }
    .lv-floor-tabs.show { display: inline-flex; }

    @media (max-width: 960px) {
        .lv-bottom-grid { grid-template-columns: 1fr; }
        .lv-inspect-fields { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 640px) {
        .lv-palette-strip {
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .lv-venue-select { width: 100%; }
    }
</style>

<div class="convert-page-wrapper">
    <div class="convert-breadcrumb-container">
        <nav class="convert-breadcrumb" aria-label="Breadcrumb">
            <ol>
                <li>
                    <a href="{{ route('home') }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span>Beranda</span>
                    </a>
                </li>
                <li><span class="breadcrumb-separator">/</span></li>
                <li><a href="{{ route('tools.index') }}"><span>Tools</span></a></li>
                <li><span class="breadcrumb-separator">/</span></li>
                <li class="active" aria-current="page"><span>Layout Venue</span></li>
            </ol>
        </nav>
    </div>

    @include('tools.partials._eo_tools_switcher', ['activeTool' => 'tools.layout_venue'])

    <section class="convert-hero">
        <h1 class="convert-hero-title">Desainer Layout Venue 2D, 3D &amp; Street View</h1>
        <p class="convert-hero-desc">
            Atur panggung, kursi Futura, tenda putih, FOH, hingga jalur evakuasi skala meter—lengkap dengan Street View POV mata karakter, duduk di kursi, dan blueprint Jatim Expo.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            {{-- Top Controls: Separated Venue Selector vs Layout Preset --}}
            <div class="lv-top-bar">
                <div class="lv-top-group">
                    <label for="lvVenueSelect" class="eo-sub-label" style="margin:0;">Venue:</label>
                    <select id="lvVenueSelect" class="lv-venue-select" onchange="onVenueChange(this.value)">
                        <option value="custom">Layout Custom (Ukuran Bebas)</option>
                        <option value="jx_expo">Jatim Expo Surabaya (JX)</option>
                    </select>
                    <div id="lvFloorTabs" class="lv-floor-tabs">
                        <button type="button" id="btnFloor1" class="eo-mode-btn active" style="padding:0.32rem 0.65rem;" onclick="switchJxFloor(1)">Lantai 1</button>
                        <button type="button" id="btnFloor2" class="eo-mode-btn" style="padding:0.32rem 0.65rem;" onclick="switchJxFloor(2)">Lantai 2</button>
                    </div>
                </div>

                <div class="lv-top-group no-print">
                    <span class="eo-sub-label" style="margin:0;">Preset:</span>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('konser')">Festival</button>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('seminar')">Seminar</button>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('expo')">Expo</button>
                    <button type="button" class="eo-btn-preset" onclick="clearLayoutItems()">Kosong</button>
                    <button type="button" class="eo-btn-primary" onclick="downloadLayoutPng()">Unduh PNG</button>
                </div>
            </div>

            {{-- Crisp Categorized SVG Icon Element Palette Bar --}}
            <div class="lv-palette-wrap no-print" aria-label="Tambah elemen venue">
                <div class="lv-palette-tabs">
                    <span class="eo-sub-label" style="margin:0 0.25rem 0 0;">Elemen:</span>
                    <button type="button" class="lv-pal-tab active" onclick="filterPaletteCat('all', this)">Semua</button>
                    <button type="button" class="lv-pal-tab" onclick="filterPaletteCat('utama', this)">Panggung &amp; Zona</button>
                    <button type="button" class="lv-pal-tab" onclick="filterPaletteCat('akses', this)">Tiket, Gate &amp; Parkir</button>
                    <button type="button" class="lv-pal-tab" onclick="filterPaletteCat('safety', this)">Evakuasi &amp; Posko</button>
                    <button type="button" class="lv-pal-tab" onclick="filterPaletteCat('fasilitas', this)">F&amp;B &amp; Fasilitas</button>
                </div>
                <div class="lv-palette-strip" id="lvPaletteStrip">
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('stage')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 20h20M4 20V8l8-4 8 4v12M8 14h8"/></svg>
                        <span>Panggung</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('foh')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/></svg>
                        <span>FOH Audio</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('backstage')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 20h18L19 9H5l-2 11z"/><path d="M9 20v-6h6v6"/></svg>
                        <span>Backstage</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('greenroom')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#9333ea" stroke-width="2"><path d="M4 11V7a4 4 0 0 1 8 0v4"/><path d="M2 11h20v6H2z"/><path d="M6 17v3M18 17v3"/></svg>
                        <span>Green Room</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('area_vip')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#b45309" stroke-width="2"><polygon points="12 2 15 8.5 22 9.3 17 14 18.2 21 12 17.5 5.8 21 7 14 2 9.3 9 8.5"/></svg>
                        <span>Area VIP</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('seat')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 4v9h10V4"/><path d="M5 13h14v4H5z"/><path d="M7 17v4M17 17v4"/></svg>
                        <span>Kursi Futura</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('standing')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="7" r="3"/><circle cx="17" cy="7" r="2.5"/><path d="M3 21v-2a4 4 0 0 1 4-4h4a4 4 0 0 1 4 4v2M15 15.5a3.5 3.5 0 0 1 6 2.5v3"/></svg>
                        <span>Area Festival</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('difabel')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2"><circle cx="10" cy="4" r="2"/><path d="M10 8v5l4 2v5"/><circle cx="10" cy="17" r="4"/></svg>
                        <span>Area Difabel</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="utama" onclick="addLayoutEl('barikade')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 10h18M3 16h18M6 6v14M12 6v14M18 6v14"/></svg>
                        <span>Barikade</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="akses" onclick="addLayoutEl('loket')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0f766e" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 10h18M9 14h6"/></svg>
                        <span>Loket Tiket</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="akses" onclick="addLayoutEl('gate')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 21V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v15"/><path d="M9 10h6"/></svg>
                        <span>Gate Masuk QR</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="akses" onclick="addLayoutEl('gate_vip')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.2"><path d="M4 21V6l8-3 8 3v15"/><path d="M9 12l3 3 3-3"/></svg>
                        <span>Gate VIP/Artis</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="akses" onclick="addLayoutEl('parkir')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#475569" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M9 17V7h4a3 3 0 0 1 0 6H9"/></svg>
                        <span>Parkir</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="akses" onclick="addLayoutEl('informasi')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><circle cx="12" cy="12" r="9"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
                        <span>Pos Informasi</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="safety" onclick="addLayoutEl('posko')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1d4ed8" stroke-width="2"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 14h6"/></svg>
                        <span>Posko Panitia</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="safety" onclick="addLayoutEl('keamanan')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#1e293b" stroke-width="2"><path d="M12 2l7 4v6c0 5-3.5 9-7 10-3.5-1-7-5-7-10V6l7-4z"/></svg>
                        <span>Pos Keamanan</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="safety" onclick="addLayoutEl('titik_kumpul')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><circle cx="12" cy="12" r="8"/><path d="M12 4v4M12 16v4M4 12h4M16 12h4"/></svg>
                        <span>Titik Kumpul</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="safety" onclick="addLayoutEl('jalur_evakuasi')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                        <span>Jalur Evakuasi</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="safety" onclick="addLayoutEl('exit')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        <span>Pintu Exit</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="safety" onclick="addLayoutEl('pmi')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M12 7v10M7 12h10"/></svg>
                        <span>Pos PMI</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="safety" onclick="addLayoutEl('damkar')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2"><rect x="2" y="7" width="13" height="9" rx="1"/><path d="M15 10h4l3 3v3h-7z"/><circle cx="6.5" cy="18" r="2"/><circle cx="18" cy="18" r="2"/></svg>
                        <span>Damkar</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('foodcourt')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="2"><path d="M3 10h18M4 10v9h16v-9M6 4h12l2 6H4z"/></svg>
                        <span>Food Court</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('merch')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2"><path d="M20.38 3.46L16 2a4 4 0 0 1-8 0L3.62 3.46a2 2 0 0 0-1.34 2.23l.58 3.47a1 1 0 0 0 .99.84H6v10c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V10h2.15a1 1 0 0 0 .99-.84l.58-3.47a2 2 0 0 0-1.34-2.23z"/></svg>
                        <span>Merchandise</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('tenda')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3L2 13h20L12 3z"/><path d="M4 13v8M20 13v8M12 3v18"/></svg>
                        <span>Tenda Putih</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('booth')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l1-5h16l1 5"/><path d="M4 9v11h16V9"/><path d="M9 14h6"/></svg>
                        <span>Booth</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('mushola')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3c-3 2.5-5 5-5 8h10c0-3-2-5.5-5-8z"/><path d="M5 11v10h14V11"/></svg>
                        <span>Mushola</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('toilet')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="3" width="16" height="18" rx="2"/><line x1="12" y1="3" x2="12" y2="21"/></svg>
                        <span>Toilet</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('atm')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        <span>ATM</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('charging')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                        <span>Charging</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('smoking')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><rect x="2" y="13" width="16" height="4" rx="1"/><line x1="18" y1="13" x2="18" y2="17"/><path d="M16 9c0-2 2-2 2-4M19 9c0-2 2-2 2-4"/></svg>
                        <span>Smoking Area</span>
                    </button>
                    <button type="button" class="lv-add-btn" data-cat="fasilitas" onclick="addLayoutEl('genset')">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#ca8a04" stroke-width="2"><rect x="2" y="7" width="20" height="12" rx="2"/><path d="M12 10l-2 3h4l-2 3"/></svg>
                        <span>Genset</span>
                    </button>
                </div>
            </div>

            {{-- Full-Width 2D / 3D Canvas Stage --}}
            <div class="lv-canvas-stage-wrap">
                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.65rem;">
                    <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                        <span id="lvDimBadge" class="eo-badge eo-badge-slate">50m × 40m (2.000 m&sup2;)</span>
                        <span id="lvCanvasHint" style="font-size:0.74rem; color:#64748b; font-weight:600;">Seret atau klik kanan elemen</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;" class="no-print">
                        <button type="button" id="lvUndoBtn" class="eo-btn-preset" onclick="undoLayoutAction()" title="Undo perubahan terakhir (Ctrl+Z)" style="display:inline-flex; align-items:center; gap:0.28rem;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 7v6h6"/><path d="M21 17a9 9 0 0 0-9-9 9 9 0 0 0-6 2.3L3 13"/></svg>
                            <span>Undo</span>
                        </button>
                        <button type="button" id="lvLockBtn" class="eo-btn-preset lv-lock-btn" onclick="toggleLvLock()" title="Kunci elemen agar tidak tergeser saat klik/lihat" style="display:inline-flex; align-items:center; gap:0.3rem;">
                            <svg id="lvLockSvg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>
                            <span id="lvLockTxt">Kunci Posisi</span>
                        </button>
                        <div class="eo-mode-switch" role="tablist" aria-label="Mode 2D atau 3D">
                            <button type="button" id="lvBtn2d" class="eo-mode-btn active" onclick="setLayoutMode('2d')">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                                <span>Mode 2D</span>
                            </button>
                            <button type="button" id="lvBtn3d" class="eo-mode-btn" onclick="setLayoutMode('3d')">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                                <span>Mode 3D</span>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- 3D Camera & POV Bar --}}
                <div id="lv3dPovBar" class="lv-3d-pov-bar no-print">
                    <div style="display:flex; align-items:center; gap:0.38rem; flex-wrap:wrap;">
                        <span class="eo-sub-label" style="margin:0;">Kamera:</span>
                        <button type="button" id="povBtnOrbit" class="eo-btn-preset active" onclick="set3dCamMode('orbit')">Orbit Bebas</button>
                        <button type="button" id="povBtnThird" class="eo-btn-preset" onclick="set3dCamMode('third')">Karakter (3rd)</button>
                        <button type="button" id="povBtnFirst" class="eo-btn-preset" onclick="set3dCamMode('first')">Mata POV (1st)</button>
                    </div>
                    <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                        <button type="button" id="lvEyeBtn" class="eo-btn-preset active" onclick="toggleLvLabels()" title="Tampilkan / Sembunyikan Shape & Label 3D" style="display:inline-flex; align-items:center; gap:0.3rem;">
                            <svg id="lvEyeSvg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            <span id="lvEyeTxt">Label Tampil</span>
                        </button>
                        <button type="button" id="lvHdBtn" class="eo-btn-preset" onclick="toggleLvHdMode()" title="Mode HD Ultra-Tajam (2x-3x Resolusi) vs Standar Ringan" style="display:inline-flex; align-items:center; gap:0.3rem;">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M7 10v4M11 10v4M7 12h4M14 10h2a2 2 0 0 1 0 4h-2v-4z"/></svg>
                            <span id="lvHdTxt">HD</span>
                        </button>
                        <span id="lvPovKeyHint" style="font-size:0.7rem; color:#64748b; font-weight:600;">Seret objek • Klik kanan opsi</span>
                    </div>
                </div>

                <div id="lvCanvas" class="lv-canvas" style="aspect-ratio: 50 / 40;"></div>
                <div id="lv3dStage" class="eo-3d-stage" style="display:none; height:540px;">
                    <div class="eo-3d-hud">
                        <span id="lv3dHudTip" class="eo-3d-tip">Seret objek • Klik kanan menu cepat • Putar kamera di lantai</span>
                        <div style="display:flex; gap:0.38rem; flex-wrap:wrap; pointer-events:auto;">
                            <button type="button" id="lvSitBtn" class="eo-3d-reset-btn" style="display:none; background:#1eb349; color:#fff; border-color:#16a34a;" onclick="toggleSitNearestChair()">Duduk Kursi (F)</button>
                            <button type="button" id="lvHudLockBtn" class="eo-3d-reset-btn lv-lock-btn" onclick="toggleLvLock()" title="Kunci elemen agar aman tidak tergeser" style="display:inline-flex; align-items:center; gap:0.25rem;">
                                <svg id="lvHudLockSvg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/></svg>
                                <span id="lvHudLockTxt">Kunci</span>
                            </button>
                            <button type="button" id="lvHudEyeBtn" class="eo-3d-reset-btn is-active-eye" onclick="toggleLvLabels()" title="Tampilkan / Sembunyikan Shape & Label" style="display:inline-flex; align-items:center; gap:0.28rem;">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                <span id="lvHudEyeTxt">Label</span>
                            </button>
                            <button type="button" id="lvHudHdBtn" class="eo-3d-reset-btn" onclick="toggleLvHdMode()" title="Mode HD Ultra-Tajam (2x-3x)" style="display:inline-flex; align-items:center; gap:0.25rem;">
                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                <span id="lvHudHdTxt">HD</span>
                            </button>
                            <button type="button" class="eo-3d-reset-btn" onclick="resetLayout3dCam()">Reset</button>
                            <button type="button" class="eo-3d-reset-btn eo-3d-fs-open" onclick="toggleLvFullscreen(true)">⛶ Layar Penuh</button>
                            <button type="button" class="eo-3d-fs-close" onclick="toggleLvFullscreen(false)">✕ Tutup (ESC)</button>
                        </div>
                    </div>
                    <div id="lvWalkPad" class="lv-walk-pad" aria-label="Kontrol Jalan Karakter">
                        <button type="button" class="lv-walk-btn" style="font-size:0.72rem;" onclick="triggerWalkJump()" title="Loncat (Spasi)">⤒</button>
                        <button type="button" class="lv-walk-btn" data-dir="fwd" title="Maju (W)">▲</button>
                        <button type="button" class="lv-walk-btn" style="font-size:0.72rem;" onclick="toggleSitNearestChair()" title="Duduk / Berdiri (F)">🪑</button>
                        <button type="button" class="lv-walk-btn" data-dir="left" title="Kiri (A)">◀</button>
                        <button type="button" class="lv-walk-btn" data-dir="back" title="Mundur (S)">▼</button>
                        <button type="button" class="lv-walk-btn" data-dir="right" title="Kanan (D)">▶</button>
                    </div>
                    <div id="lv3dGizmoWrap" class="lv-3d-gizmo-wrap" aria-label="Orientasi & Rotasi 3D">
                        <div id="lvGizmoActions" class="lv-gizmo-actions">
                            <span id="lvGizmoSelName" style="font-size:0.66rem; font-weight:800; color:#475569; max-width:90px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">Elemen</span>
                            <button type="button" class="lv-gizmo-mini-btn" onclick="rotateSelectedEl(-15)" title="Putar -15°">↺15°</button>
                            <button type="button" class="lv-gizmo-mini-btn" onclick="rotateSelectedEl(15)" title="Putar +15°">↻15°</button>
                            <button type="button" class="lv-gizmo-mini-btn" onclick="rotateSelectedEl(90)" title="Putar +90°">90°</button>
                        </div>
                        <div id="lv3dGizmoBall" class="lv-3d-gizmo-ball" title="Seret untuk putar pandangan • Klik X / Y / Z untuk snap sudut">
                            <canvas id="lv3dGizmo" width="192" height="192"></canvas>
                        </div>
                    </div>
                    <div id="lv3dLoading" class="eo-3d-loading" style="display:none;">Memuat Simulasi Venue 3D...</div>
                </div>
            </div>

            {{-- Bottom Docked Controls: Venue Size + Selected Element Inspector --}}
            <div class="lv-bottom-grid no-print">
                <div class="lv-inspector">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.45rem;">
                        <span class="eo-sub-label" style="margin:0;">Ukuran Venue (m)</span>
                        <span id="lvLockedBadge" class="eo-badge eo-badge-amber" style="display:none;">Tetap JX</span>
                    </div>
                    <div class="eo-grid-2">
                        <div>
                            <input type="number" id="lvRoomW" class="eo-input" min="6" max="200" step="1" value="50" onchange="updateRoomSize()">
                            <span style="font-size:0.68rem; color:#64748b;">Lebar X (m)</span>
                        </div>
                        <div>
                            <input type="number" id="lvRoomH" class="eo-input" min="6" max="200" step="1" value="40" onchange="updateRoomSize()">
                            <span style="font-size:0.68rem; color:#64748b;">Panjang Y (m)</span>
                        </div>
                    </div>
                </div>

                <div class="lv-inspector" id="lvInspector">
                    <p id="lvEmptyInspect" style="font-size:0.78rem; color:#64748b; margin:0.4rem 0;">Pilih atau klik kanan elemen pada denah untuk atur ukuran meter, jumlah kursi, rotasi, atau duplikat.</p>
                    <div id="lvInspectForm" style="display:none;">
                        <div class="lv-inspect-fields">
                            <div>
                                <label class="eo-sub-label" for="insLabel">Nama Elemen</label>
                                <input type="text" id="insLabel" class="eo-input" oninput="updateSelectedEl('label', this.value)">
                            </div>
                            <div>
                                <label class="eo-sub-label" for="insWm">Lebar (m)</label>
                                <input type="number" id="insWm" class="eo-input" min="0.5" max="200" step="0.5" oninput="updateSelectedEl('wm', this.value)">
                            </div>
                            <div>
                                <label class="eo-sub-label" for="insHm">Panjang (m)</label>
                                <input type="number" id="insHm" class="eo-input" min="0.5" max="200" step="0.5" oninput="updateSelectedEl('hm', this.value)">
                            </div>
                            <div>
                                <label class="eo-sub-label" for="insXm">X (m)</label>
                                <input type="number" id="insXm" class="eo-input" min="0" max="200" step="0.5" oninput="updateSelectedEl('xm', this.value)">
                            </div>
                            <div>
                                <label class="eo-sub-label" for="insYm">Y (m)</label>
                                <input type="number" id="insYm" class="eo-input" min="0" max="200" step="0.5" oninput="updateSelectedEl('ym', this.value)">
                            </div>
                            <div>
                                <label class="eo-sub-label" for="insRot">Rotasi (<span id="insRotVal">0°</span>)</label>
                                <input type="range" id="insRot" min="0" max="345" step="15" value="0" class="custom-range-slider" oninput="updateSelectedEl('rot', this.value)">
                            </div>
                        </div>

                        {{-- Dynamic Seat Quantity Row (For Kursi Futura) --}}
                        <div id="lvSeatConfig" style="display:none; margin-top:0.65rem; padding:0.6rem 0.75rem; background:#ffffff; border:1px solid #cbd5e1; border-radius:10px;">
                            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.6rem;">
                                <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                                    <span class="eo-sub-label" style="margin:0; color:#0f172a;">Grid Kursi Futura:</span>
                                    <span id="insSeatTotalBadge" class="eo-badge eo-badge-green">50 Kursi</span>
                                </div>
                                <div style="display:flex; align-items:center; gap:0.6rem; flex-wrap:wrap;">
                                    <label style="font-size:0.72rem; font-weight:700; color:#475569;">Lebar (Kursi):
                                        <input type="number" id="insSeatCols" class="eo-input" style="width:68px; display:inline-block; padding:0.32rem 0.45rem;" min="1" max="60" value="10" oninput="updateSeatGrid()">
                                    </label>
                                    <label style="font-size:0.72rem; font-weight:700; color:#475569;">Panjang (Baris):
                                        <input type="number" id="insSeatRows" class="eo-input" style="width:68px; display:inline-block; padding:0.32rem 0.45rem;" min="1" max="50" value="5" oninput="updateSeatGrid()">
                                    </label>
                                    <label style="display:inline-flex; align-items:center; gap:0.35rem; font-size:0.72rem; font-weight:700; color:#334155; cursor:pointer;">
                                        <input type="checkbox" id="insSeatAisle" checked onchange="updateSeatGrid()"> Lorong Tengah
                                    </label>
                                </div>
                            </div>
                        </div>

                        {{-- Dynamic Barricade Color Picker (Grey / Black) --}}
                        <div id="lvBarricadeConfig" style="display:none; margin-top:0.65rem; padding:0.6rem 0.75rem; background:#ffffff; border:1px solid #cbd5e1; border-radius:10px;">
                            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.6rem;">
                                <span class="eo-sub-label" style="margin:0; color:#0f172a;">Warna Barikade Mojo:</span>
                                <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                                    <button type="button" id="insBarGrey" class="eo-btn-preset" onclick="setBarricadeColor('grey')" style="display:inline-flex; align-items:center; gap:0.35rem;">
                                        <span style="width:12px; height:12px; border-radius:4px; background:#cbd5e1; border:1px solid #64748b; display:inline-block;"></span>
                                        <span>Abu-abu / Perak</span>
                                    </button>
                                    <button type="button" id="insBarBlack" class="eo-btn-preset" onclick="setBarricadeColor('black')" style="display:inline-flex; align-items:center; gap:0.35rem;">
                                        <span style="width:12px; height:12px; border-radius:4px; background:#18181b; border:1px solid #09090b; display:inline-block;"></span>
                                        <span>Hitam Matte</span>
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Dynamic Stage LED Videotron Custom Photo (Auto WebP) & Size --}}
                        <div id="lvStageLedConfig" style="display:none; margin-top:0.65rem; padding:0.65rem 0.8rem; background:#ffffff; border:1px solid #cbd5e1; border-radius:10px;">
                            <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:0.6rem; margin-bottom:0.5rem;">
                                <div style="display:flex; align-items:center; gap:0.45rem; flex-wrap:wrap;">
                                    <span class="eo-sub-label" style="margin:0; color:#0f172a;">LED Videotron Panggung:</span>
                                    <span id="insLedWebpBadge" class="eo-badge eo-badge-slate">Default EQ</span>
                                </div>
                                <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                                    <input type="file" id="insLedFile" accept="image/*" style="display:none;" onchange="handleLedPhotoUpload(this)">
                                    <button type="button" id="insLedUploadBtn" class="eo-btn-preset active" onclick="triggerLedUpload()" style="display:inline-flex; align-items:center; gap:0.3rem;">
                                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                                        <span>Upload Foto (Auto WebP)</span>
                                    </button>
                                    <button type="button" id="insLedResetBtn" class="eo-btn-preset" onclick="clearStageLedPhoto()" style="display:none;">Reset Default</button>
                                </div>
                            </div>
                            <div style="display:flex; flex-wrap:wrap; align-items:center; gap:0.7rem;">
                                <img id="insLedPreviewImg" src="" alt="Preview LED WebP" style="display:none; width:64px; height:36px; object-fit:cover; border-radius:6px; border:1px solid #cbd5e1;">
                                <label style="font-size:0.72rem; font-weight:700; color:#475569; display:inline-flex; align-items:center; gap:0.35rem;">Lebar LED (<span id="insLedScaleVal">58%</span>):
                                    <input type="range" id="insLedScale" min="35" max="88" step="2" value="58" class="custom-range-slider" style="width:95px;" oninput="updateStageLedOpts('ledScale', this.value)">
                                </label>
                                <label style="font-size:0.72rem; font-weight:700; color:#475569; display:inline-flex; align-items:center; gap:0.35rem;">Tinggi LED (<span id="insLedHVal">62%</span>):
                                    <input type="range" id="insLedHScale" min="35" max="85" step="2" value="62" class="custom-range-slider" style="width:95px;" oninput="updateStageLedOpts('ledHScale', this.value)">
                                </label>
                                <label style="display:inline-flex; align-items:center; gap:0.32rem; font-size:0.72rem; font-weight:700; color:#334155; cursor:pointer;">
                                    <input type="checkbox" id="insLedOnImag" checked onchange="updateStageLedOpts('ledOnImag', this.checked)"> Tampilkan di IMAG Samping
                                </label>
                            </div>
                        </div>

                        <div id="lvInspectActions" style="display:flex; gap:0.4rem; flex-wrap:wrap; margin-top:0.6rem;">
                            <button type="button" class="eo-btn-secondary" style="font-size:0.72rem; padding:0.38rem 0.75rem;" onclick="rotateSelectedEl(-45)">↺ -45°</button>
                            <button type="button" class="eo-btn-secondary" style="font-size:0.72rem; padding:0.38rem 0.75rem;" onclick="rotateSelectedEl(45)">↻ +45°</button>
                            <button type="button" class="eo-btn-secondary" style="font-size:0.72rem; padding:0.38rem 0.75rem;" onclick="duplicateSelectedEl()">Duplikat</button>
                            <button type="button" class="eo-btn-danger" style="font-size:0.72rem; padding:0.38rem 0.75rem;" onclick="deleteSelectedEl()">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Context Menu (2D & 3D) --}}
    <div id="lvContextMenu" class="lv-ctx-menu no-print" role="menu">
        <div class="lv-ctx-head">
            <div class="lv-ctx-title" id="lvCtxTitle">Elemen Venue</div>
            <div class="lv-ctx-sub" id="lvCtxSub">0×0m</div>
        </div>
        <button type="button" class="lv-ctx-btn" onclick="ctxFocusEdit()"><span>Edit Nama &amp; Ukuran</span><span>✎</span></button>
        <button type="button" id="lvCtxSitBtn" class="lv-ctx-btn" style="display:none;" onclick="ctxSitInBlock()"><span>Duduk &amp; Cek POV Kursi</span><span>🪑</span></button>
        <button type="button" id="lvCtxLedBtn" class="lv-ctx-btn" style="display:none;" onclick="ctxUploadStageLed()"><span>Upload Foto LED</span><span>🖼</span></button>
        <button type="button" id="lvCtxBarColorBtn" class="lv-ctx-btn" style="display:none;" onclick="ctxToggleBarColor()"><span>Ganti Warna (Abu / Hitam)</span><span>◐</span></button>
        <button type="button" class="lv-ctx-btn" onclick="ctxRotate(45)"><span>Putar +45°</span><span>↻</span></button>
        <button type="button" class="lv-ctx-btn" onclick="ctxRotate(90)"><span>Putar +90°</span><span>⟳</span></button>
        <button type="button" class="lv-ctx-btn" onclick="ctxCopy()"><span>Salin (Ctrl+C)</span><span>⎘</span></button>
        <button type="button" class="lv-ctx-btn" onclick="ctxDuplicate()"><span>Duplikat</span><span>⧉</span></button>
        <button type="button" class="lv-ctx-btn danger" onclick="ctxDelete()"><span>Hapus</span><span>✕</span></button>
    </div>

    @include('tools.partials._eo_tools_cta')

    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Panduan Cepat Layout Venue &amp; Street View</h2>
            <p class="section-subtitle">Pilih venue, atur jumlah kursi Futura maupun fasilitas acara, lalu uji pandangan langsung</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg></div>
                    <h3 class="step-title">Pilih Venue atau Ukuran Bebas</h3>
                    <p class="step-desc">Pilih <strong>Layout Custom</strong> atau <strong>Jatim Expo Surabaya</strong> (Lantai 1 Hall A·B·C &amp; Lantai 2 Mezzanine) lewat menu Venue.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M7 4v9h10V4"/><path d="M5 13h14v4H5z"/></svg></div>
                    <h3 class="step-title">Atur Kursi &amp; Elemen Venue</h3>
                    <p class="step-desc">Tambahkan kursi Futura otomatis sesuai baris × kolom, tenda sarnafil putih, panggung rigging, FOH, mushola, PMI, hingga damkar.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></div>
                    <h3 class="step-title">Street View &amp; Duduk di Kursi</h3>
                    <p class="step-desc">Aktifkan <strong>Mata POV</strong> &amp; <strong>Layar Penuh</strong>, jalan dengan WASD/D-Pad, tekan <strong>Spasi</strong> untuk loncat, atau klik kursi untuk duduk.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
const LV_STORAGE_KEY = 'buyle_eo_layout_v4';

const LV_TYPES = {
    stage:          { label: 'Panggung Rigging',     wm: 14, hm: 8,   bg: '#18181b', color: '#ffffff', ledScale: 58, ledHScale: 62, ledOnImag: true },
    foh:            { label: 'FOH Audio/Light',      wm: 6,  hm: 4,   bg: '#475569', color: '#ffffff' },
    backstage:      { label: 'Tenda Backstage',      wm: 12, hm: 5,   bg: '#f1f5f9', color: '#0f172a' },
    greenroom:      { label: 'Green Room / Artis',   wm: 8,  hm: 4.5, bg: '#f3e8ff', color: '#6b21a8' },
    area_vip:       { label: 'Area VIP Lounge',      wm: 10, hm: 6,   bg: '#fef3c7', color: '#92400e' },
    tenda:          { label: 'Tenda Sarnafil',       wm: 5,  hm: 5,   bg: '#ffffff', color: '#0f172a' },
    standing:       { label: 'Area Festival',        wm: 26, hm: 15,  bg: '#dcfce7', color: '#166534' },
    seat:           { label: 'Blok Kursi VIP',       wm: 7.5,hm: 5.2, bg: '#dbeafe', color: '#1e40af', seatCols: 10, seatRows: 5, seatAisle: true },
    difabel:        { label: 'Area Difabel',         wm: 6,  hm: 4,   bg: '#e0f2fe', color: '#0369a1' },
    booth:          { label: 'Booth Sponsor',        wm: 4,  hm: 3,   bg: '#fef3c7', color: '#92400e' },
    foodcourt:      { label: 'Food Court / F&B',     wm: 12, hm: 5,   bg: '#ffedd5', color: '#c2410c' },
    merch:          { label: 'Booth Merchandise',    wm: 6,  hm: 4,   bg: '#ede9fe', color: '#5b21b6' },
    loket:          { label: 'Loket Tiket',          wm: 8,  hm: 3.5, bg: '#ccfbf1', color: '#0f766e' },
    gate:           { label: 'Gate Masuk QR',        wm: 10, hm: 3,   bg: '#1eb349', color: '#ffffff' },
    gate_vip:       { label: 'Gate VIP / Artis',     wm: 8,  hm: 3,   bg: '#d97706', color: '#ffffff' },
    parkir:         { label: 'Area Parkir',          wm: 16, hm: 10,  bg: '#e2e8f0', color: '#334155' },
    titik_kumpul:   { label: 'Titik Kumpul Evakuasi',wm: 8,  hm: 8,   bg: '#bbf7d0', color: '#14532d' },
    jalur_evakuasi: { label: 'Jalur Evakuasi',       wm: 12, hm: 3,   bg: '#22c55e', color: '#ffffff' },
    posko:          { label: 'Posko Panitia',        wm: 8,  hm: 4.5, bg: '#dbeafe', color: '#1e3a8a' },
    keamanan:       { label: 'Pos Keamanan',         wm: 5,  hm: 4,   bg: '#cbd5e1', color: '#0f172a' },
    informasi:      { label: 'Pos Informasi',        wm: 5,  hm: 4,   bg: '#dbeafe', color: '#1d4ed8' },
    mushola:        { label: 'Mushola',              wm: 6,  hm: 5,   bg: '#d1fae5', color: '#065f46' },
    pmi:            { label: 'Pos PMI / Medis',      wm: 5,  hm: 5,   bg: '#fee2e2', color: '#991b1b' },
    damkar:         { label: 'Unit Damkar',          wm: 8,  hm: 3.5, bg: '#dc2626', color: '#ffffff' },
    toilet:         { label: 'Toilet Portabel',      wm: 6,  hm: 2.5, bg: '#e0f2fe', color: '#0369a1' },
    barikade:       { label: 'Barikade Mojo',        wm: 14, hm: 1.2, bg: '#18181b', color: '#ffffff', colorVariant: 'black' },
    atm:            { label: 'ATM Center',           wm: 5,  hm: 3,   bg: '#e0f2fe', color: '#075985' },
    charging:       { label: 'Charging Station',     wm: 4,  hm: 3,   bg: '#dcfce7', color: '#15803d' },
    smoking:        { label: 'Smoking Area',         wm: 5,  hm: 4,   bg: '#f1f5f9', color: '#475569' },
    genset:         { label: 'Area Genset',          wm: 6,  hm: 3.5, bg: '#fef08a', color: '#854d0e' },
    exit:           { label: 'Pintu Darurat',        wm: 5,  hm: 2,   bg: '#ffedd5', color: '#c2410c' }
};

const JX_DEFAULT_FLOORS = {
    1: [
        { id: 101, type: 'standing', label: 'Area Festival Hall B', xm: 12, ym: 48, wm: 26, hm: 32, rot: 0 },
        { id: 102, type: 'barikade', label: 'Barikade Stage',       xm: 9.5,ym: 47, wm: 1,  hm: 34, rot: 0 },
        { id: 103, type: 'foh',      label: 'FOH Mixer Hall B',     xm: 38.5,ym: 60,wm: 5,  hm: 8,  rot: 90 },
        { id: 104, type: 'seat',     label: 'Kursi VIP Hall A',     xm: 16, ym: 92, wm: 8.5,hm: 6,  rot: 180, seatCols: 10, seatRows: 6, seatAisle: true },
        { id: 105, type: 'booth',    label: 'Booth Hall C 1',       xm: 12, ym: 16, wm: 6,  hm: 6,  rot: 0 },
        { id: 106, type: 'booth',    label: 'Booth Hall C 2',       xm: 24, ym: 16, wm: 6,  hm: 6,  rot: 0 },
        { id: 108, type: 'gate',     label: 'Gate Lobby Utama',     xm: 45.5,ym: 54,wm: 3,  hm: 20, rot: 90 },
        { id: 109, type: 'pmi',      label: 'Pos PMI Hall B',       xm: 40, ym: 86, wm: 4.5,hm: 4.5,rot: 0 }
    ],
    2: [
        { id: 201, type: 'booth',   label: 'VIP Lounge Lantai 2', xm: 14, ym: 4,  wm: 14, hm: 5, rot: 0 },
        { id: 202, type: 'tenda',   label: 'Meja Press / Media',  xm: 46, ym: 56, wm: 4,  hm: 6, rot: 0 },
        { id: 203, type: 'mushola', label: 'Mushola Lantai 2',    xm: 48, ym: 4,  wm: 5,  hm: 5, rot: 0 }
    ]
};

const LV_PRESETS = {
    jx_expo: {
        venue: 'jx_expo', floor: 1, roomW: 56, roomH: 128,
        jxFloors: JSON.parse(JSON.stringify(JX_DEFAULT_FLOORS)),
        items: JSON.parse(JSON.stringify(JX_DEFAULT_FLOORS[1]))
    },
    konser: {
        venue: 'custom', floor: 1, roomW: 50, roomH: 40,
        items: [
            { id: 1,  type: 'backstage', label: 'Tenda Backstage',      xm: 16, ym: 1.5, wm: 18, hm: 5,   rot: 0 },
            { id: 2,  type: 'stage',     label: 'Panggung Rigging',     xm: 18, ym: 7,   wm: 14, hm: 8,   rot: 0 },
            { id: 3,  type: 'barikade',  label: 'Barikade Stage',       xm: 16, ym: 15.5,wm: 18, hm: 1,   rot: 0 },
            { id: 4,  type: 'seat',      label: 'VIP Kursi Futura',     xm: 21, ym: 17.5,wm: 8,  hm: 5.5, rot: 0, seatCols: 10, seatRows: 5, seatAisle: true },
            { id: 5,  type: 'standing',  label: 'Area Festival',        xm: 11, ym: 24,  wm: 28, hm: 8,   rot: 0 },
            { id: 6,  type: 'foh',       label: 'FOH Mixer',            xm: 22, ym: 32.5,wm: 6,  hm: 3.5, rot: 0 },
            { id: 7,  type: 'tenda',     label: 'Tenda Ticketing',      xm: 3,  ym: 32,  wm: 5,  hm: 5,   rot: 0 },
            { id: 8,  type: 'tenda',     label: 'Tenda Sponsor',        xm: 42, ym: 32,  wm: 5,  hm: 5,   rot: 0 },
            { id: 9,  type: 'booth',     label: 'Booth UMKM 1',         xm: 2,  ym: 18,  wm: 4,  hm: 4,   rot: 0 },
            { id: 10, type: 'mushola',   label: 'Mushola',              xm: 42, ym: 16,  wm: 6,  hm: 5,   rot: 0 },
            { id: 11, type: 'toilet',    label: 'Toilet Portabel',      xm: 42, ym: 22.5,wm: 6,  hm: 3,   rot: 0 },
            { id: 12, type: 'pmi',       label: 'Pos PMI',              xm: 2,  ym: 7,   wm: 5,  hm: 5,   rot: 0 },
            { id: 13, type: 'damkar',    label: 'Unit Damkar',          xm: 40, ym: 7,   wm: 8,  hm: 3.5, rot: 0 },
            { id: 14, type: 'exit',      label: 'Pintu Exit',           xm: 2,  ym: 2,   wm: 5,  hm: 2,   rot: 0 },
            { id: 15, type: 'gate',      label: 'Gate Check-In QR',     xm: 19, ym: 36.5,wm: 12, hm: 3,   rot: 0 }
        ]
    },
    seminar: {
        venue: 'custom', floor: 1, roomW: 26, roomH: 22,
        items: [
            { id: 1, type: 'stage', label: 'Panggung Seminar', xm: 7,  ym: 1.5, wm: 12, hm: 4,   rot: 0 },
            { id: 2, type: 'seat',  label: 'Kursi Peserta A',  xm: 3,  ym: 7,   wm: 8,  hm: 6,   rot: 0, seatCols: 10, seatRows: 6, seatAisle: false },
            { id: 3, type: 'seat',  label: 'Kursi Peserta B',  xm: 15, ym: 7,   wm: 8,  hm: 6,   rot: 0, seatCols: 10, seatRows: 6, seatAisle: false },
            { id: 4, type: 'booth', label: 'Registrasi',       xm: 3,  ym: 17,  wm: 6,  hm: 2.5, rot: 0 },
            { id: 5, type: 'gate',  label: 'Gate QR',          xm: 13, ym: 17,  wm: 8,  hm: 2.5, rot: 0 }
        ]
    },
    expo: {
        venue: 'custom', floor: 1, roomW: 40, roomH: 28,
        items: [
            { id: 1, type: 'stage', label: 'Mini Stage Expo', xm: 14, ym: 1.5, wm: 12, hm: 4.5, rot: 0 },
            { id: 2, type: 'tenda', label: 'Sarnafil Info',   xm: 3,  ym: 2,   wm: 5,  hm: 5,   rot: 0 },
            { id: 3, type: 'booth', label: 'Booth A1',        xm: 3,  ym: 10,  wm: 4,  hm: 4,   rot: 0 },
            { id: 4, type: 'booth', label: 'Booth A2',        xm: 3,  ym: 16,  wm: 4,  hm: 4,   rot: 0 },
            { id: 5, type: 'booth', label: 'Booth B1',        xm: 18, ym: 11,  wm: 4,  hm: 4,   rot: 0 },
            { id: 6, type: 'booth', label: 'Booth B2',        xm: 18, ym: 17,  wm: 4,  hm: 4,   rot: 0 },
            { id: 7, type: 'booth', label: 'Booth C1',        xm: 33, ym: 10,  wm: 4,  hm: 4,   rot: 0 },
            { id: 8, type: 'booth', label: 'Booth C2',        xm: 33, ym: 16,  wm: 4,  hm: 4,   rot: 0 },
            { id: 9, type: 'pmi',   label: 'Pos P3K',         xm: 32, ym: 2,   wm: 5,  hm: 5,   rot: 0 },
            { id: 10,type: 'gate',  label: 'Gate Expo QR',    xm: 13, ym: 23.5,wm: 14, hm: 3,   rot: 0 }
        ]
    }
};

let lvState = loadLvState();
let selectedId = null;
let lvCurrentMode = '2d';
let lv3dStage = null;
let lv3dMeshes = [];
let lv3dGroupMap = {};
let lv3dChairs = []; // Interactive chairs list for sitting
let lvShow3dLabels = true;
let lvHdMode = (typeof localStorage !== 'undefined' && localStorage.getItem('buyle_eo_layout_hd') === '1');
let lvCanvasLocked = (typeof localStorage !== 'undefined' && localStorage.getItem('buyle_eo_layout_locked') === '1');
let lvUndoStack = [];
let lvClipboardItem = null;
const lvBarricadeTexCache = {};
let lvStageLedTexCache = null;
const lvStageCustomTexCache = {};
let lvFohConsoleTexCache = null;
const lvFacilityTexCache = {};

function filterPaletteCat(cat, btnEl) {
    document.querySelectorAll('.lv-pal-tab').forEach(b => b.classList.remove('active'));
    if (btnEl) btnEl.classList.add('active');
    document.querySelectorAll('#lvPaletteStrip .lv-add-btn').forEach(btn => {
        const show = (cat === 'all' || btn.dataset.cat === cat);
        btn.classList.toggle('lv-pal-hidden', !show);
    });
}

// Street-View / Avatar Walk + Jump + Sitting State
let lv3dCamMode = 'orbit'; // 'orbit' | 'third' | 'first'
let lvAvatar = null;
let lvWalk = { x: 0, z: 10, yOffset: 0, vy: 0, yaw: 0, pitch: -0.06, phase: 0, sitting: false };
const lvKeys = { fwd: false, back: false, left: false, right: false, shift: false };
let lvWalkAnimId = null;

function loadLvState() {
    try {
        const s = localStorage.getItem(LV_STORAGE_KEY);
        if (s) {
            const p = JSON.parse(s);
            if (p && p.roomW && Array.isArray(p.items)) return p;
        }
    } catch (e) {}
    return JSON.parse(JSON.stringify(LV_PRESETS.konser));
}

function saveLvState() {
    if (lvState.venue === 'jx_expo') {
        lvState.jxFloors = lvState.jxFloors || JSON.parse(JSON.stringify(JX_DEFAULT_FLOORS));
        lvState.jxFloors[lvState.floor || 1] = lvState.items;
    }
    try { localStorage.setItem(LV_STORAGE_KEY, JSON.stringify(lvState)); } catch (e) {}
}

function onVenueChange(val) {
    pushLvHistory();
    if (val === 'jx_expo') {
        loadLayoutPreset('jx_expo', true);
    } else {
        loadLayoutPreset('konser', true);
    }
}

function loadLayoutPreset(key, skipHistory) {
    if (!skipHistory) pushLvHistory();
    lvState = JSON.parse(JSON.stringify(LV_PRESETS[key] || LV_PRESETS.konser));
    selectedId = null;
    syncLvInputs();
    renderLayoutCanvas();
    if (lvCurrentMode === '3d') resetLayout3dCam();
    if (window.eoShowToast) window.eoShowToast(key === 'jx_expo' ? 'Blueprint Jatim Expo dimuat' : 'Preset dimuat');
}

function switchJxFloor(floorNum) {
    if (lvState.venue !== 'jx_expo') return;
    lvState.jxFloors = lvState.jxFloors || JSON.parse(JSON.stringify(JX_DEFAULT_FLOORS));
    lvState.jxFloors[lvState.floor || 1] = lvState.items;
    lvState.floor = floorNum;
    lvState.items = lvState.jxFloors[floorNum] || [];
    selectedId = null;
    syncLvInputs();
    renderLayoutCanvas();
    if (lvCurrentMode === '3d') {
        if (lv3dCamMode === 'orbit') resetLayout3dCam();
        else set3dCamMode(lv3dCamMode);
    }
    if (window.eoShowToast) window.eoShowToast('Lantai ' + floorNum + ' aktif');
}

function clearLayoutItems() {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    pushLvHistory();
    lvState.items = [];
    selectedId = null;
    renderLayoutCanvas();
}

function syncLvInputs() {
    const isJx = lvState.venue === 'jx_expo';
    document.getElementById('lvVenueSelect').value = isJx ? 'jx_expo' : 'custom';

    const rwInput = document.getElementById('lvRoomW');
    const rhInput = document.getElementById('lvRoomH');
    rwInput.value = lvState.roomW;
    rhInput.value = lvState.roomH;
    rwInput.disabled = isJx;
    rhInput.disabled = isJx;

    document.getElementById('lvLockedBadge').style.display = isJx ? 'inline-flex' : 'none';
    document.getElementById('lvFloorTabs').classList.toggle('show', isJx);
    if (isJx) {
        document.getElementById('btnFloor1').classList.toggle('active', (lvState.floor || 1) === 1);
        document.getElementById('btnFloor2').classList.toggle('active', (lvState.floor || 1) === 2);
    }

    const canvas = document.getElementById('lvCanvas');
    canvas.style.aspectRatio = lvState.roomW + ' / ' + lvState.roomH;
    canvas.style.maxWidth = isJx ? '560px' : '100%';

    const floorSuffix = isJx ? ` • Lantai ${lvState.floor || 1}` : '';
    document.getElementById('lvDimBadge').textContent = `${lvState.roomW}m × ${lvState.roomH}m (${(lvState.roomW * lvState.roomH).toLocaleString('id-ID')} m²)${floorSuffix}`;
}

function updateRoomSize() {
    if (lvCanvasLocked) { warnLvLocked(); syncLvInputs(); return; }
    if (lvState.venue === 'jx_expo') return;
    pushLvHistory();
    lvState.roomW = Math.max(6, Math.min(200, Number(document.getElementById('lvRoomW').value) || 50));
    lvState.roomH = Math.max(6, Math.min(200, Number(document.getElementById('lvRoomH').value) || 40));
    lvState.items.forEach(item => {
        item.wm = Math.min(item.wm, lvState.roomW);
        item.hm = Math.min(item.hm, lvState.roomH);
        item.xm = Math.max(0, Math.min(lvState.roomW - item.wm, item.xm));
        item.ym = Math.max(0, Math.min(lvState.roomH - item.hm, item.ym));
    });
    syncLvInputs();
    renderLayoutCanvas();
}

function addLayoutEl(typeKey) {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const t = LV_TYPES[typeKey];
    if (!t) return;
    pushLvHistory();
    const wm = Math.min(t.wm, lvState.roomW);
    const hm = Math.min(t.hm, lvState.roomH);
    const id = Date.now() + Math.floor(Math.random() * 100);
    const newItem = {
        id: id, type: typeKey, label: t.label,
        xm: Math.max(0, Number(((lvState.roomW - wm) / 2).toFixed(1))),
        ym: Math.max(0, Number(((lvState.roomH - hm) / 2).toFixed(1))),
        wm: wm, hm: hm, rot: 0
    };
    if (typeKey === 'seat') {
        newItem.seatCols = t.seatCols || 10;
        newItem.seatRows = t.seatRows || 5;
        newItem.seatAisle = true;
    } else if (typeKey === 'barikade') {
        newItem.colorVariant = t.colorVariant || 'black';
    } else if (typeKey === 'stage') {
        newItem.ledScale = t.ledScale || 58;
        newItem.ledHScale = t.ledHScale || 62;
        newItem.ledOnImag = true;
    }
    lvState.items.push(newItem);
    selectedId = id;
    renderLayoutCanvas();
}

function renderInspector() {
    const item = lvState.items.find(el => el.id === selectedId);
    const emptyMsg = document.getElementById('lvEmptyInspect');
    const form = document.getElementById('lvInspectForm');
    syncGizmoActions();
    if (!item) {
        emptyMsg.style.display = 'block';
        form.style.display = 'none';
        return;
    }
    emptyMsg.style.display = 'none';
    form.style.display = 'block';
    document.getElementById('insLabel').value = item.label;
    document.getElementById('insWm').value = Number(item.wm).toFixed(1).replace(/\.0$/, '');
    document.getElementById('insHm').value = Number(item.hm).toFixed(1).replace(/\.0$/, '');
    document.getElementById('insXm').value = Number(item.xm).toFixed(1).replace(/\.0$/, '');
    document.getElementById('insYm').value = Number(item.ym).toFixed(1).replace(/\.0$/, '');
    document.getElementById('insRot').value = Number(item.rot || 0);
    document.getElementById('insRotVal').textContent = (Number(item.rot || 0)) + '°';

    const seatCfg = document.getElementById('lvSeatConfig');
    if (item.type === 'seat') {
        seatCfg.style.display = 'block';
        const cols = item.seatCols || Math.max(1, Math.floor(item.wm / 0.72));
        const rows = item.seatRows || Math.max(1, Math.floor(item.hm / 0.95));
        item.seatCols = cols;
        item.seatRows = rows;
        if (item.seatAisle === undefined) item.seatAisle = true;
        document.getElementById('insSeatCols').value = cols;
        document.getElementById('insSeatRows').value = rows;
        document.getElementById('insSeatAisle').checked = !!item.seatAisle;
        document.getElementById('insSeatTotalBadge').textContent = (cols * rows) + ' Kursi';
    } else {
        seatCfg.style.display = 'none';
    }

    const barCfg = document.getElementById('lvBarricadeConfig');
    if (barCfg) {
        if (item.type === 'barikade') {
            barCfg.style.display = 'block';
            const v = item.colorVariant || 'black';
            document.getElementById('insBarGrey').classList.toggle('active', v === 'grey');
            document.getElementById('insBarBlack').classList.toggle('active', v === 'black');
        } else {
            barCfg.style.display = 'none';
        }
    }

    const ledCfg = document.getElementById('lvStageLedConfig');
    if (ledCfg) {
        if (item.type === 'stage') {
            ledCfg.style.display = 'block';
            const hasPhoto = !!item.ledPhoto;
            const prevImg = document.getElementById('insLedPreviewImg');
            const badge = document.getElementById('insLedWebpBadge');
            const rst = document.getElementById('insLedResetBtn');
            if (prevImg) { prevImg.style.display = hasPhoto ? 'block' : 'none'; if (hasPhoto) prevImg.src = item.ledPhoto; }
            if (badge) { badge.textContent = hasPhoto ? 'Custom WebP Aktif' : 'Default EQ'; badge.className = 'eo-badge ' + (hasPhoto ? 'eo-badge-green' : 'eo-badge-slate'); }
            if (rst) rst.style.display = hasPhoto ? 'inline-block' : 'none';
            const sc = Number(item.ledScale || 58), hs = Number(item.ledHScale || 62);
            document.getElementById('insLedScale').value = sc;
            document.getElementById('insLedScaleVal').textContent = sc + '%';
            document.getElementById('insLedHScale').value = hs;
            document.getElementById('insLedHVal').textContent = hs + '%';
            document.getElementById('insLedOnImag').checked = (item.ledOnImag !== false);
        } else {
            ledCfg.style.display = 'none';
        }
    }
}

function triggerLedUpload() {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const inp = document.getElementById('insLedFile');
    if (inp) { inp.value = ''; inp.click(); }
}

function handleLedPhotoUpload(input) {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const file = input && input.files && input.files[0];
    const item = lvState.items.find(el => el.id === selectedId && el.type === 'stage');
    if (!file || !item) return;

    const reader = new FileReader();
    reader.onload = function (ev) {
        const img = new Image();
        img.onload = function () {
            const maxW = 1024, maxH = 576;
            let tw = img.width, th = img.height;
            const ratio = Math.min(maxW / tw, maxH / th, 1);
            tw = Math.max(64, Math.round(tw * ratio));
            th = Math.max(64, Math.round(th * ratio));

            const c = document.createElement('canvas');
            c.width = tw; c.height = th;
            const ctx = c.getContext('2d');
            ctx.imageSmoothingEnabled = true;
            ctx.imageSmoothingQuality = 'high';
            ctx.drawImage(img, 0, 0, tw, th);

            let webpUrl = c.toDataURL('image/webp', 0.84);
            if (!webpUrl || webpUrl.indexOf('data:image/webp') !== 0) {
                webpUrl = c.toDataURL('image/jpeg', 0.82);
            }
            pushLvHistory();
            item.ledPhoto = webpUrl;
            renderInspector();
            renderLayoutCanvas(false);
            if (window.eoShowToast) window.eoShowToast('Foto LED dikonversi ke WebP & diterapkan');
        };
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
}

function clearStageLedPhoto() {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const item = lvState.items.find(el => el.id === selectedId && el.type === 'stage');
    if (!item) return;
    pushLvHistory();
    delete item.ledPhoto;
    renderInspector();
    renderLayoutCanvas(false);
    if (window.eoShowToast) window.eoShowToast('Layar LED kembali ke animasi default');
}

function updateStageLedOpts(key, val) {
    if (lvCanvasLocked) { warnLvLocked(); renderInspector(); return; }
    const item = lvState.items.find(el => el.id === selectedId && el.type === 'stage');
    if (!item) return;
    const now = Date.now();
    if (now - lastEditHistTs > 600) { pushLvHistory(); lastEditHistTs = now; }
    if (key === 'ledScale') {
        item.ledScale = Number(val) || 58;
        document.getElementById('insLedScaleVal').textContent = item.ledScale + '%';
    } else if (key === 'ledHScale') {
        item.ledHScale = Number(val) || 62;
        document.getElementById('insLedHVal').textContent = item.ledHScale + '%';
    } else if (key === 'ledOnImag') {
        item.ledOnImag = !!val;
    }
    renderLayoutCanvas(false);
}

function setBarricadeColor(variant) {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const item = lvState.items.find(el => el.id === selectedId && el.type === 'barikade');
    if (!item) return;
    pushLvHistory();
    item.colorVariant = (variant === 'grey') ? 'grey' : 'black';
    document.getElementById('insBarGrey').classList.toggle('active', item.colorVariant === 'grey');
    document.getElementById('insBarBlack').classList.toggle('active', item.colorVariant === 'black');
    renderLayoutCanvas(false);
}

function updateSeatGrid() {
    if (lvCanvasLocked) { warnLvLocked(); renderInspector(); return; }
    const item = lvState.items.find(el => el.id === selectedId && el.type === 'seat');
    if (!item) return;
    pushLvHistory();
    const cols = Math.max(1, Math.min(60, parseInt(document.getElementById('insSeatCols').value, 10) || 1));
    const rows = Math.max(1, Math.min(50, parseInt(document.getElementById('insSeatRows').value, 10) || 1));
    const aisle = !!document.getElementById('insSeatAisle').checked;
    item.seatCols = cols;
    item.seatRows = rows;
    item.seatAisle = aisle;

    // Auto-resize physical meter footprint so cols x rows fit cleanly!
    const aisleGap = (aisle && cols >= 2) ? 0.9 : 0.4;
    item.wm = Math.min(lvState.roomW, Number((cols * 0.68 + aisleGap).toFixed(1)));
    item.hm = Math.min(lvState.roomH, Number((rows * 0.92 + 0.45).toFixed(1)));
    item.xm = Math.max(0, Math.min(lvState.roomW - item.wm, item.xm));
    item.ym = Math.max(0, Math.min(lvState.roomH - item.hm, item.ym));

    document.getElementById('insSeatTotalBadge').textContent = (cols * rows) + ' Kursi';
    document.getElementById('insWm').value = item.wm;
    document.getElementById('insHm').value = item.hm;
    renderLayoutCanvas(false);
}

let lastEditHistTs = 0;
function updateSelectedEl(field, val) {
    if (lvCanvasLocked) { warnLvLocked(); renderInspector(); return; }
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    const now = Date.now();
    if (now - lastEditHistTs > 600) { pushLvHistory(); lastEditHistTs = now; }
    if (field === 'label') {
        item.label = val;
    } else if (field === 'wm') {
        item.wm = Math.max(0.5, Math.min(lvState.roomW, Number(val) || 1));
        item.xm = Math.min(item.xm, lvState.roomW - item.wm);
    } else if (field === 'hm') {
        item.hm = Math.max(0.5, Math.min(lvState.roomH, Number(val) || 1));
        item.ym = Math.min(item.ym, lvState.roomH - item.hm);
    } else if (field === 'xm') {
        item.xm = Math.max(0, Math.min(lvState.roomW - item.wm, Number(val) || 0));
    } else if (field === 'ym') {
        item.ym = Math.max(0, Math.min(lvState.roomH - item.hm, Number(val) || 0));
    } else if (field === 'rot') {
        item.rot = ((Number(val) || 0) % 360 + 360) % 360;
        document.getElementById('insRotVal').textContent = item.rot + '°';
        if (lvCurrentMode === '3d' && lv3dGroupMap[item.id]) {
            lv3dGroupMap[item.id].rotation.y = -(item.rot * Math.PI / 180);
            renderLayoutCanvasDomOnly();
            saveLvState();
            return;
        }
    }
    renderLayoutCanvas(false);
}

function rotateSelectedEl(deltaDeg = 90) {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    pushLvHistory();
    item.rot = (((Number(item.rot || 0) + deltaDeg) % 360) + 360) % 360;
    renderLayoutCanvas();
}

function duplicateSelectedEl() {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    pushLvHistory();
    const copy = Object.assign({}, item, {
        id: Date.now() + Math.floor(Math.random() * 100),
        xm: Math.min(lvState.roomW - item.wm, item.xm + 2),
        ym: Math.min(lvState.roomH - item.hm, item.ym + 2)
    });
    lvState.items.push(copy);
    selectedId = copy.id;
    renderLayoutCanvas();
}

function deleteSelectedEl() {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    if (!lvState.items.some(el => el.id === selectedId)) return;
    pushLvHistory();
    lvState.items = lvState.items.filter(el => el.id !== selectedId);
    selectedId = null;
    renderLayoutCanvas();
}

// Undo Stack, Clipboard (Ctrl+C / Ctrl+V / Ctrl+X / Ctrl+Z) & Padlock Guard
function pushLvHistory() {
    try {
        const snap = JSON.stringify({
            venue: lvState.venue,
            floor: lvState.floor || 1,
            roomW: lvState.roomW,
            roomH: lvState.roomH,
            items: lvState.items,
            jxFloors: lvState.jxFloors || null
        });
        if (lvUndoStack.length && lvUndoStack[lvUndoStack.length - 1] === snap) return;
        lvUndoStack.push(snap);
        if (lvUndoStack.length > 40) lvUndoStack.shift();
    } catch (e) {}
}

function undoLayoutAction() {
    if (!lvUndoStack.length) {
        if (window.eoShowToast) window.eoShowToast('Tidak ada riwayat untuk di-Undo');
        return;
    }
    try {
        const prev = JSON.parse(lvUndoStack.pop());
        lvState = prev;
        if (selectedId && !lvState.items.some(el => el.id === selectedId)) selectedId = null;
        syncLvInputs();
        renderLayoutCanvas(true);
        if (window.eoShowToast) window.eoShowToast('Perubahan dibatalkan (Undo)');
    } catch (e) {}
}

function copySelectedEl() {
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) {
        if (window.eoShowToast) window.eoShowToast('Pilih elemen dulu untuk disalin');
        return;
    }
    lvClipboardItem = JSON.parse(JSON.stringify(item));
    if (window.eoShowToast) window.eoShowToast(`"${item.label}" disalin (Ctrl+V tempel)`);
}

function cutSelectedEl() {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    lvClipboardItem = JSON.parse(JSON.stringify(item));
    pushLvHistory();
    lvState.items = lvState.items.filter(el => el.id !== selectedId);
    selectedId = null;
    renderLayoutCanvas();
    if (window.eoShowToast) window.eoShowToast(`"${lvClipboardItem.label}" di-cut (Ctrl+V tempel)`);
}

function pasteCopiedEl() {
    if (lvCanvasLocked) { warnLvLocked(); return; }
    if (!lvClipboardItem) {
        if (window.eoShowToast) window.eoShowToast('Clipboard kosong (pilih elemen & tekan Ctrl+C)');
        return;
    }
    pushLvHistory();
    const copy = JSON.parse(JSON.stringify(lvClipboardItem));
    copy.id = Date.now() + Math.floor(Math.random() * 1000);
    copy.xm = Math.max(0, Math.min(lvState.roomW - copy.wm, Number((copy.xm + 1.5).toFixed(1))));
    copy.ym = Math.max(0, Math.min(lvState.roomH - copy.hm, Number((copy.ym + 1.5).toFixed(1))));
    lvClipboardItem = JSON.parse(JSON.stringify(copy));
    lvState.items.push(copy);
    selectedId = copy.id;
    renderLayoutCanvas();
    if (window.eoShowToast) window.eoShowToast(`"${copy.label}" ditempel`);
}

let lvLastLockWarnTs = 0;
function warnLvLocked() {
    const now = Date.now();
    if (now - lvLastLockWarnTs < 900) return;
    lvLastLockWarnTs = now;
    if (window.eoShowToast) window.eoShowToast('Denah terkunci (matikan ikon Gembok untuk geser/edit)');
}

function syncLvLockUi() {
    const btn = document.getElementById('lvLockBtn');
    const txt = document.getElementById('lvLockTxt');
    const svg = document.getElementById('lvLockSvg');
    const hudBtn = document.getElementById('lvHudLockBtn');
    const hudTxt = document.getElementById('lvHudLockTxt');
    const hudSvg = document.getElementById('lvHudLockSvg');
    const canvas = document.getElementById('lvCanvas');

    const lockPath = '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>';
    const unlockPath = '<rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 9.9-1"/>';

    if (btn) btn.classList.toggle('locked', lvCanvasLocked);
    if (hudBtn) hudBtn.classList.toggle('locked', lvCanvasLocked);
    if (txt) txt.textContent = lvCanvasLocked ? 'Terkunci' : 'Kunci Posisi';
    if (hudTxt) hudTxt.textContent = lvCanvasLocked ? 'Terkunci' : 'Kunci';
    if (svg) svg.innerHTML = lvCanvasLocked ? lockPath : unlockPath;
    if (hudSvg) hudSvg.innerHTML = lvCanvasLocked ? lockPath : unlockPath;
    if (canvas) canvas.classList.toggle('is-locked', lvCanvasLocked);

    ['insLabel', 'insWm', 'insHm', 'insXm', 'insYm', 'insRot', 'insSeatCols', 'insSeatRows', 'insSeatAisle', 'insBarGrey', 'insBarBlack', 'insLedUploadBtn', 'insLedResetBtn', 'insLedScale', 'insLedHScale', 'insLedOnImag', 'lvRoomW', 'lvRoomH'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.disabled = lvCanvasLocked || (lvState.venue === 'jx_expo' && (id === 'lvRoomW' || id === 'lvRoomH'));
    });
    const act = document.getElementById('lvInspectActions');
    if (act) {
        act.querySelectorAll('button').forEach(b => { b.disabled = lvCanvasLocked; b.style.opacity = lvCanvasLocked ? '0.5' : '1'; });
    }
    if (lv3dStage) lv3dStage.controls.enabled = (lv3dCamMode === 'orbit');
    syncGizmoActions();
}

let lvActive3dCancelDrag = null;
function toggleLvLock() {
    lvCanvasLocked = !lvCanvasLocked;
    if (lvCanvasLocked && lvActive3dCancelDrag) lvActive3dCancelDrag();
    try { localStorage.setItem('buyle_eo_layout_locked', lvCanvasLocked ? '1' : '0'); } catch (e) {}
    syncLvLockUi();
    if (window.eoShowToast) window.eoShowToast(lvCanvasLocked ? 'Gembok aktif: Elemen aman tidak bisa digeser/diubah' : 'Gembok dibuka: Elemen bisa diedit & digeser');
}

function getJxBlueprintSvg(floorNum) {
    if (floorNum === 2) {
        return `<svg class="lv-blueprint-svg" viewBox="0 0 56 128" preserveAspectRatio="none">
            <rect x="0" y="0" width="56" height="128" fill="#f8fafc"/>
            <rect x="6" y="13" width="38" height="104" fill="#ffffff" stroke="#94a3b8" stroke-dasharray="1.2 1.2" stroke-width="0.3"/>
            <text x="24" y="64" text-anchor="middle" fill="#94a3b8" font-size="2.6" font-weight="700">OPEN ATRIUM (HALL A·B·C LANTAI 1)</text>
            <path d="M 7,12 L 45,12 L 45,3 L 7,3 Z" fill="#f59e0b" fill-opacity="0.72" stroke="#18181b" stroke-width="0.35"/>
            <path d="M 12,3 Q 27,-1 43,3" fill="none" stroke="#334155" stroke-width="0.45"/>
            <text x="26" y="8" text-anchor="middle" fill="#18181b" font-size="1.9" font-weight="800">MEZZANINE SELATAN (45m × 10m)</text>
            <rect x="45.5" y="3" width="7.5" height="9" fill="#dcfce7" stroke="#15803d" stroke-width="0.35"/>
            <text x="49.2" y="8" text-anchor="middle" fill="#15803d" font-size="1.6" font-weight="800">MUSHOLLA</text>
            <rect x="44" y="12" width="8.5" height="40" fill="#f59e0b" fill-opacity="0.72" stroke="#18181b" stroke-width="0.3"/>
            <rect x="44" y="52" width="8.5" height="24" fill="#f59e0b" fill-opacity="0.82" stroke="#18181b" stroke-width="0.3"/>
            <path d="M 44,54 Q 40,64 44,74" fill="#94a3b8" stroke="#18181b" stroke-width="0.3"/>
            <rect x="44" y="76" width="8.5" height="41" fill="#f59e0b" fill-opacity="0.72" stroke="#18181b" stroke-width="0.3"/>
            <text x="48.5" y="32" text-anchor="middle" fill="#18181b" font-size="1.7" font-weight="700" transform="rotate(-90 48.5 32)">BALKON TIMUR (40m)</text>
            <text x="48.5" y="64" text-anchor="middle" fill="#18181b" font-size="1.7" font-weight="800" transform="rotate(-90 48.5 64)">ATRIUM BALCONY (24m)</text>
            <text x="48.5" y="96" text-anchor="middle" fill="#18181b" font-size="1.7" font-weight="700" transform="rotate(-90 48.5 96)">BALKON TIMUR (40m)</text>
            <rect x="7" y="117" width="44" height="8" fill="#94a3b8" fill-opacity="0.7" stroke="#18181b" stroke-width="0.35"/>
            <text x="29" y="121.5" text-anchor="middle" fill="#0f172a" font-size="1.9" font-weight="800">MEZZANINE UTARA</text>
        </svg>`;
    }
    return `<svg class="lv-blueprint-svg" viewBox="0 0 56 128" preserveAspectRatio="none">
        <rect x="0" y="0" width="56" height="128" fill="#ffffff"/>
        <path d="M 8,10 L 45,10 L 45,3 Q 26,0 8,3 Z" fill="#fef08a" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="7.2" text-anchor="middle" fill="#0f172a" font-size="2" font-weight="800">MEETING ROOM SELATAN (270m²)</text>
        <rect x="8" y="10" width="37" height="36" fill="#ffffff" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="28" text-anchor="middle" fill="#94a3b8" font-size="3.6" font-weight="800">HALL C (1.440 m²)</text>
        <text x="2.2" y="28" text-anchor="middle" fill="#dc2626" font-size="1.9" font-weight="700" transform="rotate(-90 2.2 28)">36 m</text>
        <rect x="8" y="46" width="37" height="38" fill="#ffffff" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="65" text-anchor="middle" fill="#94a3b8" font-size="3.8" font-weight="800">HALL B (1.600 m²)</text>
        <path d="M 8,47 L 3,51 L 3,79 L 8,83 Z" fill="#f8fafc" stroke="#1e3a8a" stroke-width="0.45"/>
        <text x="5.5" y="65" text-anchor="middle" fill="#1e3a8a" font-size="1.6" font-weight="800" transform="rotate(-90 5.5 65)">PERMANENT STAGE (320 m²)</text>
        <rect x="8" y="84" width="37" height="34" fill="#ffffff" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="101" text-anchor="middle" fill="#94a3b8" font-size="3.6" font-weight="800">HALL A (1.440 m²)</text>
        <text x="2.2" y="101" text-anchor="middle" fill="#dc2626" font-size="1.9" font-weight="700" transform="rotate(-90 2.2 101)">36 m</text>
        <rect x="45" y="12" width="7.5" height="33" fill="#fef08a" stroke="#18181b" stroke-width="0.3"/>
        <text x="48.8" y="28" text-anchor="middle" fill="#0f172a" font-size="1.7" font-weight="800" transform="rotate(-90 48.8 28)">COFFEE TOFFEE</text>
        <rect x="45" y="45" width="7.5" height="39" fill="#f1f5f9" stroke="#18181b" stroke-width="0.3"/>
        <text x="48.8" y="65" text-anchor="middle" fill="#64748b" font-size="1.8" font-weight="800" transform="rotate(-90 48.8 65)">LOBBY (168 m²) · 38.8m</text>
        <rect x="45" y="84" width="7.5" height="33" fill="#fef08a" stroke="#18181b" stroke-width="0.3"/>
        <text x="48.8" y="101" text-anchor="middle" fill="#0f172a" font-size="1.7" font-weight="800" transform="rotate(-90 48.8 101)">SOPESO</text>
        <rect x="46" y="4" width="6.5" height="7" fill="#ffffff" stroke="#18181b" stroke-width="0.3"/>
        <text x="49.2" y="8" text-anchor="middle" fill="#475569" font-size="1.3" font-weight="700">TOILET</text>
        <rect x="46" y="118" width="6.5" height="7" fill="#ffffff" stroke="#18181b" stroke-width="0.3"/>
        <text x="49.2" y="122" text-anchor="middle" fill="#475569" font-size="1.3" font-weight="700">TOILET</text>
        <path d="M 8,118 L 45,118 L 45,125 Q 26,128 8,125 Z" fill="#fef08a" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="122.2" text-anchor="middle" fill="#0f172a" font-size="2" font-weight="800">MEETING ROOM UTARA (270m²)</text>
    </svg>`;
}

function renderLayoutCanvasDomOnly() {
    const canvas = document.getElementById('lvCanvas');
    canvas.innerHTML = lvState.venue === 'jx_expo' ? getJxBlueprintSvg(lvState.floor || 1) : '';
    lvState.items.forEach(item => {
        const meta = LV_TYPES[item.type] || LV_TYPES.booth;
        const div = document.createElement('div');
        div.className = 'lv-item' + (item.id === selectedId ? ' selected' : '');
        div.dataset.id = item.id;
        div.dataset.type = item.type;
        div.style.left = ((item.xm / lvState.roomW) * 100) + '%';
        div.style.top = ((item.ym / lvState.roomH) * 100) + '%';
        div.style.width = ((item.wm / lvState.roomW) * 100) + '%';
        div.style.height = ((item.hm / lvState.roomH) * 100) + '%';
        div.style.transform = item.rot ? `rotate(${item.rot}deg)` : '';
        if (item.type === 'barikade') {
            const bv = item.colorVariant || 'black';
            div.style.background = bv === 'grey' ? '#94a3b8' : '#18181b';
            div.style.color = '#ffffff';
        } else {
            div.style.background = meta.bg;
            div.style.color = meta.color;
        }

        const wTxt = Number(item.wm).toFixed(1).replace(/\.0$/, '');
        const hTxt = Number(item.hm).toFixed(1).replace(/\.0$/, '');

        if (item.type === 'seat') {
            const cols = item.seatCols || Math.max(1, Math.floor(item.wm / 0.72));
            const rows = item.seatRows || Math.max(1, Math.floor(item.hm / 0.95));
            const maxGridC = Math.min(cols, 12);
            const maxGridR = Math.min(rows, 8);
            let dots = '';
            for (let k = 0; k < maxGridC * maxGridR; k++) dots += '<span class="lv-seat-2d-dot"></span>';
            div.innerHTML = `<div class="lv-seat-2d-dots" style="grid-template-columns:repeat(${maxGridC},1fr);">${dots}</div><span style="position:relative;z-index:1;">${escapeHtml(item.label)} (${cols * rows})</span><small style="position:relative;z-index:1;">${wTxt}×${hTxt}m</small>`;
        } else {
            div.innerHTML = `<span>${escapeHtml(item.label)}</span><small>${wTxt}×${hTxt}m</small>`;
        }

        attachDragHandlers(div, item);
        canvas.appendChild(div);
    });
}

function renderLayoutCanvas(refreshInspector = true) {
    renderLayoutCanvasDomOnly();
    if (refreshInspector) renderInspector();
    saveLvState();
    if (lvCurrentMode === '3d') renderLayout3d();
}

function attachDragHandlers(el, item) {
    el.addEventListener('pointerdown', function (e) {
        if (e.button === 2) return;
        e.preventDefault();
        e.stopPropagation();
        hideLvContextMenu();
        selectedId = item.id;

        document.querySelectorAll('.lv-item').forEach(node => node.classList.remove('selected'));
        el.classList.add('selected');
        renderInspector();

        if (lvCanvasLocked) {
            let warned = false;
            const onLockedMove = function () {
                if (!warned) { warned = true; warnLvLocked(); }
            };
            const onLockedUp = function () {
                el.removeEventListener('pointermove', onLockedMove);
                el.removeEventListener('pointerup', onLockedUp);
                el.removeEventListener('pointercancel', onLockedUp);
            };
            el.addEventListener('pointermove', onLockedMove);
            el.addEventListener('pointerup', onLockedUp);
            el.addEventListener('pointercancel', onLockedUp);
            return;
        }

        el.setPointerCapture(e.pointerId);
        const canvas = document.getElementById('lvCanvas');
        const rect = canvas.getBoundingClientRect();
        const startX = e.clientX, startY = e.clientY;
        const origXm = item.xm, origYm = item.ym;
        let pushedHist = false;

        function onMove(ev) {
            if (lvCanvasLocked) { onUp(); warnLvLocked(); return; }
            if (!pushedHist) { pushLvHistory(); pushedHist = true; }
            const dxM = ((ev.clientX - startX) / rect.width) * lvState.roomW;
            const dyM = ((ev.clientY - startY) / rect.height) * lvState.roomH;
            item.xm = Math.max(0, Math.min(lvState.roomW - item.wm, Math.round((origXm + dxM) * 2) / 2));
            item.ym = Math.max(0, Math.min(lvState.roomH - item.hm, Math.round((origYm + dyM) * 2) / 2));
            el.style.left = ((item.xm / lvState.roomW) * 100) + '%';
            el.style.top = ((item.ym / lvState.roomH) * 100) + '%';
            document.getElementById('insXm').value = item.xm;
            document.getElementById('insYm').value = item.ym;
        }
        function onUp() {
            el.removeEventListener('pointermove', onMove);
            el.removeEventListener('pointerup', onUp);
            el.removeEventListener('pointercancel', onUp);
            saveLvState();
        }
        el.addEventListener('pointermove', onMove);
        el.addEventListener('pointerup', onUp);
        el.addEventListener('pointercancel', onUp);
    });
}

function showLvContextMenu(clientX, clientY, item) {
    selectedId = item.id;
    renderInspector();
    highlight3dSelection();
    renderLayoutCanvasDomOnly();

    const menu = document.getElementById('lvContextMenu');
    const wTxt = Number(item.wm).toFixed(1).replace(/\.0$/, '');
    const hTxt = Number(item.hm).toFixed(1).replace(/\.0$/, '');
    document.getElementById('lvCtxTitle').textContent = item.label;
    document.getElementById('lvCtxSub').textContent = `${wTxt}×${hTxt}m · Rotasi ${item.rot || 0}°`;
    document.getElementById('lvCtxSitBtn').style.display = (item.type === 'seat') ? 'flex' : 'none';
    const ctxLedBtn = document.getElementById('lvCtxLedBtn');
    if (ctxLedBtn) ctxLedBtn.style.display = (item.type === 'stage') ? 'flex' : 'none';
    const ctxBarBtn = document.getElementById('lvCtxBarColorBtn');
    if (ctxBarBtn) ctxBarBtn.style.display = (item.type === 'barikade') ? 'flex' : 'none';

    menu.classList.add('show');
    const mw = menu.offsetWidth || 210, mh = menu.offsetHeight || 220;
    menu.style.left = Math.min(window.innerWidth - mw - 12, Math.max(10, clientX)) + 'px';
    menu.style.top = Math.min(window.innerHeight - mh - 12, Math.max(10, clientY)) + 'px';
}

function hideLvContextMenu() {
    const m = document.getElementById('lvContextMenu');
    if (m) m.classList.remove('show');
}
function ctxFocusEdit() {
    hideLvContextMenu();
    const inp = document.getElementById('insLabel');
    if (inp) { inp.scrollIntoView({ behavior: 'smooth', block: 'center' }); inp.focus(); inp.select(); }
}
function ctxSitInBlock() {
    hideLvContextMenu();
    if (lvCurrentMode !== '3d') {
        setLayoutMode('3d');
        setTimeout(() => { sitOnChairInsideSelectedBlock(); }, 450);
    } else {
        sitOnChairInsideSelectedBlock();
    }
}
function ctxRotate(deg) { hideLvContextMenu(); rotateSelectedEl(deg); }
function ctxCopy() { hideLvContextMenu(); copySelectedEl(); }
function ctxDuplicate() { hideLvContextMenu(); duplicateSelectedEl(); }
function ctxUploadStageLed() { hideLvContextMenu(); triggerLedUpload(); }
function ctxToggleBarColor() {
    hideLvContextMenu();
    const item = lvState.items.find(el => el.id === selectedId && el.type === 'barikade');
    if (!item) return;
    setBarricadeColor((item.colorVariant || 'black') === 'black' ? 'grey' : 'black');
}
function ctxDelete() { hideLvContextMenu(); deleteSelectedEl(); }

document.addEventListener('click', function (e) {
    if (!e.target.closest('#lvContextMenu')) hideLvContextMenu();
});

document.getElementById('lvCanvas').addEventListener('contextmenu', function (e) {
    const card = e.target.closest('.lv-item');
    if (!card) return;
    e.preventDefault();
    const id = Number(card.dataset.id);
    const item = lvState.items.find(it => it.id === id);
    if (item) showLvContextMenu(e.clientX, e.clientY, item);
});

// Fullscreen Toggle with Auto-Landscape on Mobile
function toggleLvFullscreen(enter) {
    const stage = document.getElementById('lv3dStage');
    if (!stage) return;

    if (enter) {
        const req = stage.requestFullscreen || stage.webkitRequestFullscreen || stage.msRequestFullscreen;
        if (req) {
            Promise.resolve(req.call(stage)).then(function () {
                if (window.innerWidth < 960 && screen.orientation && screen.orientation.lock) {
                    screen.orientation.lock('landscape').catch(function () {});
                }
            }).catch(function () {
                stage.classList.add('is-fs-fallback');
            });
        } else {
            stage.classList.add('is-fs-fallback');
        }
    } else {
        stage.classList.remove('is-fs-fallback');
        if (document.fullscreenElement || document.webkitFullscreenElement) {
            const ex = document.exitFullscreen || document.webkitExitFullscreen;
            if (ex) ex.call(document).catch(function () {});
        }
        if (screen.orientation && screen.orientation.unlock) {
            try { screen.orientation.unlock(); } catch (e) {}
        }
    }
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        const stage = document.getElementById('lv3dStage');
        if (stage && stage.classList.contains('is-fs-fallback')) toggleLvFullscreen(false);
        hideLvContextMenu();
        return;
    }

    const activeTag = document.activeElement ? document.activeElement.tagName : '';
    const isTyping = (activeTag === 'INPUT' || activeTag === 'TEXTAREA' || activeTag === 'SELECT' || (document.activeElement && document.activeElement.isContentEditable));
    if (isTyping) return;

    if (e.ctrlKey || e.metaKey) {
        const k = e.key.toLowerCase();
        if (k === 'c') { e.preventDefault(); copySelectedEl(); }
        else if (k === 'x') { e.preventDefault(); cutSelectedEl(); }
        else if (k === 'v') { e.preventDefault(); pasteCopiedEl(); }
        else if (k === 'z') { e.preventDefault(); undoLayoutAction(); }
    }
});

function setLayoutMode(mode) {
    lvCurrentMode = mode;
    hideLvContextMenu();
    document.getElementById('lvBtn2d').classList.toggle('active', mode === '2d');
    document.getElementById('lvBtn3d').classList.toggle('active', mode === '3d');
    document.getElementById('lvCanvas').style.display = mode === '2d' ? 'block' : 'none';
    document.getElementById('lv3dStage').style.display = mode === '3d' ? 'block' : 'none';
    document.getElementById('lv3dPovBar').classList.toggle('show', mode === '3d');
    document.getElementById('lvCanvasHint').textContent = mode === '3d'
        ? 'Seret objek, klik kanan opsi, atau jalan di Street View'
        : 'Seret elemen atau klik kanan untuk aksi cepat';

    if (mode === '3d') {
        const ld = document.getElementById('lv3dLoading');
        ld.style.display = 'flex';
        loadBuyleThree(function () {
            ld.style.display = 'none';
            if (!lv3dStage) {
                const container = document.getElementById('lv3dStage');
                const d = Math.max(lvState.roomW, lvState.roomH);
                lv3dStage = buyleCreateThreeStage(container, [d * 0.52, d * 0.55, d * 0.8], { hd: lvHdMode });
                attach3dInteractions(container);
                initWalkControls(container);
                init3dGizmo();
            } else {
                lv3dStage.setHdMode(lvHdMode);
            }
            syncLv3dToggles();
            syncGizmoActions();
            startGizmoLoop();
            renderLayout3d();
            if (lv3dCamMode === 'orbit') resetLayout3dCam();
        });
    } else {
        set3dCamMode('orbit');
    }
}

function syncLv3dToggles() {
    const eyeBtn = document.getElementById('lvEyeBtn');
    const eyeTxt = document.getElementById('lvEyeTxt');
    const eyeSvg = document.getElementById('lvEyeSvg');
    const hudEyeBtn = document.getElementById('lvHudEyeBtn');
    const hudEyeTxt = document.getElementById('lvHudEyeTxt');
    if (eyeBtn) eyeBtn.classList.toggle('active', lvShow3dLabels);
    if (hudEyeBtn) hudEyeBtn.classList.toggle('is-active-eye', lvShow3dLabels);
    if (eyeTxt) eyeTxt.textContent = lvShow3dLabels ? 'Label Tampil' : 'Label Sembunyi';
    if (hudEyeTxt) hudEyeTxt.textContent = lvShow3dLabels ? 'Label' : 'Tersembunyi';
    if (eyeSvg) {
        eyeSvg.innerHTML = lvShow3dLabels
            ? '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/>';
    }

    const hdBtn = document.getElementById('lvHdBtn');
    const hdTxt = document.getElementById('lvHdTxt');
    const hudHdBtn = document.getElementById('lvHudHdBtn');
    const hudHdTxt = document.getElementById('lvHudHdTxt');
    if (hdBtn) hdBtn.classList.toggle('active', lvHdMode);
    if (hudHdBtn) hudHdBtn.classList.toggle('is-active', lvHdMode);
    if (hdTxt) hdTxt.textContent = lvHdMode ? 'HD Aktif' : 'Mode HD';
    if (hudHdTxt) hudHdTxt.textContent = lvHdMode ? 'HD ON' : 'HD';
}

function toggleLvLabels() {
    lvShow3dLabels = !lvShow3dLabels;
    syncLv3dToggles();
    if (!lv3dStage) return;
    lv3dStage.group.traverse(o => {
        if (o.isSprite && o.userData.isInfoSprite) {
            o.visible = lvShow3dLabels && !(lv3dCamMode === 'first' && o.userData.hideInFirst);
        }
        if (o.userData && o.userData.isSelRing) {
            o.visible = lvShow3dLabels && (o.userData.ownerItemId === selectedId);
        }
    });
    lv3dStage.renderOnce();
    if (window.eoShowToast) window.eoShowToast(lvShow3dLabels ? 'Label & shape info 3D ditampilkan' : 'Label & shape info 3D disembunyikan');
}

function toggleLvHdMode() {
    lvHdMode = !lvHdMode;
    try { localStorage.setItem('buyle_eo_layout_hd', lvHdMode ? '1' : '0'); } catch (e) {}
    syncLv3dToggles();
    Object.keys(lvBarricadeTexCache).forEach(k => {
        if (lvBarricadeTexCache[k]) lvBarricadeTexCache[k].dispose();
        delete lvBarricadeTexCache[k];
    });
    if (lvStageLedTexCache) { lvStageLedTexCache.dispose(); lvStageLedTexCache = null; }
    if (lvFohConsoleTexCache) { lvFohConsoleTexCache.dispose(); lvFohConsoleTexCache = null; }
    Object.keys(lvFacilityTexCache).forEach(k => { if (lvFacilityTexCache[k]) lvFacilityTexCache[k].dispose(); delete lvFacilityTexCache[k]; });
    if (lv3dStage) {
        lv3dStage.setHdMode(lvHdMode);
        if (lvCurrentMode === '3d') renderLayout3d();
    }
    if (window.eoShowToast) window.eoShowToast(lvHdMode ? 'Mode HD Ultra-Tajam (2×-3×) aktif' : 'Mode Standar Ringan aktif');
}

function set3dCamMode(mode) {
    lv3dCamMode = mode;
    document.getElementById('povBtnOrbit').classList.toggle('active', mode === 'orbit');
    document.getElementById('povBtnThird').classList.toggle('active', mode === 'third');
    document.getElementById('povBtnFirst').classList.toggle('active', mode === 'first');

    const isWalk = (mode === 'third' || mode === 'first');
    document.getElementById('lvWalkPad').classList.toggle('show', isWalk);
    document.getElementById('lvSitBtn').style.display = isWalk ? 'inline-block' : 'none';
    document.getElementById('lv3dHudTip').textContent = isWalk
        ? 'WASD/Panah jalan • Spasi loncat • Klik kursi / F untuk duduk'
        : 'Seret objek • Klik kanan menu cepat • Putar kamera di lantai';
    document.getElementById('lvPovKeyHint').textContent = isWalk
        ? (mode === 'first' ? 'Mata POV (Spasi loncat, Klik kursi duduk)' : 'Kamera Karakter (Spasi loncat, Klik kursi duduk)')
        : 'Seret objek • Klik kanan opsi';

    if (!lv3dStage) return;
    lv3dStage.controls.enabled = !isWalk;
    syncGizmoActions();

    // Respect both Eye show/hide toggle AND hide giant ground sprites in first-person eye view
    lv3dStage.group.traverse(o => {
        if (o.isSprite && o.userData.isInfoSprite) {
            o.visible = lvShow3dLabels && !(mode === 'first' && o.userData.hideInFirst);
        }
    });

    if (isWalk) {
        if (!lvAvatar) lvAvatar = build3dCharacter();
        if (!lv3dStage.scene.children.includes(lvAvatar.group)) lv3dStage.scene.add(lvAvatar.group);
        lvAvatar.group.visible = (mode === 'third');
        const floorY = (lvState.venue === 'jx_expo' && (lvState.floor || 1) === 2) ? 5.2 : 0;
        if (!lvWalk.sitting) {
            if (lvState.venue === 'jx_expo' && lvState.floor === 2) {
                lvWalk.x = 20; lvWalk.z = 0; lvWalk.yaw = Math.PI / 2;
            } else if (!lvWalk.initialized) {
                lvWalk.x = 0; lvWalk.z = Math.min(18, lvState.roomH * 0.25); lvWalk.yaw = 0;
                lvWalk.initialized = true;
            }
        }
        lvAvatar.group.position.set(lvWalk.x, floorY + lvWalk.yOffset, lvWalk.z);
        startWalkLoop();
    } else {
        lvWalk.sitting = false;
        if (lvAvatar) lvAvatar.group.visible = false;
        stopWalkLoop();
        resetLayout3dCam();
    }
}

function build3dCharacter() {
    const THREE = window.THREE;
    const grp = new THREE.Group();

    const bodyMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.6 });
    const accentMat = new THREE.MeshStandardMaterial({ color: 0xb4e33d, emissive: 0x1eb349, emissiveIntensity: 0.2 });
    const skinMat = new THREE.MeshStandardMaterial({ color: 0xfde68a, roughness: 0.7 });
    const pantsMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.75 });

    const head = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.42, 0.42), skinMat);
    head.position.y = 1.58; head.castShadow = true; grp.add(head);

    const visor = new THREE.Mesh(new THREE.BoxGeometry(0.36, 0.14, 0.08), accentMat);
    visor.position.set(0, 1.6, -0.2); grp.add(visor);

    const torso = new THREE.Mesh(new THREE.BoxGeometry(0.56, 0.64, 0.32), bodyMat);
    torso.position.y = 1.04; torso.castShadow = true; grp.add(torso);

    const badge = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.16, 0.04), accentMat);
    badge.position.set(0, 1.12, 0.17); grp.add(badge);

    // Pivot legs from hip height (y=0.72) so sitting bends realistically!
    const hipL = new THREE.Group(); hipL.position.set(-0.14, 0.72, 0);
    const legL = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.68, 0.22), pantsMat);
    legL.position.set(0, -0.34, 0); legL.castShadow = true; hipL.add(legL);

    const hipR = new THREE.Group(); hipR.position.set(0.14, 0.72, 0);
    const legR = new THREE.Mesh(new THREE.BoxGeometry(0.2, 0.68, 0.22), pantsMat);
    legR.position.set(0, -0.34, 0); legR.castShadow = true; hipR.add(legR);

    const armGeo = new THREE.BoxGeometry(0.16, 0.58, 0.18);
    const armL = new THREE.Mesh(armGeo, bodyMat); armL.position.set(-0.38, 1.04, 0);
    const armR = new THREE.Mesh(armGeo, bodyMat); armR.position.set(0.38, 1.04, 0);
    grp.add(hipL, hipR, armL, armR);

    return { group: grp, head, visor, torso, badge, legL: hipL, legR: hipR, armL, armR };
}

function sitOnChairAt(chair) {
    if (!chair) return;
    if (lv3dCamMode === 'orbit') set3dCamMode('first');
    lvWalk.x = chair.x;
    lvWalk.z = chair.z;
    lvWalk.yOffset = 0;
    lvWalk.vy = 0;
    lvWalk.yaw = chair.yaw;
    lvWalk.pitch = -0.02;
    lvWalk.sitting = true;
    document.getElementById('lvSitBtn').textContent = 'Berdiri (W / F)';
    if (window.eoShowToast) window.eoShowToast('Karakter duduk • Geser layar untuk melihat sekitar');
}

function sitOnChairInsideSelectedBlock() {
    const ch = lv3dChairs.find(c => c.itemId === selectedId) || lv3dChairs[0];
    if (!ch) {
        if (window.eoShowToast) window.eoShowToast('Tambahkan Blok Kursi Futura dulu untuk duduk');
        return;
    }
    if (lv3dCamMode === 'orbit') set3dCamMode('first');
    sitOnChairAt(ch);
}

function toggleSitNearestChair() {
    if (lvWalk.sitting) {
        lvWalk.sitting = false;
        document.getElementById('lvSitBtn').textContent = 'Duduk Kursi (F)';
        if (window.eoShowToast) window.eoShowToast('Karakter berdiri');
        return;
    }
    if (!lv3dChairs.length) {
        if (window.eoShowToast) window.eoShowToast('Tidak ada kursi Futura di lantai ini');
        return;
    }
    let best = lv3dChairs[0], bestDist = Infinity;
    lv3dChairs.forEach(c => {
        const d = Math.hypot(c.x - lvWalk.x, c.z - lvWalk.z);
        if (d < bestDist) { bestDist = d; best = c; }
    });
    sitOnChairAt(best);
}

function triggerWalkJump() {
    if (lv3dCamMode === 'orbit') return;
    if (lvWalk.sitting) {
        lvWalk.sitting = false;
        document.getElementById('lvSitBtn').textContent = 'Duduk Kursi (F)';
    }
    if (lvWalk.yOffset <= 0.02) {
        lvWalk.vy = 6.2;
    }
}

function initWalkControls(container) {
    document.addEventListener('keydown', function (e) {
        if (lvCurrentMode !== '3d' || lv3dCamMode === 'orbit') return;
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
        if (e.code === 'KeyW' || e.code === 'ArrowUp')    { lvKeys.fwd = true; e.preventDefault(); }
        if (e.code === 'KeyS' || e.code === 'ArrowDown')  { lvKeys.back = true; e.preventDefault(); }
        if (e.code === 'KeyA' || e.code === 'ArrowLeft')  { lvKeys.left = true; e.preventDefault(); }
        if (e.code === 'KeyD' || e.code === 'ArrowRight') { lvKeys.right = true; e.preventDefault(); }
        if (e.code === 'Space') { triggerWalkJump(); e.preventDefault(); }
        if (e.code === 'KeyF')  { toggleSitNearestChair(); e.preventDefault(); }
        if (e.key === 'Shift') lvKeys.shift = true;
    });
    document.addEventListener('keyup', function (e) {
        if (e.code === 'KeyW' || e.code === 'ArrowUp')    lvKeys.fwd = false;
        if (e.code === 'KeyS' || e.code === 'ArrowDown')  lvKeys.back = false;
        if (e.code === 'KeyA' || e.code === 'ArrowLeft')  lvKeys.left = false;
        if (e.code === 'KeyD' || e.code === 'ArrowRight') lvKeys.right = false;
        if (e.key === 'Shift') lvKeys.shift = false;
    });

    document.querySelectorAll('.lv-walk-btn[data-dir]').forEach(btn => {
        const dir = btn.dataset.dir;
        const on = (e) => { e.preventDefault(); e.stopPropagation(); lvKeys[dir] = true; };
        const off = (e) => { e.preventDefault(); lvKeys[dir] = false; };
        btn.addEventListener('pointerdown', on);
        btn.addEventListener('pointerup', off);
        btn.addEventListener('pointercancel', off);
        btn.addEventListener('pointerleave', off);
    });

    let looking = false, downPos = null, lastX = 0, lastY = 0;
    container.addEventListener('pointerdown', function (e) {
        if (lvCurrentMode !== '3d' || lv3dCamMode === 'orbit' || e.button !== 0) return;
        if (e.target.closest('.lv-walk-pad, .eo-3d-hud, .lv-3d-gizmo-wrap, .eo-3d-loading')) return;
        looking = true; downPos = { x: e.clientX, y: e.clientY }; lastX = e.clientX; lastY = e.clientY;
    });
    window.addEventListener('pointermove', function (e) {
        if (!looking || lv3dCamMode === 'orbit') return;
        const dx = e.clientX - lastX, dy = e.clientY - lastY;
        lastX = e.clientX; lastY = e.clientY;
        lvWalk.yaw -= dx * 0.0055;
        lvWalk.pitch = Math.max(-0.85, Math.min(0.7, lvWalk.pitch - dy * 0.004));
    });
    window.addEventListener('pointerup', function (e) {
        if (!looking) return;
        looking = false;
        // Tap directly on any Futura chair in Walk Mode to sit on it!
        if (downPos && Math.hypot(e.clientX - downPos.x, e.clientY - downPos.y) < 6 && lv3dStage) {
            const rect = lv3dStage.renderer.domElement.getBoundingClientRect();
            const mouse = new window.THREE.Vector2(
                ((e.clientX - rect.left) / rect.width) * 2 - 1,
                -((e.clientY - rect.top) / rect.height) * 2 + 1
            );
            const ray = new window.THREE.Raycaster();
            ray.setFromCamera(mouse, lv3dStage.camera);
            const chairMeshes = lv3dMeshes.filter(m => m.userData.chairIdx !== undefined);
            const hits = ray.intersectObjects(chairMeshes, false);
            if (hits.length) {
                const c = lv3dChairs[hits[0].object.userData.chairIdx];
                if (c) sitOnChairAt(c);
            }
        }
        downPos = null;
    });
}

function startWalkLoop() {
    if (lvWalkAnimId) return;
    let prev = performance.now();
    function step(now) {
        if (lv3dCamMode === 'orbit' || !lv3dStage) { lvWalkAnimId = null; return; }
        const dt = Math.min(0.05, (now - prev) / 1000);
        prev = now;

        const moveSpd = (lvKeys.shift ? 11 : 6.2) * dt;
        const fwdX = -Math.sin(lvWalk.yaw), fwdZ = -Math.cos(lvWalk.yaw);
        const rgtX = Math.cos(lvWalk.yaw),  rgtZ = -Math.sin(lvWalk.yaw);

        let moved = false;
        if (lvKeys.fwd || lvKeys.back || lvKeys.left || lvKeys.right) {
            if (lvWalk.sitting) {
                lvWalk.sitting = false;
                document.getElementById('lvSitBtn').textContent = 'Duduk Kursi (F)';
            }
            if (lvKeys.fwd)   { lvWalk.x += fwdX * moveSpd; lvWalk.z += fwdZ * moveSpd; moved = true; }
            if (lvKeys.back)  { lvWalk.x -= fwdX * moveSpd; lvWalk.z -= fwdZ * moveSpd; moved = true; }
            if (lvKeys.left)  { lvWalk.x -= rgtX * moveSpd; lvWalk.z -= rgtZ * moveSpd; moved = true; }
            if (lvKeys.right) { lvWalk.x += rgtX * moveSpd; lvWalk.z += rgtZ * moveSpd; moved = true; }
        }

        // Vertical Jump Physics
        if (lvWalk.yOffset > 0 || lvWalk.vy !== 0) {
            lvWalk.yOffset += lvWalk.vy * dt;
            lvWalk.vy -= 18 * dt;
            if (lvWalk.yOffset <= 0) { lvWalk.yOffset = 0; lvWalk.vy = 0; }
        }

        const halfW = lvState.roomW / 2 - 0.8, halfH = lvState.roomH / 2 - 0.8;
        lvWalk.x = Math.max(-halfW, Math.min(halfW, lvWalk.x));
        lvWalk.z = Math.max(-halfH, Math.min(halfH, lvWalk.z));

        const floorY = (lvState.venue === 'jx_expo' && (lvState.floor || 1) === 2) ? 5.2 : 0;
        const baseY = floorY + (lvWalk.sitting ? -0.32 : lvWalk.yOffset);

        if (lvAvatar) {
            lvAvatar.group.position.set(lvWalk.x, baseY, lvWalk.z);
            lvAvatar.group.rotation.y = lvWalk.yaw;
            if (lvWalk.sitting) {
                lvAvatar.legL.rotation.x = Math.PI / 2.2;
                lvAvatar.legR.rotation.x = Math.PI / 2.2;
                lvAvatar.armL.rotation.x = 0.3; lvAvatar.armR.rotation.x = 0.3;
            } else if (moved) {
                lvWalk.phase += dt * 11;
                const s = Math.sin(lvWalk.phase) * 0.48;
                lvAvatar.legL.rotation.x = s; lvAvatar.legR.rotation.x = -s;
                lvAvatar.armL.rotation.x = -s * 0.8; lvAvatar.armR.rotation.x = s * 0.8;
            } else {
                lvAvatar.legL.rotation.x = 0; lvAvatar.legR.rotation.x = 0;
                lvAvatar.armL.rotation.x = 0; lvAvatar.armR.rotation.x = 0;
            }
        }

        const cam = lv3dStage.camera;
        const eyeHeight = lvWalk.sitting ? 1.18 : (1.68 + lvWalk.yOffset);
        if (lv3dCamMode === 'first') {
            cam.position.set(lvWalk.x, floorY + eyeHeight, lvWalk.z);
            cam.lookAt(
                lvWalk.x + Math.cos(lvWalk.pitch) * fwdX * 12,
                floorY + eyeHeight + Math.sin(lvWalk.pitch) * 12,
                lvWalk.z + Math.cos(lvWalk.pitch) * fwdZ * 12
            );
        } else {
            const distBack = lvWalk.sitting ? 3.8 : 5.4;
            cam.position.set(
                lvWalk.x - fwdX * distBack,
                floorY + (lvWalk.sitting ? 2.4 : 3.0 + lvWalk.yOffset) - Math.sin(lvWalk.pitch) * 1.8,
                lvWalk.z - fwdZ * distBack
            );
            cam.lookAt(lvWalk.x + fwdX * 4, floorY + eyeHeight - 0.2, lvWalk.z + fwdZ * 4);
        }

        lv3dStage.renderer.render(lv3dStage.scene, cam);
        lvWalkAnimId = requestAnimationFrame(step);
    }
    lvWalkAnimId = requestAnimationFrame(step);
}
function stopWalkLoop() {
    if (lvWalkAnimId) { cancelAnimationFrame(lvWalkAnimId); lvWalkAnimId = null; }
}

function attach3dInteractions(container) {
    const THREE = window.THREE;
    let draggingItem = null;
    let dragOffset = { x: 0, z: 0 };
    lvActive3dCancelDrag = function () {
        draggingItem = null;
        if (lv3dStage && lv3dCamMode === 'orbit') lv3dStage.controls.enabled = true;
    };

    function raycastItems(clientX, clientY) {
        if (!lv3dStage || !lv3dMeshes.length) return null;
        const rect = lv3dStage.renderer.domElement.getBoundingClientRect();
        const mouse = new THREE.Vector2(
            ((clientX - rect.left) / rect.width) * 2 - 1,
            -((clientY - rect.top) / rect.height) * 2 + 1
        );
        const ray = new THREE.Raycaster();
        ray.setFromCamera(mouse, lv3dStage.camera);
        const hits = ray.intersectObjects(lv3dMeshes, false);
        if (!hits.length) return null;
        const raised = hits.find(h => h.object.userData.lvType !== 'standing');
        const hitObj = (raised || hits[0]).object;
        const item = lvState.items.find(it => it.id === hitObj.userData.lvItemId);
        return item ? { item, ray } : null;
    }

    container.addEventListener('contextmenu', function (e) {
        if (e.target.closest('.eo-3d-hud, .lv-walk-pad, .lv-3d-gizmo-wrap, .eo-3d-loading')) return;
        e.preventDefault();
        const hit = raycastItems(e.clientX, e.clientY);
        if (hit) showLvContextMenu(e.clientX, e.clientY, hit.item);
        else hideLvContextMenu();
    });

    // Capture phase ensures OrbitControls never fires together with element dragging
    container.addEventListener('pointerdown', function (e) {
        if (e.button !== 0 || lvCurrentMode !== '3d' || lv3dCamMode !== 'orbit') return;
        if (e.target.closest('.eo-3d-hud, .lv-walk-pad, .lv-3d-gizmo-wrap, .eo-3d-loading')) return;
        hideLvContextMenu();

        const hit = raycastItems(e.clientX, e.clientY);
        if (!hit) {
            draggingItem = null;
            lv3dStage.controls.enabled = true;
            return;
        }

        selectedId = hit.item.id;
        highlight3dSelection();
        renderInspector();
        renderLayoutCanvasDomOnly();

        if (lvCanvasLocked) {
            // Locked: NEVER drag item; warn cleanly if user drags directly on non-floor element
            draggingItem = null;
            lv3dStage.controls.enabled = true;
            if (hit.item.type !== 'standing') {
                const sx = e.clientX, sy = e.clientY;
                const checkLockDrag = function (ev) {
                    if (Math.hypot(ev.clientX - sx, ev.clientY - sy) > 5) {
                        warnLvLocked();
                        container.removeEventListener('pointermove', checkLockDrag);
                    }
                };
                const endLockDrag = function () {
                    container.removeEventListener('pointermove', checkLockDrag);
                    container.removeEventListener('pointerup', endLockDrag);
                };
                container.addEventListener('pointermove', checkLockDrag);
                container.addEventListener('pointerup', endLockDrag);
            }
            return;
        }

        pushLvHistory();
        draggingItem = hit.item;
        lv3dStage.controls.enabled = false;

        const floorY = (lvState.venue === 'jx_expo' && (lvState.floor || 1) === 2) ? 5.2 : 0;
        const activePlane = new THREE.Plane(new THREE.Vector3(0, 1, 0), -floorY);
        const pt = new THREE.Vector3();
        hit.ray.ray.intersectPlane(activePlane, pt);
        const grp = lv3dGroupMap[hit.item.id];
        if (grp && pt) {
            dragOffset.x = grp.position.x - pt.x;
            dragOffset.z = grp.position.z - pt.z;
        }
        try { container.setPointerCapture(e.pointerId); } catch (err) {}
    }, true);

    container.addEventListener('pointermove', function (e) {
        if (lvCanvasLocked) {
            if (draggingItem) {
                draggingItem = null;
                if (lv3dStage && lv3dCamMode === 'orbit') lv3dStage.controls.enabled = true;
            }
            return;
        }
        if (!draggingItem || lvCurrentMode !== '3d' || !lv3dStage) return;
        const floorY = (lvState.venue === 'jx_expo' && (lvState.floor || 1) === 2) ? 5.2 : 0;
        const activePlane = new THREE.Plane(new THREE.Vector3(0, 1, 0), -floorY);
        const rect = lv3dStage.renderer.domElement.getBoundingClientRect();
        const mouse = new THREE.Vector2(
            ((e.clientX - rect.left) / rect.width) * 2 - 1,
            -((e.clientY - rect.top) / rect.height) * 2 + 1
        );
        const ray = new THREE.Raycaster();
        ray.setFromCamera(mouse, lv3dStage.camera);
        const pt = new THREE.Vector3();
        if (!ray.ray.intersectPlane(activePlane, pt)) return;

        const rw = lvState.roomW, rh = lvState.roomH;
        const rawXm = (pt.x + dragOffset.x + rw / 2) - draggingItem.wm / 2;
        const rawYm = (pt.z + dragOffset.z + rh / 2) - draggingItem.hm / 2;
        draggingItem.xm = Math.max(0, Math.min(rw - draggingItem.wm, Math.round(rawXm * 2) / 2));
        draggingItem.ym = Math.max(0, Math.min(rh - draggingItem.hm, Math.round(rawYm * 2) / 2));

        const grp = lv3dGroupMap[draggingItem.id];
        if (grp) {
            grp.position.set((draggingItem.xm + draggingItem.wm / 2) - rw / 2, floorY, (draggingItem.ym + draggingItem.hm / 2) - rh / 2);
        }
        document.getElementById('insXm').value = draggingItem.xm;
        document.getElementById('insYm').value = draggingItem.ym;
    });

    function stopDrag(e) {
        if (!draggingItem) return;
        const wasSeat = draggingItem.type === 'seat';
        draggingItem = null;
        if (lv3dStage && lv3dCamMode === 'orbit') lv3dStage.controls.enabled = true;
        try { container.releasePointerCapture(e.pointerId); } catch (err) {}
        renderLayoutCanvasDomOnly();
        if (wasSeat) renderLayout3d(); // refresh clickable world chair coords
        saveLvState();
    }
    container.addEventListener('pointerup', stopDrag);
    container.addEventListener('pointercancel', stopDrag);
}

function highlight3dSelection() {
    Object.keys(lv3dGroupMap).forEach(idStr => {
        const grp = lv3dGroupMap[idStr];
        if (grp && grp.userData.selRing) grp.userData.selRing.visible = lvShow3dLabels && (Number(idStr) === Number(selectedId));
    });
}

function resetLayout3dCam() {
    if (!lv3dStage) return;
    if (lv3dCamMode !== 'orbit') { set3dCamMode(lv3dCamMode); return; }
    const d = Math.max(lvState.roomW, lvState.roomH);
    if (lvState.venue === 'jx_expo') {
        lv3dStage.resetCamera([65, 52, 72], [0, (lvState.floor === 2 ? 4 : 0), 0]);
    } else {
        lv3dStage.resetCamera([d * 0.52, d * 0.6, d * 0.85], [0, 1, 0]);
    }
}

// Blender / Meshy AI 3D Orientation Orb Gizmo (Bottom-Right Corner)
let lvGizmoLoopId = null;
let lvGizmoAxisPoints = [];
let lvGizmoLastKey = '';

function syncGizmoActions() {
    const bar = document.getElementById('lvGizmoActions');
    if (!bar) return;
    const item = lvState.items.find(el => el.id === selectedId);
    if (item && lvCurrentMode === '3d' && lv3dCamMode === 'orbit' && !lvCanvasLocked) {
        bar.classList.add('show');
        const lbl = document.getElementById('lvGizmoSelName');
        if (lbl) lbl.textContent = item.label;
    } else {
        bar.classList.remove('show');
    }
}

function snapCameraToAxis(vx, vy, vz) {
    if (!lv3dStage || !window.THREE) return;
    if (lv3dCamMode !== 'orbit') {
        // Adjust Street View facing azimuth cleanly!
        lvWalk.yaw = Math.atan2(-vx, -vz);
        lvWalk.pitch = vy > 0.5 ? -0.55 : -0.05;
        return;
    }
    const cam = lv3dStage.camera;
    const target = lv3dStage.controls.target;
    const dist = Math.max(12, cam.position.distanceTo(target));
    // Avoid OrbitControls exact pole gimbal lock when snapping top-down
    const az = (Math.abs(vy) > 0.9) ? 0.001 : 0;
    cam.position.set(target.x + vx * dist, target.y + vy * dist, target.z + vz * dist + az);
    lv3dStage.controls.update();
}

function draw3dGizmo(forceDraw) {
    const canvas = document.getElementById('lv3dGizmo');
    if (!canvas || !lv3dStage || !window.THREE) return;
    const cam = lv3dStage.camera;
    const key = cam.quaternion.x.toFixed(3) + ',' + cam.quaternion.y.toFixed(3) + ',' + cam.quaternion.z.toFixed(3) + ',' + cam.quaternion.w.toFixed(3);
    if (!forceDraw && key === lvGizmoLastKey) return;
    lvGizmoLastKey = key;

    const ctx = canvas.getContext('2d');
    const W = canvas.width, H = canvas.height;
    const cx = W / 2, cy = H / 2, R = 74;
    ctx.clearRect(0, 0, W, H);

    // Soft glass backdrop circle matching Blender/Meshy style
    ctx.save();
    ctx.beginPath();
    ctx.arc(cx, cy, R + 8, 0, Math.PI * 2);
    ctx.fillStyle = 'rgba(255, 255, 255, 0.86)';
    ctx.fill();
    ctx.lineWidth = 2.5;
    ctx.strokeStyle = 'rgba(148, 163, 184, 0.45)';
    ctx.stroke();

    const invQ = cam.quaternion.clone().invert();
    const project = (x, y, z) => {
        const v = new window.THREE.Vector3(x, y, z).applyQuaternion(invQ);
        return { sx: cx + v.x * R * 0.78, sy: cy - v.y * R * 0.78, z: v.z };
    };

    // Draw RGB orbital equator rings
    const drawRing = (ptsFn, color) => {
        ctx.beginPath();
        for (let i = 0; i <= 48; i++) {
            const a = (i / 48) * Math.PI * 2;
            const p = ptsFn(a);
            const pr = project(p[0], p[1], p[2]);
            if (i === 0) ctx.moveTo(pr.sx, pr.sy);
            else ctx.lineTo(pr.sx, pr.sy);
        }
        ctx.strokeStyle = color;
        ctx.lineWidth = 3.2;
        ctx.stroke();
    };
    drawRing(a => [Math.cos(a), Math.sin(a), 0], 'rgba(59, 130, 246, 0.65)'); // Z plane blue
    drawRing(a => [0, Math.cos(a), Math.sin(a)], 'rgba(239, 68, 68, 0.75)');  // X plane red
    drawRing(a => [Math.cos(a), 0, Math.sin(a)], 'rgba(34, 197, 94, 0.7)');   // Y equator green

    const axes = [
        { label: 'X',  v: [1, 0, 0],  col: '#ef4444', pos: true },
        { label: '-X', v: [-1, 0, 0], col: '#fca5a5', pos: false },
        { label: 'Y',  v: [0, 1, 0],  col: '#16a34a', pos: true },
        { label: '-Y', v: [0, -1, 0], col: '#86efac', pos: false },
        { label: 'Z',  v: [0, 0, 1],  col: '#2563eb', pos: true },
        { label: '-Z', v: [0, 0, -1], col: '#93c5fd', pos: false }
    ].map(ax => {
        const p = project(ax.v[0], ax.v[1], ax.v[2]);
        return Object.assign({}, ax, p);
    }).sort((a, b) => a.z - b.z);

    lvGizmoAxisPoints = axes;

    // Axis sticks + end handle spheres
    axes.forEach(ax => {
        ctx.beginPath();
        ctx.moveTo(cx, cy);
        ctx.lineTo(ax.sx, ax.sy);
        ctx.strokeStyle = ax.pos ? ax.col : 'rgba(148,163,184,0.45)';
        ctx.lineWidth = ax.pos ? 3.2 : 1.8;
        ctx.stroke();

        const dotR = ax.pos ? (ax.z >= 0 ? 15 : 12) : 9;
        ctx.beginPath();
        ctx.arc(ax.sx, ax.sy, dotR, 0, Math.PI * 2);
        ctx.fillStyle = ax.col;
        ctx.fill();
        ctx.lineWidth = 2;
        ctx.strokeStyle = '#ffffff';
        ctx.stroke();

        if (ax.pos) {
            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 15px Montserrat, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(ax.label, ax.sx, ax.sy + 0.5);
        }
    });

    // Center pivot dot
    ctx.beginPath();
    ctx.arc(cx, cy, 5.5, 0, Math.PI * 2);
    ctx.fillStyle = '#f59e0b';
    ctx.fill();
    ctx.strokeStyle = '#18181b';
    ctx.lineWidth = 1.8;
    ctx.stroke();
    ctx.restore();
}

function startGizmoLoop() {
    if (lvGizmoLoopId) return;
    function tick() {
        if (lvCurrentMode !== '3d' || !lv3dStage) { lvGizmoLoopId = null; return; }
        draw3dGizmo(false);
        lvGizmoLoopId = requestAnimationFrame(tick);
    }
    lvGizmoLoopId = requestAnimationFrame(tick);
}

function init3dGizmo() {
    const ball = document.getElementById('lv3dGizmoBall');
    const canvas = document.getElementById('lv3dGizmo');
    if (!ball || !canvas) return;
    let dragging = false, moved = false, lastX = 0, lastY = 0;

    ball.addEventListener('pointerdown', function (e) {
        e.preventDefault();
        e.stopPropagation();
        dragging = true; moved = false;
        lastX = e.clientX; lastY = e.clientY;
        try { ball.setPointerCapture(e.pointerId); } catch (err) {}
    });

    ball.addEventListener('pointermove', function (e) {
        if (!dragging || !lv3dStage) return;
        const dx = e.clientX - lastX, dy = e.clientY - lastY;
        if (Math.hypot(dx, dy) > 2) moved = true;
        lastX = e.clientX; lastY = e.clientY;

        if (lv3dCamMode !== 'orbit') {
            lvWalk.yaw -= dx * 0.012;
            lvWalk.pitch = Math.max(-0.9, Math.min(0.8, lvWalk.pitch - dy * 0.009));
            return;
        }
        const cam = lv3dStage.camera;
        const target = lv3dStage.controls.target;
        const offset = cam.position.clone().sub(target);
        const sph = new window.THREE.Spherical().setFromVector3(offset);
        sph.theta -= dx * 0.014;
        sph.phi = Math.max(0.08, Math.min(Math.PI / 2 - 0.04, sph.phi - dy * 0.012));
        offset.setFromSpherical(sph);
        cam.position.copy(target).add(offset);
        lv3dStage.controls.update();
    });

    function onEnd(e) {
        if (!dragging) return;
        dragging = false;
        try { ball.releasePointerCapture(e.pointerId); } catch (err) {}
        if (!moved) {
            const rect = canvas.getBoundingClientRect();
            const px = ((e.clientX - rect.left) / rect.width) * canvas.width;
            const py = ((e.clientY - rect.top) / rect.height) * canvas.height;
            let best = null, bestDist = 26;
            lvGizmoAxisPoints.forEach(ax => {
                const d = Math.hypot(px - ax.sx, py - ax.sy);
                if (d < bestDist) { bestDist = d; best = ax; }
            });
            if (best) snapCameraToAxis(best.v[0], best.v[1], best.v[2]);
        }
    }
    ball.addEventListener('pointerup', onEnd);
    ball.addEventListener('pointercancel', onEnd);
    draw3dGizmo(true);
}

function build3dSarnafilTent(THREE, w, d, wallH, roofH, roofColor, hasWalls, wallColor) {
    const grp = new THREE.Group();
    const whiteMat = new THREE.MeshStandardMaterial({ color: roofColor || 0xffffff, roughness: 0.55 });
    const poleMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, metalness: 0.35, roughness: 0.45 });

    const poleGeo = new THREE.CylinderGeometry(0.06, 0.06, wallH, 8);
    [[-w/2+0.12, -d/2+0.12],[w/2-0.12,-d/2+0.12],[-w/2+0.12,d/2-0.12],[w/2-0.12,d/2-0.12]].forEach(p => {
        const pole = new THREE.Mesh(poleGeo, poleMat);
        pole.position.set(p[0], wallH / 2, p[1]); pole.castShadow = true; grp.add(pole);
    });

    if (hasWalls) {
        const body = new THREE.Mesh(new THREE.BoxGeometry(w - 0.16, wallH - 0.08, d - 0.16), new THREE.MeshStandardMaterial({ color: wallColor || 0xf8fafc, roughness: 0.8 }));
        body.position.set(0, (wallH - 0.08) / 2, 0); body.castShadow = true; body.receiveShadow = true; grp.add(body);
    } else {
        const rim = new THREE.Mesh(new THREE.BoxGeometry(w, 0.35, d), whiteMat);
        rim.position.set(0, wallH - 0.18, 0); grp.add(rim);
    }

    const radius = Math.hypot(w, d) / 2;
    const roof = new THREE.Mesh(new THREE.ConeGeometry(radius, roofH, 4), whiteMat);
    roof.rotation.y = Math.PI / 4;
    roof.position.set(0, wallH + roofH / 2 - 0.05, 0);
    roof.castShadow = true;
    grp.add(roof);
    return grp;
}

// White Stretch Spandex Futura Banquet Chair Model (Matches Photo 100%)
function makeFuturaChairParts(THREE) {
    const skirtGeo = new THREE.CylinderGeometry(0.24, 0.28, 0.44, 4);
    const cushGeo  = new THREE.BoxGeometry(0.45, 0.08, 0.44);
    const backGeo  = new THREE.BoxGeometry(0.42, 0.50, 0.08);
    const archGeo  = new THREE.BoxGeometry(0.32, 0.12, 0.48);

    const stretchMat = new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.55 });
    const shadeMat   = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, roughness: 0.65 });
    const legTipMat  = new THREE.MeshStandardMaterial({ color: 0xdbeafe, roughness: 0.8 });

    return function spawnChair(lx, lz, chairIdx, itemId) {
        const ch = new THREE.Group();

        // Fitted white stretch spandex skirt (rotated 45deg square taper)
        const skirt = new THREE.Mesh(skirtGeo, shadeMat);
        skirt.rotation.y = Math.PI / 4;
        skirt.position.set(0, 0.22, 0);
        skirt.castShadow = true;
        ch.add(skirt);

        // Subtle arched dark-shadow cutout hint under skirt
        const arch = new THREE.Mesh(archGeo, legTipMat);
        arch.position.set(0, 0.06, 0);
        ch.add(arch);

        // Padded white seat cushion
        const cush = new THREE.Mesh(cushGeo, stretchMat);
        cush.position.set(0, 0.46, 0);
        cush.castShadow = true;
        ch.add(cush);

        // Tall rounded/curved angled backrest (facing -Z toward stage by default)
        const back = new THREE.Mesh(backGeo, stretchMat);
        back.position.set(0, 0.72, 0.19);
        back.rotation.x = 0.14;
        back.castShadow = true;
        ch.add(back);

        ch.position.set(lx, 0, lz);
        ch.traverse(m => {
            if (m.isMesh) { m.userData.chairIdx = chairIdx; m.userData.lvItemId = itemId; }
        });
        return ch;
    };
}

function buildJxJatimExpo3d(THREE, rw, rh) {
    const jxGrp = new THREE.Group();
    const ox = -rw / 2, oz = -rh / 2;

    // Concrete Hall Floor cleanly separated above base ground (top at y=0.045)
    const hallFloorMat = new THREE.MeshStandardMaterial({
        color: 0xffffff, roughness: 0.88,
        polygonOffset: true, polygonOffsetFactor: 1, polygonOffsetUnits: 1
    });
    const hallFloor = new THREE.Mesh(new THREE.BoxGeometry(37, 0.04, 108), hallFloorMat);
    hallFloor.position.set(ox + 8 + 18.5, 0.025, oz + 10 + 54);
    hallFloor.receiveShadow = true;
    jxGrp.add(hallFloor);

    // HD Upgraded Permanent Stage Hall B (36m x 5.5m, facing +X into Hall B)
    const permStageGrp = new THREE.Group();
    const psAniso = (lv3dStage && lv3dStage.getMaxAnisotropy) ? lv3dStage.getMaxAnisotropy() : 4;
    const psDeckMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.78 });
    const psSkirtMat = new THREE.MeshStandardMaterial({ color: 0x09090b, roughness: 0.9 });
    const psTrimMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.8, roughness: 0.25 });
    const psTrussMat = new THREE.MeshStandardMaterial({ color: 0xd4d8e0, metalness: 0.72, roughness: 0.28 });

    const psDeck = new THREE.Mesh(new THREE.BoxGeometry(5.5, 0.22, 36), psDeckMat);
    psDeck.position.set(0, 1.24, 0); psDeck.castShadow = true; psDeck.receiveShadow = true; permStageGrp.add(psDeck);
    const psSkirt = new THREE.Mesh(new THREE.BoxGeometry(5.35, 1.13, 35.85), psSkirtMat);
    psSkirt.position.set(0, 0.565, 0); psSkirt.castShadow = true; permStageGrp.add(psSkirt);
    const psNosing = new THREE.Mesh(new THREE.BoxGeometry(5.56, 0.08, 36.06), psTrimMat);
    psNosing.position.set(0, 1.18, 0); permStageGrp.add(psNosing);

    // Dual wing stairs (north & south)
    [-16.2, 16.2].forEach(sz => {
        for (let s = 0; s < 4; s++) {
            const st = new THREE.Mesh(new THREE.BoxGeometry(1.1, 0.16, 1.4), psTrimMat);
            st.position.set(3.25 - s * 0.2, 0.25 + s * 0.28, sz);
            permStageGrp.add(st);
        }
    });

    // Proscenium truss portal & rear wall
    const psRigY = 7.4;
    [[-2.4, -17], [2.4, -17], [-2.4, 17], [2.4, 17], [2.4, -7], [2.4, 7]].forEach(p => {
        addBoxTrussSpan(THREE, permStageGrp, p[0], 1.35, p[1], p[0], psRigY, p[1], 0.44, psTrussMat, lvHdMode);
    });
    addBoxTrussSpan(THREE, permStageGrp, 2.4, psRigY, -17, 2.4, psRigY, 17, 0.44, psTrussMat, lvHdMode);
    addBoxTrussSpan(THREE, permStageGrp, -2.4, psRigY, -17, -2.4, psRigY, 17, 0.44, psTrussMat, lvHdMode);
    const psBackWall = new THREE.Mesh(new THREE.BoxGeometry(0.18, 5.6, 35), psSkirtMat);
    psBackWall.position.set(-2.55, 1.35 + 2.8, 0); permStageGrp.add(psBackWall);

    // Hall B Giant Main LED Backdrop + Twin Wing IMAG Screens facing +X
    const psCustomStage = (lvState.items || []).find(it => it.type === 'stage' && it.ledPhoto);
    const psLedTex = psCustomStage ? getCustomWebpLedTexture(THREE, psCustomStage.ledPhoto, psAniso) : getStageLedTexture(THREE, psAniso);
    const psLedMat = new THREE.MeshStandardMaterial({
        map: psLedTex, emissive: 0xffffff, emissiveMap: psLedTex, emissiveIntensity: 0.72, roughness: 0.25
    });
    const psMainLedFrame = new THREE.Mesh(new THREE.BoxGeometry(0.24, 4.4, 14.4), psDeckMat);
    psMainLedFrame.position.set(-2.15, 1.35 + 2.6, 0); permStageGrp.add(psMainLedFrame);
    const psMainLed = new THREE.Mesh(new THREE.PlaneGeometry(14, 4.0), psLedMat);
    psMainLed.rotation.y = Math.PI / 2;
    psMainLed.position.set(-2.01, 1.35 + 2.6, 0); permStageGrp.add(psMainLed);

    [-11.5, 11.5].forEach(iz => {
        const imF = new THREE.Mesh(new THREE.BoxGeometry(0.2, 3.6, 4.4), psDeckMat);
        imF.position.set(-1.6, 1.35 + 2.5, iz); permStageGrp.add(imF);
        const imS = new THREE.Mesh(new THREE.PlaneGeometry(4.0, 3.2), psLedMat);
        imS.rotation.y = Math.PI / 2;
        imS.position.set(-1.48, 1.35 + 2.5, iz); permStageGrp.add(imS);
    });

    // Flown Line Array PA speakers & subwoofers on front corners
    const psCabGeo = new THREE.BoxGeometry(0.65, 0.35, 1.0);
    const psSpkMat = new THREE.MeshStandardMaterial({ color: 0x27272a });
    [-16.2, 16.2].forEach(pz2 => {
        for (let a = 0; a < (lvHdMode ? 6 : 4); a++) {
            const c = new THREE.Mesh(psCabGeo, psSpkMat);
            c.position.set(2.5 + a * 0.04, psRigY - 0.55 - a * 0.38, pz2);
            c.rotation.z = -a * 0.07;
            permStageGrp.add(c);
        }
        const sub = new THREE.Mesh(new THREE.BoxGeometry(1.0, 1.2, 1.5), psSkirtMat);
        sub.position.set(2.85, 0.6, pz2); permStageGrp.add(sub);
    });

    if (lvHdMode) {
        for (let li = 0; li < 8; li++) {
            const lz = -13 + (li / 7) * 26;
            const lamp = new THREE.Mesh(new THREE.BoxGeometry(0.32, 0.36, 0.32), psDeckMat);
            lamp.position.set(2.2, psRigY - 0.35, lz);
            permStageGrp.add(lamp);
        }
    }

    permStageGrp.position.set(ox + 5.75, 0, oz + 65);
    jxGrp.add(permStageGrp);

    const psSprite = buyleMakeTextSprite('PERMANENT STAGE', '320 m² (Hall B)', '#1e3a8a', '#ffffff', 6.4, 1.9);
    psSprite.position.set(ox + 5.75, 8.6, oz + 65);
    psSprite.userData.isInfoSprite = true;
    psSprite.visible = lvShow3dLabels;
    jxGrp.add(psSprite);

    [[6.5, '#fef08a', 'MEETING ROOM SELATAN (270m²)'], [121.5, '#fef08a', 'MEETING ROOM UTARA (270m²)']].forEach(mr => {
        const box = new THREE.Mesh(new THREE.BoxGeometry(37, 4.2, 7), new THREE.MeshStandardMaterial({ color: 0xfde047, roughness: 0.7 }));
        box.position.set(ox + 26.5, 2.1, oz + mr[0]);
        jxGrp.add(box);
        const sp = buyleMakeTextSprite(mr[2], '', '#fef08a', '#0f172a', 8.2, 1.9);
        sp.position.set(ox + 26.5, 5.4, oz + mr[0]);
        sp.userData.hideInFirst = true;
        sp.userData.isInfoSprite = true;
        sp.visible = lvShow3dLabels && lv3dCamMode !== 'first';
        jxGrp.add(sp);
    });

    [28.5, 100.5].forEach(cz => {
        const wing = new THREE.Mesh(new THREE.BoxGeometry(7.5, 3.8, 33), new THREE.MeshStandardMaterial({ color: 0xfef08a, roughness: 0.7 }));
        wing.position.set(ox + 48.75, 1.9, oz + cz);
        jxGrp.add(wing);
    });
    const lobby = new THREE.Mesh(new THREE.BoxGeometry(8, 0.05, 39), new THREE.MeshStandardMaterial({ color: 0xe2e8f0 }));
    lobby.position.set(ox + 49, 0.03, oz + 64.5);
    jxGrp.add(lobby);

    [
        ['HALL C', '1.440 m² (36×40m)', 28],
        ['HALL B', '1.600 m² (40×40m)', 65],
        ['HALL A', '1.440 m² (36×40m)', 101]
    ].forEach(h => {
        const hSp = buyleMakeTextSprite(h[0], h[1], '#f1f5f9', '#475569', 7.2, 1.9);
        hSp.position.set(ox + 26.5, 2.2, oz + h[2]);
        hSp.userData.hideInFirst = true;
        hSp.userData.isInfoSprite = true;
        hSp.visible = lvShow3dLabels && lv3dCamMode !== 'first';
        jxGrp.add(hSp);
    });

    const mezMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.6, transparent: true, opacity: 0.92 });
    const railMat = new THREE.MeshStandardMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.35 });

    const mSouth = new THREE.Mesh(new THREE.BoxGeometry(44, 0.35, 10), mezMat);
    mSouth.position.set(ox + 29, 5.02, oz + 7.5); jxGrp.add(mSouth);
    const mEast = new THREE.Mesh(new THREE.BoxGeometry(8.5, 0.35, 105), mezMat);
    mEast.position.set(ox + 48.25, 5.02, oz + 64.5); jxGrp.add(mEast);
    const mNorth = new THREE.Mesh(new THREE.BoxGeometry(44, 0.35, 8), new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.7 }));
    mNorth.position.set(ox + 29, 5.02, oz + 121); jxGrp.add(mNorth);
    const eastRail = new THREE.Mesh(new THREE.BoxGeometry(0.15, 1.1, 105), railMat);
    eastRail.position.set(ox + 44.1, 5.75, oz + 64.5); jxGrp.add(eastRail);

    const archMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, transparent: true, opacity: 0.3 });
    for (let z = 14; z <= 114; z += 20) {
        const arch = new THREE.Mesh(new THREE.TorusGeometry(27, 0.45, 8, 28, Math.PI), archMat);
        arch.position.set(0, 0, oz + z); jxGrp.add(arch);
    }
    lv3dStage.group.add(jxGrp);
}

function getPerforatedBarricadeTexture(THREE, variant, maxAniso) {
    const key = variant + '_' + (maxAniso || 2);
    if (lvBarricadeTexCache[key]) return lvBarricadeTexCache[key];

    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 512;
    const ctx = c.getContext('2d');
    ctx.clearRect(0, 0, 512, 512);

    // Base metal sheet
    ctx.fillStyle = variant === 'grey' ? '#d4d8df' : '#18181b';
    ctx.fillRect(0, 0, 512, 512);

    // Subtle metallic cross sheen
    const grad = ctx.createLinearGradient(0, 0, 512, 512);
    if (variant === 'grey') {
        grad.addColorStop(0, 'rgba(255,255,255,0.28)');
        grad.addColorStop(0.5, 'rgba(148,163,184,0.12)');
        grad.addColorStop(1, 'rgba(226,232,240,0.28)');
    } else {
        grad.addColorStop(0, 'rgba(255,255,255,0.06)');
        grad.addColorStop(1, 'rgba(0,0,0,0.25)');
    }
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 512, 512);

    // Punch crisp square/round perforation holes like Mojo Crowd Barricade (Image 3)
    const pad = 26, cols = 22, rows = 22;
    const cellW = (512 - pad * 2) / cols;
    const cellH = (512 - pad * 2) / rows;
    ctx.globalCompositeOperation = 'destination-out';
    for (let r = 0; r < rows; r++) {
        // Leave solid middle structural band across horizontal middle
        if (r === 10 || r === 11) continue;
        for (let col = 0; col < cols; col++) {
            // Leave solid vertical center structural rib
            if (col === 10 || col === 11) continue;
            const hx = pad + col * cellW + cellW * 0.22;
            const hy = pad + r * cellH + cellH * 0.22;
            ctx.fillRect(hx, hy, cellW * 0.56, cellH * 0.56);
        }
    }
    ctx.globalCompositeOperation = 'source-over';

    const tex = new THREE.CanvasTexture(c);
    tex.anisotropy = maxAniso || 4;
    tex.needsUpdate = true;
    lvBarricadeTexCache[key] = tex;
    return tex;
}

function build3dMojoBarricade(THREE, iw, id, variant, maxAniso) {
    const grp = new THREE.Group();
    const isGrey = (variant === 'grey');
    const span = Math.max(iw, id);
    const panelCount = Math.max(1, Math.min(48, Math.round(span / 1.05)));
    const pw = span / panelCount;

    const frameMat = new THREE.MeshStandardMaterial({
        color: isGrey ? 0xcbd5e1 : 0x111827,
        roughness: isGrey ? 0.32 : 0.52,
        metalness: isGrey ? 0.65 : 0.35
    });
    const deckMat = new THREE.MeshStandardMaterial({
        color: isGrey ? 0xdbe2ea : 0x27272a,
        roughness: isGrey ? 0.42 : 0.68,
        metalness: isGrey ? 0.45 : 0.22,
        polygonOffset: true, polygonOffsetFactor: -1
    });
    const pinMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.85, roughness: 0.2 });
    const meshTex = getPerforatedBarricadeTexture(THREE, variant, maxAniso);
    const perfMat = new THREE.MeshStandardMaterial({
        map: meshTex,
        alphaTest: 0.42,
        transparent: true,
        side: THREE.DoubleSide,
        roughness: isGrey ? 0.38 : 0.55,
        metalness: isGrey ? 0.55 : 0.28
    });

    const wallH = 1.12;
    const stepD = Math.min(0.62, Math.max(0.45, Math.min(iw, id) * 0.55));
    const backD = Math.min(0.48, Math.max(0.35, Math.min(iw, id) * 0.42));

    // Shared geometries across all panels for crisp 60fps performance
    const stileGeo = new THREE.BoxGeometry(0.042, wallH, 0.045);
    const midVGeo = new THREE.BoxGeometry(0.032, wallH - 0.06, 0.036);
    const hBarGeo = new THREE.BoxGeometry(pw, 0.04, 0.045);
    const topRailGeo = new THREE.CylinderGeometry(0.036, 0.036, pw, 12);
    const panelGeo = new THREE.PlaneGeometry(pw - 0.04, wallH - 0.06);
    const stepGeo = new THREE.BoxGeometry(pw - 0.015, 0.026, stepD);
    const lipGeo = new THREE.BoxGeometry(pw - 0.015, 0.022, 0.07);
    const sideArmGeo = new THREE.BoxGeometry(0.036, 0.032, stepD + backD);
    const rearRailGeo = new THREE.BoxGeometry(pw, 0.036, 0.036);
    const braceLen = Math.sqrt(0.66 * 0.66 + (backD - 0.05) * (backD - 0.05));
    const braceGeo = new THREE.BoxGeometry(0.032, braceLen, 0.032);
    const braceAngle = Math.atan2(backD - 0.05, 0.66);
    const pinGeo = new THREE.CylinderGeometry(0.012, 0.012, 0.07, 8);

    const innerGrp = new THREE.Group();
    for (let i = 0; i < panelCount; i++) {
        const px = -span / 2 + (i + 0.5) * pw;
        const unit = new THREE.Group();

        // Perforated vertical screen
        const scr = new THREE.Mesh(panelGeo, perfMat);
        scr.position.set(0, wallH / 2 + 0.02, 0);
        scr.castShadow = true;
        unit.add(scr);

        // Outer stiles & center mullion
        const sL = new THREE.Mesh(stileGeo, frameMat); sL.position.set(-pw / 2 + 0.021, wallH / 2 + 0.02, 0); sL.castShadow = true;
        const sR = new THREE.Mesh(stileGeo, frameMat); sR.position.set(pw / 2 - 0.021, wallH / 2 + 0.02, 0); sR.castShadow = true;
        const mV = new THREE.Mesh(midVGeo, frameMat); mV.position.set(0, wallH / 2 + 0.02, 0);
        unit.add(sL, sR, mV);

        // Horizontal crossbars
        const bBot = new THREE.Mesh(hBarGeo, frameMat); bBot.position.set(0, 0.04, 0);
        const bMid = new THREE.Mesh(hBarGeo, frameMat); bMid.position.set(0, wallH * 0.52, 0);
        unit.add(bBot, bMid);

        // Top cylindrical rolled handrail
        const topRail = new THREE.Mesh(topRailGeo, frameMat);
        topRail.rotation.z = Math.PI / 2;
        topRail.position.set(0, wallH + 0.035, 0);
        topRail.castShadow = true;
        unit.add(topRail);

        // Chrome interlocking studs on side edge
        const pinTop = new THREE.Mesh(pinGeo, pinMat);
        pinTop.rotation.z = Math.PI / 2;
        pinTop.position.set(-pw / 2 - 0.015, wallH + 0.03, 0);
        unit.add(pinTop);

        // Front crowd footplate + beveled front edge (facing +Z)
        const step = new THREE.Mesh(stepGeo, deckMat);
        step.position.set(0, 0.022, stepD / 2 + 0.02);
        step.receiveShadow = true;
        unit.add(step);

        const lip = new THREE.Mesh(lipGeo, deckMat);
        lip.position.set(0, 0.015, stepD + 0.045);
        lip.rotation.x = 0.25;
        unit.add(lip);

        // Base side rails (front-to-back) & rear ground rail
        const armL = new THREE.Mesh(sideArmGeo, frameMat); armL.position.set(-pw / 2 + 0.02, 0.018, (stepD - backD) / 2);
        const armR = new THREE.Mesh(sideArmGeo, frameMat); armR.position.set(pw / 2 - 0.02, 0.018, (stepD - backD) / 2);
        const rearBar = new THREE.Mesh(rearRailGeo, frameMat); rearBar.position.set(0, 0.018, -backD);
        unit.add(armL, armR, rearBar);

        // Rear diagonal A-frame support braces (left & center)
        [-pw * 0.32, pw * 0.32].forEach(bx => {
            const br = new THREE.Mesh(braceGeo, frameMat);
            br.position.set(bx, 0.36, -backD * 0.48);
            br.rotation.x = braceAngle;
            br.castShadow = true;
            unit.add(br);
        });

        unit.position.set(px, 0, 0);
        innerGrp.add(unit);
    }

    if (id > iw) innerGrp.rotation.y = Math.PI / 2;
    grp.add(innerGrp);
    return grp;
}

let cachedChairSpawner = null;

function getCustomWebpLedTexture(THREE, dataUrl, maxAniso) {
    const key = dataUrl + '_' + (maxAniso || 4);
    if (lvStageCustomTexCache[key]) return lvStageCustomTexCache[key];

    const c = document.createElement('canvas');
    c.width = 512; c.height = 288;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#09090b'; ctx.fillRect(0, 0, 512, 288);

    const tex = new THREE.CanvasTexture(c);
    tex.anisotropy = maxAniso || 4;
    if (THREE.SRGBColorSpace) tex.colorSpace = THREE.SRGBColorSpace;

    const img = new Image();
    img.onload = function () {
        c.width = Math.min(1280, img.width || 1024);
        c.height = Math.min(720, img.height || 576);
        const cx = c.getContext('2d');
        cx.imageSmoothingEnabled = true;
        cx.imageSmoothingQuality = 'high';
        cx.drawImage(img, 0, 0, c.width, c.height);
        tex.needsUpdate = true;
        if (lv3dStage) lv3dStage.renderOnce();
    };
    img.src = dataUrl;

    lvStageCustomTexCache[key] = tex;
    return tex;
}

function getFohConsoleTexture(THREE, maxAniso) {
    if (lvFohConsoleTexCache) return lvFohConsoleTexCache;
    const c = document.createElement('canvas');
    c.width = 1024; c.height = 512;
    const ctx = c.getContext('2d');

    ctx.fillStyle = '#0f172a';
    ctx.fillRect(0, 0, 1024, 512);

    // Top 2 tilted touchscreen monitor graphics inside mixer
    [120, 550].forEach((sx, idx) => {
        ctx.fillStyle = '#020617';
        ctx.fillRect(sx, 28, 350, 150);
        ctx.strokeStyle = '#38bdf8'; ctx.lineWidth = 4;
        ctx.strokeRect(sx, 28, 350, 150);
        for (let b = 0; b < 16; b++) {
            const h = 30 + ((b * 19 + idx * 41) % 95);
            ctx.fillStyle = b % 4 === 0 ? '#b4e33d' : (b % 2 === 0 ? '#38bdf8' : '#22c55e');
            ctx.fillRect(sx + 18 + b * 20, 165 - h, 12, h);
        }
    });

    // 24 Channel Faders + Scribble Strips + Rotary EQ Pots
    for (let ch = 0; ch < 24; ch++) {
        const fx = 34 + ch * 40;
        // Color scribble LCD strip
        ctx.fillStyle = ch < 8 ? '#38bdf8' : (ch < 16 ? '#4ade80' : '#f59e0b');
        ctx.fillRect(fx, 210, 28, 18);
        // Encoder pots
        ctx.fillStyle = '#64748b';
        ctx.beginPath(); ctx.arc(fx + 14, 248, 8, 0, Math.PI * 2); ctx.fill();
        ctx.beginPath(); ctx.arc(fx + 14, 274, 8, 0, Math.PI * 2); ctx.fill();
        // Fader slot & knob
        ctx.fillStyle = '#020617';
        ctx.fillRect(fx + 10, 300, 8, 165);
        const knobY = 320 + ((ch * 29) % 110);
        ctx.fillStyle = ch >= 20 ? '#ef4444' : '#e2e8f0';
        ctx.fillRect(fx + 3, knobY, 22, 16);
    }

    const tex = new THREE.CanvasTexture(c);
    tex.anisotropy = maxAniso || 4;
    tex.needsUpdate = true;
    lvFohConsoleTexCache = tex;
    return tex;
}

function getFacilityPatternTexture(THREE, kind, maxAniso) {
    const key = kind + '_' + (maxAniso || 2);
    if (lvFacilityTexCache[key]) return lvFacilityTexCache[key];

    const c = document.createElement('canvas');
    c.width = 512; c.height = 512;
    const ctx = c.getContext('2d');

    if (kind === 'parkir') {
        ctx.fillStyle = '#475569'; ctx.fillRect(0, 0, 512, 512);
        // Crisp asphalt speckles
        ctx.fillStyle = 'rgba(15,23,42,0.18)';
        for (let i = 0; i < 450; i++) ctx.fillRect((i * 73) % 512, (i * 137) % 512, 3, 3);
        ctx.strokeStyle = '#f8fafc'; ctx.lineWidth = 8;
        for (let x = 64; x <= 448; x += 96) {
            ctx.beginPath(); ctx.moveTo(x, 20); ctx.lineTo(x, 195); ctx.stroke();
            ctx.beginPath(); ctx.moveTo(x, 317); ctx.lineTo(x, 492); ctx.stroke();
        }
        ctx.fillStyle = '#facc15';
        ctx.fillRect(0, 248, 512, 16);
    } else if (kind === 'titik_kumpul') {
        ctx.fillStyle = '#15803d'; ctx.fillRect(0, 0, 512, 512);
        ctx.strokeStyle = '#ffffff'; ctx.lineWidth = 18;
        ctx.strokeRect(18, 18, 476, 476);
        ctx.beginPath(); ctx.arc(256, 256, 95, 0, Math.PI * 2); ctx.stroke();
        // Four inward evacuation arrows
        ctx.fillStyle = '#ffffff';
        [[256, 55, 0], [457, 256, Math.PI / 2], [256, 457, Math.PI], [55, 256, -Math.PI / 2]].forEach(a => {
            ctx.save(); ctx.translate(a[0], a[1]); ctx.rotate(a[2]);
            ctx.beginPath(); ctx.moveTo(0, 75); ctx.lineTo(-28, 25); ctx.lineTo(-10, 25); ctx.lineTo(-10, -25); ctx.lineTo(10, -25); ctx.lineTo(10, 25); ctx.lineTo(28, 25); ctx.closePath(); ctx.fill();
            ctx.restore();
        });
    } else if (kind === 'jalur_evakuasi') {
        ctx.fillStyle = '#16a34a'; ctx.fillRect(0, 0, 512, 512);
        ctx.fillStyle = '#ffffff';
        ctx.fillRect(0, 12, 512, 22); ctx.fillRect(0, 478, 512, 22);
        for (let cx = 65; cx <= 450; cx += 130) {
            ctx.beginPath();
            ctx.moveTo(cx + 45, 256); ctx.lineTo(cx - 25, 136); ctx.lineTo(cx + 15, 136);
            ctx.lineTo(cx + 85, 256); ctx.lineTo(cx + 15, 376); ctx.lineTo(cx - 25, 376);
            ctx.closePath(); ctx.fill();
        }
    } else if (kind === 'difabel') {
        ctx.fillStyle = '#0284c7'; ctx.fillRect(0, 0, 512, 512);
        ctx.strokeStyle = '#ffffff'; ctx.lineWidth = 22;
        ctx.strokeRect(20, 20, 472, 472);
        ctx.fillStyle = '#ffffff';
        ctx.beginPath(); ctx.arc(245, 130, 32, 0, Math.PI * 2); ctx.fill();
        ctx.lineCap = 'round';
        ctx.beginPath(); ctx.moveTo(235, 175); ctx.lineTo(235, 290); ctx.lineTo(340, 290); ctx.lineTo(375, 385); ctx.stroke();
        ctx.beginPath(); ctx.moveTo(235, 225); ctx.lineTo(325, 225); ctx.stroke();
        ctx.beginPath(); ctx.arc(225, 320, 88, 0.2 * Math.PI, 1.45 * Math.PI); ctx.stroke();
    }

    const tex = new THREE.CanvasTexture(c);
    tex.anisotropy = maxAniso || 4;
    tex.needsUpdate = true;
    lvFacilityTexCache[key] = tex;
    return tex;
}

function build3dFohBooth(THREE, iw, id, isHd, maxAniso) {
    const grp = new THREE.Group();
    const platH = 0.78;
    const metalMat = new THREE.MeshStandardMaterial({ color: 0x334155, roughness: 0.55, metalness: 0.45 });
    const deckMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.8 });
    const trimMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.75, roughness: 0.25 });
    const hazardMat = new THREE.MeshStandardMaterial({ color: 0xfacc15, roughness: 0.5 });
    const darkMat = new THREE.MeshStandardMaterial({ color: 0x09090b, roughness: 0.7 });

    // Modular elevated FOH riser platform + yellow safety hazard rim + rear access step
    const base = new THREE.Mesh(new THREE.BoxGeometry(iw, platH - 0.1, id), metalMat);
    base.position.set(0, (platH - 0.1) / 2, 0); base.castShadow = true; base.receiveShadow = true; grp.add(base);
    const topDeck = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.04, 0.1, id + 0.04), deckMat);
    topDeck.position.set(0, platH - 0.05, 0); topDeck.receiveShadow = true; grp.add(topDeck);
    const hazStripe = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.08, 0.09, id + 0.08), hazardMat);
    hazStripe.position.set(0, platH - 0.12, 0); grp.add(hazStripe);

    // Rear access step
    const step = new THREE.Mesh(new THREE.BoxGeometry(Math.min(1.4, iw * 0.35), 0.38, 0.55), trimMat);
    step.position.set(0, 0.19, id / 2 + 0.27); grp.add(step);

    // Perimeter pipe safety guardrails (Left, Right, Rear, and Open Front)
    const railH = 0.95;
    const postGeo = new THREE.CylinderGeometry(0.03, 0.03, railH, 8);
    [[-iw/2 + 0.1, -id/2 + 0.1], [iw/2 - 0.1, -id/2 + 0.1], [-iw/2 + 0.1, id/2 - 0.1], [iw/2 - 0.1, id/2 - 0.1]].forEach(p => {
        const post = new THREE.Mesh(postGeo, trimMat);
        post.position.set(p[0], platH + railH / 2, p[1]); grp.add(post);
    });
    const rL = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.04, id - 0.2), trimMat); rL.position.set(-iw/2 + 0.1, platH + railH, 0); grp.add(rL);
    const rR = new THREE.Mesh(new THREE.BoxGeometry(0.04, 0.04, id - 0.2), trimMat); rR.position.set(iw/2 - 0.1, platH + railH, 0); grp.add(rR);
    const rB = new THREE.Mesh(new THREE.BoxGeometry(iw - 0.2, 0.04, 0.04), trimMat); rB.position.set(0, platH + railH, id/2 - 0.1); grp.add(rB);

    // Sarnafil FOH White Canopy Tent overhead
    const fohTent = build3dSarnafilTent(THREE, iw, id, 2.7, 1.35, 0xffffff, false);
    fohTent.position.y = platH; grp.add(fohTent);

    // Dual Sound & DMX Lighting Mixing Desk facing stage (-Z)
    const deskW = Math.min(iw * 0.72, 4.4);
    const desk = new THREE.Mesh(new THREE.BoxGeometry(deskW, 0.88, 0.95), darkMat);
    desk.position.set(0, platH + 0.44, -id * 0.12); desk.castShadow = true; grp.add(desk);

    const mixTex = getFohConsoleTexture(THREE, maxAniso);
    const mixMat = new THREE.MeshStandardMaterial({ map: mixTex, emissive: 0xffffff, emissiveMap: mixTex, emissiveIntensity: 0.42, roughness: 0.3 });
    const audioConsole = new THREE.Mesh(new THREE.BoxGeometry(deskW * 0.56, 0.14, 0.75), mixMat);
    audioConsole.position.set(-deskW * 0.18, platH + 0.94, -id * 0.12);
    audioConsole.rotation.x = 0.22; grp.add(audioConsole);

    // DMX Lighting Console right beside Audio Mixer
    const dmxScreen = new THREE.Mesh(new THREE.BoxGeometry(deskW * 0.34, 0.26, 0.58), mixMat);
    dmxScreen.position.set(deskW * 0.28, platH + 0.97, -id * 0.12);
    dmxScreen.rotation.x = 0.28; grp.add(dmxScreen);

    // Twin Studio Nearfield Monitors + Outboard Processing Flightcase + 2 Engineer Stools
    const spkMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.4 });
    [-deskW * 0.48, deskW * 0.48].forEach(sx => {
        const spk = new THREE.Mesh(new THREE.BoxGeometry(0.28, 0.42, 0.28), spkMat);
        spk.position.set(sx, platH + 1.09, -id * 0.14); grp.add(spk);
    });
    const rack = new THREE.Mesh(new THREE.BoxGeometry(0.65, 0.75, 0.65), metalMat);
    rack.position.set(-deskW * 0.42, platH + 0.375, id * 0.18); grp.add(rack);

    if (isHd) {
        [-deskW * 0.2, deskW * 0.22].forEach(cx2 => {
            const seat = new THREE.Mesh(new THREE.CylinderGeometry(0.24, 0.24, 0.08, 10), metalMat);
            seat.position.set(cx2, platH + 0.62, id * 0.18); grp.add(seat);
            const stem = new THREE.Mesh(new THREE.CylinderGeometry(0.04, 0.16, 0.62, 8), trimMat);
            stem.position.set(cx2, platH + 0.31, id * 0.18); grp.add(stem);
        });
        // Roof front follow-spot / work lamps
        [-iw * 0.25, iw * 0.25].forEach(lx => {
            const fSpot = new THREE.Mesh(new THREE.CylinderGeometry(0.11, 0.16, 0.45, 8), darkMat);
            fSpot.rotation.x = Math.PI / 2.4;
            fSpot.position.set(lx, platH + 2.55, -id * 0.42); grp.add(fSpot);
        });
    }

    return { grp, topY: platH + 4.35 };
}

function getStageLedTexture(THREE, maxAniso) {
    if (lvStageLedTexCache) return lvStageLedTexCache;
    const c = document.createElement('canvas');
    c.width = 1024; c.height = 512;
    const ctx = c.getContext('2d');

    const bg = ctx.createLinearGradient(0, 0, 1024, 512);
    bg.addColorStop(0, '#09090b');
    bg.addColorStop(0.5, '#0f172a');
    bg.addColorStop(1, '#09090b');
    ctx.fillStyle = bg;
    ctx.fillRect(0, 0, 1024, 512);

    // Stage light rays & graphic eq visual
    const rays = ctx.createRadialGradient(512, 260, 20, 512, 260, 480);
    rays.addColorStop(0, 'rgba(30, 179, 73, 0.55)');
    rays.addColorStop(0.45, 'rgba(56, 189, 248, 0.28)');
    rays.addColorStop(1, 'rgba(15, 23, 42, 0)');
    ctx.fillStyle = rays;
    ctx.fillRect(0, 0, 1024, 512);

    const bars = 28;
    for (let i = 0; i < bars; i++) {
        const bw = 24;
        const bx = 90 + i * 31;
        const bh = 80 + Math.sin(i * 0.55) * 65 + ((i % 3) * 38);
        const grad = ctx.createLinearGradient(0, 450 - bh, 0, 450);
        grad.addColorStop(0, '#b4e33d');
        grad.addColorStop(0.55, '#1eb349');
        grad.addColorStop(1, '#0284c7');
        ctx.fillStyle = grad;
        ctx.fillRect(bx, 450 - bh, bw, bh);
    }

    // Subtle LED pixel cabinet seam lines
    ctx.strokeStyle = 'rgba(255,255,255,0.08)';
    ctx.lineWidth = 2;
    for (let gx = 128; gx < 1024; gx += 128) { ctx.beginPath(); ctx.moveTo(gx, 0); ctx.lineTo(gx, 512); ctx.stroke(); }
    for (let gy = 128; gy < 512; gy += 128) { ctx.beginPath(); ctx.moveTo(0, gy); ctx.lineTo(1024, gy); ctx.stroke(); }

    const tex = new THREE.CanvasTexture(c);
    tex.anisotropy = maxAniso || 4;
    tex.needsUpdate = true;
    lvStageLedTexCache = tex;
    return tex;
}

function addBoxTrussSpan(THREE, parent, x1, y1, z1, x2, y2, z2, size, trussMat, isHd) {
    const dx = x2 - x1, dy = y2 - y1, dz = z2 - z1;
    const len = Math.hypot(dx, dy, dz);
    if (len < 0.05) return;

    const grp = new THREE.Group();
    grp.position.set((x1 + x2) / 2, (y1 + y2) / 2, (z1 + z2) / 2);
    const dir = new THREE.Vector3(dx, dy, dz).normalize();
    const q = new THREE.Quaternion().setFromUnitVectors(new THREE.Vector3(0, 1, 0), dir);
    grp.quaternion.copy(q);

    if (!isHd) {
        const core = new THREE.Mesh(new THREE.BoxGeometry(size, len, size), trussMat);
        core.castShadow = true;
        grp.add(core);
        parent.add(grp);
        return;
    }

    // Extra-detail 4-chord open lattice aluminum box truss + cross braces
    const chordR = Math.max(0.024, size * 0.09);
    const half = size * 0.42;
    const chordGeo = new THREE.CylinderGeometry(chordR, chordR, len, 6);
    [[-half, -half], [half, -half], [-half, half], [half, half]].forEach(c => {
        const post = new THREE.Mesh(chordGeo, trussMat);
        post.position.set(c[0], 0, c[1]);
        post.castShadow = true;
        grp.add(post);
    });

    const bays = Math.max(2, Math.min(20, Math.round(len / (size * 1.15))));
    const bayH = len / bays;
    const rungGeo = new THREE.BoxGeometry(size * 0.88, chordR * 1.3, chordR * 1.3);
    const diagLen = Math.hypot(size * 0.84, bayH);
    const diagGeo = new THREE.BoxGeometry(chordR * 1.1, diagLen, chordR * 1.1);
    const diagAng = Math.atan2(size * 0.84, bayH);

    for (let i = 0; i <= bays; i++) {
        const yPos = -len / 2 + i * bayH;
        const rF = new THREE.Mesh(rungGeo, trussMat); rF.position.set(0, yPos, half);
        const rB = new THREE.Mesh(rungGeo, trussMat); rB.position.set(0, yPos, -half);
        grp.add(rF, rB);
        const rL = new THREE.Mesh(rungGeo, trussMat); rL.rotation.y = Math.PI / 2; rL.position.set(-half, yPos, 0);
        const rR = new THREE.Mesh(rungGeo, trussMat); rR.rotation.y = Math.PI / 2; rR.position.set(half, yPos, 0);
        grp.add(rL, rR);

        if (i < bays) {
            const yc = yPos + bayH / 2;
            const flip = (i % 2 === 0) ? 1 : -1;
            const dF = new THREE.Mesh(diagGeo, trussMat); dF.position.set(0, yc, half); dF.rotation.z = flip * diagAng;
            const dB = new THREE.Mesh(diagGeo, trussMat); dB.position.set(0, yc, -half); dB.rotation.z = -flip * diagAng;
            const dL = new THREE.Mesh(diagGeo, trussMat); dL.position.set(-half, yc, 0); dL.rotation.x = flip * diagAng;
            const dR = new THREE.Mesh(diagGeo, trussMat); dR.position.set(half, yc, 0); dR.rotation.x = -flip * diagAng;
            grp.add(dF, dB, dL, dR);
        }
    }
    parent.add(grp);
}

function build3dRiggingStage(THREE, iw, id, isHd, maxAniso, item) {
    const stg = new THREE.Group();
    const deckH = 1.4, rigH = Math.max(5.8, Math.min(8.2, iw * 0.45));
    const trussMat = new THREE.MeshStandardMaterial({ color: 0xd4d8e0, metalness: 0.72, roughness: 0.28 });
    const deckMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.78 });
    const skirtMat = new THREE.MeshStandardMaterial({ color: 0x09090b, roughness: 0.9 });
    const trimMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.8, roughness: 0.25 });
    const roofMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.65, side: THREE.DoubleSide });
    const spkMat = new THREE.MeshStandardMaterial({ color: 0x27272a, roughness: 0.55 });

    // Main deck + pleated lower stage skirt + brushed aluminum front nosing trim
    const deckTop = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.22, id), deckMat);
    deckTop.position.set(0, deckH - 0.11, 0); deckTop.castShadow = true; deckTop.receiveShadow = true; stg.add(deckTop);
    const skirt = new THREE.Mesh(new THREE.BoxGeometry(iw - 0.14, deckH - 0.22, id - 0.14), skirtMat);
    skirt.position.set(0, (deckH - 0.22) / 2, 0); skirt.castShadow = true; stg.add(skirt);
    const nosing = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.04, 0.08, id + 0.04), trimMat);
    nosing.position.set(0, deckH - 0.19, 0); stg.add(nosing);

    // Side access staircase with silver safety handrails
    for (let s = 0; s < 5; s++) {
        const stepH = deckH * ((s + 1) / 5);
        const st = new THREE.Mesh(new THREE.BoxGeometry(1.3, 0.16, 0.36), trimMat);
        st.position.set(iw / 2 + 0.68, stepH - 0.08, id * 0.3 - s * 0.38); stg.add(st);
    }
    const rail = new THREE.Mesh(new THREE.BoxGeometry(0.05, 0.05, 2.0), trimMat);
    rail.position.set(iw / 2 + 1.28, deckH * 0.85, id * 0.08);
    rail.rotation.x = 0.62; stg.add(rail);

    // 4 Corner Box Truss Towers + Overhang Front Wing Towers
    const px = iw / 2 - 0.32, pz = id / 2 - 0.32;
    const tSize = isHd ? 0.48 : 0.42;
    const roofY = deckH + rigH;
    [[-px, -pz], [px, -pz], [-px, pz], [px, pz]].forEach(p => {
        addBoxTrussSpan(THREE, stg, p[0], deckH, p[1], p[0], roofY + 0.25, p[1], tSize, trussMat, isHd);
        // Base aluminum stabilizer outrigger pad
        const pad = new THREE.Mesh(new THREE.BoxGeometry(0.75, 0.08, 0.75), trimMat);
        pad.position.set(p[0], deckH + 0.04, p[1]); stg.add(pad);
    });

    // Overhead Truss Perimeter + Interior Lighting Truss Bridges
    addBoxTrussSpan(THREE, stg, -px, roofY, pz, px, roofY, pz, tSize, trussMat, isHd);   // Front truss
    addBoxTrussSpan(THREE, stg, -px, roofY, -pz, px, roofY, -pz, tSize, trussMat, isHd); // Back truss
    addBoxTrussSpan(THREE, stg, -px, roofY, -pz, -px, roofY, pz, tSize, trussMat, isHd); // Left truss
    addBoxTrussSpan(THREE, stg, px, roofY, -pz, px, roofY, pz, tSize, trussMat, isHd);   // Right truss
    addBoxTrussSpan(THREE, stg, -px, roofY - 0.05, 0, px, roofY - 0.05, 0, tSize * 0.8, trussMat, isHd); // Mid lighting truss

    // Pitched / Peaked Concert Roof Canopy + Black Backstage Scrim Curtain (solid opaque divider)
    const ridgeH = 1.05;
    const roofPanel = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.6, 0.22, id + 0.5), roofMat);
    roofPanel.position.set(0, roofY + 0.35, 0); roofPanel.castShadow = true; stg.add(roofPanel);
    const roofPeak = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.2, ridgeH * 0.55, id * 0.55), roofMat);
    roofPeak.position.set(0, roofY + 0.65, 0); stg.add(roofPeak);
    const frontValance = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.6, 0.58, 0.12), skirtMat);
    frontValance.position.set(0, roofY + 0.18, pz + 0.28); stg.add(frontValance);
    const backScrim = new THREE.Mesh(new THREE.BoxGeometry(iw - 0.7, rigH * 0.94, 0.12), skirtMat);
    backScrim.position.set(0, deckH + rigH * 0.47, -pz + 0.08); stg.add(backScrim);

    // Center Main LED Videotron (supports custom auto-WebP upload & custom dimensions) + Wing IMAG
    const customUrl = item && item.ledPhoto;
    const ledTex = customUrl ? getCustomWebpLedTexture(THREE, customUrl, maxAniso) : getStageLedTexture(THREE, maxAniso);
    const ledMat = new THREE.MeshStandardMaterial({
        map: ledTex, emissive: 0xffffff, emissiveMap: ledTex, emissiveIntensity: customUrl ? 0.65 : 0.72, roughness: 0.25
    });
    const ledPctW = Math.max(0.35, Math.min(0.88, Number((item && item.ledScale) || 58) / 100));
    const ledPctH = Math.max(0.35, Math.min(0.85, Number((item && item.ledHScale) || 62) / 100));
    const ledW = iw * ledPctW, ledH = rigH * ledPctH;
    const ledFrame = new THREE.Mesh(new THREE.BoxGeometry(ledW + 0.26, ledH + 0.26, 0.22), deckMat);
    ledFrame.position.set(0, deckH + ledH * 0.5 + 0.6, -pz + 0.32); stg.add(ledFrame);
    const ledScreen = new THREE.Mesh(new THREE.PlaneGeometry(ledW, ledH), ledMat);
    ledScreen.position.set(0, deckH + ledH * 0.5 + 0.6, -pz + 0.45); stg.add(ledScreen);

    if (iw >= 9) {
        const imagW = Math.min(2.2, iw * 0.14), imagH = rigH * 0.5;
        const imagMat = (item && item.ledOnImag === false)
            ? new THREE.MeshStandardMaterial({ map: getStageLedTexture(THREE, maxAniso), emissive: 0xffffff, emissiveMap: getStageLedTexture(THREE, maxAniso), emissiveIntensity: 0.72, roughness: 0.25 })
            : ledMat;
        [-iw * 0.39, iw * 0.39].forEach(ix => {
            const imFrame = new THREE.Mesh(new THREE.BoxGeometry(imagW + 0.16, imagH + 0.16, 0.18), deckMat);
            imFrame.position.set(ix, deckH + imagH * 0.5 + 0.8, -pz * 0.25); stg.add(imFrame);
            const imFace = new THREE.Mesh(new THREE.PlaneGeometry(imagW, imagH), imagMat);
            imFace.position.set(ix, deckH + imagH * 0.5 + 0.8, -pz * 0.25 + 0.1); stg.add(imFace);
        });
    }

    // Flown Curved PA Line-Array Speaker Hangs + Ground Subwoofer Stacks
    const arrayCount = isHd ? 6 : 4;
    const cabGeo = new THREE.BoxGeometry(0.95, 0.34, 0.62);
    [-px - 0.1, px + 0.1].forEach(lx => {
        const bumper = new THREE.Mesh(new THREE.BoxGeometry(1.1, 0.12, 0.8), trussMat);
        bumper.position.set(lx, roofY - 0.35, pz - 0.2); stg.add(bumper);
        for (let a = 0; a < arrayCount; a++) {
            const cab = new THREE.Mesh(cabGeo, spkMat);
            cab.position.set(lx, roofY - 0.62 - a * 0.36, pz - 0.15 + a * 0.04);
            cab.rotation.x = a * 0.08;
            cab.castShadow = true;
            stg.add(cab);
        }
        const sub = new THREE.Mesh(new THREE.BoxGeometry(1.15, 1.15, 0.9), skirtMat);
        sub.position.set(lx, 0.575, pz + 0.15); sub.castShadow = true; stg.add(sub);
    });

    // Overhead Moving-Head Stage Lights (kept forward of IMAG screens cleanly)
    const lightCount = isHd ? 7 : 5;
    const lampBodyGeo = new THREE.BoxGeometry(0.28, 0.34, 0.28);
    const lensMat = new THREE.MeshStandardMaterial({ color: 0xe0f2fe, emissive: 0x38bdf8, emissiveIntensity: 0.9 });
    const coneMat = new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.055, depthWrite: false });
    const beamConeGeo = new THREE.ConeGeometry(0.75, rigH * 0.72, 10, 1, true);

    for (let li = 0; li < lightCount; li++) {
        const lx = -px * 0.74 + (li / (lightCount - 1)) * (px * 1.48);
        const fix = new THREE.Mesh(lampBodyGeo, deckMat);
        fix.position.set(lx, roofY - 0.34, pz - 0.15);
        stg.add(fix);
        const lens = new THREE.Mesh(new THREE.SphereGeometry(0.11, 8, 6), lensMat);
        lens.position.set(lx, roofY - 0.52, pz - 0.15);
        stg.add(lens);
        if (isHd) {
            const beam = new THREE.Mesh(beamConeGeo, coneMat);
            beam.position.set(lx, deckH + rigH * 0.5, pz - 0.45);
            beam.rotation.x = -0.15;
            stg.add(beam);
        }
    }

    if (isHd) {
        const riser = new THREE.Mesh(new THREE.BoxGeometry(Math.min(3.0, iw * 0.26), 0.42, Math.min(2.2, id * 0.32)), spkMat);
        riser.position.set(0, deckH + 0.21, -pz * 0.28); riser.castShadow = true; stg.add(riser);
        const wedgeGeo = new THREE.BoxGeometry(0.58, 0.28, 0.42);
        [-iw * 0.24, -iw * 0.08, iw * 0.08, iw * 0.24].forEach(wx => {
            const w = new THREE.Mesh(wedgeGeo, skirtMat);
            w.position.set(wx, deckH + 0.14, pz - 0.55);
            w.rotation.x = -0.45;
            stg.add(w);
        });
        [-iw * 0.12, iw * 0.12].forEach(mx => {
            const micPole = new THREE.Mesh(new THREE.CylinderGeometry(0.02, 0.02, 1.35, 6), trimMat);
            micPole.position.set(mx, deckH + 0.675, pz - 1.1);
            stg.add(micPole);
        });
    }

    return { stg, topY: roofY + 1.35 };
}

function buildElement3dMesh(THREE, item, rw, rh, floorY, registerChairs = true) {
    const iw = item.wm, id = item.hm;
    const cx = (item.xm + iw / 2) - rw / 2;
    const cz = (item.ym + id / 2) - rh / 2;
    const rotRad = -((Number(item.rot || 0) * Math.PI) / 180);
    const meta = LV_TYPES[item.type] || LV_TYPES.booth;
    let topY = 2.0;
    const objGroup = new THREE.Group();

    const aniso = (lv3dStage && lv3dStage.getMaxAnisotropy) ? lv3dStage.getMaxAnisotropy() : 4;
    if (item.type === 'stage') {
        const builtStage = build3dRiggingStage(THREE, iw, id, lvHdMode, aniso, item);
        objGroup.add(builtStage.stg);
        topY = builtStage.topY;

    } else if (item.type === 'foh') {
        const builtFoh = build3dFohBooth(THREE, iw, id, lvHdMode, aniso);
        objGroup.add(builtFoh.grp);
        topY = builtFoh.topY;

    } else if (item.type === 'tenda') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.5, 1.6, 0xffffff, false));
        topY = 4.5;

    } else if (item.type === 'backstage') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.7, 1.4, 0xffffff, true, 0xe2e8f0));
        topY = 4.5;

    } else if (item.type === 'mushola') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.5, 1.5, 0xffffff, true, 0xf8fafc));
        const carpet = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.2, 0.04, id + 0.2), new THREE.MeshStandardMaterial({ color: 0x15803d, polygonOffset: true, polygonOffsetFactor: -1 }));
        carpet.position.set(0, 0.06, 0); objGroup.add(carpet);
        const dome = new THREE.Mesh(new THREE.SphereGeometry(0.45, 12, 8), new THREE.MeshStandardMaterial({ color: 0x16a34a }));
        dome.position.set(0, 4.1, 0); objGroup.add(dome);
        topY = 4.8;

    } else if (item.type === 'pmi') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.5, 1.4, 0xffffff, true, 0xffffff));
        const redMat = new THREE.MeshStandardMaterial({ color: 0xdc2626 });
        const c1 = new THREE.Mesh(new THREE.BoxGeometry(1.1, 0.32, 0.15), redMat);
        const c2 = new THREE.Mesh(new THREE.BoxGeometry(0.32, 1.1, 0.15), redMat);
        c1.position.set(0, 1.45, id / 2 + 0.02); c2.position.set(0, 1.45, id / 2 + 0.02);
        objGroup.add(c1, c2);
        topY = 4.4;

    } else if (item.type === 'damkar') {
        const truckL = Math.max(iw, id), truckW = Math.min(iw, id);
        const sub = new THREE.Group();
        const redMat = new THREE.MeshStandardMaterial({ color: 0xdc2626, roughness: 0.4 });
        const cabMat = new THREE.MeshStandardMaterial({ color: 0x1e293b });
        const body = new THREE.Mesh(new THREE.BoxGeometry(truckL * 0.65, 2.1, truckW * 0.85), redMat);
        body.position.set(-truckL * 0.14, 1.35, 0); body.castShadow = true; sub.add(body);
        const cab = new THREE.Mesh(new THREE.BoxGeometry(truckL * 0.28, 1.9, truckW * 0.85), redMat);
        cab.position.set(truckL * 0.34, 1.25, 0); cab.castShadow = true; sub.add(cab);
        const windshield = new THREE.Mesh(new THREE.BoxGeometry(0.15, 0.85, truckW * 0.72), cabMat);
        windshield.position.set(truckL * 0.48, 1.55, 0); sub.add(windshield);
        const ladder = new THREE.Mesh(new THREE.BoxGeometry(truckL * 0.52, 0.18, truckW * 0.35), new THREE.MeshStandardMaterial({ color: 0xcbd5e1, metalness: 0.5 }));
        ladder.position.set(-truckL * 0.12, 2.5, 0); sub.add(ladder);
        const beacon = new THREE.Mesh(new THREE.BoxGeometry(0.4, 0.25, 0.7), new THREE.MeshStandardMaterial({ color: 0x3b82f6, emissive: 0x2563eb }));
        beacon.position.set(truckL * 0.34, 2.32, 0); sub.add(beacon);
        const wMat = new THREE.MeshStandardMaterial({ color: 0x18181b });
        const wGeo = new THREE.CylinderGeometry(0.45, 0.45, 0.35, 14);
        [[-truckL*0.3,-truckW*0.42],[-truckL*0.3,truckW*0.42],[truckL*0.3,-truckW*0.42],[truckL*0.3,truckW*0.42]].forEach(wp => {
            const wh = new THREE.Mesh(wGeo, wMat); wh.rotation.x = Math.PI / 2; wh.position.set(wp[0], 0.45, wp[1]); sub.add(wh);
        });
        if (id > iw) sub.rotation.y = Math.PI / 2;
        objGroup.add(sub);
        topY = 3.1;

    } else if (item.type === 'booth') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.3, 1.0, 0xffffff, false));
        const counter = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.85, 0.95, 0.65), new THREE.MeshStandardMaterial({ color: 0xf59e0b }));
        counter.position.set(0, 0.48, id * 0.32); objGroup.add(counter);
        topY = 3.7;

    } else if (item.type === 'gate' || item.type === 'gate_vip') {
        const isVipGate = (item.type === 'gate_vip');
        const gCol = isVipGate ? 0xd97706 : 0x16a34a;
        const gMat = new THREE.MeshStandardMaterial({ color: gCol, roughness: 0.42, metalness: isVipGate ? 0.45 : 0.15 });
        const trussM = new THREE.MeshStandardMaterial({ color: isVipGate ? 0xfbbf24 : 0xd4d8e0, metalness: 0.72, roughness: 0.28 });
        const darkM = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.6 });
        const pilGeo = new THREE.BoxGeometry(0.68, 3.0, Math.min(1.1, id));
        const p1 = new THREE.Mesh(pilGeo, gMat); p1.position.set(-iw/2 + 0.4, 1.5, 0); p1.castShadow = true;
        const p2 = new THREE.Mesh(pilGeo, gMat); p2.position.set(iw/2 - 0.4, 1.5, 0); p2.castShadow = true;
        const header = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.78, Math.min(1.15, id)), darkM);
        header.position.set(0, 3.2, 0); header.castShadow = true; objGroup.add(p1, p2, header);

        // VIP Red Carpet OR Scanner Turnstile Pedestals
        if (isVipGate) {
            const vipCarpet = new THREE.Mesh(new THREE.BoxGeometry(iw - 1.2, 0.03, id + 2.2), new THREE.MeshStandardMaterial({ color: 0xb91c1c, polygonOffset: true, polygonOffsetFactor: -1 }));
            vipCarpet.position.set(0, 0.065, 0); objGroup.add(vipCarpet);
        }
        const lanes = Math.max(2, Math.min(6, Math.floor((iw - 1.2) / 1.4)));
        for (let l = 0; l < lanes; l++) {
            const lx = -iw/2 + 1.0 + (lanes === 1 ? 0 : (l / (lanes - 1)) * (iw - 2.0));
            const ped = new THREE.Mesh(new THREE.BoxGeometry(0.24, 1.02, 0.55), isVipGate ? trussM : darkM);
            ped.position.set(lx, 0.51, 0); objGroup.add(ped);
            if (lvHdMode) {
                const scr = new THREE.Mesh(new THREE.BoxGeometry(0.18, 0.14, 0.14), new THREE.MeshStandardMaterial({ color: 0x38bdf8, emissive: isVipGate ? 0xf59e0b : 0x22c55e, emissiveIntensity: 0.8 }));
                scr.position.set(lx, 1.06, 0.15); objGroup.add(scr);
            }
        }
        topY = 4.0;

    } else if (item.type === 'loket') {
        const bodyMat = new THREE.MeshStandardMaterial({ color: 0x0f766e, roughness: 0.5 });
        const trimMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.55 });
        const glassMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.15, metalness: 0.5 });
        const body = new THREE.Mesh(new THREE.BoxGeometry(iw, 2.55, id * 0.72), trimMat);
        body.position.set(0, 1.275, -id * 0.1); body.castShadow = true; objGroup.add(body);
        const roof = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.35, 0.38, id + 0.25), bodyMat);
        roof.position.set(0, 2.74, 0); roof.castShadow = true; objGroup.add(roof);
        const counter = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.1, 0.12, 0.52), new THREE.MeshStandardMaterial({ color: 0x18181b }));
        counter.position.set(0, 1.02, id * 0.26); objGroup.add(counter);

        const winCount = Math.max(2, Math.min(6, Math.floor(iw / 1.45)));
        for (let w = 0; w < winCount; w++) {
            const wx = -iw/2 + 0.85 + (w / Math.max(1, winCount - 1)) * Math.max(0, iw - 1.7);
            const win = new THREE.Mesh(new THREE.BoxGeometry(0.82, 0.9, 0.08), glassMat);
            win.position.set(wx, 1.62, id * 0.26); objGroup.add(win);
            if (lvHdMode) {
                const mon = new THREE.Mesh(new THREE.BoxGeometry(0.42, 0.28, 0.08), new THREE.MeshStandardMaterial({ color: 0x38bdf8, emissive: 0x0ea5e9, emissiveIntensity: 0.6 }));
                mon.position.set(wx, 1.22, id * 0.18); objGroup.add(mon);
            }
        }
        topY = 3.5;

    } else if (item.type === 'parkir') {
        const pTex = getFacilityPatternTexture(THREE, 'parkir', aniso);
        const slab = new THREE.Mesh(
            new THREE.BoxGeometry(iw, 0.03, id),
            new THREE.MeshStandardMaterial({ map: pTex, roughness: 0.9, polygonOffset: true, polygonOffsetFactor: -1 })
        );
        slab.position.set(0, 0.065, 0); slab.receiveShadow = true; objGroup.add(slab);
        if (lvHdMode) {
            const carCols = [0xe2e8f0, 0x334155, 0x1d4ed8, 0xdc2626, 0x0f172a];
            const spots = Math.min(6, Math.max(2, Math.floor(iw / 3.2)));
            for (let s = 0; s < spots; s++) {
                if (s % 2 === 1 && spots > 3) continue; // realistic empty gaps
                const sx = -iw/2 + 1.8 + s * (iw / spots);
                const carCol = new THREE.MeshStandardMaterial({ color: carCols[s % carCols.length], roughness: 0.4 });
                const chas = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.65, 3.6), carCol);
                chas.position.set(sx, 0.45, -id * 0.26); chas.castShadow = true; objGroup.add(chas);
                const cab = new THREE.Mesh(new THREE.BoxGeometry(1.5, 0.55, 1.85), carCol);
                cab.position.set(sx, 1.0, -id * 0.26); objGroup.add(cab);
            }
        }
        topY = 1.6;

    } else if (item.type === 'titik_kumpul') {
        const tkTex = getFacilityPatternTexture(THREE, 'titik_kumpul', aniso);
        const pad = new THREE.Mesh(
            new THREE.BoxGeometry(iw, 0.03, id),
            new THREE.MeshStandardMaterial({ map: tkTex, roughness: 0.85, polygonOffset: true, polygonOffsetFactor: -2 })
        );
        pad.position.set(0, 0.08, 0); pad.receiveShadow = true; objGroup.add(pad);
        const pole = new THREE.Mesh(new THREE.CylinderGeometry(0.06, 0.08, 3.4, 10), new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.6 }));
        pole.position.set(0, 1.7, 0); objGroup.add(pole);
        const sign = new THREE.Mesh(new THREE.BoxGeometry(1.4, 0.9, 0.12), new THREE.MeshStandardMaterial({ color: 0x15803d }));
        sign.position.set(0, 3.3, 0); sign.castShadow = true; objGroup.add(sign);
        topY = 4.1;

    } else if (item.type === 'jalur_evakuasi') {
        const evTex = getFacilityPatternTexture(THREE, 'jalur_evakuasi', aniso);
        const lane = new THREE.Mesh(
            new THREE.BoxGeometry(iw, 0.03, id),
            new THREE.MeshStandardMaterial({ map: evTex, roughness: 0.82, polygonOffset: true, polygonOffsetFactor: -2 })
        );
        lane.position.set(0, 0.085, 0); lane.receiveShadow = true; objGroup.add(lane);
        if (lvHdMode) {
            const bolMat = new THREE.MeshStandardMaterial({ color: 0x22c55e, emissive: 0x16a34a, emissiveIntensity: 0.35 });
            const cnt = Math.max(2, Math.min(8, Math.floor(iw / 2.2)));
            for (let b = 0; b < cnt; b++) {
                const bx = -iw/2 + 0.6 + (b / Math.max(1, cnt - 1)) * Math.max(0, iw - 1.2);
                const b1 = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.1, 0.75, 8), bolMat);
                b1.position.set(bx, 0.38, -id/2 + 0.15); objGroup.add(b1);
                const b2 = new THREE.Mesh(new THREE.CylinderGeometry(0.08, 0.1, 0.75, 8), bolMat);
                b2.position.set(bx, 0.38, id/2 - 0.15); objGroup.add(b2);
            }
        }
        topY = 1.4;

    } else if (item.type === 'posko') {
        const wallM = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.65 });
        const trimM = new THREE.MeshStandardMaterial({ color: 0x1e3a8a, roughness: 0.45 });
        const cab = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.94, 2.75, id * 0.9), wallM);
        cab.position.set(0, 1.38, 0); cab.castShadow = true; cab.receiveShadow = true; objGroup.add(cab);
        const fasc = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.2, 0.48, id + 0.2), trimM);
        fasc.position.set(0, 2.85, 0); objGroup.add(fasc);
        const win = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.62, 0.95, 0.1), new THREE.MeshStandardMaterial({ color: 0x0f172a, metalness: 0.6 }));
        win.position.set(0, 1.55, id * 0.45 + 0.02); objGroup.add(win);
        if (lvHdMode) {
            const ac = new THREE.Mesh(new THREE.BoxGeometry(0.8, 0.55, 0.35), new THREE.MeshStandardMaterial({ color: 0xcbd5e1 }));
            ac.position.set(iw * 0.48, 2.0, 0); objGroup.add(ac);
            const ant = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.05, 1.4, 6), trimM);
            ant.position.set(-iw * 0.38, 3.6, 0); objGroup.add(ant);
        }
        topY = 3.7;

    } else if (item.type === 'foodcourt') {
        const stalls = Math.max(2, Math.min(5, Math.floor(iw / 2.8)));
        const sw = (iw - 0.4) / stalls;
        const awnCols = [0xea580c, 0xf59e0b, 0x16a34a, 0xdc2626, 0x0284c7];
        for (let s = 0; s < stalls; s++) {
            const sx = -iw/2 + 0.2 + (s + 0.5) * sw;
            const body = new THREE.Mesh(new THREE.BoxGeometry(sw * 0.9, 2.35, id * 0.55), new THREE.MeshStandardMaterial({ color: 0xf8fafc }));
            body.position.set(sx, 1.18, -id * 0.18); body.castShadow = true; objGroup.add(body);
            const awn = new THREE.Mesh(new THREE.BoxGeometry(sw * 0.96, 0.16, id * 0.45), new THREE.MeshStandardMaterial({ color: awnCols[s % awnCols.length] }));
            awn.position.set(sx, 2.25, id * 0.08); awn.rotation.x = 0.24; objGroup.add(awn);
            const cntr = new THREE.Mesh(new THREE.BoxGeometry(sw * 0.88, 0.92, 0.45), new THREE.MeshStandardMaterial({ color: 0x334155 }));
            cntr.position.set(sx, 0.46, id * 0.12); objGroup.add(cntr);
            if (lvHdMode) {
                const tbl = new THREE.Mesh(new THREE.CylinderGeometry(0.45, 0.45, 0.74, 10), new THREE.MeshStandardMaterial({ color: 0xfde68a }));
                tbl.position.set(sx, 0.37, id * 0.38); objGroup.add(tbl);
            }
        }
        topY = 3.1;

    } else if (item.type === 'area_vip') {
        const vipCarpet = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.18, id), new THREE.MeshStandardMaterial({ color: 0x7f1d1d, roughness: 0.85 }));
        vipCarpet.position.set(0, 0.1, 0); vipCarpet.receiveShadow = true; objGroup.add(vipCarpet);
        const goldM = new THREE.MeshStandardMaterial({ color: 0xf59e0b, metalness: 0.75, roughness: 0.25 });
        const sofaM = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.5 });
        const trim = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.08, 0.06, id + 0.08), goldM);
        trim.position.set(0, 0.19, 0); objGroup.add(trim);
        const lounges = Math.max(1, Math.min(4, Math.floor(iw / 3.4)));
        for (let l = 0; l < lounges; l++) {
            const lx = -iw/2 + (l + 0.5) * (iw / lounges);
            const sf = new THREE.Mesh(new THREE.BoxGeometry(1.75, 0.75, 0.85), sofaM);
            sf.position.set(lx, 0.56, -id * 0.18); sf.castShadow = true; objGroup.add(sf);
            const tbl = new THREE.Mesh(new THREE.CylinderGeometry(0.45, 0.38, 0.52, 12), new THREE.MeshStandardMaterial({ color: 0x18181b }));
            tbl.position.set(lx, 0.44, id * 0.16); objGroup.add(tbl);
        }
        if (lvHdMode) {
            objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.8, 1.3, 0xfef3c7, false));
        }
        topY = lvHdMode ? 4.4 : 2.2;

    } else if (item.type === 'greenroom') {
        const cabM = new THREE.MeshStandardMaterial({ color: 0x27272a, roughness: 0.55 });
        const woodM = new THREE.MeshStandardMaterial({ color: 0xb45309, roughness: 0.7 });
        const glassM = new THREE.MeshStandardMaterial({ color: 0x0f172a, metalness: 0.7, roughness: 0.15 });
        const body = new THREE.Mesh(new THREE.BoxGeometry(iw, 2.8, id * 0.86), cabM);
        body.position.set(0, 1.45, -id * 0.05); body.castShadow = true; objGroup.add(body);
        const porch = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.2, 0.18, id * 0.35), woodM);
        porch.position.set(0, 0.09, id * 0.36); objGroup.add(porch);
        const win = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.65, 1.15, 0.1), glassM);
        win.position.set(0, 1.6, id * 0.38 + 0.02); objGroup.add(win);
        if (lvHdMode) {
            const roofAcc = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.9, 0.22, id * 0.72), new THREE.MeshStandardMaterial({ color: 0x9333ea }));
            roofAcc.position.set(0, 2.95, -id * 0.05); objGroup.add(roofAcc);
        }
        topY = 3.5;

    } else if (item.type === 'difabel') {
        const dfTex = getFacilityPatternTexture(THREE, 'difabel', aniso);
        const deck = new THREE.Mesh(
            new THREE.BoxGeometry(iw, 0.32, id),
            new THREE.MeshStandardMaterial({ map: dfTex, roughness: 0.8, polygonOffset: true, polygonOffsetFactor: -1 })
        );
        deck.position.set(0, 0.18, 0); deck.receiveShadow = true; deck.castShadow = true; objGroup.add(deck);
        // Sloped ADA wheelchair ramp on back edge
        const ramp = new THREE.Mesh(new THREE.BoxGeometry(Math.min(2.2, iw * 0.45), 0.16, 1.6), new THREE.MeshStandardMaterial({ color: 0x38bdf8 }));
        ramp.position.set(0, 0.14, id / 2 + 0.75); ramp.rotation.x = 0.18; objGroup.add(ramp);
        // Front aluminum safety barrier rail
        const railM = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.7 });
        const topBar = new THREE.Mesh(new THREE.BoxGeometry(iw - 0.1, 0.05, 0.05), railM);
        topBar.position.set(0, 1.15, -id / 2 + 0.08); objGroup.add(topBar);
        [-iw/2 + 0.15, 0, iw/2 - 0.15].forEach(px2 => {
            const p = new THREE.Mesh(new THREE.CylinderGeometry(0.03, 0.03, 0.95, 8), railM);
            p.position.set(px2, 0.7, -id / 2 + 0.08); objGroup.add(p);
        });
        topY = 1.9;

    } else if (item.type === 'atm') {
        const blueM = new THREE.MeshStandardMaterial({ color: 0x0369a1, roughness: 0.4 });
        const cab = new THREE.Mesh(new THREE.BoxGeometry(iw, 2.55, id * 0.8), new THREE.MeshStandardMaterial({ color: 0xf8fafc }));
        cab.position.set(0, 1.28, -id * 0.08); cab.castShadow = true; objGroup.add(cab);
        const header = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.15, 0.52, id + 0.15), blueM);
        header.position.set(0, 2.75, 0); objGroup.add(header);
        const units = Math.max(2, Math.min(4, Math.floor(iw / 1.2)));
        for (let a = 0; a < units; a++) {
            const ax = -iw/2 + 0.7 + (a / Math.max(1, units - 1)) * Math.max(0, iw - 1.4);
            const mach = new THREE.Mesh(new THREE.BoxGeometry(0.68, 1.55, 0.35), new THREE.MeshStandardMaterial({ color: 0x1e293b }));
            mach.position.set(ax, 1.05, id * 0.32); objGroup.add(mach);
            const scr = new THREE.Mesh(new THREE.BoxGeometry(0.46, 0.34, 0.06), new THREE.MeshStandardMaterial({ color: 0x38bdf8, emissive: 0x0ea5e9, emissiveIntensity: 0.8 }));
            scr.position.set(ax, 1.45, id * 0.5); objGroup.add(scr);
        }
        topY = 3.4;

    } else if (item.type === 'charging') {
        const deck = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.12, id), new THREE.MeshStandardMaterial({ color: 0xe2e8f0 }));
        deck.position.set(0, 0.08, 0); objGroup.add(deck);
        const totem = new THREE.Mesh(new THREE.BoxGeometry(Math.min(1.4, iw * 0.42), 2.3, Math.min(1.2, id * 0.42)), new THREE.MeshStandardMaterial({ color: 0x18181b }));
        totem.position.set(0, 1.18, 0); totem.castShadow = true; objGroup.add(totem);
        const ledBand = new THREE.Mesh(new THREE.BoxGeometry(Math.min(1.46, iw * 0.44), 0.24, Math.min(1.26, id * 0.44)), new THREE.MeshStandardMaterial({ color: 0x22c55e, emissive: 0x16a34a, emissiveIntensity: 0.9 }));
        ledBand.position.set(0, 2.25, 0); objGroup.add(ledBand);
        if (lvHdMode) {
            objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.55, 1.1, 0xf0fdf4, false));
        }
        topY = lvHdMode ? 3.8 : 2.8;

    } else if (item.type === 'keamanan') {
        const secMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.5 });
        const box = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.72, 2.4, id * 0.72), secMat);
        box.position.set(0, 1.2, 0); box.castShadow = true; objGroup.add(box);
        const glass = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.74, 0.82, id * 0.74), new THREE.MeshStandardMaterial({ color: 0x38bdf8, roughness: 0.2 }));
        glass.position.set(0, 1.65, 0); objGroup.add(glass);
        const strobe = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.2, 0.25, 10), new THREE.MeshStandardMaterial({ color: 0x2563eb, emissive: 0x3b82f6, emissiveIntensity: 0.95 }));
        strobe.position.set(0, 2.55, 0); objGroup.add(strobe);
        if (lvHdMode) {
            const boom = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.85, 0.08, 0.08), new THREE.MeshStandardMaterial({ color: 0xfacc15 }));
            boom.position.set(iw * 0.35, 1.0, id * 0.42); objGroup.add(boom);
        }
        topY = 3.1;

    } else if (item.type === 'informasi') {
        const desk = new THREE.Mesh(new THREE.CylinderGeometry(Math.min(iw, id) * 0.42, Math.min(iw, id) * 0.46, 1.05, 16), new THREE.MeshStandardMaterial({ color: 0x1d4ed8 }));
        desk.position.set(0, 0.54, 0); desk.castShadow = true; objGroup.add(desk);
        const top = new THREE.Mesh(new THREE.CylinderGeometry(Math.min(iw, id) * 0.46, Math.min(iw, id) * 0.46, 0.08, 16), new THREE.MeshStandardMaterial({ color: 0xffffff }));
        top.position.set(0, 1.08, 0); objGroup.add(top);
        const pylon = new THREE.Mesh(new THREE.BoxGeometry(0.55, 3.2, 0.22), new THREE.MeshStandardMaterial({ color: 0x0284c7 }));
        pylon.position.set(0, 1.6, -id * 0.3); objGroup.add(pylon);
        const iBadge = new THREE.Mesh(new THREE.SphereGeometry(0.32, 12, 10), new THREE.MeshStandardMaterial({ color: 0xe0f2fe, emissive: 0x38bdf8, emissiveIntensity: 0.6 }));
        iBadge.position.set(0, 3.35, -id * 0.3); objGroup.add(iBadge);
        topY = 3.9;

    } else if (item.type === 'merch') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.45, 1.15, 0x18181b, false));
        const counter = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.86, 0.96, 0.65), new THREE.MeshStandardMaterial({ color: 0x7c3aed }));
        counter.position.set(0, 0.48, id * 0.3); objGroup.add(counter);
        const backWall = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.86, 2.2, 0.14), new THREE.MeshStandardMaterial({ color: 0x27272a }));
        backWall.position.set(0, 1.1, -id * 0.32); objGroup.add(backWall);
        if (lvHdMode) {
            const teeCols = [0xffffff, 0x18181b, 0x1eb349, 0xf59e0b];
            for (let t = 0; t < 4; t++) {
                const shirt = new THREE.Mesh(new THREE.BoxGeometry(0.58, 0.72, 0.08), new THREE.MeshStandardMaterial({ color: teeCols[t] }));
                shirt.position.set(-iw * 0.3 + t * (iw * 0.2), 1.55, -id * 0.23); objGroup.add(shirt);
            }
        }
        topY = 3.9;

    } else if (item.type === 'smoking') {
        const deck = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.08, id), new THREE.MeshStandardMaterial({ color: 0x334155 }));
        deck.position.set(0, 0.06, 0); objGroup.add(deck);
        const woodM = new THREE.MeshStandardMaterial({ color: 0x9a3412, roughness: 0.75 });
        const canop = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.12, id), new THREE.MeshStandardMaterial({ color: 0x1e293b }));
        canop.position.set(0, 2.55, 0); canop.castShadow = true; objGroup.add(canop);
        [[-iw/2+0.15,-id/2+0.15],[iw/2-0.15,-id/2+0.15],[-iw/2+0.15,id/2-0.15],[iw/2-0.15,id/2-0.15]].forEach(p => {
            const post = new THREE.Mesh(new THREE.BoxGeometry(0.12, 2.55, 0.12), woodM);
            post.position.set(p[0], 1.28, p[1]); objGroup.add(post);
        });
        const bin = new THREE.Mesh(new THREE.CylinderGeometry(0.16, 0.18, 0.95, 10), new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.6 }));
        bin.position.set(0, 0.52, 0); objGroup.add(bin);
        topY = 3.0;

    } else if (item.type === 'genset') {
        const gMat = new THREE.MeshStandardMaterial({ color: 0xeab308, roughness: 0.45, metalness: 0.25 });
        const darkM = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.7 });
        const box = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.88, 2.15, id * 0.84), gMat);
        box.position.set(0, 1.15, 0); box.castShadow = true; objGroup.add(box);
        const louver = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.55, 1.1, id * 0.86), darkM);
        louver.position.set(0, 1.15, 0); objGroup.add(louver);
        const exhaust = new THREE.Mesh(new THREE.CylinderGeometry(0.12, 0.12, 1.2, 8), new THREE.MeshStandardMaterial({ color: 0xcbd5e1, metalness: 0.8 }));
        exhaust.position.set(-iw * 0.3, 2.75, 0); objGroup.add(exhaust);
        if (lvHdMode) {
            const cableRamp = new THREE.Mesh(new THREE.BoxGeometry(0.85, 0.1, 1.4), new THREE.MeshStandardMaterial({ color: 0xfacc15 }));
            cableRamp.position.set(iw * 0.42, 0.05, id * 0.5); objGroup.add(cableRamp);
        }
        topY = 3.5;

    } else if (item.type === 'seat') {
        if (!cachedChairSpawner) cachedChairSpawner = makeFuturaChairParts(THREE);
        const baseMat = new THREE.MeshStandardMaterial({ color: 0x1e40af, roughness: 0.85, polygonOffset: true, polygonOffsetFactor: -1 });
        const base = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.03, id), baseMat);
        base.position.y = 0.065; base.receiveShadow = true; objGroup.add(base);

        const cols = Math.min(35, Math.max(1, item.seatCols || Math.floor(iw / 0.72)));
        const rows = Math.min(28, Math.max(1, item.seatRows || Math.floor(id / 0.95)));
        const hasAisle = (item.seatAisle !== false) && cols >= 4;

        const aisleW = hasAisle ? 0.75 : 0;
        const availW = Math.max(0.6, iw - 0.3 - aisleW);
        const stepX = availW / cols;
        const stepZ = (id - 0.3) / rows;
        const midCol = Math.floor(cols / 2);

        for (let r = 0; r < rows; r++) {
            const lz = -id / 2 + 0.15 + (r + 0.5) * stepZ;
            for (let c = 0; c < cols; c++) {
                const shiftAisle = hasAisle ? (c < midCol ? -aisleW / 2 : aisleW / 2) : 0;
                const lx = -availW / 2 + (c + 0.5) * stepX + shiftAisle;

                let cIdx = -1;
                if (registerChairs) {
                    const cosR = Math.cos(rotRad), sinR = Math.sin(rotRad);
                    const wx = cx + (lx * cosR + lz * sinR);
                    const wz = cz + (-lx * sinR + lz * cosR);
                    cIdx = lv3dChairs.length;
                    lv3dChairs.push({ itemId: item.id, x: wx, z: wz, yaw: rotRad, floorY: floorY });
                }
                objGroup.add(cachedChairSpawner(lx, lz, cIdx, item.id));
            }
        }
        topY = 1.45;

    } else if (item.type === 'toilet') {
        const units = Math.max(1, Math.floor(iw / 1.3)), uw = (iw - 0.2) / units;
        for (let u = 0; u < units; u++) {
            const cabin = new THREE.Mesh(new THREE.BoxGeometry(uw * 0.9, 2.2, id * 0.9), new THREE.MeshStandardMaterial({ color: u % 2 === 0 ? 0x0284c7 : 0x38bdf8 }));
            cabin.position.set(-iw/2 + (u + 0.5) * uw, 1.1, 0); cabin.castShadow = true; objGroup.add(cabin);
        }
        topY = 2.6;

    } else if (item.type === 'barikade') {
        const aniso = (lv3dStage && lv3dStage.getMaxAnisotropy) ? lv3dStage.getMaxAnisotropy() : 4;
        objGroup.add(build3dMojoBarricade(THREE, iw, id, item.colorVariant || 'black', aniso));
        topY = 1.65;

    } else if (item.type === 'standing') {
        // Anti z-fighting green festival carpet cleanly above base & JX hall floors
        const m = new THREE.Mesh(
            new THREE.BoxGeometry(iw, 0.03, id),
            new THREE.MeshStandardMaterial({
                color: 0x4ade80, roughness: 0.9,
                polygonOffset: true, polygonOffsetFactor: -2, polygonOffsetUnits: -2
            })
        );
        m.position.set(0, 0.075, 0); m.receiveShadow = true; objGroup.add(m);
        topY = 0.8;

    } else {
        const m = new THREE.Mesh(new THREE.BoxGeometry(iw, 2.2, id), new THREE.MeshStandardMaterial({ color: 0xf97316 }));
        m.position.set(0, 1.1, 0); m.receiveShadow = true; objGroup.add(m);
        topY = 2.6;
    }

    objGroup.position.set(cx, floorY, cz);
    objGroup.rotation.y = rotRad;
    return { objGroup, topY, meta };
}

function renderLayout3d() {
    if (!lv3dStage || !window.THREE) return;
    const THREE = window.THREE;
    lv3dStage.clearGroup();
    lv3dMeshes = [];
    lv3dGroupMap = {};
    lv3dChairs = [];
    cachedChairSpawner = null;

    const rw = lvState.roomW || 50;
    const rh = lvState.roomH || 40;

    // Ground Base cleanly positioned below y=0.00
    const floor = new THREE.Mesh(
        new THREE.BoxGeometry(rw, 0.5, rh),
        new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.9 })
    );
    floor.position.set(0, -0.25, 0);
    floor.receiveShadow = true;
    lv3dStage.group.add(floor);

    const grid = new THREE.GridHelper(Math.max(rw, rh), Math.max(10, Math.round(Math.max(rw, rh) / 3)), 0xcbd5e1, 0xe2e8f0);
    grid.position.y = 0.015;
    if (grid.material) grid.material.depthWrite = false;
    lv3dStage.group.add(grid);

    if (lvState.venue === 'jx_expo') {
        buildJxJatimExpo3d(THREE, rw, rh);
        const otherFloor = (lvState.floor || 1) === 1 ? 2 : 1;
        const otherY = otherFloor === 2 ? 5.2 : 0;
        const otherItems = (lvState.jxFloors && lvState.jxFloors[otherFloor]) ? lvState.jxFloors[otherFloor] : [];
        otherItems.forEach(item => {
            const built = buildElement3dMesh(THREE, item, rw, rh, otherY, false);
            lv3dStage.group.add(built.objGroup);
        });
    } else {
        const rimMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.7 });
        const rimH = 0.35, rimT = 0.2;
        [[rw, rimH, rimT, 0, rimH/2, -rh/2], [rw, rimH, rimT, 0, rimH/2, rh/2], [rimT, rimH, rh, -rw/2, rimH/2, 0], [rimT, rimH, rh, rw/2, rimH/2, 0]].forEach(w => {
            const m = new THREE.Mesh(new THREE.BoxGeometry(w[0], w[1], w[2]), rimMat);
            m.position.set(w[3], w[4], w[5]);
            lv3dStage.group.add(m);
        });
    }

    const activeFloorY = (lvState.venue === 'jx_expo' && (lvState.floor || 1) === 2) ? 5.2 : 0;

    lvState.items.forEach(item => {
        const built = buildElement3dMesh(THREE, item, rw, rh, activeFloorY, true);
        const objGroup = built.objGroup;

        const selRing = new THREE.Mesh(
            new THREE.BoxGeometry(item.wm + 0.5, 0.04, item.hm + 0.5),
            new THREE.MeshBasicMaterial({ color: 0x1eb349, transparent: true, opacity: 0.4, depthWrite: false })
        );
        selRing.position.set(0, 0.11, 0);
        selRing.userData.isSelRing = true;
        selRing.userData.ownerItemId = item.id;
        selRing.visible = lvShow3dLabels && (item.id === selectedId);
        objGroup.add(selRing);
        objGroup.userData.selRing = selRing;

        objGroup.traverse(child => {
            if (child.isMesh && child !== selRing) {
                child.userData.lvItemId = item.id;
                child.userData.lvType = item.type;
                lv3dMeshes.push(child);
            }
        });

        const wTxt = Number(item.wm).toFixed(1).replace(/\.0$/, '');
        const hTxt = Number(item.hm).toFixed(1).replace(/\.0$/, '');
        const subLbl = item.type === 'seat' ? `${(item.seatCols||10)*(item.seatRows||5)} kursi • ${wTxt}×${hTxt}m` : `${wTxt}×${hTxt}m`;
        const sprW = Math.max(3.6, Math.min(5.2, item.wm * 0.55));
        const sprite = buyleMakeTextSprite(item.label, subLbl, built.meta.bg, built.meta.color, sprW, 1.45);
        sprite.position.set(0, item.type === 'standing' ? 2.6 : built.topY + 0.9, 0);
        sprite.userData.hideInFirst = (item.type === 'standing');
        sprite.userData.isInfoSprite = true;
        sprite.visible = lvShow3dLabels && !(lv3dCamMode === 'first' && item.type === 'standing');
        objGroup.add(sprite);

        lv3dStage.group.add(objGroup);
        lv3dGroupMap[item.id] = objGroup;
    });
}

function downloadLayoutPng() {
    if (lvCurrentMode === '3d' && lv3dStage) {
        lv3dStage.renderOnce();
        const a3 = document.createElement('a');
        a3.href = lv3dStage.renderer.domElement.toDataURL('image/png');
        a3.download = (lvState.venue === 'jx_expo' ? `jatim-expo-L${lvState.floor}-3d` : 'layout-venue-3d') + '.png';
        a3.click();
        if (window.eoShowToast) window.eoShowToast('Gambar render 3D PNG diunduh');
        return;
    }

    const outW = lvState.venue === 'jx_expo' ? (lvHdMode ? 1760 : 880) : (lvHdMode ? 2560 : 1280);
    const outH = Math.round(outW * (lvState.roomH / lvState.roomW));
    const c = document.createElement('canvas');
    c.width = outW; c.height = outH + 64;
    const ctx = c.getContext('2d');

    ctx.fillStyle = '#ffffff'; ctx.fillRect(0, 0, c.width, c.height);
    ctx.fillStyle = '#0f172a'; ctx.font = 'bold 18px Montserrat, sans-serif';
    const titlePrefix = lvState.venue === 'jx_expo' ? `Jatim Expo Surabaya (Lantai ${lvState.floor || 1})` : 'Denah Venue Event';
    ctx.fillText(`${titlePrefix} · ${lvState.roomW}m × ${lvState.roomH}m (${(lvState.roomW * lvState.roomH).toLocaleString('id-ID')} m²)`, 24, 36);

    const ox = 24, oy = 56, rw = outW - 48, rh = outH - 20;
    ctx.fillStyle = '#ffffff'; ctx.fillRect(ox, oy, rw, rh);
    ctx.strokeStyle = '#0f172a'; ctx.lineWidth = 3; ctx.strokeRect(ox, oy, rw, rh);

    lvState.items.forEach(item => {
        const meta = LV_TYPES[item.type] || LV_TYPES.booth;
        const ix = ox + (item.xm / lvState.roomW) * rw;
        const iy = oy + (item.ym / lvState.roomH) * rh;
        const iw = (item.wm / lvState.roomW) * rw;
        const ih = (item.hm / lvState.roomH) * rh;
        ctx.save();
        ctx.translate(ix + iw / 2, iy + ih / 2);
        if (item.rot) ctx.rotate((Number(item.rot) * Math.PI) / 180);
        const fillBg = item.type === 'barikade' ? ((item.colorVariant || 'black') === 'grey' ? '#94a3b8' : '#18181b') : meta.bg;
        const fillFg = item.type === 'barikade' ? '#ffffff' : meta.color;
        ctx.fillStyle = fillBg; ctx.fillRect(-iw / 2, -ih / 2, iw, ih);
        ctx.strokeStyle = '#334155'; ctx.lineWidth = 1.6; ctx.strokeRect(-iw / 2, -ih / 2, iw, ih);
        ctx.fillStyle = fillFg; ctx.font = 'bold 12px Montserrat, sans-serif';
        ctx.textAlign = 'center'; ctx.textBaseline = 'middle';
        ctx.fillText(item.label, 0, -7, Math.max(30, iw - 8));
        const wm = Number(item.wm).toFixed(1).replace(/\.0$/, '');
        const hm = Number(item.hm).toFixed(1).replace(/\.0$/, '');
        ctx.font = '600 10px Montserrat, sans-serif';
        ctx.fillText(wm + '×' + hm + 'm', 0, 9, Math.max(30, iw - 8));
        ctx.restore();
    });

    const a = document.createElement('a');
    a.href = c.toDataURL('image/png');
    a.download = (lvState.venue === 'jx_expo' ? `jatim-expo-L${lvState.floor}` : 'layout-venue') + '-buyletix.png';
    a.click();
    if (window.eoShowToast) window.eoShowToast('Gambar denah PNG diunduh');
}

function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

syncLvInputs();
syncLv3dToggles();
syncLvLockUi();
renderLayoutCanvas();
</script>
@endsection
