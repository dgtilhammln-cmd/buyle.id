<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class TixController extends Controller
{
    /**
     * Daftar kategori TIX yang dapat diindeks (/tix/{category}).
     */
    public static function getCategoriesMap(): array
    {
        return [
            'musik' => [
                'slug'        => 'musik',
                'label'       => 'Musik',
                'h1'          => 'Tiket Event & Konser Musik di BuyleTIX',
                'title'       => 'Tiket Event Musik & Konser Live | BuyleTIX',
                'description' => 'Beli tiket event musik, gigs, dan konser artis favorit di platform ticketing BuyleTIX. E-Tiket QR instan, metode pembayaran QRIS/VA lengkap, & gratis biaya platform untuk EO.',
                'keywords'    => 'buyletix, buyle tix, tiket musik, event musik, jadwal konser musik, beli tiket konser online, platform ticketing musik',
                'cat_slugs'   => ['tiket-konser-musik'],
                'terms'       => ['musik', 'music', 'konser', 'concert', 'fest', 'gig', 'band', 'dj'],
            ],
            'konser' => [
                'slug'        => 'konser',
                'label'       => 'Konser',
                'h1'          => 'Jadwal & Tiket Konser Musik Resmi | BuyleTIX',
                'title'       => 'Jadwal & Beli Tiket Konser Online | BuyleTIX',
                'description' => 'Temukan jadwal dan beli tiket konser terbaru secara resmi di platform ticketing BuyleTIX. E-Tiket QR anti-duplikasi & check-in cepat kurang dari 1 detik.',
                'keywords'    => 'buyletix, buyle tix, tiket konser, jadwal konser indonesia, platform tiket event, jual tiket konser',
                'cat_slugs'   => ['tiket-konser-musik'],
                'terms'       => ['konser', 'concert', 'live', 'tour', 'musik', 'music'],
            ],
            'pameran' => [
                'slug'        => 'pameran',
                'label'       => 'Pameran',
                'h1'          => 'Tiket Pameran, Expo & Ekshibisi Terbaru | BuyleTIX',
                'title'       => 'Tiket Pameran, Art & Expo | BuyleTIX',
                'description' => 'Jelajahi dan pesan tiket pameran seni, expo bisnis, pameran otomotif, dan ekshibisi di platform ticketing BuyleTIX. Mendukung e-tiket gratis maupun berbayar.',
                'keywords'    => 'buyletix, buyle tix, tiket pameran, expo indonesia, pameran seni, platform ticketing pameran',
                'cat_slugs'   => ['tiket-wisata-rekreasi', 'event-workshop-edukasi'],
                'terms'       => ['pameran', 'expo', 'exhibition', 'art', 'bazar', 'bazaar', 'fair', 'galeri'],
            ],
            'seminar' => [
                'slug'        => 'seminar',
                'label'       => 'Seminar',
                'h1'          => 'Tiket Seminar Nasional, Talkshow & Konferensi | BuyleTIX',
                'title'       => 'Tiket Seminar & Konferensi Bisnis | BuyleTIX',
                'description' => 'Daftar seminar bisnis, teknologi, karier, hingga event seminar gratis secara instan lewat platform ticketing BuyleTIX. Dapatkan E-Tiket QR langsung ke email Anda.',
                'keywords'    => 'buyletix, buyle tix, tiket seminar gratis, seminar online, konferensi, talkshow, platform ticketing seminar',
                'cat_slugs'   => ['event-workshop-edukasi'],
                'terms'       => ['seminar', 'talkshow', 'konferensi', 'conference', 'summit', 'symposium'],
            ],
            'workshop' => [
                'slug'        => 'workshop',
                'label'       => 'Workshop',
                'h1'          => 'Tiket Workshop, Kelas Praktik & Pelatihan | BuyleTIX',
                'title'       => 'Tiket Workshop & Pelatihan | BuyleTIX',
                'description' => 'Ikuti berbagai workshop praktik, bootcamp singkat, dan kelas keahlian bersama praktisi ahli. Booking tiket mudah di platform ticketing BuyleTIX.',
                'keywords'    => 'buyletix, buyle tix, tiket workshop, kelas pelatihan, bootcamp, platform tiket event',
                'cat_slugs'   => ['event-workshop-edukasi'],
                'terms'       => ['workshop', 'bootcamp', 'pelatihan', 'training', 'kelas', 'class'],
            ],
            'webinar' => [
                'slug'        => 'webinar',
                'label'       => 'Webinar',
                'h1'          => 'Tiket Webinar & Event Online Interaktif | BuyleTIX',
                'title'       => 'Tiket Webinar & Seminar Online | BuyleTIX',
                'description' => 'Akses webinar edukasi dan seminar online dari rumah dengan registrasi cepat di platform ticketing BuyleTIX.',
                'keywords'    => 'buyletix, buyle tix, tiket webinar, seminar online, event online gratis, platform ticketing',
                'cat_slugs'   => ['event-workshop-edukasi', 'booking-jasa-layanan-online'],
                'terms'       => ['webinar', 'online', 'zoom', 'streaming', 'virtual'],
                'event_type'  => 'online',
            ],
            'festival' => [
                'slug'        => 'festival',
                'label'       => 'Festival',
                'h1'          => 'Tiket Festival Musik, Budaya & Kuliner | BuyleTIX',
                'title'       => 'Tiket Festival Musik & Kreatif | BuyleTIX',
                'description' => 'Dapatkan tiket festival musik, festival kreatif, dan acara budaya di seluruh Indonesia lewat platform ticketing BuyleTIX.',
                'keywords'    => 'buyletix, buyle tix, tiket festival, festival musik, festival kreatif, platform tiket event',
                'cat_slugs'   => ['tiket-konser-musik', 'tiket-wisata-rekreasi'],
                'terms'       => ['festival', 'fest', 'carnival', 'karnaval', 'fair'],
            ],
            'olahraga' => [
                'slug'        => 'olahraga',
                'label'       => 'Olahraga',
                'h1'          => 'Tiket Event Olahraga, Fun Run & Turnamen | BuyleTIX',
                'title'       => 'Tiket Event Olahraga & Fun Run | BuyleTIX',
                'description' => 'Daftar fun run, marathon, pertandingan olahraga, dan turnamen e-sport lewat platform ticketing BuyleTIX.',
                'keywords'    => 'buyletix, buyle tix, tiket event olahraga, tiket fun run, marathon, esport, platform ticketing',
                'cat_slugs'   => ['olahraga-hobi-komunitas'],
                'terms'       => ['olahraga', 'sport', 'run', 'lari', 'marathon', 'turnamen', 'esport', 'basket', 'futsal'],
            ],
            'wisata' => [
                'slug'        => 'wisata',
                'label'       => 'Wisata',
                'h1'          => 'Tiket Wisata, Wahana & Taman Rekreasi | BuyleTIX',
                'title'       => 'Tiket Wisata, Atraksi & Rekreasi | BuyleTIX',
                'description' => 'Pesan tiket masuk destinasi wisata, taman bermain, dan atraksi rekreasi favorit dengan E-Tiket QR tanpa antre di loket via BuyleTIX.',
                'keywords'    => 'buyletix, buyle tix, tiket wisata, tiket wahana, rekreasi, platform ticketing wisata',
                'cat_slugs'   => ['tiket-wisata-rekreasi'],
                'terms'       => ['wisata', 'rekreasi', 'wahana', 'taman', 'museum', 'theme park'],
            ],
            'komunitas' => [
                'slug'        => 'komunitas',
                'label'       => 'Komunitas',
                'h1'          => 'Event Komunitas, Gathering & Networking | BuyleTIX',
                'title'       => 'Tiket Event Komunitas & Gathering | BuyleTIX',
                'description' => 'Temukan acara meetup, gathering komunitas, dan networking creator di platform ticketing BuyleTIX.',
                'keywords'    => 'buyletix, buyle tix, event komunitas, gathering, meetup, platform tiket event',
                'cat_slugs'   => ['olahraga-hobi-komunitas'],
                'terms'       => ['komunitas', 'community', 'meetup', 'gathering', 'networking'],
            ],
            'gratis' => [
                'slug'        => 'gratis',
                'label'       => 'Event Gratis',
                'h1'          => 'Daftar Event Konser & Seminar Gratis | BuyleTIX',
                'title'       => 'Tiket Event & Seminar Gratis (Rp 0) | BuyleTIX',
                'description' => 'Klaim E-Tiket QR gratis (Rp 0) untuk berbagai event konser komunitas, pameran, dan seminar gratis di platform ticketing BuyleTIX.',
                'keywords'    => 'buyletix, buyle tix, event konser seminar gratis, tiket seminar gratis, event gratis, platform ticketing',
                'cat_slugs'   => [],
                'terms'       => [],
                'free_only'   => true,
            ],
        ];
    }

    /**
     * Normalisasi URL eksternal partner (perbaiki format salah seperti instagram.com/@username).
     */
    public static function normalizePartnerUrl(?string $url): ?string
    {
        $clean = trim((string) $url);
        if ($clean === '' || $clean === '#') {
            return null;
        }
        $clean = preg_replace('#(instagram\.com)/@+#i', '$1/', $clean);
        return $clean;
    }

    /**
     * Petakan slug ProductCategory / ProductSubCategory DB (dari produk create/edit & home head kategori)
     * langsung ke URL BuyleTIX yang sinkron (/tix atau /tix/{category}).
     */
    public static function resolveTixCategoryUrlFromSlug(?string $slug): ?string
    {
        if (!$slug) return null;
        $map = [
            // 5 Head Categories dari DB (ProductCategory)
            'tiket-konser-musik'         => 'musik',
            'event-workshop-edukasi'     => 'seminar',
            'tiket-wisata-rekreasi'      => 'wisata',
            'olahraga-hobi-komunitas'    => 'olahraga',
            'booking-jasa-layanan-online'=> '',

            // 15 SubCategories dari DB (ProductSubCategory)
            'konser-musik-live'          => 'konser',
            'festival-expo'              => 'festival',
            'pertunjukan-seni'           => 'pameran',
            'webinar-zoom-live'          => 'webinar',
            'workshop-bootcamp'          => 'workshop',
            'seminar-konferensi'         => 'seminar',
            'tempat-wisata-wahana'       => 'wisata',
            'tur-open-trip'              => 'wisata',
            'aktivitas-outdoor'          => 'wisata',
            'lari-maraton-fun-run'       => 'olahraga',
            'turnamen-esports'           => 'olahraga',
            'meetup-gathering'           => 'komunitas',
            'reservasi-sesi-1on1'        => 'workshop',
            'sewa-lapangan-studio'       => 'olahraga',
            'voucher-egift-card'         => '',
        ];

        $clean = strtolower(trim($slug));
        if (!array_key_exists($clean, $map)) {
            return null;
        }
        $target = $map[$clean];
        return $target === ''
            ? route('tix.index')
            : route('tix.category', ['category' => $target]);
    }

    /**
     * Display the dedicated Ticketing Marketplace (BuyleTIX).
     */
    public function index(Request $request)
    {
        return $this->renderListing($request, null);
    }

    /**
     * Display indexable Category Hub page: /tix/{category}
     */
    public function category(Request $request, string $category)
    {
        $categories = self::getCategoriesMap();
        if (!isset($categories[$category])) {
            abort(404);
        }
        return $this->renderListing($request, $categories[$category]);
    }

    protected function renderListing(Request $request, ?array $activeCategory = null)
    {
        $settings = Setting::getAllAsArray();
        $siteName = $settings['site_name'] ?? 'buyle.id';

        $search = trim((string) $request->query('q', ''));
        $type   = $request->query('type'); // 'offline', 'online', or null
        $page   = max(1, (int) $request->query('page', 1));
        $today  = Carbon::now()->startOfDay();

        // Base Query for Ticketing Products
        $baseQuery = Product::where(function ($q) {
                $q->where('product_type', 'ticket')
                  ->orWhereNotNull('event_date');
            })
            ->where('is_active', true)
            ->with(['seller.creatorProfile', 'category', 'subCategory']);

        // Category Filter (untuk /tix/{category} — dukung ProductCategory & ProductSubCategory dari form produk)
        $subSlugMap = [
            'musik'     => ['konser-musik-live', 'festival-expo', 'pertunjukan-seni'],
            'konser'    => ['konser-musik-live'],
            'festival'  => ['festival-expo'],
            'pameran'   => ['pertunjukan-seni', 'festival-expo'],
            'seminar'   => ['seminar-konferensi', 'webinar-zoom-live', 'workshop-bootcamp'],
            'webinar'   => ['webinar-zoom-live'],
            'workshop'  => ['workshop-bootcamp', 'reservasi-sesi-1on1'],
            'wisata'    => ['tempat-wisata-wahana', 'tur-open-trip', 'aktivitas-outdoor'],
            'olahraga'  => ['lari-maraton-fun-run', 'turnamen-esports', 'sewa-lapangan-studio'],
            'komunitas' => ['meetup-gathering'],
        ];

        if ($activeCategory) {
            $activeCatSlug = $activeCategory['slug'];
            $matchingSubSlugs = $subSlugMap[$activeCatSlug] ?? [];
            $baseQuery->where(function ($q) use ($activeCategory, $matchingSubSlugs) {
                if (!empty($activeCategory['free_only'])) {
                    $q->where(function ($fq) {
                        $fq->where('price', '<=', 0)
                           ->orWhere(function ($sq) {
                               $sq->whereNotNull('sale_price')->where('sale_price', '<=', 0);
                           });
                    });
                    return;
                }
                if (!empty($activeCategory['event_type'])) {
                    $q->orWhere('event_type', $activeCategory['event_type']);
                }
                if (!empty($activeCategory['cat_slugs'])) {
                    $q->orWhereHas('category', function ($cq) use ($activeCategory) {
                        $cq->whereIn('slug', $activeCategory['cat_slugs']);
                    });
                }
                if (!empty($matchingSubSlugs)) {
                    $q->orWhereHas('subCategory', function ($sq) use ($matchingSubSlugs) {
                        $sq->whereIn('slug', $matchingSubSlugs);
                    });
                }
                foreach (($activeCategory['terms'] ?? []) as $term) {
                    $q->orWhere('name', 'like', "%{$term}%")
                      ->orWhere('short_desc', 'like', "%{$term}%")
                      ->orWhere('description', 'like', "%{$term}%");
                }
            });
        }

        // Search Filter
        if ($search !== '') {
            $baseQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('event_location', 'like', "%{$search}%")
                  ->orWhere('short_desc', 'like', "%{$search}%")
                  ->orWhereHas('seller', function ($sq) use ($search) {
                      $sq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Type Filter (Offline / Online)
        if ($type && in_array($type, ['offline', 'online'])) {
            $baseQuery->where('event_type', $type);
        }

        // AJAX Infinite Scroll / Filter Request
        if ($request->ajax()) {
            $perPage = 8;
            $paginated = (clone $baseQuery)
                ->where(function ($q) use ($today) {
                    $q->whereNull('event_date')
                      ->orWhere('event_date', '>=', $today);
                })
                ->orderByRaw('CASE WHEN event_date IS NULL THEN 1 ELSE 0 END, event_date ASC')
                ->paginate($perPage, ['*'], 'page', $page);

            $html = view('tix.partials.event_cards', ['events' => $paginated->items()])->render();

            return response()->json([
                'html'         => $html,
                'has_more'     => $paginated->hasMorePages(),
                'current_page' => $paginated->currentPage(),
                'last_page'    => $paginated->lastPage(),
                'total'        => $paginated->total(),
            ]);
        }

        $perPage = 8;
        $upcomingPaginator = (clone $baseQuery)
            ->where(function ($q) use ($today) {
                $q->whereNull('event_date')
                  ->orWhere('event_date', '>=', $today);
            })
            ->orderByRaw('CASE WHEN event_date IS NULL THEN 1 ELSE 0 END, event_date ASC')
            ->paginate($perPage, ['*'], 'page', $page);

        $upcomingEvents  = $upcomingPaginator->items();
        $hasMoreUpcoming = $upcomingPaginator->hasMorePages();

        $pastEvents = (clone $baseQuery)
            ->whereNotNull('event_date')
            ->where('event_date', '<', $today)
            ->orderBy('event_date', 'desc')
            ->limit(12)
            ->get();

        // Carousel Banners
        $banners = $this->buildBanners();

        $categories = self::getCategoriesMap();

        $baseCanonical = $activeCategory
            ? route('tix.category', ['category' => $activeCategory['slug']])
            : route('tix.index');

        $canonical = ($page > 1 && $search === '' && !$type)
            ? $baseCanonical . '?page=' . $page
            : $baseCanonical;

        $pageSuffix = $page > 1 ? ' - Halaman ' . $page : '';

        if ($activeCategory) {
            $seoTitle = $activeCategory['title'] . ($page > 1 ? ' - Hal ' . $page : '');
            $seoDesc  = $activeCategory['description'];
            $seoKeys  = $activeCategory['keywords'];
            $pageH1   = $activeCategory['h1'];
            $pageSub  = $activeCategory['description'];
        } else {
            $seoTitle = $page > 1
                ? 'BuyleTIX - Tiket Event, Konser & Seminar | Hal ' . $page
                : 'BuyleTIX - Beli Tiket Event, Konser & Seminar Online';
            $seoDesc  = 'BuyleTIX (Buyle TIX) adalah platform ticketing dan beli tiket event konser, musik, pameran, hingga seminar gratis secara online dengan E-Tiket QR instan & 0% potongan untuk EO.';
            $seoKeys  = 'buyletix, buyle tix, platform ticketing, platform tiket event, tiket konser, event konser seminar gratis, tiket musik, tiket pameran, e-tiket qr, beli tiket online';
            $pageH1   = 'BuyleTIX - Platform Ticketing & Tiket Event Konser, Pameran, Seminar';
            $pageSub  = 'Temukan dan beli tiket event konser musik, pameran, workshop, maupun seminar gratis dengan E-Tiket QR instan. Punya acara sendiri? Kelola penjualan tiket EO 0% potongan di BuyleTIX.';
        }

        $seo = [
            'title'       => $seoTitle,
            'description' => $seoDesc,
            'keywords'    => $seoKeys,
            'og_image'    => asset('images/tix-og.png'),
            'canonical'   => $canonical,
            'robots'      => ($search !== '' || $type) ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        ];

        // BreadcrumbList
        $breadcrumbs = [
            ['name' => 'Beranda',   'url' => route('home')],
            ['name' => 'BuyleTIX',  'url' => route('tix.index')],
        ];
        if ($activeCategory) {
            $breadcrumbs[] = ['name' => $activeCategory['label'], 'url' => $baseCanonical];
        }

        // Single Source of Truth untuk FAQ Tampil + FAQPage Schema (100% cocok antara DOM & JSON-LD!)
        $faqItems = [
            [
                'q'     => 'Bagaimana cara membeli tiket di BuyleTIX?',
                'badge' => 'Pembelian',
                'a'     => '<ol style="margin:0; padding-left:1.25rem; display:flex; flex-direction:column; gap:0.45rem;"><li>Pilih event yang Anda inginkan di <strong>buyle.id/tix</strong> atau melalui halaman kategori event.</li><li>Pilih kategori tiket dan tentukan jumlah tiket yang ingin dibeli.</li><li>Klik <strong>Beli Sekarang</strong> lalu lengkapi data pemegang tiket (Nama lengkap &amp; nomor identitas resmi).</li><li>Pilih metode pembayaran (QRIS instan, Virtual Account, atau Transfer Bank).</li><li>E-tiket resmi ber-QR Code akan langsung dikirimkan ke email Anda dan tersimpan otomatis di menu <strong>Tiket Saya</strong>.</li></ol>',
                'plain' => 'Pilih event di buyle.id/tix atau halaman kategori event, pilih kategori dan jumlah tiket, klik Beli Sekarang, lengkapi data pemegang tiket, lalu bayar via QRIS, Virtual Account, atau Transfer Bank. E-tiket ber-QR Code otomatis terkirim ke email dan tersimpan di menu Tiket Saya.',
            ],
            [
                'q'     => 'Bagaimana mekanisme masuk (check-in) di hari H acara?',
                'badge' => 'Hari H Acara',
                'a'     => '<p style="margin:0 0 0.5rem;">Tunjukkan <strong>Barcode / QR Code E-Tiket</strong> dari layar smartphone Anda kepada panitia di pintu masuk (gate). Panitia akan memindai menggunakan <strong>Buyle Gate Scanner</strong> resmi dengan validasi kurang dari 1 detik per tiket. Siapkan identitas asli bila diminta panitia.</p>',
                'plain' => 'Tunjukkan Barcode / QR Code E-Tiket dari layar smartphone kepada panitia di gate masuk. Panitia memindai memakai Buyle Gate Scanner dalam waktu kurang dari 1 detik per tiket.',
            ],
            [
                'q'     => 'Bagaimana cara Event Organizer (EO) berjualan tiket event atau seminar gratis di BuyleTIX?',
                'badge' => 'Untuk EO',
                'a'     => '<p style="margin:0;">Daftarkan akun kreator di halaman <a href="' . route('tix.info') . '" style="color:#15803d;font-weight:700;">Platform Ticketing EO (buyle.id/tix/info)</a>, buat event konser, pameran, workshop, maupun seminar gratis (Rp 0), atur kuota kategori tiket dan form registrasi peserta, lalu aktifkan Gate Scanner langsung dari browser HP panitia dengan biaya platform mulai 0%.</p>',
                'plain' => 'EO dapat mendaftar melalui halaman Platform Ticketing BuyleTIX (buyle.id/tix/info), membuat event konser, pameran, workshop, atau seminar gratis (Rp 0), mengatur kuota dan tier tiket, serta memakai Gate Scanner check-in langsung dari browser tanpa aplikasi tambahan.',
            ],
            [
                'q'     => 'Bagaimana kebijakan pembatalan dan pengembalian dana (refund)?',
                'badge' => 'Kebijakan',
                'a'     => '<p style="margin:0;">Seluruh tiket yang telah berhasil dibeli dan dibayar bersifat <strong>non-refundable</strong> (tidak dapat dibatalkan atau diuangkan kembali), kecuali acara resmi dibatalkan oleh Event Organizer penyelenggara. Pastikan jadwal, kategori, dan data identitas sudah benar sebelum melakukan pembayaran.</p>',
                'plain' => 'Seluruh tiket yang sudah dibayar bersifat non-refundable, kecuali acara dibatalkan secara resmi oleh Event Organizer. Pastikan jadwal dan data identitas sudah benar sebelum membayar.',
            ],
            [
                'q'     => 'Apakah e-tiket perlu ditukarkan menjadi tiket fisik atau gelang (wristband)?',
                'badge' => 'Penukaran Tiket',
                'a'     => '<p style="margin:0;">Untuk sebagian besar event di BuyleTIX, check-in sudah 100% digital via scan QR Code sehingga tidak perlu tukar tiket fisik. Jika EO mewajibkan penukaran gelang wristband, jadwal dan lokasi penukaran dicantumkan pada halaman deskripsi event.</p>',
                'plain' => 'Sebagian besar event di BuyleTIX menggunakan check-in digital scan QR Code tanpa perlu tukar tiket fisik. Jika EO mewajibkan penukaran gelang wristband, informasinya tercantum di deskripsi event.',
            ],
            [
                'q'     => 'Apakah BuyleTIX menyediakan pengadaan tiket gelang (wristband) untuk EO?',
                'badge' => 'Layanan EO',
                'a'     => '<p style="margin:0;">Ya, BuyleTIX menyediakan pengadaan gelang tiket event (bahan kain woven, Tyvek anti-air, dan vinyl tahan sobek) dengan dukungan barcode unik, QR code, atau RFID yang langsung terintegrasi dengan Gate Scanner BuyleTIX.</p>',
                'plain' => 'Ya, BuyleTIX menyediakan layanan pengadaan tiket gelang (woven, Tyvek anti-air, vinyl) dengan custom barcode, QR code, atau RFID terintegrasi Gate Scanner.',
            ],
            [
                'q'     => 'Apa saja metode pembayaran yang didukung di BuyleTIX?',
                'badge' => 'Pembayaran',
                'a'     => '<p style="margin:0;">BuyleTIX mendukung <strong>QRIS Realtime</strong> (semua Mobile Banking &amp; e-wallet GoPay, OVO, DANA, ShopeePay, LinkAja), <strong>Virtual Account</strong> (otomatis terverifikasi tanpa upload bukti), dan kartu/transfer bank dengan sistem pembayaran terenkripsi.</p>',
                'plain' => 'BuyleTIX mendukung QRIS Realtime (semua bank & e-wallet), Virtual Account otomatis 24 jam, dan Transfer Bank terenkripsi.',
            ],
            [
                'q'     => 'Bagaimana jika email e-tiket belum diterima setelah pembayaran?',
                'badge' => 'Bantuan',
                'a'     => '<p style="margin:0;">Periksa folder <strong>Spam / Junk / Promotions</strong> di email Anda, atau masuk ke akun Buyle.id dan buka menu <strong>Tiket Saya</strong> untuk mengunduh e-tiket PDF serta melihat QR code kapan saja.</p>',
                'plain' => 'Periksa folder Spam/Promotions di email Anda, atau login ke Buyle.id dan buka menu Tiket Saya untuk mengunduh PDF e-tiket dan QR code kapan saja.',
            ],
        ];

        // ItemList + nested Event markup untuk event yang punya event_date
        $itemListElements = [];
        foreach ($upcomingEvents as $idx => $event) {
            $eventUrl = route('tix.show', ['slug' => $event->slug]);
            $itemImg  = $event->image ? asset('storage/' . ltrim($event->image, '/')) : asset('images/buyle-og.png');
            $pos      = (($page - 1) * $perPage) + $idx + 1;

            $listEntry = [
                '@type'    => 'ListItem',
                'position' => $pos,
                'url'      => $eventUrl,
                'name'     => $event->name,
            ];

            $rawDate = $event->event_date ?: ($event->data_json['event_date'] ?? null);
            if (!empty($rawDate)) {
                try {
                    $evTime = trim((string)($event->event_time ?: ($event->data_json['event_time'] ?? '00:00')));
                    $startPart = preg_split('/\s*[-–]\s*/', $evTime)[0] ?: '00:00';
                    $startIso = Carbon::parse($rawDate . ' ' . $startPart, 'Asia/Jakarta')->format('Y-m-d\TH:i:sP');
                    $evPrice  = ($event->sale_price > 0 && $event->sale_price < $event->price) ? (float) $event->sale_price : (float) $event->effective_price;
                    $isOnline = ($event->event_type === 'online');
                    $evLoc    = $event->event_location ?: ($event->location ?: ($isOnline ? 'Online' : 'Indonesia'));

                    $listEntry['item'] = [
                        '@type'               => 'Event',
                        'name'                => $event->name,
                        'url'                 => $eventUrl,
                        'image'               => [$itemImg],
                        'startDate'           => $startIso,
                        'eventStatus'         => 'https://schema.org/EventScheduled',
                        'eventAttendanceMode' => $isOnline ? 'https://schema.org/OnlineEventAttendanceMode' : 'https://schema.org/OfflineEventAttendanceMode',
                        'location'            => $isOnline
                            ? ['@type' => 'VirtualLocation', 'url' => $eventUrl]
                            : ['@type' => 'Place', 'name' => $evLoc, 'address' => ['@type' => 'PostalAddress', 'addressLocality' => $evLoc, 'addressCountry' => 'ID']],
                        'offers'              => [
                            '@type'         => 'Offer',
                            'price'         => number_format(max(0, $evPrice), 0, '', ''),
                            'priceCurrency' => 'IDR',
                            'availability'  => 'https://schema.org/InStock',
                            'url'           => $eventUrl,
                        ],
                    ];
                } catch (\Throwable $e) {
                    // Keep ListItem minimal if date parsing fails
                }
            }

            $itemListElements[] = $listEntry;
        }

        $appUrl = rtrim(config('app.url'), '/');

        // @graph: SATU FAQPage (sama persis dengan DOM) + ItemList/Event (tanpa duplikasi WebSite/Organization)
        $schemaGraph = [
            [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                '@id'        => $baseCanonical . '#faqpage',
                'url'        => $baseCanonical,
                'mainEntity' => array_map(fn($item) => [
                    '@type'          => 'Question',
                    'name'           => $item['q'],
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['plain']],
                ], $faqItems),
            ],
        ];

        if (!empty($itemListElements)) {
            $schemaGraph[] = [
                '@context'        => 'https://schema.org',
                '@type'           => 'ItemList',
                '@id'             => $baseCanonical . '#eventlist',
                'name'            => $activeCategory ? $activeCategory['h1'] : 'Daftar Event & Konser - BuyleTIX',
                'url'             => $canonical,
                'numberOfItems'   => count($itemListElements),
                'itemListElement' => $itemListElements,
            ];
        }

        $schema = json_encode($schemaGraph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // Data Kalender Event untuk Pop-up Kalender
        $calendarEvents = Product::where(function ($q) {
                $q->where('product_type', 'ticket')
                  ->orWhereNotNull('event_date');
            })
            ->where('is_active', true)
            ->get()
            ->filter(function ($p) {
                return !empty($p->event_date) || !empty($p->data_json['event_date']);
            })
            ->map(function ($p) {
                $rawDate = $p->event_date ?: ($p->data_json['event_date'] ?? null);
                $carbonDate = Carbon::parse($rawDate);
                $img = !empty($p->featured_image) ? asset('storage/' . $p->featured_image) : (!empty($p->og_image) ? asset('storage/' . $p->og_image) : ($p->image ? asset('storage/' . $p->image) : asset('assets/images/default-ticket.webp')));
                $loc = $p->event_location ?: ($p->location ?: ($p->data_json['event_location'] ?? ($p->event_type === 'online' ? 'Online / Webinar' : 'Indonesia')));
                $time = $p->event_time ?: ($p->data_json['event_time'] ?? null);
                $price = $p->sale_price > 0 && $p->sale_price < $p->price ? $p->sale_price : $p->effective_price;
                $priceFmt = $price > 0 ? 'Rp' . number_format($price, 0, ',', '.') : 'GRATIS';

                return [
                    'id'             => $p->id,
                    'title'          => $p->name,
                    'slug'           => $p->slug,
                    'url'            => route('tix.show', $p->slug),
                    'date_str'       => $carbonDate->format('Y-m-d'),
                    'date_formatted' => $carbonDate->locale('id')->isoFormat('D MMMM Y'),
                    'time_formatted' => $time ? $time : null,
                    'location'       => $loc,
                    'price'          => $priceFmt,
                    'image'          => $img,
                ];
            })
            ->sortBy('date_str')
            ->values();

        // Official EO / Instansi Partners (HeroSlide position='eo_partner' maks 10, fallback EO aktif)
        $eoPartnerSlides = HeroSlide::where('position', 'eo_partner')
            ->where('is_active', true)
            ->ordered()
            ->limit(10)
            ->get();

        if ($eoPartnerSlides->isNotEmpty()) {
            $eoPartners = $eoPartnerSlides->map(fn($s) => [
                'name'     => $s->title,
                'logo'     => $s->image ? asset('storage/' . ltrim($s->image, '/')) : null,
                'url'      => self::normalizePartnerUrl($s->button_url) ?: route('tix.info'),
                'verified' => true,
            ])->values()->toArray();
        } else {
            $eoPartners = \App\Models\CreatorProfile::whereNotNull('store_slug')
                ->whereHas('user.products', function ($q) {
                    $q->where('is_active', true)
                      ->where(function ($tq) {
                          $tq->where('product_type', 'ticket')
                             ->orWhereNotNull('event_date');
                      });
                })
                ->with('user')
                ->orderByDesc('is_verified')
                ->limit(10)
                ->get()
                ->map(function ($cp) {
                    $av = $cp->user?->avatar ?: ($cp->avatar ?: ($cp->pos_logo ?: null));
                    return [
                        'name'     => $cp->display_name ?: ($cp->store_name ?: ($cp->user?->name ?: 'Event Organizer')),
                        'logo'     => $av ? asset('storage/' . ltrim($av, '/')) : null,
                        'url'      => url('/' . ltrim($cp->store_slug, '/')),
                        'verified' => (bool) $cp->is_verified,
                    ];
                })->values()->toArray();
        }

        return view('tix.index', compact(
            'upcomingEvents',
            'upcomingPaginator',
            'hasMoreUpcoming',
            'pastEvents',
            'banners',
            'settings',
            'seo',
            'search',
            'type',
            'schema',
            'breadcrumbs',
            'calendarEvents',
            'categories',
            'activeCategory',
            'pageH1',
            'pageSub',
            'faqItems',
            'eoPartners'
        ));
    }

    /**
     * Build landscape banners (1920 x 600) for the top carousel.
     * Dedicated pure image banners seeded for Buyle TIX (position = 'tix').
     * Displays clean uploaded image or a modern placeholder (no text crop).
     *
     * @return array
     */
    protected function buildBanners(): array
    {
        $banners = [];

        // Fetch custom banners configured by Admin specifically for Buyle TIX (position = 'tix')
        $adminSlides = HeroSlide::where('position', 'tix')
            ->where('is_active', true)
            ->ordered()
            ->get();

        // If none exist yet, automatically trigger seeder
        if ($adminSlides->isEmpty()) {
            try {
                \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'TixHeroSlideSeeder', '--force' => true]);
                $adminSlides = HeroSlide::where('position', 'tix')
                    ->where('is_active', true)
                    ->ordered()
                    ->get();
            } catch (\Exception $e) {
                // Ignore seeder exception if any
            }
        }

        foreach ($adminSlides as $slide) {
            $banners[] = [
                'id'          => $slide->id,
                'title'       => $slide->title ?: 'Banner Buyle TIX',
                'description' => $slide->description,
                'image'       => $slide->image ? asset('storage/' . $slide->image) : null,
                'url'         => $slide->button_url ?: '#event-terdekat',
            ];
        }

        return $banners;
    }
}

