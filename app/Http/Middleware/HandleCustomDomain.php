<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\CreatorProfile;
use Symfony\Component\HttpFoundation\Response;

class HandleCustomDomain
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = strtolower($request->getHost());

        // Skip main platform domains & local dev domains
        $mainDomains = ['buyle.id', 'www.buyle.id', 'localhost', '127.0.0.1'];
        if (!in_array($host, $mainDomains) && !str_ends_with($host, '.test') && !str_ends_with($host, '.local')) {
            $cleanHost = preg_replace('/^www\./i', '', $host);
            $profile   = CreatorProfile::where('custom_domain', $cleanHost)
                ->orWhere('custom_domain', 'www.' . $cleanHost)
                ->first();

            if ($profile) {
                $path = trim($request->path(), '/');

                // Pass static assets & API / webhooks / system routes through
                if (
                    str_starts_with($path, 'storage/') ||
                    str_starts_with($path, 'build/') ||
                    str_starts_with($path, 'assets/') ||
                    str_starts_with($path, 'api/') ||
                    str_starts_with($path, 'payment/') ||
                    str_starts_with($path, 'track') ||
                    str_starts_with($path, 'qr-code')
                ) {
                    return $next($request);
                }

                // Theme 5 dedicated Cart, Checkout & Payment on Custom Domain
                if ($path === 'keranjang') {
                    return response(app(\App\Http\Controllers\BioCheckoutController::class)->cart($request, $profile->store_slug));
                }

                if ($path === 'checkout') {
                    if ($request->isMethod('post')) {
                        $checkoutReq = \App\Http\Requests\CheckoutRequest::createFrom($request);
                        $checkoutReq->setContainer(app())->setRedirector(app('redirect'))->validateResolved();
                        return app(\App\Http\Controllers\BioCheckoutController::class)->store($checkoutReq, $profile->store_slug);
                    }
                    return response(app(\App\Http\Controllers\BioCheckoutController::class)->checkout($request, $profile->store_slug));
                }

                if (preg_match('#^checkout/selesai/([a-zA-Z0-9\-]+)$#', $path, $matches)) {
                    return response(app(\App\Http\Controllers\BioCheckoutController::class)->finish($request, $profile->store_slug, $matches[1]));
                }

                // Theme 5 dedicated Buyer Auth & Pembeli Portal on Custom Domain
                if ($path === 'daftar') {
                    return response(app(\App\Http\Controllers\BioBuyerController::class)->register($request, $profile->store_slug));
                }
                if ($path === 'masuk') {
                    return response(app(\App\Http\Controllers\BioBuyerController::class)->login($request, $profile->store_slug));
                }
                if ($path === 'pembeli') {
                    return response(app(\App\Http\Controllers\BioBuyerController::class)->portal($request, $profile->store_slug));
                }
                if ($path === 'pembeli/profil' && $request->isMethod('post')) {
                    return app(\App\Http\Controllers\BioBuyerController::class)->updateProfile($request, $profile->store_slug);
                }
                if (preg_match('#^pembeli/pesanan/(\d+)$#', $path, $matches)) {
                    $orderObj = \App\Models\Order::findOrFail((int) $matches[1]);
                    return response(app(\App\Http\Controllers\BioBuyerController::class)->showOrder($request, $profile->store_slug, $orderObj));
                }
                if (preg_match('#^pembeli/pesanan/(\d+)/selesai$#', $path, $matches) && $request->isMethod('post')) {
                    $orderObj = \App\Models\Order::findOrFail((int) $matches[1]);
                    return app(\App\Http\Controllers\BioBuyerController::class)->completeOrder($request, $profile->store_slug, $orderObj);
                }

                // Dynamic robots.txt khusus domain creator
                if ($path === 'robots.txt') {
                    return app(\App\Http\Controllers\SitemapController::class)->customDomainRobots($profile);
                }

                // Dynamic sitemap.xml khusus domain creator
                if ($path === 'sitemap.xml') {
                    return app(\App\Http\Controllers\SitemapController::class)->customDomainSitemap($profile);
                }

                // If accessing root '/' on custom domain -> render creator's bio page
                if ($path === '' || $path === '/') {
                    return response(app(\App\Http\Controllers\BioPageController::class)->show($profile->store_slug));
                }

                // If accessing '/produk' listing page on custom domain
                if ($path === 'produk') {
                    return response(app(\App\Http\Controllers\BioProductsPageController::class)->index($request, $profile->store_slug));
                }

                // If accessing product detail link on custom domain, e.g. /produk/{identifier}, /p/{identifier}, or /{identifier}
                if (preg_match('#^(?:p/|produk/)?([a-zA-Z0-9_\-]+)$#', $path, $matches)) {
                    $identifier = $matches[1];
                    try {
                        return response(app(\App\Http\Controllers\BioProductController::class)->show($profile->store_slug, $identifier));
                    } catch (\Throwable $e) {
                        return response(app(\App\Http\Controllers\BioPageController::class)->show($profile->store_slug));
                    }
                }
            }
        }

        return $next($request);
    }
}
