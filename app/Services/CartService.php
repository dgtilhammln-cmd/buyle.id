<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Product;
use App\Models\ProductVariantValue;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Dapatkan semua item cart milik user (atau session jika guest).
     * Jika ada buy_now_cart_id di session, hanya kembalikan item tersebut.
     */
    public function getItems(?int $sellerId = null): Collection
    {
        $query = Cart::with(['product.category', 'product.seller.creatorProfile', 'variantValue.variantOption.product']);

        // Buy Now mode: hanya tampilkan 1 item spesifik yang diklik "Beli Sekarang"
        // Mendukung parameter URL ?buy_now={cart_id} dan session('buy_now_cart_id')
        $buyNowCartId = request('buy_now') ?: session('buy_now_cart_id');
        if ($buyNowCartId) {
            $buyQuery = clone $query;
            $buyQuery->where('id', $buyNowCartId);
            if (auth()->check()) {
                $buyQuery->forUser(auth()->id());
            } else {
                $buyQuery->where(function($q) {
                    $q->forSession(Session::getId())
                      ->orWhereNull('user_id');
                });
            }
            $buyItems = $buyQuery->get();
            if ($sellerId !== null) {
                $buyItems = $buyItems->filter(fn($i) => (int)($i->product?->seller_id ?? 0) === $sellerId)->values();
            }
            if ($buyItems->isNotEmpty()) {
                if (!session('buy_now_cart_id')) {
                    session(['buy_now_cart_id' => $buyNowCartId]);
                }
                return $buyItems;
            }
        }

        if (auth()->check()) {
            $query->forUser(auth()->id());
        } else {
            $query->forSession(Session::getId());
        }

        $items = $query->get();
        if ($sellerId !== null) {
            $items = $items->filter(fn($i) => (int)($i->product?->seller_id ?? 0) === $sellerId)->values();
        }
        return $items;
    }

    /**
     * Tambah item ke cart.
     */
    public function add(int $productId, ?int $variantValueId = null, int $qty = 1, ?int $affiliateId = null, ?float $customPrice = null): Cart
    {
        $product = Product::findOrFail($productId);
        
        if (!$product->is_active) {
            throw new \Exception('Produk tidak tersedia atau sedang diarsipkan.');
        }

        // Resolusi identitas Affiliator: Parameter -> Session -> Cookie
        if (!$affiliateId) {
            $affiliateId = session('buyle_aff_' . $productId) ?? request()->cookie('buyle_aff_' . $productId);
        }

        // Proteksi Anti Self-Referral: Affiliator dilarang dapat komisi dari produk sendiri / dibeli sendiri
        if ($affiliateId) {
            $affiliateId = (int)$affiliateId;
            if (auth()->check() && (int)auth()->id() === $affiliateId) {
                $affiliateId = null;
            } elseif ($product->seller_id && (int)$product->seller_id === $affiliateId) {
                $affiliateId = null;
            }
        }

        // Hitung batas maksimal pembelian (Anti-Calo untuk tiket / max_order untuk produk umum)
        $maxAllowed = null;
        if (($product->product_type ?? $product->type) === 'ticket') {
            $maxAllowed = (int) ($product->max_tickets_per_order ?: 4);
        } elseif (!empty($product->max_order)) {
            $maxAllowed = (int) $product->max_order;
        }

        if ($maxAllowed !== null && $qty > $maxAllowed) {
            throw new \Exception("Maksimal pembelian untuk produk ini adalah {$maxAllowed} per transaksi.");
        }

        // Pastikan wajib pilih variasi jika produk memiliki variasi
        if ($product->variantOptions()->has('values')->exists()) {
            if (!$variantValueId) {
                throw new \Exception('Silakan pilih variasi produk terlebih dahulu.');
            }

            $validVariant = \App\Models\ProductVariantValue::where('id', $variantValueId)
                ->whereHas('option', fn($q) => $q->where('product_id', $productId))
                ->first();

            if (!$validVariant) {
                throw new \Exception('Varian yang dipilih tidak valid.');
            }

            if ($validVariant->stock !== null && $validVariant->stock < $qty) {
                throw new \Exception('Stok varian yang dipilih tidak mencukupi.');
            }
        }

        if (! $product->is_available) {
            throw new \Exception('Produk tidak tersedia atau stok habis.');
        }

        if ($product && ($product->type !== 'service' || isset($product->stock))) {
            if ($product->stock !== null && $product->stock < $qty) {
                throw new \Exception('Stok tidak mencukupi.');
            }
        }

        if (isset($product->min_order) && $qty < $product->min_order) {
            throw new \Exception("Minimum pembelian untuk produk ini adalah {$product->min_order}.");
        }

        // Cek existing
        $query = Cart::where('product_id', $productId)
                     ->where('variant_value_id', $variantValueId);

        if (auth()->check()) {
            $query->forUser(auth()->id());
        } else {
            $query->forSession(Session::getId());
        }

        $cart = $query->first();

        if ($cart) {
            $newQty = $cart->qty + $qty;
            if ($maxAllowed !== null && $newQty > $maxAllowed) {
                throw new \Exception("Melebihi batas maksimal pembelian ({$maxAllowed} per transaksi).");
            }
            $updateData = ['qty' => $newQty];
            if ($affiliateId && !$cart->affiliate_id) {
                $updateData['affiliate_id'] = $affiliateId;
            }
            $cart->update($updateData);
            return $cart;
        }

        if ($product->min_order && $qty < $product->min_order) {
            throw new \Exception('Minimal pembelian adalah: ' . $product->min_order);
        }

        return Cart::create([
            'user_id'          => auth()->id(),
            'session_id'       => auth()->check() ? null : Session::getId(),
            'product_id'       => $productId,
            'variant_value_id' => $variantValueId,
            'affiliate_id'     => $affiliateId,
            'custom_price'     => $customPrice > 0 ? $customPrice : null,
            'qty'              => $qty,
        ]);
    }

    /**
     * Update qty item di cart.
     */
    public function update(int $cartId, int $qty): void
    {
        $cart = Cart::with('product')->findOrFail($cartId);

        if ($qty <= 0) {
            $cart->delete();
            return;
        }

        $product = $cart->product;

        if ($product->min_order && $qty < $product->min_order) {
            throw new \Exception('Minimal pembelian adalah: ' . $product->min_order);
        }

        $maxAllowed = null;
        if (($product->product_type ?? $product->type) === 'ticket') {
            $maxAllowed = (int) ($product->max_tickets_per_order ?: 4);
        } elseif (!empty($product->max_order)) {
            $maxAllowed = (int) $product->max_order;
        }

        if ($maxAllowed !== null && $qty > $maxAllowed) {
            throw new \Exception("Batas maksimal pembelian adalah: {$maxAllowed}");
        }

        if ($product && $product->type !== 'service' && $product->stock !== null && $product->stock < $qty) {
            throw new \Exception('Stok tidak mencukupi. Tersisa: ' . $product->stock);
        }

        $cart->update(['qty' => $qty]);
    }

    /**
     * Hapus item dari cart.
     */
    public function remove(int $cartId): void
    {
        Cart::where('id', $cartId)->delete();
    }

    /**
     * Kosongkan seluruh cart.
     */
    public function emptyCart(): void
    {
        $query = Cart::query();
        if (auth()->check()) {
            $query->forUser(auth()->id());
        } else {
            $query->forSession(Session::getId());
        }
        $query->delete();
    }

    /**
     * Dapatkan cart item spesifik berdasarkan product_id & variant_value_id.
     * Digunakan untuk "Beli Sekarang" agar hanya 1 produk yang masuk checkout.
     */
    public function getLatestCartItem(int $productId, ?int $variantValueId = null): ?Cart
    {
        $query = Cart::where('product_id', $productId)
                     ->where('variant_value_id', $variantValueId);

        if (auth()->check()) {
            $query->forUser(auth()->id());
        } else {
            $query->forSession(Session::getId());
        }

        return $query->latest()->first();
    }

    /**
     * Merge guest cart ke user cart (dipanggil saat login).
     */
    public function mergeGuestCart(int $userId, string $sessionId): void
    {
        $guestItems = Cart::forSession($sessionId)->get();
        if ($guestItems->isEmpty()) {
            return;
        }

        foreach ($guestItems as $guestItem) {
            $existingUserCart = Cart::forUser($userId)
                                    ->where('product_id', $guestItem->product_id)
                                    ->where('variant_value_id', $guestItem->variant_value_id)
                                    ->first();

            if ($existingUserCart) {
                // Update qty, dengan asumsi tidak melebihi stok
                $newQty = $existingUserCart->qty + $guestItem->qty;
                $existingUserCart->update(['qty' => $newQty]);
                $guestItem->delete();
            } else {
                // Pindahkan ke user
                $guestItem->update([
                    'user_id'    => $userId,
                    'session_id' => null,
                ]);
            }
        }
    }

    /**
     * Dapatkan ringkasan cart.
     */
    public function getSummary(?int $sellerId = null): array
    {
        $items = $this->getItems($sellerId);
        $subtotal = 0;
        $totalWeight = 0;
        
        $hasGoodsShipping = false;
        $hasGoodsShipping = false;
        $hasFood          = false;
        $hasDigitalOnly   = true;

        foreach ($items as $item) {
            $subtotal += $item->subtotal;
            $itemWeight = $item->product ? $item->product->effective_weight : 1000;
            $totalWeight += $itemWeight * $item->qty;

            if ($item->product) {
                $p = $item->product;
                $pName   = strtolower($p->name ?? '');
                $pType   = strtolower($p->product_type ?? $p->type ?? '');
                $catName = strtolower($p->category->name ?? '');

                // Check block category if product belongs to bio block
                $blockCat = '';
                if (isset($p->bioBlock) && is_array($p->bioBlock->data_json)) {
                    $blockCat = strtolower($p->bioBlock->data_json['category'] ?? '');
                }

                // Food / FnB keywords
                $foodKeywords = ['nasi', 'mie', 'ayam', 'bebek', 'daging', 'ikan', 'es', 'kopi', 'makanan', 'minuman', 'kuliner', 'food', 'drink', 'resto', 'cafe', 'menu', 'paket', 'porsi', 'jus', 'teh', 'bakso', 'soto', 'gudeg', 'sate', 'bento', 'snack', 'kue', 'roti', 'donut', 'pizza', 'burger', 'seafood', 'dimsum', 'coffe', 'tea', 'boba'];
                $isFoodName = false;
                foreach ($foodKeywords as $kw) {
                    if (str_contains($pName, $kw)) {
                        $isFoodName = true;
                        break;
                    }
                }

                // 1. Digital, Ticket, Service / Jasa / Whitelabel / Traktir / PWYW classification
                $isDigitalOrService = in_array($pType, ['digital', 'service', 'jasa', 'ticket', 'course', 'ebook', 'download', 'virtual', 'file', 'external_link']) 
                                       || ($p->isTraktir() || $p->isPayWhatYouWant())
                                       || in_array($blockCat, ['jasa', 'digital', 'whitelabel'])
                                       || in_array($catName, ['jasa', 'service', 'layanan', 'booking & jasa layanan online', 'booking', 'tiket & event', 'ticket']);

                // Jika product_type eksplisit barang/fisik, jangan ketimpa heuristic nama makanan
                $isExplicitPhysical = in_array($pType, ['physical', 'barang', 'fisik', 'umkm']) || $blockCat === 'barang';

                // 2. Food / FnB classification (HANYA jika bukan digital/service/traktir dan bukan produk fisik eksplisit)
                $isFood = !$isDigitalOrService && !$isExplicitPhysical && (
                    $pType === 'makanan' 
                    || $pType === 'fnb'
                    || $pType === 'food'
                    || $blockCat === 'makanan'
                    || $blockCat === 'fnb'
                    || $blockCat === 'kuliner'
                    || in_array($catName, ['makanan', 'food', 'culinary', 'kuliner', 'resto', 'fnb', 'makanan & minuman'])
                    || $isFoodName
                );

                // 3. Goods / Barang Physical classification (HANYA jika BUKAN digital/service DAN BUKAN makanan)
                $isGoods = !$isDigitalOrService && !$isFood && (
                    $isExplicitPhysical
                    || in_array($catName, ['barang', 'produk fisik', 'umkm', 'peralatan dapur', 'kebersihan', 'kamar tidur', 'kamar mandi', 'elektronik', 'taman & outdoor', 'perkakas', 'laundry', 'penyimpanan', 'pengiriman kilat'])
                );

                if ($isFood) {
                    $hasFood        = true;
                    $hasDigitalOnly = false;
                } elseif ($isGoods) {
                    $hasGoodsShipping = true;
                    $hasDigitalOnly   = false;
                }
            }
        }

        $checkoutType = 'digital';
        if ($hasFood) {
            $checkoutType = 'food';
        } elseif ($hasGoodsShipping) {
            $checkoutType = 'goods';
        }

        return [
            'items'                => $items,
            'count'                => $items->sum('qty'),
            'subtotal'             => $subtotal,
            'total_weight'         => $totalWeight,
            'checkout_type'        => $checkoutType,
            'has_goods_shipping'   => ($checkoutType === 'goods'),
            'has_food'             => ($checkoutType === 'food'),
            'has_food_or_service'  => ($checkoutType === 'food'),
            'has_digital_only'     => ($checkoutType === 'digital'),
            'has_physical_product' => ($checkoutType === 'goods'),
            'has_service'          => ($checkoutType === 'digital'),
        ];
    }
}
