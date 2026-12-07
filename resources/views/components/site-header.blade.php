@props(['settings', 'alternates' => []])

@php
    $isEnglish = app()->getLocale() === 'en';

    $navigation = [
        ['route' => 'home', 'label' => $isEnglish ? 'Home' : 'Beranda'],
        ['route' => 'about', 'label' => $isEnglish ? 'About Us' : 'Tentang Kami'],
        ['route' => 'operations', 'label' => $isEnglish ? 'Operations' : 'Operasional'],
        ['route' => 'technology', 'label' => $isEnglish ? 'Technology & Quality' : 'Teknologi & Kualitas'],
        ['route' => 'sustainability', 'label' => $isEnglish ? 'Sustainability' : 'Keberlanjutan'],
        ['route' => 'gallery', 'label' => $isEnglish ? 'Gallery' : 'Galeri'],
        ['route' => 'contact', 'label' => $isEnglish ? 'Contact' : 'Kontak'],
    ];
    $logo = $settings->logo;
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-white">
    <div class="container-page flex h-[4.5rem] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-3" aria-label="{{ $settings->site_name }} — {{ $isEnglish ? 'home' : 'beranda' }}">
            @if ($logo?->url())
                <img src="{{ $logo->url() }}" alt="{{ $logo->alt ?: $settings->site_name }}" class="h-8 w-auto" width="{{ $logo->width ?? 160 }}" height="{{ $logo->height ?? 32 }}">
            @else
                <span class="font-display text-lg font-extrabold tracking-[0.22em] text-brand-navy">TERRAQUA</span>
                <span class="hidden whitespace-nowrap text-[10px] font-semibold uppercase tracking-[0.28em] text-ink-muted 2xl:block">Alam Nusantara</span>
            @endif
        </a>

        <nav class="hidden items-center gap-6 xl:flex" aria-label="{{ $isEnglish ? 'Main navigation' : 'Navigasi utama' }}">
            @foreach ($navigation as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-link whitespace-nowrap"
                    @if (request()->routeIs($item['route'])) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-4 xl:flex">
            <div class="flex items-center gap-1 text-xs font-semibold uppercase tracking-[0.08em]" aria-label="{{ $isEnglish ? 'Language' : 'Bahasa' }}">
                @foreach (config('terraqua.locales') as $locale => $label)
                    @if ($locale === app()->getLocale())
                        <span class="rounded bg-surface-mist px-2.5 py-1.5 text-brand-navy" aria-current="true">{{ $locale }}</span>
                    @else
                        <a
                            href="{{ $alternates[$locale] ?? route('home', ['locale' => $locale]) }}"
                            class="rounded px-2.5 py-1.5 text-ink-muted transition-colors hover:bg-surface-mist hover:text-brand-navy"
                            hreflang="{{ $locale }}"
                            lang="{{ $locale }}"
                            title="{{ isset($alternates[$locale]) ? ($isEnglish ? 'Read in '.$label : 'Baca dalam '.$label) : ($isEnglish ? 'This page is not available in '.$label.' yet' : 'Halaman ini belum tersedia dalam '.$label) }}"
                        >{{ $locale }}</a>
                    @endif
                @endforeach
            </div>

            <a href="{{ route('contact') }}" class="btn-primary whitespace-nowrap px-5 py-2.5">
                {{ $isEnglish ? 'Contact Us' : 'Hubungi Kami' }}
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                </svg>
            </a>
        </div>

        <button
            type="button"
            class="inline-flex size-11 items-center justify-center rounded border border-line bg-white text-brand-navy transition-colors hover:border-brand-navy/30 hover:bg-surface-mist xl:hidden"
            aria-controls="mobile-menu"
            aria-expanded="false"
            aria-label="{{ $isEnglish ? 'Open menu' : 'Buka menu' }}"
            data-menu-toggle
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>
    </div>

    <div id="mobile-menu" class="fixed inset-0 z-50 overflow-hidden bg-brand-navy text-white xl:hidden" data-menu hidden>
        <div class="flex h-full flex-col">
            <div class="container-page flex h-[4.5rem] items-center justify-between">
                <span class="font-display text-lg font-extrabold tracking-[0.22em]">TERRAQUA</span>
                <button
                    type="button"
                    class="inline-flex size-11 items-center justify-center rounded border border-white/25 text-white transition-colors hover:bg-white/10"
                    aria-label="{{ $isEnglish ? 'Close menu' : 'Tutup menu' }}"
                    data-menu-close
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav class="container-page flex flex-1 flex-col justify-center gap-1 overflow-y-auto py-8" aria-label="{{ $isEnglish ? 'Mobile navigation' : 'Navigasi seluler' }}">
                @foreach ($navigation as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="flex items-center justify-between border-b border-white/10 py-4 text-xl font-medium tracking-tight transition-colors hover:text-brand-cyan"
                        @if (request()->routeIs($item['route'])) aria-current="page" @endif
                    >
                        {{ $item['label'] }}
                        <svg class="size-5 text-white/40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                        </svg>
                    </a>
                @endforeach
            </nav>

            <div class="container-page border-t border-white/15 py-6">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-xs uppercase tracking-[0.16em] text-white/60">Membalong · {{ $isEnglish ? 'Belitung Island' : 'Pulau Belitung' }}</p>

                    <div class="flex items-center gap-1 text-xs font-semibold uppercase tracking-[0.08em]" aria-label="{{ $isEnglish ? 'Language' : 'Bahasa' }}">
                        @foreach (config('terraqua.locales') as $locale => $label)
                            @if ($locale === app()->getLocale())
                                <span class="rounded bg-white/15 px-2.5 py-1.5" aria-current="true">{{ $locale }}</span>
                            @else
                                <a href="{{ $alternates[$locale] ?? route('home', ['locale' => $locale]) }}" class="rounded px-2.5 py-1.5 text-white/70 hover:bg-white/10 hover:text-white" hreflang="{{ $locale }}" lang="{{ $locale }}">{{ $locale }}</a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <a href="{{ route('contact') }}" class="btn-primary mt-4 w-full bg-white text-brand-navy hover:bg-brand-cyan">
                    {{ $isEnglish ? 'Contact Us' : 'Hubungi Kami' }}
                </a>
            </div>
        </div>
    </div>
</header>
