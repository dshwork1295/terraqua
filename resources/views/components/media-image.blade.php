@props(['media' => null, 'alt' => '', 'class' => '', 'eager' => false, 'placeholder' => true])

@if ($media?->url())
    <img
        src="{{ $media->url() }}"
        alt="{{ $alt ?: $media->alt }}"
        @if ($media->width && $media->height) width="{{ $media->width }}" height="{{ $media->height }}" @endif
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="async"
        @if ($eager) fetchpriority="high" @endif
        {{ $attributes->merge(['class' => $class]) }}
    >
@elseif ($placeholder && ! app()->environment('production'))
    <div
        class="relative flex flex-col items-center justify-center overflow-hidden rounded-2xl border border-line/80 bg-surface-mist text-ink-muted {{ $class }}"
        role="img"
        aria-label="{{ $alt ?: 'Foto asli belum tersedia' }}"
    >
        <div class="pattern-grid-dark absolute inset-0 opacity-70" aria-hidden="true"></div>
        <div class="glow-teal absolute -right-16 -top-16 size-48 rounded-full opacity-70" aria-hidden="true"></div>
        <div class="glow-primary absolute -bottom-20 -left-10 size-56 rounded-full opacity-10" aria-hidden="true"></div>

        <div class="relative flex flex-col items-center gap-3 px-6 text-center">
            <span class="flex size-12 items-center justify-center rounded-full border border-line bg-white/80 shadow-sm backdrop-blur">
                <svg class="size-5 text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5l5.2-5.2a1.5 1.5 0 012.1 0l3.4 3.4 1.6-1.6a1.5 1.5 0 012.1 0L21 16.5M5 5h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2z" />
                </svg>
            </span>
            <span class="text-xs font-semibold uppercase tracking-[0.16em] text-ink-muted">Foto asli belum tersedia</span>
            <span class="text-[10px] uppercase tracking-[0.24em] text-ink-muted/60">Terraqua · dokumentasi</span>
        </div>
    </div>
@endif
