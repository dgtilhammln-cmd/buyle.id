@extends('layouts.app')

@section('title', $seo['title'] ?? 'Tools Gratis untuk Event Organizer & Kreator Digital - buyle.id')

@section('content')
@include('tools.partials._eo_tools_styles')
@include('tools.partials._eo_desktop_sidebar', ['activeTool' => 'tools.index'])
<style>
    .tools-hub-section {
        margin-bottom: 2.75rem;
    }
    .tools-hub-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-bottom: 1.15rem;
    }
    .tools-hub-head h2 {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        letter-spacing: -0.01em;
    }
    .tools-hub-head p {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0.15rem 0 0;
    }
    .tools-hub-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.15rem;
    }
    .tools-hub-card {
        display: flex;
        flex-direction: column;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 1.35rem;
        text-decoration: none;
        color: inherit;
        box-shadow: 0 8px 24px rgba(15, 23, 42, 0.035);
        transition: transform 0.18s ease, border-color 0.18s ease, box-shadow 0.18s ease;
    }
    .tools-hub-card:hover {
        transform: translateY(-3px);
        border-color: #1eb349;
        box-shadow: 0 14px 30px rgba(30, 179, 73, 0.08);
    }
    .tools-hub-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 0.95rem;
    }
    .tools-hub-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        background: #f0fdf4;
        border: 1px solid #dcfce7;
        color: #1eb349;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .tools-hub-icon.utility {
        background: #f8fafc;
        border-color: #e2e8f0;
        color: #334155;
    }
    .tools-hub-card h3 {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 0.45rem;
        line-height: 1.3;
    }
    .tools-hub-card p {
        font-size: 0.82rem;
        color: #64748b;
        line-height: 1.6;
        margin: 0 0 1.1rem;
        flex: 1;
    }
    .tools-hub-link {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.8rem;
        font-weight: 700;
        color: #1eb349;
    }
    .tools-hub-card:hover .tools-hub-link svg {
        transform: translateX(3px);
    }
    .tools-hub-link svg {
        transition: transform 0.15s ease;
    }

    @media (max-width: 900px) {
        .tools-hub-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .tools-hub-grid { grid-template-columns: 1fr; }
        .tools-hub-card { padding: 1.15rem; }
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
                <li class="active" aria-current="page"><span>Tools</span></li>
            </ol>
        </nav>
    </div>

    {{-- Hero --}}
    <section class="convert-hero">
        <h1 class="convert-hero-title">Pusat Tools Gratis Event Organizer &amp; Kreator</h1>
        <p class="convert-hero-desc">
            Kumpulan perangkat bantu interaktif gratis langsung di browser Anda—mulai dari hitung anggaran RAB &amp; BEP event, kapasitas dan layout venue 2D, penyusun rundown otomatis, hingga pengolah file kreator.
        </p>
    </section>

    {{-- Section 1: EO & Event Creator Tools --}}
    <section class="tools-hub-section">
        <div class="tools-hub-head">
            <div>
                <h2>Tools Event Organizer &amp; Promotor (BuyleTIX)</h2>
                <p>Semua progres otomatis tersimpan lokal di browser Anda tanpa perlu login dan bebas digunakan untuk persiapan acara.</p>
            </div>
            <span class="eo-badge eo-badge-slate">6 Tools Event</span>
        </div>

        <div class="tools-hub-grid">
            <a href="{{ route('tools.kalkulator_anggaran') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-green">Keuangan &amp; BEP</span>
                </div>
                <h3>Kalkulator Anggaran (RAB)</h3>
                <p>Hitung pos biaya tetap &amp; variabel per peserta, dana cadangan darurat, titik impas (BEP) tiket, serta ekspor CSV/PDF.</p>
                <span class="tools-hub-link">Buka Kalkulator <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>

            <a href="{{ route('tools.kapasitas_venue') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-slate">Ruang &amp; Safety</span>
                </div>
                <h3>Kapasitas Venue</h3>
                <p>Estimasi daya tampung aman standing konser, theater, kelas, banquet, hingga expo lengkap dengan rekomendasi jalur gate QR.</p>
                <span class="tools-hub-link">Hitung Kapasitas <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>

            <a href="{{ route('tools.layout_venue') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-slate">Denah 2D</span>
                </div>
                <h3>Layout Venue 2D</h3>
                <p>Desainer visual panggung, FOH, kursi, booth sponsor, dan gate masuk via sentuhan HP atau mouse lalu ekspor PNG resolusi tinggi.</p>
                <span class="tools-hub-link">Rancang Denah <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>

            <a href="{{ route('tools.rundown') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-green">Auto Jam</span>
                </div>
                <h3>Pembuat Rundown Acara</h3>
                <p>Susun jadwal menit-per-menit dengan jam berantai otomatis, toggle Mode Publik vs Teknis Kru, serta salin teks ke WhatsApp.</p>
                <span class="tools-hub-link">Susun Rundown <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>

            <a href="{{ route('tools.bagan_organisasi') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-slate">Struktur Tim</span>
                </div>
                <h3>Bagan Organisasi Panitia</h3>
                <p>Buat bagan struktur kepanitiaan EO maupun BEM kampus secara visual, hitung kebutuhan total personel, dan cetak bagan PDF.</p>
                <span class="tools-hub-link">Buat Bagan <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>

            <a href="{{ route('tools.jadwal_volunteer') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-green">Deteksi Bentrok</span>
                </div>
                <h3>Jadwal Shift Volunteer</h3>
                <p>Atur jam jaga kru &amp; LO per pos venue lengkap dengan peringatan otomatis jika ada relawan bentrok shift serta export WA/CSV.</p>
                <span class="tools-hub-link">Atur Jadwal Kru <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>
        </div>
    </section>

    {{-- Section 2: Utility & Creator Tools --}}
    <section class="tools-hub-section">
        <div class="tools-hub-head">
            <div>
                <h2>Tools Utilitas File &amp; Kreator Digital</h2>
                <p>Alat bantu harian untuk mengoptimalkan aset poster acara, thumbnail produk, hingga materi promosi media sosial.</p>
            </div>
            <span class="eo-badge eo-badge-slate">Utilitas Web</span>
        </div>

        <div class="tools-hub-grid">
            <a href="{{ route('tools.convert_file') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon utility">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-slate">Gambar &amp; Foto</span>
                </div>
                <h3>Convert File &amp; Kompres Foto</h3>
                <p>Ubah format JPG, PNG, WEBP, AVIF, GIF, BMP, dan SVG langsung di browser dengan pengatur kompresi ukuran file tanpa antrean server.</p>
                <span class="tools-hub-link">Konversi Foto <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>

            @if(Route::has('tools.social_downloader'))
            <a href="{{ route('tools.social_downloader') }}" class="tools-hub-card">
                <div class="tools-hub-card-top">
                    <div class="tools-hub-icon utility">
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    </div>
                    <span class="eo-badge eo-badge-slate">Media Sosial</span>
                </div>
                <h3>Social Media Downloader</h3>
                <p>Simpan materi video atau konten publik untuk arsip dokumentasi promosi dan referensi kreatif acara Anda dengan cepat.</p>
                <span class="tools-hub-link">Buka Downloader <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
            </a>
            @endif
        </div>
    </section>

    @include('tools.partials._eo_tools_cta')

    {{-- FAQ / Info --}}
    <section class="convert-seo-content">
        <div class="convert-faq-section">
            <h2 class="section-title">Pertanyaan Umum Tentang Buyle Tools</h2>
            <div class="faq-accordion-list">
                <details class="faq-item" open>
                    <summary class="faq-question">
                        <span>Apakah seluruh tools ini benar-benar gratis dan datanya aman saat halaman di-refresh?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Ya, seluruh tools di atas 100% gratis tanpa pendaftaran. Khusus enam tools persiapan Event Organizer, data yang Anda masukkan disimpan otomatis pada localStorage browser perangkat Anda sehingga tetap ada saat halaman di-refresh (selama tidak memakai mode samaran/incognito atau menghapus data browser).</div>
                </details>
                <details class="faq-item">
                    <summary class="faq-question">
                        <span>Apakah tools EO ini bisa dipakai melalui smartphone?</span>
                        <svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                    </summary>
                    <div class="faq-answer">Semua halaman dibangun responsif mobile-first dengan navigasi geser, kontrol ukuran sentuh pada Layout Venue 2D, serta tombol salin langsung ke WhatsApp untuk tim lapangan.</div>
                </details>
            </div>
        </div>
    </section>
</div>
@endsection
