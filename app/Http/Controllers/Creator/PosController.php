<?php

namespace App\Http\Controllers\Creator;

use App\Http\Controllers\Controller;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\CreatorProfile;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\PosDeposit;
use App\Models\PosBalanceMutation;
use App\Models\PayoutRequest;
use App\Models\Setting;
use App\Services\MidtransService;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PosController extends Controller
{
    /**
     * Helper privat mengambil seluruh produk untuk Kasir Digital (POS) dari Link in Bio & Katalog.
     */
    private function getPosProducts(int $sellerId)
    {
        $profile = CreatorProfile::where('user_id', $sellerId)->first();

        $parsePrice = function ($val) {
            if (is_null($val) || $val === '' || $val === false) return 0.0;
            if (is_numeric($val)) return (float) $val;
            if (is_string($val)) {
                $clean = preg_replace('/[^0-9]/', '', $val);
                return (float) $clean;
            }
            return 0.0;
        };

        $extractImage = function ($data) {
            if (empty($data) || !is_array($data)) return null;

            $candidates = [];

            if (!empty($data['images'])) {
                if (is_array($data['images'])) {
                    foreach ($data['images'] as $img) {
                        if (is_string($img) && strlen(trim($img)) > 1) {
                            $candidates[] = trim($img);
                        }
                    }
                } elseif (is_string($data['images'])) {
                    $decoded = json_decode($data['images'], true);
                    if (is_array($decoded)) {
                        foreach ($decoded as $img) {
                            if (is_string($img) && strlen(trim($img)) > 1) {
                                $candidates[] = trim($img);
                            }
                        }
                    } elseif (strlen(trim($data['images'])) > 1 && !str_starts_with(trim($data['images']), '[')) {
                        $candidates[] = trim($data['images']);
                    }
                }
            }

            foreach (['image', 'scraped_image', 'thumbnail', 'thumb', 'photo', 'cover', 'block_image'] as $key) {
                if (!empty($data[$key]) && is_string($data[$key]) && strlen(trim($data[$key])) > 1) {
                    $candidates[] = trim($data[$key]);
                }
            }

            return !empty($candidates) ? $candidates[0] : null;
        };

        $posProducts = collect();

        if ($profile) {
            $bioBlocks = \App\Models\CreatorBioBlock::where('creator_id', $profile->id)
                ->whereIn('type', ['custom_product', 'buyle_product'])
                ->get();

            foreach ($bioBlocks as $block) {
                $isActive = ($block->is_active === true || $block->is_active == 1 || $block->is_active === '1');
                if (!$isActive) {
                    continue;
                }

                $data  = $block->data_json ?? [];
                $pId   = $data['product_id'] ?? null;
                $product = null;

                if ($pId) {
                    $product = Product::find($pId);
                }

                if (!$product) {
                    $product = Product::where('seller_id', $sellerId)
                        ->where('name', $block->title)
                        ->first();
                }

                // Exclude digital products / tickets from POS
                if ($product && in_array(strtolower($product->product_type ?? ''), ['external_link', 'digital', 'ticket'])) {
                    continue;
                }

                $cat = strtolower(trim($data['category'] ?? ''));
                if (in_array($cat, ['digital', 'ebook', 'link', 'tiket', 'event'])) {
                    continue;
                }

                $titleLower = strtolower($block->title ?? '');
                if (preg_match('/(ebook|e-book|pdf|modul|panduan|link|akses|webinar|tiket|course|kursus)/i', $titleLower)) {
                    continue;
                }

                $extractedPrice = $parsePrice($data['price'] ?? 0);
                if ($extractedPrice <= 0) {
                    $extractedPrice = $parsePrice($data['original_price'] ?? 0);
                }
                if ($extractedPrice <= 0) {
                    $extractedPrice = $parsePrice($data['harga'] ?? 0);
                }

                $extractedImg = $extractImage($data);

                if (!$product) {
                    $baseSlug = ($data['slug'] ?? \Illuminate\Support\Str::slug($block->title)) ?: 'produk';
                    $slug     = $baseSlug;
                    while (Product::where('slug', $slug)->exists()) {
                        $slug = $baseSlug . '-' . \Illuminate\Support\Str::random(4);
                    }
                    $stock   = isset($data['stock']) && $data['stock'] !== '' && $data['stock'] !== null ? (int)$data['stock'] : null;

                    $product = Product::create([
                        'seller_id'    => $sellerId,
                        'name'         => $block->title,
                        'slug'         => $slug,
                        'price'        => $extractedPrice,
                        'stock'        => $stock,
                        'description'  => $data['description'] ?? '',
                        'image'        => $extractedImg,
                        'is_active'    => true,
                        'product_type' => 'physical',
                    ]);

                    $data['product_id'] = $product->id;
                    $block->data_json   = $data;
                    $block->save();
                } else {
                    // JANGAN timpa nama & harga produk dari bio block karena Product adalah master data
                    // Sinkronisasi data bio block agar selalu update mengikuti perubahan produk terbaru
                    $bData = $block->data_json ?? [];
                    $needSave = false;
                    if ($block->title !== $product->name) {
                        $block->title = $product->name;
                        $bData['title'] = $product->name;
                        $needSave = true;
                    }
                    if (isset($bData['price']) && (float)$bData['price'] != (float)$product->price) {
                        $bData['price'] = (float)$product->price;
                        $needSave = true;
                    }
                    if ($product->image && (!isset($bData['image']) || $bData['image'] !== $product->image)) {
                        $bData['image'] = $product->image;
                        $needSave = true;
                    }
                    if ($needSave) {
                        $block->data_json = $bData;
                        $block->save();
                    }
                }

                $posProducts->push($product);
            }
        }

        // Tambahkan juga produk katalog umum milik seller yang aktif (hanya produk fisik/makanan/service)
        $catalogProducts = Product::where('seller_id', $sellerId)
            ->where('is_active', true)
            ->whereNotIn('product_type', ['digital', 'ticket', 'external_link'])
            ->orderBy('name', 'asc')
            ->get();

        foreach ($catalogProducts as $cp) {
            $posProducts->push($cp);
        }

        // Re-fetch all unique product IDs with eager-loaded variants
        $uniqueIds = $posProducts->pluck('id')->unique()->filter()->values()->toArray();
        if (empty($uniqueIds)) {
            return collect();
        }
        $result = Product::whereIn('id', $uniqueIds)
            ->with(['variantOptions.values'])
            ->get();
        return $result;
    }

    /**
     * Tampilkan antarmuka Kasir Digital (POS).
     */
    public function index(Request $request)
    {
        $authUser = auth()->user();
        $isStaff = $authUser->isPosCashier() && $authUser->parent_seller_id;
        $seller = $isStaff ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser) : $authUser;
        $currentCashier = $isStaff ? $authUser : null;

        // 1. Ambil profil digital store creator
        $profile = CreatorProfile::where('user_id', $seller->id)->first();
        if ($profile) {
            $profile->update(['pos_last_online_at' => now()]);
        }

        // 2. Ambil produk untuk POS
        $products = $this->getPosProducts($seller->id);

        // 3. Transaksi POS & Storefront hari ini
        $todayOrders = Order::whereIn('source', ['pos', 'storefront'])
            ->where(function($q) use ($seller) {
                $q->where('seller_id', $seller->id)
                  ->orWhere('user_id', $seller->id)
                  ->orWhereHas('items.product', fn($pq) => $pq->where('seller_id', $seller->id));
            })
            ->where(function($q) {
                $q->whereBetween('created_at', [Carbon::today('Asia/Jakarta')->startOfDay(), Carbon::today('Asia/Jakarta')->endOfDay()])
                  ->orWhereDate('created_at', now()->today());
            })
            ->where(function($q) {
                $q->whereIn('status', [
                    OrderStatus::Confirmed,
                    OrderStatus::Processing,
                    OrderStatus::Shipped,
                    OrderStatus::Delivered,
                    'confirmed',
                    'processing',
                    'shipped',
                    'delivered',
                    'completed',
                    'paid',
                ])
                ->orWhereHas('payment', fn($pq) => $pq->whereIn('status', ['paid', 'success', 'settlement']));
            })
            ->whereNotIn('status', [OrderStatus::Cancelled, OrderStatus::Refunded, 'cancelled', 'refunded'])
            ->with(['items.product', 'payment'])
            ->orderByDesc('created_at')
            ->get();

        // 4. Setting fee (Mendukung tarif custom creator jika disetting di admin)
        $posFeeRates = $profile ? $profile->calculatePosFees(100000) : null;
        $platformFeeRate = $posFeeRates ? $posFeeRates['platform_fee_rate'] : (float) Setting::get('platform_fee_rate', 5);
        $adminFeeRate    = $posFeeRates ? $posFeeRates['admin_fee_rate'] : (float) Setting::get('admin_fee_rate', 5);

        // 5. Saldo Deposit Kasir POS
        $posBalance = (float) ($profile->pos_balance ?? 0);

        // 6. Rekap Keuangan Shift Hari Ini (Cash in Drawer, Digital, Fee Deducted)
        $todayGrossSales = (float) $todayOrders->sum('total');
        $todayCashInDrawer = (float) $todayOrders->filter(function($o) {
            $method = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $method === 'cash';
        })->sum('total');

        $todayDigitalSales = (float) $todayOrders->filter(function($o) {
            $method = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $method !== 'cash';
        })->sum('total');

        $todayFeeDeducted = (float) $todayOrders->filter(function($o) {
            $method = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $method === 'cash';
        })->sum(function($o) {
            return (float) ($o->platform_fee ?? 0) + (float) ($o->admin_fee ?? 0);
        });

        // 7. Riwayat Mutasi Saldo Deposit Hari Ini
        $todayMutations = $profile
            ? PosBalanceMutation::where('creator_id', $profile->id)
                ->whereDate('created_at', now()->today())
                ->orderByDesc('created_at')
                ->get()
            : collect();

        // 8. Saldo creator Siap Ditarik (untuk fitur alihkan saldo langsung ke deposit)
        $balanceData = \App\Services\SellerBalanceService::calculateBalance($seller);
        $availableStoreBalance = (float) ($balanceData['available_balance'] ?? 0);

        // 9. Logo Struk POS Creator
        $posLogoUrl = $profile?->pos_logo ? asset('storage/' . $profile->pos_logo) : null;

        // 10. Pengaturan Alamat & Telepon Creator untuk Struk
        $posStoreAddress = $profile?->pos_store_address ?? $profile?->address ?? '';
        $posStorePhone   = $profile?->pos_store_phone ?? $seller?->phone ?? '';

        // 11. Daftar Staf Kasir Terdaftar
        $cashiers = \App\Models\User::where('parent_seller_id', $seller->id)
            ->orderBy('name')
            ->get();

        // 12. Daftar Pajak & Biaya Tambahan (PPN, Service Fee, dll)
        $posFees = $profile ? $profile->getPosFees() : [];

        // 13. Daftar Diskon / Promo Produk
        $posDiscounts = $profile ? $profile->getPosDiscounts() : [];

        // 14. Daftar Meja Toko
        $posTables = $profile ? $profile->getPosTables() : [];

        // 15. Pengaturan QRIS Statis & Fee Payer
        $posCashlessMode = $profile?->pos_cashless_mode ?? 'snap_midtrans';
        $posQrisUrl      = $profile?->pos_qris_image ? asset('storage/' . $profile->pos_qris_image) : null;
        $posFeePayer     = $profile?->pos_fee_payer ?? 'seller';

        // Hapus kelompok produk 'Kategori 1' sesuai instruksi user
        try {
            \App\Models\CreatorProductGroup::where('name', 'Kategori 1')->delete();
        } catch (\Exception $e) {}

        $categories = \App\Models\CreatorProductGroup::where('seller_id', $seller->id)
            ->where('is_active', true)
            ->where('name', '!=', 'Kategori 1')
            ->orderBy('name')
            ->get();
        $recentPosOrders = \App\Models\Order::whereIn('source', ['pos', 'storefront'])
            ->where('seller_id', $seller->id)
            ->where(function($q) use ($seller) {
                $q->where('seller_id', $seller->id)
                  ->orWhere('user_id', $seller->id)
                  ->orWhereHas('items.product', fn($pq) => $pq->where('seller_id', $seller->id));
            })
            ->with(['items', 'payment'])
            ->orderBy('id', 'desc')
            ->take(500)
            ->get();

        // Urutkan transaksi: yang aktif (belum selesai) selalu di atas, pesanan selesai di bawah
        $recentPosOrders = $recentPosOrders->sortBy(function($ord) {
            $st = strtolower(is_string($ord->status) ? $ord->status : ($ord->status?->value ?? $ord->status?->name ?? ''));
            $isComp = in_array($st, ['completed', 'delivered']);
            return $isComp ? 1 : 0;
        })->values();

        return view('creator.pos.index', compact(
            'categories',
            'recentPosOrders',
            'posCashlessMode',
            'posQrisUrl',
            'posFeePayer',
            'products',
            'todayOrders',
            'profile',
            'posLogoUrl',
            'posStoreAddress',
            'posStorePhone',
            'cashiers',
            'currentCashier',
            'isStaff',
            'seller',
            'platformFeeRate',
            'adminFeeRate',
            'posBalance',
            'availableStoreBalance',
            'todayGrossSales',
            'todayCashInDrawer',
            'todayDigitalSales',
            'todayFeeDeducted',
            'todayMutations',
            'posFees',
            'posDiscounts',
            'posTables'
        ));
    }

    /**
     * Dipanggil AJAX: Mengambil produk ter-sync dari Link in Bio & Katalog.
     */
    public function products(Request $request)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $products = $this->getPosProducts($seller->id);

        return response()->json([
            'success'  => true,
            'products' => $products
        ]);
    }

    /**
     * Proses Checkout Transaksi POS.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'nullable|string|max:100',
            'customer_email' => 'nullable|email|max:100',
            'customer_phone' => 'nullable|string|max:30',
            'table_number'   => 'nullable|string|max:50',
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|exists:products,id',
            'items.*.qty'    => 'required|integer|min:1',
            'payment_method' => 'required|in:cash,transfer,qris',
        ]);

        $authUser = auth()->user();
        $isStaff = $authUser->isPosCashier() && $authUser->parent_seller_id;
        $seller = $isStaff ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser) : $authUser;

        // Tentukan kasir yang bertugas pada transaksi ini
        $cashierId = $authUser->id;
        $cashierName = $authUser->name;
        $cashierShift = $authUser->shift_hours ?? 'Shift Kasir';

        if (!$isStaff && $request->filled('active_cashier_id')) {
            $selectedCashier = \App\Models\User::where('parent_seller_id', $seller->id)->find($request->active_cashier_id);
            if ($selectedCashier) {
                $cashierId = $selectedCashier->id;
                $cashierName = $selectedCashier->name;
                $cashierShift = $selectedCashier->shift_hours ?? 'Shift Kasir';
            }
        }

        DB::beginTransaction();
        try {
            // Hitung subtotal & susun items
            $subtotal = 0;
            $orderItemsData = [];

            foreach ($request->items as $itemData) {
                $product = Product::where('id', $itemData['id'])
                    ->where('seller_id', $seller->id)
                    ->firstOrFail();

                $price    = isset($itemData['price']) && (float)$itemData['price'] > 0
                    ? (float)$itemData['price']
                    : (float) ($product->sale_price ?: $product->price);
                $qty      = (int) $itemData['qty'];
                $itemSub  = $price * $qty;
                $subtotal += $itemSub;

                $orderItemsData[] = [
                    'product_id'       => $product->id,
                    'product_name'     => $product->name,
                    'variant_value_id' => $itemData['variant_value_id'] ?? null,
                    'variant_name'     => $itemData['variant_name'] ?? null,
                    'notes'            => $itemData['notes'] ?? null,
                    'price'            => $price,
                    'qty'              => $qty,
                    'subtotal'         => $itemSub,
                ];
            }

            // Hitung Diskon
            $discountAmount = 0;
            if ($request->filled('discount_amount')) {
                $discountAmount = min($subtotal, max(0, (float) $request->discount_amount));
            } elseif ($request->discount_type === 'percent') {
                $pct = min(100, max(0, (float) ($request->discount_val ?? 0)));
                $discountAmount = ($subtotal * $pct) / 100;
            } elseif ($request->discount_type === 'nominal') {
                $discountAmount = min($subtotal, max(0, (float) ($request->discount_val ?? 0)));
            }

            // Biaya Layanan Tambahan & Pajak (PPN, Service Fee, dll)
            $serviceFee = max(0, (float) ($request->service_fee ?? 0));
            $feesBreakdown = $request->fees_breakdown ?? [];
            if (is_string($feesBreakdown)) {
                $feesBreakdown = json_decode($feesBreakdown, true) ?: [];
            }
            $discountDetails = $request->discount_details ?? [];
            if (is_string($discountDetails)) {
                $discountDetails = json_decode($discountDetails, true) ?: [];
            }

            // Lock Creator Profile
            $profile = CreatorProfile::where('user_id', $seller->id)->lockForUpdate()->first();

            // System Fee Calculation (Platform Fee & Admin Fee — mendukung special fee creator)
            $feeCalc = $profile ? $profile->calculatePosFees($subtotal) : [
                'platform_fee' => ($subtotal * (float) Setting::get('platform_fee_rate', 5)) / 100,
                'admin_fee'    => ($subtotal * (float) Setting::get('admin_fee_rate', 5)) / 100,
            ];
            $platformFee = $feeCalc['platform_fee'];
            $adminFee    = $feeCalc['admin_fee'];
            $totalFee    = $platformFee + $adminFee;

            $posFeePayer = $profile?->pos_fee_payer ?? 'seller';
            if ($posFeePayer === 'buyer') {
                // Fee ditanggung pembeli: ditambahkan ke total belanja
                $total = max(0, $subtotal - $discountAmount + $serviceFee + $totalFee);
            } else {
                // Fee ditanggung penjual: pembeli hanya membayar harga produk (+ pajak/layanan toko)
                $total = max(0, $subtotal - $discountAmount + $serviceFee);

                // Validasi Saldo Deposit Kasir POS jika ditanggung penjual & totalFee > 0
                // (Kecuali jika disetting 0 di admin, maka totalFee == 0 sehingga transaksi tetap lancar)
                if ($totalFee > 0) {
                    $currentBalance = (float) ($profile->pos_balance ?? 0);
                    if ($currentBalance < $totalFee) {
                        DB::rollBack();
                        return response()->json([
                            'success'              => false,
                            'insufficient_deposit' => true,
                            'required_fee'         => $totalFee,
                            'current_balance'      => $currentBalance,
                            'shortage'             => $totalFee - $currentBalance,
                            'message'              => 'Saldo deposit POS Anda tidak mencukupi untuk biaya transaksi (Dibutuhkan: Rp ' . number_format($totalFee, 0, ',', '.') . ', Saldo Anda: Rp ' . number_format($currentBalance, 0, ',', '.') . '). Silakan isi saldo deposit terlebih dahulu.',
                        ], 422);
                    }
                }
            }

            $posCashlessMode = $profile?->pos_cashless_mode ?? 'snap_midtrans';
            $paymentMethod = $request->payment_method;
            $isStaticQris = ($paymentMethod === 'qris' && $posCashlessMode === 'qris_static');
            $isPaid = in_array($paymentMethod, ['cash', 'transfer']) || $isStaticQris;
            $customerName = trim($request->customer_name ?? '') ?: 'Pelanggan Umum';

            // Create Order
            $order = Order::create([
                'order_number'    => Order::generateOrderNumber('POS'),
                'user_id'         => $seller->id,
                'cashier_id'      => $cashierId,
                'cashier_name'    => $cashierName,
                'status'          => $isPaid ? OrderStatus::Confirmed : OrderStatus::Pending,
                'subtotal'        => $subtotal,
                'shipping_cost'   => 0,
                'platform_fee'    => $platformFee,
                'admin_fee'       => $adminFee,
                'discount'        => $discountAmount,
                'total'           => $total,
                'notes'           => $request->table_number ? ('No. Ref/Meja: ' . $request->table_number) : null,
                'source'          => 'pos',
                'shipping_address' => [
                    'name'             => $customerName,
                    'receiver_name'    => $customerName,
                    'email'            => $request->customer_email,
                    'phone'            => $request->customer_phone,
                    'is_pos'           => true,
                    'payment_method'   => $paymentMethod,
                    'cash_paid'        => (float) ($request->cash_paid ?? 0),
                    'cash_change'      => (float) ($request->cash_change ?? 0),
                    'service_fee'      => $serviceFee,
                    'fees_breakdown'   => $feesBreakdown,
                    'discount_details' => $discountDetails,
                    'items_meta'       => array_map(function($it) {
                        return [
                            'product_id'       => $it['product_id'],
                            'product_name'     => $it['product_name'],
                            'variant_value_id' => $it['variant_value_id'] ?? null,
                            'variant_name'     => $it['variant_name'] ?? null,
                            'notes'            => $it['notes'] ?? null,
                            'price'            => $it['price'],
                            'qty'              => $it['qty'],
                            'subtotal'         => $it['subtotal'],
                        ];
                    }, $orderItemsData),
                    'cashier_id'       => $cashierId,
                    'cashier_name'     => $cashierName,
                    'cashier_shift'    => $cashierShift,
                ],
            ]);

            // Save Order Items
            foreach ($orderItemsData as $itemRow) {
                $itemRow['order_id'] = $order->id;
                OrderItem::create([
                    'order_id'         => $order->id,
                    'product_id'       => $itemRow['product_id'],
                    'variant_value_id' => $itemRow['variant_value_id'] ?? null,
                    'variant_name'     => $itemRow['variant_name'] ?? null,
                    'product_name'     => $itemRow['product_name'],
                    'price'            => $itemRow['price'],
                    'qty'              => $itemRow['qty'],
                    'subtotal'         => $itemRow['subtotal'],
                    'notes'            => $itemRow['notes'] ?? null,
                ]);

                // Kurangi stok jika produk memiliki stok terhitung
                $p = Product::find($itemRow['product_id']);
                if ($p && $p->stock !== null) {
                    $p->decrement('stock', $itemRow['qty']);
                    $p->increment('sold_count', $itemRow['qty']);
                }

                // Potong stok bahan baku (BOM / Resep F&B) jika produk memiliki resep terdaftar
                if ($p && $isPaid) {
                    \App\Models\Material::deductForProduct($p->id, (int) $itemRow['qty'], $order->id, $seller->id);
                }
            }

            // Create Payment record
            $payment = Payment::create([
                'payment_number' => Payment::generatePaymentNumber(),
                'order_id'       => $order->id,
                'method'         => $paymentMethod,
                'gateway'        => $isStaticQris ? 'qris_static' : ($paymentMethod === 'qris' ? 'midtrans' : 'direct'),
                'amount'         => $total,
                'status'         => $isPaid ? PaymentStatus::Success : PaymentStatus::Pending,
                'paid_at'        => $isPaid ? now() : null,
            ]);

            // Potong Saldo Deposit Kasir POS jika ditanggung penjual & metode cash/transfer/qris
            if ($posFeePayer === 'seller' && $totalFee > 0 && $profile && in_array($paymentMethod, ['cash', 'transfer', 'qris'])) {
                $balanceBefore = (float) $profile->pos_balance;
                $balanceAfter  = max(0, $balanceBefore - $totalFee);
                $profile->update(['pos_balance' => $balanceAfter]);

                PosBalanceMutation::create([
                    'creator_id'       => $profile->id,
                    'type'             => 'fee_deduction',
                    'amount'           => -$totalFee,
                    'balance_before'   => $balanceBefore,
                    'balance_after'    => $balanceAfter,
                    'order_id'         => $order->id,
                    'reference_number' => $order->order_number,
                    'notes'            => 'Potongan Fee Kasir POS (' . strtoupper($paymentMethod) . ') ' . $order->order_number,
                ]);
            }

            DB::commit();

            // Handle Midtrans Snap Token for QRIS (HANYA jika mode snap_midtrans)
            $snapToken = null;
            if ($paymentMethod === 'qris' && !$isStaticQris) {
                try {
                    $midtransService = app(MidtransService::class);
                    $snapToken = $midtransService->createSnapToken($order);
                } catch (Exception $e) {
                    Log::error('POS Midtrans QRIS Error: ' . $e->getMessage());
                }
            }

            // Kirim E-Receipt otomatis HANYA untuk transaksi tunai/transfer yang langsung lunas
            // Untuk QRIS, email akan dikirim otomatis melalui webhook Midtrans setelah pembayaran berhasil
            if ($isPaid && !empty($request->customer_email)) {
                $this->dispatchReceiptEmail($order, $request->customer_email);
            }

            $order->load(['items', 'payment']);

            return response()->json([
                'success'        => true,
                'message'        => 'Transaksi POS berhasil diproses',
                'order'          => $order,
                'snap_token'     => $snapToken,
                'is_static_qris' => $isStaticQris,
                'qris_image_url' => $isStaticQris && $profile->pos_qris_image ? asset('storage/' . $profile->pos_qris_image) : null,
                'pos_balance'    => $profile ? (float) $profile->fresh()->pos_balance : 0,
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('POS Checkout Exception: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi POS: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Dipanggil AJAX: Kirim E-Receipt via email manual / ulang.
     */
    public function sendReceipt(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'email'    => 'required|email',
        ]);

        $seller = auth()->user();
        $order  = Order::where('id', $request->order_id)
            ->where('source', 'pos')
            ->where('user_id', $seller->id)
            ->with(['items', 'payment'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi POS tidak ditemukan.',
            ], 404);
        }

        try {
            $this->dispatchReceiptEmail($order, $request->email);
            return response()->json([
                'success' => true,
                'message' => 'E-Receipt berhasil dikirim ke ' . $request->email,
            ]);
        } catch (Exception $e) {
            Log::error('POS Dispatch Receipt Email Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim email E-Receipt: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Batalkan Order POS yang masih pending (QRIS modal ditutup tanpa bayar).
     * Mengembalikan stok produk dan membatalkan order.
     */
    public function cancelPending(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $seller = auth()->user();

        try {
            DB::beginTransaction();

            $order = Order::where('id', $request->order_id)
                ->where('source', 'pos')
                ->where('user_id', $seller->id)
                ->where('status', OrderStatus::Pending)
                ->with(['items.product'])
                ->lockForUpdate()
                ->first();

            if (!$order) {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Order tidak ditemukan atau sudah diproses.',
                ], 404);
            }

            // Kembalikan stok produk
            foreach ($order->items as $item) {
                if ($item->product && $item->product->stock !== null) {
                    $item->product->increment('stock', $item->qty);
                    $item->product->decrement('sold_count', $item->qty);
                }
            }

            // Batalkan order dan payment
            $order->update(['status' => OrderStatus::Cancelled]);
            if ($order->payment) {
                $order->payment->update(['status' => \App\Enums\PaymentStatus::Failed]);
            }

            DB::commit();

            Log::info('POS Order dibatalkan (Midtrans ditutup)', [
                'order_id'     => $order->id,
                'order_number' => $order->order_number,
                'seller_id'    => $seller->id,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Order POS berhasil dibatalkan.',
            ]);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('POS Cancel Pending Exception: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal membatalkan order: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Helper privat kirim HTML email E-Receipt.
     */
    private function dispatchReceiptEmail(Order $order, string $email): void
    {
        try {
            $order->loadMissing(['items', 'payment']);
            $profile = CreatorProfile::where('user_id', $order->user_id)->first();
            $storeName = $profile->store_name ?? $order->user->name ?? 'buyle.id Store';
            $posLogoUrl = $profile?->pos_logo ? asset('storage/' . $profile->pos_logo) : null;
            $posStoreAddress = $profile?->pos_store_address ?? $profile?->address ?? '';
            $posStorePhone   = $profile?->pos_store_phone ?? '';

            // Resolve cashier name from shipping_address
            $addr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address ?? '', true) ?? []);
            $cashierName = $addr['cashier_name'] ?? null;
            if (!$cashierName && $order->user_id) {
                $cashierUser = \App\Models\User::find($order->user_id);
                $cashierName = $cashierUser?->name ?? $storeName;
            }

            Mail::send('emails.pos_receipt', [
                'order'           => $order,
                'profile'         => $profile,
                'storeName'       => $storeName,
                'posLogoUrl'      => $posLogoUrl,
                'posStoreAddress' => $posStoreAddress,
                'posStorePhone'   => $posStorePhone,
                'cashierName'     => $cashierName,
                'subject'         => 'Struk Pembayaran - ' . $storeName . ' (' . $order->order_number . ')',
            ], function ($message) use ($email, $order, $storeName) {
                $message->to($email)
                    ->subject('Struk Pembayaran - ' . $storeName . ' (' . $order->order_number . ')');
            });
            Log::info("POS E-Receipt sent to {$email} for order {$order->order_number}");
        } catch (\Throwable $e) {
            Log::error("Failed to send POS E-Receipt to {$email}: " . $e->getMessage());
        }
    }

    /**
     * Top Up Saldo Deposit Kasir POS via Midtrans QRIS/Snap.
     */
    public function topupDeposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:10000|max:50000000',
        ]);

        $seller  = auth()->user();
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);
        $amount  = (float) $request->amount;

        $deposit = PosDeposit::create([
            'creator_id'     => $profile->id,
            'deposit_number' => PosDeposit::generateDepositNumber(),
            'amount'         => $amount,
            'payment_method' => 'qris',
            'status'         => 'pending',
        ]);

        $midtransService = app(MidtransService::class);
        $snapToken       = $midtransService->createPosDepositSnapToken($deposit, $seller);

        if (!$snapToken) {
            $deposit->update(['status' => 'failed']);
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat tagihan pembayaran Midtrans. Silakan coba lagi.',
            ], 500);
        }

        $deposit->update(['snap_token' => $snapToken]);

        return response()->json([
            'success'        => true,
            'snap_token'     => $snapToken,
            'deposit_number' => $deposit->deposit_number,
            'amount'         => $amount,
            'message'        => 'Tagihan deposit berhasil dibuat.',
        ]);
    }

    /**
     * Cek status pembayaran deposit POS secara realtime.
     */
    public function checkDeposit(Request $request)
    {
        $request->validate([
            'deposit_number' => 'required|string',
        ]);

        $seller  = auth()->user();
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);
        $deposit = PosDeposit::where('creator_id', $profile->id)
            ->where('deposit_number', $request->deposit_number)
            ->first();

        if (!$deposit) {
            return response()->json([
                'success' => false,
                'message' => 'Data deposit tidak ditemukan.',
            ], 404);
        }

        if ($deposit->status === 'success') {
            return response()->json([
                'success'     => true,
                'is_paid'     => true,
                'pos_balance' => (float) $profile->pos_balance,
                'message'     => 'Deposit berhasil terbayar.',
            ]);
        }

        $midtransService = app(MidtransService::class);
        $status          = $midtransService->getTransactionStatus($deposit->deposit_number);

        $isPaid = false;
        if ($status) {
            $txStatus = $status->transaction_status ?? '';
            $fraud    = $status->fraud_status ?? '';
            if (($txStatus === 'capture' && $fraud === 'accept') || $txStatus === 'settlement') {
                $isPaid = true;
            }
        }

        if ($isPaid) {
            DB::transaction(function () use ($deposit, $profile, $status) {
                $lockedDeposit = PosDeposit::where('id', $deposit->id)->lockForUpdate()->first();
                if (!$lockedDeposit || $lockedDeposit->status === 'success') {
                    return;
                }

                $lockedProfile = CreatorProfile::where('id', $profile->id)->lockForUpdate()->first();
                $balanceBefore = (float) $lockedProfile->pos_balance;
                $amount        = (float) $lockedDeposit->amount;
                $balanceAfter  = $balanceBefore + $amount;

                $lockedProfile->update(['pos_balance' => $balanceAfter]);

                $lockedDeposit->update([
                    'status'         => 'success',
                    'paid_at'        => now(),
                    'payment_method' => $status->payment_type ?? 'qris',
                ]);

                PosBalanceMutation::create([
                    'creator_id'       => $lockedProfile->id,
                    'type'             => 'topup',
                    'amount'           => $amount,
                    'balance_before'   => $balanceBefore,
                    'balance_after'    => $balanceAfter,
                    'reference_number' => $lockedDeposit->deposit_number,
                    'notes'            => 'Top Up Saldo Deposit POS (' . ($status->payment_type ?? 'QRIS') . ')',
                ]);
            });

            return response()->json([
                'success'     => true,
                'is_paid'     => true,
                'pos_balance' => (float) $profile->fresh()->pos_balance,
                'message'     => 'Pembayaran deposit berhasil diverifikasi.',
            ]);
        }

        return response()->json([
            'success'     => true,
            'is_paid'     => false,
            'pos_balance' => (float) $profile->pos_balance,
            'message'     => 'Menunggu verifikasi pembayaran.',
        ]);
    }

    /**
     * Rekap Laporan Closing Shift Kasir POS (Struk Closing & Neraca Harian).
     */
    public function closingReport(Request $request)
    {
        $seller  = auth()->user();
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);
        $dateStr = $request->query('date', now()->toDateString());
        $date    = Carbon::parse($dateStr);

        $orders = Order::where('source', 'pos')
            ->whereHas('items.product', fn($q) => $q->where('seller_id', $seller->id))
            ->whereDate('created_at', $date)
            ->with(['items', 'payment'])
            ->orderBy('created_at', 'asc')
            ->get();

        $totalTransactions = $orders->count();
        $totalGrossSales   = (float) $orders->sum('total');
        $totalDiscount     = (float) $orders->sum('discount');

        $cashOrders = $orders->filter(function ($o) {
            $m = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $m === 'cash';
        });
        $totalCash = (float) $cashOrders->sum('total');

        $qrisOrders = $orders->filter(function ($o) {
            $m = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $m === 'qris';
        });
        $totalQris = (float) $qrisOrders->sum('total');

        $transferOrders = $orders->filter(function ($o) {
            $m = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return in_array($m, ['transfer', 'bank_transfer']);
        });
        $totalTransfer = (float) $transferOrders->sum('total');

        $totalDigital = $totalQris + $totalTransfer;

        $totalFeeDeducted = (float) $cashOrders->sum(function ($o) {
            return (float) ($o->platform_fee ?? 0) + (float) ($o->admin_fee ?? 0);
        });

        // Mutasi saldo deposit pada tanggal ini
        $mutations = PosBalanceMutation::where('creator_id', $profile->id)
            ->whereDate('created_at', $date)
            ->orderBy('created_at', 'asc')
            ->get();

        $totalTopupOnDate = (float) $mutations->where('type', 'topup')->sum('amount');
        $totalFeeOnDate   = (float) abs($mutations->where('type', 'fee_deduction')->sum('amount'));

        return response()->json([
            'success'            => true,
            'date'               => $date->format('d/m/Y'),
            'date_full'          => $date->translatedFormat('d F Y'),
            'store_name'         => $profile->store_name ?? $seller->name,
            'cashier_name'       => $seller->name,
            'pos_balance'        => (float) $profile->pos_balance,
            'total_transactions' => $totalTransactions,
            'total_gross_sales'  => $totalGrossSales,
            'total_cash'         => $totalCash,
            'total_qris'         => $totalQris,
            'total_transfer'     => $totalTransfer,
            'total_digital'      => $totalDigital,
            'total_discount'     => $totalDiscount,
            'total_fee_deducted' => $totalFeeDeducted,
            'total_topup'        => $totalTopupOnDate,
            'mutations'          => $mutations,
            'orders'             => $orders->map(function ($o) {
                return [
                    'order_number' => $o->order_number,
                    'time'         => $o->created_at->format('H:i'),
                    'customer'     => $o->shipping_address['name'] ?? 'Pelanggan Umum',
                    'method'       => strtoupper($o->shipping_address['payment_method'] ?? ($o->payment->method ?? 'CASH')),
                    'total'        => (float) $o->total,
                    'fee'          => (float) (($o->platform_fee ?? 0) + ($o->admin_fee ?? 0)),
                ];
            }),
        ]);
    }

    /**
     * Polling AJAX Real-time: Cek status pembayaran order POS (misal QRIS / Non-tunai).
     * Jika Midtrans sudah settlement tapi webhook delay, otomatis sync status lunas & kirim E-Receipt.
     */
    public function orderStatus(int $id)
    {
        $seller = auth()->user();
        $order = Order::where('id', $id)
            ->where('source', 'pos')
            ->where('user_id', $seller->id)
            ->with(['items', 'payment'])
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Transaksi POS tidak ditemukan.',
            ], 404);
        }

        $statusStr = is_object($order->status) ? $order->status->value : (string) $order->status;
        $isPaid = in_array($statusStr, ['confirmed', 'processing', 'completed', 'delivered']);

        // Jika masih pending dan ada payment Midtrans/QRIS, cek langsung ke Midtrans API
        if (!$isPaid && $statusStr === 'pending' && !empty($order->order_number)) {
            try {
                $midtransService = app(MidtransService::class);
                $mtStatus = $midtransService->getTransactionStatus($order->order_number);
                if ($mtStatus && isset($mtStatus->transaction_status)) {
                    $tStatus = $mtStatus->transaction_status;
                    if (in_array($tStatus, ['settlement', 'capture'])) {
                        $order->update(['status' => OrderStatus::Confirmed]);
                        if ($order->payment) {
                            $order->payment->update([
                                'status'  => PaymentStatus::Success,
                                'paid_at' => now(),
                            ]);
                        }
                        $isPaid = true;
                        $statusStr = 'confirmed';

                        // Kirim E-Receipt jika email pelanggan diisi
                        $addr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address ?? '', true) ?? []);
                        if (!empty($addr['email'])) {
                            $this->dispatchReceiptEmail($order, $addr['email']);
                        }
                    } elseif (in_array($tStatus, ['cancel', 'deny', 'expire'])) {
                        $order->update(['status' => OrderStatus::Cancelled]);
                        if ($order->payment) {
                            $order->payment->update(['status' => PaymentStatus::Failed]);
                        }
                        $statusStr = 'cancelled';
                    }
                }
            } catch (\Throwable $e) {
                Log::warning('Midtrans real-time check error: ' . $e->getMessage());
            }
        }

        $addr = is_array($order->shipping_address) ? $order->shipping_address : (json_decode($order->shipping_address ?? '', true) ?? []);

        return response()->json([
            'success'        => true,
            'status'         => $statusStr,
            'is_paid'        => $isPaid,
            'payment_status' => $order->payment?->status ? (is_object($order->payment->status) ? $order->payment->status->value : (string) $order->payment->status) : null,
            'customer_email' => $addr['email'] ?? null,
            'order'          => $order->fresh(['items', 'payment']),
        ]);
    }

    /**
     * Upload Logo Toko Struk POS.
     * Jika diupload, nama toko teks pada struk akan digantikan logo ini.
     */
    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg,svg,webp|max:3072',
        ]);

        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        if ($request->hasFile('logo')) {
            if ($profile->pos_logo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->pos_logo);
            }

            $path = $request->file('logo')->store('pos_logos', 'public');
            $profile->update(['pos_logo' => $path]);

            return response()->json([
                'success'  => true,
                'message'  => 'Logo struk kasir berhasil disimpan!',
                'logo_url' => asset('storage/' . $path),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'File logo tidak valid.',
        ], 422);
    }

    /**
     * Hapus Logo Toko Struk POS (kembali ke nama teks toko).
     */
    public function removeLogo()
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        if ($profile->pos_logo) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->pos_logo);
            $profile->update(['pos_logo' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Logo struk dihapus. Struk kini kembali menggunakan nama Store.',
        ]);
    }

    /**
     * Upload Gambar QRIS Statis Toko (Auto-convert ke WebP).
     */
    public function uploadQris(Request $request)
    {
        $request->validate([
            'qris_image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
        ]);

        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        if ($request->hasFile('qris_image')) {
            if ($profile->pos_qris_image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->pos_qris_image);
            }

            // Gunakan ImageOptimizer untuk otomatis konversi ke WebP dan kompresi optimal
            $path = app(\App\Services\ImageOptimizer::class)->store($request->file('qris_image'), 'pos_qris', 'product');
            $profile->update(['pos_qris_image' => $path]);

            return response()->json([
                'success'  => true,
                'message'  => 'Gambar QRIS Statis berhasil disimpan (otomatis format WebP)!',
                'qris_url' => asset('storage/' . $path),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'File gambar tidak valid.',
        ], 422);
    }

    /**
     * Hapus Gambar QRIS Statis Toko.
     */
    public function removeQris()
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        if ($profile->pos_qris_image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->pos_qris_image);
            $profile->update(['pos_qris_image' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Gambar QRIS Statis berhasil dihapus.',
        ]);
    }

    /**
     * Simpan Pengaturan Profil Toko untuk Struk POS (Alamat, No Telp, Nama Toko).
     */
    public function updateSettings(Request $request)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        $request->validate([
            'store_name'        => 'nullable|string|max:100',
            'pos_store_address' => 'nullable|string|max:500',
            'pos_store_phone'   => 'nullable|string|max:50',
            'pos_fees'          => 'nullable',
            'pos_discounts'     => 'nullable',
            'pos_tables'        => 'nullable',
            'pos_cashless_mode'       => 'nullable|string|in:snap_midtrans,qris_static',
            'pos_fee_payer'          => 'nullable|string|in:seller,buyer',
            'pos_store_open'         => 'nullable|string|max:10',
            'pos_store_close'        => 'nullable|string|max:10',
            'pos_maps_link'          => 'nullable|string|max:1000',
            'pos_accent_color'       => 'nullable|string|max:50',
            'pos_storefront_enabled' => 'nullable',
        ]);

        $updateData = [
            'pos_store_address' => $request->pos_store_address,
            'pos_store_phone'   => $request->pos_store_phone,
        ];
        if ($request->filled('store_name')) {
            $updateData['store_name'] = trim($request->store_name);
        }

        if ($request->has('pos_fees')) {
            $fees = $request->input('pos_fees');
            if (is_string($fees)) {
                $fees = json_decode($fees, true) ?: [];
            }
            $updateData['pos_fees'] = $fees;
            $bioConfig = $profile->bio_config ?? [];
            $bioConfig['pos_fees'] = $fees;
            $updateData['bio_config'] = $bioConfig;
        }

        if ($request->has('pos_discounts')) {
            $discounts = $request->input('pos_discounts');
            if (is_string($discounts)) {
                $discounts = json_decode($discounts, true) ?: [];
            }
            $updateData['pos_discounts'] = $discounts;
            $bioConfig = $updateData['bio_config'] ?? ($profile->bio_config ?? []);
            $bioConfig['pos_discounts'] = $discounts;
            $updateData['bio_config'] = $bioConfig;
        }

        if ($request->has('pos_tables')) {
            $tables = $request->input('pos_tables');
            if (is_string($tables)) {
                $tables = json_decode($tables, true) ?: [];
            }
            $updateData['pos_tables'] = $tables;
            $bioConfig = $updateData['bio_config'] ?? ($profile->bio_config ?? []);
            $bioConfig['pos_tables'] = $tables;
            $updateData['bio_config'] = $bioConfig;
        }

        if ($request->has('pos_cashless_mode')) {
            $updateData['pos_cashless_mode'] = in_array($request->pos_cashless_mode, ['snap_midtrans', 'qris_static'])
                ? $request->pos_cashless_mode
                : 'snap_midtrans';
        }

        if ($request->has('pos_fee_payer')) {
            $updateData['pos_fee_payer'] = in_array($request->pos_fee_payer, ['seller', 'buyer'])
                ? $request->pos_fee_payer
                : 'seller';
        }

        // Front Store fields
        if ($request->has('pos_store_open'))  $updateData['pos_store_open']  = $request->pos_store_open;
        if ($request->has('pos_store_close')) $updateData['pos_store_close'] = $request->pos_store_close;
        if ($request->has('pos_maps_link'))   $updateData['pos_maps_link']   = $request->pos_maps_link;
        if ($request->has('pos_accent_color')) {
            $color = preg_replace('/[^#a-fA-F0-9,% ]/', '', $request->pos_accent_color ?? '');
            $updateData['pos_accent_color'] = $color ?: null;
        }
        if ($request->has('pos_storefront_enabled')) {
            $updateData['pos_storefront_enabled'] = (bool) $request->pos_storefront_enabled;
        }

        $profile->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan POS berhasil disimpan!',
            'data'    => [
                'store_name'        => $profile->store_name,
                'pos_store_address' => $profile->pos_store_address,
                'pos_store_phone'   => $profile->pos_store_phone,
                'pos_fees'          => $profile->getPosFees(),
                'pos_discounts'     => $profile->getPosDiscounts(),
                'pos_tables'        => $profile->getPosTables(),
                'pos_cashless_mode' => $profile->pos_cashless_mode ?? 'snap_midtrans',
                'pos_fee_payer'     => $profile->pos_fee_payer ?? 'seller',
                'pos_qris_url'      => $profile->pos_qris_image ? asset('storage/' . $profile->pos_qris_image) : null,
            ]
        ]);
    }

    /**
     * Ambil data staf kasir untuk toko ini.
     */
    public function getCashiers()
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $cashiers = \App\Models\User::where('parent_seller_id', $seller->id)
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'email', 'shift_hours', 'cashier_role_title', 'is_active', 'created_at']);

        return response()->json([
            'success'  => true,
            'cashiers' => $cashiers
        ]);
    }

    /**
     * Tambah atau edit data staf kasir (menggunakan Email untuk login).
     */
    public function saveCashier(Request $request)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $cashierId = $request->input('id');

        $request->validate([
            'name'               => 'required|string|max:100',
            'email'              => 'required|email|max:100|unique:users,email,' . ($cashierId ?: 'NULL') . ',id',
            'password'           => $cashierId ? 'nullable|string|min:6' : 'required|string|min:6',
            'shift_hours'        => 'nullable|string|max:100',
            'cashier_role_title' => 'nullable|string|max:100',
            'is_active'          => 'nullable',
        ], [
            'name.required'      => 'Nama staf kasir wajib diisi.',
            'email.required'     => 'Email login staf kasir wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email ini sudah terdaftar, silakan gunakan email lain.',
            'password.required'  => 'Password wajib diisi untuk staf kasir baru.',
            'password.min'       => 'Password minimal 6 karakter.',
        ]);

        $email = strtolower(trim($request->email));
        $usernameBase = explode('@', $email)[0];
        $username = \Illuminate\Support\Str::slug($usernameBase);

        if ($cashierId) {
            $cashier = \App\Models\User::where('parent_seller_id', $seller->id)->findOrFail($cashierId);
            $cashier->name = $request->name;
            $cashier->email = $email;
            if (empty($cashier->username)) {
                $cashier->username = $username;
            }
            $cashier->shift_hours = $request->shift_hours;
            $cashier->cashier_role_title = $request->cashier_role_title ?: 'Kasir';
            if ($request->has('is_active')) {
                $cashier->is_active = $request->boolean('is_active', true);
            }
            if ($request->filled('password')) {
                $cashier->password = \Illuminate\Support\Facades\Hash::make($request->password);
            }
            $cashier->save();
            $msg = 'Data staf kasir ' . $cashier->name . ' berhasil diperbarui!';
        } else {
            $u = $username;
            $counter = 1;
            while (\App\Models\User::where('username', $u)->exists()) {
                $u = $username . $counter++;
            }

            $cashier = \App\Models\User::create([
                'name'               => $request->name,
                'email'              => $email,
                'username'           => $u,
                'password'           => \Illuminate\Support\Facades\Hash::make($request->password),
                'role'               => 'pos_cashier',
                'parent_seller_id'   => $seller->id,
                'shift_hours'        => $request->shift_hours,
                'cashier_role_title' => $request->cashier_role_title ?: 'Kasir',
                'is_active'          => $request->boolean('is_active', true),
            ]);
            $msg = 'Staf kasir baru ' . $cashier->name . ' berhasil didaftarkan!';
        }

        $allCashiers = \App\Models\User::where('parent_seller_id', $seller->id)
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'email', 'shift_hours', 'cashier_role_title', 'is_active', 'created_at']);

        return response()->json([
            'success'  => true,
            'message'  => $msg,
            'cashier'  => $cashier,
            'cashiers' => $allCashiers
        ]);
    }

    /**
     * Hapus staf kasir.
     */
    public function deleteCashier($id)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $cashier = \App\Models\User::where('parent_seller_id', $seller->id)->findOrFail($id);
        $name = $cashier->name;
        $cashier->delete();

        $allCashiers = \App\Models\User::where('parent_seller_id', $seller->id)
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'email', 'shift_hours', 'cashier_role_title', 'is_active', 'created_at']);

        return response()->json([
            'success'  => true,
            'message'  => 'Akun staf kasir ' . $name . ' berhasil dihapus.',
            'cashiers' => $allCashiers
        ]);
    }

    /**
     * Toggle status aktif/nonaktif staf kasir.
     */
    public function toggleCashier($id)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $cashier = \App\Models\User::where('parent_seller_id', $seller->id)->findOrFail($id);
        $cashier->is_active = !$cashier->is_active;
        $cashier->save();

        $allCashiers = \App\Models\User::where('parent_seller_id', $seller->id)
            ->orderBy('name')
            ->get(['id', 'name', 'username', 'email', 'shift_hours', 'cashier_role_title', 'is_active', 'created_at']);

        return response()->json([
            'success'   => true,
            'is_active' => $cashier->is_active,
            'message'   => 'Status akun kasir ' . $cashier->name . ' diubah menjadi ' . ($cashier->is_active ? 'AKTIF' : 'NONAKTIF') . '.',
            'cashiers'  => $allCashiers
        ]);
    }

    /**
     * Tambah produk cepat dari modal kasir POS (+ Add Item).
     */
    public function quickProduct(Request $request)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $request->validate([
            'name'                => 'required|string|max:255',
            'price'               => 'required|numeric|min:0',
            'product_category_id' => 'nullable',
            'stock'               => 'nullable|numeric|min:0',
            'description'         => 'nullable|string',
        ]);

        $baseSlug = \Illuminate\Support\Str::slug($request->name) ?: 'produk';
        $slug = $baseSlug;
        while (\App\Models\Product::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . \Illuminate\Support\Str::random(4);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            try {
                $imagePath = app(\App\Services\ImageOptimizer::class)->store($request->file('image'), 'products', 'product');
            } catch (\Exception $e) {
                $imagePath = $request->file('image')->store('products', 'public');
            }
        }

        $product = \App\Models\Product::create([
            'seller_id'           => $seller->id,
            'name'                => $request->name,
            'slug'                => $slug,
            'price'               => (float) $request->price,
            'stock'               => $request->filled('stock') ? (int) $request->stock : null,
            'product_category_id' => $request->product_category_id ?: null,
            'description'         => $request->description ?? '',
            'image'               => $imagePath,
            'is_active'           => true,
            'product_type'        => 'makanan',
        ]);

        $product->loadMissing(['variantOptions.values', 'category']);

        return response()->json([
            'success' => true,
            'message' => 'Produk ' . $product->name . ' berhasil ditambahkan ke kasir!',
            'product' => [
                'id'           => $product->id,
                'name'         => $product->name,
                'price'        => (float) $product->price,
                'image_url'    => $product->image ? asset('storage/' . $product->image) : null,
                'category'     => $product->category ? $product->category->name : 'Umum',
                'category_id'  => $product->product_category_id,
                'stock'        => $product->stock,
                'hasVariants'  => false,
                'variants'     => []
            ]
        ]);
    }

    /**
     * Tambah kelompok/kategori produk cepat dari modal kasir POS (+ Add Item).
     */
    public function quickCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $baseSlug = \Illuminate\Support\Str::slug($request->name) ?: 'kelompok';
        $slug = $baseSlug;
        while (\App\Models\CreatorProductGroup::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . \Illuminate\Support\Str::random(4);
        }

        $cat = \App\Models\CreatorProductGroup::create([
            'seller_id' => $seller->id,
            'name'      => $request->name,
            'slug'      => $slug,
            'is_active' => true,
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Kelompok produk "' . $cat->name . '" berhasil dibuat!',
            'category' => [
                'id'   => $cat->id,
                'name' => $cat->name,
                'slug' => $cat->slug
            ]
        ]);
    }
/**
     * Halaman Laporan POS Super App (Mobile Friendly, Anti-Besar, Anti-Nabrak).
     * Identik datanya dengan /creator/sales-report?tab=pos.
     */
    public function reports(Request $request)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        // Filter periode
        $filter = $request->query('filter', '30');
        $endDate = Carbon::now()->endOfDay();
        $startDate = match ($filter) {
            'today'      => Carbon::now()->startOfDay(),
            'yesterday'  => Carbon::yesterday()->startOfDay(),
            '7'          => Carbon::now()->subDays(7)->startOfDay(),
            '30'         => Carbon::now()->subDays(30)->startOfDay(),
            '90'         => Carbon::now()->subDays(90)->startOfDay(),
            'this_month' => Carbon::now()->startOfMonth(),
            'this_year'  => Carbon::now()->startOfYear(),
            'all'        => Carbon::create(2020, 1, 1)->startOfDay(),
            'custom'     => $request->filled('start_date')
                            ? Carbon::parse($request->query('start_date'))->startOfDay()
                            : Carbon::now()->subDays(30)->startOfDay(),
            default      => Carbon::now()->subDays(30)->startOfDay(),
        };

        if ($filter === 'custom' && $request->filled('end_date')) {
            $endDate = Carbon::parse($request->query('end_date'))->endOfDay();
        } elseif ($filter === 'yesterday') {
            $endDate = Carbon::yesterday()->endOfDay();
        }

        $posPaymentMethod = $request->query('pos_method', 'all');
        $posQuery = Order::whereIn('source', ['pos', 'storefront'])
            ->where(function($q) use ($seller) {
                $q->where('seller_id', $seller->id)
                  ->orWhere('user_id', $seller->id)
                  ->orWhereHas('items.product', fn($pq) => $pq->where('seller_id', $seller->id));
            })
            ->whereIn('status', [
                OrderStatus::Confirmed,
                OrderStatus::Processing,
                OrderStatus::Shipped,
                OrderStatus::Delivered,
            ])
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($posPaymentMethod && $posPaymentMethod !== 'all') {
            if ($posPaymentMethod === 'cash') {
                $posQuery->where(function($q) {
                    $q->where('shipping_address->payment_method', 'cash')
                      ->orWhereHas('payment', fn($pq) => $pq->where('method', 'cash'));
                });
            } elseif ($posPaymentMethod === 'qris') {
                $posQuery->where(function($q) {
                    $q->where('shipping_address->payment_method', 'qris')
                      ->orWhereHas('payment', fn($pq) => $pq->where('method', 'qris'));
                });
            } elseif ($posPaymentMethod === 'transfer') {
                $posQuery->where(function($q) {
                    $q->whereIn('shipping_address->payment_method', ['transfer', 'bank_transfer'])
                      ->orWhereHas('payment', fn($pq) => $pq->whereIn('method', ['transfer', 'bank_transfer']));
                });
            }
        }

        $posOrders = $posQuery->with(['items.product', 'payment', 'user'])
            ->orderByDesc('created_at')
            ->get();

        $posTotalSales = (float) $posOrders->sum('total');
        $posCashTotal = (float) $posOrders->filter(function($o) {
            $m = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $m === 'cash';
        })->sum('total');

        $posDigitalTotal = (float) $posOrders->filter(function($o) {
            $m = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $m !== 'cash';
        })->sum('total');

        $posFeesTotal = (float) $posOrders->filter(function($o) {
            $m = strtolower($o->shipping_address['payment_method'] ?? ($o->payment->method ?? ''));
            return $m === 'cash';
        })->sum(function($o) {
            return (float) ($o->platform_fee ?? 0) + (float) ($o->admin_fee ?? 0);
        });

        $posTotalTransactions = $posOrders->count();
        $posAov = $posTotalTransactions > 0 ? round($posTotalSales / $posTotalTransactions) : 0;

        // Saldo Deposit POS & Mutasi Ledger (Top-up, Potongan, & Pencairan / Withdrawal)
        $creatorProfile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);
        $storeName = $creatorProfile->store_name ?: ($seller->name ?: 'Buyle POS');
        $posBalance = (float) ($creatorProfile->pos_balance ?? 0);

        $posMutations = PosBalanceMutation::where('creator_id', $creatorProfile->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        $payoutRequests = PayoutRequest::where('seller_id', $seller->id)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderByDesc('created_at')
            ->get();

        // Gabungkan mutasi saldo deposit & pencairan dana (withdrawal)
        $unifiedMutations = collect();

        foreach ($posMutations as $pm) {
            $unifiedMutations->push((object)[
                'id'          => 'mut-' . $pm->id,
                'source'      => 'pos_mutation',
                'category'    => $pm->type === 'topup' ? 'topup' : 'fee_deduction',
                'type_label'  => $pm->type === 'topup' ? '+ Top Up Deposit' : '- Potongan Biaya POS',
                'amount'      => (float) $pm->amount,
                'is_positive' => $pm->type === 'topup',
                'status'      => 'success',
                'status_label'=> 'Berhasil',
                'description' => $pm->notes ?: ($pm->type === 'topup' ? 'Top-up Saldo Deposit Kasir' : 'Biaya Transaksi Kasir POS'),
                'ref_number'  => $pm->reference_number ?: ('REF-' . $pm->id),
                'created_at'  => $pm->created_at,
            ]);
        }

        foreach ($payoutRequests as $pr) {
            $unifiedMutations->push((object)[
                'id'          => 'payout-' . $pr->id,
                'source'      => 'payout',
                'category'    => 'withdrawal',
                'type_label'  => '- Pencairan Dana (Withdrawal)',
                'amount'      => (float) $pr->amount,
                'net_amount'  => (float) ($pr->net_amount ?: $pr->amount),
                'is_positive' => false,
                'status'      => strtolower($pr->status ?? 'pending'),
                'status_label'=> match(strtolower($pr->status ?? '')) {
                    'approved', 'completed', 'paid' => 'Berhasil Ditransfer',
                    'rejected', 'cancelled'         => 'Ditolak',
                    default                         => 'Sedang Diproses'
                },
                'description' => 'Transfer ke ' . ($pr->bank_name ?? 'Bank') . ' - ' . ($pr->bank_account_number ?? '-') . ' a/n ' . ($pr->bank_account_name ?? $seller->name),
                'ref_number'  => 'WD-' . $pr->id,
                'created_at'  => $pr->created_at,
            ]);
        }

        $posMutationsList = $unifiedMutations->sortByDesc('created_at')->values();

        $posTotalTopup = (float) $posMutations->where('type', 'topup')->sum('amount');
        $posTotalWithdrawal = (float) $payoutRequests->whereIn('status', ['approved', 'completed', 'paid'])->sum('amount');
        $posTotalFeeMutations = (float) abs($posMutations->where('type', 'fee_deduction')->sum('amount'));

        // Top Menu / Produk Terlaris Periode Ini
        $orderIds = $posOrders->pluck('id');
        $topProducts = OrderItem::whereIn('order_id', $orderIds)
            ->selectRaw('product_id, product_name, SUM(qty) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_qty')
            ->take(10)
            ->get();

        return view('creator.pos.reports', compact(
            'seller', 'creatorProfile', 'storeName',
            'filter', 'startDate', 'endDate',
            'posOrders', 'posTotalSales', 'posCashTotal', 'posDigitalTotal', 'posFeesTotal',
            'posTotalTransactions', 'posAov', 'posBalance', 'posMutations', 'posMutationsList',
            'posTotalTopup', 'posTotalWithdrawal', 'posTotalFeeMutations',
            'posPaymentMethod', 'topProducts'
        ));
    }

    /**
     * Halaman Profil & Menu Hub POS (Mirip 100% dengan /creator/menu).
     */
    public function profileMenu()
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $cp = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        $balanceData = \App\Services\SellerBalanceService::calculateBalance($seller);
        $gmv              = $balanceData['gmv'] ?? 0;
        $availableBalance = $balanceData['available_balance'] ?? 0;

        $tierInfo = $cp->getTierInfo($gmv);
        $storeSlug = $cp->slug ?? $seller->username ?? null;
        $hasPushSub = \App\Models\PushSubscription::where('user_id', $seller->id)->exists();
        $hasPin = !empty($seller->pos_pin);
        $biometricEnabled = (bool) $seller->biometric_enabled;

        return view('creator.pos.profile', compact(
            'seller', 'cp', 'gmv', 'availableBalance', 'tierInfo', 'storeSlug', 'hasPushSub',
            'hasPin', 'biometricEnabled'
        ));
    }

    /**
     * Upload banner storefront POS (auto-convert ke WebP 19:6 landscape).
     */
    public function uploadBanner(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'banner' => 'required|image|mimes:png,jpg,jpeg,webp|max:5120',
        ]);

        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $profile = \App\Models\CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        if ($request->hasFile('banner')) {
            $file = $request->file('banner');

            if ($profile->pos_banner && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->pos_banner)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->pos_banner);
            }

            $filename = 'pos_banners/' . uniqid('pos_banner_') . '.webp';
            $fullDir = storage_path('app/public/pos_banners');
            if (!file_exists($fullDir)) {
                @mkdir($fullDir, 0755, true);
            }
            $targetPath = storage_path('app/public/' . $filename);

            $imgData = @file_get_contents($file->getRealPath());
            $image = $imgData ? @imagecreatefromstring($imgData) : null;
            if ($image && function_exists('imagewebp')) {
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
                imagewebp($image, $targetPath, 85);
                imagedestroy($image);
            } else {
                $path = $file->store('pos_banners', 'public');
                $filename = $path;
            }

            $profile->update(['pos_banner' => $filename]);

            return response()->json([
                'success'    => true,
                'message'    => 'Banner storefront berhasil diunggah & dikonversi ke WebP!',
                'banner_url' => asset('storage/' . $filename),
            ]);
        }

        return response()->json(['success' => false, 'message' => 'File banner tidak valid.'], 422);
    }

    /**
     * Hapus banner storefront POS.
     */
    public function removeBanner()
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;
        $profile = \App\Models\CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        if ($profile->pos_banner && \Illuminate\Support\Facades\Storage::disk('public')->exists($profile->pos_banner)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($profile->pos_banner);
        }
        $profile->update(['pos_banner' => null]);

        return response()->json(['success' => true, 'message' => 'Banner storefront berhasil dihapus.']);
    }

    /**
     * Halaman Pengaturan POS Baru (Dedicated Page, Sinkron Lengkap).
     */
    public function settings(Request $request)
    {
        $authUser = auth()->user();
        $seller = ($authUser->isPosCashier() && $authUser->parent_seller_id)
            ? (\App\Models\User::find($authUser->parent_seller_id) ?? $authUser)
            : $authUser;

        $profile = CreatorProfile::firstOrCreate(['user_id' => $seller->id], ['store_name' => $seller->name]);

        $posLogoUrl = $profile->pos_logo ? asset('storage/' . $profile->pos_logo) : null;
        $posStoreAddress = $profile->pos_store_address ?? $profile->address ?? '';
        $posStorePhone   = $profile->pos_store_phone ?? $seller->phone ?? '';

        $posCashlessMode = $profile->pos_cashless_mode ?? 'snap_midtrans';
        $posQrisUrl      = $profile->pos_qris_image ? asset('storage/' . $profile->pos_qris_image) : null;
        $posFeePayer     = $profile->pos_fee_payer ?? 'seller';

        $posFees = $profile->getPosFees();
        $posDiscounts = $profile->getPosDiscounts();
        $posTables = $profile->getPosTables();

        $cashiers = \App\Models\User::where('parent_seller_id', $seller->id)
            ->orderBy('name')
            ->get();

        $platformFeeRate = (float) Setting::get('pos_platform_fee_percent', 0.5);
        $adminFeeRate    = (float) Setting::get('pos_admin_fee_fixed', 500);
        $posBalance      = (float) ($profile->pos_balance ?? 0);

        $storeName = $profile->store_name ?: ($seller->name ?: 'Kasir POS');
        $products = Product::where('seller_id', $seller->id)->where('is_active', true)->orderBy('name')->get();
        $activeTab = $request->query('tab', 'struk');

        $posBannerUrl = $profile->pos_banner ? asset('storage/' . $profile->pos_banner) : null;
        $staffEarlyStart = null;
        $staffLateEnd = null;
        if ($cashiers->isNotEmpty()) {
            $times = [];
            foreach ($cashiers as $c) {
                if (!empty($c->shift_hours) && preg_match_all('/\b(\d{1,2}[:.]\d{2})\b/', $c->shift_hours, $matches)) {
                    foreach ($matches[1] as $t) {
                        $norm = str_replace('.', ':', $t);
                        if (strlen($norm) === 4) $norm = '0' . $norm;
                        $times[] = $norm;
                    }
                }
            }
            if (!empty($times)) {
                sort($times);
                $staffEarlyStart = $times[0];
                $staffLateEnd = end($times);
            }
        }
        $storeOpen = $profile->pos_store_open ?: ($staffEarlyStart ?: '08:00');
        $storeClose = $profile->pos_store_close ?: ($staffLateEnd ?: '22:00');
        $storeSlug = $profile->store_slug ?: ($seller->username ?: ('toko-' . $seller->id));
        $storefrontUrl = url('/s/' . $storeSlug);

        return view('creator.pos.settings', compact(
            'seller',
            'profile',
            'storeName',
            'posLogoUrl',
            'posBannerUrl',
            'posStoreAddress',
            'posStorePhone',
            'posCashlessMode',
            'posQrisUrl',
            'posFeePayer',
            'posFees',
            'posDiscounts',
            'posTables',
            'cashiers',
            'platformFeeRate',
            'adminFeeRate',
            'posBalance',
            'products',
            'activeTab',
            'staffEarlyStart',
            'staffLateEnd',
            'storeOpen',
            'storeClose',
            'storeSlug',
            'storefrontUrl'
        ));
    }

    /**
     * Verifikasi PIN POS saat Kasir membuka PWA (Lock Screen).
     */
    public function verifyPin(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'pin' => 'required|string|min:4|max:10',
        ]);

        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Sesi tidak ditemukan.'], 401);
        }

        $inputPin = trim($request->pin);
        $userPin = $user->pos_pin;

        // Jika belum ada PIN, anggap valid dan set otomatis
        if (empty($userPin)) {
            $user->pos_pin = \Illuminate\Support\Facades\Hash::make($inputPin);
            $user->save();
            return response()->json([
                'success' => true,
                'message' => 'PIN POS berhasil dibuat & tersimpan.',
                'is_new'  => true
            ]);
        }

        // Cek PIN (support hash bcrypt atau plaintext legacy)
        $isValid = \Illuminate\Support\Facades\Hash::check($inputPin, $userPin) || ($inputPin === $userPin);

        if ($isValid) {
            session(['pos_unlocked' => true]);
            return response()->json([
                'success' => true,
                'message' => 'PIN POS benar, silakan bertransaksi.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'PIN Kasir yang Anda masukkan salah.'
        ], 422);
    }

    /**
     * Set atau Ganti PIN POS dari Menu Profil / Keamanan.
     */
    public function setPin(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'pin'                  => 'required|digits_between:4,6',
            'pin_confirmation'     => 'required|same:pin',
            'current_password'     => 'nullable|string',
        ]);

        $user = auth()->user();

        // Jika sudah ada PIN lama dan ada password yang diisi, verifikasi password untuk keamanan
        if (!empty($user->pos_pin) && $request->filled('current_password')) {
            if (!\Illuminate\Support\Facades\Hash::check($request->current_password, $user->password)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kata sandi saat ini tidak cocok.'
                ], 422);
            }
        }

        $user->pos_pin = \Illuminate\Support\Facades\Hash::make($request->pin);
        $user->save();

        session(['pos_unlocked' => true]);

        return response()->json([
            'success' => true,
            'message' => 'PIN POS 6-digit berhasil diperbarui!'
        ]);
    }

    /**
     * Kirim OTP ke email terdaftar untuk reset PIN POS yang lupa.
     */
    public function sendForgotPinOtp(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $user = auth()->user();

        if (strtolower(trim($user->email)) !== strtolower(trim($request->email))) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak sesuai dengan akun yang sedang aktif.'
            ], 422);
        }

        $otpCode = (string) rand(100000, 999999);
        $expiresAt = time() + (5 * 60); // 5 menit

        session([
            'pos_pin_reset_otp'        => $otpCode,
            'pos_pin_reset_email'      => $user->email,
            'pos_pin_reset_expires_at' => $expiresAt,
        ]);

        try {
            $user->notify(new \App\Notifications\OtpVerificationNotification($otpCode, $user->name));
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Gagal kirim email OTP Reset PIN: ' . $e->getMessage());
        }

        return response()->json([
            'success' => true,
            'message' => 'Kode OTP verifikasi telah dikirim ke ' . $user->email . '. Periksa kotak masuk atau spam.'
        ]);
    }

    /**
     * Konfirmasi OTP dan set PIN baru untuk POS.
     */
    public function resetPinWithOtp(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'email'                 => 'required|email',
            'otp'                   => 'required|string',
            'new_pin'               => 'required|digits_between:4,6',
            'new_pin_confirmation'  => 'required|same:new_pin',
        ]);

        $user = auth()->user();

        if (strtolower(trim($user->email)) !== strtolower(trim($request->email))) {
            return response()->json([
                'success' => false,
                'message' => 'Email tidak sesuai dengan akun kasir.'
            ], 422);
        }

        $sessionOtp = session('pos_pin_reset_otp');
        $sessionExpires = session('pos_pin_reset_expires_at');

        if (!$sessionOtp || time() > $sessionExpires) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP telah kadaluarsa. Silakan kirim ulang OTP.'
            ], 422);
        }

        if (trim($request->otp) !== trim($sessionOtp)) {
            return response()->json([
                'success' => false,
                'message' => 'Kode OTP tidak cocok. Periksa kembali email Anda.'
            ], 422);
        }

        $user->pos_pin = \Illuminate\Support\Facades\Hash::make($request->new_pin);
        $user->save();

        session()->forget(['pos_pin_reset_otp', 'pos_pin_reset_email', 'pos_pin_reset_expires_at']);
        session(['pos_unlocked' => true]);

        return response()->json([
            'success' => true,
            'message' => 'PIN POS baru berhasil disimpan dan kasir telah dibuka!'
        ]);
    }

    /**
     * Simpan langganan Web Push Notification browser.
     */
    public function savePushSubscription(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'endpoint' => 'required|string',
            'keys.p256dh' => 'nullable|string',
            'keys.auth' => 'nullable|string',
        ]);

        $user = auth()->user();
        if ($user) {
            \App\Models\PushSubscription::updateOrCreate(
                [
                    'user_id'  => $user->id,
                    'endpoint' => $request->endpoint,
                ],
                [
                    'key_p256dh' => $request->input('keys.p256dh', ''),
                    'key_auth'   => $request->input('keys.auth', ''),
                    'user_agent' => $request->userAgent(),
                ]
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Langganan notifikasi POS berhasil diaktifkan!'
        ]);
    }

    /**
     * Kirim Notifikasi Tes Langsung ke Perangkat Kasir.
     */
    public function testPushNotification(\Illuminate\Http\Request $request)
    {
        return response()->json([
            'success' => true,
            'notification' => [
                'title' => '🔔 Buyle POS - Notifikasi Aktif',
                'body'  => 'Notifikasi transaksi kasir, top up deposit, & penarikan saldo telah aktif dan berfungsi sempurna!',
                'icon'  => '/buyle-logo.png',
                'badge' => '/favicon.png',
                'url'   => route('creator.pos.index'),
                'tag'   => 'pos-test-' . time(),
            ]
        ]);
    }

    /**
     * Real-time Poller Notifikasi POS (memeriksa order baru, top-up deposit, & penarikan).
     */
    public function checkNewNotifications(\Illuminate\Http\Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => true, 'notifications' => []]);
        }

        $isStaff = $user->isPosCashier() && $user->parent_seller_id;
        $seller = $isStaff ? (\App\Models\User::find($user->parent_seller_id) ?? $user) : $user;

        // ── Cache Notifikasi POS ─────────────────────────────────────────────
        // Cache key: seller_id + window 10 detik (dibulatkan) agar tidak bocor antar user/role.
        // Window lookup TETAP 60 detik di dalam cache — TIDAK menggunakan param `since` dari request
        // agar hasil cache valid untuk semua request dalam window yang sama.
        // Stampede prevention: atomic lock — jika cache miss, hanya 1 proses yang query DB.
        $windowSeconds = 60; // lookback window tetap
        $cacheTtl = 10;
        // Bulatkan ke kelipatan 10 detik agar cache key konsisten antar request dalam window
        $windowBucket = (int) floor(now()->timestamp / $cacheTtl) * $cacheTtl;
        $cacheKey = 'pos_notif_' . $seller->id . '_' . $windowBucket;

        $notifications = \Illuminate\Support\Facades\Cache::remember($cacheKey, $cacheTtl, function () use ($seller, $windowSeconds) {
            // Gunakan window tetap, bukan parameter `since` dari request (agar cache valid)
            $since = now()->subSeconds($windowSeconds)->toDateTimeString();
            $notifs = [];

            // 1. Cek Pesanan POS & Self-Order Storefront Baru
            $newOrders = \App\Models\Order::whereIn('source', ['pos', 'storefront'])
                ->where(function($q) use ($seller) {
                    $q->where('seller_id', $seller->id)
                      ->orWhere('user_id', $seller->id)
                      ->orWhereHas('items.product', fn($pq) => $pq->where('seller_id', $seller->id));
                })
                ->where('created_at', '>=', $since)
                ->latest('id')
                ->take(5)
                ->get();

            foreach ($newOrders as $ord) {
                $addr = is_array($ord->shipping_address) ? $ord->shipping_address : (json_decode($ord->shipping_address ?? '', true) ?? []);
                $cName = $addr['name'] ?? 'Pelanggan Umum';
                $isSelfOrder = ($ord->source === 'storefront') || !empty($addr['is_self_order']);
                $tableStr = !empty($addr['table_number']) ? (' (Meja ' . $addr['table_number'] . ')') : '';

                $notifs[] = [
                    'id'    => 'order_' . $ord->id,
                    'title' => $isSelfOrder ? ('Pesanan Self-Order Baru #' . ($ord->order_number ?? ('BYL-' . $ord->id)) . $tableStr) : ('Transaksi Baru #' . ($ord->order_number ?? ('BYL-' . $ord->id))),
                    'body'  => $isSelfOrder ? ('Pesanan masuk dari ' . $cName . ' senilai Rp ' . number_format($ord->total, 0, ',', '.') . '.') : ('Pesanan dari ' . $cName . ' senilai Rp ' . number_format($ord->total, 0, ',', '.') . ' berhasil diselesaikan.'),
                    'icon'  => '/buyle-logo.png',
                    'url'   => route('creator.pos.reports'),
                ];
            }

            // 2. Cek Mutasi Deposit Baru (Top Up)
            $profile = \App\Models\CreatorProfile::where('user_id', $seller->id)->first();
            if ($profile) {
                $newMutations = \App\Models\PosBalanceMutation::where('creator_id', $profile->id)
                    ->where('created_at', '>=', $since)
                    ->where('type', 'topup')
                    ->latest('id')
                    ->take(3)
                    ->get();

                foreach ($newMutations as $mut) {
                    $notifs[] = [
                        'id'    => 'deposit_' . $mut->id,
                        'title' => 'Top Up Saldo Deposit Masuk',
                        'body'  => 'Saldo deposit bertambah Rp ' . number_format($mut->amount, 0, ',', '.') . ' (' . ($mut->description ?? 'Deposit POS') . ').',
                        'icon'  => '/buyle-logo.png',
                        'url'   => route('creator.pos.index'),
                    ];
                }
            }

            return $notifs;
        });

        return response()->json([
            'timestamp'     => now()->toDateTimeString(),
            'notifications' => $notifications
        ]);
    }

    /**
     * Tandai pembayaran tunai (cash) pesanan sudah diterima kasir.
     */
    public function markOrderPaid(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $isStaff = $user->isPosCashier() && $user->parent_seller_id;
        $sellerId = $isStaff ? $user->parent_seller_id : $user->id;

        $profile = CreatorProfile::where('user_id', $sellerId)->first();
        if ($profile) {
            $profile->update(['pos_last_online_at' => now()]);
        }

        $order = Order::where('id', $id)
            ->where(function ($q) use ($sellerId) {
                $q->where('seller_id', $sellerId)
                  ->orWhere('user_id', $sellerId);
            })
            ->firstOrFail();

        $order->status = OrderStatus::Confirmed;
        $order->save();

        if ($order->payment) {
            $order->payment->status = PaymentStatus::Success;
            $order->payment->paid_at = now();
            $order->payment->save();
        } else {
            Payment::create([
                'payment_number' => Payment::generatePaymentNumber(),
                'order_id'       => $order->id,
                'method'         => 'cash',
                'gateway'        => 'cashier',
                'amount'         => $order->total,
                'status'         => PaymentStatus::Success,
                'paid_at'        => now(),
            ]);
        }

        return response()->json([
            'success'  => true,
            'message'  => 'Pembayaran pesanan #' . ($order->order_number ?? $order->id) . ' berhasil ditandai LUNAS.',
            'order_id' => $order->id,
            'status'   => 'paid'
        ]);
    }

    /**
     * Tandai pesanan sudah selesai / disajikan ke meja (Completed).
     */
    public function markOrderCompleted(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $isStaff = $user->isPosCashier() && $user->parent_seller_id;
        $sellerId = $isStaff ? $user->parent_seller_id : $user->id;

        $profile = CreatorProfile::where('user_id', $sellerId)->first();
        if ($profile) {
            $profile->update(['pos_last_online_at' => now()]);
        }

        $order = Order::where('id', $id)
            ->where(function ($q) use ($sellerId) {
                $q->where('seller_id', $sellerId)
                  ->orWhere('user_id', $sellerId);
            })
            ->firstOrFail();

        $order->status = OrderStatus::Delivered;
        $order->save();

        if ($order->payment && $order->payment->status !== PaymentStatus::Success) {
            $order->payment->status = PaymentStatus::Success;
            $order->payment->paid_at = now();
            $order->payment->save();
        }

        return response()->json([
            'success'  => true,
            'message'  => 'Pesanan #' . ($order->order_number ?? $order->id) . ' berhasil ditandai SELESAI.',
            'order_id' => $order->id,
            'status'   => 'completed'
        ]);
    }

    /**
     * Endpoint polling real-time untuk sinkronisasi daftar transaksi kasir secara live tanpa delay.
     */
    public function getLiveOrders(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'orders' => []]);
        }

        $isStaff = $user->isPosCashier() && $user->parent_seller_id;
        $sellerId = $isStaff ? $user->parent_seller_id : $user->id;

        // pos_last_online_at diperbarui via endpoint heartbeat terpisah (tiap 60 detik),
        // bukan di sini agar tidak membuang DB write tiap polling 15 detik.

        $lastId = (int) $request->query('last_id', 0);

        $query = Order::where(function ($q) use ($sellerId) {
                $q->where('seller_id', $sellerId)
                  ->orWhere('user_id', $sellerId);
            })
            ->whereIn('source', ['pos', 'storefront'])
            ->with(['items.product', 'payment']);

        if ($lastId > 0) {
            $orders = $query->where('id', '>', $lastId)
                ->orderBy('id', 'desc')
                ->take(15)
                ->get();
        } else {
            $orders = $query->latest('id')->take(20)->get();
        }

        $formatted = $orders->map(function ($ord) {
            $addr = is_array($ord->shipping_address) ? $ord->shipping_address : (json_decode($ord->shipping_address ?? '', true) ?? []);
            $custName = $addr['name'] ?? 'Pelanggan Umum';
            $tableNo = $addr['table_number'] ?? null;
            $isSelfOrder = ($ord->source === 'storefront') || !empty($addr['is_self_order']);

            $payMethodRaw = $ord->payment_method ?? ($ord->payment?->method ?? ($ord->payment?->gateway ?? 'cash'));
            $payMethod = strtolower(is_object($payMethodRaw) ? ($payMethodRaw->value ?? $payMethodRaw->name ?? 'cash') : ($payMethodRaw ?? 'cash'));

            $isPaid = false;
            $payStat = strtolower($ord->payment?->status?->value ?? $ord->payment?->status?->name ?? (string)($ord->payment?->status ?? ''));
            $ordStat = strtolower($ord->status?->value ?? $ord->status?->name ?? (string)($ord->status ?? ''));
            if (in_array($payStat, ['success', 'paid']) || in_array($ordStat, ['confirmed', 'delivered', 'processing', 'completed', 'paid'])) {
                $isPaid = true;
            }

            $isCompleted = ($ordStat === 'delivered' || $ordStat === 'completed');

            $itemsSummary = [];
            if (!empty($addr['items_meta']) && is_array($addr['items_meta'])) {
                foreach ($addr['items_meta'] as $im) {
                    $itemsSummary[] = ($im['qty'] ?? 1) . 'x ' . ($im['product_name'] ?? 'Item');
                }
            } elseif ($ord->items) {
                foreach ($ord->items as $it) {
                    $itemsSummary[] = $it->qty . 'x ' . ($it->product ? $it->product->name : ($it->product_name ?? 'Item'));
                }
            }
            $itemsText = !empty($itemsSummary) ? implode(', ', array_slice($itemsSummary, 0, 3)) . (count($itemsSummary) > 3 ? ' +' . (count($itemsSummary) - 3) . ' lainnya' : '') : ($ord->items ? $ord->items->sum('qty') : 1) . ' item';

            return [
                'id'            => $ord->id,
                'order_number'  => $ord->order_number ?? ('BYL-' . $ord->id),
                'total'         => (float) $ord->total,
                'customer_name' => $custName,
                'table_number'  => $tableNo,
                'is_self_order' => $isSelfOrder,
                'payment_method'=> $payMethod,
                'is_paid'       => $isPaid,
                'is_completed'  => $isCompleted,
                'items_count'   => $ord->items ? $ord->items->sum('qty') : count($itemsSummary),
                'items_text'    => $itemsText,
                'created_at'    => $ord->created_at->format('d M Y, H:i'),
                'created_date'  => $ord->created_at->format('Y-m-d'),
                'timestamp'     => $ord->created_at->timestamp,
            ];
        });

        return response()->json([
            'success'   => true,
            'orders'    => $formatted,
            'latest_id' => $orders->max('id') ?? $lastId,
        ]);
    }

    /**
     * Dapatkan detail lengkap satu order untuk modal struk POS (klik transaksi).
     */
    public function getOrderDetail(Request $request, $id)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $isStaff = $user->isPosCashier() && $user->parent_seller_id;
        $sellerId = $isStaff ? $user->parent_seller_id : $user->id;

        $profile = CreatorProfile::where('user_id', $sellerId)->first();
        if ($profile) {
            $profile->update(['pos_last_online_at' => now()]);
        }

        $order = Order::where('id', $id)
            ->where(function ($q) use ($sellerId) {
                $q->where('seller_id', $sellerId)
                  ->orWhere('user_id', $sellerId)
                  ->orWhereHas('items.product', fn($pq) => $pq->where('seller_id', $sellerId));
            })
            ->with(['items.product', 'payment'])
            ->firstOrFail();

        $addr = is_array($order->shipping_address)
            ? $order->shipping_address
            : (json_decode($order->shipping_address ?? '', true) ?? []);

        $payMethodRaw = $order->payment_method ?? ($order->payment?->method ?? ($order->payment?->gateway ?? 'cash'));
        $payMethod = strtolower(is_object($payMethodRaw) ? ($payMethodRaw->value ?? $payMethodRaw->name ?? 'cash') : ($payMethodRaw ?? 'cash'));

        $payStat = strtolower($order->payment?->status?->value ?? $order->payment?->status?->name ?? (string)($order->payment?->status ?? ''));
        $ordStat = strtolower($order->status?->value ?? $order->status?->name ?? (string)($order->status ?? ''));
        $isPaid = in_array($payStat, ['success', 'paid']) || in_array($ordStat, ['confirmed', 'delivered', 'processing', 'completed', 'paid']);
        $isCompleted = in_array($ordStat, ['delivered', 'completed']);

        $items = $order->items->map(function ($it) {
            $pName = $it->product ? $it->product->name : ($it->product_name ?? 'Item');
            return [
                'product_name' => $pName,
                'variant_name' => $it->variant_name ?? null,
                'qty'          => $it->qty,
                'price'        => (float) $it->price,
                'subtotal'     => (float) $it->subtotal,
                'notes'        => $it->notes ?? null,
            ];
        })->values()->toArray();

        $customerPhone = $addr['phone'] ?? ($addr['customer_phone'] ?? ($order->user?->phone ?? null));
        $customerName  = $addr['name'] ?? ($addr['receiver_name'] ?? ($order->user?->name ?? 'Pelanggan Umum'));

        return response()->json([
            'success'          => true,
            'id'               => $order->id,
            'order_number'     => $order->order_number ?? ('BYL-' . $order->id),
            'created_at'       => $order->created_at->toISOString(),
            'customer_name'    => $customerName,
            'customer_phone'   => $customerPhone,
            'cashier_name'     => $addr['cashier_name'] ?? null,
            'table_number'     => $addr['table_number'] ?? null,
            'order_type'       => $addr['order_type'] ?? 'dine_in',
            'payment_method'   => $payMethod,
            'is_paid'          => $isPaid,
            'is_completed'     => $isCompleted,
            'subtotal'         => (float) $order->subtotal,
            'discount'         => (float) $order->discount,
            'total'            => (float) $order->total,
            'notes'            => $order->notes,
            'shipping_address' => $addr,
            'items'            => $items,
            'source'           => $order->source,
        ]);
    }

    /**
     * Heartbeat kasir POS untuk memastikan status kasir online realtime.
     */
    public function heartbeat(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false], 401);
        }

        $sellerId = ($user->isPosCashier() && $user->parent_seller_id) ? $user->parent_seller_id : $user->id;
        $profile = CreatorProfile::where('user_id', $sellerId)->first();
        if ($profile) {
            $profile->update(['pos_last_online_at' => now()]);
        }

        return response()->json([
            'success' => true,
            'online'  => true,
            'csrf_token' => csrf_token(),
            'pos_last_online_at' => now()->toIso8601String()
        ]);
    }

    /**
     * Kembalikan token CSRF terbaru untuk mencegah error 419 pada perangkat kasir PWA / standby.
     */
    public function csrfToken()
    {
        return response()->json([
            'success'    => true,
            'csrf_token' => csrf_token(),
        ]);
    }

    /**
     * Sinkronisasi antrean transaksi yang dicatat kasir saat perangkat offline.
     */
    public function syncOfflineOrders(Request $request)
    {
        $user = auth()->user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthenticated.'], 401);
        }

        $orders = $request->input('orders', []);
        if (empty($orders) || !is_array($orders)) {
            return response()->json(['success' => true, 'synced_count' => 0]);
        }

        $isStaff = $user->isPosCashier() && $user->parent_seller_id;
        $seller = $isStaff ? (\App\Models\User::find($user->parent_seller_id) ?? $user) : $user;
        $profile = CreatorProfile::where('user_id', $seller->id)->first();
        if ($profile) {
            $profile->update(['pos_last_online_at' => now()]);
        }

        $syncedCount = 0;
        foreach ($orders as $offOrder) {
            try {
                DB::beginTransaction();

                $items = $offOrder['items'] ?? [];
                if (empty($items)) {
                    DB::rollBack();
                    continue;
                }

                $subtotal = 0;
                foreach ($items as $item) {
                    $subtotal += ((float) ($item['price'] ?? 0)) * ((int) ($item['qty'] ?? 1));
                }

                $orderNumber = $this->generatePosOrderNumber();
                $discountAmount = (float) ($offOrder['discount_amount'] ?? 0);
                $serviceFee = (float) ($offOrder['service_fee'] ?? 0);
                $total = max(0, $subtotal - $discountAmount + $serviceFee);

                $shippingAddress = [
                    'name'            => $offOrder['customer_name'] ?? 'Pelanggan Umum',
                    'phone'           => $offOrder['customer_phone'] ?? '-',
                    'address'         => 'Transaksi Kasir POS (Offline Sync)',
                    'table_number'    => $offOrder['table_number'] ?? null,
                    'order_type'      => $offOrder['order_type'] ?? 'dine_in',
                    'cashier_id'      => $user->id,
                    'cashier_name'    => $user->name,
                    'payment_method'  => 'cash',
                    'cash_paid'       => (float) ($offOrder['cash_paid'] ?? $total),
                    'cash_change'     => (float) ($offOrder['cash_change'] ?? 0),
                    'fees_breakdown'  => $offOrder['fees_breakdown'] ?? [],
                    'discount_details'=> $offOrder['discount_details'] ?? [],
                    'synced_from_offline' => true,
                    'offline_created_at'  => $offOrder['created_at'] ?? now()->toIso8601String(),
                ];

                $order = Order::create([
                    'user_id'          => $seller->id,
                    'seller_id'        => $seller->id,
                    'order_number'     => $orderNumber,
                    'status'           => OrderStatus::Completed,
                    'subtotal'         => $subtotal,
                    'discount'         => $discountAmount,
                    'service_fee'      => $serviceFee,
                    'total'            => $total,
                    'payment_method'   => 'cash',
                    'shipping_address' => $shippingAddress,
                    'notes'            => $offOrder['notes'] ?? null,
                    'source'           => 'pos',
                    'created_at'       => !empty($offOrder['created_at']) ? Carbon::parse($offOrder['created_at']) : now(),
                ]);

                // Create Order Items & decrement stock
                foreach ($items as $it) {
                    $prod = Product::find($it['id']);
                    if ($prod) {
                        OrderItem::create([
                            'order_id'     => $order->id,
                            'product_id'   => $prod->id,
                            'product_name' => $prod->name,
                            'price'        => $it['price'],
                            'qty'          => $it['qty'],
                            'subtotal'     => $it['price'] * $it['qty'],
                            'notes'        => $it['notes'] ?? null,
                        ]);

                        if ($prod->stock !== null) {
                            $prod->decrement('stock', min($prod->stock, (int) $it['qty']));
                        }
                    }
                }

                // Create Payment Record
                Payment::create([
                    'order_id'       => $order->id,
                    'user_id'        => $seller->id,
                    'payment_number' => 'PAY-' . $orderNumber,
                    'amount'         => $total,
                    'method'         => 'cash',
                    'status'         => 'paid',
                    'created_at'     => $order->created_at,
                ]);

                DB::commit();
                $syncedCount++;
            } catch (\Exception $e) {
                DB::rollBack();
                Log::error('Error syncing offline POS order: ' . $e->getMessage(), ['order' => $offOrder]);
            }
        }

        return response()->json([
            'success'      => true,
            'synced_count' => $syncedCount,
            'message'      => $syncedCount . ' transaksi offline berhasil disinkronkan ke server.'
        ]);
    }
}
