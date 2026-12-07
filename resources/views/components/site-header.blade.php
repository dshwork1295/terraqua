@props(['settings'])

@php
    $navigation = [
        ['route' => 'home', 'label' => 'Beranda'],
        ['route' => 'about', 'label' => 'Tentang Kami'],
        ['route' => 'operations', 'label' => 'Operasional'],
        ['route' => 'technology', 'label' => 'Teknologi & Kualitas'],
        ['route' => 'sustainability', 'label' => 'Keberlanjutan'],
        ['route' => 'gallery', 'label' => 'Galeri'],
        ['route' => 'contact', 'label' => 'Kontak'],
    ];
    $logo = $settings->logo;
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-surface-white/95 backdrop-blur">
    <div class="mx-auto flex h-16 max-w-[80rem] items-center justify-between gap-6 px-5 sm:px-8 lg:px-12">
        <a href="{{ route('home') }}" class="flex items-center gap-2" aria-label="{{ $settings->site_name }} — beranda">
            @if ($logo?->url())
                <img src="{{ $logo->url() }}" alt="{{ $logo->alt ?: $settings->site_name }}" class="h-8 w-auto" width="{{ $logo->width ?? 160 }}" height="{{ $logo->height ?? 32 }}">
            @else
                <span class="font-display text-xl font-bold tracking-[0.18em] text-brand-primary">TERRAQUA</span>
            @endif
        </a>

        <nav class="hidden items-center gap-6 lg:flex" aria-label="Navigasi utama">
            @foreach ($navigation as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'text-sm font-medium transition-colors hover:text-brand-primary',
                        'text-brand-primary' => request()->routeIs($item['route']),
                        'text-ink-muted' => ! request()->routeIs($item['route']),
                    ])
                    @if (request()->routeIs($item['route'])) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden lg:block">
            <a href="{{ route('contact') }}" class="btn-primary">Hubungi Kami</a>
        </div>

        <button
            type="button"
            class="inline-flex size-11 items-center justify-center rounded-md border border-line text-brand-navy lg:hidden"
            aria-controls="mobile-menu"
            aria-expanded="false"
            aria-label="Buka menu"
            data-menu-toggle
        >
            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>
    </div>

    <div id="mobile-menu" class="fixed inset-0 z-50 bg-brand-navy text-white lg:hidden" data-menu hidden>
        <div class="flex h-full flex-col">
            <div class="flex h-16 items-center justify-between px-5">
                <span class="font-display text-lg font-bold tracking-[0.18em]">TERRAQUA</span>
                <button
                    type="button"
                    class="inline-flex size-11 items-center justify-center rounded-md border border-white/30"
                    aria-label="Tutup menu"
                    data-menu-close
                >
                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav class="flex flex-1 flex-col gap-1 overflow-y-auto px-5 py-6" aria-label="Navigasi seluler">
                @foreach ($navigation as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="rounded-md px-3 py-3 text-lg font-medium hover:bg-white/10"
                        @if (request()->routeIs($item['route'])) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="border-t border-white/15 px-5 py-6">
                <a href="{{ route('contact') }}" class="btn-primary w-full">Hubungi Kami</a>
            </div>
        </div>
    </div>
</header>
