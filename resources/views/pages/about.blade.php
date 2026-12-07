<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
    @php
        $hero = $blocks['hero'] ?? [];
        $story = $blocks['story'] ?? [];
        $values = $blocks['values'] ?? [];
        $expansion = $blocks['expansion'] ?? [];
        $download = $blocks['download'] ?? [];
        $storyImage = $media[$story['image_id'] ?? ''] ?? null;
        $downloadUrl = \App\Support\Link::url($download['button_url'] ?? null);
    @endphp

    <x-page-hero
        :title="$hero['title'] ?? 'Tentang Kami'"
        :intro="$hero['intro'] ?? null"
        current="Tentang Kami"
    />

    <section class="bg-surface-white">
        <div class="mx-auto grid max-w-[80rem] items-start gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-20">
            <div>
                <h2 class="font-display text-3xl font-bold leading-tight text-brand-navy">{{ $story['heading'] ?? 'Tentang Terraqua' }}</h2>
                @if (filled($story['body'] ?? null))
                    <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $story['body'] }}</p>
                @endif
            </div>
            <x-media-image :media="$storyImage" alt="Tambak Terraqua" class="aspect-[4/3] w-full rounded-lg object-cover" />
        </div>
    </section>

    @if (($values['visible'] ?? true) && ! empty($values['items']))
        <section class="border-y border-line bg-surface-mist">
            <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
                <x-section-heading :title="$values['heading'] ?? 'Nilai kami'" :intro="$values['intro'] ?? null" />

                <div class="mt-10 grid gap-6 md:grid-cols-3">
                    @foreach ($values['items'] as $item)
                        <article class="rounded-lg border border-line bg-surface-white p-6">
                            <h3 class="font-display text-xl font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($expansion['visible'] ?? false) && filled($expansion['body'] ?? null))
        <section class="bg-surface-white">
            <div class="mx-auto max-w-3xl px-5 py-16 sm:px-8 lg:px-12">
                <h2 class="font-display text-3xl font-bold text-brand-navy">{{ $expansion['heading'] ?? 'Rencana pengembangan' }}</h2>
                <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $expansion['body'] }}</p>
                @if (filled($expansion['note'] ?? null))
                    <p class="mt-4 rounded-md border border-line bg-surface-mist p-4 text-sm text-ink-muted">{{ $expansion['note'] }}</p>
                @endif
            </div>
        </section>
    @endif

    @if (($download['visible'] ?? false) && $downloadUrl && filled($download['button_label'] ?? null))
        <section class="border-t border-line bg-surface-white">
            <div class="mx-auto max-w-3xl px-5 py-16 text-center sm:px-8 lg:px-12">
                <h2 class="font-display text-2xl font-bold text-brand-navy">{{ $download['heading'] ?? 'Profil perusahaan' }}</h2>
                @if (filled($download['body'] ?? null))
                    <p class="mt-3 text-base leading-relaxed text-ink-muted">{{ $download['body'] }}</p>
                @endif
                <a href="{{ $downloadUrl }}" class="btn-primary mt-6" rel="noopener">{{ $download['button_label'] }}</a>
            </div>
        </section>
    @endif

    <x-cta-banner
        heading="Mari bekerja sama"
        body="Sampaikan kebutuhan Anda melalui kanal resmi Terraqua."
        label="Hubungi Kami"
        :url="route('contact')"
    />
</x-layouts.app>
