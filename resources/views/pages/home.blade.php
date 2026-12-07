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

    <section class="border-b border-line bg-surface-white">
        <div class="container-page grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-12 lg:gap-16 lg:py-24">
            <div class="lg:col-span-5">
                <p class="eyebrow">PT Terraqua Alam Nusantara</p>

                <h1 class="hero-in hero-in-1 mt-5 font-display text-4xl font-bold leading-[1.05] tracking-tight text-brand-navy sm:text-5xl lg:text-[3.4rem]">
                    {{ $hero['title'] ?? 'Budidaya udang di Membalong, Belitung' }}
                </h1>

                @if (filled($hero['summary'] ?? null))
                    <p class="hero-in hero-in-2 mt-6 max-w-xl text-base leading-relaxed text-ink-muted sm:text-lg">{{ $hero['summary'] }}</p>
                @endif

                <div class="hero-in hero-in-3 mt-8 flex flex-wrap items-center gap-3">
                    @if ($primaryUrl && filled($hero['primary_cta_label'] ?? null))
                        <a href="{{ $primaryUrl }}" class="btn-primary">
                            {{ $hero['primary_cta_label'] }}
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                            </svg>
                        </a>
                    @endif
                    @if ($secondaryUrl && filled($hero['secondary_cta_label'] ?? null))
                        <a href="{{ $secondaryUrl }}" class="btn-secondary">{{ $hero['secondary_cta_label'] }}</a>
                    @endif
                </div>

                <div class="hero-in hero-in-4 mt-10 border-t border-line pt-5 text-xs text-ink-muted">
                    Berdiri 2022 · 42 hektare · Membalong, Pulau Belitung
                </div>
            </div>

            <figure class="hero-in hero-in-2 lg:col-span-7">
                <x-media-image
                    :media="$heroImage"
                    alt="Denah tambak Terraqua di Membalong, Pulau Belitung"
                    class="aspect-[3/2] w-full rounded-lg object-cover"
                    eager
                />
                <figcaption class="mt-3 flex items-center justify-between gap-4 text-xs text-ink-muted">
                    <span>Denah blok tambak di Membalong, Pulau Belitung.</span>
                    <span class="whitespace-nowrap">Company profile 2026</span>
                </figcaption>
            </figure>
        </div>
    </section>

    @if (($facts['visible'] ?? true) && ! empty($facts['items']))
        <section class="border-b border-line bg-surface-white">
            <div class="container-page py-10">
                <h2 class="sr-only">{{ $facts['heading'] ?? 'Sekilas Terraqua' }}</h2>
                <dl class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($facts['items'] as $fact)
                        <div @class(['lg:border-l lg:border-line lg:pl-8' => ! $loop->first])>
                            <dd class="font-display text-3xl font-bold tracking-tight text-brand-navy">{{ $fact['value'] ?? '' }}</dd>
                            <dt class="mt-1 text-sm text-ink-muted">{{ $fact['label'] ?? '' }}</dt>
                        </div>
                    @endforeach
                </dl>
                @if (filled($facts['note'] ?? null))
                    <p class="mt-6 text-xs text-ink-muted">{{ $facts['note'] }}</p>
                @endif
            </div>
        </section>
    @endif

    @if (($who['visible'] ?? true) && filled($who['heading'] ?? null))
        <section class="section">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
                <x-media-image :media="$whoImage" alt="Udang hasil budidaya Terraqua" class="aspect-[16/9] w-full rounded-lg object-cover" />

                <div>
                    <p class="eyebrow">Tentang Terraqua</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl">{{ $who['heading'] }}</h2>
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
        <section class="border-y border-line bg-surface-mist">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="max-w-2xl">
                    <p class="eyebrow">Cara kami bekerja</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl">{{ $business['heading'] }}</h2>
                    @if (filled($business['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $business['intro'] }}</p>
                    @endif
                </div>

                <div class="mt-12 grid gap-x-10 gap-y-10 md:grid-cols-3">
                    @foreach ($business['items'] ?? [] as $item)
                        @php($itemUrl = \App\Support\Link::url($item['url'] ?? null))
                        <article class="border-t border-brand-navy/20 pt-5">
                            <h3 class="font-display text-xl font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                            @if ($itemUrl)
                                <a href="{{ $itemUrl }}" class="link-arrow mt-5">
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
        <section class="section">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
                <div>
                    <p class="eyebrow">Keberlanjutan</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl">{{ $sustainability['heading'] }}</h2>
                    @if (filled($sustainability['body'] ?? null))
                        <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $sustainability['body'] }}</p>
                    @endif
                    @if ($sustainabilityUrl && filled($sustainability['cta_label'] ?? null))
                        <a href="{{ $sustainabilityUrl }}" class="link-arrow mt-7">
                            {{ $sustainability['cta_label'] }}
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                            </svg>
                        </a>
                    @endif
                </div>

                <x-media-image :media="$sustainabilityImage" alt="Kolam budidaya Terraqua dari udara" class="aspect-[16/9] w-full rounded-lg object-cover" />
            </div>
        </section>
    @endif

    @if (($galleryTeaser['visible'] ?? true) && $galleryItems->isNotEmpty())
        <section class="border-t border-line bg-surface-mist">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl">
                        <p class="eyebrow">Dokumentasi</p>
                        <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $galleryTeaser['heading'] ?? 'Galeri' }}</h2>
                        @if (filled($galleryTeaser['body'] ?? null))
                            <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $galleryTeaser['body'] }}</p>
                        @endif
                    </div>
                    <a href="{{ route('gallery') }}" class="link-arrow">
                        Lihat semua
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                        </svg>
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($galleryItems as $item)
                        <a href="{{ route('gallery') }}" class="group block">
                            <x-media-image
                                :media="$item->media"
                                :alt="$item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua')"
                                class="aspect-square w-full rounded-lg object-cover transition duration-300 group-hover:opacity-90"
                            />
                            @if (filled($item->caption))
                                <p class="mt-2 text-xs text-ink-muted">{{ $item->caption }}</p>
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
