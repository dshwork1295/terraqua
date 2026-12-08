<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []">
    @php
        $hero = $blocks['hero'] ?? [];
        $water = $blocks['water'] ?? [];
        $quality = $blocks['quality'] ?? [];
        $waterImage = $media[$water['image_id'] ?? ''] ?? null;
    @endphp

    <x-page-hero
        parent="business"
        photo="udang-closeup.webp"
        :title="$hero['title'] ?? 'Teknologi & Kualitas'"
        :intro="$hero['intro'] ?? null"
        :eyebrow="__('site.technology_eyebrow')"
        :current="$hero['title'] ?? __('site.technology')"
    />

    @if (($water['visible'] ?? true) && filled($water['body'] ?? null))
        <section class="section">
            <div class="container-page grid items-start gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
                <div data-reveal>
                    <p class="eyebrow">{{ __('site.water_flow') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl">{{ $water['heading'] ?? 'Pengelolaan air' }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $water['body'] }}</p>

                    @if (! empty($water['items']))
                        <ol class="relative mt-10 space-y-3 border-l border-brand-teal/30 pl-6">
                            @foreach ($water['items'] as $item)
                                <li class="relative rounded border border-line bg-white p-5">
                                    <span class="absolute -left-[1.85rem] top-6 block size-2.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
                                    <h3 class="font-display text-base font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                                    <p class="mt-1 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </div>

                <figure class="lg:sticky lg:top-28" data-reveal style="--reveal-delay: 90ms">
                    <x-media-image :media="$waterImage" alt="Reservoir dan aerator tambak" class="aspect-[4/3] w-full rounded object-cover" />
                    <figcaption class="mt-3 text-xs text-ink-muted">Reservoir menampung dan menyaring air laut sebelum dialirkan ke kolam.</figcaption>
                </figure>
            </div>
        </section>
    @endif

    @if (($quality['visible'] ?? true) && ! empty($quality['items']))
        <section class="bg-brand-navy text-white">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="max-w-2xl" data-reveal>
                    <p class="eyebrow eyebrow-light">{{ __('site.quality') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-white sm:text-4xl">{{ $quality['heading'] ?? 'Mutu dan biosekuriti' }}</h2>
                    @if (filled($quality['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-white/70">{{ $quality['intro'] }}</p>
                    @endif
                </div>

                <div class="mt-12 grid gap-x-10 gap-y-8 md:grid-cols-3">
                    @foreach ($quality['items'] as $item)
                        <article class="border-t border-white/20 pt-5" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            <h3 class="font-display text-lg font-semibold text-white">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-white/65">{{ $item['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        :heading="__('site.cta_quality')"
        :body="__('site.cta_quality_body')"
        :label="__('site.contact_us')"
        :url="route('contact')"
    />
</x-layouts.app>
