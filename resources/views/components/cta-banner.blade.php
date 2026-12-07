@props(['heading' => null, 'body' => null, 'label' => null, 'url' => null])

@if ($heading || $body)
    <section class="bg-brand-navy text-white">
        <div class="mx-auto flex max-w-[80rem] flex-col gap-6 px-5 py-16 sm:px-8 lg:flex-row lg:items-center lg:justify-between lg:px-12">
            <div class="max-w-2xl">
                @if ($heading)
                    <h2 class="font-display text-3xl font-bold leading-tight sm:text-4xl">{{ $heading }}</h2>
                @endif
                @if ($body)
                    <p class="mt-4 text-base leading-relaxed text-white/80">{{ $body }}</p>
                @endif
            </div>
            @if ($label && $url)
                <a href="{{ $url }}" class="btn-primary shrink-0">{{ $label }}</a>
            @endif
        </div>
    </section>
@endif
