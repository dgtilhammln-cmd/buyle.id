@extends('layouts.app')

@section('title', $seo['title'] ?? 'Pembuat Rundown Acara Event Otomatis Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')
<style>
    .rd-time-pill {
        display: inline-block;
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        padding: 0.3rem 0.6rem;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.78rem;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .rd-move-btn {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #475569;
        border-radius: 6px;
        padding: 0.25rem 0.45rem;
        cursor: pointer;
        font-weight: 700;
        font-size: 0.74rem;
    }
    .rd-move-btn:hover { border-color: #1eb349; color: #15803d; }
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
                <li class="active" aria-current="page"><span>Rundown</span></li>
            </ol>
        </nav>
    </div>

    @include('tools.partials._eo_tools_switcher', ['activeTool' => 'tools.rundown'])

    <section class="convert-hero">
        <h1 class="convert-hero-title">Pembuat Rundown Acara Event Otomatis</h1>
        <p class="convert-hero-desc">
            Susun jadwal rundown konser, festival, atau seminar menit-per-menit. Ubah durasi satu segmen, seluruh jam mulai dan selesai sesi berikutnya otomatis terhitung ulang tanpa salah hitung manual.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            <div class="eo-toolbar">
                <div class="eo-toolbar-group">
                    <span class="eo-sub-label" style="margin:0;">Template Rundown:</span>
                    <button type="button" class="eo-btn-preset" onclick="loadRundownPreset('konser')">Konser / Pensi</button>
                    <button type="button" class="eo-btn-preset" onclick="loadRundownPreset('seminar')">Seminar Kampus</button>
                    <button type="button" class="eo-btn-preset" onclick="loadRundownPreset('blank')">Kosongkan</button>
                </div>
                <div class="eo-toolbar-group no-print">
                    <button type="button" class="eo-btn-secondary" onclick="copyRundownWa()">
                        <span>Salin ke WhatsApp</span>
                    </button>
                    <button type="button" class="eo-btn-secondary" onclick="exportRundownCsv()">
                        <span>Export CSV</span>
                    </button>
                    <button type="button" class="eo-btn-secondary" onclick="window.print()">
                        <span>Cetak PDF</span>
                    </button>
                </div>
            </div>

            <div class="eo-panel">
                <div class="eo-grid-3">
                    <div>
                        <label class="eo-sub-label" for="rdEventTitle">Nama Event / Hari</label>
                        <input type="text" id="rdEventTitle" class="eo-input" value="Main Stage - Hari 1" oninput="updateRdMeta()">
                    </div>
                    <div>
                        <label class="eo-sub-label" for="rdStartTime">Jam Mulai Segmen Pertama</label>
                        <input type="time" id="rdStartTime" class="eo-input" value="13:00" onchange="updateRdMeta()">
                    </div>
                    <div>
                        <label class="eo-sub-label" for="rdViewMode">Mode Tampilan</label>
                        <select id="rdViewMode" class="eo-select" onchange="renderRundown()">
                            <option value="teknis">Teknis Show Caller (Lengkap PIC &amp; Catatan)</option>
                            <option value="publik">Publik / Penonton (Sembunyikan Internal Kru)</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="eo-grid-3" style="margin-bottom:1.25rem;">
                <div class="eo-stat-card highlight">
                    <div class="eo-stat-label">Rentang Waktu Total</div>
                    <div class="eo-stat-val" id="rdStatSpan">13:00 - 21:00</div>
                    <div class="eo-stat-sub" id="rdStatHours">Total durasi: 0 menit</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Jumlah Segmen Acara</div>
                    <div class="eo-stat-val" id="rdStatCount">0 Segmen</div>
                    <div class="eo-stat-sub">Urutan jam dihitung otomatis</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Mode Aktif Saat Ini</div>
                    <div class="eo-stat-val" id="rdStatMode">Teknis Kru</div>
                    <div class="eo-stat-sub">Siap dibagikan sesuai audiens</div>
                </div>
            </div>

            <div class="eo-toolbar">
                <div class="eo-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Susunan Segmen Waktu</span>
                </div>
                <button type="button" class="eo-btn-primary no-print" onclick="addRundownRow()">+ Tambah Segmen</button>
            </div>

            <div class="eo-table-wrap">
                <table class="eo-table">
                    <thead>
                        <tr>
                            <th>Jam (Otomatis)</th>
                            <th style="width:92px;">Durasi (m)</th>
                            <th>Nama Segmen / Kegiatan</th>
                            <th>Kategori</th>
                            <th class="rd-tech-col">PIC / Divisi</th>
                            <th class="rd-tech-col">Catatan Teknis Audio/Visual</th>
                            <th class="no-print" style="width:115px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="rdTableBody"></tbody>
                </table>
            </div>
        </div>
    </section>

    @include('tools.partials._eo_tools_cta')

    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Cara Menyusun Rundown Event Anti-Molor</h2>
            <p class="section-subtitle">Kelola transisi panggung, waktu check-in gate, hingga changeover band dengan jadwal terukur</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div>
                    <h3 class="step-title">Tentukan Jam Mulai</h3>
                    <p class="step-desc">Atur jam buka kegiatan pertama (misalnya briefing kru atau open gate). Semua baris berikutnya menghitung waktu secara berantai.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/></svg></div>
                    <h3 class="step-title">Sisipkan Changeover &amp; Buffer</h3>
                    <p class="step-desc">Tambahkan durasi transisi antar-pengisi acara serta PIC yang bertanggung jawab memberi aba-aba ke panggung dan sound system.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg></div>
                    <h3 class="step-title">Bagikan Versi Teknis vs Publik</h3>
                    <p class="step-desc">Ganti ke Mode Publik sebelum menyalin jadwal ke Instagram penonton, sementara grup panitia tetap memegang rundown teknis lengkap.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
const RD_STORAGE_KEY = 'buyle_eo_rundown_v1';
const RD_PRESETS = {
    konser: {
        title: 'Festival Musik - Main Stage', start: '14:00',
        rows: [
            { dur: 60, name: 'Briefing Kru & Uji Gate QR Scanner', cat: 'Teknis Kru', pic: 'Show Director & Gate', note: 'Pastikan seluruh HP kru masuk Mode Scan QR BuyleTIX', pub: false },
            { dur: 90, name: 'Open Gate & Pemutaran Musik Latar', cat: 'Open Gate', pic: 'Divisi Ticketing', note: 'Musik playlist BGM -6dB, pengumuman tata tertib tiap 20 menit', pub: true },
            { dur: 15, name: 'Opening MC & Penyebutan Sponsor Utama', cat: 'Sponsor / VIP', pic: 'MC & LO Sponsor', note: 'Tampilkan bumper video sponsor di LED utama', pub: true },
            { dur: 45, name: 'Penampil Pembuka (Band Indie 1)', cat: 'Sesi Utama', pic: 'Stage Manager', note: 'Input band channel preset #1, mic MC standby', pub: true },
            { dur: 20, name: 'Changeover Panggung & Aktivasi Kuis', cat: 'Changeover', pic: 'Stage Crew & MC', note: 'Reset drum riser, MC bagikan doorprize sponsor', pub: true },
            { dur: 60, name: 'Guest Star / Penampil Utama', cat: 'Sesi Utama', pic: 'Show Director', note: 'Lampu full beam, confetti/CO2 cue lagu ke-5', pub: true },
            { dur: 20, name: 'Closing & Pengarahan Arus Keluar Venue', cat: 'Open Gate', pic: 'Keamanan & MC', note: 'Buka seluruh pintu darurat untuk penguraian massa', pub: true }
        ]
    },
    seminar: {
        title: 'Seminar Nasional & Talkshow Mahasiswa', start: '08:00',
        rows: [
            { dur: 45, name: 'Persiapan Ruang & Check Audio Pembicara', cat: 'Teknis Kru', pic: 'Perlengkapan', note: 'Test mic clip-on, pointer slide, cadangan HDMI', pub: false },
            { dur: 45, name: 'Registrasi Ulang & Scan E-Tiket QR', cat: 'Open Gate', pic: 'Ticketing', note: 'Pembagian snack pagi dan ID card peserta', pub: true },
            { dur: 20, name: 'Pembukaan MC & Sambutan Ketua Panitia', cat: 'Sesi Utama', pic: 'Divisi Acara', note: 'Lagu Indonesia Raya + dokumentasi foto awal', pub: true },
            { dur: 60, name: 'Keynote Speech & Sesi Materi 1', cat: 'Sesi Utama', pic: 'Moderator & LO', note: 'Timer waktu pembicara 45 menit + 15 menit Q&A', pub: true },
            { dur: 15, name: 'Coffee Break & Kunjungan Booth Sponsor', cat: 'Changeover', pic: 'LO Sponsor', note: 'Putar video profil sponsor di layar utama', pub: true },
            { dur: 60, name: 'Panel Diskusi & Tanya Jawab Interaktif', cat: 'Sesi Utama', pic: 'Moderator', note: 'Siapkan 2 mic wireless untuk penanya di lorong', pub: true },
            { dur: 15, name: 'Penyerahan Plakat, Foto Bersama & Penutup', cat: 'Sponsor / VIP', pic: 'Dokumentasi', note: 'Link e-sertifikat dikirim setelah acara selesai', pub: true }
        ]
    },
    blank: {
        title: 'Jadwal Event Baru', start: '09:00',
        rows: [
            { dur: 60, name: 'Open Gate & Check-In Peserta', cat: 'Open Gate', pic: 'Divisi Gate', note: 'Siapkan meja bantuan', pub: true }
        ]
    }
};

let rdState = loadRdState();

function loadRdState() {
    try {
        const s = localStorage.getItem(RD_STORAGE_KEY);
        if (s) return JSON.parse(s);
    } catch (e) {}
    return JSON.parse(JSON.stringify(RD_PRESETS.konser));
}

function saveRdState() {
    try { localStorage.setItem(RD_STORAGE_KEY, JSON.stringify(rdState)); } catch (e) {}
}

function loadRundownPreset(key) {
    rdState = JSON.parse(JSON.stringify(RD_PRESETS[key] || RD_PRESETS.konser));
    document.getElementById('rdEventTitle').value = rdState.title;
    document.getElementById('rdStartTime').value = rdState.start;
    renderRundown();
    if (window.eoShowToast) window.eoShowToast('Template rundown dimuat');
}

function parseMinutes(hhmm) {
    const parts = (hhmm || '09:00').split(':');
    return ((parseInt(parts[0], 10) || 0) * 60) + (parseInt(parts[1], 10) || 0);
}

function fmtMinutes(mins) {
    const wrapped = ((mins % 1440) + 1440) % 1440;
    const h = String(Math.floor(wrapped / 60)).padStart(2, '0');
    const m = String(wrapped % 60).padStart(2, '0');
    return h + ':' + m;
}

function updateRdMeta() {
    rdState.title = document.getElementById('rdEventTitle').value;
    rdState.start = document.getElementById('rdStartTime').value || '09:00';
    renderRundown();
}

function addRundownRow() {
    rdState.rows.push({ dur: 30, name: 'Segmen Baru', cat: 'Sesi Utama', pic: 'Panitia', note: '-', pub: true });
    renderRundown();
}

function moveRdRow(idx, dir) {
    const target = idx + dir;
    if (target < 0 || target >= rdState.rows.length) return;
    const tmp = rdState.rows[idx];
    rdState.rows[idx] = rdState.rows[target];
    rdState.rows[target] = tmp;
    renderRundown();
}

function removeRdRow(idx) {
    rdState.rows.splice(idx, 1);
    renderRundown();
}

function updateRdCell(idx, field, val) {
    if (!rdState.rows[idx]) return;
    if (field === 'dur') {
        rdState.rows[idx].dur = Math.max(1, Number(val) || 1);
        recalcTimesOnly();
        saveRdState();
        return;
    }
    if (field === 'cat') {
        rdState.rows[idx].cat = val;
        rdState.rows[idx].pub = (val !== 'Teknis Kru');
    } else {
        rdState.rows[idx][field] = val;
    }
    saveRdState();
}

function recalcTimesOnly() {
    const mode = document.getElementById('rdViewMode').value;
    let cursor = parseMinutes(rdState.start);
    let totalDur = 0;
    let visibleCount = 0;
    let firstStart = null;
    let lastEnd = cursor;

    rdState.rows.forEach((row, idx) => {
        const s = cursor;
        const e = cursor + (Number(row.dur) || 0);
        cursor = e;
        totalDur += (Number(row.dur) || 0);
        const pill = document.getElementById('rd-time-' + idx);
        if (pill) pill.textContent = fmtMinutes(s) + ' – ' + fmtMinutes(e);
        if (mode === 'teknis' || row.pub !== false) {
            if (firstStart === null) firstStart = s;
            lastEnd = e;
            visibleCount++;
        }
    });

    document.getElementById('rdStatSpan').textContent = (firstStart !== null ? fmtMinutes(firstStart) : rdState.start) + ' – ' + fmtMinutes(lastEnd);
    document.getElementById('rdStatHours').textContent = 'Total durasi: ' + totalDur + ' menit (' + (totalDur / 60).toFixed(1) + ' jam)';
    document.getElementById('rdStatCount').textContent = visibleCount + ' Segmen';
    document.getElementById('rdStatMode').textContent = mode === 'publik' ? 'Publik / Penonton' : 'Teknis Show Caller';
}

function renderRundown() {
    const mode = document.getElementById('rdViewMode').value;
    const isPublic = mode === 'publik';
    document.querySelectorAll('.rd-tech-col').forEach(th => { th.style.display = isPublic ? 'none' : ''; });

    const tbody = document.getElementById('rdTableBody');
    tbody.innerHTML = '';
    let cursor = parseMinutes(rdState.start);

    rdState.rows.forEach((row, idx) => {
        const s = cursor;
        const e = cursor + (Number(row.dur) || 0);
        cursor = e;
        if (isPublic && row.pub === false) return;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><span class="rd-time-pill" id="rd-time-${idx}">${fmtMinutes(s)} – ${fmtMinutes(e)}</span></td>
            <td><input type="number" class="eo-input" min="1" value="${row.dur}" oninput="updateRdCell(${idx}, 'dur', this.value)"></td>
            <td style="min-width:190px;"><input type="text" class="eo-input" value="${escapeHtml(row.name)}" oninput="updateRdCell(${idx}, 'name', this.value)"></td>
            <td style="min-width:130px;">
                <select class="eo-select" onchange="updateRdCell(${idx}, 'cat', this.value); renderRundown();">
                    ${['Teknis Kru','Open Gate','Sesi Utama','Changeover','Sponsor / VIP'].map(c => `<option value="${c}" ${row.cat === c ? 'selected' : ''}>${c}</option>`).join('')}
                </select>
            </td>
            <td style="min-width:130px; ${isPublic ? 'display:none;' : ''}"><input type="text" class="eo-input" value="${escapeHtml(row.pic)}" oninput="updateRdCell(${idx}, 'pic', this.value)"></td>
            <td style="min-width:210px; ${isPublic ? 'display:none;' : ''}"><input type="text" class="eo-input" value="${escapeHtml(row.note)}" oninput="updateRdCell(${idx}, 'note', this.value)"></td>
            <td class="no-print">
                <div style="display:flex; gap:0.25rem;">
                    <button type="button" class="rd-move-btn" onclick="moveRdRow(${idx}, -1)" title="Naik">↑</button>
                    <button type="button" class="rd-move-btn" onclick="moveRdRow(${idx}, 1)" title="Turun">↓</button>
                    <button type="button" class="eo-btn-danger" style="padding:0.25rem 0.5rem;" onclick="removeRdRow(${idx})" title="Hapus">✕</button>
                </div>
            </td>
        `;
        tbody.appendChild(tr);
    });

    recalcTimesOnly();
    saveRdState();
}

function copyRundownWa() {
    const mode = document.getElementById('rdViewMode').value;
    let cursor = parseMinutes(rdState.start);
    let lines = ['*RUNDOWN ' + (rdState.title || 'EVENT').toUpperCase() + '*'];
    rdState.rows.forEach(row => {
        const s = cursor;
        const e = cursor + (Number(row.dur) || 0);
        cursor = e;
        if (mode === 'publik' && row.pub === false) return;
        let line = `• ${fmtMinutes(s)} - ${fmtMinutes(e)} (${row.dur}m) | *${row.name}*`;
        if (mode !== 'publik') line += ` — PIC: ${row.pic}`;
        lines.push(line);
    });
    navigator.clipboard.writeText(lines.join('\n'));
    if (window.eoShowToast) window.eoShowToast('Teks rundown disalin untuk WhatsApp');
}

function exportRundownCsv() {
    let cursor = parseMinutes(rdState.start);
    let rows = [['Jam Mulai', 'Jam Selesai', 'Durasi (Menit)', 'Segmen', 'Kategori', 'PIC', 'Catatan Teknis']];
    rdState.rows.forEach(row => {
        const s = cursor;
        const e = cursor + (Number(row.dur) || 0);
        cursor = e;
        rows.push([
            fmtMinutes(s), fmtMinutes(e), row.dur,
            '"' + String(row.name).replace(/"/g, '""') + '"',
            '"' + row.cat + '"',
            '"' + String(row.pic).replace(/"/g, '""') + '"',
            '"' + String(row.note).replace(/"/g, '""') + '"'
        ]);
    });
    const csv = rows.map(r => r.join(',')).join('\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' }));
    a.download = 'rundown-event-buyletix.csv';
    a.click();
    if (window.eoShowToast) window.eoShowToast('File CSV rundown berhasil diunduh');
}

function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.getElementById('rdEventTitle').value = rdState.title;
document.getElementById('rdStartTime').value = rdState.start;
renderRundown();
</script>
@endsection
