{{--
SEO Component — Auto-Generated SEO, AEO (JSON-LD) & GEO
Variables (semua optional): $seo[], $schema, $breadcrumbs[]
--}}
@php
    $seoData = $seo ?? [];
    $schemaData = $schema ?? null;
    $breadcrumbData = $breadcrumbs ?? [];
    $appUrl = rtrim(config('app.url'), '/');

    // Get Company Profiles from Settings
    $settings = \App\Models\Setting::getAllAsArray();
    $siteName = $settings['site_name'] ?? 'buyle.id';
    $tagline = $settings['tagline'] ?? 'Semua Kebutuhan Rumah, Satu Tempat';
    $domain = $settings['domain'] ?? 'buyle.id';
    $shortDesc = $settings['short_desc'] ?? 'Toko online buyle.id tangga terlengkap.';
    $addressDetail = $settings['address'] ?? '';
    $village = $settings['village_name'] ?? '';
    $district = $settings['district_name'] ?? '';
    $city = $settings['city_name'] ?? 'Surabaya';
    $province = $settings['province_name'] ?? 'Jawa Timur';
    $postal = $settings['postal_code'] ?? '';

    $waNumber = $settings['phone'] ?? '';
    $email = $settings['email'] ?? 'info@' . $domain;

    $parts = array_filter([$addressDetail, $village, $district]);
    $streetAddress = !empty($parts) ? implode(', ', $parts) : $city;
    // Auto-Fallback Logic with View section support
    $autoTitle = !empty($seoData['title'])
        ? $seoData['title']
        : (\View::hasSection('title')
            ? trim(\View::getSection('title'))
            : ($siteName . ' - ' . $tagline));

    $autoDesc = !empty($seoData['description'])
        ? $seoData['description']
        : (\View::hasSection('meta_description')
            ? trim(\View::getSection('meta_description'))
            : $shortDesc);

    $rawKeywords = !empty($seoData['keywords']) ? $seoData['keywords'] : (!empty($settings['meta_keywords_home']) ? $settings['meta_keywords_home'] : 'buyle.id, digital marketplace, produk digital, creator, jual beli digital');
    $autoKeywords = trim($rawKeywords);

    // Canonical — always use app.url, never localhost
    $rawCanonical = $seoData['canonical'] ?? url()->current();
    $canonical = preg_replace('#^https?://[^/]+#', $appUrl, $rawCanonical);

    // OG Image — make absolute using app.url
    $defaultOg = !empty($settings['og_image_default'])
        ? $appUrl . '/storage/' . ltrim($settings['og_image_default'], '/')
        : (!empty($settings['hero_main_image'])
            ? $appUrl . '/storage/' . ltrim($settings['hero_main_image'], '/')
            : (!empty($settings['logo'])
                ? $appUrl . '/storage/' . ltrim($settings['logo'], '/')
                : $appUrl . '/images/amn/hero-main.png'));
    $rawOg = $seoData['og_image'] ?? $defaultOg;
    $ogImage = preg_match('#^https?://#', $rawOg)
        ? preg_replace('#^https?://[^/]+#', $appUrl, $rawOg)
        : $appUrl . '/' . ltrim($rawOg, '/');
@endphp

<title>{{ $autoTitle }}</title>
<meta name="description" content="{{ $autoDesc }}">
<meta name="keywords" content="{{ $autoKeywords }}">
<meta name="author" content="{{ $siteName }}">
<meta name="publisher" content="{{ $siteName }}">
<meta name="robots"
    content="{{ $seoData['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1' }}">
<link rel="canonical" href="{{ $canonical }}">

@if(!empty($settings['google_search_console']))
    @php
        $gscVal = trim($settings['google_search_console']);
        if (preg_match('/content=["\']([^"\']+)["\']/i', $gscVal, $m)) {
            $gscToken = $m[1];
        } elseif (\Illuminate\Support\Str::contains($gscVal, 'google-site-verification=')) {
            $gscToken = trim(str_replace('google-site-verification=', '', $gscVal));
        } else {
            $gscToken = trim(strip_tags($gscVal));
        }
    @endphp
    @if(!empty($gscToken))
        <meta name="google-site-verification" content="{{ $gscToken }}" />
    @endif
@endif

{{-- Open Graph --}}
<meta property="og:type" content="{{ $seoData['og_type'] ?? 'website' }}">
<meta property="og:title" content="{{ $autoTitle }}">
<meta property="og:description" content="{{ $autoDesc }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
@if(\Illuminate\Support\Str::endsWith($ogImage, ['.webp', '.WEBP']))
    <meta property="og:image:type" content="image/webp">
@elseif(\Illuminate\Support\Str::endsWith($ogImage, ['.png', '.PNG']))
    <meta property="og:image:type" content="image/png">
@elseif(\Illuminate\Support\Str::endsWith($ogImage, ['.jpg', '.jpeg', '.JPG', '.JPEG']))
    <meta property="og:image:type" content="image/jpeg">
@endif
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ $autoTitle }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:locale" content="{{ $seoData['locale_og'] ?? 'id_ID' }}">

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $autoTitle }}">
<meta name="twitter:description" content="{{ $autoDesc }}">
<meta name="twitter:image" content="{{ $ogImage }}">

{{-- Article-specific meta tags --}}
@if(!empty($seoData['article_published']))
    <meta property="article:published_time" content="{{ $seoData['article_published'] }}">
    <meta property="article:modified_time" content="{{ $seoData['article_modified'] ?? $seoData['article_published'] }}">
    <meta property="article:author" content="{{ $seoData['article_author'] ?? $siteName }}">
    <meta property="article:section" content="{{ $seoData['article_section'] ?? 'Artikel' }}">
@endif

{{-- Hreflang alternate links (if any remains, mostly default to current url now) --}}
@if(!empty($seoData['hreflangs']))
    @foreach($seoData['hreflangs'] as $hlLocale => $hlUrl)
        <link rel="alternate" hreflang="{{ $hlLocale === 'id' ? 'id' : $hlLocale }}" href="{{ $hlUrl }}">
    @endforeach
    <link rel="alternate" hreflang="x-default"
        href="{{ $seoData['hreflangs']['en'] ?? ($seoData['hreflangs']['id'] ?? $canonical) }}">
@endif

{{-- Geo (Local SEO & GEO) --}}
<meta name="geo.region" content="ID-JT">
<meta name="geo.placename" content="{{ $city }}, {{ $province }}, Indonesia">
@if(!empty($settings['contact.lat']) && !empty($settings['contact.lng']))
    <meta name="geo.position" content="{{ $settings['contact.lat'] }};{{ $settings['contact.lng'] }}">
    <meta name="ICBM" content="{{ $settings['contact.lat'] }}, {{ $settings['contact.lng'] }}">
@else
    <meta name="geo.position" content="-7.2575;112.7521">
    <meta name="ICBM" content="-7.2575, 112.7521">
@endif

{{-- JSON-LD Organization (Digital Platform, bukan LocalBusiness fisik) --}}
@php
    $formattedWa = $waNumber ? '+62' . ltrim(preg_replace('/[^0-9]/', '', $waNumber), '062') : '';

    $igSameAs = trim((string) ($settings['instagram'] ?? ''));
    $igSameAs = $igSameAs !== '' ? preg_replace('#(instagram\.com)/@+#i', '$1/', $igSameAs) : 'https://instagram.com/buyle.id';
    $ttSameAs = trim((string) ($settings['tiktok'] ?? ''));
    $ttSameAs = $ttSameAs !== '' ? $ttSameAs : 'https://tiktok.com/@buyle.id';
    $ytSameAs = trim((string) ($settings['youtube'] ?? ''));
    $fbSameAs = trim((string) ($settings['facebook'] ?? ''));
    $sameAsUrls = array_values(array_unique(array_filter([
        $igSameAs,
        $ttSameAs,
        $ytSameAs !== '' ? $ytSameAs : null,
        $fbSameAs !== '' ? $fbSameAs : null,
    ])));

    $lbSchema = [
        '@@context' => 'https://schema.org',
        '@@type' => 'Organization',
        '@@id' => $appUrl . '/#organization',
        'name' => $siteName,
        'alternateName' => [$domain, 'BuyleTIX', 'Buyle TIX'],
        'description' => $shortDesc,
        'url' => $appUrl,
        'image' => $ogImage,
        'logo' => [
            '@@type' => 'ImageObject',
            'url' => $defaultOg,
        ],
        'sameAs' => $sameAsUrls,
        'address' => [
            '@@type' => 'PostalAddress',
            'streetAddress' => $streetAddress,
            'addressLocality' => $city,
            'addressRegion' => $province,
            'postalCode' => $postal,
            'addressCountry' => 'ID',
        ],
        'contactPoint' => [
            '@@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'areaServed' => ['ID'],
            'availableLanguage' => ['Indonesian'],
        ],
    ];

    if ($formattedWa) {
        $lbSchema['telephone'] = $formattedWa;
        $lbSchema['contactPoint']['telephone'] = $formattedWa;
    }
    if ($email) {
        $lbSchema['email'] = $email;
    }

    $lbSchemaJson = str_replace('"@@', '"@', json_encode($lbSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

    // Single Canonical WebSite Schema with SearchAction (dual target: produk & tix)
    $websiteSchema = [
        '@@context' => 'https://schema.org',
        '@@type' => 'WebSite',
        '@@id' => $appUrl . '/#website',
        'url' => $appUrl,
        'name' => $siteName,
        'alternateName' => ['Buyle.id', 'BuyleTIX', 'Buyle TIX'],
        'description' => $shortDesc,
        'inLanguage' => 'id-ID',
        'potentialAction' => [
            [
                '@@type' => 'SearchAction',
                'target' => [
                    '@@type' => 'EntryPoint',
                    'urlTemplate' => $appUrl . '/tix?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
            [
                '@@type' => 'SearchAction',
                'target' => [
                    '@@type' => 'EntryPoint',
                    'urlTemplate' => $appUrl . '/produk?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ],
    ];
    $websiteSchemaJson = str_replace('"@@', '"@', json_encode($websiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
@endphp
<script type="application/ld+json">{!! $lbSchemaJson !!}</script>
<script type="application/ld+json">{!! $websiteSchemaJson !!}</script>

{{-- Additional schema (Event, Product, FAQPage, ItemList, Article, etc.) --}}
@if(!empty($schemaData))
    @php
        $decodedSchema = json_decode($schemaData, true);
        $isSequentialSchemas = is_array($decodedSchema) && array_is_list($decodedSchema);
    @endphp
    @if($isSequentialSchemas)
        @foreach($decodedSchema as $schemaItem)
            <script type="application/ld+json">{!! json_encode($schemaItem, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
        @endforeach
    @else
        <script type="application/ld+json">{!! $schemaData !!}</script>
    @endif
@endif

{{-- BreadcrumbList --}}
@if(!empty($breadcrumbData))
    @php
        $bcItems = [];
        foreach ($breadcrumbData as $idx => $crumb) {
            $bcItems[] = [
                '@type' => 'ListItem',
                'position' => $idx + 1,
                'name' => $crumb['name'] ?? '',
                'item' => preg_replace('#^https?://[^/]+#', $appUrl, $crumb['url'] ?? ''),
            ];
        }
        $bcJson = json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $bcItems,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    @endphp
    <script type="application/ld+json">{!! $bcJson !!}</script>
@endif