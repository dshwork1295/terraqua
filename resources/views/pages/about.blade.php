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
        eyebrow="Profil perusahaan"
        current="Tentang Kami"
    />

    <section class="section">
        <div class="container-page grid items-center gap-12 lg:grid-cols-2 lg:gap-20">
            <div class="reveal relative">
                <div class="absolute -inset-4 rounded-[2rem] bg-surface-mist" aria-hidden="true"></div>
                <x-media-image :media="$storyImage" alt="Tambak Terraqua" class="relative aspect-[4/3] w-full rounded-2xl object-cover" />
            </div>

            <div>
                <p class="eyebrow">Sejak 2022</p>
                <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl lg:text-[2.75rem]">{{ $story['heading'] ?? 'Tentang Terraqua' }}</h2>
                @if (filled($story['body'] ?? null))
                    <p class="mt-5 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $story['body'] }}</p>
                @endif

                <dl class="mt-8 grid grid-cols-3 gap-4 border-t border-line pt-6">
                    <div>
                        <dd class="font-display text-2xl font-bold text-brand-primary">42 ha</dd>
                        <dt class="mt-1 text-xs text-ink-muted">Luas lahan</dt>
                    </div>
                    <div>
                        <dd class="font-display text-2xl font-bold text-brand-primary">65</dd>
                        <dt class="mt-1 text-xs text-ink-muted">Kolam operasi</dt>
                    </div>
                    <div>
                        <dd class="font-display text-2xl font-bold text-brand-primary">A–F</dd>
                        <dt class="mt-1 text-xs text-ink-muted">Blok tambak</dt>
                    </div>
                </dl>
            </div>
        </div>
    </section>

    @if (($values['visible'] ?? true) && ! empty($values['items']))
        <section class="relative overflow-hidden border-y border-line bg-surface-mist">
            <div class="pattern-grid-dark absolute inset-0 opacity-50" aria-hidden="true"></div>
            <div class="container-page relative py-16 sm:py-20 lg:py-24">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <x-section-heading eyebrow="Prinsip" :title="$values['heading'] ?? 'Nilai kami'" :intro="$values['intro'] ?? null" />
                </div>

                <div class="mt-12 grid gap-5 md:grid-cols-3">
                    @foreach ($values['items'] as $item)
                        <article class="group rounded-2xl border border-line bg-white p-7 transition duration-300 hover:-translate-y-1.5 hover:border-brand-teal/30 hover:shadow-[0_30px_60px_-40px_rgba(16,31,72,0.5)]">
                            <span class="font-display text-xs font-semibold tracking-[0.2em] text-brand-teal">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <h3 class="mt-6 font-display text-xl font-semibold text-brand-navy">{{ $item['title'] ?? '' }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? '' }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (($expansion['visible'] ?? false) && filled($expansion['body'] ?? null))
        <section class="section">
            <div class="container-page">
                <div class="mx-auto max-w-3xl rounded-2xl border border-line bg-white p-8 shadow-card sm:p-10">
                    <p class="eyebrow">Rencana</p>
                    <h2 class="mt-4 font-display text-2xl font-bold text-brand-navy sm:text-3xl">{{ $expansion['heading'] ?? 'Rencana pengembangan' }}</h2>
                    <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $expansion['body'] }}</p>
                    @if (filled($expansion['note'] ?? null))
                        <p class="mt-6 rounded-xl border border-focus/30 bg-focus/10 p-4 text-sm text-ink">{{ $expansion['note'] }}</p>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if (($download['visible'] ?? false) && $downloadUrl && filled($download['button_label'] ?? null))
        <section class="border-t border-line bg-surface-mist">
            <div class="container-page py-16 text-center sm:py-20">
                <p class="eyebrow justify-center">Dokumen</p>
                <h2 class="mt-4 font-display text-2xl font-bold text-brand-navy sm:text-3xl">{{ $download['heading'] ?? 'Profil perusahaan' }}</h2>
                @if (filled($download['body'] ?? null))
                    <p class="mx-auto mt-3 max-w-xl text-base leading-relaxed text-ink-muted">{{ $download['body'] }}</p>
                @endif
                <a href="{{ $downloadUrl }}" class="btn-primary mt-7" rel="noopener">
                    {{ $download['button_label'] }}
                </a>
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
