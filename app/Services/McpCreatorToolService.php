<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\AnalyticsEvent;
use App\Models\CreatorBioBlock;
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
                        'thumbnail_url' => ['type' => 'string', 'description' => 'URL gambar thumbnail publik HTTPS (mendukung link langsung maupun link file Google Drive drive.google.com/file/d/... atau uc?export=download); otomatis diunduh & dikompres WebP.'],
                        'thumbnail_base64' => ['type' => 'string', 'description' => 'Alternatif thumbnail dalam data URI base64 (mis. data:image/png;base64,...).'],
                        'gallery_urls' => [
                            'type' => 'array',
                            'description' => 'Daftar URL gambar galeri / slide produk (maks 6 gambar HTTPS atau link Google Drive file/d/...). Otomatis diunduh & dikompres ke WebP.',
                            'items' => ['type' => 'string'],
                        ],
                        'gallery_base64' => [
                            'type' => 'array',
                            'description' => 'Alternatif array data URI base64 untuk galeri produk (maks 6 total dengan gallery_urls).',
                            'items' => ['type' => 'string'],
                        ],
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
                        'thumbnail_url' => ['type' => 'string', 'description' => 'URL gambar thumbnail utama baru (mendukung Google Drive file/d/... atau HTTPS langsung).'],
                        'thumbnail_base64' => ['type' => 'string'],
                        'gallery_urls' => [
                            'type' => 'array',
                            'description' => 'Array URL gambar galeri/slide produk (maks 6 gambar HTTPS atau Google Drive file/d/...).',
                            'items' => ['type' => 'string'],
                        ],
                        'gallery_base64' => [
                            'type' => 'array',
                            'description' => 'Alternatif array base64 data URI untuk slide galeri.',
                            'items' => ['type' => 'string'],
                        ],
                        'gallery_mode' => [
                            'type' => 'string',
                            'enum' => ['replace', 'append', 'clear'],
                            'description' => 'Cara pembaruan galeri: replace (ganti semua, default), append (tambahkan ke galeri yg ada maks 6), atau clear (kosongkan galeri).',
                        ],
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
            [
                'name' => 'get_bio_web',
                'description' => 'Ambil konfigurasi lengkap Link-in-Bio & Mini-Web kreator (URL publik buyle.id/{slug}, role, tema theme1-theme5, web_type, warna, profil bio, sosial media, seksi Hero/About/Produk/Countdown/SEO Tema 5, serta seluruh daftar blok link/tombol/produk/PDF/TikTok).',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => (object) [],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => true, 'idempotentHint' => true],
            ],
            [
                'name' => 'update_bio_web_config',
                'description' => 'Atur & ubah tampilan Link-in-Bio maupun Website Kreator (pilih bio_role, ganti bio_theme theme1-theme5, atur web_type company_profile/event_organizer/ecommerce, nama bio, deskripsi bio, lokasi, avatar/cover URL/base64, warna hex tema, akun sosmed/WA, serta teks Hero, About, Seksi Produk, Countdown, Kontak, dan SEO Tema 5).',
                'inputSchema' => [
                    'type' => 'object',
                    'properties' => [
                        'bio_role' => ['type' => 'string', 'enum' => ['content_creator', 'affiliator', 'business']],
                        'bio_theme' => ['type' => 'string', 'enum' => ['theme1', 'theme2', 'theme3', 'theme4', 'theme5'], 'description' => 'theme1-4 untuk Link-in-Bio; theme5 untuk Website Mini / Company Profile / Event.'],
                        'reset_custom_colors' => ['type' => 'boolean', 'description' => 'True untuk reset warna kustom saat ganti tema.'],
                        'web_type' => ['type' => 'string', 'enum' => ['company_profile', 'event_organizer', 'ecommerce']],
                        'name' => ['type' => 'string', 'description' => 'Nama tampilan di Bio / Web.'],
                        'bio' => ['type' => 'string', 'description' => 'Deskripsi/tagline bio (maks 300 karakter).'],
                        'location' => ['type' => 'string'],
                        'avatar_url' => ['type' => 'string', 'description' => 'URL HTTPS avatar bio/web (otomatis WebP).'],
                        'avatar_base64' => ['type' => 'string'],
                        'cover_url' => ['type' => 'string', 'description' => 'URL HTTPS banner/cover bio/web (otomatis WebP).'],
                        'cover_base64' => ['type' => 'string'],
                        'wa' => ['type' => 'string'],
                        'ig' => ['type' => 'string'],
                        'tiktok' => ['type' => 'string'],
                        'youtube' => ['type' => 'string'],
                        'facebook' => ['type' => 'string'],
                        'x' => ['type' => 'string'],
                        'linkedin' => ['type' => 'string'],
                        'pinterest' => ['type' => 'string'],
                        'threads' => ['type' => 'string'],
                        'telegram' => ['type' => 'string'],
                        'discord' => ['type' => 'string'],
                        'website' => ['type' => 'string', 'description' => 'URL website eksternal HTTPS/HTTP.'],
                        'gofood' => ['type' => 'string'],
                        'grabfood' => ['type' => 'string'],
                        'shopeefood' => ['type' => 'string'],
                        'color_bg' => ['type' => 'string', 'description' => 'Hex color (#FFFFFF).'],
                        'color_text' => ['type' => 'string'],
                        'color_btn' => ['type' => 'string'],
                        'color_btn_text' => ['type' => 'string'],
                        'color_accent' => ['type' => 'string'],
                        'color_card' => ['type' => 'string'],
                        'hero_title' => ['type' => 'string'],
                        'hero_desc' => ['type' => 'string'],
                        'hero_cta_text' => ['type' => 'string'],
                        'hero_cta_link' => ['type' => 'string'],
                        'about_enabled' => ['type' => 'boolean'],
                        'about_eyebrow' => ['type' => 'string'],
                        'about_headline' => ['type' => 'string'],
                        'about_description' => ['type' => 'string'],
                        'about_btn_text' => ['type' => 'string'],
                        'about_btn_link' => ['type' => 'string'],
                        'products_section_enabled' => ['type' => 'boolean'],
                        'products_headline' => ['type' => 'string'],
                        'products_subheadline' => ['type' => 'string'],
                        'countdown_enabled' => ['type' => 'boolean'],
                        'countdown_headline' => ['type' => 'string'],
                        'countdown_subheadline' => ['type' => 'string'],
                        'countdown_cta_text' => ['type' => 'string'],
                        'theme5_contact_address' => ['type' => 'string'],
                        'theme5_seo_home_title' => ['type' => 'string'],
                        'theme5_seo_home_desc' => ['type' => 'string'],
                    ],
                    'additionalProperties' => false,
                ],
                'annotations' => ['readOnlyHint' => false, 'destructiveHint' => false],
            ],
            [
                'name' => 'manage_bio_block',
                'description' => 'Kelola blok Link-in-Bio / Web kreator (tambah link/tombol, produk, video TikTok/Reels, PDF, heading, ubah, aktif/nonaktifkan, hapus, atau atur urutan blok).',
                'inputSchema' => [
                    'type' => 'object',
                    'required' => ['action'],
                    'properties' => [
                        'action' => ['type' => 'string', 'enum' => ['create', 'update', 'toggle', 'delete', 'reorder']],
                        'block_id' => ['type' => 'integer', 'description' => 'Wajib untuk action update/toggle/delete.'],
                        'type' => ['type' => 'string', 'enum' => ['link', 'pdf', 'tiktok', 'reels', 'affiliate', 'shopee', 'buyle_product', 'custom_product', 'heading'], 'description' => 'Tipe blok (default: link).'],
                        'title' => ['type' => 'string', 'description' => 'Judul/teks tombol blok.'],
                        'url' => ['type' => 'string', 'description' => 'URL tujuan HTTPS/HTTP (mis. Google Drive, YouTube, website, atau toko).'],
                        'description' => ['type' => 'string', 'description' => 'Deskripsi singkat blok (opsional).'],
                        'product_id' => ['type' => 'integer', 'description' => 'ID produk Buyle yang ditautkan ke blok (opsional).'],
                        'price' => ['type' => 'number', 'minimum' => 0],
                        'original_price' => ['type' => 'number', 'minimum' => 0],
                        'icon_class' => ['type' => 'string'],
                        'image_url' => ['type' => 'string', 'description' => 'URL gambar thumbnail blok HTTPS (otomatis WebP).'],
                        'image_base64' => ['type' => 'string'],
                        'is_active' => ['type' => 'boolean'],
                        'block_ids' => [
                            'type' => 'array',
                            'description' => 'Daftar ID blok berurutan untuk action=reorder.',
                            'items' => ['type' => 'integer'],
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
                . "3. Panggil `create_digital_product` dengan nama, kategori, skema harga (`fixed`/`free`/`pay_what_you_want`/`traktir`), harga normal, harga diskon opsional (`sale_price`), `digital_resource`, dan `thumbnail_url`.\n";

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
                'get_creator_settings',
                'get_bio_web' => 'creator:read',
                'get_sales_analytics' => 'creator:analytics',
                'create_digital_product',
                'update_creator_product',
                'manage_product_group',
                'manage_bio_block' => 'creator:products',
                'update_creator_settings',
                'update_bio_web_config' => 'creator:settings',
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
                'get_bio_web'               => $this->getBioWeb($user),
                'update_bio_web_config'     => $this->updateBioWebConfig($user, $args),
                'manage_bio_block'          => $this->manageBioBlock($user, $args),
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
            'gallery_urls' => $product->gallery_urls,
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
        $galleryPaths = $this->resolveGalleryImages($args['gallery_urls'] ?? [], $args['gallery_base64'] ?? []);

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
            $fileType, $digitalResource, $args, $imagePath, $galleryPaths, $stock, $commissionRate, $faqs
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
                'gallery' => $galleryPaths,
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
                'gallery_urls' => $product->gallery_urls,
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

        $galleryMode = (string) ($args['gallery_mode'] ?? 'replace');
        if ($galleryMode === 'clear') {
            $updates['gallery'] = [];
        } elseif (!empty($args['gallery_urls']) || !empty($args['gallery_base64'])) {
            $newGallery = $this->resolveGalleryImages($args['gallery_urls'] ?? [], $args['gallery_base64'] ?? []);
            if ($galleryMode === 'append') {
                $existing = is_array($product->gallery) ? $product->gallery : [];
                $updates['gallery'] = array_slice(array_values(array_merge($existing, $newGallery)), 0, 6);
            } else {
                $updates['gallery'] = $newGallery;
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
                'image_url' => $product->image ? $product->image_url : null,
                'gallery_urls' => $product->gallery_urls,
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

    private function resolveThumbnail(?string $thumbnailUrl, ?string $thumbnailBase64, string $subDir = 'products'): ?string
    {
        if (!empty($thumbnailUrl)) {
            return $this->downloadSafeThumbnail(trim($thumbnailUrl), $subDir);
        }

        if (!empty($thumbnailBase64)) {
            if (!preg_match('/^data:image\/(png|jpe?g|webp);base64,(.+)$/i', trim($thumbnailBase64), $m)) {
                throw new \InvalidArgumentException('Format thumbnail_base64 harus data URI PNG/JPG/WEBP.');
            }
            $raw = base64_decode($m[2], true);
            if ($raw === false || strlen($raw) > 5 * 1024 * 1024) {
                throw new \InvalidArgumentException('Ukuran thumbnail_base64 tidak valid atau melebihi 5MB.');
            }

            return $this->transcodeToSafeWebp($raw, $subDir);
        }

        return null;
    }

    private function downloadSafeThumbnail(string $url, string $subDir = 'products'): string
    {
        if (strlen($url) > 1500 || !filter_var($url, FILTER_VALIDATE_URL)) {
            throw new \InvalidArgumentException('Format thumbnail_url tidak valid.');
        }

        $driveId = $this->extractGoogleDriveFileId($url);
        $candidates = $driveId
            ? [
                "https://drive.google.com/uc?export=download&id={$driveId}",
                "https://drive.google.com/thumbnail?id={$driveId}&sz=w1600",
            ]
            : [$url];

        $lastError = 'Gagal mengunduh gambar dari URL.';
        foreach ($candidates as $candidateUrl) {
            try {
                $binary = $this->fetchPublicHttpsBinary($candidateUrl);
                if (@getimagesizefromstring($binary) !== false) {
                    return $this->transcodeToSafeWebp($binary, $subDir);
                }
                $lastError = 'Konten URL bukan file gambar yang valid (pastikan file Google Drive berstatus Publik / Anyone with the link).';
            } catch (\InvalidArgumentException $e) {
                // Kesalahan keamanan (IP privat / bukan HTTPS / userinfo) langsung lempar tanpa fallback
                throw $e;
            } catch (\Throwable $e) {
                $lastError = $e->getMessage();
            }
        }

        throw new \RuntimeException($lastError);
    }

    private function extractGoogleDriveFileId(string $url): ?string
    {
        $parts = parse_url($url);
        if (!$parts || strtolower((string) ($parts['host'] ?? '')) !== 'drive.google.com') {
            return null;
        }

        $path = (string) ($parts['path'] ?? '');
        if (preg_match('#^/file/d/([A-Za-z0-9_-]{10,120})(?:/|$)#', $path, $m)) {
            return $m[1];
        }

        if (!empty($parts['query'])) {
            parse_str($parts['query'], $qs);
            if (!empty($qs['id']) && is_string($qs['id']) && preg_match('/^[A-Za-z0-9_-]{10,120}$/', $qs['id'])) {
                return $qs['id'];
            }
        }

        return null;
    }

    private function fetchPublicHttpsBinary(string $url): string
    {
        $currentUrl = trim($url);
        $maxHops = 4;

        for ($hop = 0; $hop <= $maxHops; $hop++) {
            $parts = parse_url($currentUrl);
            if (
                !$parts
                || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
                || isset($parts['user'])
                || isset($parts['pass'])
            ) {
                throw new \InvalidArgumentException('URL gambar wajib menggunakan HTTPS publik tanpa kredensial.');
            }

            if (isset($parts['port']) && (int) $parts['port'] !== 443) {
                throw new \InvalidArgumentException('URL gambar hanya diizinkan pada port HTTPS standar (443).');
            }

            $host = strtolower((string) ($parts['host'] ?? ''));
            $pinnedIp = $this->resolvePublicIp($host);
            if (!$pinnedIp) {
                throw new \InvalidArgumentException('Host URL gambar tidak mengarah ke alamat IP publik yang aman.');
            }

            $location = null;
            $ch = curl_init();
            curl_setopt_array($ch, [
                CURLOPT_URL => $currentUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => false,
                CURLOPT_MAXREDIRS => 0,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2,
                CURLOPT_PROTOCOLS => CURLPROTO_HTTPS,
                CURLOPT_MAXFILESIZE => 5 * 1024 * 1024,
                CURLOPT_RESOLVE => ["{$host}:443:{$pinnedIp}"],
                CURLOPT_USERAGENT => 'BuyleMCPBot/1.0',
                CURLOPT_HEADERFUNCTION => function ($chHandle, $headerLine) use (&$location) {
                    $len = strlen($headerLine);
                    if (stripos($headerLine, 'Location:') === 0) {
                        $location = trim(substr($headerLine, 9));
                    }
                    return $len;
                },
            ]);
            $binary = curl_exec($ch);
            $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if (in_array($httpCode, [301, 302, 303, 307, 308], true)) {
                if (!$location || $hop === $maxHops) {
                    throw new \RuntimeException("Terlalu banyak atau invalid redirect saat mengunduh gambar (HTTP {$httpCode}).");
                }
                if (str_starts_with($location, '//')) {
                    $currentUrl = 'https:' . $location;
                } elseif (str_starts_with($location, '/')) {
                    $currentUrl = 'https://' . $host . $location;
                } else {
                    $currentUrl = $location;
                }
                continue;
            }

            if ($httpCode !== 200 || !is_string($binary) || $binary === '') {
                throw new \RuntimeException("Gagal mengunduh gambar dari URL (HTTP {$httpCode}).");
            }

            return $binary;
        }

        throw new \RuntimeException('Gagal mengunduh gambar setelah melewati batas redirect.');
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

    private function transcodeToSafeWebp(string $binary, string $subDir = 'products'): string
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

        $allowedDirs = ['products', 'products/gallery', 'products/posters', 'bio/avatars', 'bio/covers', 'bio/blocks'];
        $cleanSubDir = in_array($subDir, $allowedDirs, true) ? $subDir : 'products';

        $dir = storage_path('app/public/' . $cleanSubDir);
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

        return $cleanSubDir . '/' . $filename;
    }

    private function getBioWeb(User $user): array
    {
        $this->ensureCreatorAccount($user);
        $profile = CreatorProfile::getOrCreateForUser($user);
        $config = is_array($profile->bio_config) ? $profile->bio_config : [];
        $slug = $profile->store_slug ?: $user->username;

        $blocks = $profile->bioBlocks()->orderBy('order')->orderBy('id')->get()->map(fn (CreatorBioBlock $b) => [
            'id' => $b->id,
            'type' => $b->type,
            'title' => $b->title,
            'url' => $b->url,
            'is_active' => (bool) $b->is_active,
            'order' => (int) $b->order,
            'description' => $b->data_json['description'] ?? null,
            'price' => $b->data_json['price'] ?? null,
            'original_price' => $b->data_json['original_price'] ?? null,
            'product_id' => $b->data_json['product_id'] ?? null,
            'image_url' => !empty($b->data_json['image'])
                ? (str_starts_with($b->data_json['image'], 'http') ? $b->data_json['image'] : asset('storage/' . ltrim($b->data_json['image'], '/')))
                : null,
        ])->values();

        return [
            'public_url' => $slug ? url('/' . ltrim($slug, '/')) : null,
            'bio_role' => $profile->bio_role,
            'bio_theme' => $profile->bio_theme ?? 'theme1',
            'web_type' => $config['web_type'] ?? 'company_profile',
            'profile' => [
                'name' => $config['name'] ?? ($profile->store_name ?: $user->name),
                'bio' => $config['bio'] ?? $profile->store_description,
                'location' => $config['location'] ?? null,
                'avatar_url' => !empty($config['avatar']) ? asset('storage/' . ltrim($config['avatar'], '/')) : $user->avatar_url,
                'cover_url' => !empty($config['cover']) ? asset('storage/' . ltrim($config['cover'], '/')) : null,
            ],
            'colors' => [
                'color_bg' => $config['color_bg'] ?? null,
                'color_text' => $config['color_text'] ?? null,
                'color_btn' => $config['color_btn'] ?? null,
                'color_btn_text' => $config['color_btn_text'] ?? null,
                'color_accent' => $config['color_accent'] ?? null,
                'color_card' => $config['color_card'] ?? null,
            ],
            'social_and_links' => (object) array_filter([
                'wa' => $config['wa'] ?? null,
                'ig' => $config['ig'] ?? null,
                'tiktok' => $config['tiktok'] ?? null,
                'youtube' => $config['youtube'] ?? null,
                'facebook' => $config['facebook'] ?? null,
                'x' => $config['x'] ?? null,
                'linkedin' => $config['linkedin'] ?? null,
                'pinterest' => $config['pinterest'] ?? null,
                'threads' => $config['threads'] ?? null,
                'telegram' => $config['telegram'] ?? null,
                'discord' => $config['discord'] ?? null,
                'website' => $config['website'] ?? null,
                'gofood' => $config['gofood'] ?? null,
                'grabfood' => $config['grabfood'] ?? null,
                'shopeefood' => $config['shopeefood'] ?? null,
            ], fn ($v) => $v !== null && $v !== ''),
            'theme5_web_sections' => [
                'hero_title' => $config['hero_title'] ?? null,
                'hero_desc' => $config['hero_desc'] ?? null,
                'hero_cta_text' => $config['hero_cta_text'] ?? null,
                'hero_cta_link' => $config['hero_cta_link'] ?? null,
                'about_enabled' => isset($config['about_enabled']) ? (bool) $config['about_enabled'] : null,
                'about_eyebrow' => $config['about_eyebrow'] ?? null,
                'about_headline' => $config['about_headline'] ?? null,
                'about_description' => $config['about_description'] ?? null,
                'about_btn_text' => $config['about_btn_text'] ?? null,
                'about_btn_link' => $config['about_btn_link'] ?? null,
                'products_section_enabled' => isset($config['products_section_enabled']) ? (bool) $config['products_section_enabled'] : null,
                'products_headline' => $config['products_headline'] ?? null,
                'products_subheadline' => $config['products_subheadline'] ?? null,
                'countdown_enabled' => isset($config['countdown_enabled']) ? (bool) $config['countdown_enabled'] : null,
                'countdown_headline' => $config['countdown_headline'] ?? null,
                'countdown_subheadline' => $config['countdown_subheadline'] ?? null,
                'countdown_cta_text' => $config['countdown_cta_text'] ?? null,
                'theme5_contact_address' => $config['theme5_contact_address'] ?? null,
                'theme5_seo_home_title' => $config['theme5_seo_home_title'] ?? null,
                'theme5_seo_home_desc' => $config['theme5_seo_home_desc'] ?? null,
            ],
            'blocks_count' => $blocks->count(),
            'blocks' => $blocks,
            'available_options' => [
                'bio_themes' => ['theme1', 'theme2', 'theme3', 'theme4', 'theme5'],
                'bio_roles' => ['content_creator', 'affiliator', 'business'],
                'web_types' => ['company_profile', 'event_organizer', 'ecommerce'],
                'block_types' => ['link', 'pdf', 'tiktok', 'reels', 'affiliate', 'shopee', 'buyle_product', 'custom_product', 'heading'],
            ],
        ];
    }

    private function updateBioWebConfig(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $profile = CreatorProfile::getOrCreateForUser($user);
        $config = is_array($profile->bio_config) ? $profile->bio_config : [];
        $profileUpdates = [];

        if (isset($args['bio_role'])) {
            $role = (string) $args['bio_role'];
            if (!in_array($role, ['content_creator', 'affiliator', 'business'], true)) {
                throw new \InvalidArgumentException('bio_role harus salah satu dari: content_creator, affiliator, business.');
            }
            $profileUpdates['bio_role'] = $role;
        }

        if (isset($args['bio_theme'])) {
            $theme = (string) $args['bio_theme'];
            if (!in_array($theme, ['theme1', 'theme2', 'theme3', 'theme4', 'theme5'], true)) {
                throw new \InvalidArgumentException('bio_theme harus salah satu dari: theme1..theme5.');
            }
            $profileUpdates['bio_theme'] = $theme;
            if (!empty($args['reset_custom_colors'])) {
                unset($config['color_bg'], $config['color_text'], $config['color_btn'], $config['color_btn_text'], $config['color_accent'], $config['color_card'], $config['bg_type'], $config['bg_image']);
            }
        }

        if (isset($args['web_type'])) {
            $wt = (string) $args['web_type'];
            if (!in_array($wt, ['company_profile', 'event_organizer', 'ecommerce'], true)) {
                throw new \InvalidArgumentException('web_type harus company_profile, event_organizer, atau ecommerce.');
            }
            $config['web_type'] = $wt;
        }

        if (!empty($args['avatar_url']) || !empty($args['avatar_base64'])) {
            $config['avatar'] = $this->resolveThumbnail($args['avatar_url'] ?? null, $args['avatar_base64'] ?? null, 'bio/avatars');
        }
        if (!empty($args['cover_url']) || !empty($args['cover_base64'])) {
            $config['cover'] = $this->resolveThumbnail($args['cover_url'] ?? null, $args['cover_base64'] ?? null, 'bio/covers');
        }

        $plainMap = [
            'name' => 100, 'bio' => 300, 'location' => 100,
            'wa' => 30, 'ig' => 80, 'tiktok' => 80, 'youtube' => 200,
            'facebook' => 200, 'x' => 100, 'linkedin' => 200, 'pinterest' => 100,
            'threads' => 100, 'telegram' => 100, 'discord' => 200,
            'hero_title' => 200, 'hero_desc' => 500, 'hero_cta_text' => 100,
            'about_eyebrow' => 200, 'about_headline' => 300, 'about_description' => 2000, 'about_btn_text' => 100,
            'products_headline' => 200, 'products_subheadline' => 400,
            'countdown_headline' => 200, 'countdown_subheadline' => 300, 'countdown_cta_text' => 100,
            'theme5_contact_address' => 1000, 'theme5_seo_home_title' => 200, 'theme5_seo_home_desc' => 400,
        ];
        foreach ($plainMap as $field => $maxLen) {
            if (array_key_exists($field, $args) && $args[$field] !== null) {
                $config[$field] = $this->sanitizePlainText((string) $args[$field], $maxLen);
            }
        }

        foreach (['about_enabled', 'products_section_enabled', 'countdown_enabled'] as $boolField) {
            if (array_key_exists($boolField, $args) && $args[$boolField] !== null) {
                $config[$boolField] = $args[$boolField] ? 1 : 0;
            }
        }

        foreach (['color_bg', 'color_text', 'color_btn', 'color_btn_text', 'color_accent', 'color_card'] as $colorKey) {
            if (isset($args[$colorKey]) && $args[$colorKey] !== null) {
                $hex = trim((string) $args[$colorKey]);
                if (!preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $hex)) {
                    throw new \InvalidArgumentException("Format warna {$colorKey} wajib hex valid (contoh: #1EB349).");
                }
                $config[$colorKey] = $hex;
            }
        }

        foreach (['website', 'gofood', 'grabfood', 'shopeefood'] as $urlKey) {
            if (array_key_exists($urlKey, $args)) {
                $rawUrl = trim((string) ($args[$urlKey] ?? ''));
                $config[$urlKey] = $rawUrl === '' ? '' : $this->validateSafePublicLink($rawUrl, false);
            }
        }

        foreach (['hero_cta_link', 'about_btn_link'] as $ctaLinkKey) {
            if (array_key_exists($ctaLinkKey, $args)) {
                $rawUrl = trim((string) ($args[$ctaLinkKey] ?? ''));
                $config[$ctaLinkKey] = $rawUrl === '' ? '' : $this->validateSafePublicLink($rawUrl, true);
            }
        }

        $profileUpdates['bio_config'] = $config;
        if (empty($profile->bio_role) && !isset($profileUpdates['bio_role'])) {
            $profileUpdates['bio_role'] = 'content_creator';
        }
        $profile->update($profileUpdates);

        return [
            'status' => 'updated',
            'message' => 'Pengaturan Web & Link-in-Bio berhasil diperbarui.',
            'bio_web' => $this->getBioWeb($user),
        ];
    }

    private function manageBioBlock(User $user, array $args): array
    {
        $this->ensureCreatorAccount($user);
        $profile = CreatorProfile::getOrCreateForUser($user);
        $action = (string) ($args['action'] ?? 'create');

        if ($action === 'reorder') {
            $ids = $args['block_ids'] ?? [];
            if (!is_array($ids) || empty($ids)) {
                throw new \InvalidArgumentException('block_ids wajib berupa array ID blok untuk mengurutkan.');
            }
            $pos = 1;
            foreach ($ids as $bid) {
                CreatorBioBlock::where('id', (int) $bid)
                    ->where('creator_id', $profile->id)
                    ->update(['order' => $pos++]);
            }

            return [
                'status' => 'reordered',
                'message' => 'Urutan blok Link-in-Bio berhasil diperbarui.',
            ];
        }

        if ($action === 'toggle') {
            $blockId = (int) ($args['block_id'] ?? 0);
            $block = CreatorBioBlock::where('id', $blockId)->where('creator_id', $profile->id)->first();
            if (!$block) {
                throw new \RuntimeException('Blok Link-in-Bio tidak ditemukan atau bukan milik akun kreator Anda.');
            }
            $nextState = array_key_exists('is_active', $args) && $args['is_active'] !== null
                ? (bool) $args['is_active']
                : !$block->is_active;
            $block->update(['is_active' => $nextState]);

            return [
                'status' => 'toggled',
                'block' => ['id' => $block->id, 'title' => $block->title, 'is_active' => (bool) $block->is_active],
            ];
        }

        if ($action === 'delete') {
            $blockId = (int) ($args['block_id'] ?? 0);
            $block = CreatorBioBlock::where('id', $blockId)->where('creator_id', $profile->id)->first();
            if (!$block) {
                throw new \RuntimeException('Blok Link-in-Bio tidak ditemukan atau bukan milik akun kreator Anda.');
            }
            $block->delete();

            return [
                'status' => 'deleted',
                'message' => "Blok #{$blockId} berhasil dihapus dari Link-in-Bio.",
            ];
        }

        $allowedTypes = ['link', 'pdf', 'tiktok', 'reels', 'affiliate', 'shopee', 'buyle_product', 'custom_product', 'heading'];

        if ($action === 'update') {
            $blockId = (int) ($args['block_id'] ?? 0);
            $block = CreatorBioBlock::where('id', $blockId)->where('creator_id', $profile->id)->first();
            if (!$block) {
                throw new \RuntimeException('Blok Link-in-Bio tidak ditemukan atau bukan milik akun kreator Anda.');
            }

            $data = is_array($block->data_json) ? $block->data_json : [];
            $updates = [];

            if (isset($args['type'])) {
                if (!in_array((string) $args['type'], $allowedTypes, true)) {
                    throw new \InvalidArgumentException('Tipe blok tidak valid.');
                }
                $updates['type'] = (string) $args['type'];
            }
            if (isset($args['title'])) {
                $cleanTitle = $this->sanitizePlainText((string) $args['title'], 200);
                if ($cleanTitle === '') {
                    throw new \InvalidArgumentException('Judul blok tidak boleh kosong.');
                }
                $updates['title'] = $cleanTitle;
            }
            if (array_key_exists('url', $args)) {
                $rawUrl = trim((string) ($args['url'] ?? ''));
                $updates['url'] = $rawUrl === '' ? null : $this->validateSafePublicLink($rawUrl, true);
            }
            if (array_key_exists('description', $args)) {
                $data['description'] = $this->sanitizePlainText((string) ($args['description'] ?? ''), 1000);
            }
            if (array_key_exists('price', $args) && $args['price'] !== null) {
                $p = (float) $args['price'];
                if (!is_finite($p) || $p < 0 || $p > 1000000000) {
                    throw new \InvalidArgumentException('Harga blok harus 0 - Rp 1.000.000.000.');
                }
                $data['price'] = (int) round($p);
            }
            if (array_key_exists('original_price', $args) && $args['original_price'] !== null) {
                $op = (float) $args['original_price'];
                if (!is_finite($op) || $op < 0 || $op > 1000000000) {
                    throw new \InvalidArgumentException('Harga coret blok harus 0 - Rp 1.000.000.000.');
                }
                $data['original_price'] = (int) round($op);
            }
            if (isset($args['icon_class'])) {
                $data['icon_class'] = $this->sanitizePlainText((string) $args['icon_class'], 80);
            }
            if (!empty($args['image_url']) || !empty($args['image_base64'])) {
                $data['image'] = $this->resolveThumbnail($args['image_url'] ?? null, $args['image_base64'] ?? null, 'bio/blocks');
            }
            if (array_key_exists('is_active', $args) && $args['is_active'] !== null) {
                $updates['is_active'] = (bool) $args['is_active'];
            }

            $updates['data_json'] = $data ?: null;
            $block->update($updates);
            $block->refresh();

            return [
                'status' => 'updated',
                'message' => 'Blok Link-in-Bio berhasil diperbarui.',
                'block' => $block->only(['id', 'type', 'title', 'url', 'is_active', 'order']),
            ];
        }

        // action === 'create'
        $existingCount = CreatorBioBlock::where('creator_id', $profile->id)->count();
        if ($existingCount >= 100) {
            throw new \RuntimeException('Batas maksimal 100 blok Link-in-Bio telah tercapai.');
        }

        $type = (string) ($args['type'] ?? 'link');
        if (!in_array($type, $allowedTypes, true)) {
            throw new \InvalidArgumentException('Tipe blok harus salah satu dari: ' . implode(', ', $allowedTypes));
        }

        $title = $this->sanitizePlainText((string) ($args['title'] ?? ''), 200);
        if ($title === '') {
            throw new \InvalidArgumentException('title blok wajib diisi.');
        }

        $url = !empty($args['url']) ? $this->validateSafePublicLink((string) $args['url'], true) : null;
        $data = [];

        if (!empty($args['description'])) {
            $data['description'] = $this->sanitizePlainText((string) $args['description'], 1000);
        }
        if (!empty($args['icon_class'])) {
            $data['icon_class'] = $this->sanitizePlainText((string) $args['icon_class'], 80);
        }

        if (!empty($args['product_id'])) {
            $product = Product::where('id', (int) $args['product_id'])
                ->where('seller_id', $user->id)
                ->first();
            if (!$product) {
                throw new \RuntimeException('Produk tidak ditemukan di akun kreator Anda.');
            }
            $data['product_id'] = $product->id;
            $data['price'] = (int) round((float) ($product->sale_price ?: $product->price));
            if ($product->image) {
                $data['image'] = $product->image;
            }
            if (!$url) {
                $url = url('/produk/' . $product->slug);
            }
        }

        if (isset($args['price']) && $args['price'] !== null) {
            $p = (float) $args['price'];
            if (!is_finite($p) || $p < 0 || $p > 1000000000) {
                throw new \InvalidArgumentException('Harga blok harus 0 - Rp 1.000.000.000.');
            }
            $data['price'] = (int) round($p);
        }
        if (isset($args['original_price']) && $args['original_price'] !== null) {
            $op = (float) $args['original_price'];
            if (!is_finite($op) || $op < 0 || $op > 1000000000) {
                throw new \InvalidArgumentException('Harga coret blok harus 0 - Rp 1.000.000.000.');
            }
            $data['original_price'] = (int) round($op);
        }

        if (!empty($args['image_url']) || !empty($args['image_base64'])) {
            $data['image'] = $this->resolveThumbnail($args['image_url'] ?? null, $args['image_base64'] ?? null, 'bio/blocks');
        }

        $maxOrder = (int) CreatorBioBlock::where('creator_id', $profile->id)->max('order');
        $block = CreatorBioBlock::create([
            'creator_id' => $profile->id,
            'type' => $type,
            'title' => $title,
            'url' => $url,
            'data_json' => $data ?: null,
            'order' => $maxOrder + 1,
            'is_active' => array_key_exists('is_active', $args) ? (bool) $args['is_active'] : true,
        ]);

        if (empty($profile->bio_role)) {
            $profile->update(['bio_role' => 'content_creator', 'bio_theme' => $profile->bio_theme ?? 'theme1']);
        }

        return [
            'status' => 'created',
            'message' => 'Blok Link-in-Bio / Web berhasil ditambahkan.',
            'block' => $block->only(['id', 'type', 'title', 'url', 'is_active', 'order']),
        ];
    }

    private function validateSafePublicLink(string $url, bool $allowFragmentOrRelative): string
    {
        $url = trim($url);
        if (strlen($url) > 1500) {
            throw new \InvalidArgumentException('URL terlalu panjang (maks 1500 karakter).');
        }

        if ($allowFragmentOrRelative && (str_starts_with($url, '#') || (str_starts_with($url, '/') && !str_starts_with($url, '//')))) {
            return $this->sanitizePlainText($url, 500);
        }

        $parts = parse_url($url);
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        $host = strtolower((string) ($parts['host'] ?? ''));

        if (
            !filter_var($url, FILTER_VALIDATE_URL)
            || !in_array($scheme, ['http', 'https'], true)
            || isset($parts['user'])
            || isset($parts['pass'])
            || $host === ''
        ) {
            throw new \InvalidArgumentException('Link wajib berupa URL HTTP/HTTPS publik yang valid.');
        }

        if (!$this->resolvePublicIp($host)) {
            throw new \InvalidArgumentException('Host URL tidak diizinkan (localhost/IP privat diblokir).');
        }

        return $url;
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

    private function resolveGalleryImages(mixed $urls, mixed $base64List): array
    {
        $paths = [];

        if (is_array($urls)) {
            foreach ($urls as $u) {
                if (count($paths) >= 6) {
                    break;
                }
                if (is_string($u) && trim($u) !== '') {
                    $paths[] = $this->resolveThumbnail(trim($u), null, 'products/gallery');
                }
            }
        }

        if (is_array($base64List)) {
            foreach ($base64List as $b64) {
                if (count($paths) >= 6) {
                    break;
                }
                if (is_string($b64) && trim($b64) !== '') {
                    $paths[] = $this->resolveThumbnail(null, trim($b64), 'products/gallery');
                }
            }
        }

        return $paths;
    }
}
