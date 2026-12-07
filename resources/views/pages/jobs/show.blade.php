<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="$translation->title"
        :intro="$translation->summary"
        :eyebrow="$vacancy->department.' · '.$vacancy->location"
        :current="$translation->title"
    />

    <section class="section">
        <div class="container-page grid gap-12 lg:grid-cols-[1fr_20rem] lg:gap-20">
            <article class="max-w-2xl space-y-8 text-sm leading-relaxed text-ink-muted">
                @if ($translation->responsibilities)
                    <section>
                        <h2 class="font-display text-xl font-semibold text-brand-navy">{{ __('site.responsibilities') }}</h2>
                        <div class="mt-3">{!! nl2br(e($translation->responsibilities)) !!}</div>
                    </section>
                @endif

                @if ($translation->qualifications)
                    <section>
                        <h2 class="font-display text-xl font-semibold text-brand-navy">{{ __('site.qualifications') }}</h2>
                        <div class="mt-3">{!! nl2br(e($translation->qualifications)) !!}</div>
                    </section>
                @endif

                @if ($translation->instructions)
                    <section>
                        <h2 class="font-display text-xl font-semibold text-brand-navy">{{ __('site.instructions') }}</h2>
                        <div class="mt-3">{!! nl2br(e($translation->instructions)) !!}</div>
                    </section>
                @endif

                <a href="{{ route('jobs.index') }}" class="link-arrow">{{ __('site.back_to_jobs') }}</a>
            </article>

            <aside class="h-fit rounded border border-line bg-surface-mist p-6 text-sm">
                <dl class="space-y-4">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.department') }}</dt>
                        <dd class="mt-1 text-ink">{{ $vacancy->department }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.location') }}</dt>
                        <dd class="mt-1 text-ink">{{ $vacancy->location }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.employment_type') }}</dt>
                        <dd class="mt-1 text-ink">{{ $vacancy->employment_type }}</dd>
                    </div>
                    @if ($vacancy->close_at)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.open_until') }}</dt>
                            <dd class="mt-1 text-ink">{{ $vacancy->close_at->translatedFormat('d M Y') }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($vacancy->isOpen())
                    <a href="{{ route('jobs.apply', ['slug' => $translation->slug]) }}" class="btn-primary mt-6 w-full">{{ __('site.apply_now') }}</a>
                @else
                    <p class="mt-6 rounded bg-brand-navy/5 px-4 py-3 text-center text-sm font-semibold text-brand-navy">{{ __('site.closed') }}</p>
                @endif
            </aside>
        </div>
    </section>
</x-layouts.app>
