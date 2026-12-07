@props(['heading' => null, 'body' => null, 'label' => null, 'url' => null])

@if ($heading || $body)
    <section class="relative overflow-hidden border-t border-white/10 bg-brand-navy text-white">
        <div class="pattern-grid absolute inset-0 opacity-50" aria-hidden="true"></div>
        <div class="glow-teal absolute -left-24 top-0 size-[26rem] rounded-full" aria-hidden="true"></div>
        <div class="glow-primary absolute -right-20 bottom-0 size-[24rem] rounded-full" aria-hidden="true"></div>

        <div class="container-page relative flex flex-col gap-8 py-16 sm:py-20 lg:flex-row lg:items-center lg:justify-between">
            <div class="max-w-2xl">
                @if ($heading)
                    <h2 class="font-display text-3xl font-bold leading-[1.1] tracking-tight text-white sm:text-4xl lg:text-5xl">{{ $heading }}</h2>
                @endif
                @if ($body)
                    <p class="mt-5 text-base leading-relaxed text-white/70 sm:text-lg">{{ $body }}</p>
                @endif
            </div>
            @if ($label && $url)
                <a href="{{ $url }}" class="btn-primary shrink-0 bg-white text-brand-navy shadow-none hover:bg-brand-cyan">
                    {{ $label }}
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                    </svg>
                </a>
            @endif
        </div>
    </section>
@endif
