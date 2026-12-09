<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []" :preload-og-image="false">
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
        $heroCmsUrl = $heroImage?->imageUrl();
        $heroUrl = $heroCmsUrl ?: asset('images/terraqua/hero-tambak.webp');
        $heroSrcset = $heroImage?->webpSrcset()
            ?? (! $heroCmsUrl ? asset('images/terraqua/hero-tambak-900.webp').' 900w, '.$heroUrl.' 1362w' : null);
        $hasPortraitHero = ! $heroCmsUrl || $heroImage?->storage_key === 'media/hero-tambak.jpg';
        $primaryUrl = \App\Support\Link::localized($hero['primary_cta_url'] ?? null);
        $secondaryUrl = \App\Support\Link::localized($hero['secondary_cta_url'] ?? null, '/contact');
        if (in_array($secondaryUrl, ['/id/contact', '/en/contact'], true)) {
            $secondaryUrl .= '#inquiry';
        }
        $whoUrl = \App\Support\Link::localized($who['cta_url'] ?? null);
        $sustainabilityUrl = \App\Support\Link::localized($sustainability['cta_url'] ?? null);
        $ctaUrl = \App\Support\Link::localized($cta['button_url'] ?? null, '/partnership');
        $usesDefaultPrimary = !$primaryUrl || in_array($primaryUrl, ['/id/operations', '/en/operations'], true);
    @endphp

    <section class="photo-banner photo-banner-home" aria-labelledby="home-title">
        <picture>
            @if ($hasPortraitHero)
                <source media="(width < 40rem)" srcset="{{ asset('images/terraqua/hero-tambak-portrait.webp') }}" width="520" height="588">
            @endif
            <img class="banner-photo" src="{{ $heroUrl }}" @if ($heroSrcset) srcset="{{ $heroSrcset }}" sizes="100vw" @endif alt="{{ $heroImage?->alt ?: __('site.hero_image_alt') }}" width="{{ $heroImage?->width ?? 1362 }}" height="{{ $heroImage?->height ?? 588 }}" fetchpriority="high" decoding="async">
        </picture>
        <div class="banner-ribbon" aria-hidden="true"></div>
        <div class="container-page relative py-10 sm:py-12 lg:py-16">
            <p class="profile-label profile-label-light hero-in" lang="en">{{ __('profile.tagline_first') }} {{ __('profile.tagline_second') }}</p>
            <h1 id="home-title" class="masthead-title hero-in hero-in-1 mt-4 max-w-[22ch] text-white">
                {{ filled($hero['title'] ?? null) ? $hero['title'] : __('site.location_line') }}
            </h1>
            @if (filled($hero['summary'] ?? null))
                <p class="hero-in hero-in-2 mt-4 max-w-[46ch] text-sm leading-relaxed text-white/95 sm:text-base">{{ $hero['summary'] }}</p>
            @endif
            <div class="hero-in hero-in-3 mt-5 flex flex-wrap items-center gap-3">
                <a href="{{ $usesDefaultPrimary ? route('business') : $primaryUrl }}" class="btn-primary rounded-full">
                    {{ $usesDefaultPrimary ? __('profile.explore_business') : ($hero['primary_cta_label'] ?? __('profile.explore_business')) }}
                    <span aria-hidden="true">→</span>
                </a>
                <a href="{{ $secondaryUrl }}" class="btn-ghost-light rounded-full">{{ $hero['secondary_cta_label'] ?? __('site.contact_us') }}</a>
            </div>
            <p class="hero-in hero-in-4 mt-4 flex items-center gap-2 text-xs font-semibold text-white">
                <x-profile-icon name="pin" class="size-4 shrink-0" /> {{ __('site.location_line') }}
            </p>
        </div>
    </section>

    @if (($facts['visible'] ?? true) && ! empty($facts['items']))
        <section class="border-b border-line bg-white">
            <div class="farm-facts container-page">
                <div>
                    <h2 class="text-sm font-bold">{{ $facts['heading'] ?? 'Sekilas Terraqua' }}</h2>
                    @if (filled($facts['note'] ?? null))
                        <p class="mt-1 text-xs leading-relaxed text-ink-muted">{{ $facts['note'] }}</p>
                    @endif
                </div>
                <dl>
                    @foreach ($facts['items'] as $fact)
                        <div>
                            <dt>{{ $fact['label'] ?? '' }}</dt>
                            <dd>{{ $fact['value'] ?? '' }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>
    @endif

    @if (($who['visible'] ?? true) && filled($who['heading'] ?? null))
        <section class="home-story">
            <div class="container-page grid items-center gap-8 py-10 md:grid-cols-2 lg:gap-16 lg:py-14">
                <div data-reveal>
                    <p class="profile-label">{{ __('profile.who') }}</p>
                    <h2 class="story-title mt-3">{{ $who['heading'] }}</h2>
                    @if (filled($who['body'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $who['body'] }}</p>
                    @endif
                    @if ($whoUrl && filled($who['cta_label'] ?? null))
                        <a href="{{ $whoUrl }}" class="btn-secondary mt-5 rounded-full">
                            {{ $who['cta_label'] }} <span aria-hidden="true">→</span>
                        </a>
                    @endif
                </div>
                <div class="story-image" data-reveal>
                    @if ($whoImage?->imageUrl())
                        <x-media-image :media="$whoImage" class="aspect-[16/9] w-full rounded-xl object-cover object-[50%_36%]" />
                    @else
                        <img src="{{ asset('images/terraqua/udang-closeup.webp') }}" alt="{{ __('site.shrimp_image_alt') }}" width="832" height="1264" loading="lazy" decoding="async" class="aspect-[16/9] w-full rounded-xl object-cover object-[50%_36%]">
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (($business['visible'] ?? true) && filled($business['heading'] ?? null))
        <section class="section">
            <div class="container-page">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4" data-reveal>
                    <h2 class="story-title profile-rule">{{ __('profile.business') }}</h2>
                    <a href="{{ route('business') }}" class="link-arrow">{{ __('profile.explore_business') }} <span aria-hidden="true">→</span></a>
                </div>
                <x-business-cards :items="$business['items'] ?? []" />
            </div>
        </section>
    @endif

    @if (($sustainability['visible'] ?? true) && filled($sustainability['heading'] ?? null))
        <section class="photo-banner photo-banner-band">
            <img src="{{ $sustainabilityImage?->imageUrl() ?: asset('images/terraqua/kolam-reservoir.webp') }}" class="banner-photo" alt="{{ $sustainabilityImage?->alt ?: __('site.pond_image_alt') }}" loading="lazy" decoding="async">
            <div class="container-page relative py-10 sm:py-14">
                <div class="max-w-xl" data-reveal>
                    <p class="profile-label profile-label-light">{{ __('site.sustainability') }}</p>
                    <h2 class="story-title mt-3 text-white">{{ $sustainability['heading'] }}</h2>
                    @if (filled($sustainability['body'] ?? null))
                        <p class="mt-3 text-sm leading-relaxed text-white/95 sm:text-base">{{ $sustainability['body'] }}</p>
                    @endif
                    @if ($sustainabilityUrl && filled($sustainability['cta_label'] ?? null))
                        <a href="{{ $sustainabilityUrl }}" class="btn-ghost-light mt-5 rounded-full">{{ $sustainability['cta_label'] }} <span aria-hidden="true">→</span></a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (($galleryTeaser['visible'] ?? true) && $galleryItems->isNotEmpty())
        <section class="section">
            <div class="container-page">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4" data-reveal>
                    <div>
                        <h2 class="story-title profile-rule">{{ __('profile.from_farm') }}</h2>
                        @if (filled($galleryTeaser['body'] ?? null))
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $galleryTeaser['body'] }}</p>
                        @endif
                    </div>
                    <a href="{{ route('gallery') }}" class="link-arrow">{{ __('site.view_all') }} <span aria-hidden="true">→</span></a>
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    @foreach ($galleryItems as $item)
                        <a href="{{ route('gallery') }}" class="profile-card group" data-reveal>
                            <div class="overflow-hidden">
                                <x-media-image :media="$item->media" :alt="$item->caption ? '' : ($item->media?->alt ?? __('site.gallery'))" class="aspect-[16/9] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]" />
                            </div>
                            @if (filled($item->caption))
                                <span class="block px-4 py-3 text-sm font-medium text-brand-navy">{{ $item->caption }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="border-t border-line bg-surface-white">
            <div class="container-page py-10 sm:py-12">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div class="max-w-2xl">

                        <h2 class="story-title">{{ __('site.products') }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ __('site.products_intro') }}</p>
                    </div>
                    <a href="{{ route('products.index') }}" class="link-arrow">{{ __('site.products_all') }}</a>
                </div>

                <div class="mt-9 border-t border-line">
                    @foreach ($products as $product)
                        <a href="{{ route('products.show', ['product' => $product->translation?->slug]) }}" class="group grid items-baseline gap-x-8 gap-y-2 border-b border-line py-5 transition-colors hover:text-brand-primary sm:grid-cols-[6rem_minmax(0,1fr)_minmax(0,1fr)]" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-teal">{{ $product->translation?->size_note ?: __('site.products') }}</p>
                            <h3 class="font-display text-xl font-semibold text-brand-navy group-hover:text-brand-primary">{{ $product->translation?->name }}</h3>
                            <p class="text-sm leading-relaxed text-ink-muted">{{ \Illuminate\Support\Str::limit($product->translation?->description, 120) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($latestNews->isNotEmpty())
        <section class="border-t border-line bg-white">
            <div class="container-page py-10 sm:py-12">
                <div class="flex flex-wrap items-end justify-between gap-6" data-reveal>
                    <div class="max-w-2xl">

                        <h2 class="story-title">{{ __('site.news') }}</h2>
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
                                <time datetime="{{ $item->article?->published_at?->setTimezone(config('app.display_timezone'))->toAtomString() }}">{{ $item->article?->published_at?->setTimezone(config('app.display_timezone'))->translatedFormat('d M Y') }}</time>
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

    @if ($cta['visible'] ?? true)
        <x-cta-banner
            :heading="$cta['heading'] ?? __('site.cta_work_together')"
            :body="$cta['body'] ?? null"
            :label="in_array($ctaUrl, ['/id/partnership', '/en/partnership'], true) ? __('profile.partner_action') : ($cta['button_label'] ?? __('site.contact_us'))"
            :url="$ctaUrl"
        />
    @endif
</x-layouts.app>
