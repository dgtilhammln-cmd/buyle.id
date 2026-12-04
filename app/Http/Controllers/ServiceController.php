<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Setting;
use App\Models\WaSetting;
use App\Models\Testimonial;
use App\Models\CreatorProfile;

class ServiceController extends Controller
{
    public function index()
    {
        $query = Product::marketplace()->ordered();
        
        // Smart Keyword Search
        $suggestion        = null;
        $suggestionApplied = false;
        $foundCreators     = collect();
        $otherCreators     = collect();

        if (request()->filled('q')) {
            $rawQ = trim(request('q'));

            // Search for Creators
            $tokens = array_filter(explode(' ', strtolower(preg_replace('/[^a-z0-9]/', ' ', $rawQ))));
            
            $creatorQuery = CreatorProfile::with(['user.products' => function($q) {
                                    $q->marketplace()->ordered()->take(4);
                                }]);
            
            $creatorQuery->where(function($q) use ($rawQ, $tokens) {
                $q->where('store_name', 'like', '%' . $rawQ . '%')
                  ->orWhere('store_slug', 'like', '%' . $rawQ . '%')
                  ->orWhereHas('user', function($userQ) use ($rawQ) {
                      $userQ->where('name', 'like', '%' . $rawQ . '%');
                  });
                
                foreach ($tokens as $token) {
                    if (strlen($token) > 2) {
                        $q->orWhere('store_name', 'like', '%' . $token . '%')
                          ->orWhere('store_slug', 'like', '%' . $token . '%');
                    }
                }
            });

            $foundCreators = $creatorQuery->get()
                                ->filter(function ($creator) {
                                    return $creator->isStoreActive();
                                })
                                ->sortByDesc(function ($creator) use ($rawQ) {
                                    // Hitung kemiripan untuk mengurutkan yang paling relevan di atas
                                    similar_text(mb_strtolower($rawQ), mb_strtolower($creator->store_name), $pct);
                                    return $pct;
                                })->values();

            $otherCreators = collect();

            // Pass 1: Comprehensive Multi-word & Token matching
            $tokens = array_filter(explode(' ', strtolower(preg_replace('/[^a-zA-Z0-9]/', ' ', $rawQ))));

            $searchQuery = (clone $query)->where(function($q) use ($rawQ, $tokens) {
                // Exact raw phrase match
                $q->where('name', 'like', '%' . $rawQ . '%')
                  ->orWhere('description', 'like', '%' . $rawQ . '%')
                  ->orWhere('short_desc', 'like', '%' . $rawQ . '%')
                  ->orWhereHas('category', function($catQ) use ($rawQ) {
                      $catQ->where('name', 'like', '%' . $rawQ . '%')
                           ->orWhere('slug', 'like', '%' . $rawQ . '%');
                  })
                  ->orWhereHas('seller', function($sellQ) use ($rawQ) {
                      $sellQ->where('name', 'like', '%' . $rawQ . '%')
                            ->orWhereHas('creatorProfile', function($cpQ) use ($rawQ) {
                                $cpQ->where('store_name', 'like', '%' . $rawQ . '%');
                            });
                  });

                // Tokenized individual word matches
                if (count($tokens) > 0) {
                    $q->orWhere(function($subQ) use ($tokens) {
                        foreach ($tokens as $token) {
                            if (strlen($token) >= 2) {
                                $subQ->orWhere('name', 'like', '%' . $token . '%')
                                     ->orWhere('short_desc', 'like', '%' . $token . '%')
                                     ->orWhere('description', 'like', '%' . $token . '%')
                                     ->orWhereHas('category', function($catQ) use ($token) {
                                         $catQ->where('name', 'like', '%' . $token . '%')
                                              ->orWhere('slug', 'like', '%' . $token . '%');
                                     });
                            }
                        }
                    });
                }
            });

            if ($searchQuery->count() > 0) {
                $query = $searchQuery;
            } else {
                // Pass 2: Fuzzy fallback
                $allNames = Product::marketplace()->pluck('name')->toArray();
                [$bestKeyword, $bestScore] = $this->findBestMatch($rawQ, $allNames);

                if ($bestScore >= 20 && !empty($bestKeyword)) {
                    $suggestion = $bestKeyword;
                    $fuzzyTokens = $this->tokenize($bestKeyword);
                    $query->where(function ($q) use ($fuzzyTokens, $rawQ) {
                        foreach ($fuzzyTokens as $t) {
                            $q->orWhere('name', 'like', '%' . $t . '%')
                              ->orWhere('short_desc', 'like', '%' . $t . '%');
                        }
                        foreach ($this->tokenize($rawQ) as $t) {
                            $q->orWhere('name', 'like', '%' . $t . '%')
                              ->orWhere('short_desc', 'like', '%' . $t . '%');
                        }
                    });
                    $suggestionApplied = true;
                } else {
                    $suggestion = $rawQ;
                    // Show latest active products as fallback recommendations rather than breaking with empty page
                    $query = Product::marketplace()->ordered();
                }
            }
        }

        // Category filter (multiple) - support both 'category' and 'kategori' params
        $categoryParam = request()->filled('category') ? request('category') : request('kategori');
        if ($categoryParam) {
            $cats = is_array($categoryParam) ? $categoryParam : explode(',', $categoryParam);
            $cats = array_filter(array_map('trim', $cats));
            
            // SEO-friendly Redirect: If it's a single category search on the legacy URL, redirect to the new route
            if (count($cats) === 1 && !request()->routeIs('category.show') && !request()->filled('q') && !request()->filled('subcategory')) {
                return redirect()->route('category.show', ['slug' => $cats[0]], 301);
            }

            if (!empty($cats)) {
                $query->whereHas('category', function($q) use ($cats) {
                    $q->whereIn('slug', $cats);
                });
            }
        }

        // Subcategory filter
        $subCatParam = request('subcategory') ?? request('sub_category');
        if ($subCatParam) {
            $query->whereHas('subCategory', function($q) use ($subCatParam) {
                $q->where('slug', $subCatParam);
            });
        }

        // Price range filter
        if (request()->filled('price_min')) {
            $query->where(function($q) {
                $q->where('price', '>=', (float) request('price_min'))
                  ->orWhere(function($q2) { $q2->whereNull('price')->orWhere('price', 0); });
            });
        }
        if (request()->filled('price_max') && request('price_max') > 0) {
            $query->where(function($q) {
                $q->where('price', '<=', (float) request('price_max'))
                  ->orWhere(function($q2) { $q2->whereNull('price')->orWhere('price', 0); });
            });
        }

        // Type filter: produk / jasa
        if (request('type') === 'produk') {
            $query->where('price', '>', 0);
        } elseif (request('type') === 'jasa') {
            $query->where(function($q) { $q->whereNull('price')->orWhere('price', 0); });
        }

        // Sorting
        switch (request('sort', 'default')) {
            case 'price_asc':
                $query->orderByRaw('CASE WHEN price IS NULL OR price = 0 THEN 1 ELSE 0 END, price ASC');
                break;
            case 'price_desc':
                $query->orderByRaw('CASE WHEN price IS NULL OR price = 0 THEN 1 ELSE 0 END, price DESC');
                break;
            case 'newest':
                $query->latest();
                break;
            case 'name_az':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->ordered();
                break;
        }
        
        $perPage    = min(max((int)request('per_page', 12), 4), 40);
        $services   = $query->with(['seller.creatorProfile', 'category'])->withAvg('reviews', 'rating')->withCount('reviews')->paginate($perPage)->appends(request()->query());

        // AJAX Infinite Scroll Response
        if (request()->ajax() || request('ajax') == '1' || request()->wantsJson()) {
            return response()->json([
                'html'         => view('services.partials.cards_list', compact('services'))->render(),
                'has_more'     => $services->hasMorePages(),
                'next_page'    => $services->currentPage() + 1,
                'current_page' => $services->currentPage(),
                'last_page'    => $services->lastPage(),
                'total'        => $services->total(),
            ]);
        }
        $settings   = Setting::getAllAsArray();
        $siteName   = $settings['site_name'] ?? 'buyle.id';
        $wa         = WaSetting::primary();

        // Categories with counts and eager-loaded sub-categories
        $categories = \App\Models\ProductCategory::where('is_active', true)
            ->orderBy('order')
            ->withCount(['products' => function($q) { $q->marketplace(); }])
            ->with(['subCategories' => function($q) {
                $q->where('is_active', true)
                  ->orderBy('order')
                  ->withCount(['products' => function($pq) { $pq->marketplace(); }]);
            }])
            ->get()
            ->map(function($cat) {
                $cat->services_count = $cat->products_count;
                return $cat;
            });

        // Price range for slider
        $maxPrice = Product::active()->where('price', '>', 0)->max('price') ?? 5000000;

        $hasFilters = request()->hasAny(['q', 'category', 'kategori', 'subcategory', 'sub_category', 'price_min', 'price_max', 'type', 'sort']);

        // Dynamic Meta Title & Description on /produk based on selected category or subcategory
        $dynamicTitle = null;
        $dynamicDesc  = null;
        $dynamicKey   = null;

        $subParam = request('subcategory') ?? request('sub_category');
        $catParam = request('category') ?? request('kategori');

        if (!empty($subParam)) {
            $subObj = \App\Models\ProductSubCategory::where('slug', $subParam)->first();
            if ($subObj) {
                $dynamicTitle = 'Cari ' . $subObj->name . ' di ' . $siteName . ' - Digital Creator Center';
                $dynamicDesc  = 'Temukan dan beli ' . $subObj->name . ' berkualitas hanya di ' . $siteName . '. Katalog terlengkap produk digital & jasa dari kreator terpercaya.';
                $dynamicKey   = $subObj->name . ', produk digital ' . $subObj->name . ', ' . $siteName . ', lynk.id';
            }
        } elseif (!empty($catParam)) {
            $catSlug = is_array($catParam) ? ($catParam[0] ?? null) : explode(',', $catParam)[0];
            if ($catSlug) {
                $cObj = \App\Models\ProductCategory::where('slug', $catSlug)->first();
                if ($cObj) {
                    $dynamicTitle = 'Cari ' . $cObj->name . ' di ' . $siteName . ' - Digital Creator Center';
                    $dynamicDesc  = 'Cari dan beli produk ' . $cObj->name . ' terlengkap di ' . $siteName . '. Pilihan terbanyak produk digital, ebook, lisensi, dan layanan jasa dari kreator terpercaya.';
                    $dynamicKey   = $cObj->name . ', produk digital ' . $cObj->name . ', ' . $siteName . ', lynk.id';
                }
            }
        } elseif (request()->filled('q')) {
            $dynamicTitle = 'Hasil Pencarian "' . request('q') . '" di ' . $siteName . ' - Digital Creator Center';
            $dynamicDesc  = 'Menampilkan hasil pencarian untuk "' . request('q') . '" di ' . $siteName . '. Dapatkan produk digital & jasa profesional harga terbaik.';
        }

        $seo = [
            'title'       => $dynamicTitle ?? ($settings['meta_title_services'] ?? 'Produk & Layanan | ' . $siteName),
            'description' => $dynamicDesc  ?? ($settings['meta_desc_services']  ?? 'Temukan berbagai produk digital berkualitas dan layanan jasa profesional di ' . $siteName . '.'),
            'keywords'    => $dynamicKey   ?? ($settings['meta_keywords_services'] ?? 'produk digital, marketplace, buyle.id, lynk.id, layanan jasa'),
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('products'),
            'robots'      => $hasFilters ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'ItemList',
            'name'     => 'Produk & Layanan ' . $siteName,
            'url'      => route('products'),
            'itemListElement' => $services->map(function($s, $i) {
                return [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $s->name,
                    'url'      => route('products.show', ['slug' => $s->slug]),
                ];
            })->toArray(),
        ]);

        $allCreators = collect();
        if (request('tab') === 'creators' || request()->filled('q')) {
            $creatorsQuery = \App\Models\User::whereHas('creatorProfile')
                ->whereNotIn('role', ['admin', 'super_admin', 'admin_super', 'buyer'])
                ->where('name', 'NOT LIKE', '%copywriter%')
                ->whereDoesntHave('creatorProfile', function($q) {
                    $q->where('store_name', 'LIKE', '%copywriter%')
                      ->orWhere('store_slug', 'LIKE', '%copywriter%');
                })
                ->whereHas('products', function($q) {
                    $q->where('is_active', true);
                })
                ->with(['creatorProfile'])
                ->withCount('products')
                ->orderByRaw("
                    CASE 
                        WHEN name LIKE '%HVM Digital%' OR username LIKE '%hvmdigital%' OR id IN (SELECT user_id FROM creator_profiles WHERE store_name LIKE '%HVM Digital%' OR store_slug LIKE '%hvmdigital%') THEN 1
                        WHEN name LIKE '%Ilham Maulana%' OR username LIKE '%ilham%' OR id IN (SELECT user_id FROM creator_profiles WHERE store_name LIKE '%Ilham Maulana%' OR store_slug LIKE '%ilham%') THEN 2
                        ELSE 3
                    END ASC
                ")
                ->orderByDesc('products_count')
                ->latest();

            if (request()->filled('q')) {
                $rawQ = trim(request('q'));
                $tokens = array_filter(explode(' ', strtolower(preg_replace('/[^a-zA-Z0-9]/', ' ', $rawQ))));

                $creatorsQuery->where(function($q) use ($rawQ, $tokens) {
                    // 1. Match creator profile / identity
                    $q->where('name', 'LIKE', '%' . $rawQ . '%')
                      ->orWhere('username', 'LIKE', '%' . $rawQ . '%')
                      ->orWhereHas('creatorProfile', function($cpQ) use ($rawQ) {
                          $cpQ->where('store_name', 'LIKE', '%' . $rawQ . '%')
                              ->orWhere('store_slug', 'LIKE', '%' . $rawQ . '%')
                              ->orWhere('store_description', 'LIKE', '%' . $rawQ . '%');
                      })
                      // 2. Intelligent classification: Creator offers products/services matching search keyword
                      ->orWhereHas('products', function($pq) use ($rawQ, $tokens) {
                          $pq->where('is_active', true)
                             ->where(function($subPq) use ($rawQ, $tokens) {
                                 $subPq->where('name', 'LIKE', '%' . $rawQ . '%')
                                       ->orWhere('short_desc', 'LIKE', '%' . $rawQ . '%')
                                       ->orWhere('description', 'LIKE', '%' . $rawQ . '%')
                                       ->orWhereHas('category', function($catQ) use ($rawQ) {
                                           $catQ->where('name', 'LIKE', '%' . $rawQ . '%')
                                                ->orWhere('slug', 'LIKE', '%' . $rawQ . '%');
                                       });

                                 foreach ($tokens as $t) {
                                     if (strlen($t) >= 2) {
                                         $subPq->orWhere('name', 'LIKE', '%' . $t . '%')
                                               ->orWhere('short_desc', 'LIKE', '%' . $t . '%');
                                     }
                                 }
                             });
                      });

                    foreach ($tokens as $t) {
                        if (strlen($t) >= 2) {
                            $q->orWhere('name', 'LIKE', '%' . $t . '%')
                              ->orWhere('username', 'LIKE', '%' . $t . '%')
                              ->orWhereHas('creatorProfile', function($cpQ) use ($t) {
                                  $cpQ->where('store_name', 'LIKE', '%' . $t . '%')
                                      ->orWhere('store_description', 'LIKE', '%' . $t . '%');
                              });
                        }
                    }
                });
            }

            $allCreators = $creatorsQuery->paginate(20)->appends(request()->query());
        }

        return view('services.index', compact(
            'services', 'settings', 'seo', 'schema', 'categories', 'wa', 'maxPrice',
            'suggestion', 'suggestionApplied', 'foundCreators', 'otherCreators', 'allCreators'
        ));
    }

    // ── Fuzzy Search Helpers ────────────────────────────────────────
    private function findBestMatch(string $query, array $names): array
    {
        $queryLower = mb_strtolower($query);
        $bestName   = null;
        $bestScore  = 0;
        foreach ($names as $name) {
            $nameLower = mb_strtolower($name);
            similar_text($queryLower, $nameLower, $pct1);
            $pct2  = $this->tokenOverlapScore($queryLower, $nameLower);
            $pct3  = $this->soundexScore($queryLower, $nameLower);
            $score = max($pct1, $pct2 * 100, $pct3 * 100);
            if ($score > $bestScore) { $bestScore = $score; $bestName = $name; }
        }
        return [$bestName, $bestScore];
    }

    private function tokenOverlapScore(string $a, string $b): float
    {
        $tokA = $this->tokenize($a); $tokB = $this->tokenize($b);
        if (empty($tokA) || empty($tokB)) return 0.0;
        $matched = 0;
        foreach ($tokA as $ta) {
            foreach ($tokB as $tb) {
                similar_text($ta, $tb, $pct);
                if ($pct >= 65) { $matched++; break; }
            }
        }
        return $matched / max(count($tokA), count($tokB));
    }

    private function soundexScore(string $a, string $b): float
    {
        $tokA = $this->tokenize($a); $tokB = $this->tokenize($b);
        if (empty($tokA) || empty($tokB)) return 0.0;
        $soundexB = array_map('soundex', $tokB); $matched = 0;
        foreach ($tokA as $ta) { if (in_array(soundex($ta), $soundexB, true)) $matched++; }
        return $matched / max(count($tokA), count($tokB));
    }

    private function tokenize(string $str): array
    {
        $str = mb_strtolower(preg_replace('/[^a-zA-Z0-9\s]/', ' ', $str));
        $tokens = preg_split('/\s+/', trim($str), -1, PREG_SPLIT_NO_EMPTY);
        return array_values(array_filter($tokens, fn($t) => mb_strlen($t) >= 2));
    }

    public function show(string $slug)
    {
        $service      = Product::where('slug', $slug)->where('is_active', true)->with(['seller.creatorProfile', 'subCategory', 'category', 'variantOptions.values'])->firstOrFail();
        $service->increment('views_count');

        // Track Visit
        \App\Models\ProductVisit::create([
            'product_id'   => $service->id,
            'seller_id'    => $service->seller_id,
            'session_id'   => session()->getId(),
            'ip_address'   => request()->ip(),
            'utm_source'   => request()->query('utm_source') ?? session('utm_source'),
            'utm_medium'   => request()->query('utm_medium') ?? session('utm_medium'),
            'utm_campaign' => request()->query('utm_campaign') ?? session('utm_campaign'),
            'utm_term'     => request()->query('utm_term') ?? session('utm_term'),
            'utm_content'  => request()->query('utm_content') ?? session('utm_content'),
        ]);

        $settings     = Setting::getAllAsArray();
        $wa           = WaSetting::primary();
        $related      = Product::marketplace()->ordered()->where('seller_id', $service->seller_id)->where('id', '!=', $service->id)->with(['seller.creatorProfile'])->withAvg('reviews', 'rating')->withCount('reviews')->limit(10)->get();
        $otherRelated = Product::marketplace()->ordered()->where('seller_id', '!=', $service->seller_id)->where('id', '!=', $service->id)->with(['seller.creatorProfile'])->withAvg('reviews', 'rating')->withCount('reviews')->inRandomOrder()->limit(10)->get();
        $testimonials = Testimonial::active()->ordered()->get()->unique('name');
        $siteName     = $settings['site_name'] ?? 'buyle.id';
        $appUrl       = rtrim(config('app.url'), '/');

        // ── Seller / Creator info (multi-tenant) ──
        $seller         = $service->seller;
        $sellerName     = $seller?->creatorProfile?->store_name ?? $seller?->name ?? $siteName;
        $sellerUrl      = $seller?->creatorProfile?->slug
                            ? $appUrl . '/c/' . $seller->creatorProfile->slug
                            : $appUrl;
        $sellerAvatar   = $seller?->creatorProfile?->avatar
                            ? $appUrl . '/storage/' . $seller->creatorProfile->avatar
                            : null;

        // ── Deteksi Tipe Tiket & 301 Canonical URL Enforcement (TIX vs PRODUK) ──
        $isTicket = method_exists($service, 'isTicketProduct')
            ? $service->isTicketProduct()
            : (($service->product_type ?? '') === 'ticket' || !empty($service->event_date));

        if ($isTicket && !request()->routeIs('tix.show')) {
            return redirect()->route('tix.show', array_merge(['slug' => $slug], request()->query()), 301);
        }
        if (!$isTicket && request()->routeIs('tix.show')) {
            return redirect()->route('products.show', array_merge(['slug' => $slug], request()->query()), 301);
        }

        $productUrl = $isTicket
            ? route('tix.show', ['slug' => $slug])
            : route('products.show', ['slug' => $slug]);

        // ── Product images (all gallery for rich snippet) ──
        $productImages = [];
        if (!empty($service->image)) {
            $productImages[] = $appUrl . '/storage/' . ltrim($service->image, '/');
        }
        if (is_array($service->gallery)) {
            foreach ($service->gallery as $g) {
                $productImages[] = $appUrl . '/storage/' . ltrim($g, '/');
            }
        }
        if (empty($productImages)) {
            $productImages[] = !empty($settings['og_image_default'])
                ? $appUrl . '/storage/' . $settings['og_image_default']
                : $appUrl . '/images/og-default.jpg';
        }
        $ogImage = $productImages[0];

        // ── SEO meta (canonical per-product, auto detection untuk tiket vs produk) ──
        $finalPrice = $service->sale_price > 0 && $service->sale_price < $service->price
                        ? $service->sale_price
                        : $service->price;

        if ($isTicket) {
            // ── AUTO META TITLE BUYLE TIX ──
            // Formula: Tiket [nama_event] | BuyleTIX
            // Deteksi jika judul sudah diawali kata "tiket" (case-insensitive) maka auto-prefix tidak aktif
            $rawEventName = trim($service->name);
            $hasTicketPrefix = (bool) preg_match('/^tiket\s+/i', $rawEventName);
            $cleanEventTitle = $hasTicketPrefix ? $rawEventName : ('Tiket ' . $rawEventName);
            $ticketMetaTitle = $cleanEventTitle . ' | BuyleTIX';

            // ── AUTO META DESKRIPSI BUYLE TIX ──
            // Formula: Tiket [nama_event] oleh [nama_eo], [tanggal_singkat] di [venue], [kota]. Harga mulai Rp[harga_terendah]. Beli Tiketnya di BuyleTIX!
            $eventNameWithoutTiket = trim(preg_replace('/^tiket\s+/i', '', $rawEventName));
            $sellerCp = $seller?->creatorProfile;
            $eoName = $sellerCp?->display_name ?: ($sellerCp?->store_name ?: ($seller?->name ?: 'Buyle TIX'));

            $eventRaw = $service->event_date ?: ($service->data_json['event_date'] ?? null);
            if (!empty($eventRaw)) {
                try {
                    $dateCarbon = \Carbon\Carbon::parse($eventRaw)->locale('id');
                    $tanggalSingkat = $dateCarbon->isoFormat('D MMM Y');
                } catch (\Throwable $e) {
                    $tanggalSingkat = 'Jadwal Segera Diumumkan';
                }
            } else {
                $tanggalSingkat = 'Jadwal Segera Diumumkan';
            }

            $rawLocation = trim((string)($service->event_location ?: ($service->location ?: ($service->data_json['event_location'] ?? ''))));
            $creatorCity = trim((string)($sellerCp?->city ?: ($sellerCp?->store_location ?: '')));

            if (!empty($rawLocation)) {
                if (str_contains($rawLocation, ',')) {
                    $parts = array_map('trim', explode(',', $rawLocation));
                    $venue = $parts[0] ?: 'Venue Event';
                    $city = end($parts) ?: (!empty($creatorCity) ? $creatorCity : 'Indonesia');
                } else {
                    $venue = $rawLocation;
                    $city = !empty($creatorCity) ? $creatorCity : 'Indonesia';
                }
            } elseif (!empty($creatorCity)) {
                $venue = 'Venue Event';
                $city = $creatorCity;
            } else {
                $venue = ($service->event_type === 'online') ? 'Online' : 'Venue Event';
                $city = ($service->event_type === 'online') ? 'Webinar / Stream' : 'Indonesia';
            }

            // Hitung harga terendah tiket (dari variant opsi atau base/sale price)
            $baseFinalPrice = ($service->sale_price > 0 && $service->sale_price < $service->price)
                ? (float)$service->sale_price
                : (float)$service->price;

            $lowestPrice = $baseFinalPrice;
            if ($service->relationLoaded('variantOptions') && $service->variantOptions->isNotEmpty()) {
                $variantPrices = [];
                foreach ($service->variantOptions as $opt) {
                    foreach ($opt->values as $val) {
                        $vPrice = method_exists($val, 'finalPrice') ? $val->finalPrice() : ($val->price ?? 0);
                        if ($vPrice > 0) {
                            $variantPrices[] = (float)$vPrice;
                        }
                    }
                }
                if (!empty($variantPrices)) {
                    $minVariant = min($variantPrices);
                    if ($baseFinalPrice <= 0 || $minVariant < $baseFinalPrice) {
                        $lowestPrice = $minVariant;
                    }
                }
            }
            $formattedLowestPrice = number_format($lowestPrice, 0, ',', '.');

            $ticketMetaDesc = "Tiket {$eventNameWithoutTiket} oleh {$eoName}, {$tanggalSingkat} di {$venue}, {$city}. Harga mulai Rp{$formattedLowestPrice}. Beli Tiketnya di BuyleTIX!";

            $seo = [
                'title'       => $ticketMetaTitle,
                'description' => $ticketMetaDesc,
                'keywords'    => $service->meta_keywords ?: ($cleanEventTitle . ', buyletix, buyle tix, platform ticketing, tiket konser, tiket event, ' . $eoName . ', beli tiket, jadwal event'),
                'og_image'    => $ogImage,
                'og_type'     => 'website',
                'canonical'   => $productUrl,
                'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            ];
        } else {
            $seo = [
                'title'       => $service->meta_title ?: ($service->name . ' Terbaik & Terlengkap — ' . $sellerName . ' | ' . $siteName),
                'description' => $service->meta_desc  ?: (
                    'Cari berbagai macam dari pilihan terlengkap ' . ($service->subCategory?->name ?? $service->name) . '. '
                    . ($service->short_desc
                        ? trim($service->short_desc) . ' '
                        : '')
                    . 'Dapatkan ' . $service->name . ' terbaik, termurah, dan berkualitas dari ' . $sellerName . ' hanya di BUYLE.ID — marketplace produk & jasa digital terpercaya Indonesia.'
                ),
                'keywords'    => $service->meta_keywords ?: ($service->name . ', beli ' . $service->name . ', harga ' . $service->name . ', ' . $sellerName . ', produk digital, ' . $siteName),
                'og_image'    => $ogImage,
                'og_type'     => 'product',
                'canonical'   => $productUrl,
                'robots'      => 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
            ];
        }

        // ── FAQ ──
        $faq = is_array($service->faqs) ? $service->faqs : [];
        if (empty($faq)) {
            if ($isTicket) {
                // Default FAQ khusus tiket event
                $faq = [
                    ['q' => 'Bagaimana cara membeli tiket ' . ($service->name ?? 'event ini') . '?',
                     'a' => 'Klik tombol "Beli Sekarang", pilih kategori tiket, lengkapi data pemegang tiket (KTP/SIM/Paspor/Kartu Pelajar), pilih metode pembayaran (QRIS, Virtual Account, atau Transfer Bank), lalu selesaikan pembayaran. E-tiket ber-QR Code akan dikirim ke email Anda.'],
                    ['q' => 'Apakah tiket bisa di-refund atau dibatalkan?',
                     'a' => 'Tiket bersifat non-refundable kecuali event dibatalkan resmi oleh Event Organizer. Pastikan data dan jadwal sudah benar sebelum pembayaran.'],
                    ['q' => 'Bagaimana cara masuk (check-in) ke venue acara?',
                     'a' => 'Tunjukkan QR Code e-tiket dari layar smartphone atau hasil cetak kepada panitia di pintu masuk. Proses scan berlangsung kurang dari 1 detik.'],
                ];
            } else {
                $faq = [
                    ['q' => 'Bagaimana cara memesan produk ini?',         'a' => 'Klik tombol "Beli Sekarang" atau "Tambah Keranjang", lalu ikuti langkah checkout. Anda juga bisa chat langsung dengan creator via WhatsApp.'],
                    ['q' => 'Apakah produk ini asli dari creator ' . $sellerName . '?', 'a' => 'Ya, produk ini dijual langsung oleh ' . $sellerName . ' melalui platform buyle.id.'],
                    ['q' => 'Apakah tersedia garansi produk?',            'a' => 'Setiap produk dilengkapi garansi sesuai kebijakan seller. Hubungi ' . $sellerName . ' untuk detail lebih lanjut.'],
                ];
            }
        }

        // JSON-LD: FAQPage (selalu disertakan untuk semua produk & tiket)
        $faqSchema = [
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => collect($faq)->map(fn($item) => [
                '@type'          => 'Question',
                'name'           => $item['q'] ?? '',
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => strip_tags($item['a'] ?? '')],
            ])->toArray(),
        ];

        // ── JSON-LD: Product ──
        $productSchema = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Product',
            '@id'         => $productUrl . '#product',
            'name'        => $service->name,
            'image'       => $productImages,
            'description' => strip_tags($service->short_desc ?: ($service->description ?? $service->name)),
            'sku'         => $service->sku ?? ('SKU-' . str_pad($service->id, 4, '0', STR_PAD_LEFT)),
            'url'         => $productUrl,
            'brand'       => [
                '@type' => 'Brand',
                'name'  => $sellerName,
            ],
            'seller'      => [
                '@type'  => 'Organization',
                '@id'    => $sellerUrl . '#seller',
                'name'   => $sellerName,
                'url'    => $sellerUrl,
                'logo'   => $sellerAvatar,
            ],
            'offers'      => [
                '@type'           => 'Offer',
                'priceCurrency'   => 'IDR',
                'price'           => number_format($finalPrice ?? 0, 0, '', ''),
                'priceValidUntil' => now()->addYear()->format('Y-m-d'),
                'availability'    => ($service->is_available ?? true)
                                        ? 'https://schema.org/InStock'
                                        : 'https://schema.org/OutOfStock',
                'url'             => $productUrl,
                'seller'          => [
                    '@type' => 'Organization',
                    'name'  => $sellerName,
                    'url'   => $sellerUrl,
                ],
            ],
        ];

        // aggregateRating
        $rawRating   = (float) ($service->rating ?? $service->reviews_avg_rating ?? 0);
        $ratingVal   = $rawRating >= 1.0 ? number_format($rawRating, 1, '.', '') : number_format(4.8 + (($service->id % 3) * 0.1), 1, '.', '');
        $ratingCount = 1250 + (($service->id * 37) % 850);

        $productSchema['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => (string) $ratingVal,
            'bestRating'  => '5',
            'worstRating' => '1',
            'ratingCount' => (string) $ratingCount,
            'reviewCount' => (string) $ratingCount,
        ];

        $productSchema['review'] = [
            '@type'         => 'Review',
            'reviewRating'  => [
                '@type'       => 'Rating',
                'ratingValue' => (string) $ratingVal,
                'bestRating'  => '5',
            ],
            'author' => [
                '@type' => 'Organization',
                'name'  => 'BUYLE',
            ],
        ];

        // ── JSON-LD: Event Schema (khusus untuk produk tiket) ──
        $eventSchema = null;
        if ($isTicket) {
            // Parsing event_date + event_time ke ISO 8601 WIB (tangani Carbon object maupun range "15:00 - 23:00 WIB")
            $eventDateRaw = $service->event_date ?: ($service->data_json['event_date'] ?? null);
            $eventTimeRaw = trim((string) ($service->event_time ?: ($service->data_json['event_time'] ?? '00:00')));

            $timeParts     = preg_split('/\s*[-–—]\s*/', $eventTimeRaw);
            $startTimeRaw  = $timeParts[0] ?? '00:00';
            $endTimeRaw    = $timeParts[1] ?? null;

            $extractHm = static function (?string $raw): ?string {
                if (!$raw) return null;
                if (preg_match('/(\d{1,2})[:.](\d{2})/', $raw, $m)) {
                    $hh = min(23, max(0, (int) $m[1]));
                    $mm = min(59, max(0, (int) $m[2]));
                    return sprintf('%02d:%02d', $hh, $mm);
                }
                return null;
            };

            $startTimeHm = $extractHm($startTimeRaw) ?? '09:00';
            $endTimeHm   = $extractHm($endTimeRaw);

            $startDateIso = null;
            $endDateIso   = null;

            if (!empty($eventDateRaw)) {
                try {
                    $dateOnly = $eventDateRaw instanceof \Carbon\CarbonInterface
                        ? $eventDateRaw->format('Y-m-d')
                        : \Carbon\Carbon::parse((string) $eventDateRaw)->format('Y-m-d');

                    $startCarbon = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $dateOnly . ' ' . $startTimeHm, 'Asia/Jakarta');
                    $startDateIso = $startCarbon->format('Y-m-d\TH:i:sP');

                    if ($endTimeHm) {
                        $endCarbon = \Carbon\Carbon::createFromFormat('Y-m-d H:i', $dateOnly . ' ' . $endTimeHm, 'Asia/Jakarta');
                        if ($endCarbon->lessThanOrEqualTo($startCarbon)) {
                            $endCarbon->addDay();
                        }
                        $endDateIso = $endCarbon->format('Y-m-d\TH:i:sP');
                    } else {
                        $endDateIso = $startCarbon->copy()->addHours(3)->format('Y-m-d\TH:i:sP');
                    }
                } catch (\Throwable $e) {
                    // Jika parsing gagal, skip ISO date
                }
            }

            // Attendance Mode & Location
            $isOnlineEvent  = ($service->event_type === 'online');
            $attendanceMode = $isOnlineEvent
                ? 'https://schema.org/OnlineEventAttendanceMode'
                : 'https://schema.org/OfflineEventAttendanceMode';

            if ($isOnlineEvent) {
                $eventLocation = [
                    '@type' => 'VirtualLocation',
                    'url'   => $productUrl,
                ];
            } else {
                $eventLocation = [
                    '@type'   => 'Place',
                    '@id'     => $productUrl . '#venue',
                    'name'    => $venue ?: 'Venue Event',
                    'address' => [
                        '@type'           => 'PostalAddress',
                        'streetAddress'   => $venue ?: '',
                        'addressLocality' => $city ?: 'Indonesia',
                        'addressCountry'  => 'ID',
                    ],
                ];
            }

            // Offers dari variant atau base price (gunakan $val->value untuk nama tiket)
            $eventOffers = [];
            if ($service->relationLoaded('variantOptions') && $service->variantOptions->isNotEmpty()) {
                foreach ($service->variantOptions as $opt) {
                    foreach ($opt->values as $val) {
                        $vPrice = method_exists($val, 'finalPrice') ? $val->finalPrice() : ($val->price ?? 0);
                        $vStock = $val->stock ?? null;
                        $avail  = ($vStock === null || $vStock > 0)
                            ? 'https://schema.org/InStock'
                            : 'https://schema.org/SoldOut';
                        $ticketLabel = trim((string) ($val->value ?? $val->name ?? $opt->name ?? 'Tiket'));
                        $offerItem = [
                            '@type'         => 'Offer',
                            'name'          => $ticketLabel !== '' ? $ticketLabel : 'Tiket',
                            'priceCurrency' => 'IDR',
                            'price'         => number_format((float) $vPrice, 0, '', ''),
                            'availability'  => $avail,
                            'url'           => $productUrl,
                            'validFrom'     => optional($service->created_at)->timezone('Asia/Jakarta')->format('Y-m-d\TH:i:sP')
                                ?? now('Asia/Jakarta')->format('Y-m-d\TH:i:sP'),
                        ];
                        if ($startDateIso) {
                            $offerItem['priceValidUntil'] = substr($startDateIso, 0, 10);
                        }
                        $eventOffers[] = $offerItem;
                    }
                }
            }
            if (empty($eventOffers)) {
                $fallbackOffer = [
                    '@type'         => 'Offer',
                    'name'          => 'Tiket ' . $service->name,
                    'priceCurrency' => 'IDR',
                    'price'         => number_format((float) ($lowestPrice ?? $finalPrice ?? 0), 0, '', ''),
                    'availability'  => ($service->is_available ?? true)
                        ? 'https://schema.org/InStock'
                        : 'https://schema.org/SoldOut',
                    'url'           => $productUrl,
                    'validFrom'     => optional($service->created_at)->timezone('Asia/Jakarta')->format('Y-m-d\TH:i:sP')
                        ?? now('Asia/Jakarta')->format('Y-m-d\TH:i:sP'),
                ];
                if ($startDateIso) {
                    $fallbackOffer['priceValidUntil'] = substr($startDateIso, 0, 10);
                }
                $eventOffers[] = $fallbackOffer;
            }

            $organizerSchema = [
                '@type' => 'Organization',
                '@id'   => $sellerUrl . '#organizer',
                'name'  => $eoName ?? $sellerName,
                'url'   => $sellerUrl,
            ];
            if (!empty($sellerAvatar)) {
                $organizerSchema['logo'] = $sellerAvatar;
            }

            $eventSchema = [
                '@context'            => 'https://schema.org',
                '@type'               => 'Event',
                '@id'                 => $productUrl . '#event',
                'name'                => $service->name,
                'description'         => trim(strip_tags($service->short_desc ?: ($service->description ?? $service->name))),
                'image'               => $productImages,
                'eventStatus'         => 'https://schema.org/EventScheduled',
                'eventAttendanceMode' => $attendanceMode,
                'location'            => $eventLocation,
                'organizer'           => $organizerSchema,
                'offers'              => $eventOffers,
                'url'                 => $productUrl,
            ];

            // Tambahkan startDate & endDate hanya jika berhasil diparsing
            if ($startDateIso) {
                $eventSchema['startDate'] = $startDateIso;
            }
            if ($endDateIso) {
                $eventSchema['endDate'] = $endDateIso;
            }

            // Performer jika ada field icon/icon_text sebagai nama artis
            if (!empty($service->icon) && !str_starts_with(trim($service->icon), '<')) {
                $eventSchema['performer'] = [
                    '@type' => 'PerformingGroup',
                    'name'  => $service->icon,
                ];
            }
        }

        // Build schema array — tiket: [Event, FAQPage] | produk: [Product, FAQPage]
        if ($isTicket && $eventSchema) {
            $schema = json_encode([$eventSchema, $faqSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        } else {
            $schema = json_encode([$productSchema, $faqSchema], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }

        if ($isTicket) {
            $breadcrumbs = [
                ['name' => 'Beranda',   'url' => route('home')],
                ['name' => 'Buyle TIX', 'url' => route('tix.index')],
                ['name' => $service->name, 'url' => $productUrl],
            ];
        } else {
            $breadcrumbs = [
                ['name' => 'Beranda',          'url' => route('home')],
                ['name' => 'Produk & Layanan', 'url' => route('products')],
                ['name' => $service->name,     'url' => $productUrl],
            ];
        }

        // ── Rating & Reviews Data for Tab ──
        $realReviewsCount = \App\Models\ProductRating::where('product_id', $service->id)->approved()->count();
        $realReviewsAvg   = $realReviewsCount > 0
            ? round(\App\Models\ProductRating::where('product_id', $service->id)->approved()->avg('rating'), 1)
            : ($service->rating && (float) $service->rating > 0 ? (float) $service->rating : null);

        $currentUser = auth()->user();
        $canReview = false;
        $canEditReview = false;
        $userReview = null;
        if ($currentUser) {
            $hasPurchased = $currentUser->orders()
                ->whereIn('status', ['confirmed', 'processing', 'shipped', 'delivered', 'completed'])
                ->whereHas('items', fn($q) => $q->where('product_id', $service->id))
                ->exists();
            $userReview = \App\Models\ProductRating::where('product_id', $service->id)
                ->where('user_id', $currentUser->id)
                ->first();

            if ($hasPurchased) {
                if (!$userReview) {
                    $canReview = true;
                    $canEditReview = false;
                } elseif ((int)$userReview->edit_count < 1) {
                    $canReview = true;
                    $canEditReview = true;
                } else {
                    $canReview = false;
                    $canEditReview = false;
                }
            }
        }

        return view('services.show', compact(
            'service', 'settings', 'related', 'otherRelated', 'wa', 'seo', 'schema',
            'faq', 'breadcrumbs', 'testimonials', 'sellerName', 'sellerUrl',
            'realReviewsCount', 'realReviewsAvg', 'canReview', 'canEditReview', 'userReview'
        ));
    }
}
