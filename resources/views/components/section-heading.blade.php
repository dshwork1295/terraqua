@props(['eyebrow' => null, 'title' => null, 'intro' => null, 'align' => 'left'])

<div @class(['max-w-2xl', 'mx-auto text-center' => $align === 'center'])>
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    @if ($title)
        <h2 class="mt-4 font-display text-3xl font-bold leading-[1.12] tracking-tight text-brand-navy sm:text-4xl lg:text-[2.75rem]">{{ $title }}</h2>
    @endif
    @if ($intro)
        <p class="mt-4 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $intro }}</p>
    @endif
</div>
