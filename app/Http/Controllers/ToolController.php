<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function index()
    {
        $settings = Setting::getAllAsArray();
        $siteName = $settings['site_name'] ?? 'buyle.id';

        $seo = [
            'title'       => 'Tools Gratis Event Organizer & Kreator Digital - ' . $siteName,
            'description' => 'Pusat tools gratis untuk Event Organizer & kreator: Kalkulator RAB & BEP event, kapasitas venue, layout panggung 2D, rundown otomatis, bagan panitia, jadwal volunteer, hingga konversi foto.',
            'keywords'    => 'tools event organizer, kalkulator rab event, kapasitas venue, layout venue, rundown acara, buyle tools',
            'og_image'    => asset('images/tix-og.png'),
            'canonical'   => route('tools.index'),
        ];

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Tools', 'url' => route('tools.index')],
        ];

        return view('tools.index', compact('settings', 'seo', 'breadcrumbs'));
    }

    public function convertFile()
    {
        $settings = Setting::getAllAsArray();
        $siteName = $settings['site_name'] ?? 'buyle.id';

        $seo = [
            'title'       => 'Convert File & Foto Online Gratis - ' . $siteName,
            'description' => 'Ubah format gambar dan foto online gratis, cepat, dan aman. Dukungan format JPG, PNG, WEBP, AVIF, GIF, dan BMP dengan opsi pengaturan kualitas kompresi fleksibel.',
            'keywords'    => 'convert file, convert foto online, ubah format gambar, jpg ke png, png ke webp, kompres foto, resize foto, image converter gratis, buyle tools',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/' . $settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/' . $settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('tools.convert_file'),
        ];

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Tools', 'url' => route('tools.index')],
            ['name' => 'Convert File', 'url' => route('tools.convert_file')],
        ];

        return view('tools.convert_file', compact('settings', 'seo', 'breadcrumbs'));
    }

    public function kalkulatorAnggaran()
    {
        return $this->renderEoTool('tools.eo.kalkulator_anggaran', [
            'route'       => 'tools.kalkulator_anggaran',
            'label'       => 'Kalkulator Anggaran',
            'title'       => 'Kalkulator Anggaran (RAB) & BEP Event Gratis',
            'description' => 'Hitung estimasi anggaran RAB event, pisahkan biaya tetap dan variabel, tentukan titik impas (BEP) tiket, serta ekspor CSV gratis.',
            'keywords'    => 'kalkulator anggaran event, kalkulator rab event, hitung bep tiket, anggaran konser, buyle tools',
        ]);
    }

    public function kapasitasVenue()
    {
        return $this->renderEoTool('tools.eo.kapasitas_venue', [
            'route'       => 'tools.kapasitas_venue',
            'label'       => 'Kapasitas Venue',
            'title'       => 'Kalkulator Kapasitas Venue Event Gratis',
            'description' => 'Hitung kapasitas maksimal penonton standing konser, kursi theater, classroom, banquet, hingga expo lengkap dengan rekomendasi gate check-in.',
            'keywords'    => 'kalkulator kapasitas venue, hitung daya tampung gedung, kapasitas konser standing, luas pameran, buyle tools',
        ]);
    }

    public function layoutVenue()
    {
        return $this->renderEoTool('tools.eo.layout_venue', [
            'route'       => 'tools.layout_venue',
            'label'       => 'Layout Venue',
            'title'       => 'Desainer Layout Venue & Panggung Event 2D Gratis',
            'description' => 'Rancang denah tata letak panggung, FOH, area festival, kursi, booth sponsor, dan gerbang check-in QR lalu unduh PNG resolusi tinggi.',
            'keywords'    => 'layout venue event, denah panggung konser, floor plan event generator, tata letak booth expo, buyle tools',
        ]);
    }

    public function rundown()
    {
        return $this->renderEoTool('tools.eo.rundown', [
            'route'       => 'tools.rundown',
            'label'       => 'Rundown',
            'title'       => 'Pembuat Rundown Acara Event Otomatis Gratis',
            'description' => 'Susun jadwal rundown konser, seminar, dan festival otomatis berbasis durasi menit lengkap dengan Mode Publik vs Teknis serta salin ke WhatsApp.',
            'keywords'    => 'pembuat rundown acara, contoh rundown event, jadwal acara otomatis, show caller event, buyle tools',
        ]);
    }

    public function baganOrganisasi()
    {
        return $this->renderEoTool('tools.eo.bagan_organisasi', [
            'route'       => 'tools.bagan_organisasi',
            'label'       => 'Bagan Organisasi',
            'title'       => 'Pembuat Bagan Organisasi Panitia Event Gratis',
            'description' => 'Buat struktur kepanitiaan EO, konser, atau panitia kampus BEM secara visual lengkap dengan nama PIC dan kebutuhan personel per divisi.',
            'keywords'    => 'bagan organisasi event, struktur panitia acara, struktur eo festival, susunan panitia kampus, buyle tools',
        ]);
    }

    public function jadwalVolunteer()
    {
        return $this->renderEoTool('tools.eo.jadwal_volunteer', [
            'route'       => 'tools.jadwal_volunteer',
            'label'       => 'Jadwal Volunteer',
            'title'       => 'Jadwal Shift & Pembagian Tugas Volunteer Event Gratis',
            'description' => 'Atur pembagian shift relawan, LO, dan tim scan QR di pos venue dengan deteksi bentrok otomatis dan salin jadwal ke WhatsApp.',
            'keywords'    => 'jadwal volunteer event, shift kru acara, pembagian tugas panitia, relawan konser, buyle tools',
        ]);
    }

    /**
     * Render helper bersama untuk halaman Event Organizer Tools agar konsisten dengan gaya /tools/convert-file.
     */
    private function renderEoTool(string $view, array $meta)
    {
        $settings = Setting::getAllAsArray();
        $siteName = $settings['site_name'] ?? 'buyle.id';

        $seo = [
            'title'       => $meta['title'] . ' - ' . $siteName,
            'description' => $meta['description'],
            'keywords'    => $meta['keywords'],
            'og_image'    => asset('images/tix-og.png'),
            'canonical'   => route($meta['route']),
        ];

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Tools', 'url' => route('tools.index')],
            ['name' => $meta['label'], 'url' => route($meta['route'])],
        ];

        return view($view, compact('settings', 'seo', 'breadcrumbs'));
    }

    /**
     * Endpoint Cron Web untuk trigger pembersihan file gambar sementara via URL (misal dari Hostinger / cPanel Cron Job).
     */
    public function cronCleanTempImages(Request $request)
    {
        // Validasi token keamanan opsional jika token disediakan di request
        $expectedKey = substr(md5(config('app.key') . '_buyle_clean'), 0, 16);
        $providedKey = $request->query('key');

        if ($providedKey && !hash_equals($expectedKey, (string) $providedKey)) {
            return response()->json(['success' => false, 'message' => 'Kunci akses cron tidak valid.'], 403);
        }

        $exitCode = \Illuminate\Support\Facades\Artisan::call('tools:clean-temp-images', ['--days' => 14]);
        $output = \Illuminate\Support\Facades\Artisan::output();

        return response()->json([
            'success' => $exitCode === 0,
            'message' => trim($output),
            'cron_key_hint' => $expectedKey,
        ]);
    }
}

