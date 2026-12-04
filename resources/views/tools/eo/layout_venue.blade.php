@extends('layouts.app')

@section('title', $seo['title'] ?? 'Desainer Layout Venue Event 2D, 3D & Street View Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
@include('tools.partials._eo_three_helpers')
<style>
    .lv-workspace {
        display: grid;
        grid-template-columns: 295px 1fr;
        gap: 1.25rem;
        align-items: start;
    }
    .lv-sidebar {
        display: flex;
        flex-direction: column;
        gap: 0.9rem;
    }
    .lv-palette-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.42rem;
    }
    .lv-add-btn {
        display: flex;
        align-items: center;
        gap: 0.38rem;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 0.46rem 0.5rem;
        font-size: 0.72rem;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
        text-align: left;
        transition: all 0.15s ease;
    }
    .lv-add-btn:hover { border-color: #1eb349; background: #f0fdf4; color: #15803d; }
    .lv-color-dot { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; border: 1px solid rgba(15,23,42,0.18); }

    .lv-canvas-stage-wrap {
        background: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 16px;
        padding: 0.85rem;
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

    .lv-inspector {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.9rem;
    }
    .lv-ctx-menu {
        position: fixed;
        z-index: 9999;
        min-width: 215px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.18);
        padding: 0.45rem;
        display: none;
        font-family: 'Montserrat', sans-serif;
    }
    .lv-ctx-menu.show { display: block; }
    .lv-ctx-head {
        padding: 0.45rem 0.65rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 0.3rem;
    }
    .lv-ctx-title { font-size: 0.78rem; font-weight: 800; color: #0f172a; }
    .lv-ctx-sub   { font-size: 0.68rem; font-weight: 600; color: #64748b; }
    .lv-ctx-btn {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        padding: 0.48rem 0.65rem;
        border: none;
        background: transparent;
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
        text-align: left;
    }
    .lv-ctx-btn:hover { background: #f1f5f9; color: #0f172a; }
    .lv-ctx-btn.danger { color: #dc2626; }
    .lv-ctx-btn.danger:hover { background: #fef2f2; }

    /* 3D Camera POV & Walk D-Pad Controls */
    .lv-3d-pov-bar {
        display: none;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
        margin-bottom: 0.65rem;
        padding: 0.5rem 0.65rem;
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
        grid-template-columns: repeat(3, 38px);
        grid-template-rows: repeat(2, 38px);
        gap: 4px;
        pointer-events: auto;
    }
    .lv-walk-pad.show { display: grid; }
    .lv-walk-btn {
        background: rgba(24, 24, 27, 0.84);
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
    .lv-walk-btn:active { background: #1eb349; color: #ffffff; }

    .lv-floor-tabs {
        display: none;
        align-items: center;
        gap: 0.35rem;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        padding: 3px;
        border-radius: 10px;
    }
    .lv-floor-tabs.show { display: inline-flex; }

    @media (max-width: 960px) {
        .lv-workspace { grid-template-columns: 1fr; }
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
        <h1 class="convert-hero-title">Desainer Layout Venue 2D, 3D &amp; Street View Gratis</h1>
        <p class="convert-hero-desc">
            Susun denah event dalam ukuran meter asli atau pilih blueprint resmi <strong>Jatim Expo Surabaya (Lantai 1 &amp; 2)</strong>, putar &amp; edit via klik kanan, lalu jelajahi venue bak Street View dengan kamera di belakang karakter atau POV mata manusia.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            <div class="eo-toolbar">
                <div class="eo-toolbar-group">
                    <span class="eo-sub-label" style="margin:0;">Template &amp; Venue:</span>
                    <button type="button" id="presetBtnJx" class="eo-btn-preset" onclick="loadLayoutPreset('jx_expo')">Jatim Expo Surabaya (L1 &amp; L2)</button>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('konser')">Festival Lengkap</button>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('seminar')">Seminar Hall</button>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('expo')">Expo / Bazar</button>
                    <button type="button" class="eo-btn-preset" onclick="clearLayoutItems()">Kosongkan</button>
                </div>
                <div class="eo-toolbar-group no-print">
                    <div id="lvFloorTabs" class="lv-floor-tabs">
                        <button type="button" id="btnFloor1" class="eo-mode-btn active" style="padding:0.35rem 0.7rem;" onclick="switchJxFloor(1)">Lantai 1 (Hall A·B·C)</button>
                        <button type="button" id="btnFloor2" class="eo-mode-btn" style="padding:0.35rem 0.7rem;" onclick="switchJxFloor(2)">Lantai 2 (Mezzanine)</button>
                    </div>
                    <button type="button" class="eo-btn-primary" onclick="downloadLayoutPng()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span>Unduh PNG</span>
                    </button>
                </div>
            </div>

            <div class="lv-workspace">
                {{-- Left Sidebar: Room Size, Elements Palette, Meter Inspector --}}
                <div class="lv-sidebar">
                    <div class="eo-panel" style="margin:0;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.45rem;">
                            <div class="eo-sub-label" style="margin:0;">Dimensi Venue (Meter)</div>
                            <span id="lvLockedBadge" class="eo-badge eo-badge-amber" style="display:none;">Skala Tetap JX</span>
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

                    <div class="eo-panel" style="margin:0;">
                        <div class="eo-sub-label">Tambah Elemen Venue (Klik)</div>
                        <div class="lv-palette-grid">
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('stage')"><span class="lv-color-dot" style="background:#18181b;"></span>Panggung Rigging</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('foh')"><span class="lv-color-dot" style="background:#475569;"></span>FOH Audio</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('backstage')"><span class="lv-color-dot" style="background:#e2e8f0;"></span>Tenda Backstage</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('tenda')"><span class="lv-color-dot" style="background:#ffffff;"></span>Tenda Putih</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('standing')"><span class="lv-color-dot" style="background:#dcfce7;"></span>Area Festival</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('seat')"><span class="lv-color-dot" style="background:#dbeafe;"></span>Blok Kursi</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('booth')"><span class="lv-color-dot" style="background:#fef3c7;"></span>Booth Sponsor</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('gate')"><span class="lv-color-dot" style="background:#1eb349;"></span>Gate QR</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('mushola')"><span class="lv-color-dot" style="background:#a7f3d0;"></span>Mushola</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('pmi')"><span class="lv-color-dot" style="background:#fecaca;"></span>Pos PMI / P3K</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('damkar')"><span class="lv-color-dot" style="background:#dc2626;"></span>Unit Damkar</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('toilet')"><span class="lv-color-dot" style="background:#bae6fd;"></span>Toilet Portabel</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('barikade')"><span class="lv-color-dot" style="background:#94a3b8;"></span>Barikade Besi</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('exit')"><span class="lv-color-dot" style="background:#fb923c;"></span>Pintu Darurat</button>
                        </div>
                    </div>

                    <div class="lv-inspector" id="lvInspector">
                        <div class="eo-sub-label" style="margin-bottom:0.5rem;">Ukuran &amp; Posisi Elemen (Meter)</div>
                        <p id="lvEmptyInspect" style="font-size:0.76rem; color:#64748b; margin:0;">Ketuk atau klik kanan elemen di 2D/3D untuk edit ukuran meter, rotasi, duplikat, atau hapus.</p>
                        <div id="lvInspectForm" style="display:none;">
                            <div style="margin-bottom:0.6rem;">
                                <label class="eo-sub-label" for="insLabel">Nama / Label Elemen</label>
                                <input type="text" id="insLabel" class="eo-input" oninput="updateSelectedEl('label', this.value)">
                            </div>
                            <div class="eo-grid-2" style="margin-bottom:0.6rem;">
                                <div>
                                    <label class="eo-sub-label" for="insWm">Lebar (Meter)</label>
                                    <input type="number" id="insWm" class="eo-input" min="0.5" max="200" step="0.5" oninput="updateSelectedEl('wm', this.value)">
                                </div>
                                <div>
                                    <label class="eo-sub-label" for="insHm">Panjang (Meter)</label>
                                    <input type="number" id="insHm" class="eo-input" min="0.5" max="200" step="0.5" oninput="updateSelectedEl('hm', this.value)">
                                </div>
                            </div>
                            <div class="eo-grid-2" style="margin-bottom:0.6rem;">
                                <div>
                                    <label class="eo-sub-label" for="insXm">Posisi Kiri X (m)</label>
                                    <input type="number" id="insXm" class="eo-input" min="0" max="200" step="0.5" oninput="updateSelectedEl('xm', this.value)">
                                </div>
                                <div>
                                    <label class="eo-sub-label" for="insYm">Posisi Atas Y (m)</label>
                                    <input type="number" id="insYm" class="eo-input" min="0" max="200" step="0.5" oninput="updateSelectedEl('ym', this.value)">
                                </div>
                            </div>
                            <div style="margin-bottom:0.65rem;">
                                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.25rem;">
                                    <label class="eo-sub-label" for="insRot" style="margin:0;">Rotasi Bebas (Derajat)</label>
                                    <span id="insRotVal" class="eo-badge eo-badge-slate">0°</span>
                                </div>
                                <input type="range" id="insRot" min="0" max="345" step="15" value="0" class="custom-range-slider" oninput="updateSelectedEl('rot', this.value)">
                            </div>
                            <div style="display:flex; gap:0.35rem; flex-wrap:wrap;">
                                <button type="button" class="eo-btn-secondary" style="flex:1; font-size:0.71rem; padding:0.4rem;" onclick="rotateSelectedEl(-45)">↺ -45°</button>
                                <button type="button" class="eo-btn-secondary" style="flex:1; font-size:0.71rem; padding:0.4rem;" onclick="rotateSelectedEl(45)">↻ +45°</button>
                                <button type="button" class="eo-btn-secondary" style="flex:1; font-size:0.71rem; padding:0.4rem;" onclick="duplicateSelectedEl()">Duplikat</button>
                                <button type="button" class="eo-btn-danger" style="flex:1; font-size:0.71rem; padding:0.4rem;" onclick="deleteSelectedEl()">Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Canvas Area --}}
                <div>
                    <div class="lv-canvas-stage-wrap">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.7rem;">
                            <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                                <span id="lvDimBadge" class="eo-badge eo-badge-slate">50m × 40m (2.000 m&sup2;)</span>
                                <span id="lvCanvasHint" style="font-size:0.74rem; color:#64748b; font-weight:600;">Seret elemen atau klik kanan</span>
                            </div>
                            <div class="eo-mode-switch no-print" role="tablist" aria-label="Pilih mode tampilan denah">
                                <button type="button" id="lvBtn2d" class="eo-mode-btn active" onclick="setLayoutMode('2d')">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                                    <span>Mode 2D</span>
                                </button>
                                <button type="button" id="lvBtn3d" class="eo-mode-btn" onclick="setLayoutMode('3d')">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                                    <span>Mode 3D</span>
                                </button>
                            </div>
                        </div>

                        {{-- 3D Street View / Camera Mode Sub-Bar --}}
                        <div id="lv3dPovBar" class="lv-3d-pov-bar no-print">
                            <div style="display:flex; align-items:center; gap:0.4rem; flex-wrap:wrap;">
                                <span class="eo-sub-label" style="margin:0;">Kamera 3D:</span>
                                <button type="button" id="povBtnOrbit" class="eo-btn-preset active" onclick="set3dCamMode('orbit')">Orbit Bebas</button>
                                <button type="button" id="povBtnThird" class="eo-btn-preset" onclick="set3dCamMode('third')">Jalan Karakter (3rd Person)</button>
                                <button type="button" id="povBtnFirst" class="eo-btn-preset" onclick="set3dCamMode('first')">Mata Karakter (1st Person POV)</button>
                            </div>
                            <span id="lvPovKeyHint" style="font-size:0.7rem; color:#64748b; font-weight:600;">Seret objek untuk pindah posisi</span>
                        </div>

                        <div id="lvCanvas" class="lv-canvas" style="aspect-ratio: 50 / 40;"></div>
                        <div id="lv3dStage" class="eo-3d-stage" style="display:none; height:490px;">
                            <div class="eo-3d-hud">
                                <span id="lv3dHudTip" class="eo-3d-tip">Seret objek untuk pindah • Klik kanan menu cepat • Putar kamera di lantai</span>
                                <button type="button" class="eo-3d-reset-btn" onclick="resetLayout3dCam()">Reset Kamera</button>
                            </div>
                            {{-- Mobile & Desktop Street-View Walk D-Pad --}}
                            <div id="lvWalkPad" class="lv-walk-pad" aria-label="Kontrol Jalan Karakter">
                                <span></span>
                                <button type="button" class="lv-walk-btn" data-dir="fwd" title="Maju (W)">▲</button>
                                <span></span>
                                <button type="button" class="lv-walk-btn" data-dir="left" title="Kiri (A)">◀</button>
                                <button type="button" class="lv-walk-btn" data-dir="back" title="Mundur (S)">▼</button>
                                <button type="button" class="lv-walk-btn" data-dir="right" title="Kanan (D)">▶</button>
                            </div>
                            <div id="lv3dLoading" class="eo-3d-loading" style="display:none;">Memuat Simulasi Venue 3D...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Floating Right-Click Context Menu for 2D & 3D --}}
    <div id="lvContextMenu" class="lv-ctx-menu no-print" role="menu">
        <div class="lv-ctx-head">
            <div class="lv-ctx-title" id="lvCtxTitle">Elemen Venue</div>
            <div class="lv-ctx-sub" id="lvCtxSub">0×0m</div>
        </div>
        <button type="button" class="lv-ctx-btn" onclick="ctxFocusEdit()"><span>Edit Nama &amp; Ukuran</span><span>✎</span></button>
        <button type="button" class="lv-ctx-btn" onclick="ctxRotate(45)"><span>Putar +45°</span><span>↻</span></button>
        <button type="button" class="lv-ctx-btn" onclick="ctxRotate(90)"><span>Putar +90°</span><span>⟳</span></button>
        <button type="button" class="lv-ctx-btn" onclick="ctxDuplicate()"><span>Duplikat Elemen</span><span>⧉</span></button>
        <button type="button" class="lv-ctx-btn danger" onclick="ctxDelete()"><span>Hapus Elemen</span><span>✕</span></button>
    </div>

    @include('tools.partials._eo_tools_cta')

    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Cara Pakai Mode Street View &amp; Blueprint Jatim Expo Surabaya</h2>
            <p class="section-subtitle">Uji jarak pandang panggung langsung lewat mata karakter serta susun booth expo secara akurat</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg></div>
                    <h3 class="step-title">Pilih Venue Custom atau Jatim Expo</h3>
                    <p class="step-desc">Gunakan ukuran lahan bebas, atau klik template <strong>Jatim Expo Surabaya</strong> untuk langsung mendapat dimensi resmi Hall A (1.440 m&sup2;), Hall B (1.600 m&sup2;), Hall C (1.440 m&sup2;), serta Lantai 2 Mezzanine.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
                    <h3 class="step-title">Susun &amp; Klik Kanan Elemen</h3>
                    <p class="step-desc">Tambahkan tenda putih sarnafil, booth, kursi, damkar, PMI, dan mushola, lalu klik kanan atau seret langsung di tampilan 2D maupun 3D.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></div>
                    <h3 class="step-title">Jalan di Street View (1st / 3rd POV)</h3>
                    <p class="step-desc">Aktifkan mode <strong>Jalan Karakter</strong> atau <strong>Mata Karakter (POV)</strong> di Mode 3D memakai tombol WASD atau tombol arah layar HP untuk memeriksa jalur penonton.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
const LV_STORAGE_KEY = 'buyle_eo_layout_v3';

const LV_TYPES = {
    stage:     { label: 'Panggung Rigging',  wm: 14, hm: 8,   bg: '#18181b', color: '#ffffff' },
    foh:       { label: 'FOH Audio/Light',   wm: 6,  hm: 4,   bg: '#475569', color: '#ffffff' },
    backstage: { label: 'Tenda Backstage',   wm: 12, hm: 5,   bg: '#f1f5f9', color: '#0f172a' },
    tenda:     { label: 'Tenda Sarnafil',    wm: 5,  hm: 5,   bg: '#ffffff', color: '#0f172a' },
    standing:  { label: 'Area Festival',     wm: 26, hm: 15,  bg: '#dcfce7', color: '#166534' },
    seat:      { label: 'Blok Kursi VIP',    wm: 12, hm: 8,   bg: '#dbeafe', color: '#1e40af' },
    booth:     { label: 'Booth Sponsor',     wm: 4,  hm: 3,   bg: '#fef3c7', color: '#92400e' },
    gate:      { label: 'Gate Check-In QR',  wm: 10, hm: 3,   bg: '#1eb349', color: '#ffffff' },
    mushola:   { label: 'Mushola',           wm: 6,  hm: 5,   bg: '#d1fae5', color: '#065f46' },
    pmi:       { label: 'Pos PMI / Medis',   wm: 5,  hm: 5,   bg: '#fee2e2', color: '#991b1b' },
    damkar:    { label: 'Unit Damkar',       wm: 8,  hm: 3.5, bg: '#dc2626', color: '#ffffff' },
    toilet:    { label: 'Toilet Portabel',   wm: 6,  hm: 2.5, bg: '#e0f2fe', color: '#0369a1' },
    barikade:  { label: 'Barikade Besi',     wm: 14, hm: 1,   bg: '#94a3b8', color: '#ffffff' },
    exit:      { label: 'Pintu Darurat',     wm: 5,  hm: 2,   bg: '#ffedd5', color: '#c2410c' }
};

// Jatim Expo Surabaya Dimensions: Total Shell 56m (West-East) x 128m (South-North)
// L1: Meeting Room Selatan (270m2) | Hall C (36x40=1440m2) + Coffee Toffee | Hall B (40x40=1600m2) + Perm Stage (320m2) + Lobby (168m2) | Hall A (36x40=1440m2) + Sopeso | Meeting Room Utara (270m2)
const JX_DEFAULT_FLOORS = {
    1: [
        { id: 101, type: 'standing', label: 'Area Festival Hall B', xm: 12, ym: 48, wm: 28, hm: 32, rot: 0 },
        { id: 102, type: 'barikade', label: 'Barikade Stage',       xm: 9,  ym: 46, wm: 1,  hm: 36, rot: 0 },
        { id: 103, type: 'foh',      label: 'FOH Mixer Hall B',     xm: 36, ym: 60, wm: 5,  hm: 8,  rot: 90 },
        { id: 104, type: 'seat',     label: 'Kursi VIP Hall A',     xm: 12, ym: 92, wm: 26, hm: 20, rot: 0 },
        { id: 105, type: 'booth',    label: 'Booth Hall C 1',       xm: 12, ym: 16, wm: 6,  hm: 6,  rot: 0 },
        { id: 106, type: 'booth',    label: 'Booth Hall C 2',       xm: 24, ym: 16, wm: 6,  hm: 6,  rot: 0 },
        { id: 107, type: 'booth',    label: 'Booth Hall C 3',       xm: 12, ym: 28, wm: 6,  hm: 6,  rot: 0 },
        { id: 108, type: 'gate',     label: 'Gate Lobby Utama',     xm: 46, ym: 54, wm: 3,  hm: 20, rot: 90 },
        { id: 109, type: 'pmi',      label: 'Pos PMI Hall B',       xm: 40, ym: 86, wm: 4.5,hm: 4.5,rot: 0 }
    ],
    2: [
        { id: 201, type: 'booth',    label: 'VIP Lounge Lantai 2',  xm: 14, ym: 4,   wm: 14, hm: 5, rot: 0 },
        { id: 202, type: 'tenda',    label: 'Meja Press / Media',   xm: 46, ym: 56,  wm: 4,  hm: 6, rot: 0 },
        { id: 203, type: 'mushola',  label: 'Mushola Lantai 2',     xm: 48, ym: 4,   wm: 5,  hm: 5, rot: 0 }
    ]
};

const LV_PRESETS = {
    jx_expo: {
        venue: 'jx_expo',
        floor: 1,
        roomW: 56,
        roomH: 128,
        jxFloors: JSON.parse(JSON.stringify(JX_DEFAULT_FLOORS)),
        items: JSON.parse(JSON.stringify(JX_DEFAULT_FLOORS[1]))
    },
    konser: {
        venue: 'custom', floor: 1, roomW: 50, roomH: 40,
        items: [
            { id: 1,  type: 'backstage', label: 'Tenda Backstage Artis', xm: 16, ym: 1.5, wm: 18, hm: 5,   rot: 0 },
            { id: 2,  type: 'stage',     label: 'Panggung Rigging 14x8m', xm: 18, ym: 7,   wm: 14, hm: 8,   rot: 0 },
            { id: 3,  type: 'barikade',  label: 'Barikade Depan',         xm: 16, ym: 15.5,wm: 18, hm: 1,   rot: 0 },
            { id: 4,  type: 'standing',  label: 'Area Festival Standing', xm: 11, ym: 17,  wm: 28, hm: 13,  rot: 0 },
            { id: 5,  type: 'foh',       label: 'FOH Mixer & Lighting',   xm: 22, ym: 30.5,wm: 6,  hm: 4,   rot: 0 },
            { id: 6,  type: 'tenda',     label: 'Tenda Sarnafil Ticketing',xm: 3, ym: 32,  wm: 5,  hm: 5,   rot: 0 },
            { id: 7,  type: 'tenda',     label: 'Tenda Sarnafil Sponsor',  xm: 42, ym: 32, wm: 5,  hm: 5,   rot: 0 },
            { id: 8,  type: 'booth',     label: 'Booth UMKM 1',           xm: 2,  ym: 18,  wm: 4,  hm: 4,   rot: 0 },
            { id: 9,  type: 'booth',     label: 'Booth UMKM 2',           xm: 2,  ym: 23,  wm: 4,  hm: 4,   rot: 0 },
            { id: 10, type: 'mushola',   label: 'Mushola + Wudhu',        xm: 42, ym: 16,  wm: 6,  hm: 5,   rot: 0 },
            { id: 11, type: 'toilet',    label: 'Toilet Portabel',        xm: 42, ym: 22.5,wm: 6,  hm: 3,   rot: 0 },
            { id: 12, type: 'pmi',       label: 'Pos PMI / Ambulans',     xm: 2,  ym: 7,   wm: 5,  hm: 5,   rot: 0 },
            { id: 13, type: 'damkar',    label: 'Unit Damkar',            xm: 40, ym: 7,   wm: 8,  hm: 3.5, rot: 0 },
            { id: 14, type: 'exit',      label: 'Pintu Darurat',          xm: 2,  ym: 2,   wm: 5,  hm: 2,   rot: 0 },
            { id: 15, type: 'gate',      label: 'Gate Check-In QR',       xm: 19, ym: 36,  wm: 12, hm: 3,   rot: 0 }
        ]
    },
    seminar: {
        venue: 'custom', floor: 1, roomW: 26, roomH: 20,
        items: [
            { id: 1, type: 'stage', label: 'Panggung Seminar',  xm: 7,  ym: 1.5, wm: 12, hm: 4,   rot: 0 },
            { id: 2, type: 'seat',  label: 'Blok Kursi Kiri',   xm: 3,  ym: 7,   wm: 9,  hm: 8,   rot: 0 },
            { id: 3, type: 'seat',  label: 'Blok Kursi Kanan',  xm: 14, ym: 7,   wm: 9,  hm: 8,   rot: 0 },
            { id: 4, type: 'booth', label: 'Meja Registrasi',   xm: 3,  ym: 16,  wm: 6,  hm: 2.5, rot: 0 },
            { id: 5, type: 'gate',  label: 'Gate Check-In QR',  xm: 13, ym: 16,  wm: 8,  hm: 2.5, rot: 0 }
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
            { id: 10,type: 'gate',  label: 'Gerbang Masuk Expo', xm: 13, ym: 23.5, wm: 14, hm: 3, rot: 0 }
        ]
    }
};

let lvState = loadLvState();
let selectedId = null;
let lvCurrentMode = '2d';
let lv3dStage = null;
let lv3dMeshes = [];
let lv3dGroupMap = {};

// Street-View / Avatar Walk State
let lv3dCamMode = 'orbit'; // 'orbit' | 'third' | 'first'
let lvAvatar = null;
let lvWalk = { x: 0, z: 10, yaw: 0, pitch: -0.08, speed: 0, phase: 0 };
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

function loadLayoutPreset(key) {
    lvState = JSON.parse(JSON.stringify(LV_PRESETS[key] || LV_PRESETS.konser));
    selectedId = null;
    syncLvInputs();
    renderLayoutCanvas();
    if (lvCurrentMode === '3d') resetLayout3dCam();
    if (window.eoShowToast) window.eoShowToast(key === 'jx_expo' ? 'Blueprint Jatim Expo Surabaya dimuat' : 'Template layout dimuat');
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
    if (lvCurrentMode === '3d' && lv3dCamMode === 'orbit') resetLayout3dCam();
    if (window.eoShowToast) window.eoShowToast('Beralih ke Lantai ' + floorNum + ' Jatim Expo');
}

function clearLayoutItems() {
    lvState.items = [];
    selectedId = null;
    renderLayoutCanvas();
}

function syncLvInputs() {
    const isJx = lvState.venue === 'jx_expo';
    const rwInput = document.getElementById('lvRoomW');
    const rhInput = document.getElementById('lvRoomH');
    rwInput.value = lvState.roomW;
    rhInput.value = lvState.roomH;
    rwInput.disabled = isJx;
    rhInput.disabled = isJx;

    document.getElementById('lvLockedBadge').style.display = isJx ? 'inline-flex' : 'none';
    document.getElementById('presetBtnJx').classList.toggle('active', isJx);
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
    if (lvState.venue === 'jx_expo') return;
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
    const t = LV_TYPES[typeKey];
    if (!t) return;
    const wm = Math.min(t.wm, lvState.roomW);
    const hm = Math.min(t.hm, lvState.roomH);
    const id = Date.now() + Math.floor(Math.random() * 100);
    lvState.items.push({
        id: id, type: typeKey, label: t.label,
        xm: Math.max(0, Number(((lvState.roomW - wm) / 2).toFixed(1))),
        ym: Math.max(0, Number(((lvState.roomH - hm) / 2).toFixed(1))),
        wm: wm, hm: hm, rot: 0
    });
    selectedId = id;
    renderLayoutCanvas();
}

function renderInspector() {
    const item = lvState.items.find(el => el.id === selectedId);
    const emptyMsg = document.getElementById('lvEmptyInspect');
    const form = document.getElementById('lvInspectForm');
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
}

function updateSelectedEl(field, val) {
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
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
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    item.rot = (((Number(item.rot || 0) + deltaDeg) % 360) + 360) % 360;
    renderLayoutCanvas();
}

function duplicateSelectedEl() {
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    const copy = Object.assign({}, item, {
        id: Date.now(),
        xm: Math.min(lvState.roomW - item.wm, item.xm + 2),
        ym: Math.min(lvState.roomH - item.hm, item.ym + 2)
    });
    lvState.items.push(copy);
    selectedId = copy.id;
    renderLayoutCanvas();
}

function deleteSelectedEl() {
    lvState.items = lvState.items.filter(el => el.id !== selectedId);
    selectedId = null;
    renderLayoutCanvas();
}

// 2D Blueprint Underlay for JX Jatim Expo (Matches L1 & L2 Uploaded Drawings 100%)
function getJxBlueprintSvg(floorNum) {
    if (floorNum === 2) {
        return `<svg class="lv-blueprint-svg" viewBox="0 0 56 128" preserveAspectRatio="none">
            <rect x="0" y="0" width="56" height="128" fill="#f8fafc"/>
            <!-- Open Void Looking Down to Lantai 1 Halls -->
            <rect x="6" y="13" width="38" height="104" fill="#ffffff" stroke="#94a3b8" stroke-dasharray="1.2 1.2" stroke-width="0.3"/>
            <text x="24" y="64" text-anchor="middle" fill="#94a3b8" font-size="2.6" font-weight="700">OPEN ATRIUM (PANDANGAN KE HALL A·B·C LANTAI 1)</text>
            <!-- South Orange Mezzanine (45m x 10m) -->
            <path d="M 7,12 L 45,12 L 45,3 L 7,3 Z" fill="#f59e0b" fill-opacity="0.72" stroke="#18181b" stroke-width="0.35"/>
            <path d="M 12,3 Q 27,-1 43,3" fill="none" stroke="#334155" stroke-width="0.45"/>
            <text x="26" y="8" text-anchor="middle" fill="#18181b" font-size="1.9" font-weight="800">MEZZANINE SELATAN (45m × 10m)</text>
            <!-- Top-Right Mushola (6m x 10m) -->
            <rect x="45.5" y="3" width="7.5" height="9" fill="#dcfce7" stroke="#15803d" stroke-width="0.35"/>
            <text x="49.2" y="8" text-anchor="middle" fill="#15803d" font-size="1.6" font-weight="800">MUSHOLLA</text>
            <!-- East Mezzanine Corridor (40m - 24m - 40m) -->
            <rect x="44" y="12" width="8.5" height="40" fill="#f59e0b" fill-opacity="0.72" stroke="#18181b" stroke-width="0.3"/>
            <rect x="44" y="52" width="8.5" height="24" fill="#f59e0b" fill-opacity="0.82" stroke="#18181b" stroke-width="0.3"/>
            <path d="M 44,54 Q 40,64 44,74" fill="#94a3b8" stroke="#18181b" stroke-width="0.3"/>
            <rect x="44" y="76" width="8.5" height="41" fill="#f59e0b" fill-opacity="0.72" stroke="#18181b" stroke-width="0.3"/>
            <text x="48.5" y="32" text-anchor="middle" fill="#18181b" font-size="1.7" font-weight="700" transform="rotate(-90 48.5 32)">BALKON TIMUR (40m)</text>
            <text x="48.5" y="64" text-anchor="middle" fill="#18181b" font-size="1.7" font-weight="800" transform="rotate(-90 48.5 64)">ATRIUM BALCONY (24m)</text>
            <text x="48.5" y="96" text-anchor="middle" fill="#18181b" font-size="1.7" font-weight="700" transform="rotate(-90 48.5 96)">BALKON TIMUR (40m)</text>
            <!-- North Gray Mezzanine -->
            <rect x="7" y="117" width="44" height="8" fill="#94a3b8" fill-opacity="0.7" stroke="#18181b" stroke-width="0.35"/>
            <text x="29" y="121.5" text-anchor="middle" fill="#0f172a" font-size="1.9" font-weight="800">MEZZANINE UTARA</text>
        </svg>`;
    }
    return `<svg class="lv-blueprint-svg" viewBox="0 0 56 128" preserveAspectRatio="none">
        <rect x="0" y="0" width="56" height="128" fill="#ffffff"/>
        <!-- Meeting Room Selatan (270m2) -->
        <path d="M 8,10 L 45,10 L 45,3 Q 26,0 8,3 Z" fill="#fef08a" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="7.2" text-anchor="middle" fill="#0f172a" font-size="2" font-weight="800">MEETING ROOM SELATAN (270m²)</text>
        <!-- Hall C (36m x 40m = 1440 m2) -->
        <rect x="8" y="10" width="37" height="36" fill="#ffffff" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="28" text-anchor="middle" fill="#94a3b8" font-size="3.6" font-weight="800">HALL C (1.440 m²)</text>
        <text x="2.2" y="28" text-anchor="middle" fill="#dc2626" font-size="1.9" font-weight="700" transform="rotate(-90 2.2 28)">36 m</text>
        <!-- Hall B (39/40m x 40m = 1600 m2) -->
        <rect x="8" y="46" width="37" height="38" fill="#ffffff" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="65" text-anchor="middle" fill="#94a3b8" font-size="3.8" font-weight="800">HALL B (1.600 m²)</text>
        <!-- Permanent Stage (320m2) -->
        <path d="M 8,47 L 3,51 L 3,79 L 8,83 Z" fill="#f8fafc" stroke="#1e3a8a" stroke-width="0.45"/>
        <text x="5.5" y="65" text-anchor="middle" fill="#1e3a8a" font-size="1.6" font-weight="800" transform="rotate(-90 5.5 65)">PERMANENT STAGE (320 m²)</text>
        <!-- Hall A (36m x 40m = 1440 m2) -->
        <rect x="8" y="84" width="37" height="34" fill="#ffffff" stroke="#18181b" stroke-width="0.35"/>
        <text x="26.5" y="101" text-anchor="middle" fill="#94a3b8" font-size="3.6" font-weight="800">HALL A (1.440 m²)</text>
        <text x="2.2" y="101" text-anchor="middle" fill="#dc2626" font-size="1.9" font-weight="700" transform="rotate(-90 2.2 101)">36 m</text>
        <!-- Coffee Toffee, Lobby (168m2), Sopeso East Strip -->
        <rect x="45" y="12" width="7.5" height="33" fill="#fef08a" stroke="#18181b" stroke-width="0.3"/>
        <text x="48.8" y="28" text-anchor="middle" fill="#0f172a" font-size="1.7" font-weight="800" transform="rotate(-90 48.8 28)">COFFEE TOFFEE</text>
        <rect x="45" y="45" width="7.5" height="39" fill="#f1f5f9" stroke="#18181b" stroke-width="0.3"/>
        <text x="48.8" y="65" text-anchor="middle" fill="#64748b" font-size="1.8" font-weight="800" transform="rotate(-90 48.8 65)">LOBBY (168 m²) · 38.8m</text>
        <rect x="45" y="84" width="7.5" height="33" fill="#fef08a" stroke="#18181b" stroke-width="0.3"/>
        <text x="48.8" y="101" text-anchor="middle" fill="#0f172a" font-size="1.7" font-weight="800" transform="rotate(-90 48.8 101)">SOPESO</text>
        <!-- Toilets -->
        <rect x="46" y="4" width="6.5" height="7" fill="#ffffff" stroke="#18181b" stroke-width="0.3"/>
        <text x="49.2" y="8" text-anchor="middle" fill="#475569" font-size="1.3" font-weight="700">TOILET</text>
        <rect x="46" y="118" width="6.5" height="7" fill="#ffffff" stroke="#18181b" stroke-width="0.3"/>
        <text x="49.2" y="122" text-anchor="middle" fill="#475569" font-size="1.3" font-weight="700">TOILET</text>
        <!-- Meeting Room Utara (270m2) -->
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
        div.style.background = meta.bg;
        div.style.color = meta.color;

        const wTxt = Number(item.wm).toFixed(1).replace(/\.0$/, '');
        const hTxt = Number(item.hm).toFixed(1).replace(/\.0$/, '');
        div.innerHTML = `<span>${escapeHtml(item.label)}</span><small>${wTxt}×${hTxt}m</small>`;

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
        el.setPointerCapture(e.pointerId);
        const canvas = document.getElementById('lvCanvas');
        const rect = canvas.getBoundingClientRect();
        const startX = e.clientX;
        const startY = e.clientY;
        const origXm = item.xm;
        const origYm = item.ym;

        document.querySelectorAll('.lv-item').forEach(node => node.classList.remove('selected'));
        el.classList.add('selected');
        renderInspector();

        function onMove(ev) {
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

    menu.classList.add('show');
    const mw = menu.offsetWidth || 215;
    const mh = menu.offsetHeight || 220;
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
function ctxRotate(deg) { hideLvContextMenu(); rotateSelectedEl(deg); }
function ctxDuplicate() { hideLvContextMenu(); duplicateSelectedEl(); }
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

function setLayoutMode(mode) {
    lvCurrentMode = mode;
    hideLvContextMenu();
    document.getElementById('lvBtn2d').classList.toggle('active', mode === '2d');
    document.getElementById('lvBtn3d').classList.toggle('active', mode === '3d');
    document.getElementById('lvCanvas').style.display = mode === '2d' ? 'block' : 'none';
    document.getElementById('lv3dStage').style.display = mode === '3d' ? 'block' : 'none';
    document.getElementById('lv3dPovBar').classList.toggle('show', mode === '3d');
    document.getElementById('lvCanvasHint').textContent = mode === '3d'
        ? 'Seret objek 3D, klik kanan aksi, atau jelajahi mode Street View'
        : 'Seret elemen di denah 2D atau klik kanan untuk aksi cepat';

    if (mode === '3d') {
        const ld = document.getElementById('lv3dLoading');
        ld.style.display = 'flex';
        loadBuyleThree(function () {
            ld.style.display = 'none';
            if (!lv3dStage) {
                const container = document.getElementById('lv3dStage');
                const d = Math.max(lvState.roomW, lvState.roomH);
                lv3dStage = buyleCreateThreeStage(container, [d * 0.52, d * 0.55, d * 0.8]);
                attach3dInteractions(container);
                initWalkControls(container);
            }
            renderLayout3d();
            if (lv3dCamMode === 'orbit') resetLayout3dCam();
        });
    } else {
        set3dCamMode('orbit');
    }
}

function set3dCamMode(mode) {
    lv3dCamMode = mode;
    document.getElementById('povBtnOrbit').classList.toggle('active', mode === 'orbit');
    document.getElementById('povBtnThird').classList.toggle('active', mode === 'third');
    document.getElementById('povBtnFirst').classList.toggle('active', mode === 'first');

    const isWalk = (mode === 'third' || mode === 'first');
    document.getElementById('lvWalkPad').classList.toggle('show', isWalk);
    document.getElementById('lv3dHudTip').textContent = isWalk
        ? 'Tombol WASD / Panah untuk jalan • Seret layar untuk tengok 360°'
        : 'Seret objek untuk pindah • Klik kanan menu cepat • Putar kamera di lantai';
    document.getElementById('lvPovKeyHint').textContent = isWalk
        ? (mode === 'first' ? 'Kamera di mata karakter (1.68m)' : 'Kamera di belakang karakter')
        : 'Seret objek untuk pindah posisi';

    if (!lv3dStage) return;
    lv3dStage.controls.enabled = !isWalk;

    if (isWalk) {
        if (!lvAvatar) lvAvatar = build3dCharacter();
        if (!lv3dStage.scene.children.includes(lvAvatar.group)) lv3dStage.scene.add(lvAvatar.group);
        lvAvatar.group.visible = (mode === 'third');
        const floorY = (lvState.venue === 'jx_expo' && (lvState.floor || 1) === 2) ? 5.2 : 0;
        if (lvState.venue === 'jx_expo' && lvState.floor === 2) {
            lvWalk.x = 20; lvWalk.z = 0; // Start on L2 East Balcony looking down into Hall B
            lvWalk.yaw = Math.PI / 2;
        } else {
            lvWalk.x = 0; lvWalk.z = Math.min(18, lvState.roomH * 0.25);
            lvWalk.yaw = 0;
        }
        lvWalk.pitch = -0.06;
        lvAvatar.group.position.set(lvWalk.x, floorY, lvWalk.z);
        startWalkLoop();
    } else {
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

    const legGeo = new THREE.BoxGeometry(0.2, 0.68, 0.22);
    const legL = new THREE.Mesh(legGeo, pantsMat); legL.position.set(-0.14, 0.36, 0); legL.castShadow = true;
    const legR = new THREE.Mesh(legGeo, pantsMat); legR.position.set(0.14, 0.36, 0); legR.castShadow = true;

    const armGeo = new THREE.BoxGeometry(0.16, 0.58, 0.18);
    const armL = new THREE.Mesh(armGeo, bodyMat); armL.position.set(-0.38, 1.04, 0);
    const armR = new THREE.Mesh(armGeo, bodyMat); armR.position.set(0.38, 1.04, 0);
    grp.add(legL, legR, armL, armR);

    return { group: grp, legL, legR, armL, armR };
}

function initWalkControls(container) {
    // Keyboard movement when in 3rd / 1st Person
    document.addEventListener('keydown', function (e) {
        if (lvCurrentMode !== '3d' || lv3dCamMode === 'orbit') return;
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(document.activeElement?.tagName)) return;
        if (e.code === 'KeyW' || e.code === 'ArrowUp')    { lvKeys.fwd = true; e.preventDefault(); }
        if (e.code === 'KeyS' || e.code === 'ArrowDown')  { lvKeys.back = true; e.preventDefault(); }
        if (e.code === 'KeyA' || e.code === 'ArrowLeft')  { lvKeys.left = true; e.preventDefault(); }
        if (e.code === 'KeyD' || e.code === 'ArrowRight') { lvKeys.right = true; e.preventDefault(); }
        if (e.key === 'Shift') lvKeys.shift = true;
    });
    document.addEventListener('keyup', function (e) {
        if (e.code === 'KeyW' || e.code === 'ArrowUp')    lvKeys.fwd = false;
        if (e.code === 'KeyS' || e.code === 'ArrowDown')  lvKeys.back = false;
        if (e.code === 'KeyA' || e.code === 'ArrowLeft')  lvKeys.left = false;
        if (e.code === 'KeyD' || e.code === 'ArrowRight') lvKeys.right = false;
        if (e.key === 'Shift') lvKeys.shift = false;
    });

    // Touch / Mouse D-Pad
    document.querySelectorAll('.lv-walk-btn').forEach(btn => {
        const dir = btn.dataset.dir;
        const on = (e) => { e.preventDefault(); e.stopPropagation(); lvKeys[dir] = true; };
        const off = (e) => { e.preventDefault(); lvKeys[dir] = false; };
        btn.addEventListener('pointerdown', on);
        btn.addEventListener('pointerup', off);
        btn.addEventListener('pointercancel', off);
        btn.addEventListener('pointerleave', off);
    });

    // Look around with pointer drag inside walk mode
    let looking = false, lastX = 0, lastY = 0;
    container.addEventListener('pointerdown', function (e) {
        if (lvCurrentMode !== '3d' || lv3dCamMode === 'orbit' || e.button !== 0) return;
        if (e.target.closest('.lv-walk-pad') || e.target.closest('.eo-3d-reset-btn')) return;
        looking = true; lastX = e.clientX; lastY = e.clientY;
    });
    window.addEventListener('pointermove', function (e) {
        if (!looking || lv3dCamMode === 'orbit') return;
        const dx = e.clientX - lastX;
        const dy = e.clientY - lastY;
        lastX = e.clientX; lastY = e.clientY;
        lvWalk.yaw -= dx * 0.0055;
        lvWalk.pitch = Math.max(-0.85, Math.min(0.65, lvWalk.pitch - dy * 0.004));
    });
    window.addEventListener('pointerup', function () { looking = false; });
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
        if (lvKeys.fwd)   { lvWalk.x += fwdX * moveSpd; lvWalk.z += fwdZ * moveSpd; moved = true; }
        if (lvKeys.back)  { lvWalk.x -= fwdX * moveSpd; lvWalk.z -= fwdZ * moveSpd; moved = true; }
        if (lvKeys.left)  { lvWalk.x -= rgtX * moveSpd; lvWalk.z -= rgtZ * moveSpd; moved = true; }
        if (lvKeys.right) { lvWalk.x += rgtX * moveSpd; lvWalk.z += rgtZ * moveSpd; moved = true; }

        const halfW = lvState.roomW / 2 - 0.8;
        const halfH = lvState.roomH / 2 - 0.8;
        lvWalk.x = Math.max(-halfW, Math.min(halfW, lvWalk.x));
        lvWalk.z = Math.max(-halfH, Math.min(halfH, lvWalk.z));

        const floorY = (lvState.venue === 'jx_expo' && (lvState.floor || 1) === 2) ? 5.2 : 0;

        if (lvAvatar) {
            lvAvatar.group.position.set(lvWalk.x, floorY, lvWalk.z);
            lvAvatar.group.rotation.y = lvWalk.yaw;
            if (moved) {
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
        if (lv3dCamMode === 'first') {
            cam.position.set(lvWalk.x, floorY + 1.68, lvWalk.z);
            cam.lookAt(
                lvWalk.x + Math.cos(lvWalk.pitch) * fwdX * 12,
                floorY + 1.68 + Math.sin(lvWalk.pitch) * 12,
                lvWalk.z + Math.cos(lvWalk.pitch) * fwdZ * 12
            );
        } else {
            const distBack = 5.4;
            cam.position.set(
                lvWalk.x - fwdX * distBack,
                floorY + 3.0 - Math.sin(lvWalk.pitch) * 1.8,
                lvWalk.z - fwdZ * distBack
            );
            cam.lookAt(lvWalk.x + fwdX * 4, floorY + 1.45, lvWalk.z + fwdZ * 4);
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
        e.preventDefault();
        const hit = raycastItems(e.clientX, e.clientY);
        if (hit) showLvContextMenu(e.clientX, e.clientY, hit.item);
        else hideLvContextMenu();
    });

    container.addEventListener('pointerdown', function (e) {
        if (e.button !== 0 || lvCurrentMode !== '3d' || lv3dCamMode !== 'orbit') return;
        hideLvContextMenu();
        const hit = raycastItems(e.clientX, e.clientY);
        if (!hit) { lv3dStage.controls.enabled = true; return; }
        selectedId = hit.item.id;
        draggingItem = hit.item;
        lv3dStage.controls.enabled = false;
        highlight3dSelection();
        renderInspector();
        renderLayoutCanvasDomOnly();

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
    });

    container.addEventListener('pointermove', function (e) {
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
        draggingItem = null;
        if (lv3dStage && lv3dCamMode === 'orbit') lv3dStage.controls.enabled = true;
        try { container.releasePointerCapture(e.pointerId); } catch (err) {}
        renderLayoutCanvasDomOnly();
        saveLvState();
    }
    container.addEventListener('pointerup', stopDrag);
    container.addEventListener('pointercancel', stopDrag);
}

function highlight3dSelection() {
    Object.keys(lv3dGroupMap).forEach(idStr => {
        const grp = lv3dGroupMap[idStr];
        if (grp && grp.userData.selRing) grp.userData.selRing.visible = (Number(idStr) === Number(selectedId));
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

// 3D Architectural Shell for Jatim Expo Surabaya (Lantai 1 + Lantai 2 Mezzanine + Iconic EXPO Vaulted Roof)
function buildJxJatimExpo3d(THREE, rw, rh) {
    const jxGrp = new THREE.Group();
    const ox = -rw / 2, oz = -rh / 2; // Map 0..56 and 0..128 into centered coords

    // Hall A/B/C concrete hall floor + Pillars
    const hallFloor = new THREE.Mesh(new THREE.BoxGeometry(37, 0.24, 108), new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.85 }));
    hallFloor.position.set(ox + 8 + 18.5, -0.02, oz + 10 + 54);
    hallFloor.receiveShadow = true;
    jxGrp.add(hallFloor);

    // Permanent Stage (320 m2) on West Hall B (x=3..8, z=47..83)
    const permStage = new THREE.Mesh(new THREE.BoxGeometry(5.5, 1.35, 36), new THREE.MeshStandardMaterial({ color: 0x1e293b }));
    permStage.position.set(ox + 5.75, 0.675, oz + 65);
    permStage.castShadow = true;
    jxGrp.add(permStage);
    const psSprite = buyleMakeTextSprite('PERMANENT STAGE', '320 m² (Hall B)', '#1e3a8a', '#ffffff', 7.5, 2.2);
    psSprite.position.set(ox + 5.75, 3.2, oz + 65);
    jxGrp.add(psSprite);

    // Meeting Room Selatan & Utara (Yellow 270 m2)
    [[6.5, '#fef08a', 'MEETING ROOM SELATAN (270m²)'], [121.5, '#fef08a', 'MEETING ROOM UTARA (270m²)']].forEach(mr => {
        const box = new THREE.Mesh(new THREE.BoxGeometry(37, 4.2, 7), new THREE.MeshStandardMaterial({ color: 0xfde047, roughness: 0.7 }));
        box.position.set(ox + 26.5, 2.1, oz + mr[0]);
        jxGrp.add(box);
        const sp = buyleMakeTextSprite(mr[2], '', '#fef08a', '#0f172a', 9.5, 2.1);
        sp.position.set(ox + 26.5, 5.4, oz + mr[0]);
        jxGrp.add(sp);
    });

    // Sopeso & Coffee Toffee Wings (Yellow L1 East Strip) & Lobby (168m2)
    [28.5, 100.5].forEach(cz => {
        const wing = new THREE.Mesh(new THREE.BoxGeometry(7.5, 3.8, 33), new THREE.MeshStandardMaterial({ color: 0xfef08a, roughness: 0.7 }));
        wing.position.set(ox + 48.75, 1.9, oz + cz);
        jxGrp.add(wing);
    });
    const lobby = new THREE.Mesh(new THREE.BoxGeometry(8, 0.26, 39), new THREE.MeshStandardMaterial({ color: 0xe2e8f0 }));
    lobby.position.set(ox + 49, 0.05, oz + 64.5);
    jxGrp.add(lobby);

    // Hall C, B, A Label Sprites on L1
    [
        ['HALL C', '1.440 m² (36×40m)', 28],
        ['HALL B', '1.600 m² (40×40m)', 65],
        ['HALL A', '1.440 m² (36×40m)', 101]
    ].forEach(h => {
        const hSp = buyleMakeTextSprite(h[0], h[1], '#f1f5f9', '#475569', 9, 2.4);
        hSp.position.set(ox + 26.5, 0.9, oz + h[2]);
        jxGrp.add(hSp);
    });

    // LANTAI 2 MEZZANINE DECKS (Floating at y = 5.2m with Glass Balustrades)
    const mezMat = new THREE.MeshStandardMaterial({ color: 0xf59e0b, roughness: 0.6, transparent: true, opacity: 0.92 });
    const railMat = new THREE.MeshStandardMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.35 });

    // South Mezzanine (45m x 10m) + East Corridor (40m + 24m + 40m = 104m) + North Gray Deck
    const mSouth = new THREE.Mesh(new THREE.BoxGeometry(44, 0.35, 10), mezMat);
    mSouth.position.set(ox + 29, 5.02, oz + 7.5);
    jxGrp.add(mSouth);

    const mEast = new THREE.Mesh(new THREE.BoxGeometry(8.5, 0.35, 105), mezMat);
    mEast.position.set(ox + 48.25, 5.02, oz + 64.5);
    jxGrp.add(mEast);

    const mNorth = new THREE.Mesh(new THREE.BoxGeometry(44, 0.35, 8), new THREE.MeshStandardMaterial({ color: 0x94a3b8, roughness: 0.7 }));
    mNorth.position.set(ox + 29, 5.02, oz + 121);
    jxGrp.add(mNorth);

    // L2 Glass Guardrail overlooking Hall A/B/C
    const eastRail = new THREE.Mesh(new THREE.BoxGeometry(0.15, 1.1, 105), railMat);
    eastRail.position.set(ox + 44.1, 5.75, oz + 64.5);
    jxGrp.add(eastRail);

    // Arched Steel Trusses matching iconic JX EXPO Curved Roof silhouette (overhead)
    const archMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, transparent: true, opacity: 0.32 });
    for (let z = 14; z <= 114; z += 20) {
        const arch = new THREE.Mesh(new THREE.TorusGeometry(27, 0.45, 8, 28, Math.PI), archMat);
        arch.position.set(0, 0, oz + z);
        jxGrp.add(arch);
    }

    lv3dStage.group.add(jxGrp);
}

function buildElement3dMesh(THREE, item, rw, rh, floorY) {
    const iw = item.wm, id = item.hm;
    const cx = (item.xm + iw / 2) - rw / 2;
    const cz = (item.ym + id / 2) - rh / 2;
    const meta = LV_TYPES[item.type] || LV_TYPES.booth;
    let topY = 2.0;
    const objGroup = new THREE.Group();

    if (item.type === 'stage') {
        const deckH = 1.4, rigH = 6.2;
        const trussMat = new THREE.MeshStandardMaterial({ color: 0xcbd5e1, metalness: 0.5, roughness: 0.35 });
        const blackMat = new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.7 });
        const deck = new THREE.Mesh(new THREE.BoxGeometry(iw, deckH, id), blackMat);
        deck.position.set(0, deckH / 2, 0); deck.castShadow = true; deck.receiveShadow = true; objGroup.add(deck);

        for (let s = 0; s < 3; s++) {
            const st = new THREE.Mesh(new THREE.BoxGeometry(1.1, (s+1)*0.42, 0.45), new THREE.MeshStandardMaterial({ color: 0x334155 }));
            st.position.set(iw / 2 + 0.55, ((s+1)*0.42)/2, id * 0.25 - s * 0.55); objGroup.add(st);
        }
        [[-iw/2+0.3,-id/2+0.3],[iw/2-0.3,-id/2+0.3],[-iw/2+0.3,id/2-0.3],[iw/2-0.3,id/2-0.3]].forEach(p => {
            const col = new THREE.Mesh(new THREE.BoxGeometry(0.42, rigH, 0.42), trussMat);
            col.position.set(p[0], deckH + rigH / 2, p[1]); col.castShadow = true; objGroup.add(col);
        });
        const roof = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.4, 0.45, id + 0.4), blackMat);
        roof.position.set(0, deckH + rigH + 0.2, 0); roof.castShadow = true; objGroup.add(roof);
        const led = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.56, rigH * 0.58, 0.22), new THREE.MeshStandardMaterial({ color: 0x0f172a, emissive: 0x16a34a, emissiveIntensity: 0.35 }));
        led.position.set(0, deckH + rigH * 0.45, -id * 0.36); objGroup.add(led);
        [-iw * 0.36, iw * 0.36].forEach(lx => {
            const spk = new THREE.Mesh(new THREE.BoxGeometry(0.85, 2.2, 0.75), new THREE.MeshStandardMaterial({ color: 0x27272a }));
            spk.position.set(lx, deckH + rigH - 1.5, id * 0.38); objGroup.add(spk);
        });
        topY = deckH + rigH + 1.2;

    } else if (item.type === 'foh') {
        const platH = 0.65;
        const deck = new THREE.Mesh(new THREE.BoxGeometry(iw, platH, id), new THREE.MeshStandardMaterial({ color: 0x334155 }));
        deck.position.set(0, platH / 2, 0); deck.castShadow = true; objGroup.add(deck);
        const fohTent = build3dSarnafilTent(THREE, iw, id, 2.6, 1.3, 0xffffff, false);
        fohTent.position.y = platH; objGroup.add(fohTent);
        const table = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.68, 0.9, id * 0.32), new THREE.MeshStandardMaterial({ color: 0x0f172a }));
        table.position.set(0, platH + 0.45, -id * 0.15); objGroup.add(table);
        const consoleBox = new THREE.Mesh(new THREE.BoxGeometry(iw * 0.55, 0.25, id * 0.22), new THREE.MeshStandardMaterial({ color: 0x38bdf8, emissive: 0x0284c7, emissiveIntensity: 0.4 }));
        consoleBox.position.set(0, platH + 0.98, -id * 0.15); objGroup.add(consoleBox);
        topY = platH + 4.2;

    } else if (item.type === 'tenda') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.5, 1.6, 0xffffff, false));
        topY = 4.5;

    } else if (item.type === 'backstage') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.7, 1.4, 0xffffff, true, 0xe2e8f0));
        topY = 4.5;

    } else if (item.type === 'mushola') {
        objGroup.add(build3dSarnafilTent(THREE, iw, id, 2.5, 1.5, 0xffffff, true, 0xf8fafc));
        const carpet = new THREE.Mesh(new THREE.BoxGeometry(iw + 0.2, 0.1, id + 0.2), new THREE.MeshStandardMaterial({ color: 0x15803d }));
        carpet.position.set(0, 0.05, 0); objGroup.add(carpet);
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

    } else if (item.type === 'gate') {
        const gMat = new THREE.MeshStandardMaterial({ color: 0x16a34a, roughness: 0.45 });
        const pilGeo = new THREE.BoxGeometry(0.75, 2.9, Math.min(1.2, id));
        const p1 = new THREE.Mesh(pilGeo, gMat); p1.position.set(-iw/2 + 0.45, 1.45, 0);
        const p2 = new THREE.Mesh(pilGeo, gMat); p2.position.set(iw/2 - 0.45, 1.45, 0);
        const header = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.75, Math.min(1.2, id)), new THREE.MeshStandardMaterial({ color: 0x18181b }));
        header.position.set(0, 3.1, 0); objGroup.add(p1, p2, header);
        topY = 3.9;

    } else if (item.type === 'seat') {
        const base = new THREE.Mesh(new THREE.BoxGeometry(iw, 0.1, id), new THREE.MeshStandardMaterial({ color: 0xdbeafe }));
        base.position.y = 0.05; objGroup.add(base);
        const cols = Math.max(2, Math.floor(iw / 1.5)), rows = Math.max(2, Math.floor(id / 1.5));
        const chairMat = new THREE.MeshStandardMaterial({ color: 0x2563eb });
        const cGeo = new THREE.BoxGeometry(0.55, 0.65, 0.55);
        for (let r = 0; r < rows; r++) {
            for (let c = 0; c < cols; c++) {
                if (cols >= 4 && c === Math.floor(cols / 2)) continue;
                const ch = new THREE.Mesh(cGeo, chairMat);
                ch.position.set(-iw/2 + (c + 0.5) * (iw / cols), 0.42, -id/2 + (r + 0.5) * (id / rows));
                objGroup.add(ch);
            }
        }
        topY = 1.3;

    } else if (item.type === 'toilet') {
        const units = Math.max(1, Math.floor(iw / 1.3)), uw = (iw - 0.2) / units;
        for (let u = 0; u < units; u++) {
            const cabin = new THREE.Mesh(new THREE.BoxGeometry(uw * 0.9, 2.2, id * 0.9), new THREE.MeshStandardMaterial({ color: u % 2 === 0 ? 0x0284c7 : 0x38bdf8 }));
            cabin.position.set(-iw/2 + (u + 0.5) * uw, 1.1, 0); cabin.castShadow = true; objGroup.add(cabin);
        }
        topY = 2.6;

    } else if (item.type === 'barikade') {
        const bar = new THREE.Mesh(new THREE.BoxGeometry(iw, 1.1, Math.max(0.25, id * 0.5)), new THREE.MeshStandardMaterial({ color: 0x64748b, metalness: 0.4 }));
        bar.position.set(0, 0.55, 0); objGroup.add(bar);
        topY = 1.6;

    } else {
        const colHex = item.type === 'standing' ? 0x22c55e : 0xf97316;
        const h = item.type === 'standing' ? 0.14 : 2.2;
        const m = new THREE.Mesh(
            new THREE.BoxGeometry(iw, h, id),
            new THREE.MeshStandardMaterial({ color: colHex, transparent: item.type === 'standing', opacity: item.type === 'standing' ? 0.45 : 0.95 })
        );
        m.position.set(0, h / 2, 0); m.receiveShadow = true; objGroup.add(m);
        topY = h + 0.6;
    }

    objGroup.position.set(cx, floorY, cz);
    objGroup.rotation.y = -((Number(item.rot || 0) * Math.PI) / 180);
    return { objGroup, topY, meta };
}

function renderLayout3d() {
    if (!lv3dStage || !window.THREE) return;
    const THREE = window.THREE;
    lv3dStage.clearGroup();
    lv3dMeshes = [];
    lv3dGroupMap = {};

    const rw = lvState.roomW || 50;
    const rh = lvState.roomH || 40;

    // Ground Base
    const floor = new THREE.Mesh(
        new THREE.BoxGeometry(rw, 0.22, rh),
        new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.9 })
    );
    floor.position.set(0, -0.11, 0);
    floor.receiveShadow = true;
    lv3dStage.group.add(floor);

    const grid = new THREE.GridHelper(Math.max(rw, rh), Math.max(10, Math.round(Math.max(rw, rh) / 3)), 0xcbd5e1, 0xe2e8f0);
    grid.position.y = 0.01;
    lv3dStage.group.add(grid);

    if (lvState.venue === 'jx_expo') {
        buildJxJatimExpo3d(THREE, rw, rh);
        // Also render the inactive floor's items gently beneath/above so looking across mezzanine looks full!
        const otherFloor = (lvState.floor || 1) === 1 ? 2 : 1;
        const otherY = otherFloor === 2 ? 5.2 : 0;
        const otherItems = (lvState.jxFloors && lvState.jxFloors[otherFloor]) ? lvState.jxFloors[otherFloor] : [];
        otherItems.forEach(item => {
            const built = buildElement3dMesh(THREE, item, rw, rh, otherY);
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
        const built = buildElement3dMesh(THREE, item, rw, rh, activeFloorY);
        const objGroup = built.objGroup;

        const selRing = new THREE.Mesh(
            new THREE.BoxGeometry(item.wm + 0.6, 0.08, item.hm + 0.6),
            new THREE.MeshBasicMaterial({ color: 0x1eb349, transparent: true, opacity: 0.42 })
        );
        selRing.position.set(0, 0.06, 0);
        selRing.visible = (item.id === selectedId);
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
        const sprite = buyleMakeTextSprite(item.label, wTxt + '×' + hTxt + 'm', built.meta.bg, built.meta.color, Math.max(4.8, Math.min(8.5, item.wm * 0.7)), 1.9);
        sprite.position.set(0, built.topY + 0.9, 0);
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

    const outW = lvState.venue === 'jx_expo' ? 880 : 1280;
    const outH = Math.round(outW * (lvState.roomH / lvState.roomW));
    const c = document.createElement('canvas');
    c.width = outW;
    c.height = outH + 64;
    const ctx = c.getContext('2d');

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, c.width, c.height);
    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 18px Montserrat, sans-serif';
    const titlePrefix = lvState.venue === 'jx_expo' ? `Jatim Expo Surabaya (Lantai ${lvState.floor || 1})` : 'Denah Venue Event';
    ctx.fillText(`${titlePrefix} · ${lvState.roomW}m × ${lvState.roomH}m (${(lvState.roomW * lvState.roomH).toLocaleString('id-ID')} m²)`, 24, 36);

    const ox = 24, oy = 56, rw = outW - 48, rh = outH - 20;
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(ox, oy, rw, rh);
    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth = 3;
    ctx.strokeRect(ox, oy, rw, rh);

    lvState.items.forEach(item => {
        const meta = LV_TYPES[item.type] || LV_TYPES.booth;
        const ix = ox + (item.xm / lvState.roomW) * rw;
        const iy = oy + (item.ym / lvState.roomH) * rh;
        const iw = (item.wm / lvState.roomW) * rw;
        const ih = (item.hm / lvState.roomH) * rh;
        ctx.save();
        ctx.translate(ix + iw / 2, iy + ih / 2);
        if (item.rot) ctx.rotate((Number(item.rot) * Math.PI) / 180);
        ctx.fillStyle = meta.bg;
        ctx.fillRect(-iw / 2, -ih / 2, iw, ih);
        ctx.strokeStyle = '#334155';
        ctx.lineWidth = 1.6;
        ctx.strokeRect(-iw / 2, -ih / 2, iw, ih);
        ctx.fillStyle = meta.color;
        ctx.font = 'bold 12px Montserrat, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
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
renderLayoutCanvas();
</script>
@endsection
