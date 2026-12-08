<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []">
    @php
        $hero = $blocks['hero'] ?? [];
        $ipal = $blocks['ipal'] ?? [];
        $principles = $blocks['principles'] ?? [];
        $ipalImage = $media[$ipal['image_id'] ?? ''] ?? null;
    @endphp

    <x-page-hero
        photo="kolam-hijau.webp"
        :title="$hero['title'] ?? __('site.sustainability')"
        :intro="$hero['intro'] ?? null"
        :eyebrow="__('site.environment')"
        :current="$hero['title'] ?? __('site.sustainability')"
    />

    @if (($ipal['visible'] ?? true) && filled($ipal['body'] ?? null))
        <section class="section">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
                <x-media-image :media="$ipalImage" alt="Kolam budidaya Terraqua dari udara" class="aspect-[16/9] w-full rounded-xl object-cover md:order-last" data-reveal />

                <div data-reveal style="--reveal-delay: 90ms">
                    <p class="eyebrow">{{ __('site.water_management') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl">{{ $ipal['heading'] ?? 'Pengelolaan air limbah' }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $ipal['body'] }}</p>

                    <ul class="mt-8 space-y-3 text-sm text-ink-muted">
                        <li class="flex gap-3">
                            <span class="mt-1.5 block size-1.5 shrink-0 rounded-full bg-brand-teal" aria-hidden="true"></span>
                            Air laut ditampung dan disaring melalui reservoir terpusat.
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1.5 block size-1.5 shrink-0 rounded-full bg-brand-teal" aria-hidden="true"></span>
                            Air limbah diolah melalui instalasi pengolahan air limbah (IPAL).
                        </li>
                        <li class="flex gap-3">
                            <span class="mt-1.5 block size-1.5 shrink-0 rounded-full bg-brand-teal" aria-hidden="true"></span>
                            Kualitas air dipantau selama siklus budidaya.
                        </li>
                    </ul>
                </div>
            </div>
        </section>
    @endif

    @if (($principles['visible'] ?? true) && ! empty($principles['items']))
        <section class="border-t border-line bg-surface-mist">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('site.principles') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $principles['heading'] ?? 'Prinsip operasional' }}</h2>
                    @if (filled($principles['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $principles['intro'] }}</p>
                    @endif
                </div>

                <div class="mt-12 grid gap-x-10 gap-y-8 md:grid-cols-3">
                    @foreach ($principles['items'] as $item)
                        <article class="border-t border-brand-navy/20 pt-5" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            <h3 class="font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        :heading="__('site.cta_environment')"
        :body="__('site.cta_environment_body')"
        :label="__('site.contact_us')"
        :url="route('contact')"
    />
</x-layouts.app>
