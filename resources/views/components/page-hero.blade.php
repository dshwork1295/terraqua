@props(['title', 'intro' => null, 'eyebrow' => null, 'current' => null, 'photo' => null, 'alt' => null, 'parent' => null])

<section class="{{ $photo ? 'photo-banner' : 'inner-masthead border-b border-line' }}">
    @if ($photo)
        <img src="{{ asset('images/terraqua/'.$photo) }}" class="banner-photo" alt="{{ $alt ?? $title }}" fetchpriority="high" decoding="async">
        <div class="banner-ribbon" aria-hidden="true"></div>
    @endif

    <div class="container-page relative py-10 sm:py-14 lg:py-16">
        @if ($eyebrow && ($photo || $eyebrow !== $title))
            <p class="profile-label {{ $photo ? 'profile-label-light' : '' }} hero-in">{{ $eyebrow }}</p>
        @endif
        <h1 class="masthead-title hero-in hero-in-1 mt-3 max-w-[24ch] {{ $photo ? 'text-white' : '' }}">{{ $title }}</h1>
        @if ($intro)
            <p class="hero-in hero-in-2 mt-4 max-w-[55ch] text-base leading-relaxed {{ $photo ? 'text-white/95' : 'text-ink-muted' }}">{{ $intro }}</p>
        @endif

        @if ($current)
            <nav aria-label="{{ app()->getLocale() === 'en' ? 'Breadcrumb' : 'Jejak navigasi' }}" class="hero-in hero-in-3 mt-6">
                <ol class="flex flex-wrap items-center gap-2 text-xs font-medium {{ $photo ? 'text-white' : 'text-ink-muted' }}">
                    <li><a href="{{ route('home') }}" class="underline-offset-4 hover:underline">{{ __('site.home') }}</a></li>
                    <li aria-hidden="true">›</li>
                    @if ($parent === 'business')
                        <li><a href="{{ route('business') }}" class="underline-offset-4 hover:underline">{{ __('profile.business') }}</a></li>
                        <li aria-hidden="true">›</li>
                    @endif
                    <li aria-current="page">{{ $current }}</li>
                </ol>
            </nav>
        @endif
    </div>
</section>
