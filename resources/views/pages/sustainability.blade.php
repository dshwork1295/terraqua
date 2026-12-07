<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
    @php
        $hero = $blocks['hero'] ?? [];
        $ipal = $blocks['ipal'] ?? [];
        $principles = $blocks['principles'] ?? [];
        $ipalImage = $media[$ipal['image_id'] ?? ''] ?? null;
    @endphp

    <x-page-hero
        :title="$hero['title'] ?? 'Keberlanjutan'"
        :intro="$hero['intro'] ?? null"
        eyebrow="Lingkungan"
        current="Keberlanjutan"
    />

    @if (($ipal['visible'] ?? true) && filled($ipal['body'] ?? null))
        <section class="section">
            <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
                <div class="reveal relative">
                    <div class="absolute -inset-4 rounded-[2rem] bg-surface-mist" aria-hidden="true"></div>
                    <x-media-image :media="$ipalImage" alt="Instalasi pengolahan air limbah" class="relative aspect-[4/3] w-full rounded-2xl object-cover" />
                </div>

                <div>
                    <p class="eyebrow">Pengelolaan air</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl lg:text-[2.75rem]">{{ $ipal['heading'] ?? 'Pengelolaan air limbah' }}</h2>
                    <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $ipal['body'] }}</p>

                    <div class="mt-8 flex flex-wrap gap-2">
                        <span class="rounded-full border border-line bg-surface-mist px-4 py-2 text-xs font-medium text-ink-muted">Reservoir</span>
                        <span class="rounded-full border border-line bg-surface-mist px-4 py-2 text-xs font-medium text-ink-muted">IPAL</span>
                        <span class="rounded-full border border-line bg-surface-mist px-4 py-2 text-xs font-medium text-ink-muted">Pemantauan kualitas air</span>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if (($principles['visible'] ?? true) && ! empty($principles['items']))
        <section class="relative overflow-hidden border-t border-line bg-brand-navy text-white">
            <div class="pattern-grid absolute inset-0 opacity-40" aria-hidden="true"></div>
            <div class="glow-teal absolute -right-24 top-0 size-[24rem] rounded-full" aria-hidden="true"></div>

            <div class="container-page relative py-16 sm:py-20 lg:py-24">
                <div class="max-w-2xl">
                    <p class="eyebrow eyebrow-light">Prinsip</p>
                    <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-white sm:text-4xl lg:text-[2.75rem]">{{ $principles['heading'] ?? 'Prinsip operasional' }}</h2>
                    @if (filled($principles['intro'] ?? null))
                        <p class="mt-5 text-base leading-relaxed text-white/70 sm:text-lg">{{ $principles['intro'] }}</p>
                    @endif
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    @foreach ($principles['items'] as $item)
                        <article class="group rounded-2xl border border-white/10 bg-white/5 p-7 backdrop-blur transition duration-300 hover:-translate-y-1.5 hover:border-brand-cyan/30 hover:bg-white/10">
                            <span class="font-display text-xs font-semibold tracking-[0.2em] text-brand-cyan">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-6 font-display text-lg font-semibold text-white">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-white/65">{{ $item['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <x-cta-banner
        heading="Transparansi lingkungan"
        body="Dokumen dan bukti pemantauan akan ditambahkan setelah disetujui perusahaan."
        label="Hubungi Kami"
        :url="route('contact')"
    />
</x-layouts.app>
