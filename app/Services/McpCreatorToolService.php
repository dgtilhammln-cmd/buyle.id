<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\AnalyticsEvent;
use App\Models\CreatorProductGroup;
use App\Models\CreatorProfile;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSubCategory;
use App\Models\ProductVariantOption;
use App\Models\ProductVariantValue;
use App\Models\ProductVisit;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class McpCreatorToolService
{
    public const PROTOCOL_VERSION = '2025-03-26';

    public function getToolDefinitions(): array
    {
        return [
            [
                'name' => 'get_creator_overview',
                'description' => 'Ambil ringkasan toko kreator yang sedang login: nama toko, slug URL, total produk aktif, total order sukses, GMV, saldo tersedia, saldo tertahan, dan kunjungan produk 30 hari terakhir.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'get_sales_analytics',
                'description' => 'Ambil analitik penjualan, total order, total pendapatan kreator, dan produk terlaris dalam rentang hari tertentu (default 30 hari).',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'days' => [
                            'type' => 'integer',
                            'description' => 'Rentang jumlah hari ke belakang (1-365). Default 30.',
                            'minimum' => 1,
                            'maximum' => 365,
                        ],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'list_categories_and_groups',
                'description' => 'Ambil daftar kategori produk, sub-kategori, kelompok produk (group) milik kreator, serta domain link digital yang diizinkan (seperti drive.google.com, docs.google.com, canva.com, notion.so, figma.com, dropbox.com, dll). Panggil tool ini sebelum membuat produk digital agar ID kategori & grup akurat.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'list_creator_products',
                'description' => 'Daftar produk milik kreator yang sedang login dengan filter pencarian, tipe, status aktif, atau kelompok produk.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'search' => ['type' => 'string', 'description' => 'Kata kunci nama/deskripsi produk.'],
                        'product_type' => ['type' => 'string', 'enum' => ['digital', 'physical', 'makanan', 'service', 'ticket', 'external_link']],
                        'is_active' => ['type' => 'boolean', 'description' => 'Filter status aktif/nonaktif.'],
                        'creator_group_id' => ['type' => 'integer', 'description' => 'Filter ID kelompok produk kreator.'],
                        'limit' => ['type' => 'integer', 'minimum' => 1, 'maximum' => 50, 'description' => 'Jumlah hasil maksimal (default 20, maks 50).'],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'get_product_detail',
                'description' => 'Ambil detail lengkap satu produk milik kreator berdasarkan ID atau slug produk, termasuk kategori, link akses digital, harga, varian, dan FAQ.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'product_id' => ['type' => 'integer', 'description' => 'ID produk milik kreator.'],
                        'slug' => ['type' => 'string', 'description' => 'Slug produk milik kreator (alternatif selain product_id).'],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'create_digital_product',
                'description' => 'Buat & publikasikan produk digital baru ke akun kreator. Mendukung semua field formulir kreator: tipe produk, tipe harga (fixed/free/pay_what_you_want/traktir), harga normal, harga diskon, kategori & sub-kategori, kelompok produk, link akses Google Drive / Cloud (divalidasi otomatis), thumbnail URL atau base64 (dikompres otomatis ke WebP), deskripsi singkat & lengkap, varian, dan FAQ.',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['name'],
                    'properties' => [
                        'name' => ['type' => 'string', 'description' => 'Judul produk digital (wajib).'],
                        'product_type' => ['type' => 'string', 'enum' => ['digital', 'external_link', 'service'], 'description' => 'Tipe produk (default: digital).'],
                        'pricing_type' => ['type' => 'string', 'enum' => ['fixed', 'free', 'pay_what_you_want', 'traktir'], 'description' => 'Skema harga (default: fixed).'],
                        'price' => ['type' => 'number', 'minimum' => 0, 'description' => 'Harga normal dalam Rupiah. Isi 0 jika pricing_type=free.'],
                        'sale_price' => ['type' => 'number', 'minimum' => 0, 'description' => 'Harga diskon/coret dalam Rupiah (opsional, harus lebih kecil dari price).'],
                        'product_category_id' => ['type' => 'integer', 'description' => 'ID kategori dari list_categories_and_groups.'],
                        'product_sub_category_id' => ['type' => 'integer', 'description' => 'ID sub-kategori yang sesuai kategori.'],
                        'creator_group_id' => ['type' => 'integer', 'description' => 'ID kelompok produk milik kreator (opsional).'],
                        'short_desc' => ['type' => 'string', 'description' => 'Ringkasan singkat produk (maks 500 karakter).'],
                        'description' => ['type' => 'string', 'description' => 'Deskripsi lengkap produk (teks atau HTML aman).'],
                        'file_type' => ['type' => 'string', 'enum' => ['link', 'upload'], 'description' => 'Jenis akses file digital (default: link).'],
                        'digital_resource' => ['type' => 'string', 'description' => 'URL HTTPS akses produk digital, misal link Google Drive / Docs / Notion / Canva / Figma yang disalin kreator.'],
                        'cta_text' => ['type' => 'string', 'description' => 'Teks tombol CTA (opsional, maks 60 karakter).'],
                        'thumbnail_url' => ['type' => 'string', 'description' => 'URL gambar thumbnail publik (HTTPS) yang akan diunduh & dikompres otomatis ke WebP.'],
                        'thumbnail_base64' => ['type' => 'string', 'description' => 'Alternatif thumbnail dalam data URI base64 (mis. data:image/png;base64,...).'],
                        'stock' => ['type' => 'integer', 'minimum' => 0, 'description' => 'Kuota/stok produk. Default unlimited (999999).'],
                        'affiliate_commission_rate' => ['type' => 'number', 'minimum' => 0, 'maximum' => 90, 'description' => 'Persentase komisi afiliasi 0-90% (opsional).'],
                        'is_active' => ['type' => 'boolean', 'description' => 'Langsung tampil di toko (default true).'],
                        'meta_title' => ['type' => 'string', 'description' => 'Judul SEO opsional.'],
                        'meta_desc' => ['type' => 'string', 'description' => 'Deskripsi SEO opsional.'],
                        'faqs' => [
                            'type' => 'array',
                            'description' => 'Daftar FAQ [{question, answer}].',
                            'items' => [
                                'type' => 'object',
                                'required' => ['question', 'answer'],
                                'properties' => [
                                    'question' => ['type' => 'string'],
                                    'answer' => ['type' => 'string'],
                                ],
                            ],
                        ],
                        'variants' => [
                            'type' => 'array',
                            'description' => 'Grup varian produk [{name, values: [{value, price, stock}]}].',
                            'items' => [
                                'type' => 'object',
                                'required' => ['name', 'values'],
                                'properties' => [
                                    'name' => ['type' => 'string'],
                                    'values' => [
                                        'type' => 'array',
                                        'items' => [
                                            'type' => 'object',
                                            'required' => ['value'],
                                            'properties' => [
                                                'value' => ['type' => 'string'],
                                                'price' => ['type' => 'number', 'minimum' => 0],
                                                'stock' => ['type' => 'integer', 'minimum' => 0],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                        ],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => false, 'destructiveHint' => false],
            ],
            [
                'name' => 'update_creator_product',
                'description' => 'Perbarui produk milik kreator (harga, harga diskon, deskripsi, link Google Drive/cloud, kategori, kelompok produk, thumbnail, status aktif, atau FAQ).',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['product_id'],
                    'properties' => [
                        'product_id' => ['type' => 'integer', 'description' => 'ID produk milik kreator yang akan diubah.'],
                        'name' => ['type' => 'string'],
                        'pricing_type' => ['type' => 'string', 'enum' => ['fixed', 'free', 'pay_what_you_want', 'traktir']],
                        'price' => ['type' => 'number', 'minimum' => 0],
                        'sale_price' => ['type' => ['number', 'null'], 'minimum' => 0, 'description' => 'Isi null untuk menghapus diskon.'],
                        'product_category_id' => ['type' => 'integer'],
                        'product_sub_category_id' => ['type' => ['integer', 'null']],
                        'creator_group_id' => ['type' => ['integer', 'null']],
                        'short_desc' => ['type' => 'string'],
                        'description' => ['type' => 'string'],
                        'digital_resource' => ['type' => 'string'],
                        'cta_text' => ['type' => 'string'],
                        'thumbnail_url' => ['type' => 'string'],
                        'thumbnail_base64' => ['type' => 'string'],
                        'stock' => ['type' => 'integer', 'minimum' => 0],
                        'affiliate_commission_rate' => ['type' => ['number', 'null'], 'minimum' => 0, 'maximum' => 90],
                        'is_active' => ['type' => 'boolean'],
                        'meta_title' => ['type' => 'string'],
                        'meta_desc' => ['type' => 'string'],
                        'faqs' => [
                            'type' => 'array',
                            'items' => [
                                'type' => 'object',
                                'required' => ['question', 'answer'],
                                'properties' => [
                                    'question' => ['type' => 'string'],
                                    'answer' => ['type' => 'string'],
                                ],
                            ],
                        ],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => false, 'destructiveHint' => false],
            ],
            [
                'name' => 'manage_product_group',
                'description' => 'Buat atau perbarui kelompok produk (Creator Product Group) milik kreator.',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['action', 'name'],
                    'properties' => [
                        'action' => ['type' => 'string', 'enum' => ['create', 'update']],
                        'group_id' => ['type' => 'integer', 'description' => 'Wajib jika action=update.'],
                        'name' => ['type' => 'string', 'description' => 'Nama kelompok produk.'],
                        'description' => ['type' => 'string'],
                        'is_active' => ['type' => 'boolean'],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => false, 'destructiveHint' => false],
            ],
            [
                'name' => 'get_creator_settings',
                'description' => 'Ambil pengaturan profil toko kreator (nama toko, slug, deskripsi, jenis kreator, status toko aktif, tautan sosial, SEO meta). Data sensitif bank/PIN/password tidak pernah diekspos.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'update_creator_settings',
                'description' => 'Perbarui pengaturan dasar toko kreator: nama toko, deskripsi, tipe kreator, status aktif toko, link sosial media, serta SEO meta.',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'store_name' => ['type' => 'string', 'description' => 'Nama toko kreator (maks 100 karakter).'],
                        'store_description' => ['type' => 'string', 'description' => 'Bio/deskripsi singkat toko kreator.'],
                        'creator_type' => ['type' => 'string', 'description' => 'Kategori/jenis kreator (mis. Edukator, Desainer, Developer, Musisi).'],
                        'is_store_active' => ['type' => 'boolean', 'description' => 'Aktifkan/nonaktifkan tampilan storefront publik.'],
                        'meta_title' => ['type' => 'string'],
                        'meta_desc' => ['type' => 'string'],
                        'meta_keywords' => ['type' => 'string'],
                        'social_links' => [
                            'type' => 'object',
                            'description' => 'Key-value URL sosial media (mis. {"instagram": "https://...", "youtube": "https://..."}).',
                        ],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => false, 'destructiveHint' => false],
            ],
        ];
    }

    public function getResourceDefinitions(): array
    {
        return [
            [
                'uri' => 'buyle://creator/guide',
                'name' => 'Panduan Kreator MCP Buyle.id',
                'description' => 'Panduan ringkas workflow pengisian produk digital dan batasan keamanan konektor kreator.',
                'mimeType' => 'text/markdown',
            ],
            [
                'uri' => 'buyle://creator/allowed-domains',
                'name' => 'Daftar Domain Digital Diizinkan',
                'description' => 'Daftar domain penyimpanan cloud/file digital yang lolos validasi otomatis Buyle.id.',
                'mimeType' => 'application/json',
            ],
        ];
    }

    public function readResource(User $user, string $uri): array
    {
        if ($uri === 'buyle://creator/guide') {
            $md = "# Panduan Konektor MCP Kreator Buyle.id\n\n"
                . "Akun aktif: **{$user->name}** (`{$user->email}`)\n\n"
                . "## Alur Upload Produk Digital\n"
                . "1. Panggil `list_categories_and_groups` untuk melihat ID kategori, sub-kategori, dan grup produk.\n"
                . "2. Siapkan link file digital (misalnya Google Drive `https://drive.google.com/...` yang aksesnya dibuka).\n"
                . "3. Panggil `create_digital_product` dengan nama, kategori, skema harga (`fixed`/`free`/`pay_what_you_want`/`traktir`), harga normal, harga diskon opsional (`sale_price`), `digital_resource`, dan `thumbnail_url`.\n\n"
                . "## Batasan Keamanan\n"
                . "- Akses dibatasi hanya untuk data kreator yang sedang terhubung.\n"
                . "- Penarikan dana, rekening bank, password, PIN, serta data admin/kreator lain terkunci dan tidak dapat diakses AI.\n";

            return [
                'contents' => [
                    [
                        'uri' => $uri,
                        'mimeType' => 'text/markdown',
                        'text' => $md,
                    ],
                ],
            ];
        }

        if ($uri === 'buyle://creator/allowed-domains') {
            return [
                'contents' => [
                    [
                        'uri' => $uri,
                        'mimeType' => 'application/json',
                        'text' => json_encode([
                            'allowed_domains' => DigitalLinkValidator::getAllowedDomains(),
                            'note' => 'Link harus menggunakan HTTPS dan bukan pemendek URL berbahaya atau localhost/IP privat.',
                        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES),
                    ],
                ],
            ];
        }

        throw new \InvalidArgumentException("Resource tidak ditemukan: {$uri}");
    }

    public function callTool(User $user, string $toolName, array $args, array $grantedScopes = []): array
    {
        try {
            $requiredScope = match ($toolName) {
                'get_creator_overview',
                'list_categories_and_groups',
                'list_creator_products',
                'get_product_detail',
                'get_creator_settings' => 'creator:read',
                'get_sales_analytics' => 'creator:analytics',
                'create_digital_product',
                'update_creator_product',
                'manage_product_group' => 'creator:products',
                'update_creator_settings' => 'creator:settings',
                default => null,
            };

            if ($requiredScope === null) {
                throw new \InvalidArgumentException("Tool '{$toolName}' tidak dikenali atau tidak diizinkan.");
            }

            if (!empty($grantedScopes) && !in_array($requiredScope, $grantedScopes, true)) {
                throw new \RuntimeException("Akses ditolak: token tidak memiliki scope '{$requiredScope}'.");
            }

            $payload = match ($toolName) {
                'get_creator_overview'      => $this->getCreatorOverview($user),
                'get_sales_analytics'       => $this->getSalesAnalytics($user, $args),
                'list_categories_and_groups'=> $this->listCategoriesAndGroups($user),
                'list_creator_products'     => $this->listCreatorProducts($user, $args),
                'get_product_detail'        => $this->getProductDetail($user, $args),
                'create_digital_product'    => $this->createDigitalProduct($user, $args),
                'update_creator_product'    => $this->updateCreatorProduct($user, $args),
                'manage_product_group'      => $this->manageProductGroup($user, $args),
                'get_creator_settings'      => $this->getCreatorSettings($user),
                'update_creator_settings'   => $this->updateCreatorSettings($user, $args),
            };

            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    ],
                ],
                'isError' => false,
            ];
        } catch (\Throwable $e) {
            return [
                'content' => [
                    [
                        'type' => 'text',
                        'text' => 'Error: ' . $e->getMessage(),
                    ],
                ],
                'isError' => true,
            ];
        }
    }

    private function ensureCreatorAccount(User $user): void
    {
        if ($user->role === 'buyer' && !$user->creatorProfile) {
            throw new \RuntimeException('Akun ini masih berstatus Pembeli. Buka https://buyle.id/creator/onboarding untuk mengaktifkan akun Kreator terlebih dahulu.');
        }
    }

    private function getCreatorOverview(User $user): array
    {
        $this->ensureCreatorAccount($user);
        $profile = CreatorProfile::getOrCreateForUser($user);
        $balance = SellerBalanceService::calculateBalance($user);

        $totalProducts = Product::where('seller_id', $user->id)->count();
        $activeProducts = Product::where('seller_id', $user->id)->where('is_active', true)->count();
        $digitalProducts = Product::where('seller_id', $user->id)->where('product_type', 'digital')->count();

        $paidStatuses = $this->paidStatuses();
        $orderStats = OrderItem::where('seller_id', $user->id)
            ->whereHas('order', fn ($q) => $q->whereIn('status', $paidStatuses))
            ->selectRaw('COUNT(DISTINCT order_id) as total_orders, COALESCE(SUM(qty), 0) as total_units, COALESCE(SUM(creator_earnings), 0) as total_earnings')
            ->first();

        $visits30d = ProductVisit::where('seller_id', $user->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        $bioClicks30d = AnalyticsEvent::where('bio_creator_id', $user->id)
            ->where('event_type', 'bio_link_click')
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        $slug = $profile->store_slug ?: $user->username;

        return [
            'creator' => [
                'id' => $user->id,
                'name' => $user->name,
                'store_name' => $profile->store_name ?: $user->name,
                'store_slug' => $slug,
                'store_url' => $slug ? url('/' . ltrim($slug, '/')) : null,
                'is_verified' => (bool) $profile->is_verified,
            ],
            'products_summary' => [
                'total' => $totalProducts,
                'active' => $activeProducts,
                'digital' => $digitalProducts,
            ],
            'sales_summary' => [
                'total_paid_orders' => (int) ($orderStats->total_orders ?? 0),
                'total_units_sold' => (int) ($orderStats->total_units ?? 0),
                'total_creator_earnings_idr' => (float) ($orderStats->total_earnings ?? 0),
                'gmv_idr' => (float) ($balance['gmv'] ?? 0),
                'available_balance_idr' => (float) ($balance['available_balance'] ?? 0),
                'hold_balance_idr' => (float) ($balance['total_hold_balance'] ?? 0),
            ],
            'traffic_last_30_days' => [
                'product_visits' => $visits30d,
                'bio_link_clicks' => $bioClicks30d,
            ],
        ];
    }

    private function getSalesAnalytics(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $days = max(1, min(365, (int) ($args['days'] ?? 30)));
        $since = now()->subDays($days);
        $paidStatuses = $this->paidStatuses();

        $summary = OrderItem::where('seller_id', $user->id)
            ->where('created_at', '>=', $since)
            ->whereHas('order', fn ($q) => $q->whereIn('status', $paidStatuses))
            ->selectRaw('COUNT(DISTINCT order_id) as total_orders, COALESCE(SUM(qty), 0) as total_units, COALESCE(SUM(subtotal), 0) as gross_sales, COALESCE(SUM(creator_earnings), 0) as creator_earnings')
            ->first();

        $topProducts = OrderItem::where('seller_id', $user->id)
            ->where('created_at', '>=', $since)
            ->whereHas('order', fn ($q) => $q->whereIn('status', $paidStatuses))
            ->selectRaw('product_id, product_name, SUM(qty) as units_sold, SUM(creator_earnings) as earnings')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('earnings')
            ->limit(10)
            ->get()
            ->map(fn ($row) => [
                'product_id' => $row->product_id,
                'product_name' => $row->product_name,
                'units_sold' => (int) $row->units_sold,
                'earnings_idr' => (float) $row->earnings,
            ])
            ->values();

        $visits = ProductVisit::where('seller_id', $user->id)
            ->where('created_at', '>=', $since)
            ->count();

        return [
            'period_days' => $days,
            'since' => $since->toIso8601String(),
            'total_orders' => (int) ($summary->total_orders ?? 0),
            'total_units_sold' => (int) ($summary->total_units ?? 0),
            'gross_sales_idr' => (float) ($summary->gross_sales ?? 0),
            'creator_earnings_idr' => (float) ($summary->creator_earnings ?? 0),
            'product_visits' => $visits,
            'top_products' => $topProducts,
        ];
    }

    private function listCategoriesAndGroups(User $user): array
    {
        $categories = ProductCategory::where('is_active', true)
            ->with(['subCategories' => fn ($q) => $q->where('is_active', true)->orderBy('order')])
            ->orderBy('order')
            ->get()
            ->map(fn ($cat) => [
                'id' => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug,
                'tab' => $cat->tab,
                'sub_categories' => $cat->subCategories->map(fn ($sub) => [
                    'id' => $sub->id,
                    'name' => $sub->name,
                    'slug' => $sub->slug,
                ])->values(),
            ])
            ->values();

        $groups = CreatorProductGroup::where('seller_id', $user->id)
            ->orderBy('order')
            ->orderBy('id')
            ->get(['id', 'name', 'slug', 'description', 'is_active'])
            ->map(fn ($g) => [
                'id' => $g->id,
                'name' => $g->name,
                'slug' => $g->slug,
                'description' => $g->description,
                'is_active' => (bool) $g->is_active,
            ])
            ->values();

        return [
            'categories' => $categories,
            'creator_product_groups' => $groups,
            'allowed_digital_domains' => DigitalLinkValidator::getAllowedDomains(),
            'pricing_types' => ['fixed', 'free', 'pay_what_you_want', 'traktir'],
            'product_types_for_mcp' => ['digital', 'external_link', 'service'],
        ];
    }

    private function listCreatorProducts(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $limit = max(1, min(50, (int) ($args['limit'] ?? 20)));

        $query = Product::where('seller_id', $user->id)
            ->with(['category:id,name', 'subCategory:id,name', 'creatorGroup:id,name'])
            ->orderByDesc('id');

        if (!empty($args['search'])) {
            $kw = trim((string) $args['search']);
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('short_desc', 'like', "%{$kw}%");
            });
        }
        if (!empty($args['product_type'])) {
            $query->where('product_type', $args['product_type']);
        }
        if (array_key_exists('is_active', $args) && $args['is_active'] !== null) {
            $query->where('is_active', (bool) $args['is_active']);
        }
        if (!empty($args['creator_group_id'])) {
            $query->where('creator_group_id', (int) $args['creator_group_id']);
        }

        $products = $query->limit($limit)->get()->map(fn (Product $p) => [
            'id' => $p->id,
            'name' => $p->name,
            'slug' => $p->slug,
            'product_type' => $p->product_type,
            'pricing_type' => $p->pricing_type,
            'price' => (float) $p->price,
            'sale_price' => $p->sale_price !== null ? (float) $p->sale_price : null,
            'category' => $p->category?->name,
            'sub_category' => $p->subCategory?->name,
            'creator_group' => $p->creatorGroup?->name,
            'is_active' => (bool) $p->is_active,
            'stock' => $p->stock,
            'image_url' => $p->image ? $p->image_url : null,
            'public_url' => url('/produk/' . $p->slug),
            'created_at' => $p->created_at?->toIso8601String(),
        ])->values();

        return [
            'count' => $products->count(),
            'products' => $products,
        ];
    }

    private function getProductDetail(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $query = Product::where('seller_id', $user->id)
            ->with(['category:id,name', 'subCategory:id,name', 'creatorGroup:id,name', 'variantOptions.values']);

        if (!empty($args['product_id'])) {
            $product = $query->where('id', (int) $args['product_id'])->first();
        } elseif (!empty($args['slug'])) {
            $product = $query->where('slug', trim((string) $args['slug']))->first();
        } else {
            throw new \InvalidArgumentException('Harap sertakan product_id atau slug.');
        }

        if (!$product) {
            throw new \RuntimeException('Produk tidak ditemukan di akun kreator Anda.');
        }

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'product_type' => $product->product_type,
            'pricing_type' => $product->pricing_type,
            'price' => (float) $product->price,
            'sale_price' => $product->sale_price !== null ? (float) $product->sale_price : null,
            'product_category_id' => $product->product_category_id,
            'category_name' => $product->category?->name,
            'product_sub_category_id' => $product->product_sub_category_id,
            'sub_category_name' => $product->subCategory?->name,
            'creator_group_id' => $product->creator_group_id,
            'creator_group_name' => $product->creatorGroup?->name,
            'short_desc' => $product->short_desc,
            'description' => $product->description,
            'file_type' => $product->file_type,
            'digital_resource' => $product->digital_resource,
            'cta_text' => $product->cta_text,
            'stock' => $product->stock,
            'affiliate_commission_rate' => $product->affiliate_commission_rate !== null ? (float) $product->affiliate_commission_rate : null,
            'is_active' => (bool) $product->is_active,
            'meta_title' => $product->meta_title,
            'meta_desc' => $product->meta_desc,
            'faqs' => $product->faqs ?? [],
            'variants' => $product->variantOptions->map(fn ($opt) => [
                'id' => $opt->id,
                'name' => $opt->name,
                'values' => $opt->values->map(fn ($v) => [
                    'id' => $v->id,
                    'value' => $v->value,
                    'price' => $v->price !== null ? (float) $v->price : null,
                    'stock' => $v->stock,
                ])->values(),
            ])->values(),
            'image_url' => $product->image ? $product->image_url : null,
            'public_url' => url('/produk/' . $product->slug),
        ];
    }

    private function createDigitalProduct(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);

        $name = $this->sanitizePlainText((string) ($args['name'] ?? ''), 180);
        if ($name === '') {
            throw new \InvalidArgumentException('Nama produk wajib diisi.');
        }

        $productType = (string) ($args['product_type'] ?? 'digital');
        if (!in_array($productType, ['digital', 'external_link', 'service'], true)) {
            throw new \InvalidArgumentException('Tipe produk untuk MCP dibatasi ke: digital, external_link, atau service.');
        }

        $pricingType = (string) ($args['pricing_type'] ?? 'fixed');
        if (!in_array($pricingType, ['fixed', 'free', 'pay_what_you_want', 'traktir'], true)) {
            throw new \InvalidArgumentException('pricing_type harus salah satu dari: fixed, free, pay_what_you_want, traktir.');
        }

        $price = $pricingType === 'free' ? 0.0 : (float) ($args['price'] ?? 0);
        if (!is_finite($price) || $price < 0 || $price > 1000000000) {
            throw new \InvalidArgumentException('Harga harus berada di rentang 0 sampai Rp 1.000.000.000.');
        }

        $salePrice = isset($args['sale_price']) && $args['sale_price'] !== null ? (float) $args['sale_price'] : null;
        if ($salePrice !== null && (!is_finite($salePrice) || $salePrice <= 0 || ($price > 0 && $salePrice >= $price))) {
            throw new \InvalidArgumentException('sale_price harus lebih besar dari 0 dan lebih kecil dari harga normal (price).');
        }
        if ($pricingType === 'free') {
            $salePrice = null;
        }

        [$categoryId, $subCategoryId] = $this->resolveCategoryIds(
            isset($args['product_category_id']) ? (int) $args['product_category_id'] : null,
            isset($args['product_sub_category_id']) ? (int) $args['product_sub_category_id'] : null
        );

        $creatorGroupId = $this->resolveCreatorGroupId(
            $user,
            isset($args['creator_group_id']) ? (int) $args['creator_group_id'] : null
        );

        $fileType = (string) ($args['file_type'] ?? 'link');
        $digitalResource = isset($args['digital_resource']) ? trim((string) $args['digital_resource']) : null;

        if ($productType === 'digital' && $fileType === 'link' && !empty($digitalResource)) {
            $check = (new DigitalLinkValidator())->validate($digitalResource);
            if (!$check['valid']) {
                throw new \InvalidArgumentException(
                    'Link digital_resource ditolak: ' . ($check['reason'] ?? 'Format URL tidak valid.')
                    . ' Domain yang diizinkan: ' . implode(', ', DigitalLinkValidator::getAllowedDomains())
                );
            }
        } elseif ($productType === 'external_link' && !empty($digitalResource)) {
            $parsedExt = parse_url($digitalResource);
            if (
                !filter_var($digitalResource, FILTER_VALIDATE_URL)
                || strtolower((string) ($parsedExt['scheme'] ?? '')) !== 'https'
                || isset($parsedExt['user'])
                || isset($parsedExt['pass'])
                || !$this->resolvePublicIp((string) ($parsedExt['host'] ?? ''))
            ) {
                throw new \InvalidArgumentException('Link external_link wajib menggunakan HTTPS publik yang valid.');
            }
        }

        $imagePath = $this->resolveThumbnail($args['thumbnail_url'] ?? null, $args['thumbnail_base64'] ?? null);

        $shortDesc = $this->sanitizePlainText((string) ($args['short_desc'] ?? ''), 500);
        $description = $this->sanitizeRichText((string) ($args['description'] ?? $shortDesc));
        if ($shortDesc === '' && $description !== '') {
            $shortDesc = Str::limit(strip_tags($description), 200);
        }

        $faqs = $this->normalizeFaqs($args['faqs'] ?? []);
        $stock = isset($args['stock']) ? min(9999999, max(0, (int) $args['stock'])) : 999999;

        $commissionRate = isset($args['affiliate_commission_rate']) ? (float) $args['affiliate_commission_rate'] : null;
        if ($commissionRate !== null && ($commissionRate < 0 || $commissionRate > 90)) {
            throw new \InvalidArgumentException('affiliate_commission_rate harus berada di rentang 0-90.');
        }

        $product = DB::transaction(function () use (
            $user, $name, $productType, $pricingType, $price, $salePrice,
            $categoryId, $subCategoryId, $creatorGroupId, $shortDesc, $description,
            $fileType, $digitalResource, $args, $imagePath, $stock, $commissionRate, $faqs
        ) {
            $slug = Str::slug($name) . '-' . strtolower(Str::random(5));

            $product = Product::create([
                'seller_id' => $user->id,
                'product_category_id' => $categoryId,
                'product_sub_category_id' => $subCategoryId,
                'creator_group_id' => $creatorGroupId,
                'product_type' => $productType,
                'pricing_type' => $pricingType,
                'name' => $name,
                'slug' => $slug,
                'short_desc' => $shortDesc,
                'description' => $description,
                'price' => $price,
                'sale_price' => $salePrice,
                'stock' => $stock,
                'image' => $imagePath,
                'file_type' => $fileType,
                'digital_resource' => $digitalResource ?: null,
                'cta_text' => !empty($args['cta_text']) ? $this->sanitizePlainText((string) $args['cta_text'], 60) : null,
                'affiliate_commission_rate' => $commissionRate,
                'is_active' => array_key_exists('is_active', $args) ? (bool) $args['is_active'] : true,
                'meta_title' => !empty($args['meta_title']) ? $this->sanitizePlainText((string) $args['meta_title'], 160) : null,
                'meta_desc' => !empty($args['meta_desc']) ? $this->sanitizePlainText((string) $args['meta_desc'], 300) : null,
                'faqs' => !empty($faqs) ? $faqs : null,
            ]);

            if (!empty($args['variants']) && is_array($args['variants'])) {
                $this->syncVariants($product, $args['variants'], $price);
            }

            return $product;
        });

        return [
            'status' => 'created',
            'message' => 'Produk digital berhasil dibuat & dipublikasikan.',
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'product_type' => $product->product_type,
                'pricing_type' => $product->pricing_type,
                'price' => (float) $product->price,
                'sale_price' => $product->sale_price !== null ? (float) $product->sale_price : null,
                'image_url' => $product->image ? $product->image_url : null,
                'public_url' => url('/produk/' . $product->slug),
                'edit_url' => url('/creator/products/' . $product->id . '/edit'),
            ],
        ];
    }

    private function updateCreatorProduct(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $productId = (int) ($args['product_id'] ?? 0);
        if ($productId <= 0) {
            throw new \InvalidArgumentException('product_id wajib diisi.');
        }

        $product = Product::where('seller_id', $user->id)->where('id', $productId)->first();
        if (!$product) {
            throw new \RuntimeException('Produk tidak ditemukan atau bukan milik akun kreator Anda.');
        }

        $updates = [];

        if (isset($args['name'])) {
            $cleanName = $this->sanitizePlainText((string) $args['name'], 180);
            if ($cleanName === '') {
                throw new \InvalidArgumentException('Nama produk tidak boleh kosong.');
            }
            $updates['name'] = $cleanName;
        }

        if (isset($args['pricing_type'])) {
            $pt = (string) $args['pricing_type'];
            if (!in_array($pt, ['fixed', 'free', 'pay_what_you_want', 'traktir'], true)) {
                throw new \InvalidArgumentException('pricing_type tidak valid.');
            }
            $updates['pricing_type'] = $pt;
            if ($pt === 'free') {
                $updates['price'] = 0;
                $updates['sale_price'] = null;
            }
        }

        $effectivePrice = isset($args['price']) ? (float) $args['price'] : (float) ($updates['price'] ?? $product->price);
        if (isset($args['price']) && ($updates['pricing_type'] ?? $product->pricing_type) !== 'free') {
            if (!is_finite($effectivePrice) || $effectivePrice < 0 || $effectivePrice > 1000000000) {
                throw new \InvalidArgumentException('Harga harus berada di rentang 0 sampai Rp 1.000.000.000.');
            }
            $updates['price'] = $effectivePrice;
        }

        if (array_key_exists('sale_price', $args)) {
            if ($args['sale_price'] === null) {
                $updates['sale_price'] = null;
            } else {
                $sp = (float) $args['sale_price'];
                if (!is_finite($sp) || $sp <= 0 || ($effectivePrice > 0 && $sp >= $effectivePrice)) {
                    throw new \InvalidArgumentException('sale_price harus > 0 dan < price.');
                }
                $updates['sale_price'] = $sp;
            }
        }

        if (isset($args['product_category_id']) || array_key_exists('product_sub_category_id', $args)) {
            [$catId, $subId] = $this->resolveCategoryIds(
                isset($args['product_category_id']) ? (int) $args['product_category_id'] : $product->product_category_id,
                array_key_exists('product_sub_category_id', $args)
                    ? ($args['product_sub_category_id'] !== null ? (int) $args['product_sub_category_id'] : null)
                    : $product->product_sub_category_id
            );
            $updates['product_category_id'] = $catId;
            $updates['product_sub_category_id'] = $subId;
        }

        if (array_key_exists('creator_group_id', $args)) {
            $updates['creator_group_id'] = $args['creator_group_id'] !== null
                ? $this->resolveCreatorGroupId($user, (int) $args['creator_group_id'])
                : null;
        }

        if (isset($args['digital_resource'])) {
            $link = trim((string) $args['digital_resource']);
            if ($link !== '' && $product->product_type === 'digital') {
                $check = (new DigitalLinkValidator())->validate($link);
                if (!$check['valid']) {
                    throw new \InvalidArgumentException('Link digital_resource ditolak: ' . ($check['reason'] ?? 'Format URL tidak valid.'));
                }
            }
            $updates['digital_resource'] = $link !== '' ? $link : null;
        }

        if (isset($args['short_desc'])) {
            $updates['short_desc'] = $this->sanitizePlainText((string) $args['short_desc'], 500);
        }
        if (isset($args['description'])) {
            $updates['description'] = $this->sanitizeRichText((string) $args['description']);
        }
        if (isset($args['cta_text'])) {
            $updates['cta_text'] = $this->sanitizePlainText((string) $args['cta_text'], 60);
        }
        if (isset($args['stock'])) {
            $updates['stock'] = min(9999999, max(0, (int) $args['stock']));
        }
        if (array_key_exists('affiliate_commission_rate', $args)) {
            if ($args['affiliate_commission_rate'] !== null) {
                $rate = (float) $args['affiliate_commission_rate'];
                if ($rate < 0 || $rate > 90) {
                    throw new \InvalidArgumentException('affiliate_commission_rate harus 0-90.');
                }
                $updates['affiliate_commission_rate'] = $rate;
            } else {
                $updates['affiliate_commission_rate'] = null;
            }
        }
        if (isset($args['is_active'])) {
            $updates['is_active'] = (bool) $args['is_active'];
        }
        if (isset($args['meta_title'])) {
            $updates['meta_title'] = $this->sanitizePlainText((string) $args['meta_title'], 160);
        }
        if (isset($args['meta_desc'])) {
            $updates['meta_desc'] = $this->sanitizePlainText((string) $args['meta_desc'], 300);
        }
        if (isset($args['faqs'])) {
            $updates['faqs'] = $this->normalizeFaqs($args['faqs']);
        }

        if (!empty($args['thumbnail_url']) || !empty($args['thumbnail_base64'])) {
            $newImg = $this->resolveThumbnail($args['thumbnail_url'] ?? null, $args['thumbnail_base64'] ?? null);
            if ($newImg) {
                $updates['image'] = $newImg;
            }
        }

        if (!empty($updates)) {
            $product->update($updates);
            $product->refresh();
        }

        return [
            'status' => 'updated',
            'message' => 'Produk berhasil diperbarui.',
            'product' => [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'price' => (float) $product->price,
                'sale_price' => $product->sale_price !== null ? (float) $product->sale_price : null,
                'is_active' => (bool) $product->is_active,
                'public_url' => url('/produk/' . $product->slug),
            ],
        ];
    }

    private function manageProductGroup(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $action = (string) ($args['action'] ?? 'create');
        $name = $this->sanitizePlainText((string) ($args['name'] ?? ''), 100);

        if ($name === '') {
            throw new \InvalidArgumentException('Nama kelompok produk wajib diisi.');
        }

        if ($action === 'update') {
            $groupId = (int) ($args['group_id'] ?? 0);
            $group = CreatorProductGroup::where('seller_id', $user->id)->where('id', $groupId)->first();
            if (!$group) {
                throw new \RuntimeException('Kelompok produk tidak ditemukan.');
            }
            $group->update([
                'name' => $name,
                'description' => isset($args['description']) ? $this->sanitizePlainText((string) $args['description'], 400) : $group->description,
                'is_active' => array_key_exists('is_active', $args) ? (bool) $args['is_active'] : $group->is_active,
            ]);

            return ['status' => 'updated', 'group' => $group->only(['id', 'name', 'slug', 'description', 'is_active'])];
        }

        $currentCount = CreatorProductGroup::where('seller_id', $user->id)->count();
        if ($currentCount >= 100) {
            throw new \RuntimeException('Batas maksimal 100 kelompok produk telah tercapai.');
        }

        $maxOrder = (int) CreatorProductGroup::where('seller_id', $user->id)->max('order');
        $group = CreatorProductGroup::create([
            'seller_id' => $user->id,
            'name' => $name,
            'slug' => Str::slug($name) . '-' . strtolower(Str::random(4)),
            'description' => isset($args['description']) ? $this->sanitizePlainText((string) $args['description'], 400) : null,
            'order' => $maxOrder + 1,
            'is_active' => array_key_exists('is_active', $args) ? (bool) $args['is_active'] : true,
        ]);

        return ['status' => 'created', 'group' => $group->only(['id', 'name', 'slug', 'description', 'is_active'])];
    }

    private function getCreatorSettings(User $user): array
    {
        $this->ensureCreatorAccount($user);
        $profile = CreatorProfile::getOrCreateForUser($user);
        $bioConfig = is_array($profile->bio_config) ? $profile->bio_config : [];
        $slug = $profile->store_slug ?: $user->username;

        return [
            'store_name' => $profile->store_name ?: $user->name,
            'store_slug' => $slug,
            'store_url' => $slug ? url('/' . ltrim($slug, '/')) : null,
            'store_description' => $profile->store_description,
            'creator_type' => $profile->creator_type,
            'is_store_active' => (bool) ($bioConfig['is_store_active'] ?? true),
            'social_links' => $profile->social_links ?? (object) [],
            'meta_title' => $profile->meta_title,
            'meta_desc' => $profile->meta_desc,
            'meta_keywords' => $profile->meta_keywords,
            'is_verified' => (bool) $profile->is_verified,
        ];
    }

    private function updateCreatorSettings(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $profile = CreatorProfile::getOrCreateForUser($user);
        $updates = [];

        if (isset($args['store_name'])) {
            $storeName = $this->sanitizePlainText((string) $args['store_name'], 100);
            if ($storeName === '') {
                throw new \InvalidArgumentException('store_name tidak boleh kosong.');
            }
            $updates['store_name'] = $storeName;
        }
        if (isset($args['store_description'])) {
            $updates['store_description'] = $this->sanitizePlainText((string) $args['store_description'], 1000);
        }
        if (isset($args['creator_type'])) {
            $updates['creator_type'] = $this->sanitizePlainText((string) $args['creator_type'], 60);
        }
        if (isset($args['meta_title'])) {
            $updates['meta_title'] = $this->sanitizePlainText((string) $args['meta_title'], 160);
        }
        if (isset($args['meta_desc'])) {
            $updates['meta_desc'] = $this->sanitizePlainText((string) $args['meta_desc'], 300);
        }
        if (isset($args['meta_keywords'])) {
            $updates['meta_keywords'] = $this->sanitizePlainText((string) $args['meta_keywords'], 300);
        }
        if (isset($args['social_links']) && is_array($args['social_links'])) {
            $cleanSocial = is_array($profile->social_links) ? $profile->social_links : [];
            foreach ($args['social_links'] as $k => $v) {
                $key = preg_replace('/[^a-z0-9_]/', '', strtolower((string) $k));
                if ($key === '') {
                    continue;
                }
                $val = trim((string) $v);
                if ($val === '') {
                    unset($cleanSocial[$key]);
                } elseif (
                    strlen($val) <= 300
                    && filter_var($val, FILTER_VALIDATE_URL)
                    && in_array(strtolower((string) parse_url($val, PHP_URL_SCHEME)), ['http', 'https'], true)
                ) {
                    $cleanSocial[$key] = $val;
                }
            }
            $updates['social_links'] = $cleanSocial;
        }
        if (array_key_exists('is_store_active', $args)) {
            $bioConfig = is_array($profile->bio_config) ? $profile->bio_config : [];
            $bioConfig['is_store_active'] = (bool) $args['is_store_active'];
            $updates['bio_config'] = $bioConfig;
        }

        if (!empty($updates)) {
            $profile->update($updates);
            $profile->refresh();
        }

        return [
            'status' => 'updated',
            'message' => 'Pengaturan toko kreator berhasil disimpan.',
            'settings' => $this->getCreatorSettings($user),
        ];
    }

    private function resolveCategoryIds(?int $categoryId, ?int $subCategoryId): array
    {
        if ($categoryId) {
            $cat = ProductCategory::where('id', $categoryId)->where('is_active', true)->first();
            if (!$cat) {
                throw new \InvalidArgumentException("Kategori ID {$categoryId} tidak ditemukan atau nonaktif.");
            }
        } else {
            $cat = ProductCategory::where('is_active', true)->orderBy('order')->first();
            if (!$cat) {
                throw new \RuntimeException('Belum ada kategori produk aktif di sistem.');
            }
            $categoryId = $cat->id;
        }

        if ($subCategoryId) {
            $sub = ProductSubCategory::where('id', $subCategoryId)
                ->where('category_id', $categoryId)
                ->first();
            if (!$sub) {
                throw new \InvalidArgumentException("Sub-kategori ID {$subCategoryId} tidak cocok dengan kategori ID {$categoryId}.");
            }
        }

        return [$categoryId, $subCategoryId];
    }

    private function resolveCreatorGroupId(User $user, ?int $groupId): ?int
    {
        if (!$groupId) {
            return null;
        }
        $exists = CreatorProductGroup::where('id', $groupId)
            ->where('seller_id', $user->id)
            ->exists();
        if (!$exists) {
            throw new \InvalidArgumentException("Kelompok produk ID {$groupId} bukan milik akun kreator Anda.");
        }

        return $groupId;
    }

    private function resolveThumbnail(?string $thumbnailUrl, ?string $thumbnailBase64): ?string
    {
        if (!empty($thumbnailUrl)) {
            return $this->downloadSafeThumbnail(trim($thumbnailUrl));
        }

        if (!empty($thumbnailBase64)) {
            if (!preg_match('/^data:image\/(png|jpe?g|webp);base64,(.+)$/i', trim($thumbnailBase64), $m)) {
                throw new \InvalidArgumentException('Format thumbnail_base64 harus data URI PNG/JPG/WEBP.');
            }
            $raw = base64_decode($m[2], true);
            if ($raw === false || strlen($raw) > 5 * 1024 * 1024) {
                throw new \InvalidArgumentException('Ukuran thumbnail_base64 tidak valid atau melebihi 5MB.');
            }

            return $this->transcodeToSafeWebp($raw);
        }

        return null;
    }

    private function downloadSafeThumbnail(string $url): string
    {
        if (strlen($url) > 1500 || !filter_var($url, FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException('Format thumbnail_url tidak valid.');
        }

        $parts = parse_url($url);
        if (
            !$parts
            || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
            || isset($parts['user'])
            || isset($parts['pass'])
        ) {
            throw new \InvalidArgumentException('thumbnail_url wajib menggunakan URL HTTPS publik tanpa kredensial.');
        }

        if (isset($parts['port']) && (int) $parts['port'] !== 443) {
            throw new \InvalidArgumentException('thumbnail_url hanya diizinkan pada port HTTPS standar (443).');
        }

        $host = strtolower((string) ($parts['host'] ?? ''));
        $pinnedIp = $this->resolvePublicIp($host);
        if (!$pinnedIp) {
            throw new \InvalidArgumentException('Host thumbnail_url tidak mengarah ke alamat IP publik yang aman.');
        }

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_MAXREDIRS => 0,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
            CURLOPT_MAXFILESIZE => 5 * 1024 * 1024,
            CURLOPT_RESOLVE => ["{$host}:443:{$pinnedIp}"],
            CURLOPT_USERAGENT => 'BuyleMCPBot/1.0',
        ]);
        $binary = curl_exec($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !is_string($binary) || $binary === '') {
            throw new \RuntimeException("Gagal mengunduh gambar dari thumbnail_url (HTTP {$httpCode}). Redirect tidak diikuti demi keamanan.");
        }

        return $this->transcodeToSafeWebp($binary);
    }

    private function resolvePublicIp(string $host): ?string
    {
        $host = rtrim(strtolower(trim($host)), '.');
        if (
            $host === ''
            || $host === 'localhost'
            || str_ends_with($host, '.local')
            || str_ends_with($host, '.internal')
            || str_ends_with($host, '.localhost')
            || str_ends_with($host, '.arpa')
        ) {
            return null;
        }

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            return filter_var($host, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)
                ? $host
                : null;
        }

        $ips = [];
        $records = @dns_get_record($host, DNS_A | DNS_AAAA);
        if (is_array($records)) {
            foreach ($records as $rec) {
                if (!empty($rec['ip'])) {
                    $ips[] = $rec['ip'];
                } elseif (!empty($rec['ipv6'])) {
                    $ips[] = $rec['ipv6'];
                }
            }
        }

        if (empty($ips)) {
            $v4 = @gethostbynamel($host);
            if (is_array($v4)) {
                $ips = $v4;
            }
        }

        if (empty($ips)) {
            return null;
        }

        // Fail closed jika ada SATU SAJA record IP mengarah ke jaringan privat/reserved
        $firstPublic = null;
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
                return null;
            }
            if ($firstPublic === null) {
                $firstPublic = $ip;
            }
        }

        return $firstPublic;
    }

    private function transcodeToSafeWebp(string $binary): string
    {
        if (strlen($binary) > 5 * 1024 * 1024) {
            throw new \InvalidArgumentException('Ukuran gambar melebihi batas 5MB.');
        }

        $info = @getimagesizefromstring($binary);
        if (!$info || empty($info[0]) || empty($info[1]) || $info[0] < 10 || $info[1] < 10 || $info[0] > 8000 || $info[1] > 8000) {
            throw new \InvalidArgumentException('Dimensi atau format gambar tidak valid (min 10x10, maks 8000x8000 px).');
        }

        $img = @imagecreatefromstring($binary);
        if (!$img) {
            throw new \InvalidArgumentException('Data gambar tidak dapat didekode.');
        }

        $dir = storage_path('app/public/products');
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }

        $useWebp = function_exists('imagewebp');
        $ext = $useWebp ? 'webp' : 'jpg';
        $filename = 'mcp_' . Str::random(16) . '_' . time() . '.' . $ext;
        $fullPath = $dir . DIRECTORY_SEPARATOR . $filename;

        $w = imagesx($img);
        $h = imagesy($img);
        if ($w > 1200) {
            $newH = max(1, (int) round($h * (1200 / $w)));
            $resized = imagescale($img, 1200, $newH);
            imagedestroy($img);
            if (!$resized) {
                throw new \RuntimeException('Gagal mengubah ukuran gambar.');
            }
            $img = $resized;
        }

        imagepalettetotruecolor($img);
        if ($useWebp) {
            imagewebp($img, $fullPath, 82);
        } else {
            imagejpeg($img, $fullPath, 85);
        }
        imagedestroy($img);

        return 'products/' . $filename;
    }

    private function syncVariants(Product $product, array $variants, float $basePrice): void
    {
        foreach (array_slice($variants, 0, 5) as $optData) {
            $optName = $this->sanitizePlainText((string) ($optData['name'] ?? ''), 80);
            if ($optName === '' || empty($optData['values']) || !is_array($optData['values'])) {
                continue;
            }
            $option = ProductVariantOption::create([
                'product_id' => $product->id,
                'name' => $optName,
            ]);
            foreach (array_slice($optData['values'], 0, 30) as $valData) {
                $valName = $this->sanitizePlainText((string) ($valData['value'] ?? ''), 80);
                if ($valName === '') {
                    continue;
                }
                $vPrice = isset($valData['price']) ? (float) $valData['price'] : $basePrice;
                if (!is_finite($vPrice) || $vPrice < 0 || $vPrice > 1000000000) {
                    $vPrice = $basePrice;
                }
                ProductVariantValue::create([
                    'variant_option_id' => $option->id,
                    'value' => $valName,
                    'price' => $vPrice,
                    'stock' => isset($valData['stock']) ? min(9999999, max(0, (int) $valData['stock'])) : 999999,
                ]);
            }
        }
    }

    private function normalizeFaqs(mixed $rawFaqs): array
    {
        if (!is_array($rawFaqs)) {
            return [];
        }
        $clean = [];
        foreach (array_slice($rawFaqs, 0, 15) as $item) {
            if (!is_array($item)) {
                continue;
            }
            $q = $this->sanitizePlainText((string) ($item['question'] ?? ''), 200);
            $a = $this->sanitizePlainText((string) ($item['answer'] ?? ''), 1000);
            if ($q !== '' && $a !== '') {
                $clean[] = ['question' => $q, 'answer' => $a];
            }
        }

        return $clean;
    }

    private function sanitizePlainText(string $text, int $maxLength): string
    {
        $clean = trim(strip_tags($text));
        return Str::limit($clean, $maxLength, '');
    }

    private function sanitizeRichText(string $html): string
    {
        $strippedBlocks = preg_replace('/<(script|style|svg|iframe|object|embed)\b[^>]*>.*?<\/\1>/is', '', $html) ?? $html;
        $allowed = strip_tags(trim($strippedBlocks), '<p><br><b><strong><i><em><u><ul><ol><li><h2><h3><h4><blockquote><a>');

        $clean = preg_replace_callback('/<(\/?)([a-z0-9]+)\b([^>]*)>/i', function (array $matches) {
            $closing = $matches[1];
            $tag = strtolower($matches[2]);
            $attrs = $matches[3];

            if ($closing === '/') {
                return "</{$tag}>";
            }

            if ($tag === 'br') {
                return '<br>';
            }

            if ($tag === 'a') {
                if (preg_match('/\bhref\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s>]+))/i', $attrs, $hrefMatch)) {
                    $rawHref = html_entity_decode($hrefMatch[1] ?: ($hrefMatch[2] ?: ($hrefMatch[3] ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $rawHref = preg_replace('/[\x00-\x20\x7F]+/', '', trim($rawHref)) ?? '';
                    $scheme = strtolower((string) parse_url($rawHref, PHP_URL_SCHEME));
                    if (in_array($scheme, ['http', 'https'], true) && filter_var($rawHref, FILTER_VALIDATE_URL)) {
                        $safeHref = htmlspecialchars($rawHref, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                        return '<a href="' . $safeHref . '" rel="noopener noreferrer nofollow" target="_blank">';
                    }
                }
                return '<a>';
            }

            return "<{$tag}>";
        }, $allowed) ?? '';

        return trim($clean);
    }

    private function paidStatuses(): array
    {
        return [
            OrderStatus::Confirmed->value,
            OrderStatus::Processing->value,
            OrderStatus::Shipped->value,
            OrderStatus::Delivered->value,
        ];
    }
}
