@extends('layouts.app')

@section('title', $seo['title'] ?? 'Pembuat Bagan Organisasi Panitia Event Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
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
        background: #0f172a;
        border-color: #0f172a;
        color: #ffffff;
    }
    .org-node-role { font-size: 0.76rem; font-weight: 800; line-height: 1.25; margin-bottom: 0.2rem; }
    .org-node-pic  { font-size: 0.74rem; font-weight: 600; color: #1eb349; }
    .org-node-card.root-node .org-node-pic { color: #a5cf37; }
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
            Rancang struktur organisasi Event Organizer, konser musik, maupun kepanitiaan BEM/UKM kampus secara visual. Edit jabatan, nama koordinator, jumlah kru tiap divisi, lalu cetak atau ekspor CSV.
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

            {{-- Visual Tree Chart --}}
            <div class="org-tree-scroll">
                <div id="orgTreeWrap" class="org-tree"></div>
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
                    <h3 class="step-title">Ketuk Kartu untuk Edit</h3>
                    <p class="step-desc">Klik salah satu kotak divisi lalu ubah nama PIC, tambah sub-divisi baru, dan masukkan jumlah personel yang dibutuhkan.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><rect x="6" y="14" width="12" height="8"/></svg></div>
                    <h3 class="step-title">Cetak &amp; Siapkan Konsumsi</h3>
                    <p class="step-desc">Total keseluruhan kru otomatis terhitung untuk membantu perhitungan pos konsumsi di RAB serta lampiran SK kepanitiaan.</p>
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
