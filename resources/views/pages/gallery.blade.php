<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []">
    @php
        $hero = $blocks['hero'] ?? [];
        $note = $blocks['note'] ?? [];
    @endphp

    <x-page-hero
        :title="$hero['title'] ?? 'Galeri'"
        :intro="$hero['intro'] ?? null"
        :eyebrow="__('site.documentation')"
        :current="$hero['title'] ?? __('site.gallery')"
    />

    <section class="section">
        <div class="container-page">
            @if ($albums->isNotEmpty())
                <div class="mb-8 flex flex-wrap gap-2">
                    <a href="{{ route('gallery') }}" @class(['rounded border px-4 py-2 text-sm font-medium transition-colors', 'border-brand-navy bg-brand-navy text-white' => ! $selectedAlbum, 'border-line text-ink-muted hover:border-brand-teal/40 hover:text-brand-navy' => (bool) $selectedAlbum])>
                        {{ __('site.all') }}
                    </a>
                    @foreach ($albums as $album)
                        <a href="{{ route('gallery', ['album' => $album->translation?->slug]) }}" @class(['rounded border px-4 py-2 text-sm font-medium transition-colors', 'border-brand-navy bg-brand-navy text-white' => $selectedAlbum?->id === $album->id, 'border-line text-ink-muted hover:border-brand-teal/40 hover:text-brand-navy' => $selectedAlbum?->id !== $album->id])>
                            {{ $album->translation?->title }} ({{ $album->items_count }})
                        </a>
                    @endforeach
                </div>

                @if ($selectedAlbum?->translation?->description)
                    <p class="mb-8 max-w-2xl text-sm leading-relaxed text-ink-muted">{{ $selectedAlbum->translation->description }}</p>
                @endif
            @endif

            @if ($galleryItems->isNotEmpty())
                <ul class="grid grid-cols-1 gap-x-5 gap-y-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($galleryItems as $item)
                        @php($imageUrl = $item->media?->url())
                        <li data-reveal style="--reveal-delay: {{ $loop->index * 60 }}ms">
                            <figure class="group">
                                @if ($imageUrl)
                                    <a
                                        href="{{ $imageUrl }}"
                                        data-lightbox
                                        data-lightbox-src="{{ $imageUrl }}"
                                        data-lightbox-caption="{{ $item->caption ?: ($item->media?->alt ?? '') }}"
                                        class="relative block overflow-hidden rounded"
                                        aria-label="{{ __('site.enlarge_photo') }}: {{ $item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua') }}"
                                    >
                                        <x-media-image
                                            :media="$item->media"
                                            :alt="$item->caption ?: ($item->media?->alt ?? 'Galeri Terraqua')"
                                            class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.03]"
                                        />
                                        <span class="absolute bottom-3 right-3 flex size-9 items-center justify-center rounded-md bg-white/90 text-brand-navy opacity-0 transition-opacity duration-200 group-hover:opacity-100" aria-hidden="true">
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h6v6M9 21H3v-6M21 3l-7 7M3 21l7-7" />
                                            </svg>
                                        </span>
                                    </a>
                                @else
                                    <x-media-image :media="$item->media" :alt="$item->caption ?? 'Galeri Terraqua'" class="aspect-[4/3] w-full rounded object-cover" />
                                @endif
                                @if (filled($item->caption))
                                    <figcaption class="mt-3 text-sm text-ink-muted">{{ $item->caption }}</figcaption>
                                @endif
                            </figure>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="rounded border border-dashed border-line bg-surface-mist px-6 py-16 text-center" data-reveal>
                    <div class="mx-auto max-w-md">
                        <svg class="mx-auto size-8 text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <rect x="3" y="5" width="18" height="14" rx="2" />
                            <circle cx="8.5" cy="10" r="1.5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 17l5-5 4 4 2-2 5 5" />
                        </svg>
                        <h2 class="mt-6 font-display text-2xl font-bold text-brand-navy">{{ __('site.no_photos') }}</h2>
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
        class="w-[min(94vw,70rem)] overflow-hidden rounded border border-white/10 bg-brand-navy p-0 text-white backdrop:bg-brand-navy/85"
        aria-label="{{ __('site.preview_photo') }}"
    >
        <div class="relative">
            <button
                type="button"
                data-lightbox-close
                class="absolute right-4 top-4 z-10 inline-flex size-11 items-center justify-center rounded-md border border-white/20 bg-brand-navy/70 text-white transition-colors hover:bg-white/10"
                aria-label="{{ __('site.close_preview') }}"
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
        :heading="__('site.cta_visit')"
        :body="__('site.cta_visit_body')"
        :label="__('site.contact_us')"
        :url="route('contact')"
    />
</x-layouts.app>
