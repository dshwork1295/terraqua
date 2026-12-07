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
        current="Keberlanjutan"
    />

    @if (($ipal['visible'] ?? true) && filled($ipal['body'] ?? null))
        <section class="bg-surface-white">
            <div class="mx-auto grid max-w-[80rem] items-center gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-20">
                <div>
                    <h2 class="font-display text-3xl font-bold leading-tight text-brand-navy">{{ $ipal['heading'] ?? 'Pengelolaan air limbah' }}</h2>
                    <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $ipal['body'] }}</p>
                </div>
                <x-media-image :media="$ipalImage" alt="Instalasi pengolahan air limbah" class="aspect-[4/3] w-full rounded-lg object-cover" />
            </div>
        </section>
    @endif

    @if (($principles['visible'] ?? true) && ! empty($principles['items']))
        <section class="border-t border-line bg-surface-mist">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$principles['heading'] ?? 'Prinsip operasional'" :intro="$principles['intro'] ?? null" />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($principles['items'] as $item)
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
        heading="Transparansi lingkungan"
        body="Dokumen dan bukti pemantauan akan ditambahkan setelah disetujui perusahaan."
        label="Hubungi Kami"
        :url="route('contact')"
    />
</x-layouts.app>
