<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="__('site.careers')"
        :intro="__('site.careers_intro')"
        :eyebrow="__('site.careers')"
        :current="__('site.careers')"
    />

    <section class="section">
        <div class="container-page">
            @if ($vacancies->isNotEmpty())
                <ul class="divide-y divide-line rounded border border-line bg-white">
                    @foreach ($vacancies as $vacancy)
                        @php($translation = $vacancy->translation)
                        <li class="flex flex-col gap-4 p-6 sm:flex-row sm:items-center sm:justify-between" data-reveal>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-teal">
                                    {{ $vacancy->department }} · {{ $vacancy->location }}
                                </p>
                                <h2 class="mt-1 font-display text-xl font-semibold text-brand-navy">
                                    <a href="{{ route('jobs.show', ['slug' => $translation?->slug]) }}" class="transition-colors hover:text-brand-primary">{{ $translation?->title }}</a>
                                </h2>
                                @if ($translation?->summary)
                                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-muted">{{ $translation->summary }}</p>
                                @endif
                                <p class="mt-2 text-xs text-ink-muted">
                                    {{ $vacancy->employment_type }}
                                    @if ($vacancy->close_at)
                                        · {{ __('site.open_until') }} {{ $vacancy->close_at->translatedFormat('d M Y') }}
                                    @endif
                                </p>
                            </div>
                            <a href="{{ route('jobs.apply', ['slug' => $translation?->slug]) }}" class="btn-primary shrink-0">{{ __('site.apply') }}</a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="rounded border border-dashed border-line bg-surface-mist p-8 text-sm text-ink-muted">{{ __('site.no_jobs') }}</p>
            @endif
        </div>
    </section>
</x-layouts.app>
