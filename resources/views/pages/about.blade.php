<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []">
    @php
        $hero = $blocks['hero'] ?? [];
        $story = $blocks['story'] ?? [];
        $values = $blocks['values'] ?? [];
        $expansion = $blocks['expansion'] ?? [];
        $download = $blocks['download'] ?? [];
        $storyImage = $media[$story['image_id'] ?? ''] ?? null;
        $downloadUrl = \App\Support\Link::localized($download['button_url'] ?? null);
    @endphp

    <x-page-hero
        photo="membalong-panorama.webp"
        :title="$hero['title'] ?? 'Tentang Kami'"
        :intro="$hero['intro'] ?? null"
        :eyebrow="__('site.profile_company')"
        :current="$hero['title'] ?? __('site.about')"
    />

    <section class="section">
        <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
            <x-media-image :media="$storyImage" alt="Udang hasil budidaya Terraqua" class="aspect-[4/3] w-full rounded-xl object-cover md:order-last" data-reveal />

            <div data-reveal style="--reveal-delay: 90ms">
                <p class="eyebrow">{{ __('site.since_2022') }}</p>
                <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl">{{ $story['heading'] ?? 'Tentang Terraqua' }}</h2>
                @if (filled($story['body'] ?? null))
                    <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $story['body'] }}</p>
                @endif

                <dl class="mt-8 grid grid-cols-3 gap-4 border-t border-line pt-6">
                    <div>
                        <dd class="font-display text-2xl font-bold text-brand-primary">42 ha</dd>
                        <dt class="mt-1 text-xs text-ink-muted">{{ __('site.land_area') }}</dt>
                    </div>
                    <div>
                        <dd class="font-display text-2xl font-bold text-brand-primary">65</dd>
                        <dt class="mt-1 text-xs text-ink-muted">{{ __('site.operating_ponds') }}</dt>
                    </div>
                    <div>
                        <dd class="font-display text-2xl font-bold text-brand-primary">A–F</dd>
                        <dt class="mt-1 text-xs text-ink-muted">{{ __('site.pond_blocks') }}</dt>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    @if (($values['visible'] ?? true) && ! empty($values['items']))
        <section class="border-y border-line bg-surface-mist">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('site.principles') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $values['heading'] ?? 'Nilai kami' }}</h2>
                    @if (filled($values['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $values['intro'] }}</p>
                    @endif
                </div>

                <div class="mt-12 grid gap-x-10 gap-y-8 md:grid-cols-3">
                    @foreach ($values['items'] as $item)
                        <article class="border-t border-brand-navy/20 pt-5" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            <h3 class="font-display text-xl font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($expansion['visible'] ?? false) && filled($expansion['body'] ?? null))
        <section class="section">
            <div class="container-page">
                <div class="mx-auto max-w-3xl rounded border border-line bg-white p-8 shadow-card sm:p-10" data-reveal>
                    <p class="eyebrow">{{ __('site.plan') }}</p>
                    <h2 class="mt-4 font-display text-2xl font-bold text-brand-navy sm:text-3xl">{{ $expansion['heading'] ?? 'Rencana pengembangan' }}</h2>
                    <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $expansion['body'] }}</p>
                    @if (filled($expansion['note'] ?? null))
                        <p class="mt-6 rounded-md border border-focus/30 bg-focus/10 p-4 text-sm text-ink">{{ $expansion['note'] }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (($download['visible'] ?? false) && $downloadUrl && filled($download['button_label'] ?? null))
        <section class="border-t border-line bg-surface-mist">
            <div class="container-page py-16 text-center sm:py-20">
                <p class="eyebrow justify-center">{{ __('site.documents') }}</p>
                <h2 class="mt-4 font-display text-2xl font-bold text-brand-navy sm:text-3xl">{{ $download['heading'] ?? __('site.profile_company') }}</h2>
                @if (filled($download['body'] ?? null))
                    <p class="mx-auto mt-3 max-w-xl text-base leading-relaxed text-ink-muted">{{ $download['body'] }}</p>
                @endif
                <a href="{{ $downloadUrl }}" class="btn-primary mt-7" rel="noopener">
                    {{ $download['button_label'] }}
                </a>
            </div>
        </section>
    @endif

    <x-cta-banner
        :heading="__('site.cta_work_together')"
        :body="__('site.cta_work_body')"
        :label="__('site.contact_us')"
        :url="route('contact')"
    />
</x-layouts.app>
