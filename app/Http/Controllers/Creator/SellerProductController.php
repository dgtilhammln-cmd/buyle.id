<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Http\Requests\Creator\StoreProductRequest;
use App\Http\Requests\Creator\UpdateProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\DigitalLinkValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SellerProductController extends Controller
{
    use \App\Http\Controllers\Admin\HandlesImageUpload;

    public function __construct(private readonly DigitalLinkValidator $linkValidator) {}

    /**
     * Daftar produk milik seller ini.
     */
    public function index(Request $request)
    {
        $seller = auth()->user();

        // Jika mencoba mengelola/menambah produk via ticketing tanpa e-KYC, auto-redirect ke halaman verifikasi KYC
        if ($request->input('from') === 'ticketing' && !$seller->isKycVerified()) {
            return redirect()->route('creator.kyc.index')
                ->with('error', 'Akun Creator Anda wajib diverifikasi e-KYC terlebih dahulu untuk mengelola tiket event.');
        }

        $search = $request->input('search', $request->input('q'));
        $status = $request->input('status');
        $type   = $request->input('type');
        $isPos  = $request->input('from') === 'pos';

        $baseQuery = Product::where('seller_id', $seller->id);

        // Jika diakses dari POS Kasir (?from=pos), filter ketat hanya produk tipe makanan / kuliner (F&B) atau fisik non-digital
        if ($isPos) {
            $baseQuery->where(function ($q) {
                $q->whereIn('product_type', ['makanan', 'physical'])
                  ->orWhereHas('category', function ($catQ) {
                      $catQ->where('name', 'like', '%makanan%')
                           ->orWhere('slug', 'like', '%makanan%');
                  });
            });
        }

        $totalCount    = (clone $baseQuery)->count();
        $activeCount   = (clone $baseQuery)->where('is_active', true)->count();
        $archivedCount = (clone $baseQuery)->where('is_active', false)->count();

        $products = (clone $baseQuery)
            ->with('category:id,name', 'variantOptions.values')
            ->when($search, function($q, $s) {
                $q->where(function($sub) use ($s) {
                    $sub->where('name', 'like', "%{$s}%")
                        ->orWhere('slug', 'like', "%{$s}%")
                        ->orWhere('short_desc', 'like', "%{$s}%");
                });
            })
            ->when($status === 'active', fn($q) => $q->where('is_active', true))
            ->when($status === 'archived', fn($q) => $q->where('is_active', false))
            ->when($type, fn($q, $t) => $q->where('product_type', $t))
            ->orderBy('order', 'asc')
            ->latest('id')
            ->paginate(50)
            ->withQueryString();

        return view('creator.products.index', compact('products', 'totalCount', 'activeCount', 'archivedCount'));
    }

    /**
     * Form tambah produk baru.
     */
    public function create()
    {
        // Cegah pembuatan produk tiket event jika creator belum lolos verifikasi e-KYC
        if ((request('from') === 'ticketing' || request('type') === 'ticket' || request('product_type') === 'ticket') && !auth()->user()->isKycVerified()) {
            return redirect()->route('creator.kyc.index')
                ->with('error', 'Akun Creator Anda wajib diverifikasi e-KYC terlebih dahulu sebelum membuat produk tiket event.');
        }

        $groups         = \App\Models\CreatorProductGroup::where('seller_id', auth()->id())->where('is_active', true)->orderBy('order')->get(['id', 'name']);
        $categories     = ProductCategory::where('is_active', true)->with('subCategories:id,category_id,name')->orderBy('order', 'asc')->orderBy('name', 'asc')->get(['id', 'name', 'tab']);
        $allowedDomains = DigitalLinkValidator::getAllowedDomains();

        return view('creator.products.create', compact('groups', 'categories', 'allowedDomains'));
    }

    /**
     * Simpan produk baru. URL divalidasi otomatis via StoreProductRequest.
     */
    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        // Handle thumbnail → auto WebP 800x800 @82%
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $data['image'] = $this->storeWebP($request->file('image'), 'products', 800, 800, 82);
        } elseif (!empty($request->input('scraped_image_url'))) {
            $scrapedUrl = $request->input('scraped_image_url');
            // Auto-download external image to local storage
            if (str_starts_with($scrapedUrl, 'http')) {
                $data['image'] = \App\Services\ImageDownloader::downloadAndCompress($scrapedUrl, 'products');
            } else {
                $data['image'] = $scrapedUrl;
            }
        }

        // Handle poster landscape (og_image) → auto WebP OG 1200x630 @82%
        if ($request->hasFile('og_image') && $request->file('og_image')->isValid()) {
            $data['og_image'] = $this->storeOgWebP($request->file('og_image'), 'products/posters', 82);
        }

        // Handle gallery (opsional, maks 6) → auto WebP 900x900 @80%
        unset($data['gallery']);
        $galleryFiles = collect($request->file('gallery', []))->filter(fn($f) => $f && $f->isValid());
        if ($galleryFiles->isNotEmpty()) {
            $galleryPaths = [];
            foreach ($galleryFiles as $gFile) {
                $galleryPaths[] = $this->storeWebP($gFile, 'products/gallery', 900, 900, 80);
            }
            $data['gallery'] = $galleryPaths;
        } elseif (!empty($request->input('scraped_gallery_urls'))) {
            $scrapedGalleries = json_decode($request->input('scraped_gallery_urls'), true);
            if (is_array($scrapedGalleries)) {
                // Auto-download each gallery image to local storage
                $downloadedGallery = [];
                foreach (array_slice($scrapedGalleries, 0, 6) as $gUrl) {
                    if (str_starts_with((string)$gUrl, 'http')) {
                        $downloadedGallery[] = \App\Services\ImageDownloader::downloadAndCompress($gUrl, 'products/gallery');
                    } else {
                        $downloadedGallery[] = $gUrl;
                    }
                }
                $data['gallery'] = $downloadedGallery;
            } else {
                $data['gallery'] = [];
            }
        } else {
            $data['gallery'] = [];
        }

        // Produk type: ticket, physical, makanan, service, atau external_link
        $data['seller_id']    = auth()->id();
        $pt = $request->input('product_type');
        $validTypes = ['digital', 'physical', 'makanan', 'service', 'ticket', 'external_link'];
        $data['product_type'] = in_array($pt, $validTypes) ? $pt : 'physical';

        if ($data['product_type'] === 'ticket' && !auth()->user()->isKycVerified()) {
            return redirect()->route('creator.kyc.index')
                ->with('error', 'Untuk membuat produk tipe Tiket Event, akun Creator Anda wajib terverifikasi e-KYC terlebih dahulu.');
        }

        $data['stock']        = ($request->has('stock') && $request->input('stock') !== null && $request->input('stock') !== '') ? (int) $request->input('stock') : null;
        $data['weight']       = (int) ($data['weight'] ?? 0);
        $data['length']       = (float) ($data['length'] ?? 0);
        $data['width']        = (float) ($data['width'] ?? 0);
        $data['height']       = (float) ($data['height'] ?? 0);
        $data['volume']       = (float) ($data['volume'] ?? 0);

        if (empty($data['short_desc'])) {
            $data['short_desc'] = Str::limit(strip_tags($data['description'] ?? $data['name']), 150);
        }

        // Handle Exclusive Creator custom rating & sold_count
        if (auth()->user()->creatorProfile?->is_exclusive) {
            if ($request->has('rating') && $request->input('rating') !== null && $request->input('rating') !== '') {
                $data['rating'] = (float) $request->input('rating');
            }
            if ($request->has('sold_count') && $request->input('sold_count') !== null && $request->input('sold_count') !== '') {
                $data['sold_count'] = (int) $request->input('sold_count');
            }
        }

        // Handle White Label status (hanya untuk produk non-tiket)
        if ($data['product_type'] === 'ticket') {
            $data['is_whitelabel'] = false;
            $data['whitelabel_approval_status'] = 'none';
        } else {
            $data['is_whitelabel'] = $request->boolean('is_whitelabel');
            $data['whitelabel_approval_status'] = $data['is_whitelabel'] ? 'pending' : 'none';
        }

        // Handle Pricing Type & Prices
        $data['pricing_type'] = $data['pricing_type'] ?? 'fixed';
        if ($data['pricing_type'] === 'free') {
            $data['price'] = 0;
            $data['sale_price'] = null;
        } elseif ($data['pricing_type'] === 'traktir') {
            $data['price'] = (float)($data['traktir_unit_price'] ?? 10000);
            $data['sale_price'] = null;
        } elseif ($data['pricing_type'] === 'pay_what_you_want') {
            $data['price'] = (float)($data['pwyw_min_price'] ?? 0);
            $data['sale_price'] = null;
        }

        // Handle Syarat Klaim Produk Gratis (hanya aktif jika harga = 0 atau tipe gratis)
        $effectivePrice = isset($data['sale_price']) && $data['sale_price'] !== null && $data['sale_price'] !== ''
            ? (float) $data['sale_price']
            : (float) ($data['price'] ?? 0);

        if ($data['pricing_type'] === 'free' || $effectivePrice <= 0 || $data['product_type'] === 'ticket') {
            $data['require_follow_join'] = $request->boolean('require_follow_join');
            $data['require_screenshot_proof'] = $data['require_follow_join'] ? $request->boolean('require_screenshot_proof') : false;

            $customReqs = $request->input('custom_free_requirements');
            if (is_string($customReqs)) {
                $customReqs = json_decode($customReqs, true);
            }
            $cleanReqs = [];
            if ($data['require_follow_join'] && is_array($customReqs)) {
                foreach ($customReqs as $cr) {
                    $url = trim($cr['url'] ?? '');
                    if (!empty($url)) {
                        $cleanReqs[] = [
                            'platform' => trim($cr['platform'] ?? 'website'),
                            'url'      => $url,
                            'label'    => trim($cr['label'] ?? ''),
                            'action'   => trim($cr['action'] ?? ''),
                        ];
                    }
                }
            }
            $data['custom_free_requirements'] = $data['require_follow_join'] ? $cleanReqs : null;

            if (!empty($cleanReqs)) {
                foreach ($cleanReqs as $cr) {
                    $plat = $cr['platform'];
                    if ($plat === 'instagram' && empty($data['follow_instagram_url'])) $data['follow_instagram_url'] = $cr['url'];
                    if ($plat === 'tiktok' && empty($data['follow_tiktok_url'])) $data['follow_tiktok_url'] = $cr['url'];
                    if ($plat === 'x' && empty($data['follow_x_url'])) $data['follow_x_url'] = $cr['url'];
                    if ($plat === 'youtube' && empty($data['follow_youtube_url'])) $data['follow_youtube_url'] = $cr['url'];
                    if (($plat === 'whatsapp_channel' || $plat === 'whatsapp_group') && empty($data['join_whatsapp_url'])) $data['join_whatsapp_url'] = $cr['url'];
                    if (($plat === 'telegram_channel' || $plat === 'telegram_group') && empty($data['join_telegram_url'])) $data['join_telegram_url'] = $cr['url'];
                    if ($plat === 'discord' && empty($data['join_discord_url'])) $data['join_discord_url'] = $cr['url'];
                }
            }

            $data['social_follow_url']   = $data['require_follow_join'] ? $request->input('social_follow_url') : null;
            $data['community_join_url']  = $data['require_follow_join'] ? $request->input('community_join_url') : null;
        } else {
            $data['require_follow_join'] = false;
            $data['require_screenshot_proof'] = false;
            $data['custom_free_requirements'] = null;
            $data['social_follow_url']   = null;
            $data['community_join_url']  = null;
        }

        // Pajak tiket (Pajak Daerah / Hiburan / PPN / Multi-Pajak)
        $isTicketType = ($data['product_type'] === 'ticket') 
            || in_array($data['product_type'] ?? '', ['ticket', 'event', 'webinar', 'workshop', 'wisata']) 
            || !empty($data['event_date']);
        if ($isTicketType) {
            $data['tax_enabled'] = $request->boolean('tax_enabled');

            // Multi-tax list parsing
            $rawTaxes = $request->input('ticket_taxes', []);
            if (is_string($rawTaxes)) {
                $rawTaxes = json_decode($rawTaxes, true) ?: [];
            }
            $cleanTaxes = [];
            $totalRate = 0.0;
            $taxNames = [];

            if ($data['tax_enabled'] && is_array($rawTaxes)) {
                foreach ($rawTaxes as $tItem) {
                    if (is_array($tItem) && !empty($tItem['name']) && isset($tItem['rate'])) {
                        $tName = trim((string)$tItem['name']);
                        $tRate = (float)$tItem['rate'];
                        if ($tName !== '' && $tRate >= 0) {
                            $cleanTaxes[] = [
                                'name' => $tName,
                                'rate' => $tRate,
                            ];
                            $totalRate += $tRate;
                            $taxNames[] = $tName . ' (' . ($tRate + 0) . '%)';
                        }
                    }
                }
            }

            // Fallback backward compatibility jika form mengirim format single tax lawas
            if ($data['tax_enabled'] && empty($cleanTaxes) && $request->filled('tax_rate')) {
                $legacyName = $request->input('tax_name') ?: 'Pajak Daerah / Hiburan';
                $legacyRate = (float)$request->input('tax_rate', 0);
                if ($legacyRate > 0) {
                    $cleanTaxes[] = [
                        'name' => $legacyName,
                        'rate' => $legacyRate,
                    ];
                    $totalRate = $legacyRate;
                    $taxNames[] = $legacyName;
                }
            }

            $data['ticket_taxes'] = $data['tax_enabled'] ? $cleanTaxes : null;
            $data['tax_rate']     = $data['tax_enabled'] ? $totalRate : 0;
            $data['tax_name']     = $data['tax_enabled'] ? (!empty($taxNames) ? implode(' + ', $taxNames) : 'Pajak Tiket') : null;

            // Pengaturan Tiket OTS (On-The-Spot)
            $data['ots_enabled'] = $request->boolean('ots_enabled');
            $data['ots_price']   = $request->filled('ots_price') ? (float) $request->input('ots_price') : null;
            $data['ots_quota']   = $request->filled('ots_quota') ? (int) $request->input('ots_quota') : null;

            // Bundling multi-tiket level produk (default 1 pax)
            $data['ticket_pax']  = max(1, (int) ($request->input('ticket_pax', 1)));
            $data['custom_fields'] = $data['custom_fields'] ?? null;
        } else {
            $data['tax_enabled']  = false;
            $data['tax_name']     = null;
            $data['tax_rate']     = 0;
            $data['ticket_taxes'] = null;
            $data['ots_enabled']  = false;
            $data['ots_price']    = null;
            $data['ots_quota']    = null;
            $data['ticket_pax']   = 1;
        }

        if ($request->has('custom_fields_submitted')) {
            $data['custom_fields'] = $data['custom_fields'] ?? null;
        }

        // Generate unique slug
        $slug = Str::slug($data['name']);
        $originalSlug = $slug;
        $counter = 1;
        while (\App\Models\Product::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }
        $data['slug'] = $slug;

        // Safety: Truncate fields yang mungkin melebihi batas kolom DB
        // (migration fix mengubah ke TEXT, ini sebagai defense-in-depth)
        if (!empty($data['meta_keywords']) && strlen($data['meta_keywords']) > 5000) {
            $data['meta_keywords'] = substr($data['meta_keywords'], 0, 5000);
        }
        if (!empty($data['tags']) && strlen($data['tags']) > 5000) {
            $data['tags'] = substr($data['tags'], 0, 5000);
        }
        if (!empty($data['meta_title']) && strlen($data['meta_title']) > 500) {
            $data['meta_title'] = substr($data['meta_title'], 0, 500);
        }
        if (!empty($data['short_desc']) && strlen($data['short_desc']) > 500) {
            $data['short_desc'] = substr($data['short_desc'], 0, 500);
        }

        $product = Product::create($data);

        // Simpan variasi produk (jika ada)
        $this->saveProductVariants($product, $request);

        // Invalidate cache katalog
        Cache::forget('catalog_main');
        Cache::forget("seller_products_{$product->seller_id}");

        $msg = "Produk \"{$product->name}\" berhasil ditambahkan. Link telah diverifikasi.";
        if ($product->is_whitelabel) {
            $msg .= " Produk ini telah dikirim ke Tim Buyle untuk proses persetujuan (approval) White Label.";
        }

        $redirectParams = ($request->query('from') === 'pos' || $request->input('from') === 'pos') ? ['from' => 'pos'] : [];
        return redirect()
            ->route('creator.products.index', $redirectParams)
            ->with('success', $msg);
    }

    /**
     * Detail produk (untuk preview seller).
     */
    public function show(Product $product)
    {
        $this->authorizeProduct($product);
        return view('creator.products.show', compact('product'));
    }

    /**
     * Form edit produk.
     */
    public function edit(Product $product)
    {
        $this->authorizeProduct($product);
        $product->load(['variantOptions.values']);
        $groups         = \App\Models\CreatorProductGroup::where('seller_id', auth()->id())->where('is_active', true)->orderBy('order')->get(['id', 'name']);
        $categories     = ProductCategory::where('is_active', true)->with('subCategories:id,category_id,name')->orderBy('order', 'asc')->orderBy('name', 'asc')->get(['id', 'name', 'tab']);
        $allowedDomains = DigitalLinkValidator::getAllowedDomains();

        return view('creator.products.edit', compact('product', 'groups', 'categories', 'allowedDomains'));
    }

    /**
     * Update produk. URL divalidasi ulang jika berubah.
     */
    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        // Handle thumbnail upload (jika ada file baru) → auto WebP 800x800 @82%
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $this->storeWebP($request->file('image'), 'products', 800, 800, 82);
        }

        // Handle poster landscape (og_image) → auto WebP OG 1200x630 @82%
        if ($request->hasFile('og_image') && $request->file('og_image')->isValid()) {
            if ($product->og_image) {
                Storage::disk('public')->delete($product->og_image);
            }
            $data['og_image'] = $this->storeOgWebP($request->file('og_image'), 'products/posters', 82);
        }

        // Handle gallery upload & granular existing gallery deletion
        unset($data['gallery']);
        $currentGallery = is_array($product->gallery) ? $product->gallery : [];

        if ($request->has('existing_gallery_submitted')) {
            $keptGallery = $request->input('existing_gallery', []);
            $keptGallery = is_array($keptGallery) ? $keptGallery : [];
            // Delete removed images from storage
            foreach ($currentGallery as $oldImg) {
                if (!in_array($oldImg, $keptGallery)) {
                    Storage::disk('public')->delete($oldImg);
                }
            }
            $finalGallery = array_values($keptGallery);
        } else {
            $finalGallery = $currentGallery;
        }

        $galleryFiles = collect($request->file('gallery', []))->filter(fn($f) => $f && $f->isValid());
        if ($galleryFiles->isNotEmpty()) {
            foreach ($galleryFiles as $gFile) {
                if (count($finalGallery) < 6) {
                    // Auto WebP 900x900 @80%
                    $finalGallery[] = $this->storeWebP($gFile, 'products/gallery', 900, 900, 80);
                }
            }
        }
        $data['gallery'] = $finalGallery;

        // Auto update slug jika judul/nama produk berubah
        if (isset($data['name']) && $data['name'] !== $product->name) {
            $slug = Str::slug($data['name']);
            $originalSlug = $slug;
            $counter = 1;
            while (\App\Models\Product::where('slug', $slug)->where('id', '!=', $product->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            $data['slug'] = $slug;
        }

        $pt = $request->input('product_type');
        $validTypes = ['digital', 'physical', 'makanan', 'service', 'ticket', 'external_link'];
        $data['product_type'] = in_array($pt, $validTypes) ? $pt : 'physical';

        if ($data['product_type'] === 'ticket' && !auth()->user()->isKycVerified()) {
            return redirect()->route('creator.kyc.index')
                ->with('error', 'Untuk memilih produk tipe Tiket Event, akun Creator Anda wajib terverifikasi e-KYC terlebih dahulu.');
        }
        $data['stock']        = ($request->has('stock') && $request->input('stock') !== null && $request->input('stock') !== '') ? (int) $request->input('stock') : null;
        $data['weight']       = (int) ($data['weight'] ?? 0);
        $data['length']       = (float) ($data['length'] ?? 0);
        $data['width']        = (float) ($data['width'] ?? 0);
        $data['height']       = (float) ($data['height'] ?? 0);
        $data['volume']       = (float) ($data['volume'] ?? 0);

        if (empty($data['short_desc'])) {
            $data['short_desc'] = Str::limit(strip_tags($data['description'] ?? $data['name']), 150);
        }

        $isWhitelabel         = false; // Initialize to avoid undefined variable error

        if ($data['product_type'] === 'ticket') {
            $data['is_whitelabel'] = false;
            $data['whitelabel_approval_status'] = 'none';
        } else {
            $isWhitelabel = $request->boolean('is_whitelabel');
            $data['is_whitelabel'] = $isWhitelabel;
            if ($isWhitelabel) {
                if ($product->whitelabel_approval_status === 'none' || $product->whitelabel_approval_status === 'rejected' || !$product->is_whitelabel) {
                    $data['whitelabel_approval_status'] = 'pending';
                }
            } else {
                $data['whitelabel_approval_status'] = 'none';
            }
        }

        // Handle Exclusive Creator custom rating & sold_count
        if (auth()->user()->creatorProfile?->is_exclusive || ($product->seller && $product->seller->creatorProfile?->is_exclusive)) {
            if ($request->has('rating') && $request->input('rating') !== null && $request->input('rating') !== '') {
                $data['rating'] = (float) $request->input('rating');
            }
            if ($request->has('sold_count') && $request->input('sold_count') !== null && $request->input('sold_count') !== '') {
                $data['sold_count'] = (int) $request->input('sold_count');
            }
        }

        // Handle Pricing Type & Prices
        $data['pricing_type'] = $data['pricing_type'] ?? ($product->pricing_type ?? 'fixed');
        if ($data['pricing_type'] === 'free') {
            $data['price'] = 0;
            $data['sale_price'] = null;
        } elseif ($data['pricing_type'] === 'traktir') {
            $data['price'] = (float)($data['traktir_unit_price'] ?? $product->traktir_unit_price ?? 10000);
            $data['sale_price'] = null;
        } elseif ($data['pricing_type'] === 'pay_what_you_want') {
            $data['price'] = (float)($data['pwyw_min_price'] ?? $product->pwyw_min_price ?? 0);
            $data['sale_price'] = null;
        }

        // Handle Syarat Klaim Produk Gratis (hanya aktif jika harga = 0 atau tipe gratis)
        $effectivePrice = isset($data['sale_price']) && $data['sale_price'] !== null && $data['sale_price'] !== ''
            ? (float) $data['sale_price']
            : (float) ($data['price'] ?? $product->price);

        if ($data['pricing_type'] === 'free' || $effectivePrice <= 0 || $data['product_type'] === 'ticket') {
            $data['require_follow_join'] = $request->boolean('require_follow_join');
            $data['require_screenshot_proof'] = $data['require_follow_join'] ? $request->boolean('require_screenshot_proof') : false;

            $customReqs = $request->input('custom_free_requirements');
            if (is_string($customReqs)) {
                $customReqs = json_decode($customReqs, true);
            }
            $cleanReqs = [];
            if ($data['require_follow_join'] && is_array($customReqs)) {
                foreach ($customReqs as $cr) {
                    $url = trim($cr['url'] ?? '');
                    if (!empty($url)) {
                        $cleanReqs[] = [
                            'platform' => trim($cr['platform'] ?? 'website'),
                            'url'      => $url,
                            'label'    => trim($cr['label'] ?? ''),
                            'action'   => trim($cr['action'] ?? ''),
                        ];
                    }
                }
            }
            $data['custom_free_requirements'] = $data['require_follow_join'] ? $cleanReqs : null;

            if (!empty($cleanReqs)) {
                foreach ($cleanReqs as $cr) {
                    $plat = $cr['platform'];
                    if ($plat === 'instagram' && empty($data['follow_instagram_url'])) $data['follow_instagram_url'] = $cr['url'];
                    if ($plat === 'tiktok' && empty($data['follow_tiktok_url'])) $data['follow_tiktok_url'] = $cr['url'];
                    if ($plat === 'x' && empty($data['follow_x_url'])) $data['follow_x_url'] = $cr['url'];
                    if ($plat === 'youtube' && empty($data['follow_youtube_url'])) $data['follow_youtube_url'] = $cr['url'];
                    if (($plat === 'whatsapp_channel' || $plat === 'whatsapp_group') && empty($data['join_whatsapp_url'])) $data['join_whatsapp_url'] = $cr['url'];
                    if (($plat === 'telegram_channel' || $plat === 'telegram_group') && empty($data['join_telegram_url'])) $data['join_telegram_url'] = $cr['url'];
                    if ($plat === 'discord' && empty($data['join_discord_url'])) $data['join_discord_url'] = $cr['url'];
                }
            }

            $data['social_follow_url']   = $data['require_follow_join'] ? $request->input('social_follow_url') : null;
            $data['community_join_url']  = $data['require_follow_join'] ? $request->input('community_join_url') : null;
        } else {
            $data['require_follow_join'] = false;
            $data['require_screenshot_proof'] = false;
            $data['custom_free_requirements'] = null;
            $data['social_follow_url']   = null;
            $data['community_join_url']  = null;
        }

        // Safety: Truncate fields yang mungkin melebihi batas kolom DB
        if (!empty($data['meta_keywords']) && strlen($data['meta_keywords']) > 5000) {
            $data['meta_keywords'] = substr($data['meta_keywords'], 0, 5000);
        }
        if (!empty($data['tags']) && strlen($data['tags']) > 5000) {
            $data['tags'] = substr($data['tags'], 0, 5000);
        }
        if (!empty($data['meta_title']) && strlen($data['meta_title']) > 500) {
            $data['meta_title'] = substr($data['meta_title'], 0, 500);
        }
        if (!empty($data['short_desc']) && strlen($data['short_desc']) > 500) {
            $data['short_desc'] = substr($data['short_desc'], 0, 500);
        }

        // Pajak tiket (Pajak Daerah / Hiburan / PPN / Multi-Pajak)
        $isTicketType = ($data['product_type'] === 'ticket') 
            || in_array($data['product_type'] ?? '', ['ticket', 'event', 'webinar', 'workshop', 'wisata']) 
            || !empty($data['event_date']);
        if ($isTicketType) {
            $data['tax_enabled'] = $request->boolean('tax_enabled');

            // Multi-tax list parsing
            $rawTaxes = $request->input('ticket_taxes', []);
            if (is_string($rawTaxes)) {
                $rawTaxes = json_decode($rawTaxes, true) ?: [];
            }
            $cleanTaxes = [];
            $totalRate = 0.0;
            $taxNames = [];

            if ($data['tax_enabled'] && is_array($rawTaxes)) {
                foreach ($rawTaxes as $tItem) {
                    if (is_array($tItem) && !empty($tItem['name']) && isset($tItem['rate'])) {
                        $tName = trim((string)$tItem['name']);
                        $tRate = (float)$tItem['rate'];
                        if ($tName !== '' && $tRate >= 0) {
                            $cleanTaxes[] = [
                                'name' => $tName,
                                'rate' => $tRate,
                            ];
                            $totalRate += $tRate;
                            $taxNames[] = $tName . ' (' . ($tRate + 0) . '%)';
                        }
                    }
                }
            }

            // Fallback backward compatibility jika form mengirim format single tax lawas
            if ($data['tax_enabled'] && empty($cleanTaxes) && $request->filled('tax_rate')) {
                $legacyName = $request->input('tax_name') ?: 'Pajak Daerah / Hiburan';
                $legacyRate = (float)$request->input('tax_rate', 0);
                if ($legacyRate > 0) {
                    $cleanTaxes[] = [
                        'name' => $legacyName,
                        'rate' => $legacyRate,
                    ];
                    $totalRate = $legacyRate;
                    $taxNames[] = $legacyName;
                }
            }

            $data['ticket_taxes'] = $data['tax_enabled'] ? $cleanTaxes : null;
            $data['tax_rate']     = $data['tax_enabled'] ? $totalRate : 0;
            $data['tax_name']     = $data['tax_enabled'] ? (!empty($taxNames) ? implode(' + ', $taxNames) : 'Pajak Tiket') : null;

            // Pengaturan Tiket OTS (On-The-Spot)
            $data['ots_enabled'] = $request->boolean('ots_enabled');
            $data['ots_price']   = $request->filled('ots_price') ? (float) $request->input('ots_price') : null;
            $data['ots_quota']   = $request->filled('ots_quota') ? (int) $request->input('ots_quota') : null;

            // Bundling multi-tiket level produk (default 1 pax)
            $data['ticket_pax']  = max(1, (int) ($request->input('ticket_pax', 1)));
            $data['custom_fields'] = $data['custom_fields'] ?? null;
        } else {
            $data['tax_enabled']  = false;
            $data['tax_name']     = null;
            $data['tax_rate']     = 0;
            $data['ticket_taxes'] = null;
            $data['ots_enabled']  = false;
            $data['ots_price']    = null;
            $data['ots_quota']    = null;
            $data['ticket_pax']   = 1;
        }

        if ($request->has('custom_fields_submitted')) {
            $data['custom_fields'] = $data['custom_fields'] ?? null;
        }

        $product->update($data);

        // Sinkronkan nama, harga, dan gambar ke CreatorBioBlock terkait agar data selalu konsisten
        $linkedBioBlocks = \App\Models\CreatorBioBlock::where(function ($q) use ($product) {
            $q->where('data_json->product_id', $product->id)
              ->orWhere('data_json->product_id', (string)$product->id);
        })->get();

        foreach ($linkedBioBlocks as $bBlock) {
            $bData = $bBlock->data_json ?? [];
            $bBlock->title = $product->name;
            $bBlock->is_active = (bool)$product->is_active;
            $bData['title'] = $product->name;
            $bData['price'] = (float)$product->price;
            if ($product->image) {
                $bData['image'] = $product->image;
            }
            $bBlock->data_json = $bData;
            $bBlock->save();
        }

        // Simpan variasi produk (jika ada)
        $this->saveProductVariants($product, $request);

        // Invalidate cache
        Cache::forget('catalog_main');
        Cache::forget("seller_products_{$product->seller_id}");
        Cache::forget("product_{$product->id}");

        $msg = 'Produk berhasil diperbarui. Link telah diverifikasi ulang.';
        if ($isWhitelabel && $product->whitelabel_approval_status === 'pending') {
            $msg .= ' Status White Label diajukan untuk ditinjau oleh Admin Tim Buyle.';
        }

        $redirectParams = ($request->query('from') === 'pos' || $request->input('from') === 'pos') ? ['from' => 'pos'] : [];
        return redirect()
            ->route('creator.products.edit', array_merge(['product' => $product->id], $redirectParams))
            ->with('success', $msg);
    }

    /**
     * Toggle status aktif / arsip produk.
     */
    public function toggleStatus(Product $product, Request $request)
    {
        $this->authorizeProduct($product);

        $product->is_active = !$product->is_active;
        $product->save();

        // Sync active state ke bio block jika ada
        \App\Models\CreatorBioBlock::where(function ($q) use ($product) {
            $q->where('data_json->product_id', $product->id)
              ->orWhere('data_json->product_id', (string)$product->id);
        })->update(['is_active' => $product->is_active]);

        Cache::forget('catalog_main');
        Cache::forget('home_page_data_v3');
        Cache::forget("seller_products_{$product->seller_id}");
        Cache::forget("product_{$product->id}");

        $statusText = $product->is_active ? 'diaktifkan' : 'diarsipkan';

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success'   => true,
                'is_active' => $product->is_active,
                'status'    => $product->is_active ? 'active' : 'archived',
                'label'     => $product->is_active ? 'Aktif' : 'Diarsipkan',
                'message'   => "Produk \"{$product->name}\" berhasil {$statusText}.",
            ]);
        }

        return back()->with('success', "Produk \"{$product->name}\" berhasil {$statusText}.");
    }

    /**
     * Simpan variasi produk (berlaku untuk semua tipe produk: digital, tiket, fisik, makanan, jasa).
     */
    protected function saveProductVariants(Product $product, Request $request): void
    {
        $variantsData = $request->input('variants', []);
        if (!is_array($variantsData)) {
            return;
        }

        // Filter variasi yang punya nama dan tidak kosong, maks 20
        $validVariants = [];
        foreach ($variantsData as $index => $v) {
            if (is_array($v) && !empty(trim($v['name'] ?? ''))) {
                $validVariants[$index] = $v;
            }
            if (count($validVariants) >= 20) {
                break;
            }
        }

        if (empty($validVariants)) {
            // Hapus opsi varian jika tidak ada variasi yang dikirim
            $product->variantOptions()->delete();
            return;
        }

        $option = $product->variantOptions()->firstOrCreate(['name' => 'Pilihan Variasi']);

        $existingValueIds = $option->values()->pluck('id')->toArray();
        $keptIds = [];

        foreach ($validVariants as $index => $vData) {
            $valueId = $vData['id'] ?? null;
            $valName = trim($vData['name']);

            // Parse price cleanly (numeric or from Indonesian currency format)
            $rawPrice = $vData['price'] ?? null;
            if ($rawPrice !== null && $rawPrice !== '') {
                $cleanPrice = preg_replace('/[^\d]/', '', (string)$rawPrice);
                $valPrice = $cleanPrice !== '' ? (float)$cleanPrice : (float)$product->price;
            } else {
                $valPrice = (float) $product->price;
            }

            // Parse stock cleanly
            $rawStock = $vData['stock'] ?? null;
            $valStock = ($rawStock !== null && $rawStock !== '') ? (int) $rawStock : null;

            // Parse ticket_pax (Bundling multi-tiket per variasi, default 1)
            $valPax = max(1, (int) ($vData['ticket_pax'] ?? 1));

            // Optional SKU (pastikan unik table-wide agar tidak pernah trigger SQL 1062 Duplicate entry)
            $valSku = !empty($vData['sku']) ? trim($vData['sku']) : null;
            if ($valSku) {
                while (\App\Models\ProductVariantValue::where('sku', $valSku)
                    ->when($valueId, fn($q) => $q->where('id', '!=', $valueId))
                    ->exists()) {
                    $valSku = $valSku . '-' . strtoupper(\Illuminate\Support\Str::random(3));
                }
            }

            $imagePath = null;
            if ($request->hasFile("variants.{$index}.image") && $request->file("variants.{$index}.image")->isValid()) {
                $isTicketEvent = ($product->isTicketProduct() || $request->input('product_type') === 'ticket' || !empty($request->input('event_date')));
                if ($isTicketEvent) {
                    // Khusus tiket/event: simpan foto benefit/denah landscape 16:9 tanpa crop
                    $imagePath = $this->storeWebPNoCrop($request->file("variants.{$index}.image"), 'products/variants', 1600, 900, 88);
                } else {
                    // Auto WebP 600x600 @82% for variant images
                    $imagePath = $this->storeWebP($request->file("variants.{$index}.image"), 'products/variants', 600, 600, 82);
                }
            } elseif (!empty($vData['existing_image'])) {
                $imagePath = $vData['existing_image'];
            }

            if ($valueId && in_array($valueId, $existingValueIds)) {
                $valModel = \App\Models\ProductVariantValue::find($valueId);
                if ($valModel) {
                    $updatePayload = [
                        'value'      => $valName,
                        'price'      => $valPrice,
                        'stock'      => $valStock,
                        'ticket_pax' => $valPax,
                        'sku'        => $valSku,
                    ];
                    if ($imagePath !== null) {
                        $updatePayload['image'] = $imagePath;
                    }
                    $valModel->update($updatePayload);
                    $keptIds[] = $valModel->id;
                }
            } else {
                // Lookup global (bukan scoped) karena unique constraint SKU itu table-wide
                $existingBySkuOrName = null;
                if ($valSku) {
                    $existingBySkuOrName = $option->values()->where('sku', $valSku)->first();
                }
                if (!$existingBySkuOrName) {
                    $existingBySkuOrName = $option->values()->where('value', $valName)->first();
                }

                if ($existingBySkuOrName) {
                    if ($valSku) {
                        while (\App\Models\ProductVariantValue::where('sku', $valSku)->where('id', '!=', $existingBySkuOrName->id)->exists()) {
                            $valSku = $valSku . '-' . strtoupper(\Illuminate\Support\Str::random(3));
                        }
                    }
                    $updatePayload = [
                        'value'              => $valName,
                        'price'              => $valPrice,
                        'stock'              => $valStock,
                        'ticket_pax'         => $valPax,
                        'sku'                => $valSku,
                        'variant_option_id'  => $option->id,
                    ];
                    if ($imagePath !== null) {
                        $updatePayload['image'] = $imagePath;
                    }
                    $existingBySkuOrName->update($updatePayload);
                    $keptIds[] = $existingBySkuOrName->id;
                } else {
                    if ($valSku) {
                        while (\App\Models\ProductVariantValue::where('sku', $valSku)->exists()) {
                            $valSku = $valSku . '-' . strtoupper(\Illuminate\Support\Str::random(3));
                        }
                    }
                    try {
                        $newVal = $option->values()->create([
                            'value'      => $valName,
                            'price'      => $valPrice,
                            'stock'      => $valStock,
                            'ticket_pax' => $valPax,
                            'sku'        => $valSku,
                            'image'      => $imagePath,
                        ]);
                        $keptIds[] = $newVal->id;
                    } catch (\Throwable $e) {
                        // Race condition fallback: SKU collision, coba generate SKU baru
                        $fallbackSku = ($valSku ?: 'TIX-' . strtoupper(\Illuminate\Support\Str::random(4))) . '-' . strtoupper(\Illuminate\Support\Str::random(3));
                        try {
                            $newVal = $option->values()->create([
                                'value'      => $valName,
                                'price'      => $valPrice,
                                'stock'      => $valStock,
                                'ticket_pax' => $valPax,
                                'sku'        => $fallbackSku,
                                'image'      => $imagePath,
                            ]);
                            $keptIds[] = $newVal->id;
                        } catch (\Throwable $e2) {
                            \Log::warning("Gagal buat variant value: " . $e2->getMessage());
                        }
                    }
                }
            }
        }

        $toDelete = array_diff($existingValueIds, $keptIds);
        if (!empty($toDelete)) {
            \App\Models\ProductVariantValue::whereIn('id', $toDelete)->delete();
        }
    }

    /**
     * Hapus produk.
     */
    public function destroy(Product $product)
    {
        $this->authorizeProduct($product);

        $sellerId = $product->seller_id;

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Clean up linked bio blocks (apapun tipenya: buyle_product, custom_product, buyle_affiliate)
        \App\Models\CreatorBioBlock::where(function ($q) use ($product) {
            $q->where('data_json->product_id', $product->id)
              ->orWhere('data_json->product_id', (string)$product->id);
        })->delete();

        $product->delete();

        Cache::forget('catalog_main');
        Cache::forget("seller_products_{$sellerId}");

        return redirect()
            ->route('creator.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    /**
     * AJAX endpoint: validasi URL secara real-time sebelum submit form.
     */
    public function validateLink(Request $request)
    {
        $request->validate(['url' => 'required|string|max:2000']);

        $result = $this->linkValidator->validate($request->url);

        return response()->json([
            'valid'   => $result['valid'],
            'message' => $result['valid']
                ? "✅ Link dari domain '{$result['domain']}' aman dan diizinkan."
                : "❌ {$result['reason']}",
            'domain'  => $result['domain'],
        ]);
    }

    /**
     * Update stok produk (quick form / quick update).
     */
    public function updateStock(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $request->validate([
            'stock' => 'nullable|integer|min:0',
        ]);

        $stock = ($request->has('stock') && $request->input('stock') !== null && $request->input('stock') !== '')
            ? (int) $request->input('stock')
            : null;

        $product->update(['stock' => $stock]);

        Cache::forget('catalog_main');
        Cache::forget("seller_products_{$product->seller_id}");
        Cache::forget("product_{$product->id}");

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'stock' => $product->stock]);
        }

        return redirect()->back()->with('success', 'Stok berhasil diperbarui.');
    }

    /**
     * Update urutan produk (quick form / quick update).
     */
    public function updateOrder(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $request->validate([
            'order' => 'required|integer|min:0',
        ]);

        $product->update(['order' => $request->order]);

        Cache::forget('catalog_main');
        Cache::forget("seller_products_{$product->seller_id}");
        Cache::forget("product_{$product->id}");

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'order' => $product->order]);
        }

        return redirect()->back()->with('success', 'Urutan berhasil diperbarui.');
    }

    /**
     * Hapus semua produk digital milik seller yang sedang login.
     */
    public function destroyAll(Request $request)
    {
        $sellerId = auth()->id();
        $query = Product::where('seller_id', $sellerId);

        if ($request->filled('type')) {
            $type = $request->type;
            if ($type === 'makanan') {
                $query->where(function($q) {
                    $q->where('product_type', 'makanan')
                      ->orWhereHas('category', function ($catQ) {
                          $catQ->where('name', 'like', '%makanan%')
                               ->orWhere('slug', 'like', '%makanan%');
                      });
                });
            } else {
                $query->where(function($q) use ($type) {
                    $q->where('product_type', $type)
                      ->orWhereHas('category', function ($catQ) use ($type) {
                          $catQ->where('name', 'like', "%{$type}%")
                               ->orWhere('slug', 'like', "%{$type}%");
                      });
                });
            }
        }

        $products = $query->get();

        foreach ($products as $product) {
            if ($product->image && !Str::startsWith($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            // Clean up linked bio blocks (apapun tipenya: buyle_product, custom_product, buyle_affiliate)
            \App\Models\CreatorBioBlock::where(function ($q) use ($product) {
                $q->where('data_json->product_id', $product->id)
                  ->orWhere('data_json->product_id', (string)$product->id);
            })->delete();

            $product->delete();
        }

        Cache::forget('catalog_main');
        Cache::forget("seller_products_{$sellerId}");

        $msg = $request->filled('type')
            ? 'Berhasil menghapus semua produk tipe ' . $request->type . '!'
            : 'Berhasil menghapus semua produk!';

        return back()->with('success', $msg);
    }

    /**
     * Bulk action untuk produk yang dipilih: hapus, arsip, atau aktifkan.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,archive,activate',
            'ids'    => 'required|array|min:1',
            'ids.*'  => 'integer',
        ]);

        $sellerId = auth()->id();
        $action   = $request->input('action');
        $ids      = $request->input('ids');

        $products = Product::where('seller_id', $sellerId)
            ->whereIn('id', $ids)
            ->get();

        if ($products->isEmpty()) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'Tidak ada produk valid yang dipilih.'], 422);
            }
            return back()->with('error', 'Tidak ada produk valid yang dipilih.');
        }

        $count = $products->count();

        if ($action === 'delete') {
            foreach ($products as $product) {
                if ($product->image && !Str::startsWith($product->image, 'http')) {
                    Storage::disk('public')->delete($product->image);
                }
                if ($product->og_image && !Str::startsWith($product->og_image, 'http')) {
                    Storage::disk('public')->delete($product->og_image);
                }
                // Clean up linked bio blocks (apapun tipenya: buyle_product, custom_product, buyle_affiliate)
                \App\Models\CreatorBioBlock::where(function ($q) use ($product) {
                    $q->where('data_json->product_id', $product->id)
                      ->orWhere('data_json->product_id', (string)$product->id);
                })->delete();

                $product->delete();
                Cache::forget("product_{$product->id}");
            }
            $msg = "Berhasil menghapus {$count} produk terpilih.";
        } elseif ($action === 'archive') {
            foreach ($products as $product) {
                $product->update(['is_active' => false]);
                \App\Models\CreatorBioBlock::where(function ($q) use ($product) {
                    $q->where('data_json->product_id', $product->id)
                      ->orWhere('data_json->product_id', (string)$product->id);
                })->update(['is_active' => false]);
                Cache::forget("product_{$product->id}");
            }
            $msg = "Berhasil mengarsipkan {$count} produk terpilih.";
        } elseif ($action === 'activate') {
            foreach ($products as $product) {
                $product->update(['is_active' => true]);
                \App\Models\CreatorBioBlock::where(function ($q) use ($product) {
                    $q->where('data_json->product_id', $product->id)
                      ->orWhere('data_json->product_id', (string)$product->id);
                })->update(['is_active' => true]);
                Cache::forget("product_{$product->id}");
            }
            $msg = "Berhasil mengaktifkan {$count} produk terpilih.";
        }

        Cache::forget('catalog_main');
        Cache::forget('home_page_data_v3');
        Cache::forget("seller_products_{$sellerId}");

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $msg,
                'count'   => $count,
                'action'  => $action,
            ]);
        }

        return back()->with('success', $msg);
    }

    /**
     * Pastikan produk milik seller yang sedang login.
     */
    private function authorizeProduct(Product $product): void
    {
        if (auth()->user()->role === 'admin') {
            return;
        }

        if ($product->seller_id !== auth()->id()) {
            abort(403, 'Anda tidak memiliki akses ke produk ini.');
        }
    }
}
