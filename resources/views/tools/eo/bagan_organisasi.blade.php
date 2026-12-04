@extends('layouts.app')

@section('title', $seo['title'] ?? 'Pembuat Bagan Organisasi Panitia Event Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
@include('tools.partials._eo_three_helpers')
<style>
    .org-tree-scroll {
        overflow-x: auto;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1.5rem 1rem;
        margin-bottom: 1.25rem;
    }
    .org-tree ul {
        padding-top: 20px;
        position: relative;
        display: flex;
        justify-content: center;
        gap: 0.75rem;
        margin: 0;
        padding-left: 0;
        list-style: none;
    }
    .org-tree > ul { padding-top: 0; }
    .org-tree li {
        text-align: center;
        position: relative;
        padding: 20px 4px 0;
    }
    .org-tree > ul > li { padding-top: 0; }
    .org-tree li::before, .org-tree li::after {
        content: '';
        position: absolute;
        top: 0;
        right: 50%;
        border-top: 2px solid #cbd5e1;
        width: 50%;
        height: 20px;
    }
    .org-tree li::after {
        right: auto;
        left: 50%;
        border-left: 2px solid #cbd5e1;
    }
    .org-tree li:only-child::after, .org-tree li:only-child::before { display: none; }
    .org-tree li:only-child { padding-top: 0; }
    .org-tree li:first-child::before, .org-tree li:last-child::after { border: 0 none; }
    .org-tree li:last-child::before { border-right: 2px solid #cbd5e1; border-radius: 0 6px 0 0; }
    .org-tree li:first-child::after { border-radius: 6px 0 0 0; }
    .org-tree ul ul::before {
        content: '';
        position: absolute;
        top: 0;
        left: 50%;
        border-left: 2px solid #cbd5e1;
        width: 0;
        height: 20px;
    }
    .org-node-card {
        display: inline-block;
        min-width: 148px;
        max-width: 195px;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 0.65rem 0.75rem;
        box-shadow: 0 3px 8px rgba(15, 23, 42, 0.05);
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .org-node-card:hover, .org-node-card.active {
        border-color: #1eb349;
        box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.14);
    }
    .org-node-card.root-node {
        background: #18181b;
        border-color: #18181b;
        color: #ffffff;
    }
    .org-node-role { font-size: 0.76rem; font-weight: 800; line-height: 1.25; margin-bottom: 0.2rem; }
    .org-node-pic  { font-size: 0.74rem; font-weight: 600; color: #1eb349; }
    .org-node-card.root-node .org-node-pic { color: #b4e33d; }
    .org-node-pax  { font-size: 0.66rem; color: #64748b; margin-top: 0.2rem; font-weight: 600; }
    .org-node-card.root-node .org-node-pax { color: #cbd5e1; }

    @media (max-width: 640px) {
        .org-tree ul { flex-direction: column; align-items: stretch; padding-top: 8px; gap: 0.5rem; }
        .org-tree li { padding: 0 0 0 14px; text-align: left; border-left: 2px solid #cbd5e1; }
        .org-tree > ul > li { border-left: none; padding-left: 0; }
        .org-tree li::before, .org-tree li::after, .org-tree ul ul::before { display: none !important; }
        .org-node-card { width: 100%; max-width: none; }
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
                <li class="active" aria-current="page"><span>Bagan Organisasi</span></li>
            </ol>
        </nav>
    </div>

    @include('tools.partials._eo_tools_switcher', ['activeTool' => 'tools.bagan_organisasi'])

    <section class="convert-hero">
        <h1 class="convert-hero-title">Pembuat Bagan Organisasi Panitia Event Gratis</h1>
        <p class="convert-hero-desc">
            Rancang struktur organisasi Event Organizer, konser musik, maupun kepanitiaan BEM/UKM kampus dalam mode 2D maupun 3D interaktif. Edit jabatan, nama PIC, jumlah kru tiap divisi, lalu unduh PNG, CSV, atau cetak PDF.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            <div class="eo-toolbar">
                <div class="eo-toolbar-group">
                    <span class="eo-sub-label" style="margin:0;">Template Struktur:</span>
                    <button type="button" class="eo-btn-preset" onclick="loadOrgPreset('eo')">EO Konser / Festival</button>
                    <button type="button" class="eo-btn-preset" onclick="loadOrgPreset('bem')">Panitia Kampus / BEM</button>
                </div>
                <div class="eo-toolbar-group no-print">
                    <button type="button" class="eo-btn-secondary" onclick="downloadOrgPng()">Unduh Bagan PNG</button>
                    <button type="button" class="eo-btn-secondary" onclick="exportOrgCsv()">Export CSV</button>
                    <button type="button" class="eo-btn-primary" onclick="window.print()">Cetak Bagan PDF</button>
                </div>
            </div>

            {{-- Summary Stats --}}
            <div class="eo-grid-3" style="margin-bottom:1.25rem;">
                <div class="eo-stat-card highlight">
                    <div class="eo-stat-label">Total Kebutuhan Personel</div>
                    <div class="eo-stat-val" id="orgTotalCrew">0 Orang</div>
                    <div class="eo-stat-sub">Akumulasi seluruh divisi aktif</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Total Jabatan / Divisi</div>
                    <div class="eo-stat-val" id="orgTotalNodes">0 Posisi</div>
                    <div class="eo-stat-sub">Ketuk kartu di bagan untuk edit</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Divisi Terpilih</div>
                    <div class="eo-stat-val" id="orgActiveTitle" style="font-size:1rem;">Pilih kartu bagan</div>
                    <div class="eo-stat-sub">Tambah bawahan atau ubah nama PIC</div>
                </div>
            </div>

            <div class="eo-toolbar" style="margin-bottom:0.75rem;">
                <div class="eo-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>Pratinjau Struktur Organisasi</span>
                </div>
                <div class="eo-mode-switch no-print">
                    <button type="button" id="orgBtn2d" class="eo-mode-btn active" onclick="setOrgMode('2d')">Mode 2D</button>
                    <button type="button" id="orgBtn3d" class="eo-mode-btn" onclick="setOrgMode('3d')">Mode 3D</button>
                </div>
            </div>

            {{-- Visual Tree Chart (2D & 3D) --}}
            <div id="org2dWrap" class="org-tree-scroll">
                <div id="orgTreeWrap" class="org-tree"></div>
            </div>
            <div id="org3dStage" class="eo-3d-stage" style="display:none; margin-bottom:1.25rem;">
                <div class="eo-3d-hud">
                    <span class="eo-3d-tip">Ketuk kartu 3D untuk edit • Seret putar 360° • Scroll zoom</span>
                    <button type="button" class="eo-3d-reset-btn" onclick="resetOrg3dCam()">Reset Kamera</button>
                </div>
                <div id="org3dLoading" class="eo-3d-loading" style="display:none;">Memuat Bagan 3D Three.js...</div>
            </div>

            {{-- Editor Form for Selected Node --}}
            <div class="eo-panel no-print" id="orgEditorPanel">
                <div class="eo-panel-title">
                    <div class="eo-label">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Editor Posisi Terpilih</span>
                    </div>
                    <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                        <button type="button" class="eo-btn-primary" onclick="addOrgChild()">+ Tambah Bawahan di Divisi Ini</button>
                        <button type="button" class="eo-btn-danger" id="btnDelOrgNode" onclick="deleteOrgNode()">Hapus Posisi Ini</button>
                    </div>
                </div>

                <div class="eo-grid-3">
                    <div>
                        <label class="eo-sub-label" for="orgRoleInput">Nama Jabatan / Divisi</label>
                        <input type="text" id="orgRoleInput" class="eo-input" oninput="updateSelectedOrgNode('role', this.value)">
                    </div>
                    <div>
                        <label class="eo-sub-label" for="orgPicInput">Nama Koordinator (PIC)</label>
                        <input type="text" id="orgPicInput" class="eo-input" oninput="updateSelectedOrgNode('pic', this.value)">
                    </div>
                    <div>
                        <label class="eo-sub-label" for="orgCountInput">Jumlah Anggota / Kru</label>
                        <input type="number" id="orgCountInput" class="eo-input" min="1" max="500" oninput="updateSelectedOrgNode('count', this.value)">
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('tools.partials._eo_tools_cta')

    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Cara Menyusun Struktur Panitia Event yang Efektif</h2>
            <p class="section-subtitle">Pastikan rantai komando jelas antara pengarah acara, logistik, sponsor, dan tim gate check-in</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg></div>
                    <h3 class="step-title">Pilih Template EO / Kampus</h3>
                    <p class="step-desc">Mulai dari kerangka EO Festival atau Panitia BEM mahasiswa yang sudah mencakup divisi Acara, Ticketing &amp; Gate, Logistik, dan Sponsor.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/></svg></div>
                    <h3 class="step-title">Ketuk Kartu untuk Edit (2D &amp; 3D)</h3>
                    <p class="step-desc">Klik salah satu kartu divisi di mode 2D ataupun 3D lalu ubah nama PIC, tambah sub-divisi baru, dan masukkan jumlah personel yang dibutuhkan.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><rect x="6" y="14" width="12" height="8"/></svg></div>
                    <h3 class="step-title">Unduh PNG, CSV &amp; PDF</h3>
                    <p class="step-desc">Total keseluruhan kru otomatis terhitung untuk membantu perhitungan pos konsumsi di RAB serta lampiran SK atau presentasi kepanitiaan.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
const ORG_STORAGE_KEY = 'buyle_eo_org_v1';

const ORG_PRESETS = {
    eo: [
        { id: 1, parentId: null, role: 'Project Director', pic: 'Nama Direktur Acara', count: 1 },
        { id: 2, parentId: 1, role: 'Finance & Admin', pic: 'Bendahara EO', count: 2 },
        { id: 3, parentId: 1, role: 'Show & Stage Manager', pic: 'Koord. Acara', count: 5 },
        { id: 4, parentId: 1, role: 'Ticketing & Gate QR', pic: 'Koord. Gate', count: 6 },
        { id: 5, parentId: 1, role: 'Produksi, Keamanan & P3K', pic: 'Koord. Lapangan', count: 10 },
        { id: 6, parentId: 3, role: 'LO Talent & Pengisi Acara', pic: 'Lead LO', count: 4 },
        { id: 7, parentId: 4, role: 'Meja Helpdesk & Gelang', pic: 'Kru Registrasi', count: 3 }
    ],
    bem: [
        { id: 1, parentId: null, role: 'Ketua Pelaksana', pic: 'Nama Ketua Panitia', count: 1 },
        { id: 2, parentId: 1, role: 'Sekretaris & Perizinan', pic: 'Sekretaris', count: 2 },
        { id: 3, parentId: 1, role: 'Bendahara & Dana Usaha', pic: 'Bendahara', count: 2 },
        { id: 4, parentId: 1, role: 'Sie Acara & LO', pic: 'Koor Acara', count: 6 },
        { id: 5, parentId: 1, role: 'Sie Humas, Sponsor & Tiket', pic: 'Koor Humas', count: 5 },
        { id: 6, parentId: 1, role: 'Sie Perlengkapan & PDD', pic: 'Koor Perkap', count: 8 }
    ]
};

let orgNodes = loadOrgState();
let selectedOrgId = orgNodes[0]?.id || 1;
let orgCurrentMode = '2d';
let org3dStage = null;
let org3dPickables = [];

function loadOrgState() {
    try {
        const s = localStorage.getItem(ORG_STORAGE_KEY);
        if (s) return JSON.parse(s);
    } catch (e) {}
    return JSON.parse(JSON.stringify(ORG_PRESETS.eo));
}

function saveOrgState() {
    try { localStorage.setItem(ORG_STORAGE_KEY, JSON.stringify(orgNodes)); } catch (e) {}
}

function loadOrgPreset(key) {
    orgNodes = JSON.parse(JSON.stringify(ORG_PRESETS[key] || ORG_PRESETS.eo));
    selectedOrgId = orgNodes[0]?.id || 1;
    renderOrgChart();
    if (window.eoShowToast) window.eoShowToast('Template struktur organisasi dimuat');
}

function selectOrgNode(id) {
    selectedOrgId = id;
    renderOrgChart();
}

function syncOrgEditor() {
    const node = orgNodes.find(n => n.id === selectedOrgId) || orgNodes[0];
    if (!node) return;
    selectedOrgId = node.id;
    document.getElementById('orgActiveTitle').textContent = node.role;
    document.getElementById('orgRoleInput').value = node.role;
    document.getElementById('orgPicInput').value = node.pic;
    document.getElementById('orgCountInput').value = node.count;
    document.getElementById('btnDelOrgNode').disabled = (node.parentId === null);
    document.getElementById('btnDelOrgNode').style.opacity = (node.parentId === null) ? '0.45' : '1';
}

function updateSelectedOrgNode(field, val) {
    const node = orgNodes.find(n => n.id === selectedOrgId);
    if (!node) return;
    node[field] = field === 'count' ? Math.max(1, Number(val) || 1) : val;
    renderOrgChart(false);
}

function addOrgChild() {
    const id = Date.now();
    orgNodes.push({ id: id, parentId: selectedOrgId, role: 'Sub-Divisi Baru', pic: 'Nama PIC', count: 2 });
    selectedOrgId = id;
    renderOrgChart();
}

function deleteOrgNode() {
    const target = orgNodes.find(n => n.id === selectedOrgId);
    if (!target || target.parentId === null) return;
    const toRemove = new Set([target.id]);
    let added = true;
    while (added) {
        added = false;
        orgNodes.forEach(n => {
            if (n.parentId !== null && toRemove.has(n.parentId) && !toRemove.has(n.id)) {
                toRemove.add(n.id);
                added = true;
            }
        });
    }
    orgNodes = orgNodes.filter(n => !toRemove.has(n.id));
    selectedOrgId = target.parentId;
    renderOrgChart();
}

function buildOrgHtml(parentId) {
    const children = orgNodes.filter(n => n.parentId === parentId);
    if (!children.length) return '';
    let html = '<ul>';
    children.forEach(node => {
        const isRoot = node.parentId === null;
        const isActive = node.id === selectedOrgId;
        html += '<li>';
        html += `<div class="org-node-card ${isRoot ? 'root-node' : ''} ${isActive ? 'active' : ''}" onclick="selectOrgNode(${node.id})">
                    <div class="org-node-role">${escapeHtml(node.role)}</div>
                    <div class="org-node-pic">${escapeHtml(node.pic)}</div>
                    <div class="org-node-pax">${node.count} orang</div>
                 </div>`;
        html += buildOrgHtml(node.id);
        html += '</li>';
    });
    html += '</ul>';
    return html;
}

function renderOrgChart(refreshInputs = true) {
    document.getElementById('orgTreeWrap').innerHTML = buildOrgHtml(null);
    const totalCrew = orgNodes.reduce((acc, n) => acc + (Number(n.count) || 1), 0);
    document.getElementById('orgTotalCrew').textContent = totalCrew + ' Orang';
    document.getElementById('orgTotalNodes').textContent = orgNodes.length + ' Posisi';
    if (refreshInputs) syncOrgEditor();
    else {
        const active = orgNodes.find(n => n.id === selectedOrgId);
        if (active) document.getElementById('orgActiveTitle').textContent = active.role;
    }
    saveOrgState();
    if (orgCurrentMode === '3d') renderOrg3d();
}

function setOrgMode(mode) {
    orgCurrentMode = mode;
    document.getElementById('orgBtn2d').classList.toggle('active', mode === '2d');
    document.getElementById('orgBtn3d').classList.toggle('active', mode === '3d');
    document.getElementById('org2dWrap').style.display = mode === '2d' ? 'block' : 'none';
    document.getElementById('org3dStage').style.display = mode === '3d' ? 'block' : 'none';

    if (mode === '3d') {
        const ld = document.getElementById('org3dLoading');
        ld.style.display = 'flex';
        loadBuyleThree(function () {
            ld.style.display = 'none';
            if (!org3dStage) {
                const container = document.getElementById('org3dStage');
                org3dStage = buyleCreateThreeStage(container, [0, 8, 28]);
                org3dStage.controls.maxPolarAngle = Math.PI * 0.85;
                attachOrg3dClick(container);
            }
            renderOrg3d();
        });
    }
}

function resetOrg3dCam() {
    if (!org3dStage) return;
    org3dStage.resetCamera([0, 8, 28], [0, 1, 0]);
}

function attachOrg3dClick(container) {
    let downPos = null;
    container.addEventListener('pointerdown', function (e) {
        downPos = { x: e.clientX, y: e.clientY };
    });
    container.addEventListener('pointerup', function (e) {
        if (!downPos || !org3dStage || orgCurrentMode !== '3d') return;
        const dist = Math.hypot(e.clientX - downPos.x, e.clientY - downPos.y);
        if (dist > 6) return;
        const rect = org3dStage.renderer.domElement.getBoundingClientRect();
        const mouse = new window.THREE.Vector2(
            ((e.clientX - rect.left) / rect.width) * 2 - 1,
            -((e.clientY - rect.top) / rect.height) * 2 + 1
        );
        const ray = new window.THREE.Raycaster();
        ray.setFromCamera(mouse, org3dStage.camera);
        const hits = ray.intersectObjects(org3dPickables, false);
        if (hits.length) {
            const nodeId = hits[0].object.userData.orgNodeId;
            if (nodeId) selectOrgNode(nodeId);
        }
    });
}

function computeOrgTreeLayout() {
    const roots = orgNodes.filter(n => n.parentId === null);
    const positions = {};
    const X_STEP = 5.4;
    const Y_STEP = 4.6;

    let maxDepth = 0;
    let cursorX = 0;
    function assign(id, depth, startX) {
        maxDepth = Math.max(maxDepth, depth);
        const kids = orgNodes.filter(n => n.parentId === id);
        if (!kids.length) {
            positions[id] = { x: startX * X_STEP, depth: depth };
            return startX + 1;
        }
        let cx = startX;
        const childCenters = [];
        kids.forEach(k => {
            cx = assign(k.id, depth + 1, cx);
            childCenters.push(positions[k.id].x);
        });
        const avgX = childCenters.reduce((a, b) => a + b, 0) / childCenters.length;
        positions[id] = { x: avgX, depth: depth };
        return cx;
    }

    roots.forEach(r => { cursorX = assign(r.id, 0, cursorX); });

    const xs = Object.values(positions).map(p => p.x);
    const midX = xs.length ? (Math.min(...xs) + Math.max(...xs)) / 2 : 0;
    const midY = (maxDepth * Y_STEP) / 2;

    Object.keys(positions).forEach(id => {
        positions[id].x -= midX;
        positions[id].y = (maxDepth - positions[id].depth) * Y_STEP - midY + 2;
        positions[id].z = -positions[id].depth * 0.9;
    });
    return positions;
}

function makeOrgNodeTexture(node, isRoot, isActive) {
    const c = document.createElement('canvas');
    c.width = 512;
    c.height = 240;
    const ctx = c.getContext('2d');

    ctx.fillStyle = isRoot ? '#18181b' : '#ffffff';
    ctx.fillRect(0, 0, c.width, c.height);

    ctx.strokeStyle = isActive ? '#1eb349' : (isRoot ? '#b4e33d' : '#cbd5e1');
    ctx.lineWidth = isActive ? 14 : 6;
    ctx.strokeRect(6, 6, c.width - 12, c.height - 12);

    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    ctx.fillStyle = isRoot ? '#ffffff' : '#0f172a';
    ctx.font = 'bold 30px Montserrat, sans-serif';
    ctx.fillText(String(node.role || '').slice(0, 26), 256, 66, 460);

    ctx.fillStyle = isRoot ? '#b4e33d' : '#1eb349';
    ctx.font = 'bold 26px Montserrat, sans-serif';
    ctx.fillText(String(node.pic || '').slice(0, 28), 256, 128, 460);

    ctx.fillStyle = isRoot ? '#cbd5e1' : '#64748b';
    ctx.font = '600 22px Montserrat, sans-serif';
    ctx.fillText((node.count || 1) + ' orang', 256, 182);

    const tex = new window.THREE.CanvasTexture(c);
    tex.needsUpdate = true;
    return tex;
}

function renderOrg3d() {
    if (!org3dStage || !window.THREE) return;
    const THREE = window.THREE;
    org3dStage.clearGroup();
    org3dPickables = [];

    const pos = computeOrgTreeLayout();
    const cardW = 4.4, cardH = 2.05, cardD = 0.36;

    orgNodes.forEach(node => {
        const p = pos[node.id];
        if (!p) return;
        const isRoot = node.parentId === null;
        const isActive = node.id === selectedOrgId;

        const frontTex = makeOrgNodeTexture(node, isRoot, isActive);
        const sideColor = isActive ? 0x1eb349 : (isRoot ? 0x18181b : 0xcbd5e1);
        const sideMat = new THREE.MeshStandardMaterial({ color: sideColor, roughness: 0.55 });
        const faceMat = new THREE.MeshBasicMaterial({ map: frontTex });

        const box = new THREE.Mesh(
            new THREE.BoxGeometry(cardW, cardH, cardD),
            [sideMat, sideMat, sideMat, sideMat, faceMat, sideMat]
        );
        box.position.set(p.x, p.y, p.z);
        box.castShadow = true;
        box.userData.orgNodeId = node.id;
        org3dStage.group.add(box);
        org3dPickables.push(box);

        if (node.parentId !== null && pos[node.parentId]) {
            const par = pos[node.parentId];
            const start = new THREE.Vector3(par.x, par.y - cardH / 2, par.z);
            const end = new THREE.Vector3(p.x, p.y + cardH / 2, p.z);
            const midY = (start.y + end.y) / 2;

            const pts = [
                start,
                new THREE.Vector3(start.x, midY, start.z),
                new THREE.Vector3(end.x, midY, end.z),
                end
            ];
            const lineGeo = new THREE.BufferGeometry().setFromPoints(pts);
            const lineMat = new THREE.LineBasicMaterial({ color: 0x64748b });
            org3dStage.group.add(new THREE.Line(lineGeo, lineMat));
        }
    });
}

function downloadOrgPng() {
    if (orgCurrentMode === '3d' && org3dStage) {
        org3dStage.renderOnce();
        const a3 = document.createElement('a');
        a3.href = org3dStage.renderer.domElement.toDataURL('image/png');
        a3.download = 'bagan-organisasi-3d-buyletix.png';
        a3.click();
        if (window.eoShowToast) window.eoShowToast('Gambar Bagan 3D PNG diunduh');
        return;
    }

    const pos = computeOrgTreeLayout();
    const xs = Object.values(pos).map(p => p.x);
    const ys = Object.values(pos).map(p => p.y);
    const minX = (Math.min(...xs) || -5) - 4;
    const maxX = (Math.max(...xs) || 5) + 4;
    const minY = (Math.min(...ys) || -2) - 2.5;
    const maxY = (Math.max(...ys) || 5) + 2.5;

    const scale = 42;
    const cw = Math.max(960, Math.round((maxX - minX) * scale) + 80);
    const ch = Math.max(540, Math.round((maxY - minY) * scale) + 120);
    const c = document.createElement('canvas');
    c.width = cw;
    c.height = ch;
    const ctx = c.getContext('2d');
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, cw, ch);

    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 22px Montserrat, sans-serif';
    ctx.fillText('Bagan Organisasi Kepanitiaan Event - Buyle Tools', 32, 42);

    const toPx = p => ({
        x: 40 + (p.x - minX) * scale,
        y: 80 + (maxY - p.y) * scale
    });

    ctx.strokeStyle = '#94a3b8';
    ctx.lineWidth = 2.5;
    orgNodes.forEach(node => {
        if (node.parentId === null || !pos[node.parentId] || !pos[node.id]) return;
        const p1 = toPx(pos[node.parentId]);
        const p2 = toPx(pos[node.id]);
        const my = (p1.y + p2.y) / 2;
        ctx.beginPath();
        ctx.moveTo(p1.x, p1.y + 38);
        ctx.lineTo(p1.x, my);
        ctx.lineTo(p2.x, my);
        ctx.lineTo(p2.x, p2.y - 38);
        ctx.stroke();
    });

    orgNodes.forEach(node => {
        if (!pos[node.id]) return;
        const pt = toPx(pos[node.id]);
        const w = 185, h = 76;
        const isRoot = node.parentId === null;
        ctx.fillStyle = isRoot ? '#18181b' : '#ffffff';
        ctx.fillRect(pt.x - w / 2, pt.y - h / 2, w, h);
        ctx.strokeStyle = isRoot ? '#18181b' : '#cbd5e1';
        ctx.lineWidth = 2;
        ctx.strokeRect(pt.x - w / 2, pt.y - h / 2, w, h);

        ctx.textAlign = 'center';
        ctx.fillStyle = isRoot ? '#ffffff' : '#0f172a';
        ctx.font = 'bold 13px Montserrat, sans-serif';
        ctx.fillText(String(node.role).slice(0, 24), pt.x, pt.y - 12, w - 16);
        ctx.fillStyle = isRoot ? '#b4e33d' : '#1eb349';
        ctx.font = 'bold 12px Montserrat, sans-serif';
        ctx.fillText(String(node.pic).slice(0, 24), pt.x, pt.y + 8, w - 16);
        ctx.fillStyle = isRoot ? '#cbd5e1' : '#64748b';
        ctx.font = '600 11px Montserrat, sans-serif';
        ctx.fillText(node.count + ' orang', pt.x, pt.y + 26);
    });

    const a = document.createElement('a');
    a.href = c.toDataURL('image/png');
    a.download = 'bagan-organisasi-buyletix.png';
    a.click();
    if (window.eoShowToast) window.eoShowToast('Gambar Bagan Organisasi PNG diunduh');
}

function exportOrgCsv() {
    let rows = [['Jabatan / Divisi', 'Koordinator (PIC)', 'Atasan Langsung', 'Jumlah Personel']];
    orgNodes.forEach(n => {
        const parent = orgNodes.find(p => p.id === n.parentId);
        rows.push([
            '"' + String(n.role).replace(/"/g, '""') + '"',
            '"' + String(n.pic).replace(/"/g, '""') + '"',
            '"' + (parent ? String(parent.role).replace(/"/g, '""') : '-') + '"',
            n.count
        ]);
    });
    const csv = rows.map(r => r.join(',')).join('\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' }));
    a.download = 'struktur-panitia-buyletix.csv';
    a.click();
    if (window.eoShowToast) window.eoShowToast('File CSV struktur panitia diunduh');
}

function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

renderOrgChart();
</script>
@endsection
