@props(['settings', 'translation' => null, 'title' => null, 'preview' => false, 'alternates' => [], 'metaTitle' => null, 'metaDescription' => null, 'preloadOgImage' => true])

@php
    $metaTitle = $metaTitle ?? $title ?? $translation?->meta_title
        ?? (isset($translation) ? $translation->title.' — '.$settings->site_name : $settings->site_name);
    $metaDescription = $metaDescription ?? $translation?->meta_description
        ?? $settings->seoDefault('meta_description')
        ?? 'PT Terraqua Alam Nusantara — budidaya udang di Membalong, Pulau Belitung.';
    $canonical = match (request()->route()?->getName()) {
        'operations' => route('business.operations'),
        'technology' => route('business.technology'),
        default => url()->current(),
    };
    $ogImage = $translation?->ogMedia?->url();
    $address = $settings->contact('address');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#092451">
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
    @if ($preview ?? false)
        <meta name="robots" content="noindex, nofollow">
    @endif

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $settings->site_name }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ $canonical }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fonts

    <script type="application/ld+json" @if (isset($cspNonce)) nonce="{{ $cspNonce }}" @endif>
        {!! json_encode(array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $settings->site_name,
            'url' => url('/'),
            'description' => $metaDescription,
            'address' => $address ? [
                '@type' => 'PostalAddress',
                'streetAddress' => $address,
                'addressCountry' => 'ID',
            ] : null,
        ]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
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
