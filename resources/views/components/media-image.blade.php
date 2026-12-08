@props(['media' => null, 'alt' => '', 'class' => '', 'eager' => false, 'placeholder' => true])

@if ($media?->imageUrl())
    <img
        src="{{ $media->imageUrl() }}"
        alt="{{ $alt ?: ($media->alt ?: ($media->caption ?: '')) }}"
        @if ($media->width && $media->height) width="{{ $media->width }}" height="{{ $media->height }}" @endif
        loading="{{ $eager ? 'eager' : 'lazy' }}"
        decoding="async"
        @if ($eager) fetchpriority="high" @endif
        {{ $attributes->merge(['class' => $class]) }}
    >
@elseif ($placeholder && ! app()->environment('production'))
    <div
        class="flex flex-col items-center justify-center gap-3 rounded border border-dashed border-line bg-surface-mist px-6 py-10 text-center text-ink-muted {{ $class }}"
        role="img"
        aria-label="{{ $alt ?: __('site.photo_pending') }}"
    >
        <svg class="size-6 text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <rect x="3" y="5" width="18" height="14" rx="2" />
            <circle cx="8.5" cy="10" r="1.5" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M4 17l5-5 4 4 2-2 5 5" />
        </svg>
        <span class="text-xs font-medium">{{ __('site.photo_pending') }}</span>
    </div>
@endif
