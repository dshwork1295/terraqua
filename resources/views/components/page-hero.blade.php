@props(['title', 'intro' => null, 'eyebrow' => null, 'current' => null])

<section class="border-b border-line bg-surface-mist">
    <div class="mx-auto max-w-[80rem] px-5 py-12 sm:px-8 sm:py-16 lg:px-12">
        @if ($current)
            <nav aria-label="Breadcrumb" class="mb-6">
                <ol class="flex flex-wrap items-center gap-2 text-sm text-ink-muted">
                    <li><a href="{{ route('home') }}" class="underline-offset-4 hover:text-brand-primary hover:underline">Beranda</a></li>
                    <li aria-hidden="true">/</li>
                    <li><span aria-current="page">{{ $current }}</span></li>
                </ol>
            </nav>
        @endif

        @if ($eyebrow)
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-teal">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-3 max-w-3xl font-display text-4xl font-bold leading-[1.1] text-brand-navy sm:text-5xl">{{ $title }}</h1>
        @if ($intro)
            <p class="mt-5 max-w-2xl text-lg leading-relaxed text-ink-muted">{{ $intro }}</p>
        @endif
    </div>
</section>
