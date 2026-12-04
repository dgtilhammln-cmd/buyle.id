@extends('layouts.app')

@section('title', $seo['title'] ?? 'Desainer Layout Venue Event 2D Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
@include('tools.partials._eo_three_helpers')
<style>
    .lv-workspace {
        display: grid;
        grid-template-columns: 270px 1fr;
        gap: 1.25rem;
        align-items: start;
    }
    .lv-sidebar {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    .lv-palette-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.45rem;
    }
    .lv-add-btn {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 9px;
        padding: 0.5rem 0.55rem;
        font-size: 0.74rem;
        font-weight: 700;
        color: #1e293b;
        cursor: pointer;
        font-family: 'Montserrat', sans-serif;
        text-align: left;
        transition: all 0.15s ease;
    }
    .lv-add-btn:hover { border-color: #1eb349; background: #f0fdf4; color: #15803d; }
    .lv-color-dot { width: 10px; height: 10px; border-radius: 3px; flex-shrink: 0; }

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
    .lv-item {
        position: absolute;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 6px;
        cursor: grab;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.25rem;
        line-height: 1.2;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
        border: 2px solid rgba(255, 255, 255, 0.8);
        touch-action: none;
    }
    .lv-item.selected {
        outline: 2.5px solid #1eb349;
        outline-offset: 2px;
        z-index: 30;
    }
    .lv-item small { font-size: 0.63rem; opacity: 0.85; font-weight: 600; }

    .lv-inspector {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.9rem;
    }
    @media (max-width: 900px) {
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
        <h1 class="convert-hero-title">Desainer Layout Venue &amp; Panggung 2D Interaktif</h1>
        <p class="convert-hero-desc">
            Rancang tata letak panggung, FOH, blok kursi, area standing, booth sponsor, gerbang check-in QR, hingga pintu darurat di layar HP maupun desktop lalu unduh gambar denahnya.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            <div class="eo-toolbar">
                <div class="eo-toolbar-group">
                    <span class="eo-sub-label" style="margin:0;">Template Denah:</span>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('konser')">Konser &amp; FOH</button>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('seminar')">Seminar Theater</button>
                    <button type="button" class="eo-btn-preset" onclick="loadLayoutPreset('expo')">Expo / Booth</button>
                    <button type="button" class="eo-btn-preset" onclick="clearLayoutItems()">Kosongkan</button>
                </div>
                <div class="eo-toolbar-group no-print">
                    <button type="button" class="eo-btn-primary" onclick="downloadLayoutPng()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span>Unduh Denah (PNG)</span>
                    </button>
                </div>
            </div>

            <div class="lv-workspace">
                {{-- Left Sidebar: Room Size, Add Elements, Selected Inspector --}}
                <div class="lv-sidebar">
                    <div class="eo-panel" style="margin:0;">
                        <div class="eo-sub-label">Dimensi Venue (Meter)</div>
                        <div class="eo-grid-2">
                            <div>
                                <input type="number" id="lvRoomW" class="eo-input" min="6" max="120" value="30" onchange="updateRoomSize()" title="Lebar (Meter)">
                                <span style="font-size:0.68rem; color:#64748b;">Lebar (m)</span>
                            </div>
                            <div>
                                <input type="number" id="lvRoomH" class="eo-input" min="6" max="120" value="20" onchange="updateRoomSize()" title="Panjang (Meter)">
                                <span style="font-size:0.68rem; color:#64748b;">Panjang (m)</span>
                            </div>
                        </div>
                    </div>

                    <div class="eo-panel" style="margin:0;">
                        <div class="eo-sub-label">Tambah Elemen ke Denah</div>
                        <div class="lv-palette-grid">
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('stage')"><span class="lv-color-dot" style="background:#0f172a;"></span>Panggung</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('foh')"><span class="lv-color-dot" style="background:#475569;"></span>FOH Audio</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('standing')"><span class="lv-color-dot" style="background:#16a34a;"></span>Area Festival</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('seat')"><span class="lv-color-dot" style="background:#2563eb;"></span>Blok Kursi</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('booth')"><span class="lv-color-dot" style="background:#d97706;"></span>Booth Sponsor</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('gate')"><span class="lv-color-dot" style="background:#1eb349;"></span>Gate QR</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('medis')"><span class="lv-color-dot" style="background:#dc2626;"></span>Pos P3K</button>
                            <button type="button" class="lv-add-btn" onclick="addLayoutEl('exit')"><span class="lv-color-dot" style="background:#ea580c;"></span>Pintu Darurat</button>
                        </div>
                    </div>

                    <div class="lv-inspector" id="lvInspector">
                        <div class="eo-sub-label" style="margin-bottom:0.5rem;">Edit Elemen Terpilih</div>
                        <p id="lvEmptyInspect" style="font-size:0.76rem; color:#64748b; margin:0;">Ketuk/klik elemen di denah untuk ubah label, ukuran (m), atau hapus.</p>
                        <div id="lvInspectForm" style="display:none;">
                            <div style="margin-bottom:0.6rem;">
                                <label class="eo-sub-label" for="insLabel">Label Elemen</label>
                                <input type="text" id="insLabel" class="eo-input" oninput="updateSelectedEl('label', this.value)">
                            </div>
                            <div class="eo-grid-2" style="margin-bottom:0.6rem;">
                                <div>
                                    <label class="eo-sub-label" for="insW">Lebar (%)</label>
                                    <input type="number" id="insW" class="eo-input" min="5" max="100" oninput="updateSelectedEl('w', this.value)">
                                </div>
                                <div>
                                    <label class="eo-sub-label" for="insH">Tinggi (%)</label>
                                    <input type="number" id="insH" class="eo-input" min="5" max="100" oninput="updateSelectedEl('h', this.value)">
                                </div>
                            </div>
                            <div style="display:flex; gap:0.45rem;">
                                <button type="button" class="eo-btn-secondary" style="flex:1; font-size:0.74rem; padding:0.45rem;" onclick="duplicateSelectedEl()">Duplikat</button>
                                <button type="button" class="eo-btn-danger" style="flex:1;" onclick="deleteSelectedEl()">Hapus</button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Canvas Area --}}
                <div>
                    <div class="lv-canvas-stage-wrap">
                        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.7rem;">
                            <div style="display:flex; align-items:center; gap:0.5rem; flex-wrap:wrap;">
                                <span id="lvDimBadge" class="eo-badge eo-badge-slate">30m × 20m (600 m&sup2;)</span>
                                <span id="lvCanvasHint" style="font-size:0.74rem; color:#64748b; font-weight:600;">Seret / geser elemen di kanvas 2D</span>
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
                        <div id="lvCanvas" class="lv-canvas" style="aspect-ratio: 30 / 20;"></div>
                        <div id="lv3dStage" class="eo-3d-stage" style="display:none;">
                            <div class="eo-3d-hud">
                                <span class="eo-3d-tip">Seret untuk putar 360° • Scroll / cubit untuk zoom</span>
                                <button type="button" class="eo-3d-reset-btn" onclick="resetLayout3dCam()">Reset Kamera</button>
                            </div>
                            <div id="lv3dLoading" class="eo-3d-loading" style="display:none;">Memuat tampilan 3D Three.js...</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('tools.partials._eo_tools_cta')

    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Cara Merancang Floor Plan Venue di Buyle Tools</h2>
            <p class="section-subtitle">Susun tata letak panggung, stan tenant, dan jalur masuk pengunjung dalam hitungan menit</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg></div>
                    <h3 class="step-title">Atur Dimensi Ruangan</h3>
                    <p class="step-desc">Masukkan ukuran lebar dan panjang gedung dalam meter, atau pilih langsung template konser, seminar, dan pameran.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 9l-3 3 3 3M9 5l3-3 3 3M19 9l3 3-3 3M9 19l3 3 3-3"/></svg></div>
                    <h3 class="step-title">Geser &amp; Atur Zona</h3>
                    <p class="step-desc">Tambahkan blok panggung, gate check-in QR, booth sponsor, dan jalur keluar darurat lalu sesuaikan ukuran lewat sentuhan atau mouse.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></div>
                    <h3 class="step-title">Unduh PNG untuk Proposal</h3>
                    <p class="step-desc">Ekspor denah menjadi gambar PNG resolusi tinggi siap pakai untuk lampiran izin keramaian, technical meeting vendor, dan proposal sponsor.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
const LV_STORAGE_KEY = 'buyle_eo_layout_v1';
const LV_TYPES = {
    stage:    { label: 'Panggung Utama', w: 46, h: 16, bg: '#0f172a', color: '#ffffff' },
    foh:      { label: 'FOH Audio/Light', w: 18, h: 10, bg: '#475569', color: '#ffffff' },
    standing: { label: 'Area Festival', w: 68, h: 40, bg: '#dcfce7', color: '#166534' },
    seat:     { label: 'Blok Kursi', w: 34, h: 36, bg: '#dbeafe', color: '#1e40af' },
    booth:    { label: 'Booth Sponsor', w: 14, h: 12, bg: '#fef3c7', color: '#92400e' },
    gate:     { label: 'Gate Check-In QR', w: 22, h: 9, bg: '#1eb349', color: '#ffffff' },
    medis:    { label: 'Pos P3K', w: 13, h: 10, bg: '#fee2e2', color: '#991b1b' },
    exit:     { label: 'Pintu Darurat', w: 15, h: 8, bg: '#ffedd5', color: '#c2410c' }
};

const LV_PRESETS = {
    konser: {
        roomW: 30, roomH: 20,
        items: [
            { id: 1, type: 'stage', label: 'Panggung Utama', x: 27, y: 4, w: 46, h: 18 },
            { id: 2, type: 'standing', label: 'Area Festival Standing', x: 16, y: 26, w: 68, h: 42 },
            { id: 3, type: 'foh', label: 'FOH Sound', x: 41, y: 71, w: 18, h: 11 },
            { id: 4, type: 'booth', label: 'Booth 1', x: 4, y: 30, w: 10, h: 16 },
            { id: 5, type: 'booth', label: 'Booth 2', x: 86, y: 30, w: 10, h: 16 },
            { id: 6, type: 'medis', label: 'Pos P3K', x: 4, y: 6, w: 12, h: 11 },
            { id: 7, type: 'exit', label: 'Pintu Darurat', x: 84, y: 6, w: 13, h: 9 },
            { id: 8, type: 'gate', label: 'Gate Check-In QR', x: 36, y: 88, w: 28, h: 9 }
        ]
    },
    seminar: {
        roomW: 22, roomH: 18,
        items: [
            { id: 1, type: 'stage', label: 'Panggung & Layar', x: 25, y: 4, w: 50, h: 15 },
            { id: 2, type: 'seat', label: 'Kursi Kiri', x: 12, y: 26, w: 34, h: 44 },
            { id: 3, type: 'seat', label: 'Kursi Kanan', x: 54, y: 26, w: 34, h: 44 },
            { id: 4, type: 'booth', label: 'Meja Registrasi', x: 14, y: 82, w: 26, h: 11 },
            { id: 5, type: 'gate', label: 'Pintu Masuk QR', x: 58, y: 82, w: 26, h: 11 }
        ]
    },
    expo: {
        roomW: 36, roomH: 24,
        items: [
            { id: 1, type: 'stage', label: 'Mini Stage', x: 35, y: 4, w: 30, h: 13 },
            { id: 2, type: 'booth', label: 'Tenant A1', x: 6, y: 25, w: 16, h: 14 },
            { id: 3, type: 'booth', label: 'Tenant A2', x: 6, y: 45, w: 16, h: 14 },
            { id: 4, type: 'booth', label: 'Tenant B1', x: 42, y: 30, w: 16, h: 14 },
            { id: 5, type: 'booth', label: 'Tenant B2', x: 42, y: 50, w: 16, h: 14 },
            { id: 6, type: 'booth', label: 'Tenant C1', x: 78, y: 25, w: 16, h: 14 },
            { id: 7, type: 'booth', label: 'Tenant C2', x: 78, y: 45, w: 16, h: 14 },
            { id: 8, type: 'gate', label: 'Gerbang Masuk Expo', x: 35, y: 86, w: 30, h: 10 }
        ]
    }
};

let lvState = loadLvState();
let selectedId = null;

function loadLvState() {
    try {
        const s = localStorage.getItem(LV_STORAGE_KEY);
        if (s) return JSON.parse(s);
    } catch (e) {}
    return JSON.parse(JSON.stringify(LV_PRESETS.konser));
}

function saveLvState() {
    try { localStorage.setItem(LV_STORAGE_KEY, JSON.stringify(lvState)); } catch (e) {}
}

function loadLayoutPreset(key) {
    lvState = JSON.parse(JSON.stringify(LV_PRESETS[key] || LV_PRESETS.konser));
    selectedId = null;
    syncLvInputs();
    renderLayoutCanvas();
    if (window.eoShowToast) window.eoShowToast('Template layout dimuat');
}

function clearLayoutItems() {
    lvState.items = [];
    selectedId = null;
    renderLayoutCanvas();
}

function syncLvInputs() {
    document.getElementById('lvRoomW').value = lvState.roomW;
    document.getElementById('lvRoomH').value = lvState.roomH;
    const canvas = document.getElementById('lvCanvas');
    canvas.style.aspectRatio = lvState.roomW + ' / ' + lvState.roomH;
    document.getElementById('lvDimBadge').textContent = lvState.roomW + 'm × ' + lvState.roomH + 'm (' + (lvState.roomW * lvState.roomH) + ' m²)';
}

function updateRoomSize() {
    lvState.roomW = Math.max(6, Math.min(120, Number(document.getElementById('lvRoomW').value) || 30));
    lvState.roomH = Math.max(6, Math.min(120, Number(document.getElementById('lvRoomH').value) || 20));
    syncLvInputs();
    saveLvState();
    if (lvCurrentMode === '3d') renderLayout3d();
}

function addLayoutEl(typeKey) {
    const t = LV_TYPES[typeKey];
    if (!t) return;
    const id = Date.now() + Math.floor(Math.random() * 100);
    lvState.items.push({
        id: id,
        type: typeKey,
        label: t.label,
        x: Math.max(2, Math.round(50 - t.w / 2)),
        y: Math.max(2, Math.round(50 - t.h / 2)),
        w: t.w,
        h: t.h
    });
    selectedId = id;
    renderLayoutCanvas();
    saveLvState();
}

function selectLayoutEl(id) {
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
    document.getElementById('insW').value = Math.round(item.w);
    document.getElementById('insH').value = Math.round(item.h);
}

function updateSelectedEl(field, val) {
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    if (field === 'w' || field === 'h') {
        item[field] = Math.max(5, Math.min(100, Number(val) || 10));
        item.x = Math.min(item.x, 100 - item.w);
        item.y = Math.min(item.y, 100 - item.h);
    } else {
        item[field] = val;
    }
    renderLayoutCanvas(false);
    saveLvState();
}

function duplicateSelectedEl() {
    const item = lvState.items.find(el => el.id === selectedId);
    if (!item) return;
    const copy = Object.assign({}, item, { id: Date.now(), x: Math.min(90, item.x + 4), y: Math.min(90, item.y + 4) });
    lvState.items.push(copy);
    selectedId = copy.id;
    renderLayoutCanvas();
    saveLvState();
}

function deleteSelectedEl() {
    lvState.items = lvState.items.filter(el => el.id !== selectedId);
    selectedId = null;
    renderLayoutCanvas();
    saveLvState();
}

function renderLayoutCanvas(refreshInspector = true) {
    const canvas = document.getElementById('lvCanvas');
    canvas.innerHTML = '';
    lvState.items.forEach(item => {
        const meta = LV_TYPES[item.type] || LV_TYPES.booth;
        const div = document.createElement('div');
        div.className = 'lv-item' + (item.id === selectedId ? ' selected' : '');
        div.style.left = item.x + '%';
        div.style.top = item.y + '%';
        div.style.width = item.w + '%';
        div.style.height = item.h + '%';
        div.style.background = meta.bg;
        div.style.color = meta.color;

        const wMeter = ((item.w / 100) * lvState.roomW).toFixed(1);
        const hMeter = ((item.h / 100) * lvState.roomH).toFixed(1);
        div.innerHTML = `<span>${escapeHtml(item.label)}</span><small>${wMeter}×${hMeter}m</small>`;

        attachDragHandlers(div, item);
        canvas.appendChild(div);
    });
    if (refreshInspector) renderInspector();
    saveLvState();
    if (lvCurrentMode === '3d') renderLayout3d();
}

function attachDragHandlers(el, item) {
    el.addEventListener('pointerdown', function (e) {
        e.preventDefault();
        e.stopPropagation();
        selectedId = item.id;
        el.setPointerCapture(e.pointerId);
        const canvas = document.getElementById('lvCanvas');
        const rect = canvas.getBoundingClientRect();
        const startX = e.clientX;
        const startY = e.clientY;
        const origX = item.x;
        const origY = item.y;

        document.querySelectorAll('.lv-item').forEach(node => node.classList.remove('selected'));
        el.classList.add('selected');
        renderInspector();

        function onMove(ev) {
            const dxPct = ((ev.clientX - startX) / rect.width) * 100;
            const dyPct = ((ev.clientY - startY) / rect.height) * 100;
            item.x = Math.max(0, Math.min(100 - item.w, origX + dxPct));
            item.y = Math.max(0, Math.min(100 - item.h, origY + dyPct));
            el.style.left = item.x + '%';
            el.style.top = item.y + '%';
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

function downloadLayoutPng() {
    if (lvCurrentMode === '3d' && lv3dStage) {
        lv3dStage.renderOnce();
        const a3 = document.createElement('a');
        a3.href = lv3dStage.renderer.domElement.toDataURL('image/png');
        a3.download = 'layout-venue-3d-buyletix.png';
        a3.click();
        if (window.eoShowToast) window.eoShowToast('Gambar render 3D PNG diunduh');
        return;
    }

    const outW = 1200;
    const outH = Math.round(outW * (lvState.roomH / lvState.roomW));
    const c = document.createElement('canvas');
    c.width = outW;
    c.height = outH + 60;
    const ctx = c.getContext('2d');

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, c.width, c.height);

    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 20px Montserrat, sans-serif';
    ctx.fillText('Denah Venue Event (' + lvState.roomW + 'm x ' + lvState.roomH + 'm = ' + (lvState.roomW * lvState.roomH) + ' m2) - BuyleTIX Tools', 24, 38);

    const ox = 24, oy = 56, rw = outW - 48, rh = outH - 20;
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(ox, oy, rw, rh);

    ctx.strokeStyle = '#e2e8f0';
    ctx.lineWidth = 1;
    for (let x = ox; x < ox + rw; x += 40) { ctx.beginPath(); ctx.moveTo(x, oy); ctx.lineTo(x, oy + rh); ctx.stroke(); }
    for (let y = oy; y < oy + rh; y += 40) { ctx.beginPath(); ctx.moveTo(ox, y); ctx.lineTo(ox + rw, y); ctx.stroke(); }

    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth = 4;
    ctx.strokeRect(ox, oy, rw, rh);

    lvState.items.forEach(item => {
        const meta = LV_TYPES[item.type] || LV_TYPES.booth;
        const ix = ox + (item.x / 100) * rw;
        const iy = oy + (item.y / 100) * rh;
        const iw = (item.w / 100) * rw;
        const ih = (item.h / 100) * rh;

        ctx.fillStyle = meta.bg;
        ctx.fillRect(ix, iy, iw, ih);
        ctx.strokeStyle = '#ffffff';
        ctx.lineWidth = 2;
        ctx.strokeRect(ix, iy, iw, ih);

        ctx.fillStyle = meta.color;
        ctx.font = 'bold 16px Montserrat, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(item.label, ix + iw / 2, iy + ih / 2 - 8, iw - 10);
        const wm = ((item.w / 100) * lvState.roomW).toFixed(1);
        const hm = ((item.h / 100) * lvState.roomH).toFixed(1);
        ctx.font = '600 12px Montserrat, sans-serif';
        ctx.fillText(wm + 'x' + hm + 'm', ix + iw / 2, iy + ih / 2 + 12, iw - 10);
    });

    const a = document.createElement('a');
    a.href = c.toDataURL('image/png');
    a.download = 'layout-venue-buyletix.png';
    a.click();
    if (window.eoShowToast) window.eoShowToast('Gambar denah PNG diunduh');
}

function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

let lvCurrentMode = '2d';
let lv3dStage = null;

function setLayoutMode(mode) {
    lvCurrentMode = mode;
    document.getElementById('lvBtn2d').classList.toggle('active', mode === '2d');
    document.getElementById('lvBtn3d').classList.toggle('active', mode === '3d');
    document.getElementById('lvCanvas').style.display = mode === '2d' ? 'block' : 'none';
    document.getElementById('lv3dStage').style.display = mode === '3d' ? 'block' : 'none';
    document.getElementById('lvCanvasHint').textContent = mode === '3d'
        ? 'Pratinjau 3D real-time skala meter nyata'
        : 'Seret / geser elemen di kanvas 2D';

    if (mode === '3d') {
        const ld = document.getElementById('lv3dLoading');
        ld.style.display = 'flex';
        loadBuyleThree(function () {
            ld.style.display = 'none';
            if (!lv3dStage) {
                const d = Math.max(lvState.roomW, lvState.roomH);
                lv3dStage = buyleCreateThreeStage(document.getElementById('lv3dStage'), [0, d * 0.72, d * 0.95]);
            }
            renderLayout3d();
        });
    }
}

function resetLayout3dCam() {
    if (!lv3dStage) return;
    const d = Math.max(lvState.roomW, lvState.roomH);
    lv3dStage.resetCamera([0, d * 0.72, d * 0.95], [0, 0, 0]);
}

function renderLayout3d() {
    if (!lv3dStage || !window.THREE) return;
    const THREE = window.THREE;
    lv3dStage.clearGroup();

    const rw = lvState.roomW || 30;
    const rh = lvState.roomH || 20;

    // Floor Slab
    const floor = new THREE.Mesh(
        new THREE.BoxGeometry(rw, 0.2, rh),
        new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.85 })
    );
    floor.position.set(0, -0.1, 0);
    floor.receiveShadow = true;
    lv3dStage.group.add(floor);

    const grid = new THREE.GridHelper(Math.max(rw, rh), Math.max(10, Math.round(Math.max(rw, rh) / 2)), 0xcbd5e1, 0xe2e8f0);
    grid.position.y = 0.01;
    lv3dStage.group.add(grid);

    // Subtle Perimeter Outline Walls
    const wallMat = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.7 });
    const rimH = 0.45, rimT = 0.18;
    [
        [rw, rimH, rimT, 0, rimH / 2, -rh / 2],
        [rw, rimH, rimT, 0, rimH / 2, rh / 2],
        [rimT, rimH, rh, -rw / 2, rimH / 2, 0],
        [rimT, rimH, rh, rw / 2, rimH / 2, 0]
    ].forEach(w => {
        const m = new THREE.Mesh(new THREE.BoxGeometry(w[0], w[1], w[2]), wallMat);
        m.position.set(w[3], w[4], w[5]);
        lv3dStage.group.add(m);
    });

    const H_MAP = {
        stage: 1.4, foh: 1.15, standing: 0.12, seat: 0.75,
        booth: 2.3, gate: 2.5, medis: 2.1, exit: 2.3
    };
    const C_MAP = {
        stage: 0x18181b, foh: 0x475569, standing: 0x22c55e, seat: 0x3b82f6,
        booth: 0xf59e0b, gate: 0x16a34a, medis: 0xef4444, exit: 0xf97316
    };

    lvState.items.forEach(item => {
        const iw = (item.w / 100) * rw;
        const id = (item.h / 100) * rh;
        const cx = ((item.x + item.w / 2) / 100 - 0.5) * rw;
        const cz = ((item.y + item.h / 2) / 100 - 0.5) * rh;
        const h = H_MAP[item.type] || 1.2;
        const col = C_MAP[item.type] || 0x64748b;

        if (item.type === 'seat') {
            // Tiered seating rows
            const rows = 4;
            const stepD = Math.max(0.4, (id * 0.85) / rows);
            for (let r = 0; r < rows; r++) {
                const rhRow = 0.4 + r * 0.22;
                const rowMesh = new THREE.Mesh(
                    new THREE.BoxGeometry(iw * 0.94, rhRow, stepD * 0.78),
                    new THREE.MeshStandardMaterial({ color: col, roughness: 0.65 })
                );
                rowMesh.position.set(cx, rhRow / 2, cz - id / 2 + stepD * (r + 0.6));
                rowMesh.castShadow = true;
                lv3dStage.group.add(rowMesh);
            }
        } else {
            const mat = new THREE.MeshStandardMaterial({
                color: col,
                roughness: 0.6,
                transparent: item.type === 'standing',
                opacity: item.type === 'standing' ? 0.55 : 0.95
            });
            const box = new THREE.Mesh(new THREE.BoxGeometry(iw, h, id), mat);
            box.position.set(cx, h / 2, cz);
            box.castShadow = item.type !== 'standing';
            box.receiveShadow = true;
            lv3dStage.group.add(box);

            if (item.type === 'stage') {
                // LED Backdrop Screen at back of stage
                const led = new THREE.Mesh(
                    new THREE.BoxGeometry(iw * 0.86, 2.6, 0.25),
                    new THREE.MeshStandardMaterial({ color: 0x0f172a, emissive: 0x1e293b })
                );
                led.position.set(cx, h + 1.3, cz - id * 0.38);
                led.castShadow = true;
                lv3dStage.group.add(led);
            }
        }

        const meta = LV_TYPES[item.type] || LV_TYPES.booth;
        const wm = iw.toFixed(1), hm = id.toFixed(1);
        const labelY = (item.type === 'stage' ? h + 3.4 : h + 1.15);
        const sprite = buyleMakeTextSprite(item.label, wm + '×' + hm + 'm', meta.bg, meta.color, Math.max(4.5, Math.min(8, iw * 0.85)), 1.9);
        sprite.position.set(cx, labelY, cz);
        lv3dStage.group.add(sprite);
    });
}

syncLvInputs();
renderLayoutCanvas();
</script>
@endsection
