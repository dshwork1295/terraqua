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
        <div class="mx-auto grid max-w-[80rem] items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-24">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-white/60">PT Terraqua Alam Nusantara</p>
                <h1 class="mt-4 font-display text-4xl font-bold leading-[1.08] text-white sm:text-5xl lg:text-6xl">
                    {{ $hero['title'] ?? 'Budidaya udang di Membalong, Belitung' }}
                </h1>
                @if (filled($hero['summary'] ?? null))
                    <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/80">{{ $hero['summary'] }}</p>
                @endif

                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($primaryUrl && filled($hero['primary_cta_label'] ?? null))
                        <a href="{{ $primaryUrl }}" class="btn-primary">{{ $hero['primary_cta_label'] }}</a>
                    @endif
                    @if ($secondaryUrl && filled($hero['secondary_cta_label'] ?? null))
                        <a href="{{ $secondaryUrl }}" class="btn-ghost-light">{{ $hero['secondary_cta_label'] }}</a>
                    @endif
                </div>
            </div>

            <x-media-image
                :media="$heroImage"
                alt="Tambak udang Terraqua di Membalong"
                class="aspect-[4/3] w-full rounded-lg object-cover"
                eager
            />
        </div>
    </section>

    @if (($facts['visible'] ?? true) && filled($facts['heading'] ?? null))
        <section class="border-b border-line bg-surface-white">
            <div class="mx-auto max-w-[80rem] px-5 py-12 sm:px-8 lg:px-12">
                <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($facts['items'] ?? [] as $fact)
                        <div>
                            <p class="font-display text-3xl font-bold text-brand-primary">{{ $fact['value'] ?? '' }}</p>
                            <p class="mt-1 text-sm text-ink-muted">{{ $fact['label'] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
                @if (filled($facts['note'] ?? null))
                    <p class="mt-6 text-xs text-ink-muted">{{ $facts['note'] }}</p>
                @endif
            </div>
        </section>
    @endif

    @if (($who['visible'] ?? true) && filled($who['heading'] ?? null))
        <section class="bg-surface-white">
            <div class="mx-auto grid max-w-[80rem] items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-20">
                <x-media-image :media="$whoImage" alt="Kegiatan budidaya Terraqua" class="aspect-[4/3] w-full rounded-lg object-cover" />

                <div>
                    <h2 class="font-display text-3xl font-bold leading-tight text-brand-navy sm:text-4xl">{{ $who['heading'] }}</h2>
                    @if (filled($who['body'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $who['body'] }}</p>
                    @endif
                    @if ($whoUrl && filled($who['cta_label'] ?? null))
                        <a href="{{ $whoUrl }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-primary underline-offset-4 hover:underline">
                            {{ $who['cta_label'] }}
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (($business['visible'] ?? true) && filled($business['heading'] ?? null))
        <section class="bg-surface-mist">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$business['heading']" :intro="$business['intro'] ?? null" />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($business['items'] ?? [] as $item)
                        @php($itemUrl = \App\Support\Link::url($item['url'] ?? null))
                        <article class="flex h-full flex-col rounded-lg border border-line bg-surface-white p-6">
                            <h3 class="font-display text-xl font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                            @if ($itemUrl)
                                <a href="{{ $itemUrl }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-brand-primary underline-offset-4 hover:underline">
                                    Selengkapnya
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($sustainability['visible'] ?? true) && filled($sustainability['heading'] ?? null))
        <section class="bg-surface-white">
            <div class="mx-auto grid max-w-[80rem] items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-20">
                <div>
                    <h2 class="font-display text-3xl font-bold leading-tight text-brand-navy sm:text-4xl">{{ $sustainability['heading'] }}</h2>
                    @if (filled($sustainability['body'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $sustainability['body'] }}</p>
                    @endif
                    @if ($sustainabilityUrl && filled($sustainability['cta_label'] ?? null))
                        <a href="{{ $sustainabilityUrl }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-primary underline-offset-4 hover:underline">
                            {{ $sustainability['cta_label'] }}
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>

                <x-media-image :media="$sustainabilityImage" alt="Pengelolaan air tambak" class="aspect-[4/3] w-full rounded-lg object-cover" />
            </div>
        </section>
    @endif

    @if (($galleryTeaser['visible'] ?? true) && $galleryItems->isNotEmpty())
        <section class="border-y border-line bg-surface-mist">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <x-section-heading :title="$galleryTeaser['heading'] ?? 'Galeri'" :intro="$galleryTeaser['body'] ?? null" />
                    <a href="{{ route('gallery') }}" class="text-sm font-semibold text-brand-primary underline-offset-4 hover:underline">Lihat semua</a>
                </div>

                <div class="mt-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
                    @foreach ($galleryItems as $item)
                        <x-media-image
                            :media="$item->media"
                            :alt="$item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua')"
                            class="aspect-square w-full rounded-md object-cover"
                        />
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
