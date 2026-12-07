<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
    @php
        $hero = $blocks['hero'] ?? [];
        $note = $blocks['note'] ?? [];
    @endphp

    <x-page-hero
        :title="$hero['title'] ?? 'Galeri'"
        :intro="$hero['intro'] ?? null"
        current="Galeri"
    />

    <section class="bg-surface-white">
        <div class="mx-auto max-w-[80rem] px-5 py-16 sm:px-8 lg:px-12 lg:py-20">
            @if ($galleryItems->isNotEmpty())
                <ul class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleryItems as $item)
                        @php($imageUrl = $item->media?->url())
                        <li>
                            <figure>
                                @if ($imageUrl)
                                    <a
                                        href="{{ $imageUrl }}"
                                        data-lightbox
                                        data-lightbox-src="{{ $imageUrl }}"
                                        data-lightbox-caption="{{ $item->caption ?: ($item->media?->alt ?? '') }}"
                                        class="block overflow-hidden rounded-lg"
                                        aria-label="Perbesar foto: {{ $item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua') }}"
                                    >
                                        <x-media-image
                                            :media="$item->media"
                                            :alt="$item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua')"
                                            class="aspect-[4/3] w-full object-cover transition-transform duration-300 hover:scale-[1.02]"
                                        />
                                    </a>
                                @else
                                    <x-media-image :media="$item->media" :alt="$item->caption ?? 'Galeri Terraqua'" class="aspect-[4/3] w-full rounded-lg object-cover" />
                                @endif
                                @if (filled($item->caption))
                                    <figcaption class="mt-3 text-sm text-ink-muted">{{ $item->caption }}</figcaption>
                                @endif
                            </figure>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="mx-auto max-w-xl rounded-lg border border-dashed border-line bg-surface-mist p-10 text-center">
                    <h2 class="font-display text-xl font-semibold text-brand-navy">Belum ada foto terbit</h2>
                    <p class="mt-3 text-sm leading-relaxed text-ink-muted">
                        {{ $note['body'] ?? 'Dokumentasi tambak akan ditampilkan setelah foto asli tersedia dan disetujui.' }}
                    </p>
                </div>
            @endif
        </div>
    </section>

    <dialog
        data-lightbox-dialog
        class="w-[min(92vw,64rem)] rounded-lg border border-line bg-surface-white p-0 backdrop:bg-brand-navy/80"
        aria-label="Pratinjau foto"
    >
        <div class="relative">
            <button
                type="button"
                data-lightbox-close
                class="absolute right-3 top-3 z-10 inline-flex size-11 items-center justify-center rounded-full bg-brand-navy/80 text-white"
                aria-label="Tutup pratinjau"
            >
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
            <img data-lightbox-image src="" alt="" class="max-h-[80vh] w-full object-contain">
            <p data-lightbox-caption class="px-5 py-4 text-sm text-ink-muted"></p>
        </div>
    </dialog>

    <x-cta-banner
        heading="Ingin melihat fasilitas secara langsung?"
        body="Hubungi kami untuk informasi kunjungan dan kemitraan."
        label="Hubungi Kami"
        :url="route('contact')"
    />
</x-layouts.app>
