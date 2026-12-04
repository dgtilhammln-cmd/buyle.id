@extends('layouts.app')

@section('title', $seo['title'] ?? 'Jadwal Shift & Pembagian Tugas Volunteer Event Gratis - Buyle Tools')

@section('content')
@include('tools.partials._eo_tools_styles')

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
                <li class="active" aria-current="page"><span>Jadwal Volunteer</span></li>
            </ol>
        </nav>
    </div>

    @include('tools.partials._eo_tools_switcher', ['activeTool' => 'tools.jadwal_volunteer'])

    <section class="convert-hero">
        <h1 class="convert-hero-title">Jadwal Shift &amp; Tugas Volunteer Event Gratis</h1>
        <p class="convert-hero-desc">
            Atur jadwal jaga relawan, LO, dan tim scan QR di berbagai pos venue secara teratur. Deteksi bentrok jam jaga secara otomatis dan kirim rekap tugas ke grup WhatsApp kru.
        </p>
    </section>

    <section class="convert-card-section">
        <div class="convert-main-card">
            <div class="eo-toolbar">
                <div class="eo-toolbar-group">
                    <span class="eo-sub-label" style="margin:0;">Template Tugas:</span>
                    <button type="button" class="eo-btn-preset" onclick="loadShiftPreset('konser')">Konser / Festival</button>
                    <button type="button" class="eo-btn-preset" onclick="loadShiftPreset('seminar')">Seminar / Expo</button>
                    <button type="button" class="eo-btn-preset" onclick="loadShiftPreset('blank')">Kosongkan</button>
                </div>
                <div class="eo-toolbar-group no-print">
                    <button type="button" class="eo-btn-secondary" onclick="copyShiftWa()">Salin ke WhatsApp</button>
                    <button type="button" class="eo-btn-secondary" onclick="exportShiftCsv()">Export CSV</button>
                    <button type="button" class="eo-btn-secondary" onclick="window.print()">Cetak PDF</button>
                </div>
            </div>

            {{-- Summary Stats --}}
            <div class="eo-grid-4" style="margin-bottom:1.25rem;">
                <div class="eo-stat-card highlight">
                    <div class="eo-stat-label">Total Slot Shift</div>
                    <div class="eo-stat-val" id="volTotalSlots">0 Shift</div>
                    <div class="eo-stat-sub">Terbagi ke seluruh pos venue</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Relawan Terdaftar</div>
                    <div class="eo-stat-val" id="volUniquePeople">0 Orang</div>
                    <div class="eo-stat-sub">Berdasarkan nama unik aktif</div>
                </div>
                <div class="eo-stat-card" id="volConflictCard">
                    <div class="eo-stat-label">Bentrok Jam Shift</div>
                    <div class="eo-stat-val" id="volConflictCount">0 Bentrok</div>
                    <div class="eo-stat-sub" id="volConflictNote">Semua jadwal bersih</div>
                </div>
                <div class="eo-stat-card">
                    <div class="eo-stat-label">Estimasi Konsumsi Kru</div>
                    <div class="eo-stat-val" id="volMealsCount">0 Paket</div>
                    <div class="eo-stat-sub">1 paket per relawan per hari</div>
                </div>
            </div>

            {{-- Filter & Add --}}
            <div class="eo-panel no-print">
                <div class="eo-grid-3" style="align-items:end;">
                    <div>
                        <label class="eo-sub-label" for="volFilterPos">Filter Berdasarkan Pos Tugas</label>
                        <select id="volFilterPos" class="eo-select" onchange="renderShifts()">
                            <option value="ALL">Semua Pos Venue</option>
                            <option value="Gate QR Scanner">Gate QR Scanner</option>
                            <option value="Penukaran Gelang">Penukaran Gelang</option>
                            <option value="Liaison Officer (LO)">Liaison Officer (LO)</option>
                            <option value="Helpdesk">Helpdesk</option>
                            <option value="Runner & Logistik">Runner &amp; Logistik</option>
                            <option value="Keamanan & P3K">Keamanan &amp; P3K</option>
                        </select>
                    </div>
                    <div>
                        <label class="eo-sub-label" for="volSearchName">Cari Nama Relawan</label>
                        <input type="text" id="volSearchName" class="eo-input" placeholder="Ketik nama relawan..." oninput="renderShifts()">
                    </div>
                    <div style="text-align:right;">
                        <button type="button" class="eo-btn-primary" style="width:100%;" onclick="addShiftRow()">+ Tambah Jadwal Shift</button>
                    </div>
                </div>
            </div>

            <div class="eo-table-wrap">
                <table class="eo-table">
                    <thead>
                        <tr>
                            <th>Mulai</th>
                            <th>Selesai</th>
                            <th>Pos / Area Tugas</th>
                            <th>Nama Relawan / Kru</th>
                            <th>Uraian Tugas Spesifik</th>
                            <th>Status Bentrok</th>
                            <th class="no-print" style="width:60px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="volTableBody"></tbody>
                </table>
            </div>
        </div>
    </section>

    @include('tools.partials._eo_tools_cta')

    <section class="convert-seo-content">
        <div class="convert-guide-section">
            <h2 class="section-title">Cara Mengatur Jadwal Shift Volunteer Event agar Efektif</h2>
            <p class="section-subtitle">Hindari relawan kelelahan di pos ramai atau pos kosong saat pergantian jam makan siang</p>
            <div class="guide-steps-grid">
                <div class="guide-step-card">
                    <div class="step-num-badge">1</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/></svg></div>
                    <h3 class="step-title">Bagi dalam Shift 3–4 Jam</h3>
                    <p class="step-desc">Khusus penjaga gate scan QR dan pemeriksaan tas di jam puncak, rotasi setiap 3–4 jam menjaga fokus dan keramahan kru.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">2</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></div>
                    <h3 class="step-title">Cek Deteksi Bentrok Otomatis</h3>
                    <p class="step-desc">Sistem otomatis memperingatkan bila satu nama relawan mendapat dua penugasan pada rentang jam yang bertabrakan.</p>
                </div>
                <div class="guide-step-card">
                    <div class="step-num-badge">3</div>
                    <div class="step-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
                    <h3 class="step-title">Kirim Jadwal ke Grup WA</h3>
                    <p class="step-desc">Gunakan tombol Salin ke WhatsApp untuk langsung menempelkan daftar jadwal rapi ke grup briefing relawan H-1.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
const VOL_STORAGE_KEY = 'buyle_eo_volunteer_v1';
const VOL_POSITIONS = [
    'Gate QR Scanner', 'Penukaran Gelang', 'Liaison Officer (LO)', 'Helpdesk', 'Runner & Logistik', 'Keamanan & P3K'
];

const VOL_PRESETS = {
    konser: [
        { start: '14:00', end: '18:00', pos: 'Gate QR Scanner', name: 'Raka Pratama', task: 'Scan QR Jalur Reguler 1 (Mode Kru HP)' },
        { start: '14:00', end: '18:00', pos: 'Gate QR Scanner', name: 'Sinta Dewi', task: 'Scan QR Jalur Reguler 2 (Mode Kru HP)' },
        { start: '14:00', end: '18:00', pos: 'Penukaran Gelang', name: 'Bagus Saputra', task: 'Pasang wristband kategori VIP & Festival' },
        { start: '18:00', end: '22:00', pos: 'Gate QR Scanner', name: 'Nadia Kusuma', task: 'Shift malam gate masuk & pantau arus keluar' },
        { start: '13:00', end: '21:00', pos: 'Liaison Officer (LO)', name: 'Dimas Aditya', task: 'Dampingi penampil utama dari kedatangan' },
        { start: '14:00', end: '21:00', pos: 'Helpdesk', name: 'Fajar Hidayat', task: 'Bantu peserta gagal scan atau HP lowbat' }
    ],
    seminar: [
        { start: '07:30', end: '10:30', pos: 'Gate QR Scanner', name: 'Andi Wijaya', task: 'Check-in peserta seminar di pintu aula' },
        { start: '07:30', end: '12:00', pos: 'Penukaran Gelang', name: 'Putri Ayu', task: 'Bagikan seminar kit & konsumsi pagi' },
        { start: '08:00', end: '14:00', pos: 'Liaison Officer (LO)', name: 'Larasati', task: 'Sambut pembicara di ruang transit VIP' },
        { start: '08:00', end: '14:00', pos: 'Runner & Logistik', name: 'Bima Putra', task: 'Antar mic Q&A audiens & cek proyektor' }
    ],
    blank: [
        { start: '09:00', end: '13:00', pos: 'Gate QR Scanner', name: 'Relawan 1', task: 'Tugas utama di pintu masuk' }
    ]
};

let volShifts = loadVolState();

function loadVolState() {
    try {
        const s = localStorage.getItem(VOL_STORAGE_KEY);
        if (s) return JSON.parse(s);
    } catch (e) {}
    return JSON.parse(JSON.stringify(VOL_PRESETS.konser));
}

function saveVolState() {
    try { localStorage.setItem(VOL_STORAGE_KEY, JSON.stringify(volShifts)); } catch (e) {}
}

function loadShiftPreset(key) {
    volShifts = JSON.parse(JSON.stringify(VOL_PRESETS[key] || VOL_PRESETS.konser));
    renderShifts();
    if (window.eoShowToast) window.eoShowToast('Template jadwal volunteer dimuat');
}

function addShiftRow() {
    volShifts.push({ start: '14:00', end: '18:00', pos: 'Gate QR Scanner', name: 'Relawan Baru', task: 'Tugas shift lapangan' });
    renderShifts();
}

function removeShiftRow(idx) {
    volShifts.splice(idx, 1);
    renderShifts();
}

function updateShiftCell(idx, field, val) {
    if (!volShifts[idx]) return;
    volShifts[idx][field] = val;
    if (field === 'start' || field === 'end' || field === 'name') {
        updateConflictsAndStats();
    }
    saveVolState();
}

function toMins(t) {
    const p = (t || '00:00').split(':');
    return ((parseInt(p[0], 10) || 0) * 60) + (parseInt(p[1], 10) || 0);
}

function detectConflicts() {
    const conflicts = new Array(volShifts.length).fill(false);
    for (let i = 0; i < volShifts.length; i++) {
        const n1 = (volShifts[i].name || '').trim().toLowerCase();
        if (!n1) continue;
        const s1 = toMins(volShifts[i].start);
        const e1 = toMins(volShifts[i].end);
        for (let j = i + 1; j < volShifts.length; j++) {
            const n2 = (volShifts[j].name || '').trim().toLowerCase();
            if (n1 !== n2) continue;
            const s2 = toMins(volShifts[j].start);
            const e2 = toMins(volShifts[j].end);
            if (s1 < e2 && s2 < e1) {
                conflicts[i] = true;
                conflicts[j] = true;
            }
        }
    }
    return conflicts;
}

function updateConflictsAndStats() {
    const conflicts = detectConflicts();
    let conflictCount = 0;
    conflicts.forEach((hasC, idx) => {
        if (hasC) conflictCount++;
        const badge = document.getElementById('vol-c-' + idx);
        if (badge) {
            badge.className = 'eo-badge ' + (hasC ? 'eo-badge-red' : 'eo-badge-green');
            badge.textContent = hasC ? 'Bentrok Shift!' : 'Aman';
        }
    });

    const uniqueNames = new Set(volShifts.map(s => (s.name || '').trim().toLowerCase()).filter(Boolean));
    document.getElementById('volTotalSlots').textContent = volShifts.length + ' Shift';
    document.getElementById('volUniquePeople').textContent = uniqueNames.size + ' Orang';
    document.getElementById('volMealsCount').textContent = uniqueNames.size + ' Paket';
    document.getElementById('volConflictCount').textContent = conflictCount + ' Bentrok';
    document.getElementById('volConflictNote').textContent = conflictCount > 0 ? 'Satu nama mendapat 2 shift bertabrakan' : 'Semua jadwal bersih';

    const cCard = document.getElementById('volConflictCard');
    cCard.classList.remove('warn', 'highlight');
    cCard.classList.add(conflictCount > 0 ? 'warn' : 'highlight');
}

function renderShifts() {
    const filterPos = document.getElementById('volFilterPos').value;
    const search = (document.getElementById('volSearchName').value || '').trim().toLowerCase();
    const tbody = document.getElementById('volTableBody');
    tbody.innerHTML = '';

    volShifts.forEach((row, idx) => {
        if (filterPos !== 'ALL' && row.pos !== filterPos) return;
        if (search && !row.name.toLowerCase().includes(search)) return;

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td style="width:115px;"><input type="time" class="eo-input" value="${row.start}" onchange="updateShiftCell(${idx}, 'start', this.value)"></td>
            <td style="width:115px;"><input type="time" class="eo-input" value="${row.end}" onchange="updateShiftCell(${idx}, 'end', this.value)"></td>
            <td style="min-width:170px;">
                <select class="eo-select" onchange="updateShiftCell(${idx}, 'pos', this.value)">
                    ${VOL_POSITIONS.map(p => `<option value="${p}" ${row.pos === p ? 'selected' : ''}>${p}</option>`).join('')}
                </select>
            </td>
            <td style="min-width:155px;"><input type="text" class="eo-input" value="${escapeHtml(row.name)}" oninput="updateShiftCell(${idx}, 'name', this.value)"></td>
            <td style="min-width:210px;"><input type="text" class="eo-input" value="${escapeHtml(row.task)}" oninput="updateShiftCell(${idx}, 'task', this.value)"></td>
            <td style="white-space:nowrap;"><span id="vol-c-${idx}" class="eo-badge eo-badge-green">Aman</span></td>
            <td class="no-print"><button type="button" class="eo-btn-danger" onclick="removeShiftRow(${idx})" title="Hapus">✕</button></td>
        `;
        tbody.appendChild(tr);
    });

    updateConflictsAndStats();
    saveVolState();
}

function copyShiftWa() {
    let lines = ['*JADWAL SHIFT VOLUNTEER & KRU EVENT*'];
    volShifts.forEach(s => {
        lines.push(`• ${s.start}-${s.end} | *[${s.pos}]* ${s.name} — ${s.task}`);
    });
    navigator.clipboard.writeText(lines.join('\n'));
    if (window.eoShowToast) window.eoShowToast('Jadwal shift disalin untuk WhatsApp');
}

function exportShiftCsv() {
    let rows = [['Jam Mulai', 'Jam Selesai', 'Pos Tugas', 'Nama Relawan', 'Tugas']];
    volShifts.forEach(s => {
        rows.push([
            s.start, s.end,
            '"' + s.pos + '"',
            '"' + String(s.name).replace(/"/g, '""') + '"',
            '"' + String(s.task).replace(/"/g, '""') + '"'
        ]);
    });
    const csv = rows.map(r => r.join(',')).join('\n');
    const a = document.createElement('a');
    a.href = URL.createObjectURL(new Blob(["\uFEFF" + csv], { type: 'text/csv;charset=utf-8;' }));
    a.download = 'jadwal-volunteer-buyletix.csv';
    a.click();
    if (window.eoShowToast) window.eoShowToast('File CSV jadwal volunteer diunduh');
}

function escapeHtml(s) {
    return String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

renderShifts();
</script>
@endsection
