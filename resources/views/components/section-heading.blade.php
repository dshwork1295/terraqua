@props(['eyebrow' => null, 'title' => null, 'intro' => null, 'align' => 'left'])

<div @class(['max-w-2xl', 'mx-auto text-center' => $align === 'center'])>
    @if ($eyebrow)
        <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-teal">{{ $eyebrow }}</p>
    @endif
    @if ($title)
        <h2 class="mt-3 font-display text-3xl font-bold leading-tight text-brand-navy sm:text-4xl">{{ $title }}</h2>
    @endif
    @if ($intro)
        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $intro }}</p>
    @endif
</div>
