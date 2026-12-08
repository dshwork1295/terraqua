@props(['settings', 'translation' => null, 'title' => null, 'preview' => false, 'alternates' => [], 'metaTitle' => null, 'metaDescription' => null, 'metaRobots' => null, 'preloadOgImage' => true])

@php
    $locale = app()->getLocale();
    $siteName = $settings->site_name;
    $homeUrl = route('home', ['locale' => $locale]);

    $metaTitle = $metaTitle ?? $translation?->meta_title ?? $title
        ?? (isset($translation) ? $translation->title : $siteName);

    if (! str_contains($metaTitle, $siteName)) {
        $metaTitle .= ' — '.$siteName;
    }

    $metaDescription = $metaDescription ?? $translation?->meta_description
        ?? $settings->seoDefault('meta_description')
        ?? 'PT Terraqua Alam Nusantara — budidaya udang di Membalong, Pulau Belitung.';

    $canonical = match (request()->route()?->getName()) {
        'operations' => route('business.operations'),
        'technology' => route('business.technology'),
        default => url()->current(),
    };

    $ogImage = $translation?->ogMedia?->url() ?? asset('images/terraqua/og-default.jpg');
    $ogImageAlt = $translation?->ogMedia?->alt ?: ($translation?->title ?? $metaTitle);
    $ogImageWidth = $translation?->ogMedia?->width ?? 1200;
    $ogImageHeight = $translation?->ogMedia?->height ?? 630;
    $ogType = request()->routeIs('news.show') ? 'article' : (request()->routeIs('products.show') ? 'product' : 'website');
    $ogLocale = $locale === 'en' ? 'en_US' : 'id_ID';
    $alternateOgLocale = $locale === 'en' ? 'id_ID' : 'en_US';

    $address = $settings->contact('address');
    $contactEmail = $settings->contact('email');
    $socialLinks = array_values(array_filter((array) ($settings->social_links ?? [])));

    $organizationId = url('/').'/#organization';
    $websiteId = url('/').'/#website';

    $webPageType = match (true) {
        request()->routeIs('about') => 'AboutPage',
        request()->routeIs('contact') => 'ContactPage',
        request()->routeIs('products.show', 'news.show') => 'ItemPage',
        request()->routeIs('products.index', 'business.vannamei', 'news.index', 'gallery') => 'CollectionPage',
        default => 'WebPage',
    };

    $breadcrumbs = [];

    if (! request()->routeIs('home')) {
        $breadcrumbs = [
            ['name' => __('site.home'), 'item' => $homeUrl],
            ['name' => $translation?->title ?? $title ?? $siteName, 'item' => $canonical],
        ];
    }

    $organization = array_filter([
        '@type' => 'Organization',
        '@id' => $organizationId,
        'name' => $siteName,
        'alternateName' => 'PT Terraqua Alam Nusantara',
        'url' => url('/'),
        'logo' => [
            '@type' => 'ImageObject',
            'url' => asset('images/terraqua/favicon-512.png'),
            'width' => 512,
            'height' => 512,
        ],
        'image' => asset('images/terraqua/og-default.jpg'),
        'description' => $metaDescription,
        'foundingDate' => '2022',
        'address' => array_filter([
            '@type' => 'PostalAddress',
            'streetAddress' => $address,
            'addressLocality' => 'Membalong',
            'addressRegion' => 'Kepulauan Bangka Belitung',
            'addressCountry' => 'ID',
        ], fn ($value) => filled($value)),
        'contactPoint' => $contactEmail ? [
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'email' => $contactEmail,
            'availableLanguage' => ['id', 'en'],
        ] : null,
        'sameAs' => $socialLinks ?: null,
    ], fn ($value) => $value !== null && $value !== [] && $value !== '');

    $website = [
        '@type' => 'WebSite',
        '@id' => $websiteId,
        'url' => url('/'),
        'name' => $siteName,
        'inLanguage' => $locale,
        'publisher' => ['@id' => $organizationId],
        'potentialAction' => [
            '@type' => 'SearchAction',
            'target' => [
                '@type' => 'EntryPoint',
                'urlTemplate' => route('news.index', ['locale' => $locale]).'?q={search_term_string}',
            ],
            'query-input' => 'required name=search_term_string',
        ],
    ];

    $webPage = array_filter([
        '@type' => $webPageType,
        '@id' => $canonical.'#webpage',
        'url' => $canonical,
        'name' => $metaTitle,
        'description' => $metaDescription,
        'inLanguage' => $locale,
        'isPartOf' => ['@id' => $websiteId],
        'about' => ['@id' => $organizationId],
        'primaryImageOfPage' => [
            '@type' => 'ImageObject',
            'url' => $ogImage,
            'width' => $ogImageWidth,
            'height' => $ogImageHeight,
        ],
    ], fn ($value) => $value !== null && $value !== [] && $value !== '');

    $breadcrumbSchema = $breadcrumbs ? [
        '@type' => 'BreadcrumbList',
        'itemListElement' => collect($breadcrumbs)->map(fn (array $item, int $index): array => [
            '@type' => 'ListItem',
            'position' => $index + 1,
            'name' => $item['name'],
            'item' => $item['item'],
        ])->all(),
    ] : null;

    $schemas = array_values(array_filter([$organization, $website, $webPage, $breadcrumbSchema]));
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', $locale) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#092451">
    <meta name="author" content="PT Terraqua Alam Nusantara">
    <meta name="robots" content="{{ $preview ? 'noindex, nofollow' : ($metaRobots ?? 'index, follow') }}">
    <script @if (isset($cspNonce)) nonce="{{ $cspNonce }}" @endif>document.documentElement.classList.add('js');</script>
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <link rel="canonical" href="{{ $canonical }}">
    @foreach ($alternates as $alternateLocale => $alternateUrl)
        <link rel="alternate" hreflang="{{ $alternateLocale }}" href="{{ $alternateUrl }}">
    @endforeach
    @isset($alternates['id'])
        <link rel="alternate" hreflang="x-default" href="{{ $alternates['id'] }}">
    @endisset
    @if ($preloadOgImage && $translation?->ogMedia?->webpUrl())
        <link
            rel="preload"
            as="image"
            href="{{ $translation->ogMedia->webpUrl() }}"
            @if ($translation->ogMedia->webpSrcset()) imagesrcset="{{ $translation->ogMedia->webpSrcset() }}" imagesizes="100vw" @endif
            type="image/webp"
            fetchpriority="high"
        >
    @endif

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/terraqua/favicon-512.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/terraqua/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <meta property="og:locale" content="{{ $ogLocale }}">
    <meta property="og:locale:alternate" content="{{ $alternateOgLocale }}">
    <meta property="og:type" content="{{ $ogType }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta property="og:image:alt" content="{{ $ogImageAlt }}">
    <meta property="og:image:width" content="{{ $ogImageWidth }}">
    <meta property="og:image:height" content="{{ $ogImageHeight }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $metaTitle }}">
    <meta name="twitter:description" content="{{ $metaDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">
    <meta name="twitter:image:alt" content="{{ $ogImageAlt }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts

    <script type="application/ld+json" @if (isset($cspNonce)) nonce="{{ $cspNonce }}" @endif>
        {!! json_encode(
            ['@context' => 'https://schema.org', '@graph' => $schemas],
            JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE,
        ) !!}
    </script>
    @stack('head')
</head>
<body id="top" class="min-h-screen overflow-x-clip bg-surface-white font-sans text-ink">
    <a href="#main" class="skip-link">{{ __('site.skip') }}</a>

    <x-site-header :settings="$settings" :alternates="$alternates" />

    <main id="main">
        {{ $slot }}
    </main>

    <x-site-footer :settings="$settings" />
</body>
</html>
