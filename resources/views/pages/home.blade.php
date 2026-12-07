<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []">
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

        $primaryUrl = \App\Support\Link::localized($hero['primary_cta_url'] ?? null);
        $secondaryUrl = \App\Support\Link::localized($hero['secondary_cta_url'] ?? null);
        $whoUrl = \App\Support\Link::localized($who['cta_url'] ?? null);
        $sustainabilityUrl = \App\Support\Link::localized($sustainability['cta_url'] ?? null);
        $ctaUrl = \App\Support\Link::localized($cta['button_url'] ?? null);
    @endphp

    <section class="relative overflow-hidden bg-brand-navy text-white">
        @if ($heroImage?->imageUrl())
            <div class="absolute inset-0" aria-hidden="true">
                <img
                    src="{{ $heroImage->imageUrl() }}"
                    @if ($heroImage->webpSrcset()) srcset="{{ $heroImage->webpSrcset() }}" sizes="100vw" @endif
                    alt=""
                    width="{{ $heroImage->width ?? 1362 }}"
                    height="{{ $heroImage->height ?? 588 }}"
                    class="h-full w-full object-cover"
                    fetchpriority="high"
                >
                <div class="absolute inset-0 bg-brand-navy/65"></div>
            </div>
        @endif

        <div class="container-page relative py-20 sm:py-24 lg:py-28">
            <p class="eyebrow eyebrow-light">PT Terraqua Alam Nusantara</p>

            <h1 class="hero-in hero-in-1 mt-5 max-w-3xl font-display text-4xl font-bold leading-[1.05] tracking-tight text-white sm:text-5xl lg:text-[3.9rem]">
                {{ $hero['title'] ?? 'Budidaya udang di Membalong, Belitung' }}
            </h1>

            @if (filled($hero['summary'] ?? null))
                <p class="hero-in hero-in-2 mt-6 max-w-2xl text-base leading-relaxed text-white/80 sm:text-lg">{{ $hero['summary'] }}</p>
            @endif

            <div class="hero-in hero-in-3 mt-9 flex flex-wrap items-center gap-3">
                @if ($primaryUrl && filled($hero['primary_cta_label'] ?? null))
                    <a href="{{ $primaryUrl }}" class="btn-primary bg-white text-brand-navy hover:bg-brand-cyan">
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

            <div class="hero-in hero-in-4 mt-12 flex flex-wrap items-center gap-x-8 gap-y-3 border-t border-white/20 pt-6 text-xs uppercase tracking-[0.16em] text-white/65">
                <span>{{ __('site.founded') }} <strong class="font-semibold text-white">2022</strong></span>
                <span class="size-1 rounded-full bg-white/40" aria-hidden="true"></span>
                <span>42 {{ __('site.hectares') }}</span>
                <span class="size-1 rounded-full bg-white/40" aria-hidden="true"></span>
                <span>{{ __('site.location_line') }}</span>
            </div>
        </div>
    </section>

    @if (($facts['visible'] ?? true) && ! empty($facts['items']))
        <section class="border-b border-line bg-surface-white">
            <div class="container-page py-10" data-reveal>
                <h2 class="sr-only">{{ $facts['heading'] ?? 'Sekilas Terraqua' }}</h2>
                <dl class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($facts['items'] as $fact)
                        <div @class(['lg:border-l lg:border-line lg:pl-8' => ! $loop->first])>
                            <dd class="font-display text-3xl font-bold tracking-tight text-brand-primary">{{ $fact['value'] ?? '' }}</dd>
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
            <div class="container-page grid items-center gap-12 lg:grid-cols-12 lg:gap-16">
                <div class="lg:col-span-7" data-reveal>
                    <x-media-image :media="$whoImage" alt="Udang hasil budidaya Terraqua" class="aspect-[16/10] w-full rounded object-cover" />
                </div>

                <div class="lg:col-span-5">
                    <p class="eyebrow">{{ __('site.about_terraqua') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl" data-reveal>{{ $who['heading'] }}</h2>
                    @if (filled($who['body'] ?? null))
                        <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg" data-reveal style="--reveal-delay: 80ms">{{ $who['body'] }}</p>
                    @endif
                    @if ($whoUrl && filled($who['cta_label'] ?? null))
                        <a href="{{ $whoUrl }}" class="link-arrow mt-7" data-reveal style="--reveal-delay: 140ms">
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
        <section class="bg-brand-navy text-white">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div class="max-w-2xl" data-reveal>
                        <p class="eyebrow eyebrow-light">{{ __('site.how_we_work') }}</p>
                        <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-white sm:text-4xl">{{ $business['heading'] }}</h2>
                        @if (filled($business['intro'] ?? null))
                            <p class="mt-4 text-base leading-relaxed text-white/70 sm:text-lg">{{ $business['intro'] }}</p>
                        @endif
                    </div>
                </div>

                <div class="mt-12 grid gap-x-10 gap-y-10 md:grid-cols-3">
                    @foreach ($business['items'] ?? [] as $item)
                        @php($itemUrl = \App\Support\Link::localized($item['url'] ?? null))
                        <article class="border-t border-white/20 pt-5" data-reveal style="--reveal-delay: {{ $loop->index * 90 }}ms">
                            <span class="font-display text-xs font-semibold tracking-[0.16em] text-brand-cyan">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-3 font-display text-xl font-semibold text-white">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-white/65">{{ $item['body'] ?? '' }}</p>
                            @if ($itemUrl)
                                <a href="{{ $itemUrl }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-cyan transition-colors hover:text-white">
                                    {{ __('site.read_more') }}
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
        <section class="border-b border-line bg-surface-mist">
            <div class="container-page grid items-center gap-12 py-16 sm:py-20 lg:grid-cols-2 lg:gap-20 lg:py-24">
                <div data-reveal>
                    <p class="eyebrow">{{ __('site.sustainability') }}</p>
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

                <div data-reveal style="--reveal-delay: 100ms">
                    <x-media-image :media="$sustainabilityImage" alt="Kolam budidaya Terraqua dari udara" class="aspect-[4/3] w-full rounded object-cover" />
                </div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="border-t border-line bg-surface-white">
            <div class="container-page py-16 sm:py-20">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div class="max-w-2xl">
                        <p class="eyebrow">{{ __('site.products') }}</p>
                        <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ __('site.products') }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ __('site.products_intro') }}</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="link-arrow">{{ __('site.products_all') }}</a>
                </div>

                <div class="mt-10 grid gap-5 md:grid-cols-3">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', ['product' => $product->translation?->slug]) }}" class="rounded border border-line bg-white p-6 transition-colors hover:border-brand-teal/40" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-teal">{{ $product->translation?->size_note ?: __('site.products') }}</p>
                            <h3 class="mt-2 font-display text-lg font-semibold text-brand-navy">{{ $product->translation?->name }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ \Illuminate\Support\Str::limit($product->translation?->description, 120) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($latestNews->isNotEmpty())
        <section class="border-t border-line bg-surface-mist">
            <div class="container-page py-16 sm:py-20">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div class="max-w-2xl">
                        <p class="eyebrow">{{ __('site.news') }}</p>
                        <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ __('site.news') }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ __('site.news_intro') }}</p>
                    </div>
                    <a href="{{ route('news.index') }}" class="link-arrow">{{ __('site.news_all') }}</a>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($latestNews as $item)
                        <article data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <a href="{{ route('news.show', ['article' => $item->slug]) }}" class="block overflow-hidden rounded">
                                <x-media-image :media="$item->article?->cover" :alt="$item->title" class="aspect-[16/10] w-full object-cover" />
                            </a>
                            <div class="mt-3 flex items-center gap-3 text-xs text-ink-muted">
                                @if ($item->article?->category)
                                    <span class="font-semibold text-brand-teal">{{ $item->article->category->nameFor(app()->getLocale()) }}</span>
                                @endif
                                <time datetime="{{ $item->article?->published_at?->toAtomString() }}">{{ $item->article?->published_at?->translatedFormat('d M Y') }}</time>
                            </div>
                            <h3 class="mt-1 font-display text-lg font-semibold leading-snug text-brand-navy">
                                <a href="{{ route('news.show', ['article' => $item->slug]) }}" class="transition-colors hover:text-brand-primary">{{ $item->title }}</a>
                            </h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($galleryTeaser['visible'] ?? true) && $galleryItems->isNotEmpty())
        <section class="section">
            <div class="container-page">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div class="max-w-2xl">
                        <p class="eyebrow">{{ __('site.documentation') }}</p>
                        <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $galleryTeaser['heading'] ?? 'Galeri' }}</h2>
                        @if (filled($galleryTeaser['body'] ?? null))
                            <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $galleryTeaser['body'] }}</p>
                        @endif
                    </div>
                    <a href="{{ route('gallery') }}" class="link-arrow">
                        {{ __('site.view_all') }}
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                        </svg>
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($galleryItems as $item)
                        <a href="{{ route('gallery') }}" class="group relative block overflow-hidden rounded" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <x-media-image
                                :media="$item->media"
                                :alt="$item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua')"
                                class="aspect-square w-full object-cover transition duration-500 group-hover:scale-[1.03]"
                            />
                            <span class="absolute inset-0 bg-brand-navy/0 transition-colors duration-300 group-hover:bg-brand-navy/35" aria-hidden="true"></span>
                            @if (filled($item->caption))
                                <span class="absolute inset-x-4 bottom-4 text-xs font-medium text-white opacity-0 transition-opacity duration-300 group-hover:opacity-100">{{ $item->caption }}</span>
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
