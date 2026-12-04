<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use App\Models\CreatorProductGroup;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BioProductsPageController extends Controller
{
    public function index(Request $request, string $username)
    {
        $profile = CreatorProfile::with(['user', 'bioBlocks' => function ($q) {
            $q->where('is_active', true)
              ->orderBy('order', 'asc')
              ->orderBy('id', 'asc');
        }])->where('store_slug', $username)->firstOrFail();

        $config = $profile->bio_config ?? [];
        $blocks = $profile->bioBlocks;

        // Auto-populate bio avatar from creator profile avatar or user's Google/profile avatar if not set
        if (empty($config['avatar'])) {
            if (!empty($profile->avatar)) {
                $config['avatar'] = $profile->avatar;
            } elseif ($profile->user && !empty($profile->user->avatar)) {
                $config['_user_avatar'] = $profile->user->avatar;
            }
        }

        $creatorGroups = CreatorProductGroup::where('seller_id', $profile->user_id)
            ->where('is_active', true)
            ->withCount('products')
            ->orderBy('order')
            ->get();

        $allProducts = collect();

        foreach ($blocks as $block) {
            $data = $block->data_json ?? [];
            if (!in_array($block->type, ['custom_product', 'buyle_product', 'buyle_affiliate']) && empty($data['product_id'])) {
                continue;
            }
            $product = null;
            if (!empty($data['product_id'])) {
                $product = Product::find($data['product_id']);
                // Jangan tampilkan jika produk diarsipkan atau sudah dihapus
                if (!$product || !$product->is_active) {
                    continue;
                }
            } else {
                // Jika tidak ada product_id, cari via slug jika ada
                if (!empty($data['slug'])) {
                    $product = Product::where('seller_id', $profile->user_id)->where('slug', $data['slug'])->first();
                    if ($product && !$product->is_active) {
                        continue;
                    }
                }
            }

            $name  = $block->title ?? ($product->name ?? 'Produk');
            $price = $data['price'] ?? $data['custom_price'] ?? ($product ? ($product->price ?? 0) : 0);

            $image = null;
            if (!empty($data['images'][0]))              $image = $data['images'][0];
            elseif (!empty($data['image']))              $image = $data['image'];
            elseif ($product && !empty($product->image)) $image = $product->image;

            if ($image && !Str::startsWith($image, ['http://', 'https://']))
                $imageUrl = asset('storage/' . ltrim($image, '/'));
            else
                $imageUrl = $image ?: asset('images/buyle-placeholder.svg');

            $slug = null;
            if ($product && !empty($product->slug)) {
                $slug = $product->slug;
            }
            if (!$slug && !empty($data['slug'])) {
                $slug = $data['slug'];
            }
            if (!$slug) {
                $slug = Str::slug($name) ?: (string)$block->id;
            }

            $isTix = ($product && method_exists($product, 'isTicketProduct') && $product->isTicketProduct())
                || (($product->product_type ?? ($data['category'] ?? '')) === 'ticket');

            $targetSlug = ($product && !empty($product->slug)) ? $product->slug : $slug;
            $productType = $data['category'] ?? ($product->product_type ?? '');
            $tLower = strtolower($productType);
            $isPhysicalProd = in_array($tLower, ['physical', 'barang', 'fisik', 'umkm']);
            $webType = $config['web_type'] ?? 'company_profile';
            $isEcommerceMode = ($webType === 'ecommerce');

            if ($isEcommerceMode || $isPhysicalProd) {
                $productUrl = !empty($profile->custom_domain)
                    ? 'https://' . rtrim($profile->custom_domain, '/') . '/produk/' . $targetSlug
                    : route('bio.product.show', ['username' => $username, 'identifier' => $targetSlug]);
            } elseif ($isTix) {
                $productUrl = route('tix.show', ['slug' => $targetSlug]);
            } else {
                $productUrl = route('products.show', ['slug' => $targetSlug]);
            }

            $ratingVal = $product ? $product->getEffectiveRating() : null;

            $salePrice = $data['sale_price'] ?? null;
            if (!$salePrice && $product && !empty($product->sale_price))
                $salePrice = $product->sale_price;

            $hasDiscount    = $salePrice && $salePrice < $price;
            $discountPct    = $hasDiscount ? round((($price - $salePrice) / $price) * 100) : 0;
            $effectivePrice = $hasDiscount ? $salePrice : $price;

            $allProducts->push([
                'block_id'         => $block->id,
                'product_id'       => $product->id ?? null,
                'creator_group_id' => $product->creator_group_id ?? ($data['creator_group_id'] ?? null),
                'name'             => $name,
                'slug'             => $slug,
                'image_url'        => $imageUrl,
                'price'            => $price,
                'sale_price'       => $salePrice,
                'effective_price'  => $effectivePrice,
                'has_discount'     => $hasDiscount,
                'discount_pct'     => $discountPct,
                'product_url'      => $productUrl,
                'rating'           => $ratingVal,
                'product_type'     => $productType,
                'created_at'       => $block->created_at,
            ]);
        }

        // Sertakan produk aktif milik creator yang belum tertaut ke bio block (terutama produk fisik / POS / e-commerce)
        $webType = $config['web_type'] ?? 'company_profile';
        $isEcommerceMode = ($webType === 'ecommerce');
        $includedProductIds = $allProducts->pluck('product_id')->filter()->unique()->all();
        $directProducts = Product::where('seller_id', $profile->user_id)
            ->where('is_active', true)
            ->when(!empty($includedProductIds), fn($q) => $q->whereNotIn('id', $includedProductIds))
            ->latest()
            ->get();

        foreach ($directProducts as $dp) {
            $dpSlug = $dp->slug ?: (Str::slug($dp->name) ?: (string)$dp->id);
            $dpImg = !empty($dp->image)
                ? (Str::startsWith($dp->image, ['http://', 'https://']) ? $dp->image : asset('storage/' . ltrim($dp->image, '/')))
                : asset('images/buyle-placeholder.svg');
            $dpPrice = (float) ($dp->price ?? 0);
            $dpSale  = !empty($dp->sale_price) ? (float) $dp->sale_price : null;
            $dpHasDisc = $dpSale && $dpSale < $dpPrice;
            $dpType = strtolower($dp->product_type ?? 'digital');
            $dpIsPhysical = in_array($dpType, ['physical', 'barang', 'fisik', 'umkm']);
            $dpIsTix = (method_exists($dp, 'isTicketProduct') && $dp->isTicketProduct()) || $dpType === 'ticket';

            if ($isEcommerceMode || $dpIsPhysical) {
                $dpUrl = !empty($profile->custom_domain)
                    ? 'https://' . rtrim($profile->custom_domain, '/') . '/produk/' . $dpSlug
                    : route('bio.product.show', ['username' => $username, 'identifier' => $dpSlug]);
            } elseif ($dpIsTix) {
                $dpUrl = route('tix.show', ['slug' => $dpSlug]);
            } else {
                $dpUrl = route('products.show', ['slug' => $dpSlug]);
            }

            $allProducts->push([
                'block_id'         => 0,
                'product_id'       => $dp->id,
                'creator_group_id' => $dp->creator_group_id,
                'name'             => $dp->name,
                'slug'             => $dpSlug,
                'image_url'        => $dpImg,
                'price'            => $dpPrice,
                'sale_price'       => $dpSale,
                'effective_price'  => $dpHasDisc ? $dpSale : $dpPrice,
                'has_discount'     => $dpHasDisc,
                'discount_pct'     => $dpHasDisc ? round((($dpPrice - $dpSale) / $dpPrice) * 100) : 0,
                'product_url'      => $dpUrl,
                'rating'           => $dp->getEffectiveRating(),
                'product_type'     => $dp->product_type ?? 'digital',
                'created_at'       => $dp->created_at,
            ]);
        }

        // =========================================================================
        // Filter tipe produk berdasarkan Web Type Tema 5:
        // - Mode E-Commerce: tampilkan produk fisik, digital, makanan, dll (sembunyikan jasa murni jika bukan fisik)
        // - Mode Lainnya: produk fisik tetap tampil (tidak dibuang lagi), hanya sembunyikan makanan/jasa
        // =========================================================================
        $hiddenTypes = $isEcommerceMode
            ? ['service', 'jasa', 'layanan']
            : ['makanan', 'fnb', 'kuliner', 'food', 'dapur', 'resto', 'service', 'jasa', 'layanan'];

        $allProducts = $allProducts->filter(function ($p) use ($hiddenTypes) {
            $t = strtolower($p['product_type'] ?? '');
            if (in_array($t, $hiddenTypes)) return false;
            return true;
        })->values();

        $search = trim($request->get('q', ''));
        if (!empty($search)) {
            $allProducts = $allProducts->filter(function ($p) use ($search) {
                return Str::contains(strtolower($p['name']), strtolower($search));
            })->values();
        }

        $sort = $request->get('sort', 'terbaru');
        if ($sort === 'terlama') {
            $allProducts = $allProducts->sortBy('created_at')->values();
        } elseif ($sort === 'terpopuler') {
            $allProducts = $allProducts->sortByDesc(function ($p) {
                return [
                    (float)($p['rating'] ?? 0),
                    (int)($p['has_discount'] ? 1 : 0),
                    (int)($p['price'] > 0 ? 1 : 0),
                    $p['block_id']
                ];
            })->values();
        } else {
            $allProducts = $allProducts->sortByDesc('created_at')->values();
        }

        $theme   = $profile->bio_theme ?? 'theme5';
        $bioName  = $config['name'] ?? $profile->store_name ?? $username;
        $seoTitle = 'Semua Produk - ' . $bioName . (!empty($profile->custom_domain) ? '' : ' | buyle.id');
        $seoDesc  = 'Temukan semua produk dan layanan dari ' . $bioName . '.';

        $canonical = !empty($profile->custom_domain)
            ? 'https://' . rtrim($profile->custom_domain, '/') . '/produk'
            : url('/' . $username . '/produk');

        $ogImage = asset('images/buyle-og.png');
        $products = $blocks;

        // Tema 1-4 tidak memiliki halaman katalog produk terpisah.
        // Redirect ke halaman bio utama agar tidak tampil dengan gaya tema 5.
        if ($theme !== 'theme5') {
            $homeUrl = !empty($profile->custom_domain)
                ? 'https://' . rtrim($profile->custom_domain, '/')
                : url('/' . $username);
            return redirect($homeUrl);
        }

        return view('bio.theme5.products_page', compact(
            'profile', 'config', 'username',
            'allProducts', 'search', 'sort',
            'seoTitle', 'seoDesc', 'canonical', 'ogImage', 'bioName',
            'blocks', 'products', 'creatorGroups'
        ));
    }
}
