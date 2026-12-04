@extends('layouts.app')

@section('title', $seo['title'] ?? 'Kalkulator Anggaran & BEP Event Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
<style>
    .budget-progress-bar {
        height: 12px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
        display: flex;
        margin: 0.75rem 0 0.5rem;
    }
    .budget-seg-fixed { background: #0f172a; transition: width 0.3s ease; }
    .budget-seg-var   { background: #1eb349; transition: width 0.3s ease; }
    .budget-seg-buf   { background: #f59e0b; transition: width 0.3s ease; }
    .budget-legend {
        display: flex; flex-wrap: wrap; gap: 1rem; font-size: 0.76rem; color: #475569; font-weight: 600;
    }
    .budget-dot {
        display: inline-block; width: 10px; height: 10px; border-radius: 3px; margin-right: 0.35rem; vertical-align: middle;
    }
    .rab-input-cell { min-width: 110px; }
    .rab-input-name { min-width: 190px; }
    .rab-total-cell { font-weight: 700; color: #0f172a; white-space: nowrap; }
    @media (max-width: 640px) {
        .rab-hide-sm { display: none; }
    }
</style>

<div class="convert-page-wrapper">
    {{-- Breadcrumb --}}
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
                <li class="active" aria-current="page"><span>Kalkulator Anggaran</span></li>
            </ol>
        </nav>
    </div>

    @include('tools.partials._eo_tools_switcher', ['activeTool' => 'tools.kalkulator_anggaran'])

    <section class="convert-hero">
        <h1 class="convert-hero-title">Kalkulator Anggaran (RAB) &amp; BEP Event Gratis</h1>
        <p class="convert-hero-desc">
            Susun estimasi Rencana Anggaran Biaya (RAB) acara, hitung titik impas (Break-Even Point) tiket, atur dana cadangan darurat, dan simulasikan surplus pendapatan event secara instan di browser Anda.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            {{-- Top Presets & Actions --}}
            <div class="eo-toolbar">
                <div class="eo-toolbar-group">
                    <span class="eo-sub-label" style="margin:0 0.25rem 0 0;">Preset Acara:</span>
                    <button type="button" class="eo-btn-preset" onclick="applyBudgetPreset('konser')">Konser / Gigs</button>
                    <button type="button" class="eo-btn-preset" onclick="applyBudgetPreset('seminar')">Seminar / Kampus</button>
                    <button type="button" class="eo-btn-preset" onclick="applyBudgetPreset('expo')">Expo / Bazar</button>
                    <button type="button" class="eo-btn-preset" onclick="applyBudgetPreset('blank')">Kosongkan</button>
                </div>
                <div class="eo-toolbar-group no-print">
                    <button type="button" class="eo-btn-secondary" onclick="exportRabCsv()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span>Export CSV</span>
                    </button>
                    <button type="button" class="eo-btn-secondary" onclick="window.print()">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                        <span>Cetak PDF</span>
                    </button>
                </div>
            </div>

            {{-- Parameter Pendapatan & Tiket --}}
            <div class="eo-panel">
                <div class="eo-panel-title">
                    <div class="eo-label">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        <span>Target Penonton, Harga Tiket &amp; Pemasukan</span>
                    </div>
                    <span class="eo-badge eo-badge-green">BuyleTIX Platform Fee EO: 0%</span>
                </div>

                <div class="eo-grid-4">
                    <div>
                        <label class="eo-sub-label" for="targetAttendees">Target Penonton (Orang)</label>
                        <input type="number" id="targetAttendees" class="eo-input" min="1" value="350" oninput="recalcBudget()">
                    </div>
                    <div>
                        <label class="eo-sub-label" for="ticketPrice">Harga Tiket Rata-rata (Rp)</label>
                        <input type="number" id="ticketPrice" class="eo-input" min="0" step="1000" value="85000" oninput="recalcBudget()">
                    </div>
                    <div>
                        <label class="eo-sub-label" for="sponsorRevenue">Dana Sponsor &amp; Tenant (Rp)</label>
                        <input type="number" id="sponsorRevenue" class="eo-input" min="0" step="50000" value="8000000" oninput="recalcBudget()">
                    </div>
                    <div>
                        <label class="eo-sub-label" for="feeMode">Biaya Layanan Tiket</label>
                        <select id="feeMode" class="eo-select" onchange="toggleCustomFeeInput(); recalcBudget();">
                            <option value="buyer">Ditanggung Pembeli</option>
                            <option value="eo">Ditanggung Panitia (Isi %)</option>
                        </select>
                        <div id="customFeeWrap" style="display:none; margin-top:0.45rem;">
                            <input type="number" id="customFeePct" class="eo-input" min="0" max="50" step="0.5" value="0" placeholder="Persen potongan (%)" oninput="recalcBudget()">
                        </div>
                    </div>
                </div>

                <div style="margin-top:1rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.35rem;">
                        <span class="eo-sub-label" style="margin:0;">Dana Cadangan Tak Terduga (Contingency):</span>
                        <span class="eo-badge eo-badge-amber"><span id="bufferPctText">10</span>%</span>
                    </div>
                    <input type="range" id="bufferRange" min="0" max="25" step="1" value="10" class="custom-range-slider" oninput="recalcBudget()">
                </div>
            </div>

            {{-- Summary Metrics --}}
            <div class="eo-grid-4" style="margin-bottom:1.25rem;">
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Total RAB (+ Cadangan)</div>
                    <div class="eo-stat-val" id="statTotalCost">Rp 0</div>
                    <div class="eo-stat-sub" id="statCostSplit">Tetap: Rp 0 • Variabel: Rp 0</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Proyeksi Pemasukan Bersih</div>
                    <div class="eo-stat-val" id="statTotalRevenue">Rp 0</div>
                    <div class="eo-stat-sub" id="statRevSplit">Tiket + Sponsor</div>
                </div>
                <div class="eo-stat-card highlight" id="statNetCard">
                    <div class="eo-stat-label">Estimasi Surplus / Defisit</div>
                    <div class="eo-stat-val" id="statNetProfit">Rp 0</div>
                    <div class="eo-stat-sub" id="statCostPerPax">Biaya per peserta: Rp 0</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Titik Impas (BEP Tiket)</div>
                    <div class="eo-stat-val" id="statBepTickets">0 Tiket</div>
                    <div class="eo-stat-sub" id="statBepNote">Berdasarkan biaya tetap bersih</div>
                </div>
            </div>

            {{-- Proportion Bar --}}
            <div class="eo-panel" style="padding:1rem 1.25rem;">
                <div class="eo-sub-label" style="margin:0;">Komposisi Pengeluaran Anggaran</div>
                <div class="budget-progress-bar">
                    <div id="barFixed" class="budget-seg-fixed" style="width:60%;"></div>
                    <div id="barVar" class="budget-seg-var" style="width:30%;"></div>
                    <div id="barBuf" class="budget-seg-buf" style="width:10%;"></div>
                </div>
                <div class="budget-legend">
                    <span><i class="budget-dot" style="background:#0f172a;"></i>Biaya Tetap (<span id="pctFixed">0</span>%)</span>
                    <span><i class="budget-dot" style="background:#1eb349;"></i>Biaya Variabel (<span id="pctVar">0</span>%)</span>
                    <span><i class="budget-dot" style="background:#f59e0b;"></i>Dana Cadangan (<span id="pctBuf">0</span>%)</span>
                </div>
            </div>

            {{-- RAB Items Table --}}
            <div class="eo-toolbar" style="margin-top:1.25rem;">
                <div class="eo-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>
                    <span>Daftar Pos Pengeluaran RAB</span>
                </div>
                <button type="button" class="eo-btn-primary no-print" onclick="addRabRow()">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    <span>Tambah Pos Biaya</span>
                </button>
            </div>

            <div class="eo-table-wrap">
                <table class="eo-table">
                    <thead>
                        <tr>
                            <th>Nama Pos Biaya</th>
                            <th>Kategori</th>
                            <th>Sifat Biaya</th>
                            <th>Qty</th>
                            <th>Harga Satuan (Rp)</th>
                            <th>Subtotal</th>
                            <th class="no-print" style="width:60px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="rabTableBody"></tbody>
                </table>
            </div>
        </div>
    </section>

    @include('tools.partials._eo_tools_cta')

    {{-- SEO Content Section --}}
    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Cara Menggunakan Kalkulator Anggaran (RAB) Event</h2>
            <p class="section-subtitle">Tiga langkah praktis merencanakan budget acara bebas defisit untuk EO baru &amp; panitia kampus</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><line x1="8" y1="10" x2="16" y2="10"/><line x1="8" y1="14" x2="14" y2="14"/></svg></div>
                    <h3 class="step-title">Pilih Preset atau Input Pos RAB</h3>
                    <p class="step-desc">Gunakan template konser, seminar, atau expo lalu sesuaikan setiap komponen biaya tetap (venue, sound) maupun variabel per penonton (gelang, kit).</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg></div>
                    <h3 class="step-title">Simulasikan Harga &amp; Target BEP</h3>
                    <p class="step-desc">Masukkan perkiraan harga tiket, target jumlah pengunjung, dana sponsor, serta atur buffer dana darurat 10–15% untuk melihat titik impas (BEP).</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></div>
                    <h3 class="step-title">Simpan Otomatis &amp; Export CSV</h3>
                    <p class="step-desc">Data RAB tersimpan otomatis di browser Anda. Unduh format CSV untuk diolah ke Excel/Spreadsheet atau cetak PDF untuk rapat kepanitiaan.</p>
                </div>
            </div>
        </div>

        <div class="convert-features-section">
            <h2 class="section-title">Keunggulan Kalkulator RAB Event Buyle Tools</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg></div>
                    <h4>Hitung BEP Otomatis</h4>
                    <p>Ketahui batas minimum tiket terjual yang harus dicapai agar kas acara tertutup aman sebelum hari-H.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg></div>
                    <h4>Biaya Tetap vs Variabel</h4>
                    <p>Memisahkan biaya venue/produksi dan biaya per peserta (mengikuti target penonton) secara akurat.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
                    <h4>Simulasi Biaya Tiket Fleksibel</h4>
                    <p>Sesuaikan apakah biaya layanan transaksi ditanggung pembeli atau panitia agar hitungan margin tetap akurat.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg></div>
                    <h4>Auto-Save &amp; Mobile Friendly</h4>
                    <p>Ringan diakses lewat HP panitia di lokasi rapat, tersimpan privat di browser tanpa login.</p>
                </div>
            </div>
        </div>

        <div class="convert-faq-section">
            <h2 class="section-title">Pertanyaan Umum (FAQ)</h2>
            <div class="faq-accordion-list">
                <details class="faq-item" open>
                    <summary class="faq-question">
                        <span>Apa perbedaan biaya tetap dan biaya variabel dalam RAB event?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Biaya tetap (Fixed Cost) nominalnya tidak berubah berapa pun peserta yang datang, misalnya sewa gedung, panggung, izin, dan honor pengisi acara. Biaya variabel (Per Peserta) otomatis dikalikan dengan Target Penonton di kalkulator, seperti cetak gelang masuk, konsumsi, atau seminar kit.</div>
                </details>
                <details class="faq-item">
                    <summary class="faq-question">
                        <span>Bagaimana jika biaya variabel diset per item namun bukan per orang?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Pilih tipe "Tetap (Fixed)" pada dropdown sifat biaya dan masukkan kolom Qty serta Harga Satuan sesuai kebutuhan unit barang atau jasa tersebut.</div>
                </details>
                <details class="faq-item">
                    <summary class="faq-question">
                        <span>Apakah data RAB saya tersimpan di server?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Tidak. Seluruh perhitungan dan data anggaran disimpan secara privat di localStorage perangkat Anda sendiri dan bisa diekspor menjadi file CSV kapan saja.</div>
                </details>
            </div>
        </div>
    </section>
</div>

<script>
const RAB_STORAGE_KEY = 'buyle_eo_rab_v1';

const RAB_PRESETS = {
    konser: {
        target: 600, price: 115000, sponsor: 18000000, buffer: 12, feeMode: 'buyer', feePct: 0,
        items: [
            { name: 'Sewa Venue Lapangan / Hall', category: 'Venue & Izin', type: 'fixed', qty: 1, price: 15000000 },
            { name: 'Sound System, Lighting & Genset', category: 'Produksi', type: 'fixed', qty: 1, price: 14000000 },
            { name: 'Talent / Guest Star & Riders', category: 'Talent', type: 'fixed', qty: 1, price: 22000000 },
            { name: 'Perizinan & Keamanan Lapangan', category: 'Venue & Izin', type: 'fixed', qty: 1, price: 4500000 },
            { name: 'Cetak Gelang Masuk (Wristband)', category: 'Peserta', type: 'per_pax', qty: 1, price: 4500 },
            { name: 'Konsumsi Kru & Relawan', category: 'Operasional', type: 'fixed', qty: 35, price: 40000 },
            { name: 'Promosi & Desain Publikasi', category: 'Marketing', type: 'fixed', qty: 1, price: 2500000 }
        ]
    },
    seminar: {
        target: 250, price: 65000, sponsor: 4000000, buffer: 10, feeMode: 'buyer', feePct: 0,
        items: [
            { name: 'Sewa Auditorium / Ballroom', category: 'Venue & Izin', type: 'fixed', qty: 1, price: 4500000 },
            { name: 'Honor Pembicara & Moderator', category: 'Talent', type: 'fixed', qty: 3, price: 1200000 },
            { name: 'Multimedia, Proyektor & Backdrop', category: 'Produksi', type: 'fixed', qty: 1, price: 1800000 },
            { name: 'Snack & Air Mineral Peserta', category: 'Peserta', type: 'per_pax', qty: 1, price: 15000 },
            { name: 'Seminar Kit & Lanyard', category: 'Peserta', type: 'per_pax', qty: 1, price: 10000 },
            { name: 'Publikasi Media Partner', category: 'Marketing', type: 'fixed', qty: 1, price: 750000 }
        ]
    },
    expo: {
        target: 1000, price: 35000, sponsor: 25000000, buffer: 10, feeMode: 'buyer', feePct: 0,
        items: [
            { name: 'Sewa Hall Pameran (2 Hari)', category: 'Venue & Izin', type: 'fixed', qty: 2, price: 12000000 },
            { name: 'Partisi Booth & Instalasi Listrik', category: 'Produksi', type: 'fixed', qty: 20, price: 650000 },
            { name: 'Petugas Keamanan & Kebersihan', category: 'Operasional', type: 'fixed', qty: 2, price: 2500000 },
            { name: 'Gelang Terusan & Peta Panduan', category: 'Peserta', type: 'per_pax', qty: 1, price: 3500 },
            { name: 'Gate Barikade & Signage Area', category: 'Operasional', type: 'fixed', qty: 1, price: 3000000 }
        ]
    },
    blank: {
        target: 100, price: 50000, sponsor: 0, buffer: 10, feeMode: 'buyer', feePct: 0,
        items: [
            { name: 'Sewa Lokasi Event', category: 'Venue & Izin', type: 'fixed', qty: 1, price: 0 }
        ]
    }
};

let rabState = loadRabState();

function loadRabState() {
    try {
        const saved = localStorage.getItem(RAB_STORAGE_KEY);
        if (saved) return JSON.parse(saved);
    } catch (e) {}
    return JSON.parse(JSON.stringify(RAB_PRESETS.konser));
}

function saveRabState() {
    try { localStorage.setItem(RAB_STORAGE_KEY, JSON.stringify(rabState)); } catch (e) {}
}

function formatRp(num) {
    const neg = num < 0;
    const abs = Math.round(Math.abs(num));
    return (neg ? '-Rp ' : 'Rp ') + abs.toLocaleString('id-ID');
}

function applyBudgetPreset(key) {
    rabState = JSON.parse(JSON.stringify(RAB_PRESETS[key] || RAB_PRESETS.konser));
    syncInputsFromState();
    renderRabRows();
    recalcBudget();
    if (window.eoShowToast) window.eoShowToast('Preset RAB diterapkan');
}

function toggleCustomFeeInput() {
    const mode = document.getElementById('feeMode').value;
    document.getElementById('customFeeWrap').style.display = mode === 'eo' ? 'block' : 'none';
}

function syncInputsFromState() {
    document.getElementById('targetAttendees').value = rabState.target;
    document.getElementById('ticketPrice').value = rabState.price;
    document.getElementById('sponsorRevenue').value = rabState.sponsor;
    document.getElementById('bufferRange').value = rabState.buffer;
    document.getElementById('feeMode').value = rabState.feeMode || 'buyer';
    document.getElementById('customFeePct').value = Number(rabState.feePct || 0);
    toggleCustomFeeInput();
}

function addRabRow() {
    rabState.items.push({ name: 'Pos Biaya Baru', category: 'Operasional', type: 'fixed', qty: 1, price: 0 });
    renderRabRows();
    recalcBudget();
}

function removeRabRow(idx) {
    rabState.items.splice(idx, 1);
    renderRabRows();
    recalcBudget();
}

function updateRabItem(idx, field, value) {
    if (!rabState.items[idx]) return;
    if (field === 'qty' || field === 'price') {
        rabState.items[idx][field] = Math.max(0, Number(value) || 0);
    } else {
        rabState.items[idx][field] = value;
    }
    recalcBudget(false);
    const subEl = document.getElementById('rab-sub-' + idx);
    if (subEl) subEl.textContent = formatRp(calcItemSubtotal(rabState.items[idx]));
}

function calcItemSubtotal(item) {
    const target = Math.max(1, Number(document.getElementById('targetAttendees').value) || 0);
    const mult = item.type === 'per_pax' ? target : 1;
    return (Number(item.qty) || 0) * (Number(item.price) || 0) * mult;
}

function renderRabRows() {
    const tbody = document.getElementById('rabTableBody');
    tbody.innerHTML = '';
    rabState.items.forEach((item, idx) => {
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="rab-input-name">
                <input type="text" class="eo-input" value="${escapeHtml(item.name)}" oninput="updateRabItem(${idx}, 'name', this.value)">
            </td>
            <td class="rab-input-cell">
                <select class="eo-select" onchange="updateRabItem(${idx}, 'category', this.value)">
                    ${['Venue & Izin','Produksi','Talent','Peserta','Operasional','Marketing'].map(c => `<option value="${c}" ${item.category === c ? 'selected' : ''}>${c}</option>`).join('')}
                </select>
            </td>
            <td class="rab-input-cell">
                <select class="eo-select" onchange="updateRabItem(${idx}, 'type', this.value); recalcBudget();">
                    <option value="fixed" ${item.type === 'fixed' ? 'selected' : ''}>Tetap (Fixed)</option>
                    <option value="per_pax" ${item.type === 'per_pax' ? 'selected' : ''}>Per Peserta</option>
                </select>
            </td>
            <td style="width:90px;">
                <input type="number" class="eo-input" min="0" value="${item.qty}" oninput="updateRabItem(${idx}, 'qty', this.value)">
            </td>
            <td class="rab-input-cell">
                <input type="number" class="eo-input" min="0" step="5000" value="${item.price}" oninput="updateRabItem(${idx}, 'price', this.value)">
            </td>
            <td class="rab-total-cell" id="rab-sub-${idx}">${formatRp(calcItemSubtotal(item))}</td>
            <td class="no-print">
                <button type="button" class="eo-btn-danger" onclick="removeRabRow(${idx})" title="Hapus">✕</button>
            </td>
        `;
        tbody.appendChild(tr);
    });
}

function recalcBudget(refreshRowSubtotals = true) {
    const target = Math.max(1, Number(document.getElementById('targetAttendees').value) || 0);
    const ticketPrice = Math.max(0, Number(document.getElementById('ticketPrice').value) || 0);
    const sponsor = Math.max(0, Number(document.getElementById('sponsorRevenue').value) || 0);
    const bufferPct = Math.max(0, Number(document.getElementById('bufferRange').value) || 0);
    const feeMode = document.getElementById('feeMode').value;
    const feePct = Math.max(0, Math.min(50, Number(document.getElementById('customFeePct').value) || 0));

    rabState.target = target;
    rabState.price = ticketPrice;
    rabState.sponsor = sponsor;
    rabState.buffer = bufferPct;
    rabState.feeMode = feeMode;
    rabState.feePct = feePct;
    document.getElementById('bufferPctText').textContent = bufferPct;

    let totalFixed = 0;
    let totalVar = 0;
    let varPerPax = 0;

    rabState.items.forEach((item, idx) => {
        const base = (Number(item.qty) || 0) * (Number(item.price) || 0);
        if (item.type === 'per_pax') {
            varPerPax += base;
            totalVar += base * target;
        } else {
            totalFixed += base;
        }
        if (refreshRowSubtotals) {
            const subEl = document.getElementById('rab-sub-' + idx);
            if (subEl) subEl.textContent = formatRp(calcItemSubtotal(item));
        }
    });

    const baseCost = totalFixed + totalVar;
    const bufferCost = baseCost * (bufferPct / 100);
    const totalCost = baseCost + bufferCost;

    const gatewayCutPerTicket = feeMode === 'eo' ? ticketPrice * (feePct / 100) : 0;
    const netTicketPrice = Math.max(0, ticketPrice - gatewayCutPerTicket);
    const grossTicketRev = target * netTicketPrice;
    const totalRev = grossTicketRev + sponsor;
    const netProfit = totalRev - totalCost;

    const fixedAfterBuffer = totalFixed * (1 + bufferPct / 100);
    const varPerPaxAfterBuffer = (varPerPax * (1 + bufferPct / 100)) + gatewayCutPerTicket;
    const netFixedNeed = Math.max(0, fixedAfterBuffer - sponsor);
    const contribMargin = ticketPrice - varPerPaxAfterBuffer;

    let bepText = '—';
    let bepNote = 'Harga tiket belum menutup biaya variabel/pax';
    if (netFixedNeed <= 0) {
        bepText = '0 Tiket';
        bepNote = 'Biaya tetap sudah tertutup oleh sponsor';
    } else if (contribMargin > 0) {
        const bepQty = Math.ceil(netFixedNeed / contribMargin);
        bepText = bepQty.toLocaleString('id-ID') + ' Tiket';
        bepNote = bepQty <= target ? 'Di bawah target penonton (' + Math.round((bepQty / target) * 100) + '% kuota)' : 'Melebihi target penonton saat ini';
    }

    document.getElementById('statTotalCost').textContent = formatRp(totalCost);
    document.getElementById('statCostSplit').textContent = 'Tetap: ' + formatRp(totalFixed) + ' • Var: ' + formatRp(totalVar);
    document.getElementById('statTotalRevenue').textContent = formatRp(totalRev);
    document.getElementById('statRevSplit').textContent = 'Tiket: ' + formatRp(grossTicketRev) + ' • Sponsor: ' + formatRp(sponsor);
    document.getElementById('statNetProfit').textContent = formatRp(netProfit);
    document.getElementById('statCostPerPax').textContent = 'Biaya rata-rata: ' + formatRp(totalCost / target) + ' / pax';
    document.getElementById('statBepTickets').textContent = bepText;
    document.getElementById('statBepNote').textContent = bepNote;

    const netCard = document.getElementById('statNetCard');
    netCard.classList.remove('highlight', 'warn');
    netCard.classList.add(netProfit >= 0 ? 'highlight' : 'warn');

    const denom = totalCost > 0 ? totalCost : 1;
    const pFixed = Math.round((totalFixed / denom) * 100);
    const pVar = Math.round((totalVar / denom) * 100);
    const pBuf = Math.max(0, 100 - pFixed - pVar);
    document.getElementById('barFixed').style.width = pFixed + '%';
    document.getElementById('barVar').style.width = pVar + '%';
    document.getElementById('barBuf').style.width = pBuf + '%';
    document.getElementById('pctFixed').textContent = pFixed;
    document.getElementById('pctVar').textContent = pVar;
    document.getElementById('pctBuf').textContent = pBuf;

    saveRabState();
}

function exportRabCsv() {
    let rows = [['Nama Pos Biaya', 'Kategori', 'Sifat Biaya', 'Qty', 'Harga Satuan', 'Subtotal']];
    rabState.items.forEach(item => {
        rows.push([
            '"' + String(item.name).replace(/"/g, '""') + '"',
            '"' + item.category + '"',
            item.type === 'per_pax' ? 'Per Peserta' : 'Tetap',
            item.qty,
            item.price,
            calcItemSubtotal(item)
        ]);
    });
    const csv = rows.map(r => r.join(',')).join('\n');
    const blob = new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'rab-event-buyletix.csv';
    a.click();
    if (window.eoShowToast) window.eoShowToast('File CSV RAB berhasil diunduh');
}

function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

syncInputsFromState();
renderRabRows();
recalcBudget();
</script>
@endsection
