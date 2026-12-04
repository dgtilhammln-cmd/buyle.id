<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Requests\CheckoutRequest;
use App\Models\Courier;
use App\Models\CreatorBioBlock;
use App\Models\CreatorProfile;
use App\Models\Order;
use App\Models\Product;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BioCheckoutController extends Controller
{
    protected CartService $cartService;
    protected CheckoutService $checkoutService;

    public function __construct(CartService $cartService, CheckoutService $checkoutService)
    {
        $this->cartService = $cartService;
        $this->checkoutService = $checkoutService;
    }

    /**
     * Resolve Theme 5 Creator Store context for Header & Footer consistency.
     */
    protected function resolveTheme5Context(string $username): array
    {
        $profile = CreatorProfile::with(['user', 'bioBlocks' => function ($q) {
            $q->where('is_active', true)->orderBy('order', 'asc')->orderBy('id', 'asc');
        }])->where('store_slug', $username)->firstOrFail();

        $config = $profile->bio_config ?? [];

        if (empty($config['avatar'])) {
            if (!empty($profile->avatar)) {
                $config['avatar'] = $profile->avatar;
            } elseif ($profile->user && !empty($profile->user->avatar)) {
                $config['_user_avatar'] = $profile->user->avatar;
            }
        }

        $blocks = $profile->bioBlocks;

        // Provide active products list for header/footer navigation detection
        $sellerIds = array_values(array_unique(array_filter([
            $profile->user_id ?? null,
            isset($profile->user) ? $profile->user->id : null,
            $profile->id ?? null,
        ])));
        $products = !empty($sellerIds)
            ? Product::whereIn('seller_id', $sellerIds)->where('is_active', true)->latest()->get()
            : collect();

        $bioName = $config['name'] ?? $profile->store_name ?? $username;
        $theme = $profile->bio_theme ?? 'theme5';

        return compact('profile', 'config', 'blocks', 'products', 'bioName', 'theme', 'username');
    }

    protected function theme5RouteUrl(CreatorProfile $profile, string $username, string $path): string
    {
        $cleanPath = ltrim($path, '/');
        if (!empty($profile->custom_domain)) {
            return 'https://' . rtrim($profile->custom_domain, '/') . '/' . $cleanPath;
        }
        return url('/' . $username . '/' . $cleanPath);
    }

    /**
     * Dedicated Theme 5 Cart Page: /{username}/keranjang
     */
    public function cart(Request $request, string $username)
    {
        $ctx = $this->resolveTheme5Context($username);
        if ($ctx['theme'] !== 'theme5') {
            return redirect()->route('cart.index');
        }

        // Clear buy_now isolation when user visits cart page normally
        session()->forget('buy_now_cart_id');

        $summary = $this->cartService->getSummary($ctx['profile']->user_id);

        $seoTitle = 'Keranjang Belanja - ' . $ctx['bioName'] . (!empty($ctx['profile']->custom_domain) ? '' : ' | buyle.id');
        $seoDesc  = 'Kelola item belanja Anda di toko ' . $ctx['bioName'] . '.';
        $canonical = $this->theme5RouteUrl($ctx['profile'], $username, 'keranjang');
        $ogImage = asset('images/buyle-og.png');
        if (!empty($ctx['config']['avatar'])) {
            $ogImage = Str::startsWith($ctx['config']['avatar'], ['http://', 'https://'])
                ? $ctx['config']['avatar']
                : asset('storage/' . $ctx['config']['avatar']);
        }

        $checkoutUrl = $this->theme5RouteUrl($ctx['profile'], $username, 'checkout');
        $productsUrl = $this->theme5RouteUrl($ctx['profile'], $username, 'produk');

        return view('bio.theme5.cart', array_merge($ctx, compact(
            'summary', 'seoTitle', 'seoDesc', 'canonical', 'ogImage', 'checkoutUrl', 'productsUrl'
        )));
    }

    /**
     * Dedicated Theme 5 Checkout Page: /{username}/checkout
     */
    public function checkout(Request $request, string $username)
    {
        $ctx = $this->resolveTheme5Context($username);
        if ($ctx['theme'] !== 'theme5') {
            return redirect()->route('checkout.index', $request->query());
        }

        $summary = $this->cartService->getSummary($ctx['profile']->user_id);

        if ($summary['items']->isEmpty()) {
            return redirect($this->theme5RouteUrl($ctx['profile'], $username, 'keranjang'))
                ->with('error', 'Keranjang belanja toko ini masih kosong.');
        }

        $user = auth()->user();
        $addresses = $user ? $user->addresses : collect();
        $couriers = Courier::where('is_active', true)->orderBy('order')->get();

        $sellerOriginCity = $ctx['profile']->city_name
            ?? $ctx['profile']->city
            ?? $ctx['profile']->subdistrict_name
            ?? 'Kota Toko';

        $seoTitle = 'Checkout - ' . $ctx['bioName'] . (!empty($ctx['profile']->custom_domain) ? '' : ' | buyle.id');
        $seoDesc  = 'Lengkapi alamat pengiriman dan selesaikan pembayaran pesanan di ' . $ctx['bioName'] . '.';
        $canonical = $this->theme5RouteUrl($ctx['profile'], $username, 'checkout');
        $ogImage = asset('images/buyle-og.png');
        if (!empty($ctx['config']['avatar'])) {
            $ogImage = Str::startsWith($ctx['config']['avatar'], ['http://', 'https://'])
                ? $ctx['config']['avatar']
                : asset('storage/' . $ctx['config']['avatar']);
        }

        $checkoutPostUrl = $this->theme5RouteUrl($ctx['profile'], $username, 'checkout');
        $cartUrl = $this->theme5RouteUrl($ctx['profile'], $username, 'keranjang');
        $productsUrl = $this->theme5RouteUrl($ctx['profile'], $username, 'produk');

        return view('bio.theme5.checkout', array_merge($ctx, compact(
            'summary', 'addresses', 'couriers', 'sellerOriginCity',
            'seoTitle', 'seoDesc', 'canonical', 'ogImage',
            'checkoutPostUrl', 'cartUrl', 'productsUrl'
        )));
    }

    /**
     * Process Theme 5 Checkout Form: POST /{username}/checkout
     */
    public function store(CheckoutRequest $request, string $username)
    {
        $ctx = $this->resolveTheme5Context($username);
        if ($ctx['theme'] !== 'theme5') {
            return app(CheckoutController::class)->store($request);
        }

        $data = $request->validated();

        try {
            $user = auth()->guest() ? null : auth()->user();

            $order = $this->checkoutService->processCheckout($data, $user, $ctx['profile']->user_id);

            session(['guest_order_number' => $order->order_number]);

            return redirect($this->theme5RouteUrl($ctx['profile'], $username, 'checkout/selesai/' . $order->order_number));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Dedicated Theme 5 Payment & Order Finish Page: /{username}/checkout/selesai/{order}
     */
    public function finish(Request $request, string $username, string $orderNumber)
    {
        $ctx = $this->resolveTheme5Context($username);
        if ($ctx['theme'] !== 'theme5') {
            return app(CheckoutController::class)->finish($orderNumber);
        }

        $isTixOrder = Str::startsWith($orderNumber, 'TIX-');

        $orderQuery = Order::with(['payment', 'items.product.seller', 'items.variantValue.option', 'user', 'ticketPasses.product', 'shipment'])
            ->where('order_number', $orderNumber);

        if (auth()->check()) {
            $user = auth()->user();
            if ($user->role !== 'admin' && $user->role !== 'super_admin' && !$isTixOrder) {
                $orderQuery->where(function ($q) use ($user) {
                    $q->where('user_id', $user->id)
                      ->orWhere('customer_email', $user->email);
                });
            }
        } else {
            $guestOrderNumber = session('guest_order_number');
            if ($guestOrderNumber !== $orderNumber && !$isTixOrder) {
                return redirect($this->theme5RouteUrl($ctx['profile'], $username, ''))->with('error', 'Pesanan tidak ditemukan.');
            }
        }

        $order = $orderQuery->first();
        if (!$order) {
            return redirect($this->theme5RouteUrl($ctx['profile'], $username, ''))->with('error', 'Pesanan tidak ditemukan.');
        }

        session(['guest_order_number' => $order->order_number]);

        $hasTicket = $order->items->contains(function ($i) {
            $type = $i->product?->product_type ?? '';
            return in_array($type, ['ticket', 'tiket', 'tiket event', 'ticket_event']) || !empty($i->product?->event_date);
        }) || $isTixOrder;

        if ($hasTicket && $order->ticketPasses->isEmpty()) {
            try {
                \App\Models\TicketPass::generateForOrder($order);
                $order->load('ticketPasses.product');
            } catch (\Throwable $e) {
                \Log::warning('Generate ticket passes on Theme 5 finish failed: ' . $e->getMessage());
            }
        }

        $isFree = ($order->total <= 0 || ($order->payment && $order->payment->gateway === 'free'));
        $isPaidInDb = ($order->payment && $order->payment->status === PaymentStatus::Success)
            || in_array($order->status, [OrderStatus::Confirmed, OrderStatus::Delivered, OrderStatus::Processing]);

        if (!$isFree && !$isPaidInDb) {
            try {
                $midtrans = app(\App\Services\MidtransService::class);
                $midtransOrderId = 'BUYLE-' . $order->id;
                $status = $midtrans->getTransactionStatus($midtransOrderId);
                if (!$status) {
                    $status = $midtrans->getTransactionStatus($order->order_number);
                }

                if ($status) {
                    $txStatus = is_object($status) ? ($status->transaction_status ?? '') : ($status['transaction_status'] ?? '');
                    $fraudStatus = is_object($status) ? ($status->fraud_status ?? '') : ($status['fraud_status'] ?? '');
                    $isPaid = (($txStatus === 'capture' && $fraudStatus === 'accept') || $txStatus === 'settlement');

                    if ($isPaid) {
                        \DB::transaction(function () use ($order, $status) {
                            if ($order->payment) {
                                $order->payment->update([
                                    'status'                  => PaymentStatus::Success,
                                    'paid_at'                 => now(),
                                    'midtrans_transaction_id' => is_object($status) ? ($status->transaction_id ?? null) : ($status['transaction_id'] ?? null),
                                    'method'                  => is_object($status) ? ($status->payment_type ?? null) : ($status['payment_type'] ?? null),
                                ]);
                            }
                            $order->update(['status' => OrderStatus::Confirmed]);
                        });

                        try {
                            $buyerEmail = $order->user?->email ?? $order->customer_email ?? '';
                            $buyerName  = $order->user?->name ?? ($order->shipping_address['receiver_name'] ?? 'Pembeli');
                            $buyerPhone = $order->user?->phone ?? '';
                            \App\Jobs\ProcessSuccessfulOrderJob::dispatchSync(
                                orderId:    $order->id,
                                buyerEmail: $buyerEmail,
                                buyerName:  $buyerName,
                                buyerPhone: $buyerPhone,
                            );
                        } catch (\Throwable $e) {
                            \Log::error('ProcessSuccessfulOrderJob error (Theme 5): ' . $e->getMessage());
                        }

                        $order = Order::with(['payment', 'items.product.seller', 'user', 'shipment'])->find($order->id);
                    }
                }
            } catch (\Exception $e) {
                \Log::warning("Auto-sync Midtrans status failed (Theme 5) for {$orderNumber}: " . $e->getMessage());
            }
        }

        $seoTitle = 'Pembayaran Pesanan #' . $order->order_number . ' - ' . $ctx['bioName'];
        $seoDesc  = 'Status pembayaran dan rincian pesanan di ' . $ctx['bioName'] . '.';
        $canonical = $this->theme5RouteUrl($ctx['profile'], $username, 'checkout/selesai/' . $order->order_number);
        $ogImage = asset('images/buyle-og.png');
        $storeHomeUrl = !empty($ctx['profile']->custom_domain)
            ? 'https://' . rtrim($ctx['profile']->custom_domain, '/')
            : url('/' . $username);
        $productsUrl = $this->theme5RouteUrl($ctx['profile'], $username, 'produk');

        return view('bio.theme5.finish', array_merge($ctx, compact(
            'order', 'seoTitle', 'seoDesc', 'canonical', 'ogImage', 'storeHomeUrl', 'productsUrl'
        )));
    }
}
