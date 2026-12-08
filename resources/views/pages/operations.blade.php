<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []">
    @php
        $hero = $blocks['hero'] ?? [];
        $overview = $blocks['overview'] ?? [];
        $blocksTable = $blocks['blocks'] ?? [];
        $facilities = $blocks['facilities'] ?? [];
        $cycle = $blocks['cycle'] ?? [];
        $sales = $blocks['sales'] ?? [];
        $overviewImage = $media[$overview['image_id'] ?? ''] ?? null;
    @endphp

    <x-page-hero
        parent="business"
        photo="hero-tambak.webp"
        :title="$hero['title'] ?? 'Operasional'"
        :intro="$hero['intro'] ?? null"
        :eyebrow="__('site.pond_membalong')"
        :current="$hero['title'] ?? __('site.operations')"
    />

    @if (($overview['visible'] ?? true) && filled($overview['body'] ?? null))
        <section class="section">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
                <div data-reveal>
                    <p class="eyebrow">{{ __('site.summary') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl">{{ $overview['heading'] ?? 'Tambak' }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $overview['body'] }}</p>
                </div>

                <x-media-image :media="$overviewImage" alt="Kolam tambak dengan aerator" class="aspect-[3/2] w-full rounded object-cover" data-reveal style="--reveal-delay: 100ms" />
            </div>
        </section>
    @endif

    @if (($blocksTable['visible'] ?? true) && ! empty($blocksTable['items']))
        <section class="border-y border-line bg-surface-mist">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('site.layout') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $blocksTable['heading'] ?? 'Susunan blok' }}</h2>
                    @if (filled($blocksTable['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $blocksTable['intro'] }}</p>
                    @endif
                </div>

                <div class="mt-10 overflow-hidden rounded border border-line bg-white" data-reveal>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[30rem] text-left text-sm">
                            <caption class="sr-only">Jumlah kolam per blok menurut company profile</caption>
                            <thead>
                                <tr class="bg-brand-navy">
                                    <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">{{ __('site.block') }}</th>
                                    <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">{{ __('site.ponds') }}</th>
                                    <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.12em] text-white/70">{{ __('site.note') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($blocksTable['items'] as $item)
                                    <tr class="transition-colors hover:bg-surface-mist/60">
                                        <th scope="row" class="px-6 py-4 font-display text-base font-semibold text-brand-navy">{{ $item['name'] ?? '' }}</th>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-md bg-brand-teal/10 px-2.5 py-1 text-xs font-semibold text-brand-teal">{{ $item['ponds'] ?? '' }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-ink-muted">{{ $item['note'] ?? '' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (($facilities['visible'] ?? true) && ! empty($facilities['items']))
        <section class="section">
            <div class="container-page">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('site.facilities') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $facilities['heading'] ?? 'Fasilitas' }}</h2>
                    @if (filled($facilities['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $facilities['intro'] }}</p>
                    @endif
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities['items'] as $item)
                        @php($facilityImage = $media[$item['image_id'] ?? ''] ?? null)
                        <article class="overflow-hidden rounded border border-line bg-white" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            <x-media-image :media="$facilityImage" :alt="$item['title'] ?? 'Fasilitas Terraqua'" class="aspect-[4/3] w-full object-cover" />
                            <div class="p-6">
                                <h3 class="font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($cycle['visible'] ?? true) && ($farmingSteps->isNotEmpty() || ! empty($cycle['items'])))
        <section class="border-y border-line bg-surface-mist">
            <div class="container-page py-16 sm:py-20 lg:py-24">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('site.cycle') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $cycle['heading'] ?? 'Siklus budidaya' }}</h2>
                    @if (filled($cycle['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $cycle['intro'] }}</p>
                    @endif
                </div>

                <ol class="relative mt-12 space-y-4 border-l border-brand-teal/30 pl-6">
                    @if ($farmingSteps->isNotEmpty())
                        @foreach ($farmingSteps as $step)
                            <li class="relative rounded border border-line bg-white p-6" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                                <span class="absolute -left-[1.85rem] top-7 block size-2.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
                                <h3 class="font-display text-lg font-semibold text-brand-navy">{{ $step->translation?->title }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $step->translation?->description }}</p>
                            </li>
                        @endforeach
                    @else
                        @foreach ($cycle['items'] as $item)
                            <li class="relative rounded border border-line bg-white p-6" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                                <span class="absolute -left-[1.85rem] top-7 block size-2.5 rounded-full bg-brand-teal" aria-hidden="true"></span>
                                <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-brand-teal">{{ $item['week'] ?? '' }}</p>
                                <h3 class="mt-2 font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                                <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                            </li>
                        @endforeach
                    @endif
                </ol>
            </div>
        </section>
    @endif

    @if (($sales['visible'] ?? true) && ! empty($sales['items']))
        <section class="section">
            <div class="container-page">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('site.distribution') }}</p>
                    <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $sales['heading'] ?? 'Jalur penjualan' }}</h2>
                    @if (filled($sales['intro'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $sales['intro'] }}</p>
                    @endif
                </div>

                <ol class="mt-12 grid gap-x-10 gap-y-8 md:grid-cols-3">
                    @foreach ($sales['items'] as $item)
                        <li class="border-t border-brand-navy/20 pt-5" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                            <span class="font-display text-xs font-semibold uppercase tracking-[0.16em] text-brand-teal">{{ __('site.stage') }} {{ $loop->iteration }}</span>
                            <h3 class="mt-3 font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    <x-cta-banner
        heading="Ingin mengetahui lebih lanjut?"
        body="Hubungi kami untuk informasi operasional dan kemitraan."
        :label="__('site.contact_us')"
        :url="route('contact')"
    />
</x-layouts.app>
