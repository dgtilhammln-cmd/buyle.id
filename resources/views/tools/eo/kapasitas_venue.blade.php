@extends('layouts.app')

@section('title', $seo['title'] ?? 'Kalkulator Kapasitas Venue Event Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
<style>
    .cap-type-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 0.65rem;
    }
    .cap-type-card {
        text-align: left;
        background: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 12px;
        padding: 0.75rem 0.9rem;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: 'Montserrat', sans-serif;
    }
    .cap-type-card:hover { border-color: #1eb349; }
    .cap-type-card.active {
        border-color: #1eb349;
        background: #f0fdf4;
        box-shadow: 0 0 0 3px rgba(30, 179, 73, 0.14);
    }
    .cap-type-name { font-size: 0.84rem; font-weight: 700; color: #0f172a; margin-bottom: 0.15rem; }
    .cap-type-meta { font-size: 0.73rem; color: #64748b; font-weight: 600; }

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
    @media (max-width: 768px) {
        .cap-type-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 480px) {
        .cap-type-grid { grid-template-columns: 1fr; }
    }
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
            Hitung perkiraan jumlah penonton atau peserta aman berdasarkan panjang-lebar ruangan, luas panggung/FOH/booth, serta pola penataan konser standing, kursi theater, hingga pameran expo.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            <div class="eo-grid-2">
                {{-- Input Dimensi --}}
                <div class="eo-panel" style="margin-bottom:0;">
                    <div class="eo-panel-title">
                        <div class="eo-label">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                            <span>Ukuran &amp; Zona Non-Penonton</span>
                        </div>
                    </div>

                    <div class="eo-grid-2" style="margin-bottom:0.9rem;">
                        <div>
                            <label class="eo-sub-label" for="venueLength">Panjang Ruangan (Meter)</label>
                            <input type="number" id="venueLength" class="eo-input" min="2" max="500" step="0.5" value="30" oninput="recalcVenueCap()">
                        </div>
                        <div>
                            <label class="eo-sub-label" for="venueWidth">Lebar Ruangan (Meter)</label>
                            <input type="number" id="venueWidth" class="eo-input" min="2" max="500" step="0.5" value="18" oninput="recalcVenueCap()">
                        </div>
                    </div>

                    <div style="margin-bottom:0.9rem;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.35rem;">
                            <span class="eo-sub-label" style="margin:0;">Area Panggung, FOH, Lorong &amp; Booth (%)</span>
                            <span class="eo-badge eo-badge-slate"><span id="nonAudiencePctDisplay">25</span>% (<span id="nonAudienceSqmDisplay">135</span> m&sup2;)</span>
                        </div>
                        <input type="range" id="nonAudienceRange" min="5" max="60" step="1" value="25" class="custom-range-slider" oninput="recalcVenueCap()">
                    </div>

                    <div>
                        <label class="eo-sub-label" for="densityCustom">Rasio Kebutuhan Ruang per Orang (m&sup2; / orang)</label>
                        <input type="number" id="densityCustom" class="eo-input" min="0.4" max="10" step="0.05" value="0.85" oninput="selectCustomDensity()">
                    </div>
                </div>

                {{-- Visualisasi Proporsi SVG --}}
                <div class="cap-visual-box">
                    <div class="eo-sub-label" style="margin-bottom:0.5rem;">Visualisasi Proporsi Area Venue</div>
                    <svg id="venueSvgPreview" viewBox="0 0 360 220" width="360" height="220" role="img" aria-label="Proporsi Ruangan Venue"></svg>
                    <div id="venueDimSubtitle" style="font-size:0.76rem; color:#475569; font-weight:600; margin-top:0.5rem;"></div>
                </div>
            </div>

            {{-- Pilih Jenis Layout --}}
            <div class="eo-panel" style="margin-top:1.25rem;">
                <div class="eo-panel-title">
                    <div class="eo-label">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        <span>Pilih Format Acara &amp; Kerapatan Penataan</span>
                    </div>
                </div>
                <div class="cap-type-grid" id="layoutTypeCards">
                    <button type="button" class="cap-type-card" data-density="0.55" onclick="setLayoutPreset(0.55, this)">
                        <div class="cap-type-name">Konser Standing Padat</div>
                        <div class="cap-type-meta">~0.55 m&sup2; / orang • Festival depan panggung</div>
                    </button>
                    <button type="button" class="cap-type-card active" data-density="0.85" onclick="setLayoutPreset(0.85, this)">
                        <div class="cap-type-name">Festival Standing Nyaman</div>
                        <div class="cap-type-meta">~0.85 m&sup2; / orang • Ruang gerak lega</div>
                    </button>
                    <button type="button" class="cap-type-card" data-density="1.0" onclick="setLayoutPreset(1.0, this)">
                        <div class="cap-type-name">Kursi Baris (Theater)</div>
                        <div class="cap-type-meta">~1.00 m&sup2; / orang • Seminar &amp; talkshow</div>
                    </button>
                    <button type="button" class="cap-type-card" data-density="1.8" onclick="setLayoutPreset(1.8, this)">
                        <div class="cap-type-name">Kelas Meja (Classroom)</div>
                        <div class="cap-type-meta">~1.80 m&sup2; / orang • Workshop &amp; pelatihan</div>
                    </button>
                    <button type="button" class="cap-type-card" data-density="2.2" onclick="setLayoutPreset(2.2, this)">
                        <div class="cap-type-name">Banquet Meja Bundar</div>
                        <div class="cap-type-meta">~2.20 m&sup2; / orang • Gala dinner &amp; awards</div>
                    </button>
                    <button type="button" class="cap-type-card" data-density="3.0" onclick="setLayoutPreset(3.0, this)">
                        <div class="cap-type-name">Pameran / Expo / Bazar</div>
                        <div class="cap-type-meta">~3.00 m&sup2; / orang • Sirkulasi lorong tenant</div>
                    </button>
                </div>
            </div>

            {{-- Output Kapasitas & Kesiapan Operasional --}}
            <div class="eo-grid-4">
                <div class="eo-stat-card highlight">
                    <div class="eo-stat-label">Estimasi Kapasitas Aman</div>
                    <div class="eo-stat-val" id="resMaxCap">0 Orang</div>
                    <div class="eo-stat-sub" id="resUsableArea">Area efektif: 0 m&sup2;</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Kuota Tiket Aman (90%)</div>
                    <div class="eo-stat-val" id="resSafeTickets">0 Tiket</div>
                    <div class="eo-stat-sub">Margin aman kru, tamu &amp; sirkulasi</div>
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
            <h2 class="section-title">Cara Menghitung Kapasitas Venue Event Secara Aman</h2>
            <p class="section-subtitle">Pastikan kapasitas ruang dan kebutuhan gate pintu masuk dihitung akurat sebelum membuka kuota penjualan tiket</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/></svg></div>
                    <h3 class="step-title">Masukkan Ukuran Ruangan</h3>
                    <p class="step-desc">Isi panjang dan lebar area dalam satuan meter lalu tentukan persentase area panggung, FOH, dan stan sponsor yang mengurangi ruang penonton.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
                    <h3 class="step-title">Pilih Format Penataan</h3>
                    <p class="step-desc">Setiap konfigurasi memiliki ruang gerak berbeda, mulai konser standing padat 0.55 m&sup2;/orang hingga area pameran expo 3 m&sup2;/orang.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg></div>
                    <h3 class="step-title">Kunci Kuota Tiket &amp; Gate</h3>
                    <p class="step-desc">Gunakan rekomendasi 90% kapasitas aman sebagai batas maksimal kuota kategori tiket agar venue tidak sesak dan antrean gate tetap lancar.</p>
                </div>
            </div>
        </div>

        <div class="convert-faq-section">
            <h2 class="section-title">Pertanyaan Umum (FAQ)</h2>
            <div class="faq-accordion-list">
                <details class="faq-item" open>
                    <summary class="faq-question">
                        <span>Mengapa kuota tiket aman disarankan 90% dari kapasitas teoritis?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Sisanya sekitar 10% dicadangkan untuk pergerakan kru, tamu undangan/media, akses petugas medis, serta mencegah kepadatan ekstrem yang dapat menurunkan kenyamanan dan keselamatan di lokasi.</div>
                </details>
                <details class="faq-item">
                    <summary class="faq-question">
                        <span>Bagaimana aturan menentukan jumlah jalur gate check-in QR?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Dengan pemindai QR berbasis browser smartphone yang cepat, satu lajur kru rata-rata melayani 250–350 orang pada puncak kedatangan 1 jam sebelum acara dimulai. Semakin banyak jalur paralel, semakin pendek antrean depan gerbang.</div>
                </details>
            </div>
        </div>
    </section>
</div>

<script>
const CAP_STORAGE_KEY = 'buyle_eo_kapasitas_v1';

function saveCapState(data) {
    try { localStorage.setItem(CAP_STORAGE_KEY, JSON.stringify(data)); } catch (e) {}
}

function loadCapState() {
    try {
        const s = localStorage.getItem(CAP_STORAGE_KEY);
        if (s) {
            const d = JSON.parse(s);
            if (d.length) document.getElementById('venueLength').value = d.length;
            if (d.width) document.getElementById('venueWidth').value = d.width;
            if (d.nonPct !== undefined) document.getElementById('nonAudienceRange').value = d.nonPct;
            if (d.density) {
                document.getElementById('densityCustom').value = d.density;
                document.querySelectorAll('.cap-type-card').forEach(el => {
                    el.classList.toggle('active', Number(el.dataset.density) === Number(d.density));
                });
            }
        }
    } catch (e) {}
}

function setLayoutPreset(density, btn) {
    document.querySelectorAll('.cap-type-card').forEach(el => el.classList.remove('active'));
    if (btn) btn.classList.add('active');
    document.getElementById('densityCustom').value = density;
    recalcVenueCap();
}

function selectCustomDensity() {
    document.querySelectorAll('.cap-type-card').forEach(el => el.classList.remove('active'));
    recalcVenueCap();
}

function recalcVenueCap() {
    const length = Math.max(2, Number(document.getElementById('venueLength').value) || 0);
    const width  = Math.max(2, Number(document.getElementById('venueWidth').value) || 0);
    const nonPct = Math.min(80, Math.max(0, Number(document.getElementById('nonAudienceRange').value) || 0));
    const density = Math.max(0.4, Number(document.getElementById('densityCustom').value) || 0.85);
    saveCapState({ length, width, nonPct, density });

    const grossArea = length * width;
    const nonAudienceArea = grossArea * (nonPct / 100);
    const usableArea = Math.max(0, grossArea - nonAudienceArea);

    const maxCap = Math.floor(usableArea / density);
    const safeTickets = Math.floor(maxCap * 0.90);
    const gateLanes = Math.max(1, Math.ceil(safeTickets / 300));
    const emergencyDoors = Math.max(2, Math.ceil(maxCap / 350) + (maxCap > 500 ? 1 : 0));
    const portableToilets = Math.max(2, Math.ceil(safeTickets / 100));

    document.getElementById('nonAudiencePctDisplay').textContent = nonPct;
    document.getElementById('nonAudienceSqmDisplay').textContent = Math.round(nonAudienceArea);
    document.getElementById('resMaxCap').textContent = maxCap.toLocaleString('id-ID') + ' Orang';
    document.getElementById('resUsableArea').textContent = 'Luas bersih penonton: ' + Math.round(usableArea).toLocaleString('id-ID') + ' m² dari ' + Math.round(grossArea).toLocaleString('id-ID') + ' m²';
    document.getElementById('resSafeTickets').textContent = safeTickets.toLocaleString('id-ID') + ' Tiket';
    document.getElementById('resGateLanes').textContent = gateLanes + ' Jalur Scanner';
    document.getElementById('resGateNote').textContent = 'Siapkan ' + gateLanes + ' HP kru Mode Scan QR';
    document.getElementById('resSafetyInfra').textContent = emergencyDoors + ' Pintu • ' + portableToilets + ' Toilet';

    renderVenueSvg(length, width, nonPct);
}

function renderVenueSvg(length, width, nonPct) {
    const svg = document.getElementById('venueSvgPreview');
    const pad = 16;
    const maxW = 328;
    const maxH = 188;
    const ratio = length / width;
    let drawW = maxW;
    let drawH = drawW / ratio;
    if (drawH > maxH) {
        drawH = maxH;
        drawW = drawH * ratio;
    }
    const x0 = (360 - drawW) / 2;
    const y0 = (220 - drawH) / 2;
    const stageH = Math.max(12, drawH * (nonPct / 100));
    const audienceH = Math.max(0, drawH - stageH);

    svg.innerHTML = `
        <rect x="${x0}" y="${y0}" width="${drawW}" height="${drawH}" rx="8" fill="#ffffff" stroke="#0f172a" stroke-width="2"/>
        <rect x="${x0}" y="${y0}" width="${drawW}" height="${stageH}" rx="6" fill="#0f172a" opacity="0.9"/>
        <text x="${x0 + drawW / 2}" y="${y0 + stageH / 2 + 4}" text-anchor="middle" fill="#ffffff" font-size="11" font-weight="700" font-family="Montserrat, sans-serif">PANGGUNG / FOH (${nonPct}%)</text>
        <rect x="${x0 + 2}" y="${y0 + stageH + 2}" width="${Math.max(0, drawW - 4)}" height="${Math.max(0, audienceH - 4)}" rx="5" fill="#dcfce7"/>
        <text x="${x0 + drawW / 2}" y="${y0 + stageH + audienceH / 2 + 4}" text-anchor="middle" fill="#15803d" font-size="12" font-weight="800" font-family="Montserrat, sans-serif">AREA PENONTON (${100 - nonPct}%)</text>
    `;
    document.getElementById('venueDimSubtitle').textContent = 'Dimensi Total: ' + length + 'm × ' + width + 'm (' + (length * width).toLocaleString('id-ID') + ' m²)';
}

loadCapState();
recalcVenueCap();
</script>
@endsection
