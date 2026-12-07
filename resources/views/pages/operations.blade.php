<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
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
        :title="$hero['title'] ?? 'Operasional'"
        :intro="$hero['intro'] ?? null"
        eyebrow="Tambak Membalong"
        current="Operasional"
    />

    @if (($overview['visible'] ?? true) && filled($overview['body'] ?? null))
        <section class="section">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
                <div>
                    <p class="eyebrow">Ringkasan</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl lg:text-[2.75rem]">{{ $overview['heading'] ?? 'Tambak' }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $overview['body'] }}</p>
                </div>

                <div class="reveal relative">
                    <div class="absolute -inset-4 rounded-[2rem] bg-surface-mist" aria-hidden="true"></div>
                    <x-media-image :media="$overviewImage" alt="Tambak Terraqua" class="relative aspect-[4/3] w-full rounded-2xl object-cover" />
                </div>
            </div>
        </section>
    @endif

    @if (($blocksTable['visible'] ?? true) && ! empty($blocksTable['items']))
        <section class="relative overflow-hidden border-y border-line bg-surface-mist">
            <div class="pattern-grid-dark absolute inset-0 opacity-50" aria-hidden="true"></div>
            <div class="container-page relative py-16 sm:py-20 lg:py-24">
                <x-section-heading eyebrow="Denah" :title="$blocksTable['heading'] ?? 'Susunan blok'" :intro="$blocksTable['intro'] ?? null" />

                <div class="mt-10 overflow-hidden rounded-2xl border border-line bg-white shadow-card">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[30rem] text-left text-sm">
                            <caption class="sr-only">Jumlah kolam per blok menurut company profile</caption>
                            <thead>
                                <tr class="border-b border-line bg-surface-mist/70">
                                    <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">Blok</th>
                                    <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">Kolam</th>
                                    <th scope="col" class="px-6 py-4 text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-line">
                                @foreach ($blocksTable['items'] as $item)
                                    <tr class="transition-colors hover:bg-surface-mist/60">
                                        <th scope="row" class="px-6 py-4 font-display text-base font-semibold text-brand-navy">{{ $item['name'] ?? '' }}</th>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-full bg-brand-teal/10 px-3 py-1 text-xs font-semibold text-brand-teal">{{ $item['ponds'] ?? '' }}</span>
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
                <x-section-heading eyebrow="Sarana" :title="$facilities['heading'] ?? 'Fasilitas'" :intro="$facilities['intro'] ?? null" />

                <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities['items'] as $item)
                        @php($facilityImage = $media[$item['image_id'] ?? ''] ?? null)
                        <article class="group overflow-hidden rounded-2xl border border-line bg-white transition duration-300 hover:-translate-y-1.5 hover:border-brand-teal/30 hover:shadow-[0_30px_60px_-40px_rgba(16,31,72,0.5)]">
                            <div class="overflow-hidden">
                                <x-media-image :media="$facilityImage" :alt="$item['title'] ?? 'Fasilitas Terraqua'" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.03]" />
                            </div>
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

    @if (($cycle['visible'] ?? true) && ! empty($cycle['items']))
        <section class="relative overflow-hidden border-y border-line bg-surface-mist">
            <div class="pattern-grid-dark absolute inset-0 opacity-50" aria-hidden="true"></div>
            <div class="container-page relative py-16 sm:py-20 lg:py-24">
                <x-section-heading eyebrow="Siklus" :title="$cycle['heading'] ?? 'Siklus budidaya'" :intro="$cycle['intro'] ?? null" />

                <ol class="relative mt-12 space-y-4 border-l border-brand-teal/25 pl-6 sm:pl-8">
                    @foreach ($cycle['items'] as $item)
                        <li class="relative rounded-2xl border border-line bg-white p-6 transition duration-300 hover:-translate-y-0.5 hover:border-brand-teal/30 hover:shadow-card sm:p-7">
                            <span class="absolute -left-[2.15rem] top-7 flex size-4 items-center justify-center rounded-full border-2 border-white bg-brand-teal shadow sm:-left-[2.65rem]" aria-hidden="true"></span>
                            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-brand-teal">{{ $item['week'] ?? '' }}</p>
                            <h3 class="mt-2 font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if (($sales['visible'] ?? true) && ! empty($sales['items']))
        <section class="section">
            <div class="container-page">
                <x-section-heading eyebrow="Distribusi" :title="$sales['heading'] ?? 'Jalur penjualan'" :intro="$sales['intro'] ?? null" />

                <ol class="mt-12 grid gap-5 md:grid-cols-3">
                    @foreach ($sales['items'] as $item)
                        <li class="group relative rounded-2xl border border-line bg-white p-7 transition duration-300 hover:-translate-y-1.5 hover:border-brand-teal/30 hover:shadow-[0_30px_60px_-40px_rgba(16,31,72,0.5)]">
                            <div class="flex items-center justify-between">
                                <span class="flex size-11 items-center justify-center rounded-full bg-brand-primary/5 font-display text-sm font-bold text-brand-primary">{{ $loop->iteration }}</span>
                                @if (! $loop->last)
                                    <svg class="hidden size-5 text-line md:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                                    </svg>
                                @endif
                            </div>
                            <h3 class="mt-6 font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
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
        label="Hubungi Kami"
        :url="route('contact')"
    />
</x-layouts.app>
