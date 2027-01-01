<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminAnalyticsController;
use App\Http\Controllers\Admin\AdminSettingsController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminGalleryController;
use App\Http\Controllers\Admin\AdminArticleController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminClientController;
use App\Http\Controllers\Admin\AdminWaController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminLeadController;
use App\Http\Controllers\Admin\AdminHeroSlideController;
use App\Http\Controllers\Admin\AdminUspController;
use App\Http\Controllers\Admin\AdminCategoryItemController;
use App\Http\Controllers\Admin\AdminProductCategoryController;
use App\Http\Controllers\Admin\AdminCourierController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminApiKeyController;
use App\Http\Controllers\Admin\AdminMcpController;
use App\Http\Controllers\Admin\AdminPromoSectionController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\McpOAuthController;
use App\Http\Controllers\McpServerController;

/*
|--------------------------------------------------------------------------
| Public Routes - buyle.id (Bahasa Indonesia, tanpa prefix locale)
|--------------------------------------------------------------------------
*/

// Region API proxy (avoids CORS and external dependency issues)
Route::prefix('api/region')->group(function() {
    Route::get('/provinces', function() {
        $data = \Illuminate\Support\Facades\Http::timeout(10)->get('https://kanglerian.github.io/api-wilayah-indonesia/api/provinces.json');
        return response()->json($data->json(), 200, ['Access-Control-Allow-Origin' => '*']);
    });
    Route::get('/regencies/{id}', function($id) {
        $data = \Illuminate\Support\Facades\Http::timeout(10)->get("https://kanglerian.github.io/api-wilayah-indonesia/api/regencies/{$id}.json");
        return response()->json($data->json(), 200, ['Access-Control-Allow-Origin' => '*']);
    });
    Route::get('/districts/{id}', function($id) {
        $data = \Illuminate\Support\Facades\Http::timeout(10)->get("https://kanglerian.github.io/api-wilayah-indonesia/api/districts/{$id}.json");
        return response()->json($data->json(), 200, ['Access-Control-Allow-Origin' => '*']);
    });
});

Route::get('/qr-code', [\App\Http\Controllers\QrCodeController::class, 'generate'])->name('qr.code');

// Gate Scanner Khusus Panitia / Kru Lapangan (Tanpa Login, Diotorisasi via Secret Key Per Event)
Route::get('/gate-scanner/{key}', [\App\Http\Controllers\TicketScannerController::class, 'gateIndex'])->name('gate.scanner');
Route::post('/gate-scanner/{key}/verify', [\App\Http\Controllers\TicketScannerController::class, 'gateVerify'])->name('gate.scanner.verify');
Route::post('/gate-scanner/{key}/auth-pin', [\App\Http\Controllers\TicketScannerController::class, 'gateAuthPin'])->name('gate.scanner.auth-pin');
// Gate Staff: public endpoints (login panitia dengan PIN)
Route::get('/gate-scanner/{key}/staff-list', [\App\Http\Controllers\GateStaffController::class, 'publicList'])->name('gate.scanner.staff-list');
Route::post('/gate-scanner/{key}/staff-auth', [\App\Http\Controllers\GateStaffController::class, 'auth'])->name('gate.scanner.staff-auth');
Route::post('/gate-scanner/{key}/staff-logout', [\App\Http\Controllers\GateStaffController::class, 'logout'])->name('gate.scanner.staff-logout');

Route::post('/lead/store', [\App\Http\Controllers\LeadController::class, 'store'])->name('lead.store');

// Akses Langsung Unduh E-Ticket PDF (via Email Link / Signed URL / Token)
Route::get('/tiket/{order}/unduh-pdf', [AccountController::class, 'downloadTicketReceiptPublic'])->name('orders.ticket.download.public');

Route::middleware(['track.pageview'])->group(function () {
    // Legacy redirects for cached locale routes
    Route::get('/en', function () { return redirect('/', 301); });
    Route::get('/app', fn() => redirect()->route('creator.app.index'))->middleware('auth');

    Route::get('/',               [HomeController::class,    'index'])->name('home');
    Route::get('/c/{slug}/{groupSlug?}', [\App\Http\Controllers\CreatorStoreController::class, 'show'])->name('store.show');
    Route::get('/toko/{slug}', fn($slug) => redirect()->route('store.show', $slug, 301))->name('store.show.legacy');

    // POS Public Storefront (Self-Order)
    Route::get('/s/{slug}', [\App\Http\Controllers\StorefrontController::class, 'show'])->name('storefront.show');
    Route::post('/s/{slug}/order', [\App\Http\Controllers\StorefrontController::class, 'placeOrder'])->name('storefront.order');
    Route::get('/s/{slug}/status/{id}', [\App\Http\Controllers\StorefrontController::class, 'status'])->name('storefront.status');
    Route::get('/s/{slug}/order/{id}/check-status', [\App\Http\Controllers\StorefrontController::class, 'checkOrderStatus'])->name('storefront.check-status');
    Route::post('/s/{slug}/order/{id}/switch-payment', [\App\Http\Controllers\StorefrontController::class, 'switchPaymentMethod'])->name('storefront.switch-payment');
    Route::get('/tentang-kami',   [AboutController::class,  'index'])->name('about');
    Route::get('/tools', [\App\Http\Controllers\ToolController::class, 'index'])->name('tools.index');
    Route::get('/tools/convert-file', [\App\Http\Controllers\ToolController::class, 'convertFile'])->name('tools.convert_file');
    Route::get('/tools/kalkulator-anggaran', [\App\Http\Controllers\ToolController::class, 'kalkulatorAnggaran'])->name('tools.kalkulator_anggaran');
    Route::get('/tools/kapasitas-venue', [\App\Http\Controllers\ToolController::class, 'kapasitasVenue'])->name('tools.kapasitas_venue');
    Route::get('/tools/layout-venue', [\App\Http\Controllers\ToolController::class, 'layoutVenue'])->name('tools.layout_venue');
    Route::get('/tools/rundown', [\App\Http\Controllers\ToolController::class, 'rundown'])->name('tools.rundown');
    Route::get('/tools/bagan-organisasi', [\App\Http\Controllers\ToolController::class, 'baganOrganisasi'])->name('tools.bagan_organisasi');
    Route::get('/tools/jadwal-volunteer', [\App\Http\Controllers\ToolController::class, 'jadwalVolunteer'])->name('tools.jadwal_volunteer');
    Route::get('/tools/social-downloader', [\App\Http\Controllers\SocialDownloaderController::class, 'index'])->name('tools.social_downloader');
    Route::post('/tools/social-downloader/fetch', [\App\Http\Controllers\SocialDownloaderController::class, 'fetchMedia'])
        ->middleware('throttle:30,1')
        ->name('tools.social_downloader.fetch');
    Route::get('/tools/social-downloader/download', [\App\Http\Controllers\SocialDownloaderController::class, 'downloadStream'])
        ->middleware('throttle:60,1')
        ->name('tools.social_downloader.stream');
    Route::get('/cron/clean-temp-images', [\App\Http\Controllers\ToolController::class, 'cronCleanTempImages'])->name('cron.clean_temp_images');
    Route::get('/tix',            [\App\Http\Controllers\TixController::class, 'index'])->name('tix.index');
    Route::get('/tix/info',       [\App\Http\Controllers\TicketingController::class, 'index'])->name('tix.info');
    Route::get('/tix/auth',       [\App\Http\Controllers\TicketingAuthController::class, 'show'])->middleware('throttle:30,1')->name('tix.auth');
    Route::get('/tix/{category}', [\App\Http\Controllers\TixController::class, 'category'])
        ->where('category', 'musik|konser|pameran|seminar|workshop|olahraga|wisata|festival|komunitas|webinar|gratis')
        ->name('tix.category');
    Route::get('/tix/{slug}',     [ServiceController::class, 'show'])->name('tix.show');
    Route::get('/ticketing',      fn() => redirect()->route('tix.info', [], 301))->name('ticketing');
    Route::get('/ticketing/profile', fn() => redirect()->route('creator.ticket.profile'))->name('ticketing.profile');
    Route::get('/kontak',         [ContactController::class,'index'])->name('contact');
    Route::post('/kontak',        [ContactController::class,'send'])->name('contact.send');
    Route::post('/chat-cs',       [\App\Http\Controllers\ChatController::class, 'store'])->name('chat.store');
    Route::post('/report-abuse',  [\App\Http\Controllers\ReportAbuseController::class, 'store'])->name('report.store');
    Route::get('/galeri',         [GalleryController::class,'index'])->name('gallery');
    Route::get('/galeri/{slug}',  [GalleryController::class,'show'])->name('gallery.show');
    
    // SEO Friendly Category Route & 301 Legacy Redirect
    Route::get('/kategori/{categorySlug}/{subcategorySlug}', [CategoryController::class, 'redirectLegacySubcategory']);
    Route::get('/kategori/{slug}', [CategoryController::class, 'show'])->name('category.show');
    
    Route::get('/produk',         [ServiceController::class,'index'])->name('products');
    Route::get('/produk/{slug}',  [ServiceController::class,'show'])->name('products.show');
    Route::get('/produk/{slug}/reviews', [\App\Http\Controllers\ProductReviewController::class, 'index'])->name('products.reviews.index');
    Route::post('/produk/reviews/{id}/reply', [\App\Http\Controllers\ProductReviewController::class, 'reply'])->name('products.reviews.reply')->middleware('auth');
    Route::get('/artikel',        [ArticleController::class,'index'])->name('articles');
    Route::get('/artikel-list',   [ArticleController::class,'index'])->name('articles.index');
    Route::get('/artikel/{slug}', [ArticleController::class,'show'])->name('articles.show');
    Route::get('/faq',            [FaqController::class,'index'])->name('faqs');
    Route::get('/faq/{slug}',     [FaqController::class,'show'])->name('faqs.show');
    Route::get('/penulis/{slug}', [AuthorController::class, 'show'])->name('author.show');

    // E-commerce: Cart (boleh tanpa login)
    Route::get('/keranjang',           [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah',   [CartController::class, 'add'])->name('cart.add');
    Route::post('/keranjang/update',   [CartController::class, 'update'])->name('cart.update');
    Route::post('/keranjang/hapus',    [CartController::class, 'remove'])->name('cart.remove');

    // E-commerce: Checkout (bisa guest, auto register)
    Route::get('/checkout/login', function (\Illuminate\Http\Request $request) {
        $returnUrl = $request->query('redirect', url()->previous());
        if (!$returnUrl || \Illuminate\Support\Str::contains($returnUrl, ['/login', '/register', '/checkout/login', '/auth/google'])) {
            $returnUrl = route('checkout.index');
        }
        if (Auth::check()) {
            return redirect()->to($returnUrl);
        }
        return redirect()->route('auth.google', ['redirect' => $returnUrl]);
    })->name('checkout.login');
    Route::get('/checkout',                [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout',               [CheckoutController::class, 'store'])->name('checkout.store')->middleware('throttle:checkout-limit');
    Route::get('/checkout/selesai/{order}',[CheckoutController::class, 'finish'])->name('checkout.finish');

    // API RajaOngkir & Wilayah untuk Checkout
    Route::get('/api/rajaongkir/provinces', [\App\Http\Controllers\CheckoutApiController::class, 'provinces'])->name('api.rajaongkir.provinces');
    Route::get('/api/rajaongkir/cities/{province}', [\App\Http\Controllers\CheckoutApiController::class, 'cities'])->name('api.rajaongkir.cities');
    Route::get('/api/rajaongkir/districts/{city}', [\App\Http\Controllers\CheckoutApiController::class, 'districts'])->name('api.rajaongkir.districts');
    Route::get('/api/rajaongkir/subdistricts/{district}', [\App\Http\Controllers\CheckoutApiController::class, 'subdistricts'])->name('api.rajaongkir.subdistricts');
    Route::post('/api/rajaongkir/cost', [\App\Http\Controllers\CheckoutApiController::class, 'cost'])->name('api.rajaongkir.cost');

    // Coupon / Voucher API
    Route::get('/api/coupons', [\App\Http\Controllers\CouponApiController::class, 'index'])->name('api.coupons.index');
    Route::post('/api/coupons/validate', [\App\Http\Controllers\CouponApiController::class, 'validate'])->name('api.coupons.validate');

    // Virtual Waiting Room & Ticket War Queue API
    Route::post('/api/ticket-war/status', [\App\Http\Controllers\TicketWarQueueController::class, 'check'])->name('api.ticket-war.status')->middleware('throttle:ticket-war-queue');

    // Smart Retargeting & Recommendations Engine API
    Route::match(['get', 'post'], '/api/retargeting/recommendations', [\App\Http\Controllers\RecommendationController::class, 'getRetargetedProducts'])->name('api.retargeting.recommendations');

    // Cek Resi
    Route::get('/cek-resi', [\App\Http\Controllers\ResiController::class, 'index'])->name('cek-resi');
    Route::post('/cek-ongkir', [App\Http\Controllers\ResiController::class, 'cekOngkir'])->name('cek.ongkir');
    Route::post('/cek-resi', [\App\Http\Controllers\ResiController::class, 'track'])->name('cek-resi.track');

    Route::middleware(['auth'])->group(function () {
    });
});

/*
|--------------------------------------------------------------------------
| Non-page Routes
|--------------------------------------------------------------------------
*/

// Lead / Request Order (rate-limited anti-spam)
Route::post('/request-order', [LeadController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('lead.store');

/*
|--------------------------------------------------------------------------
| Buyer Authentication Routes
|--------------------------------------------------------------------------
*/
// Dedicated PWA Kasir Digital (Buyle POS) Login
Route::get('/login-pos', [\App\Http\Controllers\Creator\PosAuthController::class, 'showLogin'])->name('pos.login');
Route::post('/login-pos', [\App\Http\Controllers\Creator\PosAuthController::class, 'login'])->name('pos.login.submit');

// Dedicated Portal Autentikasi TIX & Creator (URL resmi: /tix/auth, alias 301: /login-ticketing)
Route::get('/login-ticketing', function () {
    return redirect()->route('tix.auth', request()->query(), 301);
})->name('ticketing.login');

// Proteksi brute-force untuk endpoint autentikasi TIX (maks 10 attempt per menit)
Route::middleware(['throttle:10,1'])->group(function () {
    Route::post('/login-ticketing/staff', [\App\Http\Controllers\TicketingAuthController::class, 'loginStaff'])->name('ticketing.login.staff');
    Route::post('/login-ticketing/organizer-login', [\App\Http\Controllers\TicketingAuthController::class, 'loginOrganizer'])->name('ticketing.login.organizer');
    Route::post('/login-ticketing/organizer-register', [\App\Http\Controllers\TicketingAuthController::class, 'registerOrganizer'])->name('ticketing.register.organizer');
    Route::post('/tix/auth/login', [\App\Http\Controllers\TicketingAuthController::class, 'loginOrganizer'])->name('tix.auth.login');
    Route::post('/tix/auth/register', [\App\Http\Controllers\TicketingAuthController::class, 'registerOrganizer'])->name('tix.auth.register');
});

// PWA Manifest & Service Worker Routes (Explicit delivery for PWABuilder & Server Cache)
Route::get('/pos-manifest.json', function () {
    $candidates = [
        public_path('pos-manifest.json'),
        base_path('public/pos-manifest.json'),
        base_path('pos-manifest.json'),
    ];
    foreach ($candidates as $cand) {
        if (file_exists($cand)) {
            return response(file_get_contents($cand), 200, [
                'Content-Type' => 'application/manifest+json; charset=utf-8',
                'Cache-Control' => 'no-cache, public, max-age=3600',
                'Access-Control-Allow-Origin' => '*',
            ]);
        }
    }
    // Hardcoded JSON fallback so PWABuilder NEVER encounters 404
    return response()->json([
        'id' => '/login-pos',
        'name' => 'Buyle POS - Kasir Digital',
        'short_name' => 'Buyle POS',
        'description' => 'Aplikasi Kasir Digital Super App Buyle.id untuk Penjualan Toko & Outlet',
        'start_url' => '/login-pos',
        'scope' => '/',
        'display' => 'standalone',
        'orientation' => 'portrait',
        'background_color' => '#FFFFFF',
        'theme_color' => '#1eb349',
        'lang' => 'id',
        'dir' => 'ltr',
        'categories' => ['business', 'finance', 'productivity'],
        'prefer_related_applications' => false,
        'icons' => [
            ['src' => '/pos-icon-192.png', 'sizes' => '192x192', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => '/pos-icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'any'],
            ['src' => '/pos-icon-512.png', 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
        ],
        'screenshots' => [
            ['src' => '/screenshots/pos-mobile.png', 'sizes' => '1080x1920', 'type' => 'image/png', 'form_factor' => 'narrow', 'label' => 'Buyle POS Mobile Kasir'],
            ['src' => '/screenshots/pos-desktop.png', 'sizes' => '1920x1080', 'type' => 'image/png', 'form_factor' => 'wide', 'label' => 'Buyle POS Desktop Kasir'],
        ],
        'shortcuts' => [
            [
                'name' => 'Buka Kasir',
                'short_name' => 'Kasir',
                'description' => 'Buka kasir digital transaksi toko',
                'url' => '/creator/pos',
                'icons' => [['src' => '/pos-icon-192.png', 'sizes' => '192x192']],
            ],
        ]
    ], 200, [
        'Content-Type' => 'application/manifest+json; charset=utf-8',
        'Cache-Control' => 'no-cache, public, max-age=3600',
        'Access-Control-Allow-Origin' => '*',
    ]);
});

Route::get('/sw-pos.js', function () {
    $candidates = [
        public_path('sw-pos.js'),
        base_path('public/sw-pos.js'),
        base_path('sw-pos.js'),
    ];
    foreach ($candidates as $cand) {
        if (file_exists($cand)) {
            return response(file_get_contents($cand), 200, [
                'Content-Type' => 'application/javascript; charset=utf-8',
                'Cache-Control' => 'no-cache, public, max-age=3600',
                'Service-Worker-Allowed' => '/',
                'Access-Control-Allow-Origin' => '*',
            ]);
        }
    }
    // Hardcoded Service Worker fallback so PWABuilder NEVER encounters 404
    $swCode = "self.addEventListener('install', e => self.skipWaiting());\n" .
              "self.addEventListener('activate', e => self.clients.claim());\n" .
              "self.addEventListener('fetch', e => e.respondWith(fetch(e.request).catch(() => caches.match(e.request))));\n";
    return response($swCode, 200, [
        'Content-Type' => 'application/javascript; charset=utf-8',
        'Cache-Control' => 'no-cache, public, max-age=3600',
        'Service-Worker-Allowed' => '/',
        'Access-Control-Allow-Origin' => '*',
    ]);
});

// PWA POS Icons — served via Laravel to avoid 404 when wildcard route intercepts
Route::get('/pos-icon-{size}.png', function ($size) {
    $allowed = ['192', '512'];
    if (!in_array($size, $allowed)) abort(404);
    $path = public_path('pos-icon-' . $size . '.png');
    if (!file_exists($path)) {
        // Fallback to favicon.png if icon file not on server yet
        $path = public_path('favicon.png');
        if (!file_exists($path)) abort(404);
    }
    return response(file_get_contents($path), 200, [
        'Content-Type'  => 'image/png',
        'Cache-Control' => 'public, max-age=86400',
        'Access-Control-Allow-Origin' => '*',
    ]);
})->where('size', '[0-9]+');

// PWA Screenshots — served via Laravel
Route::get('/screenshots/{file}', function ($file) {
    // Only allow safe filenames
    if (!preg_match('/^[a-z0-9_\-]+\.png$/i', $file)) abort(404);
    $path = public_path('screenshots/' . $file);
    if (!file_exists($path)) abort(404);
    return response(file_get_contents($path), 200, [
        'Content-Type'  => 'image/png',
        'Cache-Control' => 'public, max-age=86400',
        'Access-Control-Allow-Origin' => '*',
    ]);
});

// App Downloads — Android & iOS packages
Route::get('/downloads/{file}', function ($file) {
    if (!preg_match('/^[a-zA-Z0-9_\-]+\.(zip|apk|ipa|aab)$/i', $file)) abort(404);
    
    // Check multiple possible public directories on shared hosting / local
    $candidates = [
        public_path('downloads/' . $file),
        base_path('public/downloads/' . $file),
        base_path('public_html/downloads/' . $file),
        base_path('downloads/' . $file),
    ];

    $path = null;
    foreach ($candidates as $cand) {
        if (file_exists($cand)) {
            $path = $cand;
            break;
        }
    }

    if (!$path) abort(404);

    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    $mimeType = match ($ext) {
        'apk'   => 'application/vnd.android.package-archive',
        'aab'   => 'application/octet-stream',
        'ipa'   => 'application/octet-stream',
        default => 'application/zip',
    };

    return response()->download($path, $file, [
        'Content-Type'        => $mimeType,
        'Cache-Control'       => 'public, max-age=86400',
        'Content-Disposition' => 'attachment; filename="' . $file . '"',
    ]);
});

Route::get('/creator-manifest.json', function () {
    $file = public_path('creator-manifest.json');
    if (!file_exists($file)) abort(404);
    return response(file_get_contents($file), 200, [
        'Content-Type' => 'application/manifest+json; charset=utf-8',
        'Cache-Control' => 'no-cache, public, max-age=3600',
        'Access-Control-Allow-Origin' => '*',
    ]);
});

Route::get('/sw-creator.js', function () {
    $file = public_path('sw-creator.js');
    if (!file_exists($file)) abort(404);
    return response(file_get_contents($file), 200, [
        'Content-Type' => 'application/javascript; charset=utf-8',
        'Cache-Control' => 'no-cache, public, max-age=3600',
        'Service-Worker-Allowed' => '/',
        'Access-Control-Allow-Origin' => '*',
    ]);
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:login-limit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::get('/register/email', [AuthController::class, 'showRegisterEmail'])->name('register.email');
    Route::post('/register/email', [AuthController::class, 'register'])->name('register.email.submit')->middleware('throttle:login-limit');
    Route::post('/register',[AuthController::class, 'register'])->name('register.submit')->middleware('throttle:login-limit');

    // Email OTP Verification Routes
    Route::get('/verify-otp',  [AuthController::class, 'showVerifyOtp'])->name('otp.verify');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify.submit');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend')->middleware('throttle:login-limit');

    // AJAX OTP routes for inline email registration
    Route::post('/register/send-otp',   [AuthController::class, 'sendOtpAjax'])->name('register.send_otp')->middleware('throttle:login-limit');
    Route::post('/register/verify-otp', [AuthController::class, 'verifyOtpAjax'])->name('register.verify_otp_ajax')->middleware('throttle:login-limit');

    // Password Reset Routes
    Route::get('/lupa-password',          [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/lupa-password',         [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password',        [AuthController::class, 'resetPassword'])->name('password.update');

    // Google OAuth
    Route::get('/auth/google',          [AuthController::class, 'googleRedirect'])->name('auth.google');
    Route::get('/auth/callback/google', [AuthController::class, 'googleCallback'])->name('auth.google.callback');
});

Route::post('/keluar', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Buyer Account Dashboard Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('akun')->name('account.')->group(function () {
    Route::redirect('/', '/akun/profil')->name('overview');
    Route::redirect('/wishlist', '/akun/pesanan')->name('wishlist');
    Route::post('/wishlist/toggle', [AccountController::class, 'toggleWishlist'])->name('wishlist.toggle');
    Route::get('/pesanan',   [AccountController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{order}', [AccountController::class, 'showOrder'])->name('orders.show');
    Route::post('/pesanan/{order}/selesai', [AccountController::class, 'completeOrder'])->name('orders.complete');
    Route::post('/pesanan/rating', [AccountController::class, 'submitRating'])->name('orders.rating');
    Route::get('/pesanan/{order}/unduh-tiket', [AccountController::class, 'downloadTicketReceipt'])->name('orders.ticket.download');
    Route::get('/alamat',    [AccountController::class, 'addresses'])->name('addresses');
    Route::post('/alamat',   [AccountController::class, 'storeAddress'])->name('addresses.store');
    Route::put('/alamat/{address}', [AccountController::class, 'updateAddress'])->name('addresses.update');
    Route::delete('/alamat/{address}', [AccountController::class, 'destroyAddress'])->name('addresses.destroy');
    Route::post('/alamat/{address}/utama', [AccountController::class, 'setDefaultAddress'])->name('addresses.default');
    Route::get('/profil',    [AccountController::class, 'profile'])->name('profile');
    Route::post('/profil',   [AccountController::class, 'updateProfile'])->name('profile.update');
    Route::redirect('/cart', '/akun/pesanan')->name('cart');
});

Route::get('/profile', function() {
    if (auth()->check()) {
        $user = auth()->user();
        if ($user->role === 'seller' || $user->role === 'admin') {
            return redirect()->route('creator.profile.edit');
        }
    }
    return redirect()->route('profile');
});

Route::middleware(['auth'])->group(function () {
    // ── Onboarding Super App Wizard (3-Step Progressive Profiling) ──
    Route::get('/onboarding', [\App\Http\Controllers\OnboardingController::class, 'index'])->name('onboarding.index');
    Route::post('/onboarding/save', [\App\Http\Controllers\OnboardingController::class, 'save'])->name('onboarding.save');
    Route::post('/onboarding/skip', [\App\Http\Controllers\OnboardingController::class, 'skip'])->name('onboarding.skip');

    Route::get('/creator/onboarding', [\App\Http\Controllers\CreatorOnboardingController::class, 'index'])->name('creator.onboarding');
    Route::post('/creator/onboarding', [\App\Http\Controllers\CreatorOnboardingController::class, 'store'])->name('creator.onboarding.store');
});

// =========================================================================
// Creator MCP Connector + OAuth 2.1 Discovery & JSON-RPC Server (https://buyle.id/mcp)
// =========================================================================
Route::match(['get', 'options'], '/.well-known/oauth-protected-resource', [McpOAuthController::class, 'protectedResourceMetadata']);
Route::match(['get', 'options'], '/.well-known/oauth-protected-resource/mcp', [McpOAuthController::class, 'protectedResourceMetadata']);
Route::match(['get', 'options'], '/.well-known/oauth-authorization-server', [McpOAuthController::class, 'authorizationServerMetadata']);
Route::match(['get', 'options'], '/.well-known/openid-configuration', [McpOAuthController::class, 'authorizationServerMetadata']);

Route::prefix('mcp')->group(function () {
    Route::match(['post', 'options'], '/oauth/register', [McpOAuthController::class, 'registerClient'])->middleware('throttle:30,1,mcp-oauth');
    Route::get('/oauth/authorize', [McpOAuthController::class, 'authorizeView'])->name('mcp.oauth.authorize');
    Route::post('/oauth/approve', [McpOAuthController::class, 'approveConsent'])->middleware('auth')->name('mcp.oauth.approve');
    Route::match(['post', 'options'], '/oauth/token', [McpOAuthController::class, 'issueToken'])->middleware('throttle:30,1,mcp-oauth');

    Route::post('/tokens', [McpOAuthController::class, 'createPersonalToken'])->middleware('auth')->name('mcp.tokens.store');
    Route::delete('/tokens/{id}', [McpOAuthController::class, 'revokeToken'])->middleware('auth')->name('mcp.tokens.destroy');
});

Route::match(['get', 'post', 'delete', 'options'], '/mcp', [McpServerController::class, 'handle'])
    ->name('mcp.endpoint')
    ->middleware('throttle:120,1,mcp-rpc');


// Tracking endpoints - bio-click HARUS di atas wildcard {type}
Route::post('/track-bio', [TrackingController::class, 'bioClick'])->name('track.bio-click');
Route::post('/track/{type}', [TrackingController::class, 'track'])->name('track');

// Instagram Reels thumbnail proxy (server-side fetch & permanent caching to bypass CORS & expirations)
Route::get('/api/ig-thumb', function (\Illuminate\Http\Request $request) {
    $url = $request->query('url');
    if (!$url) return response()->json(['error' => 'no url'], 400);

    // Extract shortcode from Instagram URL
    if (!preg_match('/instagram\.com\/(?:reel|reels|p)\/([A-Za-z0-9_-]+)/i', $url, $m)) {
        return response()->json(['error' => 'invalid url'], 400);
    }
    $shortcode = $m[1];
    $localFile = "bio/video_thumbs/ig_{$shortcode}.jpg";

    // If already saved on disk, return local asset immediately
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($localFile)) {
        return response()->json([
            'thumbnail_url' => asset('storage/' . $localFile),
            'permanent'     => true,
        ])->header('Cache-Control', 'public, max-age=604800')
          ->header('Access-Control-Allow-Origin', '*');
    }

    $cleanThumb = null;
    try {
        // Method 1: Fetch Instagram embed page with Mobile User Agent
        $embedResponse = \Illuminate\Support\Facades\Http::timeout(6)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.5 Mobile/15E148 Safari/604.1',
                'Accept' => 'text/html,application/xhtml+xml',
            ])
            ->get("https://www.instagram.com/p/{$shortcode}/embed/captioned/");

        if ($embedResponse->ok()) {
            $html = $embedResponse->body();
            if (preg_match_all('#https?:\\\\?/\\\\?/[^"\'\s>]*(?:fbcdn|scontent|cdninstagram)[^"\'\s>]*\.jpg[^"\'\s>]*#i', $html, $matches)) {
                foreach ($matches[0] as $match) {
                    $clean = stripslashes(html_entity_decode($match));
                    if (strpos($clean, 'profile_pic') === false && strpos($clean, 's100x100') === false) {
                        if (strpos($clean, 't51.82787-15') !== false || strpos($clean, 'CLIPS') !== false || strpos($clean, 'cover_frame') !== false || strpos($clean, 's320x320') !== false || strpos($clean, 's640x640') !== false) {
                            $cleanThumb = $clean;
                            break;
                        }
                    }
                }
                if (!$cleanThumb) {
                    foreach ($matches[0] as $match) {
                        $clean = stripslashes(html_entity_decode($match));
                        if (strpos($clean, 'profile_pic') === false && strpos($clean, 's100x100') === false && strpos($clean, 'rsrc.php') === false) {
                            $cleanThumb = $clean;
                            break;
                        }
                    }
                }
            }
        }

        // Method 2: Googlebot User-Agent og:image
        if (!$cleanThumb) {
            $response = \Illuminate\Support\Facades\Http::timeout(6)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
                ])
                ->get("https://www.instagram.com/p/{$shortcode}/");

            if ($response->ok()) {
                $html = $response->body();
                if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\'](https?:[^"\']+)["\']/', $html, $img)) {
                    $cleanThumb = $img[1];
                }
            }
        }
    } catch (\Throwable $e) {}

    // Fallback: weserv proxy URL
    if (!$cleanThumb) {
        $cleanThumb = 'https://images.weserv.nl/?url=' . urlencode("https://www.instagram.com/p/{$shortcode}/media/?size=l");
    }

    // Download & cache locally so it never expires!
    if ($cleanThumb) {
        try {
            $dl = \Illuminate\Support\Facades\Http::timeout(8)->get($cleanThumb);
            if ($dl->successful() && strlen($dl->body()) > 500) {
                \Illuminate\Support\Facades\Storage::disk('public')->put($localFile, $dl->body());
                $localAsset = asset('storage/' . $localFile);

                // Auto-sync CreatorBioBlock in database
                foreach (\App\Models\CreatorBioBlock::where('url', $url)->get() as $b) {
                    $dj = $b->data_json ?? [];
                    $dj['image'] = $localFile;
                    $b->update(['data_json' => $dj]);
                }

                return response()->json([
                    'thumbnail_url' => $localAsset,
                    'permanent'     => true,
                ])->header('Cache-Control', 'public, max-age=604800')
                  ->header('Access-Control-Allow-Origin', '*');
            }
        } catch (\Throwable $e) {}

        return response()->json(['thumbnail_url' => $cleanThumb])
            ->header('Cache-Control', 'public, max-age=1800')
            ->header('Access-Control-Allow-Origin', '*');
    }

    return response()->json(['error' => 'Gagal mengambil data Instagram'], 502)
        ->header('Access-Control-Allow-Origin', '*');
})->name('api.ig-thumb');

// TikTok oEmbed proxy - server-side fetch & permanent local cache
Route::get('/api/tiktok-thumb', function (\Illuminate\Http\Request $request) {
    $url = $request->query('url');
    if (!$url || !str_contains($url, 'tiktok.com')) {
        return response()->json(['error' => 'URL TikTok tidak valid'], 422);
    }

    $hash = md5($url);
    $localFile = "bio/video_thumbs/tt_{$hash}.jpg";

    // If already saved on disk, return local asset immediately
    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($localFile)) {
        return response()->json([
            'thumbnail_url' => asset('storage/' . $localFile),
            'permanent'     => true,
        ])->header('Cache-Control', 'public, max-age=604800')
          ->header('Access-Control-Allow-Origin', '*');
    }

    $thumbUrl   = null;
    $title      = null;
    $authorName = null;

    try {
        $response = \Illuminate\Support\Facades\Http::timeout(10)
            ->withHeaders([
                'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                'Accept'     => 'application/json',
            ])
            ->get('https://www.tiktok.com/oembed', ['url' => $url]);

        if ($response->successful()) {
            $data       = $response->json();
            $thumbUrl   = $data['thumbnail_url'] ?? null;
            $title      = $data['title'] ?? null;
            $authorName = $data['author_name'] ?? null;
        }
    } catch (\Throwable $e) {}

    // Fallback: scraper if oembed failed
    if (!$thumbUrl) {
        try {
            $cRes = \Illuminate\Support\Facades\Http::timeout(8)
                ->withHeaders([
                    'User-Agent' => 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)',
                    'Accept'     => 'text/html,application/xhtml+xml',
                ])
                ->get($url);
            if ($cRes->ok()) {
                $html = $cRes->body();
                if (preg_match('/<meta[^>]+property=["\']og:image["\'][^>]+content=["\'](https?:[^"\']+)["\']/', $html, $m)) {
                    $thumbUrl = html_entity_decode($m[1]);
                }
                if (preg_match('/<meta[^>]+property=["\']og:title["\'][^>]+content=["\']([^"\']+)["\']/', $html, $m)) {
                    $title = html_entity_decode($m[1]);
                }
            }
        } catch (\Throwable $e) {}
    }

    // Download & cache locally so it never expires!
    if ($thumbUrl) {
        try {
            $imgRes = \Illuminate\Support\Facades\Http::timeout(10)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
                    'Referer'    => 'https://www.tiktok.com/',
                ])
                ->get($thumbUrl);

            if ($imgRes->successful() && strlen($imgRes->body()) > 500) {
                \Illuminate\Support\Facades\Storage::disk('public')->put($localFile, $imgRes->body());
                $localAsset = asset('storage/' . $localFile);

                // Auto-sync CreatorBioBlock in database
                foreach (\App\Models\CreatorBioBlock::where('url', $url)->get() as $b) {
                    $dj = $b->data_json ?? [];
                    $dj['image'] = $localFile;
                    $b->update(['data_json' => $dj]);
                }

                return response()->json([
                    'thumbnail_url' => $localAsset,
                    'title'         => $title,
                    'author_name'   => $authorName,
                    'permanent'     => true,
                ])->header('Cache-Control', 'public, max-age=604800')
                  ->header('Access-Control-Allow-Origin', '*');
            }
        } catch (\Throwable $e) {}

        return response()->json([
            'thumbnail_url' => $thumbUrl,
            'title'         => $title,
            'author_name'   => $authorName,
        ])->header('Cache-Control', 'public, max-age=86400')
          ->header('Access-Control-Allow-Origin', '*');
    }

    return response()->json(['error' => 'Gagal mengambil data TikTok'], 502)
        ->header('Access-Control-Allow-Origin', '*');
})->name('api.tiktok-thumb');

// Webhook Midtrans - DEDICATED controller, reply < 1 detik, proses di queue
// (Route ini dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/payment/callback', [\App\Http\Controllers\PaymentWebhookController::class, 'midtrans'])->name('payment.callback');

// Magic Login Link - buyer bisa masuk 1-klik dari email
Route::get('/magic-login', [\App\Http\Controllers\AuthController::class, 'magicLogin'])->name('buyer.magic.login');

// Sitemap & robots
Route::get('/sitemap.xml',  [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    $sitemap = url('/sitemap.xml');
    $lines = [
        'User-agent: *',
        'Allow: /',
        '',
        '# Halaman transaksional - tidak perlu diindex Google',
        'Disallow: /admin',
        'Disallow: /admin/',
        'Disallow: /akun/',
        'Disallow: /kontak',
        'Disallow: /kontak/',
        '',
        '# Parameter filter/sort menciptakan URL duplikat - biarkan canonical yang handle',
        'Disallow: /*?q=',
        'Disallow: /*?sort=',
        '',
        '# Disallow common bot traps',
        'Disallow: /*.php$',
        '',
        "Sitemap: {$sitemap}",
    ];
    return response(implode("\n", $lines), 200)->withHeaders([
        'Content-Type' => 'text/plain; charset=UTF-8',
        'Content-Disposition' => 'inline; filename="robots.txt"'
    ]);
});

// Deployment Helper
Route::get('/deploy-hostinger', function () {
    try {
        $gitOutput = shell_exec('git fetch origin main 2>&1 && git reset --hard origin/main 2>&1');
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        if (file_exists(base_path('public_html/fix_storage.php'))) {
            @shell_exec('php ' . escapeshellarg(base_path('public_html/fix_storage.php')) . ' 2>&1');
        }
        if (file_exists(base_path('public/images/banks')) && is_dir(base_path('public_html/images'))) {
            @shell_exec('cp -r ' . escapeshellarg(base_path('public/images/banks')) . ' ' . escapeshellarg(base_path('public_html/images/')) . ' 2>&1');
        }
        if (is_dir(base_path('public/vendor')) && is_dir(base_path('public_html'))) {
            @shell_exec('cp -r ' . escapeshellarg(base_path('public/vendor')) . ' ' . escapeshellarg(base_path('public_html/')) . ' 2>&1');
        }
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'TixHeroSlideSeeder', '--force' => true]);
        \Illuminate\Support\Facades\Artisan::call('db:seed', ['--class' => 'TixTopicClusterArticleSeeder', '--force' => true]);
        \Illuminate\Support\Facades\Artisan::call('bio:cache-video-thumbs');
        \Illuminate\Support\Facades\Artisan::call('hero:compress', ['--quality' => 76, '--max-width' => 1280]);
        $heroLog = \Illuminate\Support\Facades\Artisan::output();
        return 'SUKSES! Sync Git & Clear Cache Berhasil.<br><pre>' . $gitOutput . "\n\nHero Compress:\n" . $heroLog . '</pre>';
    } catch (\Exception $e) {
        return 'ERROR: ' . $e->getMessage();
    }
});

Route::get('/optimize-hero-banners', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('hero:compress', ['--quality' => 76, '--max-width' => 1280]);
        $output = \Illuminate\Support\Facades\Artisan::output();
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        return '<pre>' . $output . '</pre>';
    } catch (\Exception $e) {
        return 'ERROR: ' . $e->getMessage();
    }
});



/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['admin.auth'])->get('/notifications', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'index']);

Route::prefix('admin')->group(function () {
    Route::get('/login',  [AdminAuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
    Route::post('/logout',[AdminAuthController::class, 'logout'])->name('admin.logout');

    Route::middleware(['admin.auth'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/notifications', [\App\Http\Controllers\Admin\AdminNotificationController::class, 'index'])->name('admin.notifications.index');

        Route::get('/analytics',              [AdminAnalyticsController::class, 'index'])->name('admin.analytics');
        Route::get('/analytics/data',         [AdminAnalyticsController::class, 'data'])->name('admin.analytics.data');
        Route::get('/analytics/realtime',     [AdminAnalyticsController::class, 'realtime'])->name('admin.analytics.realtime');
        Route::get('/analytics/export/xls',   [AdminAnalyticsController::class, 'exportXls'])->name('admin.analytics.export_xls');
        Route::get('/analytics/export/pdf',   [AdminAnalyticsController::class, 'exportPdf'])->name('admin.analytics.export_pdf');

        Route::get('/settings',  [AdminSettingsController::class, 'index'])->name('admin.settings');
        Route::post('/settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');
        Route::post('/settings/test-email', [AdminSettingsController::class, 'testEmail'])->name('admin.settings.test-email');
        Route::post('/settings/test-ai', [AdminSettingsController::class, 'testAi'])->name('admin.settings.test-ai');
        Route::post('/settings/extend-coming-soon', [AdminSettingsController::class, 'extendComingSoon'])->name('admin.settings.extend-coming-soon');
        Route::get('/preview-coming-soon', function() {
            return view('components.coming-soon');
        })->name('admin.preview-coming-soon');
        Route::post('upload-image', [\App\Http\Controllers\Admin\AdminUploadController::class, 'uploadImage'])->name('admin.upload.image');

        // ⚡ Secret license management page (tidak ada di sidebar)
        Route::get('/lisensi',  [AdminSettingsController::class, 'license'])->name('admin.license');
        Route::post('/lisensi', [AdminSettingsController::class, 'updateLicense'])->name('admin.license.update');


        Route::get('/api-keys',  [AdminApiKeyController::class, 'index'])->name('admin.apikeys.index');
        Route::post('/api-keys', [AdminApiKeyController::class, 'update'])->name('admin.apikeys.update');

        Route::get('/mcp', [AdminMcpController::class, 'index'])->name('admin.mcp.index');
        Route::post('/mcp/mode', [AdminMcpController::class, 'updateMode'])->name('admin.mcp.mode');
        Route::post('/mcp/tokens/{id}/revoke', [AdminMcpController::class, 'revokeToken'])->name('admin.mcp.tokens.revoke');
        Route::post('/mcp/users/{userId}/revoke-all', [AdminMcpController::class, 'revokeUserTokens'])->name('admin.mcp.users.revoke_all');
        Route::get('/mcp/export', [AdminMcpController::class, 'export'])->name('admin.mcp.export');

        Route::get('/leads/export',          [AdminLeadController::class, 'export'])->name('admin.leads.export');
        Route::get('/leads/export-pdf',      [AdminLeadController::class, 'exportPdf'])->name('admin.leads.export_pdf');
        Route::post('/leads/mark-read',      [AdminLeadController::class, 'markAllRead'])->name('admin.leads.mark_read');
        Route::get('/leads',                 [AdminLeadController::class, 'index'])->name('admin.leads.index');
        Route::get('/leads/{lead}',          [AdminLeadController::class, 'show'])->name('admin.leads.show');
        Route::post('/leads/{lead}/status',  [AdminLeadController::class, 'updateStatus'])->name('admin.leads.status');
        Route::post('/leads/{lead}/notes',   [AdminLeadController::class, 'updateNote'])->name('admin.leads.notes');
        Route::delete('/leads/{lead}',       [AdminLeadController::class, 'destroy'])->name('admin.leads.destroy');

        // Laporan Penyalahgunaan / Public Reports
        Route::get('/reports', [\App\Http\Controllers\Admin\AdminReportController::class, 'index'])->name('admin.reports.index');
        Route::post('/reports/{report}/status', [\App\Http\Controllers\Admin\AdminReportController::class, 'updateStatus'])->name('admin.reports.update_status');
        Route::delete('/reports/{report}', [\App\Http\Controllers\Admin\AdminReportController::class, 'destroy'])->name('admin.reports.destroy');

        Route::patch('services/{service}/order', [AdminServiceController::class, 'updateOrder'])->name('admin.services.order');
        Route::patch('services/{service}/stock', [AdminServiceController::class, 'updateStock'])->name('admin.services.stock');
        Route::delete('services/{service}/gallery-image', [AdminServiceController::class, 'deleteGalleryImage'])->name('admin.services.gallery.delete');
        Route::resource('services', AdminServiceController::class)->names([
            'index'   => 'admin.services.index',   'create'  => 'admin.services.create',
            'store'   => 'admin.services.store',    'show'    => 'admin.services.show',
            'edit'    => 'admin.services.edit',     'update'  => 'admin.services.update',
            'destroy' => 'admin.services.destroy',
        ]);

        // Kategori Marketplace
        Route::post('product-categories/update-order', [AdminProductCategoryController::class, 'updateOrder'])->name('admin.product-categories.updateOrder');
        Route::post('product-categories/{product_category}/sub', [AdminProductCategoryController::class, 'storeSub'])->name('admin.product-categories.sub.store');
        Route::match(['post', 'put', 'patch'], 'product-categories/{product_category}', [AdminProductCategoryController::class, 'update'])->name('admin.product-categories.update');
        Route::put('product-categories/sub/{sub}', [AdminProductCategoryController::class, 'updateSub'])->name('admin.product-categories.sub.update');
        Route::delete('product-categories/sub/{sub}', [AdminProductCategoryController::class, 'destroySub'])->name('admin.product-categories.sub.destroy');
        Route::resource('product-categories', AdminProductCategoryController::class)->except(['update'])->names([
            'index'   => 'admin.product-categories.index',
            'create'  => 'admin.product-categories.create',
            'store'   => 'admin.product-categories.store',
            'edit'    => 'admin.product-categories.edit',
            'destroy' => 'admin.product-categories.destroy',
        ]);

        Route::resource('coupons', \App\Http\Controllers\Admin\AdminCouponController::class)->names([
            'index'   => 'admin.coupons.index',   'create'  => 'admin.coupons.create',
            'store'   => 'admin.coupons.store',   'show'    => 'admin.coupons.show',
            'edit'    => 'admin.coupons.edit',    'update'  => 'admin.coupons.update',
            'destroy' => 'admin.coupons.destroy',
        ]);

        Route::resource('gallery', AdminGalleryController::class)->names([
            'index'   => 'admin.gallery.index',   'create'  => 'admin.gallery.create',
            'store'   => 'admin.gallery.store',   'show'    => 'admin.gallery.show',
            'edit'    => 'admin.gallery.edit',    'update'  => 'admin.gallery.update',
            'destroy' => 'admin.gallery.destroy',
        ]);

        Route::resource('articles', AdminArticleController::class)->names([
            'index'   => 'admin.articles.index',   'create'  => 'admin.articles.create',
            'store'   => 'admin.articles.store',   'show'    => 'admin.articles.show',
            'edit'    => 'admin.articles.edit',    'update'  => 'admin.articles.update',
            'destroy' => 'admin.articles.destroy',
        ]);

        Route::resource('faqs', AdminFaqController::class)->names([
            'index'   => 'admin.faqs.index',   'create'  => 'admin.faqs.create',
            'store'   => 'admin.faqs.store',   'show'    => 'admin.faqs.show',
            'edit'    => 'admin.faqs.edit',    'update'  => 'admin.faqs.update',
            'destroy' => 'admin.faqs.destroy',
        ]);

        Route::resource('authors', \App\Http\Controllers\Admin\AdminAuthorController::class)->names([
            'index'   => 'admin.authors.index',   'create'  => 'admin.authors.create',
            'store'   => 'admin.authors.store',   'show'    => 'admin.authors.show',
            'edit'    => 'admin.authors.edit',    'update'  => 'admin.authors.update',
            'destroy' => 'admin.authors.destroy',
        ]);
        // Quick-create Author via AJAX (popup di artikel)
        Route::post('/authors/quick-create', [\App\Http\Controllers\Admin\AdminAuthorController::class, 'quickCreate'])->name('admin.authors.quick-create');
        // Daftar kategori artikel unik (untuk dropdown)
        Route::get('/articles/categories', [AdminArticleController::class, 'categories'])->name('admin.articles.categories');

        Route::resource('clients', AdminClientController::class)->names([
            'index'   => 'admin.clients.index',   'create'  => 'admin.clients.create',
            'store'   => 'admin.clients.store',   'show'    => 'admin.clients.show',
            'edit'    => 'admin.clients.edit',    'update'  => 'admin.clients.update',
            'destroy' => 'admin.clients.destroy',
        ]);

        Route::resource('testimonials', AdminTestimonialController::class)->names([
            'index'   => 'admin.testimonials.index',   'create'  => 'admin.testimonials.create',
            'store'   => 'admin.testimonials.store',   'show'    => 'admin.testimonials.show',
            'edit'    => 'admin.testimonials.edit',    'update'  => 'admin.testimonials.update',
            'destroy' => 'admin.testimonials.destroy',
        ]);

        Route::get('/wa-settings',         [AdminWaController::class, 'index'])->name('admin.wa.index');
        Route::post('/wa-settings',        [AdminWaController::class, 'update'])->name('admin.wa.update');
        Route::post('/wa-settings/add',    [AdminWaController::class, 'store'])->name('admin.wa.store');
        Route::delete('/wa-settings/{id}', [AdminWaController::class, 'destroy'])->name('admin.wa.destroy');

        Route::resource('hero-slides', AdminHeroSlideController::class)->names([
            'index'   => 'admin.hero_slides.index',   'create'  => 'admin.hero_slides.create',
            'store'   => 'admin.hero_slides.store',   'show'    => 'admin.hero_slides.show',
            'edit'    => 'admin.hero_slides.edit',    'update'  => 'admin.hero_slides.update',
            'destroy' => 'admin.hero_slides.destroy',
        ]);

        Route::resource('usp', AdminUspController::class)->names([
            'index'   => 'admin.usp.index',   'create' => 'admin.usp.create',
            'store'   => 'admin.usp.store',   'edit'   => 'admin.usp.edit',
            'update'  => 'admin.usp.update',  'destroy'=> 'admin.usp.destroy',
        ]);

        Route::resource('category-items', AdminCategoryItemController::class)->names([
            'index'   => 'admin.category-items.index',   'create' => 'admin.category-items.create',
            'store'   => 'admin.category-items.store',   'edit'   => 'admin.category-items.edit',
            'update'  => 'admin.category-items.update',  'destroy'=> 'admin.category-items.destroy',
        ]);
        Route::post('category-items/update-order', [AdminCategoryItemController::class, 'updateOrder'])->name('admin.category-items.updateOrder');

        Route::resource('promo-sections', AdminPromoSectionController::class)->names([
            'index'   => 'admin.promo-sections.index',   'create' => 'admin.promo-sections.create',
            'store'   => 'admin.promo-sections.store',   'show'   => 'admin.promo-sections.show',
            'edit'    => 'admin.promo-sections.edit',    'update' => 'admin.promo-sections.update',
            'destroy' => 'admin.promo-sections.destroy',
        ]);

        // Courier Management
        Route::get('/couriers',                      [AdminCourierController::class, 'index'])->name('admin.couriers.index');
        Route::post('/couriers',                     [AdminCourierController::class, 'store'])->name('admin.couriers.store');
        Route::put('/couriers/{courier}',            [AdminCourierController::class, 'update'])->name('admin.couriers.update');
        Route::post('/couriers/{courier}/toggle',    [AdminCourierController::class, 'toggleActive'])->name('admin.couriers.toggle');
        Route::delete('/couriers/{courier}',         [AdminCourierController::class, 'destroy'])->name('admin.couriers.destroy');

        // User Management (All Users: Buyers & Creators)
        Route::get('/users',                                    [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/export',                             [AdminUserController::class, 'exportAll'])->name('admin.users.export');
        Route::get('/users/{user}/export',                      [AdminUserController::class, 'exportUser'])->name('admin.users.export.single');
        Route::get('/users/{user}/print',                       [AdminUserController::class, 'printUser'])->name('admin.users.print');
        Route::get('/users/{user}',                             [AdminUserController::class, 'show'])->name('admin.users.show');
        Route::post('/users/{user}/password',                   [AdminUserController::class, 'updatePassword'])->name('admin.users.password');
        Route::post('/users/{user}/toggle',                     [AdminUserController::class, 'toggleActive'])->name('admin.users.toggle');
        Route::delete('/users/{user}/addresses/{address}',      [AdminUserController::class, 'destroyAddress'])->name('admin.users.addresses.destroy');

        // All Creator (Sebelumnya Creator Resources)
        Route::get('/all-creator',                              [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'index'])->name('admin.all-creator.index');
        Route::get('/all-creator/{user}',                        [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'show'])->name('admin.all-creator.show');
        Route::post('/all-creator/{user}/media-partner',        [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'updateMediaPartner'])->name('admin.all-creator.media-partner');
        Route::get('/creator-resources',                        [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'index'])->name('admin.creator-resources.index');
        Route::get('/creator-resources/{user}',                  [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'show'])->name('admin.creator-resources.show');
        Route::post('/creator-resources/{user}/custom-domain',   [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'updateCustomDomain'])->name('admin.creator-resources.custom-domain');
        Route::post('/creator-resources/{user}/custom-fee',      [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'updateCustomFee'])->name('admin.creator-resources.custom-fee');
        Route::post('/creator-resources/{user}/verify-dns',     [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'verifyCustomDomainDns'])->name('admin.creator-resources.verify-dns');
        Route::post('/creator-resources/{user}/impersonate',     [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'impersonate'])->name('admin.creator-resources.impersonate');
        Route::post('/creator-resources/{user}/compress-asset',  [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'compressAsset'])->name('admin.creator-resources.compress-asset');
        Route::post('/creator-resources/{user}/compress-all',    [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'compressAll'])->name('admin.creator-resources.compress-all');
        Route::post('/creator-resources/{user}/toggle-exclusive', [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'toggleExclusive'])->name('admin.creator-resources.toggle-exclusive');
        Route::post('/creator-resources/clean-orphans',          [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'cleanOrphans'])->name('admin.creator-resources.clean-orphans');
        Route::post('/creator-resources/compress-all-storage',   [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'compressAllStorage'])->name('admin.creator-resources.compress-all-storage');
        Route::post('/creator-resources/send-cart-email',        [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'sendCartReminderEmail'])->name('admin.creator-resources.send-cart-email');
        Route::post('/creator-resources/delete-cart-item',       [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'deleteCartItem'])->name('admin.creator-resources.delete-cart-item');
        Route::post('/creator-resources/clear-cart-items',       [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'clearCreatorAbandonedCarts'])->name('admin.creator-resources.clear-cart-items');
        Route::post('/creator-resources/{user}/send-domain-completed-email', [\App\Http\Controllers\Admin\AdminCreatorResourceController::class, 'sendDomainCompletedEmail'])->name('admin.creator-resources.send-domain-completed-email');

        // Media Partner & Komisi Buyletix
        Route::get('/media-partners',                           [\App\Http\Controllers\Admin\AdminMediaPartnerController::class, 'index'])->name('admin.media-partners.index');
        Route::post('/media-partners',                          [\App\Http\Controllers\Admin\AdminMediaPartnerController::class, 'store'])->name('admin.media-partners.store');
        Route::get('/media-partners/{mediaPartner}',            [\App\Http\Controllers\Admin\AdminMediaPartnerController::class, 'show'])->name('admin.media-partners.show');
        Route::put('/media-partners/{mediaPartner}',            [\App\Http\Controllers\Admin\AdminMediaPartnerController::class, 'update'])->name('admin.media-partners.update');
        Route::post('/media-partners/{mediaPartner}/payout',     [\App\Http\Controllers\Admin\AdminMediaPartnerController::class, 'payout'])->name('admin.media-partners.payout');
        Route::post('/media-partners/{mediaPartner}/toggle',     [\App\Http\Controllers\Admin\AdminMediaPartnerController::class, 'toggleActive'])->name('admin.media-partners.toggle');
        Route::delete('/media-partners/{mediaPartner}',          [\App\Http\Controllers\Admin\AdminMediaPartnerController::class, 'destroy'])->name('admin.media-partners.destroy');

        // Order Management
        Route::get('/orders/export',                            [\App\Http\Controllers\Admin\AdminOrderController::class, 'export'])->name('admin.orders.export');
        Route::get('/orders/export-omset',                      [\App\Http\Controllers\Admin\AdminOrderController::class, 'exportOmset'])->name('admin.orders.export-omset');
        Route::get('/orders',                                   [\App\Http\Controllers\Admin\AdminOrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/orders/{order}',                           [\App\Http\Controllers\Admin\AdminOrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/orders/{order}/status',                   [\App\Http\Controllers\Admin\AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');
        Route::post('/orders/{order}/tracking',                 [\App\Http\Controllers\Admin\AdminOrderController::class, 'updateTracking'])->name('admin.orders.tracking');
        Route::post('/orders/{order}/shipping-cost',            [\App\Http\Controllers\Admin\AdminOrderController::class, 'updateShippingCost'])->name('admin.orders.shipping_cost');

        // Domain Order Transactions
        Route::get('/domain-orders',                            [\App\Http\Controllers\Admin\AdminDomainOrderController::class, 'index'])->name('admin.domain-orders.index');
        Route::post('/domain-orders/{domainOrder}/status',      [\App\Http\Controllers\Admin\AdminDomainOrderController::class, 'updateStatus'])->name('admin.domain-orders.update-status');

        // White Label Approval Management
        Route::get('/whitelabel-approval',                      [\App\Http\Controllers\Admin\AdminWhiteLabelController::class, 'index'])->name('admin.whitelabel.index');
        Route::post('/whitelabel-approval/{product}/approve',    [\App\Http\Controllers\Admin\AdminWhiteLabelController::class, 'approve'])->name('admin.whitelabel.approve');
        Route::post('/whitelabel-approval/{product}/reject',     [\App\Http\Controllers\Admin\AdminWhiteLabelController::class, 'reject'])->name('admin.whitelabel.reject');

        // Admin Accounts & Permissions (Manajemen Akun Admin)
        Route::get('/admin-users',                               [\App\Http\Controllers\Admin\AdminAdminUserController::class, 'index'])->name('admin.admin-users.index');
        Route::post('/admin-users',                              [\App\Http\Controllers\Admin\AdminAdminUserController::class, 'store'])->name('admin.admin-users.store');
        Route::put('/admin-users/{adminUser}',                   [\App\Http\Controllers\Admin\AdminAdminUserController::class, 'update'])->name('admin.admin-users.update');
        Route::post('/admin-users/{adminUser}/password',          [\App\Http\Controllers\Admin\AdminAdminUserController::class, 'updatePassword'])->name('admin.admin-users.password');
        Route::post('/admin-users/{adminUser}/toggle',            [\App\Http\Controllers\Admin\AdminAdminUserController::class, 'toggleActive'])->name('admin.admin-users.toggle');
        Route::delete('/admin-users/{adminUser}',                [\App\Http\Controllers\Admin\AdminAdminUserController::class, 'destroy'])->name('admin.admin-users.destroy');

        // Creator e-KYC Verification Management
        Route::get('/kyc',                  [\App\Http\Controllers\Admin\AdminKycController::class, 'index'])->name('admin.kyc.index');
        Route::get('/kyc/{kyc}',            [\App\Http\Controllers\Admin\AdminKycController::class, 'show'])->name('admin.kyc.show');
        Route::get('/kyc/{kyc}/photo/{type}', [\App\Http\Controllers\Admin\AdminKycController::class, 'photo'])->name('admin.kyc.photo');
        Route::post('/kyc/{kyc}/approve',   [\App\Http\Controllers\Admin\AdminKycController::class, 'approve'])->name('admin.kyc.approve');
        Route::post('/kyc/{kyc}/reject',    [\App\Http\Controllers\Admin\AdminKycController::class, 'reject'])->name('admin.kyc.reject');

        // Pencairan Dana (Payouts) Management
        Route::get('/payouts',                       [\App\Http\Controllers\Admin\AdminPayoutController::class, 'index'])->name('admin.payouts.index');
        Route::post('/payouts/{payout}/approve',      [\App\Http\Controllers\Admin\AdminPayoutController::class, 'approve'])->name('admin.payouts.approve');
        Route::post('/payouts/{payout}/reject',       [\App\Http\Controllers\Admin\AdminPayoutController::class, 'reject'])->name('admin.payouts.reject');
        Route::post('/payouts/{payout}/upload-proof', [\App\Http\Controllers\Admin\AdminPayoutController::class, 'uploadProof'])->name('admin.payouts.upload-proof');
    });
});

/*
|--------------------------------------------------------------------------
| Multi-Creator Marketplace Routes (Tahap 1)
|--------------------------------------------------------------------------
*/

// 1. Flash Admin (HVM Internal) - Note: existing admin uses admin.auth, we can add this for new role:super_admin
Route::middleware(['auth', 'role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
    // Verifikasi Seller & Modul Payout
    Route::resource('payouts', \App\Http\Controllers\Admin\AdminPayoutController::class);
    Route::resource('sellers', \App\Http\Controllers\Admin\AdminSellerController::class);
});

// 2. Seller Dashboard (Creator)
Route::middleware(['auth', 'role:seller'])->prefix('creator')->name('creator.')->group(function () {
    Route::get('/', fn() => redirect()->route('creator.dashboard'));
    Route::get('/dashboard', [\App\Http\Controllers\Creator\SellerController::class, 'dashboard'])->name('dashboard');
    Route::get('/ticket/profile', fn() => redirect()->route('creator.ticket.profile'));
    Route::post('/streak/claim', [\App\Http\Controllers\Creator\SellerController::class, 'claimStreakReward'])->name('streak.claim');
    Route::get('/notif', [\App\Http\Controllers\Creator\CreatorNotificationController::class, 'index'])->name('notif.index');
    Route::post('/notif/mark-all-read', [\App\Http\Controllers\Creator\CreatorNotificationController::class, 'markAllRead'])->name('notif.mark-all-read');
    Route::post('/notif/delete-all', [\App\Http\Controllers\Creator\CreatorNotificationController::class, 'deleteAll'])->name('notif.delete-all');
    Route::get('/notif/{id}/read', [\App\Http\Controllers\Creator\CreatorNotificationController::class, 'readAndRedirect'])->name('notif.read');
    Route::get('/menu', [\App\Http\Controllers\Creator\SellerController::class, 'menu'])->name('menu');
    Route::post('/push-subscription', [\App\Http\Controllers\Creator\SellerController::class, 'savePushSubscription'])->name('push.subscribe');
    Route::post('/pin/update', [\App\Http\Controllers\Creator\SellerController::class, 'updatePin'])->name('pin.update');
    Route::post('/pin/toggle-biometric', [\App\Http\Controllers\Creator\SellerController::class, 'toggleBiometric'])->name('pin.toggle-biometric');
    Route::post('/pin/verify', [\App\Http\Controllers\Creator\SellerController::class, 'verifyPin'])->name('pin.verify');
    Route::post('/pin/remove', [\App\Http\Controllers\Creator\SellerController::class, 'removePin'])->name('pin.remove');
    Route::get('/app', [\App\Http\Controllers\Creator\AppLauncherController::class, 'index'])->name('app.index');
    Route::post('/request-verification', [\App\Http\Controllers\Creator\SellerController::class, 'requestVerification'])->name('request-verification');
    Route::post('/upload-image', [\App\Http\Controllers\Admin\AdminUploadController::class, 'uploadImage'])->name('upload.image');

    // CRUD Produk
    Route::post('/products/bulk-action', [\App\Http\Controllers\Creator\SellerProductController::class, 'bulkAction'])->name('products.bulk-action');
    Route::delete('/products/destroy-all', [\App\Http\Controllers\Creator\SellerProductController::class, 'destroyAll'])->name('products.destroy-all');
    Route::patch('/products/{product}/stock', [\App\Http\Controllers\Creator\SellerProductController::class, 'updateStock'])->name('products.stock');
    Route::patch('/products/{product}/order', [\App\Http\Controllers\Creator\SellerProductController::class, 'updateOrder'])->name('products.order');
    Route::patch('/products/{product}/toggle-status', [\App\Http\Controllers\Creator\SellerProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::post('/products/scan-menu', [\App\Http\Controllers\Creator\MenuScanController::class, 'scan'])->name('products.scan-menu');
    Route::post('/products/scan-url', [\App\Http\Controllers\Creator\MenuScanController::class, 'scanUrl'])->name('products.scan-url');
    Route::post('/products/scan-lynk', [\App\Http\Controllers\Creator\MenuScanController::class, 'scanLynk'])->name('products.scan-lynk');
    Route::post('/products/bulk-import-scanned', [\App\Http\Controllers\Creator\MenuScanController::class, 'bulkImport'])->name('products.bulk-import');
    Route::resource('products', \App\Http\Controllers\Creator\SellerProductController::class);

    // AJAX: Validasi URL produk
    Route::post('/validate-link', [\App\Http\Controllers\Creator\SellerProductController::class, 'validateLink'])->name('products.validate-link');

    // CRUD Kelompok Produk
    Route::resource('groups', \App\Http\Controllers\Creator\CreatorGroupController::class);

    // CRUD Inventori Bahan Baku & Resep Menu (F&B / Cafe)
    Route::get('/inventories', [\App\Http\Controllers\Creator\MaterialController::class, 'index'])->name('inventories.index');
    Route::post('/inventories', [\App\Http\Controllers\Creator\MaterialController::class, 'store'])->name('inventories.store');
    Route::put('/inventories/{id}', [\App\Http\Controllers\Creator\MaterialController::class, 'update'])->name('inventories.update');
    Route::delete('/inventories/{id}', [\App\Http\Controllers\Creator\MaterialController::class, 'destroy'])->name('inventories.destroy');
    Route::post('/inventories/{id}/restock', [\App\Http\Controllers\Creator\MaterialController::class, 'restock'])->name('inventories.restock');
    Route::post('/inventories/recipe/{productId}', [\App\Http\Controllers\Creator\MaterialController::class, 'saveRecipe'])->name('inventories.recipe.save');

    // Legacy Aliases for /materials (with query string preservation)
    Route::any('/materials', function (\Illuminate\Http\Request $request) {
        $qs = $request->getQueryString();
        return redirect()->to('/creator/inventories' . ($qs ? '?' . $qs : ''), 301);
    })->name('materials.index');
    Route::any('/materials/{any}', function (\Illuminate\Http\Request $request) {
        $qs = $request->getQueryString();
        return redirect()->to('/creator/inventories' . ($qs ? '?' . $qs : ''), 301);
    })->where('any', '.*');

    // Pengaturan 
    Route::get('/profile', [\App\Http\Controllers\Creator\CreatorProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Creator\CreatorProfileController::class, 'update'])->name('profile.update');

    // Modul Pengaturan Bank Account & Penarikan
    Route::redirect('/payout', '/creator/payout-settings')->name('payout');
    Route::get('/payout-settings', [\App\Http\Controllers\Creator\SellerPayoutController::class, 'settings'])->name('payout.settings');
    Route::post('/payout-settings/bank', [\App\Http\Controllers\Creator\SellerPayoutController::class, 'updateBank'])->name('payout.bank.update');
    Route::post('/payout-request', [\App\Http\Controllers\Creator\SellerPayoutController::class, 'requestPayout'])->name('payout.request');
    Route::post('/payout-to-pos-deposit', [\App\Http\Controllers\Creator\SellerPayoutController::class, 'transferToPosDeposit'])->name('payout.to_pos_deposit');

    // Modul Transfer Saldo Buyle Pay Antar Akun
    Route::get('/transfer/check-user', [\App\Http\Controllers\Creator\CreatorTransferController::class, 'checkUser'])->name('transfer.check-user');
    Route::post('/transfer/verify-pin', [\App\Http\Controllers\Creator\CreatorTransferController::class, 'verifyTransferPin'])->name('transfer.verify-pin');
    Route::post('/transfer', [\App\Http\Controllers\Creator\CreatorTransferController::class, 'processTransfer'])->name('transfer.process');

    // Laporan Penjualan & Manajemen Pesanan
    Route::get('/sales-report', [\App\Http\Controllers\Creator\SellerReportController::class, 'index'])->name('sales.report');
    Route::get('/sales-report/export', [\App\Http\Controllers\Creator\SellerReportController::class, 'export'])->name('sales.report.export');
    Route::get('/sales-report/export-pos', [\App\Http\Controllers\Creator\SellerReportController::class, 'exportPos'])->name('sales.report.export_pos');
    Route::post('/sales-report/orders/{order}/update', [\App\Http\Controllers\Creator\SellerReportController::class, 'updateOrder'])->name('sales.report.update_order');
    Route::delete('/sales-report/leads/{lead}', [\App\Http\Controllers\Creator\SellerReportController::class, 'destroyLead'])->name('sales.report.destroy_lead');

    // Simple POS (Kasir Digital)
    Route::get('/pos', [\App\Http\Controllers\Creator\PosController::class, 'index'])->name('pos.index');
    Route::get('/pos/reports', [\App\Http\Controllers\Creator\PosController::class, 'reports'])->name('pos.reports');
    Route::get('/pos/export', [\App\Http\Controllers\Creator\SellerReportController::class, 'exportPos'])->name('pos.export');
    Route::get('/pos/profile', [\App\Http\Controllers\Creator\PosController::class, 'profileMenu'])->name('pos.profile');
    Route::get('/pos/settings', [\App\Http\Controllers\Creator\PosController::class, 'settings'])->name('pos.settings');
    Route::get('/pos/products', [\App\Http\Controllers\Creator\PosController::class, 'products'])->name('pos.products');
    Route::post('/pos/store', [\App\Http\Controllers\Creator\PosController::class, 'store'])->name('pos.store');
    Route::post('/pos/send-receipt', [\App\Http\Controllers\Creator\PosController::class, 'sendReceipt'])->name('pos.send-receipt');
    Route::post('/pos/cancel-pending', [\App\Http\Controllers\Creator\PosController::class, 'cancelPending'])->name('pos.cancel-pending');
    Route::post('/pos/deposit', [\App\Http\Controllers\Creator\PosController::class, 'topupDeposit'])->name('pos.deposit');
    Route::post('/pos/deposit/check', [\App\Http\Controllers\Creator\PosController::class, 'checkDeposit'])->name('pos.deposit.check');
    Route::get('/pos/closing-report', [\App\Http\Controllers\Creator\PosController::class, 'closingReport'])->name('pos.closing-report');
    Route::get('/pos/order-status/{id}', [\App\Http\Controllers\Creator\PosController::class, 'orderStatus'])->name('pos.order-status');
    Route::post('/pos/upload-logo', [\App\Http\Controllers\Creator\PosController::class, 'uploadLogo'])->name('pos.upload-logo');
    Route::post('/pos/remove-logo', [\App\Http\Controllers\Creator\PosController::class, 'removeLogo'])->name('pos.remove-logo');
    Route::post('/pos/upload-qris', [\App\Http\Controllers\Creator\PosController::class, 'uploadQris'])->name('pos.upload-qris');
    Route::post('/pos/remove-qris', [\App\Http\Controllers\Creator\PosController::class, 'removeQris'])->name('pos.remove-qris');
    Route::post('/pos/upload-banner', [\App\Http\Controllers\Creator\PosController::class, 'uploadBanner'])->name('pos.upload-banner');
    Route::post('/pos/remove-banner', [\App\Http\Controllers\Creator\PosController::class, 'removeBanner'])->name('pos.remove-banner');
    Route::post('/pos/update-settings', [\App\Http\Controllers\Creator\PosController::class, 'updateSettings'])->name('pos.update-settings');
    Route::get('/pos/cashiers', [\App\Http\Controllers\Creator\PosController::class, 'getCashiers'])->name('pos.cashiers');
    Route::post('/pos/cashiers', [\App\Http\Controllers\Creator\PosController::class, 'saveCashier'])->name('pos.cashiers.save');
    Route::delete('/pos/cashiers/{id}', [\App\Http\Controllers\Creator\PosController::class, 'deleteCashier'])->name('pos.cashiers.delete');
    Route::post('/pos/cashiers/{id}/toggle', [\App\Http\Controllers\Creator\PosController::class, 'toggleCashier'])->name('pos.cashiers.toggle');
    Route::post('/pos/quick-product', [\App\Http\Controllers\Creator\PosController::class, 'quickProduct'])->name('pos.quick-product');
    Route::post('/pos/quick-category', [\App\Http\Controllers\Creator\PosController::class, 'quickCategory'])->name('pos.quick-category');
    Route::post('/pos/verify-pin', [\App\Http\Controllers\Creator\PosController::class, 'verifyPin'])->name('pos.verify-pin');
    Route::post('/pos/set-pin', [\App\Http\Controllers\Creator\PosController::class, 'setPin'])->name('pos.set-pin');
    Route::post('/pos/forgot-pin/send-otp', [\App\Http\Controllers\Creator\PosController::class, 'sendForgotPinOtp'])->name('pos.forgot-pin.send-otp');
    Route::post('/pos/forgot-pin/reset', [\App\Http\Controllers\Creator\PosController::class, 'resetPinWithOtp'])->name('pos.forgot-pin.reset');
    Route::post('/pos/push/subscribe', [\App\Http\Controllers\Creator\PosController::class, 'savePushSubscription'])->name('pos.push.subscribe');
    Route::post('/pos/push/test', [\App\Http\Controllers\Creator\PosController::class, 'testPushNotification'])->name('pos.push.test');
    Route::get('/pos/notifications/check', [\App\Http\Controllers\Creator\PosController::class, 'checkNewNotifications'])->withoutMiddleware(['auth', 'role:seller,pos_cashier'])->name('pos.notifications.check');
    Route::post('/pos/order/{id}/mark-paid', [\App\Http\Controllers\Creator\PosController::class, 'markOrderPaid'])->name('pos.order.mark-paid');
    Route::post('/pos/order/{id}/mark-completed', [\App\Http\Controllers\Creator\PosController::class, 'markOrderCompleted'])->name('pos.order.mark-completed');
    Route::get('/pos/live-orders', [\App\Http\Controllers\Creator\PosController::class, 'getLiveOrders'])->name('pos.live-orders');
    Route::get('/pos/order/{id}/detail', [\App\Http\Controllers\Creator\PosController::class, 'getOrderDetail'])->name('pos.order.detail');
    Route::post('/pos/heartbeat', [\App\Http\Controllers\Creator\PosController::class, 'heartbeat'])->name('pos.heartbeat');
    Route::get('/pos/csrf-token', [\App\Http\Controllers\Creator\PosController::class, 'csrfToken'])->name('pos.csrf-token');
    Route::post('/pos/sync-offline', [\App\Http\Controllers\Creator\PosController::class, 'syncOfflineOrders'])->name('pos.sync-offline');

    // Realtime Stats API (AJAX polling for dashboard)
    Route::get('/stats/realtime', [\App\Http\Controllers\Creator\SellerController::class, 'realtimeStats'])->name('stats.realtime');

    // Membership Plans
    Route::get('/membership', [\App\Http\Controllers\Creator\SellerController::class, 'membership'])->name('membership');

    // Ticket Gate Scanner & Attendance Data
    Route::get('/event-attendance', [\App\Http\Controllers\TicketScannerController::class, 'index'])->name('ticket.scanner');
    Route::post('/scanner/switch-mode', [\App\Http\Controllers\TicketScannerController::class, 'switchViewMode'])->name('ticket.scanner.switch-mode');
    Route::get('/ticketing/profile', [\App\Http\Controllers\TicketScannerController::class, 'profileMenu'])->name('ticket.profile');
    Route::get('/scanner', fn() => redirect()->route('creator.ticket.scanner'))->name('scanner.index');
    Route::post('/scanner/verify', [\App\Http\Controllers\TicketScannerController::class, 'verify'])->name('ticket.scanner.verify');
    Route::post('/scanner/toggle-checkin/{ticket}', [\App\Http\Controllers\TicketScannerController::class, 'toggleCheckin'])->name('ticket.scanner.toggle-checkin');
    Route::get('/scanner/export', [\App\Http\Controllers\TicketScannerController::class, 'exportCsv'])->name('ticket.scanner.export');
    Route::get('/scanner/export-wristbands-pdf', [\App\Http\Controllers\TicketScannerController::class, 'exportWristbandsPdf'])->name('ticket.scanner.export-wristbands-pdf');
    Route::post('/scanner/reset-gate-key/{product}', [\App\Http\Controllers\TicketScannerController::class, 'resetGateKey'])->name('ticket.scanner.reset-gate-key');
    Route::post('/scanner/toggle-gate-enabled/{product}', [\App\Http\Controllers\TicketScannerController::class, 'toggleGateEnabled'])->name('ticket.scanner.toggle-gate-enabled');
    Route::post('/scanner/update-schedule/{product}', [\App\Http\Controllers\TicketScannerController::class, 'updateGateSchedule'])->name('ticket.scanner.update-schedule');
    Route::post('/scanner/extend-gate/{product}', [\App\Http\Controllers\TicketScannerController::class, 'quickExtendGate'])->name('ticket.scanner.extend-gate');
    Route::post('/scanner/toggle-bypass/{product}', [\App\Http\Controllers\TicketScannerController::class, 'toggleGateBypass'])->name('ticket.scanner.toggle-bypass');
    Route::post('/scanner/update-pin/{product}', [\App\Http\Controllers\TicketScannerController::class, 'updateGatePin'])->name('ticket.scanner.update-pin');
    // Tiket OTS (On-The-Spot / Kasir Loket)
    Route::post('/scanner/ots-order', [\App\Http\Controllers\TicketScannerController::class, 'storeOtsOrder'])->name('ticket.scanner.ots.order');
    Route::get('/scanner/ots-orders', [\App\Http\Controllers\TicketScannerController::class, 'getOtsOrders'])->name('ticket.scanner.ots.orders');
    // Bank / Payout Account (dari halaman event-attendance)
    Route::post('/event-attendance/bank', [\App\Http\Controllers\TicketScannerController::class, 'updateBankAccount'])->name('ticket.bank.update');
    // Ticket Detail JSON (untuk modal)
    Route::get('/scanner/ticket-detail/{ticket}', [\App\Http\Controllers\TicketScannerController::class, 'ticketDetail'])->name('creator.ticket.scanner.detail');
    // Gate Staff CRUD (Creator only)
    Route::get('/scanner/check-staff-username', [\App\Http\Controllers\GateStaffController::class, 'checkUsername'])->name('ticket.scanner.staff.check-username');
    Route::get('/scanner/all-staff', [\App\Http\Controllers\GateStaffController::class, 'allStaff'])->name('ticket.scanner.staff.all');
    Route::get('/scanner/staff/{product}', [\App\Http\Controllers\GateStaffController::class, 'index'])->name('ticket.scanner.staff.index');
    Route::post('/scanner/staff/{product}', [\App\Http\Controllers\GateStaffController::class, 'store'])->name('ticket.scanner.staff.store');
    Route::put('/scanner/staff/{product}/{gateStaff}', [\App\Http\Controllers\GateStaffController::class, 'toggle'])->name('ticket.scanner.staff.toggle');
    Route::delete('/scanner/staff/{product}/{gateStaff}', [\App\Http\Controllers\GateStaffController::class, 'destroy'])->name('ticket.scanner.staff.destroy');

    // Creator e-KYC Verification
    Route::get('/kyc',              [\App\Http\Controllers\Creator\CreatorKycController::class, 'index'])->name('kyc.index');
    Route::get('/kyc/status',       [\App\Http\Controllers\Creator\CreatorKycController::class, 'status'])->name('kyc.status');
    Route::post('/kyc/parse-nik',   [\App\Http\Controllers\Creator\CreatorKycController::class, 'parseNik'])->name('kyc.parse-nik');
    Route::post('/kyc/extract-ktp', [\App\Http\Controllers\Creator\CreatorKycController::class, 'extractKtp'])->name('kyc.extract-ktp');
    Route::post('/kyc/submit',      [\App\Http\Controllers\Creator\CreatorKycController::class, 'submit'])->name('kyc.submit');


    // ── Link in Bio ──────────────────────────────────────────────────────
    Route::get('/bio',          [\App\Http\Controllers\Creator\CreatorBioController::class, 'index'])->name('bio.index');
    Route::post('/bio/role',    [\App\Http\Controllers\Creator\CreatorBioController::class, 'setRole'])->name('bio.set-role');
    Route::post('/bio/theme',   [\App\Http\Controllers\Creator\CreatorBioController::class, 'saveTheme'])->name('bio.save-theme');
    Route::post('/bio/profile', [\App\Http\Controllers\Creator\CreatorBioController::class, 'saveProfile'])->name('bio.save-profile');
    Route::post('/bio/blocks',  [\App\Http\Controllers\Creator\CreatorBioController::class, 'storeBlock'])->name('bio.blocks.store');
    Route::put('/bio/blocks/{block}', [\App\Http\Controllers\Creator\CreatorBioController::class, 'updateBlock'])->name('bio.blocks.update');
    Route::delete('/bio/blocks/destroy-all-custom-products', [\App\Http\Controllers\Creator\CreatorBioController::class, 'destroyAllCustomProducts'])->name('bio.blocks.destroy-all-custom-products');
    Route::delete('/bio/blocks/{block}', [\App\Http\Controllers\Creator\CreatorBioController::class, 'destroyBlock'])->name('bio.blocks.destroy');
    Route::patch('/bio/blocks/{block}/toggle', [\App\Http\Controllers\Creator\CreatorBioController::class, 'toggleBlock'])->name('bio.blocks.toggle');
    Route::post('/bio/blocks/reorder', [\App\Http\Controllers\Creator\CreatorBioController::class, 'reorderBlocks'])->name('bio.blocks.reorder');
    Route::post('/bio/scrape-url', [\App\Http\Controllers\Creator\CreatorBioController::class, 'scrapeUrl'])->name('bio.scrape-url');
    Route::get('/bio/tiktok-oembed', [\App\Http\Controllers\Creator\CreatorBioController::class, 'tiktokOembed'])->name('bio.tiktok-oembed');

    // ── Buyle Automation Reply (Instagram Auto DM & Comment) ─────────────
    Route::prefix('automation-reply')->name('automation-reply.')->group(function () {
        Route::get('/',                 [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'index'])->name('index');
        Route::get('/connect',          [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'connect'])->name('connect');
        Route::get('/callback',         [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'callback'])->name('callback');
        Route::post('/disconnect',      [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'disconnect'])->name('disconnect');
        Route::post('/refresh-token',   [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'refreshToken'])->name('refresh-token');
        Route::post('/sync-webhooks',   [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'syncWebhooks'])->name('sync-webhooks');
        Route::post('/campaigns',       [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'storeCampaign'])->name('campaigns.store');
        Route::put('/campaigns/{id}',   [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'updateCampaign'])->name('campaigns.update');
        Route::patch('/campaigns/{id}/toggle', [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'toggleCampaign'])->name('campaigns.toggle');
        Route::delete('/campaigns/{id}', [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'destroyCampaign'])->name('campaigns.destroy');
        Route::post('/simulation',      [\App\Http\Controllers\Creator\InstagramAutomationController::class, 'testSimulation'])->name('simulation');
    });

    // Custom Domain Search & Purchase (WhoisJSON & Midtrans)
    Route::post('/domain/check',    [\App\Http\Controllers\Creator\CreatorDomainController::class, 'checkAvailability'])->name('domain.check')->middleware('throttle:domain-check');
    Route::post('/domain/checkout', [\App\Http\Controllers\Creator\CreatorDomainController::class, 'checkout'])->name('domain.checkout')->middleware('throttle:checkout-limit');

    // ── Wedding Hub / Undangan Digital ─────────────────────────────────────
    Route::prefix('wedding')->name('wedding.')->group(function () {
        Route::get('/',              [\App\Http\Controllers\Creator\WeddingController::class, 'index'])->name('index');
        Route::post('/info',         [\App\Http\Controllers\Creator\WeddingController::class, 'updateInfo'])->name('update-info');
        Route::post('/theme',        [\App\Http\Controllers\Creator\WeddingController::class, 'updateTheme'])->name('theme.update');
        Route::post('/guest',        [\App\Http\Controllers\Creator\WeddingController::class, 'storeGuest'])->name('guest.store');
        Route::post('/guest/import', [\App\Http\Controllers\Creator\WeddingController::class, 'importGuests'])->name('guest.import');
        Route::delete('/guest/{guest}', [\App\Http\Controllers\Creator\WeddingController::class, 'destroyGuest'])->name('guest.destroy');
        Route::post('/guest/checkin',   [\App\Http\Controllers\Creator\WeddingController::class, 'checkinGuest'])->name('guest.checkin');
        Route::post('/envelope',     [\App\Http\Controllers\Creator\WeddingController::class, 'updateEnvelope'])->name('update-envelope');
        Route::get('/panic-pdf',     [\App\Http\Controllers\Creator\WeddingController::class, 'exportPdf'])->name('panic-pdf');
        Route::delete('/wish/{wish}',   [\App\Http\Controllers\Creator\WeddingController::class, 'destroyWish'])->name('wish.destroy');
        Route::post('/calculate-price', [\App\Http\Controllers\Creator\WeddingController::class, 'calculatePrice'])->name('calculate-price');
        Route::post('/order-couple',    [\App\Http\Controllers\Creator\WeddingController::class, 'orderCouple'])->name('order-couple');
        Route::post('/{wedding}/snap-token', [\App\Http\Controllers\Creator\WeddingController::class, 'getPendingWeddingSnapToken'])->name('pending-snap-token');
        Route::post('/payment-success/{wedding}', [\App\Http\Controllers\Creator\WeddingController::class, 'paymentSuccess'])->name('payment-success');
        // Photobooth custom frame & photo management
        Route::post('/photobooth-frame',          [\App\Http\Controllers\Creator\WeddingController::class, 'uploadPhotoboothFrame'])->name('photobooth-frame.upload');
        Route::delete('/photobooth-frame/{index}',[\App\Http\Controllers\Creator\WeddingController::class, 'deletePhotoboothFrame'])->name('photobooth-frame.delete');
        Route::delete('/photobooth-photo/{index}',[\App\Http\Controllers\Creator\WeddingController::class, 'deletePhotoboothPhoto'])->name('photobooth-photo.delete');
    });
});

// Meta Compliance Legal Pages
Route::view('/privacy-policy', 'legal.privacy')->name('legal.privacy');
Route::view('/terms-of-service', 'legal.privacy')->name('legal.terms');
Route::view('/data-deletion', 'legal.privacy')->name('legal.data-deletion');

// Diagnostic sementara — cek App ID aktif & OAuth URL yang akan dibuka
Route::get('/debug-meta-oauth', function () {
    $appId     = \App\Services\MetaConfigService::getAppId();
    $appSecret = \App\Services\MetaConfigService::getAppSecret();
    $redirectUri = route('creator.automation-reply.callback');
    $oauthUrl  = \App\Services\MetaConfigService::getOAuthDialogUrl($redirectUri);
    return response()->json([
        'app_id'       => $appId,
        'secret_set'   => !empty($appSecret) ? 'YES (' . strlen($appSecret) . ' chars)' : 'NO (empty!)',
        'redirect_uri' => $redirectUri,
        'oauth_url'    => $oauthUrl,
        'db_app_id'    => \App\Models\Setting::where('key','instagram_app_id')->value('value'),
    ]);
});

// Shortcut OAuth callback
Route::get('/auth/instagram/callback', function () {
    return redirect()->route('creator.automation-reply.callback', request()->all());
});

// Short Link Direct Checkout Tracking
Route::get('/c/{code}', [\App\Http\Controllers\ShortLinkRedirectController::class, 'redirect'])->name('shortlink.redirect');

// Webhook Meta Instagram Receiver & Handshake
Route::get('/api/webhooks/instagram',  [\App\Http\Controllers\Webhook\InstagramWebhookController::class, 'verify'])->name('webhooks.instagram.verify');
Route::post('/api/webhooks/instagram', [\App\Http\Controllers\Webhook\InstagramWebhookController::class, 'handle'])->name('webhooks.instagram.handle');
Route::get('/webhooks/instagram',      [\App\Http\Controllers\Webhook\InstagramWebhookController::class, 'verify']);
Route::post('/webhooks/instagram',     [\App\Http\Controllers\Webhook\InstagramWebhookController::class, 'handle']);
 
// Shortcut /app redirect ke creator app launcher
Route::get('/app', function () {
    return redirect()->route('creator.app.index');
})->middleware('auth');

// 3. Buyer Dashboard
Route::middleware(['auth', 'role:buyer'])->prefix('buyer')->name('buyer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Buyer\BuyerController::class, 'dashboard'])->name('dashboard');

    // Riwayat Pembelian & Akses File/Link (hanya order milik buyer)
    Route::get('/orders', [\App\Http\Controllers\Buyer\BuyerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [\App\Http\Controllers\Buyer\BuyerOrderController::class, 'show'])->name('orders.show');

    // Akses produk digital (verifikasi kepemilikan order, redirect ke link)
    Route::get('/access-product/{product}', [\App\Http\Controllers\Buyer\BuyerOrderController::class, 'accessProduct'])->name('access.product');
});

// ── Public Bio Link Page - MUST be last route (/username)
// Reserved slugs are blocked in BioPageController

// Theme 5 dedicated Buyer Auth (Google-only) & Buyer Portal: /{username}/daftar, /masuk, /pembeli
Route::get('/{username}/daftar', [\App\Http\Controllers\BioBuyerController::class, 'register'])
    ->name('bio.auth.register')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::get('/{username}/masuk', [\App\Http\Controllers\BioBuyerController::class, 'login'])
    ->name('bio.auth.login')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::get('/{username}/pembeli', [\App\Http\Controllers\BioBuyerController::class, 'portal'])
    ->name('bio.buyer.portal')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::post('/{username}/pembeli/profil', [\App\Http\Controllers\BioBuyerController::class, 'updateProfile'])
    ->name('bio.buyer.profile.update')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::get('/{username}/pembeli/pesanan/{order}', [\App\Http\Controllers\BioBuyerController::class, 'showOrder'])
    ->name('bio.buyer.order.show')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::post('/{username}/pembeli/pesanan/{order}/selesai', [\App\Http\Controllers\BioBuyerController::class, 'completeOrder'])
    ->name('bio.buyer.order.complete')
    ->where('username', '[a-zA-Z0-9_\-]+');

// Theme 5 dedicated Cart, Checkout & Payment pages: /{username}/keranjang, /{username}/checkout
Route::get('/{username}/keranjang', [\App\Http\Controllers\BioCheckoutController::class, 'cart'])
    ->name('bio.cart.index')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::get('/{username}/checkout', [\App\Http\Controllers\BioCheckoutController::class, 'checkout'])
    ->name('bio.checkout.index')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::post('/{username}/checkout', [\App\Http\Controllers\BioCheckoutController::class, 'store'])
    ->name('bio.checkout.store')
    ->middleware('throttle:checkout-limit')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::get('/{username}/checkout/selesai/{order}', [\App\Http\Controllers\BioCheckoutController::class, 'finish'])
    ->name('bio.checkout.finish')
    ->where('username', '[a-zA-Z0-9_\-]+');

// Products listing page: /{username}/produk
Route::get('/{username}/produk', [\App\Http\Controllers\BioProductsPageController::class, 'index'])
    ->name('bio.products.page')
    ->where('username', '[a-zA-Z0-9_\-]+');

// Product detail page: /{username}/produk/{identifier}
Route::get('/{username}/produk/{identifier}', [\App\Http\Controllers\BioProductController::class, 'show'])
    ->name('bio.product.show')
    ->where('username', '[a-zA-Z0-9_\-]+');

// Legacy alias: /{username}/p/{identifier}
Route::get('/{username}/p/{identifier}', [\App\Http\Controllers\BioProductController::class, 'show'])
    ->where('username', '[a-zA-Z0-9_\-]+');

// Contact page: /{username}/kontak
Route::get('/{username}/kontak', [\App\Http\Controllers\BioContactPageController::class, 'show'])
    ->name('bio.contact.page')
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::get('/{username}/contact', [\App\Http\Controllers\BioContactPageController::class, 'show'])
    ->where('username', '[a-zA-Z0-9_\-]+');

Route::post('/{username}/contact/lead', [\App\Http\Controllers\BioContactPageController::class, 'storeLead'])
    ->name('bio.contact.lead')
    ->where('username', '[a-zA-Z0-9_\-]+');

// ── Wedding Landing & Public Routes ───────────────────────────────────────
Route::get('/wedding', [\App\Http\Controllers\WeddingPublicController::class, 'landing'])->name('wedding.landing');

Route::prefix('wedding/{slug}')->group(function () {
    Route::get('/',                             [\App\Http\Controllers\WeddingPublicController::class, 'show'])->name('wedding.show');
    Route::get('/photobooth',                   [\App\Http\Controllers\WeddingPublicController::class, 'photobooth'])->name('wedding.photobooth');
    Route::post('/photobooth/save',              [\App\Http\Controllers\WeddingPublicController::class, 'savePhotoboothPhoto'])->name('wedding.photobooth.save');
    Route::post('/wish',                        [\App\Http\Controllers\WeddingPublicController::class, 'submitWish'])->name('wedding.wish');
    Route::post('/gift',                        [\App\Http\Controllers\WeddingPublicController::class, 'submitGift'])->name('wedding.gift');
    Route::post('/envelope/snap-token',          [\App\Http\Controllers\WeddingPublicController::class, 'getEnvelopeSnapToken'])->name('wedding.envelope.snap');
    Route::post('/envelope/cancel',              [\App\Http\Controllers\WeddingPublicController::class, 'cancelEnvelope'])->name('wedding.envelope.cancel');
    Route::match(['get', 'post'], '/buku-tamu', [\App\Http\Controllers\WeddingPublicController::class, 'reception'])->name('wedding.reception');
    Route::post('/buku-tamu/checkin',           [\App\Http\Controllers\WeddingPublicController::class, 'submitReceptionCheckin'])->name('wedding.reception.checkin');
});

// Backward compatibility redirect: /w/{slug} -> /wedding/{slug}
Route::get('/w/{slug}', function ($slug) {
    return redirect()->to(url('/wedding/' . $slug . (request()->getQueryString() ? '?' . request()->getQueryString() : '')));
});
Route::get('/w/{slug}/photobooth', function ($slug) {
    return redirect()->to(url('/wedding/' . $slug . '/photobooth' . (request()->getQueryString() ? '?' . request()->getQueryString() : '')));
});
Route::match(['get', 'post'], '/w/{slug}/buku-tamu', function ($slug) {
    return redirect()->to(url('/wedding/' . $slug . '/buku-tamu' . (request()->getQueryString() ? '?' . request()->getQueryString() : '')));
});

Route::get('/{username}', [\App\Http\Controllers\BioPageController::class, 'show'])
    ->name('bio.public')
    ->where('username', '[a-zA-Z0-9_\-]+');
