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
        current="Operasional"
    />

    @if (($overview['visible'] ?? true) && filled($overview['body'] ?? null))
        <section class="bg-surface-white">
            <div class="mx-auto grid max-w-[80rem] items-start gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-20">
                <div>
                    <h2 class="font-display text-3xl font-bold leading-tight text-brand-navy">{{ $overview['heading'] ?? 'Tambak' }}</h2>
                    <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $overview['body'] }}</p>
                </div>
                <x-media-image :media="$overviewImage" alt="Tambak Terraqua" class="aspect-[4/3] w-full rounded-lg object-cover" />
            </div>
        </section>
    @endif

    @if (($blocksTable['visible'] ?? true) && ! empty($blocksTable['items']))
        <section class="border-y border-line bg-surface-mist">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$blocksTable['heading'] ?? 'Susunan blok'" :intro="$blocksTable['intro'] ?? null" />

                <div class="mt-8 overflow-x-auto rounded-lg border border-line bg-surface-white">
                    <table class="w-full min-w-[28rem] text-left text-sm">
                        <caption class="sr-only">Jumlah kolam per blok menurut company profile</caption>
                        <thead class="bg-surface-mist">
                            <tr>
                                <th scope="col" class="px-5 py-3 font-semibold text-brand-navy">Blok</th>
                                <th scope="col" class="px-5 py-3 font-semibold text-brand-navy">Kolam</th>
                                <th scope="col" class="px-5 py-3 font-semibold text-brand-navy">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($blocksTable['items'] as $item)
                                <tr>
                                    <th scope="row" class="px-5 py-3 font-medium text-ink">{{ $item['name'] ?? '' }}</th>
                                    <td class="px-5 py-3 text-ink-muted">{{ $item['ponds'] ?? '' }}</td>
                                    <td class="px-5 py-3 text-ink-muted">{{ $item['note'] ?? '' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    @endif

    @if (($facilities['visible'] ?? true) && ! empty($facilities['items']))
        <section class="bg-surface-white">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$facilities['heading'] ?? 'Fasilitas'" :intro="$facilities['intro'] ?? null" />

                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($facilities['items'] as $item)
                        @php($facilityImage = $media[$item['image_id'] ?? ''] ?? null)
                        <article class="overflow-hidden rounded-lg border border-line bg-surface-white">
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

    @if (($cycle['visible'] ?? true) && ! empty($cycle['items']))
        <section class="border-y border-line bg-surface-mist">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$cycle['heading'] ?? 'Siklus budidaya'" :intro="$cycle['intro'] ?? null" />

                <ol class="mt-10 grid gap-6 md:grid-cols-2">
                    @foreach ($cycle['items'] as $item)
                        <li class="rounded-lg border border-line bg-surface-white p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.12em] text-brand-teal">{{ $item['week'] ?? '' }}</p>
                            <h3 class="mt-2 font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endif

    @if (($sales['visible'] ?? true) && ! empty($sales['items']))
        <section class="bg-surface-white">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$sales['heading'] ?? 'Jalur penjualan'" :intro="$sales['intro'] ?? null" />

                <ol class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($sales['items'] as $index => $item)
                        <li class="rounded-lg border border-line bg-surface-mist p-6">
                            <span class="inline-flex size-8 items-center justify-center rounded-full bg-brand-primary text-sm font-semibold text-white">{{ $index + 1 }}</span>
                            <h3 class="mt-4 font-display text-lg font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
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
