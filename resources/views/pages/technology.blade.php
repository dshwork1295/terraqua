<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
    @php
        $hero = $blocks['hero'] ?? [];
        $water = $blocks['water'] ?? [];
        $quality = $blocks['quality'] ?? [];
        $waterImage = $media[$water['image_id'] ?? ''] ?? null;
    @endphp

    <x-page-hero
        :title="$hero['title'] ?? 'Teknologi & Kualitas'"
        :intro="$hero['intro'] ?? null"
        current="Teknologi & Kualitas"
    />

    @if (($water['visible'] ?? true) && filled($water['body'] ?? null))
        <section class="bg-surface-white">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <div class="grid items-start gap-12 lg:grid-cols-2">
                    <div>
                        <h2 class="font-display text-3xl font-bold leading-tight text-brand-navy">{{ $water['heading'] ?? 'Pengelolaan air' }}</h2>
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $water['body'] }}</p>

                        @if (! empty($water['items']))
                            <ol class="mt-8 space-y-5">
                                @foreach ($water['items'] as $index => $item)
                                    <li class="flex gap-4">
                                        <span class="mt-0.5 inline-flex size-8 shrink-0 items-center justify-center rounded-full bg-brand-teal text-sm font-semibold text-white">{{ $index + 1 }}</span>
                                        <div>
                                            <h3 class="font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                                            <p class="mt-1 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>

                    <x-media-image :media="$waterImage" alt="Reservoir dan pengelolaan air" class="aspect-[4/3] w-full rounded-lg object-cover" />
                </div>
            </div>
        </section>
    @endif

    @if (($quality['visible'] ?? true) && ! empty($quality['items']))
        <section class="border-y border-line bg-surface-mist">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$quality['heading'] ?? 'Mutu dan biosekuriti'" :intro="$quality['intro'] ?? null" />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($quality['items'] as $item)
                        <article class="rounded-lg border border-line bg-surface-white p-6">
                            <h3 class="font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        heading="Ingin berdiskusi tentang mutu produk?"
        body="Sampaikan pertanyaan Anda melalui kanal resmi Terraqua."
        label="Hubungi Kami"
        :url="route('contact')"
    />
</x-layouts.app>
