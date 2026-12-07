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
        eyebrow="Air, mutu, biosekuriti"
        current="Teknologi & Kualitas"
    />

    @if (($water['visible'] ?? true) && filled($water['body'] ?? null))
        <section class="section">
            <div class="container-page">
                <div class="grid items-start gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
                    <div>
                        <p class="eyebrow">Alur air</p>
                        <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl lg:text-[2.75rem]">{{ $water['heading'] ?? 'Pengelolaan air' }}</h2>
                        <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $water['body'] }}</p>

                        @if (! empty($water['items']))
                            <ol class="relative mt-10 space-y-3 border-l border-brand-teal/25 pl-7">
                                @foreach ($water['items'] as $item)
                                    <li class="relative rounded-xl border border-line bg-white p-5 transition duration-300 hover:-translate-y-0.5 hover:border-brand-teal/30 hover:shadow-card">
                                        <span class="absolute -left-[2.3rem] top-6 flex size-4 items-center justify-center rounded-full border-2 border-white bg-brand-teal shadow" aria-hidden="true"></span>
                                        <div class="flex items-baseline gap-3">
                                            <span class="font-display text-xs font-semibold tracking-[0.18em] text-brand-teal">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <h3 class="font-display text-base font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                                        </div>
                                        <p class="mt-1 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                                    </li>
                                @endforeach
                            </ol>
                        @endif
                    </div>

                    <div class="reveal relative lg:sticky lg:top-28">
                        <div class="absolute -inset-4 rounded-[2rem] bg-surface-mist" aria-hidden="true"></div>
                        <x-media-image :media="$waterImage" alt="Reservoir dan pengelolaan air" class="relative aspect-[4/5] w-full rounded-2xl object-cover" />
                        <div class="absolute -bottom-5 -left-4 rounded-xl border border-line bg-white px-5 py-4 shadow-card">
                            <p class="text-[10px] uppercase tracking-[0.18em] text-ink-muted">Reservoir</p>
                            <p class="mt-1 font-display text-sm font-semibold text-brand-navy">Tampung · Saring · Distribusi</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (($quality['visible'] ?? true) && ! empty($quality['items']))
        <section class="relative overflow-hidden border-y border-line bg-surface-mist">
            <div class="pattern-grid-dark absolute inset-0 opacity-50" aria-hidden="true"></div>
            <div class="container-page relative py-16 sm:py-20 lg:py-24">
                <x-section-heading eyebrow="Mutu" :title="$quality['heading'] ?? 'Mutu dan biosekuriti'" :intro="$quality['intro'] ?? null" />

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    @foreach ($quality['items'] as $item)
                        <article class="group rounded-2xl border border-line bg-white p-7 transition duration-300 hover:-translate-y-1.5 hover:border-brand-teal/30 hover:shadow-[0_30px_60px_-40px_rgba(16,31,72,0.5)]">
                            <span class="flex size-11 items-center justify-center rounded-full bg-brand-teal/10 text-brand-teal">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <h3 class="mt-6 font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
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
