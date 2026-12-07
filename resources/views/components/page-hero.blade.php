@props(['title', 'intro' => null, 'eyebrow' => null, 'current' => null])

<section class="border-b border-line bg-surface-mist">
    <div class="container-page py-12 sm:py-16 lg:py-20">
        @if ($current)
            <nav aria-label="Breadcrumb" class="hero-in mb-8">
                <ol class="flex flex-wrap items-center gap-2 text-xs font-medium text-ink-muted">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-brand-primary">{{ __('site.home') }}</a></li>
                    <li aria-hidden="true">/</li>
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
