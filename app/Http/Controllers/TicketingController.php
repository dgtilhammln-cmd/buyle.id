<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class TicketingController extends Controller
{
    /**
     * Display the public Ticketing overview page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $settings = Setting::getAllAsArray();
        $siteName = $settings['site_name'] ?? 'buyle.id';

        $seo = [
            'title'       => 'Platform Tiket Event & Platform Ticketing Online (0% Fee) | BuyleTIX',
            'description' => 'BuyleTIX adalah platform ticketing dan jual tiket event konser, pameran, webinar, hingga seminar gratis secara online. Dilengkapi E-Tiket QR otomatis, gate scanner gratis, dan 0% potongan platform untuk EO.',
            'keywords'    => 'buyletix, buyle tix, platform tiket event, platform ticketing, jual tiket konser, tiket seminar gratis, sistem ticketing eo, gate scanner panitia, e-tiket qr',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/' . $settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/' . $settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('tix.info'),
        ];

        return view('ticketing.index', compact('settings', 'seo'));
    }
}
