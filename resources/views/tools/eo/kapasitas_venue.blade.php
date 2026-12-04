@extends('layouts.app')

@section('title', $seo['title'] ?? 'Kalkulator Kapasitas Venue Event Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
@include('tools.partials._eo_three_helpers')
<style>
    .cap-visual-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        padding: 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .cap-visual-box svg { max-width: 100%; height: auto; }
    .cap-zone-dot {
        display: inline-block;
        width: 11px;
        height: 11px;
        border-radius: 3px;
        flex-shrink: 0;
    }
    .cap-alloc-alert {
        display: none;
        background: #fef3c7;
        border: 1px solid #fcd34d;
        color: #92400e;
        border-radius: 10px;
        padding: 0.55rem 0.85rem;
        font-size: 0.78rem;
        font-weight: 600;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        flex-wrap: wrap;
        margin-bottom: 0.9rem;
    }
    .cap-alloc-alert.show { display: flex; }
</style>

<div class="convert-page-wrapper">
    <div class="convert-breadcrumb-container">
        <nav class="convert-breadcrumb" aria-label="Breadcrumb">
            <ol>
                <li>
                    <a href="{{ route('home') }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                        <span>Beranda</span>
                    </a>
                </li>
                <li><span class="breadcrumb-separator">/</span></li>
                <li><a href="{{ route('tools.index') }}"><span>Tools</span></a></li>
                <li><span class="breadcrumb-separator">/</span></li>
                <li class="active" aria-current="page"><span>Kapasitas Venue</span></li>
            </ol>
        </nav>
    </div>

    @include('tools.partials._eo_tools_switcher', ['activeTool' => 'tools.kapasitas_venue'])

    <section class="convert-hero">
        <h1 class="convert-hero-title">Kalkulator Kapasitas Venue Event Gratis</h1>
        <p class="convert-hero-desc">
            Hitung daya tampung penonton per kategori tiket (VVIP, VIP, Festival, Tribune, atau nama kustom lainnya) berdasarkan luas venue, persentase panggung, dan pola tempat duduk — lengkap dengan unduh PNG &amp; CSV.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            {{-- Top Presets & Download Actions --}}
            <div class="eo-toolbar">
                <div class="eo-toolbar-group">
                    <span class="eo-sub-label" style="margin:0;">Preset Zona:</span>
                    <button type="button" class="eo-btn-preset" onclick="applyCapPreset('konser')">Konser (VVIP / VIP / Festival)</button>
                    <button type="button" class="eo-btn-preset" onclick="applyCapPreset('seminar')">Seminar (VIP / Reguler)</button>
                    <button type="button" class="eo-btn-preset" onclick="applyCapPreset('expo')">Expo / Satu Zona</button>
                </div>
                <div class="eo-toolbar-group no-print">
                    <button type="button" class="eo-btn-secondary" onclick="downloadCapPng()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                        <span>Unduh Hasil PNG</span>
                    </button>
                    <button type="button" class="eo-btn-secondary" onclick="exportCapCsv()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span>Export CSV</span>
                    </button>
                    <button type="button" class="eo-btn-secondary" onclick="window.print()">
                        <span>Cetak PDF</span>
                    </button>
                </div>
            </div>

            <div class="eo-grid-2">
                {{-- Input Dimensi --}}
                <div class="eo-panel" style="margin-bottom:0;">
                    <div class="eo-panel-title">
                        <div class="eo-label">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                            <span>Ukuran Venue &amp; Area Produksi</span>
                        </div>
                    </div>

                    <div class="eo-grid-2" style="margin-bottom:0.9rem;">
                        <div>
                            <label class="eo-sub-label" for="venueLength">Panjang Area (Meter)</label>
                            <input type="number" id="venueLength" class="eo-input" min="2" max="500" step="0.5" value="35" oninput="recalcVenueCap()">
                        </div>
                        <div>
                            <label class="eo-sub-label" for="venueWidth">Lebar Area (Meter)</label>
                            <input type="number" id="venueWidth" class="eo-input" min="2" max="500" step="0.5" value="22" oninput="recalcVenueCap()">
                        </div>
                    </div>

                    <div style="margin-bottom:0.9rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.35rem;">
                            <span class="eo-sub-label" style="margin:0;">Area Panggung, FOH, Lorong &amp; Booth (%)</span>
                            <span class="eo-badge eo-badge-slate"><span id="nonAudiencePctDisplay">25</span>% (<span id="nonAudienceSqmDisplay">193</span> m&sup2;)</span>
                        </div>
                        <input type="range" id="nonAudienceRange" min="5" max="60" step="1" value="25" class="custom-range-slider" oninput="recalcVenueCap()">
                    </div>

                    <div>
                        <label class="eo-sub-label" for="capEventName">Nama Venue / Acara (Untuk Hasil Download)</label>
                        <input type="text" id="capEventName" class="eo-input" value="Main Hall Event" oninput="recalcVenueCap()">
                    </div>
                </div>

                {{-- Visualisasi Proporsi 2D / 3D Multi-Zona --}}
                <div class="cap-visual-box" style="align-items:stretch;">
                    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:0.5rem; margin-bottom:0.6rem;">
                        <div class="eo-sub-label" style="margin:0;">Visualisasi Pembagian Zona</div>
                        <div class="eo-mode-switch no-print">
                            <button type="button" id="capBtn2d" class="eo-mode-btn active" onclick="setCapMode('2d')">Mode 2D</button>
                            <button type="button" id="capBtn3d" class="eo-mode-btn" onclick="setCapMode('3d')">Mode 3D</button>
                        </div>
                    </div>
                    <div id="cap2dWrap" style="display:flex; justify-content:center; align-items:center;">
                        <svg id="venueSvgPreview" viewBox="0 0 380 250" width="380" height="250" role="img" aria-label="Proporsi Zona Penonton Venue"></svg>
                    </div>
                    <div id="cap3dStage" class="eo-3d-stage" style="display:none; height:270px;">
                        <div class="eo-3d-hud">
                            <span class="eo-3d-tip">Seret putar • Zoom</span>
                            <button type="button" class="eo-3d-reset-btn" onclick="resetCap3dCam()">Reset</button>
                        </div>
                        <div id="cap3dLoading" class="eo-3d-loading" style="display:none;">Memuat 3D Three.js...</div>
                    </div>
                    <div id="venueDimSubtitle" style="font-size:0.76rem; color:#475569; font-weight:600; margin-top:0.55rem; text-align:center;"></div>
                </div>
            </div>

            {{-- Dynamic Ticket/Audience Categories --}}
            <div class="eo-toolbar" style="margin-top:1.35rem;">
                <div class="eo-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Pembagian Zona &amp; Kategori Penonton (Custom)</span>
                </div>
                <button type="button" class="eo-btn-primary no-print" onclick="addCapZone()">+ Tambah Kategori Zona</button>
            </div>

            <div id="capAllocAlert" class="cap-alloc-alert">
                <span id="capAllocMsg">Total alokasi zona saat ini 100%.</span>
                <button type="button" class="eo-btn-secondary" style="padding:0.35rem 0.75rem; font-size:0.74rem;" onclick="normalizeZoneAlloc()">Seimbangkan Jadi 100%</button>
            </div>

            <div class="eo-table-wrap" style="margin-bottom:1.25rem;">
                <table class="eo-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori / Zona</th>
                            <th>Pola Penataan</th>
                            <th style="width:95px;">Rasio (m&sup2;/org)</th>
                            <th style="width:95px;">Porsi Area (%)</th>
                            <th>Luas Zona</th>
                            <th>Kapasitas Maks</th>
                            <th>Kuota Aman (90%)</th>
                            <th class="no-print" style="width:55px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="capZonesBody"></tbody>
                </table>
            </div>

            {{-- Output Kapasitas & Kesiapan Operasional --}}
            <div class="eo-grid-4">
                <div class="eo-stat-card highlight">
                    <div class="eo-stat-label">Total Kapasitas Maksimal</div>
                    <div class="eo-stat-val" id="resMaxCap">0 Orang</div>
                    <div class="eo-stat-sub" id="resUsableArea">Area efektif: 0 m&sup2;</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Total Kuota Tiket Aman (90%)</div>
                    <div class="eo-stat-val" id="resSafeTickets">0 Tiket</div>
                    <div class="eo-stat-sub">Akumulasi semua kategori zona</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Rekomendasi Jalur Gate QR</div>
                    <div class="eo-stat-val" id="resGateLanes">1 Jalur</div>
                    <div class="eo-stat-sub" id="resGateNote">Asumsi gelombang masuk padat 60 menit</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Pintu Darurat &amp; Toilet</div>
                    <div class="eo-stat-val" id="resSafetyInfra">2 Pintu • 4 WC</div>
                    <div class="eo-stat-sub">Estimasi kebutuhan minimum area</div>
                </div>
            </div>
        </div>
    </section>

    @include('tools.partials._eo_tools_cta')

    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Cara Menghitung Kapasitas Zona VVIP, VIP &amp; Festival</h2>
            <p class="section-subtitle">Hitung jatah kuota setiap kategori tiket sesuai karakter tempat duduk maupun area berdiri sebelum membuka penjualan</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg></div>
                    <h3 class="step-title">Masukkan Ukuran Ruangan</h3>
                    <p class="step-desc">Isi panjang &amp; lebar venue dalam meter, lalu sisihkan persentase untuk panggung, FOH, koridor, dan stan sponsor.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
                    <h3 class="step-title">Atur Kategori VVIP, VIP &amp; Festival</h3>
                    <p class="step-desc">Tambahkan kategori kustom sesuai konsep acara—misalnya VVIP duduk sofa/kursi, VIP theater, dan Festival standing—lalu tentukan persentase pembagian ruangnya.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></div>
                    <h3 class="step-title">Unduh PNG &amp; CSV Kuota</h3>
                    <p class="step-desc">Ekspor rincian kapasitas per kategori ke PNG atau CSV untuk dipakai langsung saat mengisi stok varian kategori tiket dan lampiran izin acara.</p>
                </div>
            </div>
        </div>

        <div class="convert-faq-section">
            <h2 class="section-title">Pertanyaan Umum (FAQ)</h2>
            <div class="faq-accordion-list">
                <details class="faq-item" open>
                    <summary class="faq-question">
                        <span>Mengapa zona VVIP/VIP memiliki kapasitas per m&sup2; lebih kecil dibanding Festival?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Zona VVIP dan VIP umumnya memakai kursi/sofa dengan jarak pandang lega (sekitar 1.0–2.0 m&sup2; per orang), sedangkan area Festival berdiri lebih padat (sekitar 0.55–0.85 m&sup2; per orang). Memisahkan kedua rasio ini membuat kuota tiap kategori tiket jauh lebih presisi.</div>
                </details>
                <details class="faq-item">
                    <summary class="faq-question">
                        <span>Apakah hasil perhitungan kategori dan ukuran ruangan tersimpan saat di-refresh?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Ya. Seluruh nama zona kustom, persentase panggung, rasio duduk/standing, dan ukuran ruangan otomatis disimpan di localStorage browser Anda.</div>
                </details>
            </div>
        </div>
    </section>
</div>

<script>
const CAP_STORAGE_KEY = 'buyle_eo_kapasitas_v2';
const CAP_COLORS = ['#0f172a', '#2563eb', '#16a34a', '#d97706', '#7c3aed', '#0891b2'];
const CAP_MODES = [
    { key: 'standing_tight', label: 'Standing Padat', density: 0.55 },
    { key: 'standing_comfy', label: 'Festival Nyaman', density: 0.85 },
    { key: 'theater',        label: 'Kursi Theater', density: 1.0 },
    { key: 'classroom',      label: 'Kelas / Meja', density: 1.8 },
    { key: 'banquet',        label: 'Banquet / VIP Sofa', density: 2.2 },
    { key: 'expo',           label: 'Pameran / Expo', density: 3.0 },
    { key: 'custom',         label: 'Kustom Sendiri', density: 1.0 }
];

const CAP_PRESETS = {
    konser: {
        eventName: 'Konser Musik Outdoor / Hall', length: 40, width: 25, nonPct: 25,
        zones: [
            { name: 'VVIP Seating', mode: 'banquet', density: 2.0, alloc: 12 },
            { name: 'VIP Tribune',  mode: 'theater', density: 1.0, alloc: 23 },
            { name: 'Festival Standing', mode: 'standing_comfy', density: 0.75, alloc: 65 }
        ]
    },
    seminar: {
        eventName: 'Seminar & Talkshow Auditorium', length: 24, width: 16, nonPct: 22,
        zones: [
            { name: 'VIP Front Row', mode: 'classroom', density: 1.5, alloc: 25 },
            { name: 'Reguler Theater', mode: 'theater', density: 1.0, alloc: 75 }
        ]
    },
    expo: {
        eventName: 'Area Pameran / Bazar UMKM', length: 45, width: 25, nonPct: 35,
        zones: [
            { name: 'Pengunjung Umum Expo', mode: 'expo', density: 3.0, alloc: 100 }
        ]
    }
};

let capState = loadCapState();

function loadCapState() {
    try {
        const s = localStorage.getItem(CAP_STORAGE_KEY);
        if (s) {
            const parsed = JSON.parse(s);
            if (Array.isArray(parsed.zones) && parsed.zones.length) return parsed;
        }
    } catch (e) {}
    return JSON.parse(JSON.stringify(CAP_PRESETS.konser));
}

function saveCapState() {
    try { localStorage.setItem(CAP_STORAGE_KEY, JSON.stringify(capState)); } catch (e) {}
}

function syncCapInputs() {
    document.getElementById('capEventName').value = capState.eventName || 'Main Hall Event';
    document.getElementById('venueLength').value = capState.length || 35;
    document.getElementById('venueWidth').value = capState.width || 22;
    document.getElementById('nonAudienceRange').value = capState.nonPct ?? 25;
}

function applyCapPreset(key) {
    capState = JSON.parse(JSON.stringify(CAP_PRESETS[key] || CAP_PRESETS.konser));
    syncCapInputs();
    renderCapZones();
    recalcVenueCap();
    if (window.eoShowToast) window.eoShowToast('Preset zona kategori dimuat');
}

function addCapZone() {
    const used = capState.zones.reduce((a, z) => a + (Number(z.alloc) || 0), 0);
    const rem = Math.max(10, 100 - used);
    capState.zones.push({
        name: 'Kategori ' + (capState.zones.length + 1),
        mode: 'standing_comfy',
        density: 0.85,
        alloc: rem
    });
    renderCapZones();
    recalcVenueCap();
}

function removeCapZone(idx) {
    if (capState.zones.length <= 1) {
        if (window.eoShowToast) window.eoShowToast('Minimal harus ada 1 kategori zona penonton');
        return;
    }
    capState.zones.splice(idx, 1);
    renderCapZones();
    recalcVenueCap();
}

function updateCapZone(idx, field, val) {
    const z = capState.zones[idx];
    if (!z) return;
    if (field === 'mode') {
        z.mode = val;
        const found = CAP_MODES.find(m => m.key === val);
        if (found && val !== 'custom') {
            z.density = found.density;
            const dEl = document.getElementById('cap-dens-' + idx);
            if (dEl) dEl.value = found.density;
        }
    } else if (field === 'density') {
        z.density = Math.max(0.4, Number(val) || 0.85);
        z.mode = 'custom';
        const mEl = document.getElementById('cap-mode-' + idx);
        if (mEl) mEl.value = 'custom';
    } else if (field === 'alloc') {
        z.alloc = Math.max(0, Math.min(100, Number(val) || 0));
    } else {
        z[field] = val;
    }
    recalcVenueCap();
}

function normalizeZoneAlloc() {
    const sum = capState.zones.reduce((a, z) => a + (Number(z.alloc) || 0), 0);
    if (sum <= 0) {
        const even = Math.floor(100 / capState.zones.length);
        capState.zones.forEach((z, i) => z.alloc = (i === capState.zones.length - 1) ? 100 - even * (capState.zones.length - 1) : even);
    } else {
        let running = 0;
        capState.zones.forEach((z, i) => {
            if (i === capState.zones.length - 1) {
                z.alloc = Math.max(0, 100 - running);
            } else {
                z.alloc = Math.round(((Number(z.alloc) || 0) / sum) * 100);
                running += z.alloc;
            }
        });
    }
    renderCapZones();
    recalcVenueCap();
    if (window.eoShowToast) window.eoShowToast('Total porsi zona diseimbangkan ke 100%');
}

function renderCapZones() {
    const tbody = document.getElementById('capZonesBody');
    tbody.innerHTML = '';
    capState.zones.forEach((z, idx) => {
        const color = CAP_COLORS[idx % CAP_COLORS.length];
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td style="min-width:175px;">
                <div style="display:flex; align-items:center; gap:0.5rem;">
                    <span class="cap-zone-dot" style="background:${color};"></span>
                    <input type="text" class="eo-input" value="${escapeHtml(z.name)}" oninput="updateCapZone(${idx}, 'name', this.value)">
                </div>
            </td>
            <td style="min-width:165px;">
                <select id="cap-mode-${idx}" class="eo-select" onchange="updateCapZone(${idx}, 'mode', this.value)">
                    ${CAP_MODES.map(m => `<option value="${m.key}" ${z.mode === m.key ? 'selected' : ''}>${m.label}</option>`).join('')}
                </select>
            </td>
            <td>
                <input id="cap-dens-${idx}" type="number" class="eo-input" min="0.4" max="10" step="0.05" value="${z.density}" oninput="updateCapZone(${idx}, 'density', this.value)">
            </td>
            <td>
                <input type="number" class="eo-input" min="0" max="100" step="1" value="${z.alloc}" oninput="updateCapZone(${idx}, 'alloc', this.value)">
            </td>
            <td id="cap-area-${idx}" style="font-weight:600; color:#475569; white-space:nowrap;">0 m&sup2;</td>
            <td id="cap-max-${idx}" style="font-weight:700; color:#0f172a; white-space:nowrap;">0 org</td>
            <td id="cap-safe-${idx}" style="font-weight:800; color:#15803d; white-space:nowrap;">0 tiket</td>
            <td class="no-print"><button type="button" class="eo-btn-danger" onclick="removeCapZone(${idx})" title="Hapus">✕</button></td>
        `;
        tbody.appendChild(tr);
    });
}

function getComputedZones() {
    const length = Math.max(2, Number(document.getElementById('venueLength').value) || 0);
    const width  = Math.max(2, Number(document.getElementById('venueWidth').value) || 0);
    const nonPct = Math.min(80, Math.max(0, Number(document.getElementById('nonAudienceRange').value) || 0));
    const grossArea = length * width;
    const nonAudienceArea = grossArea * (nonPct / 100);
    const usableArea = Math.max(0, grossArea - nonAudienceArea);

    const rows = capState.zones.map((z, idx) => {
        const area = usableArea * ((Number(z.alloc) || 0) / 100);
        const dens = Math.max(0.4, Number(z.density) || 0.85);
        const maxC = Math.floor(area / dens);
        const safeC = Math.floor(maxC * 0.90);
        return { idx, name: z.name, mode: z.mode, alloc: Number(z.alloc) || 0, density: dens, area, maxCap: maxC, safeTickets: safeC };
    });

    return { length, width, nonPct, grossArea, nonAudienceArea, usableArea, rows };
}

function recalcVenueCap() {
    capState.eventName = document.getElementById('capEventName').value;
    capState.length = Math.max(2, Number(document.getElementById('venueLength').value) || 0);
    capState.width = Math.max(2, Number(document.getElementById('venueWidth').value) || 0);
    capState.nonPct = Math.min(80, Math.max(0, Number(document.getElementById('nonAudienceRange').value) || 0));

    const calc = getComputedZones();
    let totalAlloc = 0;
    let totalMax = 0;
    let totalSafe = 0;

    calc.rows.forEach(r => {
        totalAlloc += r.alloc;
        totalMax += r.maxCap;
        totalSafe += r.safeTickets;
        const aEl = document.getElementById('cap-area-' + r.idx);
        const mEl = document.getElementById('cap-max-' + r.idx);
        const sEl = document.getElementById('cap-safe-' + r.idx);
        if (aEl) aEl.textContent = Math.round(r.area).toLocaleString('id-ID') + ' m²';
        if (mEl) mEl.textContent = r.maxCap.toLocaleString('id-ID') + ' org';
        if (sEl) sEl.textContent = r.safeTickets.toLocaleString('id-ID') + ' tiket';
    });

    const alertBox = document.getElementById('capAllocAlert');
    if (totalAlloc !== 100) {
        alertBox.classList.add('show');
        document.getElementById('capAllocMsg').textContent = 'Total porsi alokasi zona saat ini ' + totalAlloc + '% (disarankan tepat 100% agar seluruh area penonton terhitung akurat).';
    } else {
        alertBox.classList.remove('show');
    }

    const gateLanes = Math.max(1, Math.ceil(totalSafe / 300));
    const emergencyDoors = Math.max(2, Math.ceil(totalMax / 350) + (totalMax > 500 ? 1 : 0));
    const portableToilets = Math.max(2, Math.ceil(totalSafe / 100));

    document.getElementById('nonAudiencePctDisplay').textContent = calc.nonPct;
    document.getElementById('nonAudienceSqmDisplay').textContent = Math.round(calc.nonAudienceArea);
    document.getElementById('resMaxCap').textContent = totalMax.toLocaleString('id-ID') + ' Orang';
    document.getElementById('resUsableArea').textContent = 'Area efektif penonton: ' + Math.round(calc.usableArea).toLocaleString('id-ID') + ' m² dari ' + Math.round(calc.grossArea).toLocaleString('id-ID') + ' m²';
    document.getElementById('resSafeTickets').textContent = totalSafe.toLocaleString('id-ID') + ' Tiket';
    document.getElementById('resGateLanes').textContent = gateLanes + ' Jalur Scanner';
    document.getElementById('resGateNote').textContent = 'Siapkan ' + gateLanes + ' HP kru Mode Scan QR';
    document.getElementById('resSafetyInfra').textContent = emergencyDoors + ' Pintu • ' + portableToilets + ' Toilet';

    renderVenueSvg(calc);
    if (capCurrentMode === '3d') renderCap3d(calc);
    saveCapState();
}

function renderVenueSvg(calc) {
    const svg = document.getElementById('venueSvgPreview');
    const maxW = 340, maxH = 216;
    const ratio = calc.length / calc.width;
    let drawW = maxW;
    let drawH = drawW / ratio;
    if (drawH > maxH) {
        drawH = maxH;
        drawW = drawH * ratio;
    }
    const x0 = (380 - drawW) / 2;
    const y0 = (250 - drawH) / 2;
    const stageH = Math.max(18, drawH * (calc.nonPct / 100));
    const audTotalH = Math.max(0, drawH - stageH);

    let inner = `
        <rect x="${x0}" y="${y0}" width="${drawW}" height="${drawH}" rx="8" fill="#ffffff" stroke="#0f172a" stroke-width="2"/>
        <rect x="${x0}" y="${y0}" width="${drawW}" height="${stageH}" rx="6" fill="#18181b"/>
        <text x="${x0 + drawW / 2}" y="${y0 + stageH / 2 + 4}" text-anchor="middle" fill="#b4e33d" font-size="10.5" font-weight="800" font-family="Montserrat, sans-serif">PANGGUNG / FOH (${calc.nonPct}%)</text>
    `;

    const allocDenom = calc.rows.reduce((a, r) => a + r.alloc, 0) || 100;
    let curY = y0 + stageH + 2;
    calc.rows.forEach((r, idx) => {
        const share = r.alloc / Math.max(100, allocDenom);
        const zh = Math.max(16, (audTotalH - 4) * share);
        const col = CAP_COLORS[idx % CAP_COLORS.length];
        inner += `
            <rect x="${x0 + 2}" y="${curY}" width="${Math.max(0, drawW - 4)}" height="${Math.max(0, zh - 2)}" rx="4" fill="${col}" fill-opacity="0.16" stroke="${col}" stroke-width="1"/>
            <text x="${x0 + drawW / 2}" y="${curY + zh / 2 + 3}" text-anchor="middle" fill="${col}" font-size="10" font-weight="700" font-family="Montserrat, sans-serif">${escapeHtml(r.name)} · ${r.safeTickets.toLocaleString('id-ID')} tiket</text>
        `;
        curY += zh;
    });

    svg.innerHTML = inner;
    document.getElementById('venueDimSubtitle').textContent = (capState.eventName || 'Venue') + ' — ' + calc.length + 'm × ' + calc.width + 'm (' + calc.grossArea.toLocaleString('id-ID') + ' m²)';
}

function downloadCapPng() {
    if (capCurrentMode === '3d' && cap3dStage) {
        cap3dStage.renderOnce();
        const a3 = document.createElement('a');
        a3.href = cap3dStage.renderer.domElement.toDataURL('image/png');
        a3.download = 'kapasitas-venue-3d-buyletix.png';
        a3.click();
        if (window.eoShowToast) window.eoShowToast('Gambar render 3D kapasitas PNG diunduh');
        return;
    }

    const calc = getComputedZones();
    const totalMax = calc.rows.reduce((a, r) => a + r.maxCap, 0);
    const totalSafe = calc.rows.reduce((a, r) => a + r.safeTickets, 0);

    const c = document.createElement('canvas');
    c.width = 1100;
    c.height = 620 + Math.max(0, calc.rows.length - 3) * 44;
    const ctx = c.getContext('2d');

    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, c.width, c.height);

    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 26px Montserrat, sans-serif';
    ctx.fillText('Estimasi Kapasitas Venue: ' + (capState.eventName || 'Event'), 40, 52);
    ctx.fillStyle = '#64748b';
    ctx.font = '600 15px Montserrat, sans-serif';
    ctx.fillText(`Dimensi: ${calc.length}m × ${calc.width}m (${calc.grossArea.toLocaleString('id-ID')} m²)  |  Area Penonton: ${Math.round(calc.usableArea).toLocaleString('id-ID')} m²  |  Kuota Aman: ${totalSafe.toLocaleString('id-ID')} Tiket (Maks ${totalMax.toLocaleString('id-ID')} org)`, 40, 82);

    // Draw Diagram Box Left
    const bx = 40, by = 115, bw = 420, bh = 370;
    ctx.strokeStyle = '#0f172a';
    ctx.lineWidth = 3;
    ctx.strokeRect(bx, by, bw, bh);

    const stH = Math.max(40, bh * (calc.nonPct / 100));
    ctx.fillStyle = '#18181b';
    ctx.fillRect(bx, by, bw, stH);
    ctx.fillStyle = '#b4e33d';
    ctx.font = 'bold 14px Montserrat, sans-serif';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';
    ctx.fillText(`PANGGUNG / FOH (${calc.nonPct}%)`, bx + bw / 2, by + stH / 2);

    const audH = bh - stH;
    const allocDenom = Math.max(100, calc.rows.reduce((a, r) => a + r.alloc, 0));
    let cy = by + stH;
    calc.rows.forEach((r, i) => {
        const col = CAP_COLORS[i % CAP_COLORS.length];
        const zh = audH * (r.alloc / allocDenom);
        ctx.fillStyle = col + '26';
        ctx.fillRect(bx + 2, cy + 2, bw - 4, Math.max(18, zh - 4));
        ctx.strokeStyle = col;
        ctx.lineWidth = 1.5;
        ctx.strokeRect(bx + 2, cy + 2, bw - 4, Math.max(18, zh - 4));
        ctx.fillStyle = col;
        ctx.font = 'bold 13px Montserrat, sans-serif';
        ctx.fillText(`${r.name} (${r.safeTickets.toLocaleString('id-ID')} tiket)`, bx + bw / 2, cy + zh / 2);
        cy += zh;
    });

    // Draw Breakdown Table Right
    const tx = 495, ty = 115, tw = 565;
    ctx.textAlign = 'left';
    ctx.fillStyle = '#f8fafc';
    ctx.fillRect(tx, ty, tw, 40);
    ctx.strokeStyle = '#cbd5e1';
    ctx.lineWidth = 1;
    ctx.strokeRect(tx, ty, tw, 40);
    ctx.fillStyle = '#0f172a';
    ctx.font = 'bold 13px Montserrat, sans-serif';
    ctx.fillText('Kategori Zona', tx + 14, ty + 20);
    ctx.fillText('Luas (Porsi)', tx + 215, ty + 20);
    ctx.fillText('Maks', tx + 365, ty + 20);
    ctx.fillText('Kuota Aman', tx + 455, ty + 20);

    let ry = ty + 40;
    calc.rows.forEach((r, i) => {
        ctx.fillStyle = i % 2 === 0 ? '#ffffff' : '#f8fafc';
        ctx.fillRect(tx, ry, tw, 44);
        ctx.strokeStyle = '#e2e8f0';
        ctx.strokeRect(tx, ry, tw, 44);

        ctx.fillStyle = CAP_COLORS[i % CAP_COLORS.length];
        ctx.fillRect(tx + 12, ry + 16, 10, 10);

        ctx.fillStyle = '#0f172a';
        ctx.font = 'bold 13px Montserrat, sans-serif';
        ctx.fillText(r.name, tx + 30, ry + 22);
        ctx.fillStyle = '#475569';
        ctx.font = '600 13px Montserrat, sans-serif';
        ctx.fillText(`${Math.round(r.area)} m² (${r.alloc}%)`, tx + 215, ry + 22);
        ctx.fillText(`${r.maxCap.toLocaleString('id-ID')}`, tx + 365, ry + 22);
        ctx.fillStyle = '#15803d';
        ctx.font = 'bold 13px Montserrat, sans-serif';
        ctx.fillText(`${r.safeTickets.toLocaleString('id-ID')} tiket`, tx + 455, ry + 22);
        ry += 44;
    });

    ctx.fillStyle = '#64748b';
    ctx.font = '600 12px Montserrat, sans-serif';
    ctx.fillText('Dibuat dengan Kalkulator Kapasitas Venue · buyle.id/tools/kapasitas-venue', 40, c.height - 24);

    const a = document.createElement('a');
    a.href = c.toDataURL('image/png');
    a.download = 'kapasitas-venue-buyletix.png';
    a.click();
    if (window.eoShowToast) window.eoShowToast('Gambar hasil kapasitas PNG diunduh');
}

function exportCapCsv() {
    const calc = getComputedZones();
    let rows = [['Nama Venue/Acara', 'Kategori Zona', 'Rasio m2/org', 'Porsi Area (%)', 'Luas (m2)', 'Kapasitas Maks', 'Kuota Aman (90%)']];
    calc.rows.forEach(r => {
        rows.push([
            '"' + String(capState.eventName || 'Venue').replace(/"/g, '""') + '"',
            '"' + String(r.name).replace(/"/g, '""') + '"',
            r.density, r.alloc, Math.round(r.area), r.maxCap, r.safeTickets
        ]);
    });
    const csv = rows.map(r => r.join(',')).join('\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' }));
    a.download = 'kapasitas-venue-buyletix.csv';
    a.click();
    if (window.eoShowToast) window.eoShowToast('File CSV kapasitas zona diunduh');
}

function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

let capCurrentMode = '2d';
let cap3dStage = null;

function setCapMode(mode) {
    capCurrentMode = mode;
    document.getElementById('capBtn2d').classList.toggle('active', mode === '2d');
    document.getElementById('capBtn3d').classList.toggle('active', mode === '3d');
    document.getElementById('cap2dWrap').style.display = mode === '2d' ? 'flex' : 'none';
    document.getElementById('cap3dStage').style.display = mode === '3d' ? 'block' : 'none';

    if (mode === '3d') {
        const ld = document.getElementById('cap3dLoading');
        ld.style.display = 'flex';
        loadBuyleThree(function () {
            ld.style.display = 'none';
            const calc = getComputedZones();
            if (!cap3dStage) {
                const d = Math.max(calc.length, calc.width);
                cap3dStage = buyleCreateThreeStage(document.getElementById('cap3dStage'), [d * 0.7, d * 0.72, d * 0.95]);
            }
            renderCap3d(calc);
        });
    }
}

function resetCap3dCam() {
    if (!cap3dStage) return;
    const calc = getComputedZones();
    const d = Math.max(calc.length, calc.width);
    cap3dStage.resetCamera([d * 0.7, d * 0.72, d * 0.95], [0, 0, 0]);
}

function renderCap3d(calc) {
    if (!cap3dStage || !window.THREE) return;
    const THREE = window.THREE;
    cap3dStage.clearGroup();

    const L = calc.length;
    const W = calc.width;
    const floor = new THREE.Mesh(
        new THREE.BoxGeometry(W, 0.25, L),
        new THREE.MeshStandardMaterial({ color: 0xffffff, roughness: 0.85 })
    );
    floor.position.set(0, -0.125, 0);
    floor.receiveShadow = true;
    cap3dStage.group.add(floor);

    const grid = new THREE.GridHelper(Math.max(L, W), Math.max(8, Math.round(Math.max(L, W) / 3)), 0xcbd5e1, 0xe2e8f0);
    grid.position.y = 0.02;
    cap3dStage.group.add(grid);

    const stageLen = Math.max(2, L * (calc.nonPct / 100));
    const stageMesh = new THREE.Mesh(
        new THREE.BoxGeometry(W * 0.86, 1.4, stageLen * 0.8),
        new THREE.MeshStandardMaterial({ color: 0x18181b, roughness: 0.6 })
    );
    stageMesh.position.set(0, 0.7, -L / 2 + stageLen / 2);
    stageMesh.castShadow = true;
    cap3dStage.group.add(stageMesh);

    const led = new THREE.Mesh(
        new THREE.BoxGeometry(W * 0.74, 2.5, 0.28),
        new THREE.MeshStandardMaterial({ color: 0x0f172a, emissive: 0x1e293b })
    );
    led.position.set(0, 2.65, -L / 2 + stageLen * 0.22);
    cap3dStage.group.add(led);

    const stLabel = buyleMakeTextSprite('PANGGUNG / FOH', calc.nonPct + '% Area', '#18181b', '#b4e33d', Math.max(5, W * 0.35), 1.8);
    stLabel.position.set(0, 4.6, -L / 2 + stageLen / 2);
    cap3dStage.group.add(stLabel);

    const audLen = L - stageLen;
    const allocDenom = Math.max(100, calc.rows.reduce((a, r) => a + r.alloc, 0));
    let zCursor = -L / 2 + stageLen;

    calc.rows.forEach((r, idx) => {
        const zl = Math.max(1.2, audLen * (r.alloc / allocDenom));
        const colHex = CAP_COLORS[idx % CAP_COLORS.length];
        const colNum = parseInt(colHex.replace('#', ''), 16);
        const h = (r.mode === 'theater' || r.mode === 'classroom') ? 0.65 : (r.mode === 'banquet' ? 0.9 : 0.22);

        const zoneBox = new THREE.Mesh(
            new THREE.BoxGeometry(W * 0.92, h, zl * 0.92),
            new THREE.MeshStandardMaterial({ color: colNum, roughness: 0.65, transparent: true, opacity: 0.88 })
        );
        zoneBox.position.set(0, h / 2, zCursor + zl / 2);
        zoneBox.castShadow = true;
        zoneBox.receiveShadow = true;
        cap3dStage.group.add(zoneBox);

        const sp = buyleMakeTextSprite(r.name, r.safeTickets.toLocaleString('id-ID') + ' tiket (' + r.alloc + '%)', colHex, '#ffffff', Math.max(5, W * 0.34), 1.85);
        sp.position.set(0, h + 1.5, zCursor + zl / 2);
        cap3dStage.group.add(sp);

        zCursor += zl;
    });
}

syncCapInputs();
renderCapZones();
recalcVenueCap();
</script>
@endsection
