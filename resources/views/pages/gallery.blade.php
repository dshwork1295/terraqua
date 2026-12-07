<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
    @php
        $hero = $blocks['hero'] ?? [];
        $note = $blocks['note'] ?? [];
    @endphp

    <x-page-hero
        :title="$hero['title'] ?? 'Galeri'"
        :intro="$hero['intro'] ?? null"
        eyebrow="Dokumentasi"
        current="Galeri"
    />

    <section class="section">
        <div class="container-page">
            @if ($galleryItems->isNotEmpty())
                <ul class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleryItems as $item)
                        @php($imageUrl = $item->media?->url())
                        <li>
                            <figure class="group">
                                @if ($imageUrl)
                                    <a
                                        href="{{ $imageUrl }}"
                                        data-lightbox
                                        data-lightbox-src="{{ $imageUrl }}"
                                        data-lightbox-caption="{{ $item->caption ?: ($item->media?->alt ?? '') }}"
                                        class="relative block overflow-hidden rounded-2xl"
                                        aria-label="Perbesar foto: {{ $item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua') }}"
                                    >
                                        <x-media-image
                                            :media="$item->media"
                                            :alt="$item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua')"
                                            class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-[1.04]"
                                        />
                                        <span class="absolute inset-0 bg-gradient-to-t from-brand-navy/60 via-transparent to-transparent opacity-0 transition duration-300 group-hover:opacity-100" aria-hidden="true"></span>
                                        <span class="absolute bottom-4 right-4 flex size-10 translate-y-2 items-center justify-center rounded-full bg-white/90 text-brand-navy opacity-0 transition duration-300 group-hover:translate-y-0 group-hover:opacity-100" aria-hidden="true">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                                            </svg>
                                        </span>
                                    </a>
                                @else
                                    <x-media-image :media="$item->media" :alt="$item->caption ?? 'Galeri Terraqua'" class="aspect-[4/3] w-full rounded-2xl object-cover" />
                                @endif
                                @if (filled($item->caption))
                                    <figcaption class="mt-3 text-sm text-ink-muted">{{ $item->caption }}</figcaption>
                                @endif
                            </figure>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="relative overflow-hidden rounded-3xl border border-dashed border-line bg-surface-mist px-6 py-16 text-center">
                    <div class="pattern-grid-dark absolute inset-0 opacity-60" aria-hidden="true"></div>
                    <div class="glow-teal absolute -right-20 -top-20 size-64 rounded-full opacity-70" aria-hidden="true"></div>

                    <div class="relative mx-auto max-w-md">
                        <span class="mx-auto flex size-14 items-center justify-center rounded-full border border-line bg-white shadow-sm">
                            <svg class="size-6 text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <rect x="3" y="5" width="18" height="14" rx="2" />
                                <circle cx="8.5" cy="10" r="1.5" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 17l5-5 4 4 2-2 5 5" />
                            </svg>
                        </span>
                        <h2 class="mt-6 font-display text-2xl font-bold text-brand-navy">Belum ada foto terbit</h2>
                        <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                            {{ $note['body'] ?? 'Dokumentasi tambak akan ditampilkan setelah foto asli tersedia dan disetujui.' }}
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <dialog
        data-lightbox-dialog
        class="w-[min(94vw,70rem)] overflow-hidden rounded-2xl border border-white/10 bg-brand-navy p-0 text-white backdrop:bg-brand-navy/85"
        aria-label="Pratinjau foto"
    >
        <div class="relative">
            <button
                type="button"
                data-lightbox-close
                class="absolute right-4 top-4 z-10 inline-flex size-11 items-center justify-center rounded-full border border-white/20 bg-brand-navy/70 text-white transition-colors hover:bg-white/10"
                aria-label="Tutup pratinjau"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
            <img data-lightbox-image src="" alt="" class="max-h-[78vh] w-full object-contain">
            <p data-lightbox-caption class="px-6 py-4 text-sm text-white/70"></p>
        </div>
    </dialog>

    <x-cta-banner
        heading="Ingin melihat fasilitas secara langsung?"
        body="Hubungi kami untuk informasi kunjungan dan kemitraan."
        label="Hubungi Kami"
        :url="route('contact')"
    />
</x-layouts.app>
