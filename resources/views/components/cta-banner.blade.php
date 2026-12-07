@props(['heading' => null, 'body' => null, 'label' => null, 'url' => null])

@if ($heading || $body)
    <section class="bg-brand-primary text-white">
        <div class="container-page flex flex-col gap-8 py-16 sm:py-20 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                @if ($heading)
                    <h2 class="font-display text-3xl font-bold leading-[1.1] tracking-tight text-white sm:text-4xl lg:text-5xl">{{ $heading }}</h2>
                @endif
                @if ($body)
                    <p class="mt-5 text-base leading-relaxed text-white/80 sm:text-lg">{{ $body }}</p>
                @endif
            </div>
            @if ($label && $url)
                <a href="{{ $url }}" class="btn-primary shrink-0 bg-white text-brand-navy hover:bg-brand-cyan">
                    {{ $label }}
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                    </svg>
                </a>
            @endif
        </div>
    </section>
@endif
