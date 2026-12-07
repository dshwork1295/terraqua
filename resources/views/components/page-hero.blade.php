@props(['title', 'intro' => null, 'eyebrow' => null, 'current' => null])

<section class="relative overflow-hidden border-b border-line bg-surface-mist">
    <div class="pattern-grid-dark absolute inset-0 opacity-60" aria-hidden="true"></div>
    <div class="glow-teal absolute -right-24 -top-32 size-[26rem] rounded-full opacity-70" aria-hidden="true"></div>

    <div class="container-page relative py-12 sm:py-16 lg:py-20">
        @if ($current)
            <nav aria-label="Breadcrumb" class="hero-in mb-8">
                <ol class="inline-flex flex-wrap items-center gap-2 rounded-full border border-line bg-white/80 px-4 py-2 text-xs font-medium text-ink-muted shadow-sm backdrop-blur">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-brand-primary">Beranda</a></li>
                    <li aria-hidden="true" class="text-line">/</li>
                    <li><span class="text-brand-navy" aria-current="page">{{ $current }}</span></li>
                </ol>
            </nav>
        @endif

        @if ($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif
        <h1 class="hero-in hero-in-1 mt-4 max-w-3xl font-display text-4xl font-bold leading-[1.05] tracking-tight text-brand-navy sm:text-5xl lg:text-[3.5rem]">{{ $title }}</h1>
        @if ($intro)
            <p class="hero-in hero-in-2 mt-6 max-w-2xl text-lg leading-relaxed text-ink-muted">{{ $intro }}</p>
        @endif
    </div>
</section>
