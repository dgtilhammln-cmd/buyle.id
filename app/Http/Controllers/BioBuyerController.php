<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Models\CreatorProfile;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BioBuyerController extends Controller
{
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
        $sellerIds = array_values(array_unique(array_filter([
            $profile->user_id ?? null,
            isset($profile->user) ? $profile->user->id : null,
            $profile->id ?? null,
        ])));
        $products = !empty($sellerIds)
            ? Product::whereIn('seller_id', $sellerIds)->where('is_active', true)->latest()->get()
            : collect();

        $bioName = $config['name'] ?? $profile->store_name ?? $username;
        $theme   = $profile->bio_theme ?? 'theme5';

        return compact('profile', 'config', 'blocks', 'products', 'bioName', 'theme', 'username');
    }

    protected function storeUrl(CreatorProfile $profile, string $username, string $path = ''): string
    {
        $cleanPath = ltrim($path, '/');
        if (!empty($profile->custom_domain)) {
            return 'https://' . rtrim($profile->custom_domain, '/') . ($cleanPath !== '' ? '/' . $cleanPath : '');
        }
        return url('/' . $username . ($cleanPath !== '' ? '/' . $cleanPath : ''));
    }

    public function login(Request $request, string $username)
    {
        return $this->renderAuth($request, $username, 'login');
    }

    public function register(Request $request, string $username)
    {
        return $this->renderAuth($request, $username, 'register');
    }

    protected function renderAuth(Request $request, string $username, string $mode)
    {
        $ctx = $this->resolveTheme5Context($username);
        if ($ctx['theme'] !== 'theme5') {
            return redirect()->route($mode === 'register' ? 'register' : 'login');
        }

        $portalUrl   = $this->storeUrl($ctx['profile'], $username, 'pembeli');
        $loginUrl    = $this->storeUrl($ctx['profile'], $username, 'masuk');
        $registerUrl = $this->storeUrl($ctx['profile'], $username, 'daftar');

        if (Auth::check()) {
            return redirect($portalUrl);
        }

        $googleAuthUrl = route('auth.google', [
            'role'     => 'buyer',
            'redirect' => $portalUrl,
        ]);

        $seoTitle  = ($mode === 'register' ? 'Daftar Akun Pembeli' : 'Masuk Akun Pembeli') . ' | ' . $ctx['bioName'];
        $seoDesc   = 'Masuk atau daftar dengan Google untuk melihat pesanan dan profil Anda di ' . $ctx['bioName'] . '.';
        $canonical = $mode === 'register' ? $registerUrl : $loginUrl;

        return view('bio.theme5.auth', array_merge($ctx, compact(
            'mode', 'portalUrl', 'loginUrl', 'registerUrl', 'googleAuthUrl', 'seoTitle', 'seoDesc', 'canonical'
        )));
    }

    public function portal(Request $request, string $username)
    {
        $ctx = $this->resolveTheme5Context($username);
        if ($ctx['theme'] !== 'theme5') {
            return redirect()->route('account.orders');
        }

        if (!Auth::check()) {
            return redirect($this->storeUrl($ctx['profile'], $username, 'masuk'));
        }

        $user = Auth::user();
        $sellerUserId = $ctx['profile']->user_id;

        // Ambil pesanan milik buyer untuk produk tipe fisik & makanan pada toko Tema 5 ini
        $allUserOrders = Order::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('customer_email', $user->email);
            })
            ->with(['items.product', 'payment', 'shipment'])
            ->latest()
            ->get();

        $orders = $allUserOrders->filter(function ($order) use ($sellerUserId) {
            // Pastikan order berasal dari toko ini (seller_id cocok) atau item produknya milik seller ini
            $belongsToStore = ((int) ($order->seller_id ?? 0) === (int) $sellerUserId)
                || $order->items->contains(fn($i) => (int) ($i->product?->seller_id ?? $i->seller_id ?? 0) === (int) $sellerUserId);

            if (!$belongsToStore) {
                return false;
            }

            // Hanya produk tipe fisik dan makanan (termasuk POS makanan/fisik atau delivery FnB)
            $addr = is_array($order->shipping_address)
                ? $order->shipping_address
                : (json_decode($order->shipping_address ?? '[]', true) ?: []);
            $hasFnbAddr = !empty($addr['fnb_service_type']);

            return $hasFnbAddr || $order->items->contains(function ($i) {
                $pType = strtolower($i->product?->product_type ?? $i->product?->type ?? '');
                $cat   = strtolower($i->product?->category?->name ?? '');
                $isPhys = in_array($pType, ['physical', 'physical_product', 'barang', 'fisik', 'umkm'])
                    || in_array($cat, ['barang', 'produk fisik', 'umkm']);
                $isFood = in_array($pType, ['makanan', 'fnb', 'kuliner', 'food', 'pos'])
                    || in_array($cat, ['makanan', 'food', 'culinary', 'kuliner', 'resto', 'fnb', 'makanan & minuman']);
                return $isPhys || $isFood;
            });
        })->values();

        $activeTab   = $request->query('tab', session('active_tab', 'pesanan'));
        if (!in_array($activeTab, ['pesanan', 'profil'])) {
            $activeTab = 'pesanan';
        }

        $portalUrl       = $this->storeUrl($ctx['profile'], $username, 'pembeli');
        $profilePostUrl  = $this->storeUrl($ctx['profile'], $username, 'pembeli/profil');
        $productsUrl     = $this->storeUrl($ctx['profile'], $username, 'produk');
        $seoTitle        = 'Akun & Pesanan Pembeli | ' . $ctx['bioName'];
        $seoDesc         = 'Kelola profil dan pantau status pesanan produk fisik serta makanan Anda di ' . $ctx['bioName'] . '.';
        $canonical       = $portalUrl;

        return view('bio.theme5.buyer_portal', array_merge($ctx, compact(
            'user', 'orders', 'activeTab', 'portalUrl', 'profilePostUrl', 'productsUrl', 'seoTitle', 'seoDesc', 'canonical'
        )));
    }

    public function updateProfile(Request $request, string $username)
    {
        $ctx = $this->resolveTheme5Context($username);
        if (!Auth::check()) {
            return redirect($this->storeUrl($ctx['profile'], $username, 'masuk'));
        }

        $user = Auth::user();
        $validated = $request->validate([
            'name'   => 'required|string|max:120',
            'phone'  => 'nullable|string|max:25',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $updates = [
            'name'  => $validated['name'],
            'phone' => $validated['phone'] ?? $user->phone,
        ];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && !Str::startsWith($user->avatar, ['http://', 'https://'])) {
                Storage::disk('public')->delete($user->avatar);
            }
            $updates['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($updates);

        return redirect($this->storeUrl($ctx['profile'], $username, 'pembeli?tab=profil'))
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function showOrder(Request $request, string $username, Order $order)
    {
        $ctx = $this->resolveTheme5Context($username);
        if (!Auth::check()) {
            return redirect($this->storeUrl($ctx['profile'], $username, 'masuk'));
        }

        $user = Auth::user();
        if ((int) $order->user_id !== (int) $user->id && (!$order->customer_email || $order->customer_email !== $user->email)) {
            abort(403);
        }

        $order->load(['items.product.seller', 'items.variantValue.option', 'payment', 'shipment', 'user']);

        // Live tracking RajaOngkir/Komerce jika nomor resi tersedia (sama persis dengan /akun/pesanan/{order})
        $tracking = null;
        if ($order->shipment && $order->shipment->tracking_number && $order->shipment->courier_name) {
            $mode   = Setting::get('komerce_mode', 'sandbox');
            $isLive = ($mode === 'live');
            $apiKey = $isLive
                ? (Setting::get('shipping_delivery_api_key') ?: Setting::get('rajaongkir_api_key'))
                : (Setting::get('shipping_delivery_api_key_sandbox') ?: Setting::get('rajaongkir_api_key_sandbox'));

            if ($apiKey) {
                try {
                    $rawCourier = strtolower(trim($order->shipment->courier_name));
                    $courierCode = match (true) {
                        str_contains($rawCourier, 'j&t') || str_contains($rawCourier, 'jnt') => 'jnt',
                        str_contains($rawCourier, 'jne') => 'jne',
                        str_contains($rawCourier, 'sicepat') => 'sicepat',
                        str_contains($rawCourier, 'anteraja') => 'anteraja',
                        str_contains($rawCourier, 'pos') => 'pos',
                        str_contains($rawCourier, 'tiki') => 'tiki',
                        str_contains($rawCourier, 'ninja') => 'ninjaxpress',
                        str_contains($rawCourier, 'sap') => 'sap',
                        str_contains($rawCourier, 'spx') || str_contains($rawCourier, 'shopee') => 'spx',
                        str_contains($rawCourier, 'lion') => 'lion',
                        str_contains($rawCourier, 'ide') || str_contains($rawCourier, 'idx') => 'ide',
                        default => $rawCourier,
                    };

                    if ($isLive) {
                        $response = Http::withoutVerifying()
                            ->timeout(15)
                            ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                            ->withHeaders(['x-api-key' => $apiKey, 'Accept' => 'application/json', 'User-Agent' => 'Mozilla/5.0'])
                            ->get('https://api.collaborator.komerce.id/order/api/v1/orders/history-airway-bill', [
                                'awb'     => $order->shipment->tracking_number,
                                'courier' => $courierCode,
                            ]);
                    } else {
                        $trackUrl = 'https://rajaongkir.komerce.id/api/v1/track/waybill?awb=' . urlencode($order->shipment->tracking_number) . '&courier=' . urlencode($courierCode);
                        $response = Http::withoutVerifying()
                            ->timeout(15)
                            ->withOptions(['curl' => [CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4]])
                            ->withHeaders(['key' => $apiKey, 'Accept' => 'application/json', 'Content-Type' => 'application/x-www-form-urlencoded', 'User-Agent' => 'Mozilla/5.0'])
                            ->post($trackUrl);
                    }

                    $json = $response->json();
                    $data = $json['data'] ?? null;
                    if ($data) {
                        $manifest = $data['manifest'] ?? $data['history'] ?? [];
                        $delivery = $data['delivery_status'] ?? [];
                        $summary  = $data['summary'] ?? $data;
                        $tracking = [
                            'status'   => $delivery['status'] ?? ($summary['status'] ?? ''),
                            'manifest' => array_map(fn($m) => [
                                'date' => ($m['manifest_date'] ?? $m['date'] ?? '') . ' ' . ($m['manifest_time'] ?? $m['time'] ?? ''),
                                'desc' => trim($m['manifest_description'] ?? $m['description'] ?? '-'),
                                'city' => $m['city_name'] ?? $m['location'] ?? '',
                            ], $manifest),
                        ];
                    }
                } catch (\Throwable $e) {
                    Log::warning('Theme 5 buyer order tracking failed: ' . $e->getMessage());
                }
            }
        }

        $portalUrl  = $this->storeUrl($ctx['profile'], $username, 'pembeli');
        $finishUrl  = $this->storeUrl($ctx['profile'], $username, 'checkout/selesai/' . $order->order_number);
        $completeUrl = $this->storeUrl($ctx['profile'], $username, 'pembeli/pesanan/' . $order->id . '/selesai');
        $seoTitle   = 'Detail Pesanan #' . $order->order_number . ' | ' . $ctx['bioName'];
        $seoDesc    = 'Pantau resi pengiriman dan rincian pesanan Anda.';
        $canonical  = $this->storeUrl($ctx['profile'], $username, 'pembeli/pesanan/' . $order->id);

        return view('bio.theme5.buyer_order_detail', array_merge($ctx, compact(
            'order', 'tracking', 'portalUrl', 'finishUrl', 'completeUrl', 'seoTitle', 'seoDesc', 'canonical'
        )));
    }

    public function completeOrder(Request $request, string $username, Order $order)
    {
        $ctx = $this->resolveTheme5Context($username);
        if (!Auth::check()) {
            return redirect($this->storeUrl($ctx['profile'], $username, 'masuk'));
        }

        $user = Auth::user();
        if ((int) $order->user_id !== (int) $user->id && (!$order->customer_email || $order->customer_email !== $user->email)) {
            abort(403);
        }

        $statusVal = is_object($order->status) ? $order->status->value : (string) $order->status;
        if ($statusVal !== 'shipped') {
            return back()->with('error', 'Hanya pesanan yang sedang dikirim yang dapat dikonfirmasi selesai.');
        }

        $order->update(['status' => OrderStatus::Delivered]);

        return back()->with('success', 'Pesanan telah dikonfirmasi selesai. Terima kasih telah berbelanja!');
    }
}
