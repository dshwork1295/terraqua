<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
    @php
        $hero = $blocks['hero'] ?? [];
        $facts = $blocks['facts'] ?? [];
        $who = $blocks['who_we_are'] ?? [];
        $business = $blocks['business'] ?? [];
        $sustainability = $blocks['sustainability'] ?? [];
        $galleryTeaser = $blocks['gallery_teaser'] ?? [];
        $cta = $blocks['cta'] ?? [];

        $heroImage = $media[$hero['image_id'] ?? ''] ?? null;
        $whoImage = $media[$who['image_id'] ?? ''] ?? null;
        $sustainabilityImage = $media[$sustainability['image_id'] ?? ''] ?? null;

        $primaryUrl = \App\Support\Link::url($hero['primary_cta_url'] ?? null);
        $secondaryUrl = \App\Support\Link::url($hero['secondary_cta_url'] ?? null);
        $whoUrl = \App\Support\Link::url($who['cta_url'] ?? null);
        $sustainabilityUrl = \App\Support\Link::url($sustainability['cta_url'] ?? null);
        $ctaUrl = \App\Support\Link::url($cta['button_url'] ?? null);
    @endphp

    <section class="relative overflow-hidden bg-brand-navy text-white">
        <div class="pattern-grid absolute inset-0 opacity-60 mask-fade-b" aria-hidden="true"></div>
        <div class="glow-teal absolute -right-32 -top-40 size-[34rem] rounded-full" aria-hidden="true"></div>
        <div class="glow-primary absolute -bottom-56 -left-32 size-[36rem] rounded-full" aria-hidden="true"></div>

        <div class="container-page relative grid gap-14 pb-24 pt-16 sm:pb-28 sm:pt-20 lg:grid-cols-[1.05fr_0.95fr] lg:items-center lg:gap-16 lg:pb-32 lg:pt-24">
            <div class="max-w-2xl">
                <p class="eyebrow eyebrow-light hero-in">PT Terraqua Alam Nusantara</p>

                <h1 class="hero-in hero-in-1 mt-6 font-display text-[2.6rem] font-bold leading-[1.02] tracking-[-0.03em] text-white sm:text-6xl lg:text-[3.5rem] xl:text-[4.25rem]">
                    {{ $hero['title'] ?? 'Budidaya udang di Membalong, Belitung' }}
                </h1>

                @if (filled($hero['summary'] ?? null))
                    <p class="hero-in hero-in-2 mt-6 max-w-xl text-base leading-relaxed text-white/70 sm:text-lg">{{ $hero['summary'] }}</p>
                @endif

                <div class="hero-in hero-in-3 mt-9 flex flex-wrap items-center gap-3">
                    @if ($primaryUrl && filled($hero['primary_cta_label'] ?? null))
                        <a href="{{ $primaryUrl }}" class="btn-primary bg-white text-brand-navy shadow-none hover:bg-brand-cyan">
                            {{ $hero['primary_cta_label'] }}
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                            </svg>
                        </a>
                    @endif
                    @if ($secondaryUrl && filled($hero['secondary_cta_label'] ?? null))
                        <a href="{{ $secondaryUrl }}" class="btn-ghost-light">{{ $hero['secondary_cta_label'] }}</a>
                    @endif
                </div>

                <div class="hero-in hero-in-4 mt-10 flex flex-wrap items-center gap-x-8 gap-y-3 border-t border-white/10 pt-6 text-[11px] uppercase tracking-[0.18em] text-white/50">
                    <span>Berdiri <strong class="font-semibold text-white">2022</strong></span>
                    <span class="size-1 rounded-full bg-white/25" aria-hidden="true"></span>
                    <span>42 ha</span>
                    <span class="size-1 rounded-full bg-white/25" aria-hidden="true"></span>
                    <span>Pulau Belitung</span>
                </div>
            </div>

            <div class="hero-in hero-in-2 relative w-full lg:max-w-[34rem] lg:justify-self-end">
                <div class="absolute -inset-3 rotate-2 rounded-[2rem] border border-white/15" aria-hidden="true"></div>
                <div class="absolute -inset-3 -rotate-1 rounded-[2rem] border border-brand-cyan/20" aria-hidden="true"></div>

                <x-media-image
                    :media="$heroImage"
                    alt="Tambak udang Terraqua di Membalong"
                    class="relative aspect-[4/3] w-full rounded-[1.5rem] object-cover shadow-[0_40px_90px_-40px_rgba(0,0,0,0.6)]"
                    eager
                />

                <div class="absolute -top-5 left-5 rounded-xl border border-white/15 bg-brand-navy/90 px-5 py-4 shadow-xl backdrop-blur">
                    <p class="text-[10px] uppercase tracking-[0.2em] text-white/50">Lokasi tambak</p>
                    <p class="mt-1 font-display text-base font-semibold text-white">Membalong, Belitung</p>
                </div>
            </div>
        </div>
    </section>

    @if (($facts['visible'] ?? true) && ! empty($facts['items']))
        <section class="relative z-10 -mt-12">
            <div class="container-page">
                <div class="rounded-2xl border border-line bg-white p-6 shadow-soft sm:p-8">
                    <h2 class="sr-only">{{ $facts['heading'] ?? 'Sekilas Terraqua' }}</h2>
                    <dl class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($facts['items'] as $fact)
                            <div @class(['lg:border-l lg:border-line lg:pl-6' => ! $loop->first])>
                                <dd class="font-display text-3xl font-bold tracking-tight text-brand-primary sm:text-4xl">{{ $fact['value'] ?? '' }}</dd>
                                <dt class="mt-1 text-sm text-ink-muted">{{ $fact['label'] ?? '' }}</dt>
                            </div>
                        @endforeach
                    </dl>
                    @if (filled($facts['note'] ?? null))
                        <p class="mt-6 border-t border-line pt-4 text-xs text-ink-muted">{{ $facts['note'] }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (($who['visible'] ?? true) && filled($who['heading'] ?? null))
        <section class="section">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
                <div class="reveal relative order-2 lg:order-1">
                    <div class="absolute -inset-4 rounded-[2rem] bg-surface-mist" aria-hidden="true"></div>
                    <x-media-image :media="$whoImage" alt="Kegiatan budidaya Terraqua" class="relative aspect-[4/3] w-full rounded-2xl object-cover" />
                    <div class="absolute -right-4 -top-4 hidden size-24 rounded-full border border-brand-teal/20 bg-brand-teal/5 sm:block" aria-hidden="true"></div>
                </div>

                <div class="order-1 lg:order-2">
                    <p class="eyebrow">Tentang Terraqua</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl lg:text-[2.75rem]">{{ $who['heading'] }}</h2>
                    @if (filled($who['body'] ?? null))
                        <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $who['body'] }}</p>
                    @endif
                    @if ($whoUrl && filled($who['cta_label'] ?? null))
                        <a href="{{ $whoUrl }}" class="link-arrow mt-7">
                            {{ $who['cta_label'] }}
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (($business['visible'] ?? true) && filled($business['heading'] ?? null))
        <section class="relative overflow-hidden border-y border-line bg-surface-mist">
            <div class="pattern-grid-dark absolute inset-0 opacity-50" aria-hidden="true"></div>
            <div class="container-page relative py-16 sm:py-20 lg:py-24">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <x-section-heading :eyebrow="'Cara kami bekerja'" :title="$business['heading']" :intro="$business['intro'] ?? null" />
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    @foreach ($business['items'] ?? [] as $item)
                        @php($itemUrl = \App\Support\Link::url($item['url'] ?? null))
                        <article @class([
                            'group relative flex h-full flex-col overflow-hidden rounded-2xl border border-line bg-white p-7 shadow-[0_1px_2px_rgba(16,31,72,0.04)] transition duration-300 hover:-translate-y-1.5 hover:border-brand-teal/30 hover:shadow-[0_30px_60px_-40px_rgba(16,31,72,0.5)]',
                            'md:mt-8' => $loop->index === 1,
                        ])>
                            <div class="flex items-center justify-between">
                                <span class="font-display text-xs font-semibold tracking-[0.2em] text-brand-teal">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="flex size-10 items-center justify-center rounded-full border border-line bg-surface-mist text-brand-navy transition-colors duration-300 group-hover:border-brand-teal/30 group-hover:bg-brand-teal/10 group-hover:text-brand-teal">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                                    </svg>
                                </span>
                            </div>
                            <h3 class="mt-8 font-display text-xl font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                            @if ($itemUrl)
                                <a href="{{ $itemUrl }}" class="link-arrow mt-7">
                                    Selengkapnya
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                                    </svg>
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($sustainability['visible'] ?? true) && filled($sustainability['heading'] ?? null))
        <section class="relative overflow-hidden bg-brand-navy text-white">
            <div class="pattern-grid absolute inset-0 opacity-40" aria-hidden="true"></div>
            <div class="glow-teal absolute -left-24 top-1/2 size-[26rem] -translate-y-1/2 rounded-full" aria-hidden="true"></div>

            <div class="container-page relative grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-2 lg:gap-20 lg:py-24">
                <div>
                    <p class="eyebrow eyebrow-light">Keberlanjutan</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-white sm:text-4xl lg:text-[2.75rem]">{{ $sustainability['heading'] }}</h2>
                    @if (filled($sustainability['body'] ?? null))
                        <p class="mt-5 text-base leading-relaxed text-white/70 sm:text-lg">{{ $sustainability['body'] }}</p>
                    @endif
                    @if ($sustainabilityUrl && filled($sustainability['cta_label'] ?? null))
                        <a href="{{ $sustainabilityUrl }}" class="mt-8 inline-flex items-center gap-2 rounded-full border border-white/20 px-5 py-3 text-sm font-semibold text-white transition duration-300 hover:border-brand-cyan/60 hover:bg-white/5 hover:text-brand-cyan">
                            {{ $sustainability['cta_label'] }}
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                            </svg>
                        </a>
                    @endif
                </div>

                <div class="relative">
                    <div class="absolute -inset-3 rounded-[2rem] border border-white/10" aria-hidden="true"></div>
                    <x-media-image :media="$sustainabilityImage" alt="Pengelolaan air tambak" class="relative aspect-[4/3] w-full rounded-2xl object-cover" />
                </div>
            </div>
        </section>
    @endif

    @if (($galleryTeaser['visible'] ?? true) && $galleryItems->isNotEmpty())
        <section class="section">
            <div class="container-page">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <x-section-heading eyebrow="Dokumentasi" :title="$galleryTeaser['heading'] ?? 'Galeri'" :intro="$galleryTeaser['body'] ?? null" />
                    <a href="{{ route('gallery') }}" class="link-arrow">
                        Lihat semua
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                        </svg>
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($galleryItems as $item)
                        <a href="{{ route('gallery') }}" class="group relative overflow-hidden rounded-2xl">
                            <x-media-image
                                :media="$item->media"
                                :alt="$item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua')"
                                class="aspect-square w-full object-cover transition duration-500 group-hover:scale-105"
                            />
                            <span class="absolute inset-0 bg-gradient-to-t from-brand-navy/70 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100" aria-hidden="true"></span>
                            @if (filled($item->caption))
                                <span class="absolute inset-x-4 bottom-4 translate-y-2 text-xs font-medium text-white opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100">{{ $item->caption }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        :heading="$cta['heading'] ?? null"
        :body="$cta['body'] ?? null"
        :label="$cta['button_label'] ?? null"
        :url="$ctaUrl"
    />
</x-layouts.app>
