@props(['heading' => null, 'body' => null, 'label' => null, 'url' => null, 'photo' => null, 'alt' => null])

@if ($heading || $body)
    <section class="profile-cta {{ $photo ? 'photo-banner photo-banner-band' : '' }} text-white">
        @if ($photo)
            <img src="{{ asset('images/terraqua/'.$photo) }}" class="banner-photo" alt="{{ $alt ?? __('site.pond_image_alt') }}" loading="lazy" decoding="async">
        @endif
        <div class="banner-ribbon" aria-hidden="true"></div>
        <div class="container-page relative flex flex-col gap-5 py-8 sm:py-10 lg:flex-row lg:items-center lg:justify-between" data-reveal>
            <div class="max-w-2xl">
                @if ($heading)
                    <h2 class="font-display text-2xl font-bold leading-[1.14] tracking-tight text-white sm:text-3xl">{{ $heading }}</h2>
                @endif
                @if ($body)
                    <p class="mt-2 text-sm leading-relaxed text-white/95 sm:text-base">{{ $body }}</p>
                @endif
            </div>
            @if ($label && $url)
                <a href="{{ $url }}" class="btn-primary self-start rounded-full bg-white text-brand-navy hover:bg-brand-cyan lg:self-auto">
                    {{ $label }}
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                    </svg>
                </a>
            @endif
        </div>
    </section>
@endif
