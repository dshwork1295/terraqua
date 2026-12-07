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

<header class="sticky top-0 z-40 border-b border-line/80 bg-white/85 backdrop-blur-xl">
    <div class="container-page flex h-[4.5rem] items-center justify-between gap-6">
        <a href="{{ route('home') }}" class="group flex items-center gap-3" aria-label="{{ $settings->site_name }} — beranda">
            @if ($logo?->url())
                <img src="{{ $logo->url() }}" alt="{{ $logo->alt ?: $settings->site_name }}" class="h-8 w-auto" width="{{ $logo->width ?? 160 }}" height="{{ $logo->height ?? 32 }}">
            @else
                <span class="font-display text-lg font-extrabold tracking-[0.22em] text-brand-navy">TERRAQUA</span>
                <span class="hidden h-px w-7 bg-brand-teal/60 transition-all duration-300 group-hover:w-10 xl:block" aria-hidden="true"></span>
                <span class="hidden text-[10px] font-semibold uppercase tracking-[0.3em] text-ink-muted xl:block">Alam Nusantara</span>
            @endif
        </a>

        <nav class="hidden items-center gap-5 xl:flex xl:gap-6" aria-label="Navigasi utama">
            @foreach ($navigation as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="nav-link whitespace-nowrap"
                    @if (request()->routeIs($item['route'])) aria-current="page" @endif
                >{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-3 xl:flex">
            <a href="{{ route('contact') }}" class="btn-primary whitespace-nowrap px-5 py-2.5">
                Hubungi Kami
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                </svg>
            </a>
        </div>

        <button
            type="button"
            class="inline-flex size-11 items-center justify-center rounded-full border border-line bg-white text-brand-navy transition-colors hover:border-brand-navy/30 hover:bg-surface-mist xl:hidden"
            aria-controls="mobile-menu"
            aria-expanded="false"
            aria-label="Buka menu"
            data-menu-toggle
        >
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>
    </div>

    <div id="mobile-menu" class="fixed inset-0 z-50 overflow-hidden bg-brand-navy text-white xl:hidden" data-menu hidden>
        <div class="pattern-grid absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="glow-teal absolute -right-24 top-10 size-80 rounded-full" aria-hidden="true"></div>
        <div class="glow-primary absolute -bottom-32 -left-24 size-96 rounded-full" aria-hidden="true"></div>

        <div class="relative flex h-full flex-col">
            <div class="container-page flex h-[4.5rem] items-center justify-between">
                <span class="font-display text-lg font-extrabold tracking-[0.22em]">TERRAQUA</span>
                <button
                    type="button"
                    class="inline-flex size-11 items-center justify-center rounded-full border border-white/25 text-white transition-colors hover:bg-white/10"
                    aria-label="Tutup menu"
                    data-menu-close
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <nav class="container-page flex flex-1 flex-col justify-center gap-1 overflow-y-auto py-8" aria-label="Navigasi seluler">
                @foreach ($navigation as $item)
                    <a
                        href="{{ route($item['route']) }}"
                        class="group flex items-center justify-between border-b border-white/10 py-4 text-2xl font-medium tracking-tight transition-colors hover:text-brand-cyan"
                        @if (request()->routeIs($item['route'])) aria-current="page" @endif
                    >
                        <span class="flex items-baseline gap-4">
                            <span class="text-[10px] font-semibold tracking-[0.2em] text-white/40">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            {{ $item['label'] }}
                        </span>
                        <svg class="size-5 text-white/30 transition-all duration-300 group-hover:translate-x-1 group-hover:text-brand-cyan" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                        </svg>
                    </a>
                @endforeach
            </nav>

            <div class="container-page border-t border-white/15 py-6">
                <p class="text-xs uppercase tracking-[0.18em] text-white/50">Membalong · Pulau Belitung</p>
                <a href="{{ route('contact') }}" class="btn-primary mt-4 w-full bg-white text-brand-navy hover:bg-brand-cyan">
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</header>
