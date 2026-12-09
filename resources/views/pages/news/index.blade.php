<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :meta-robots="$metaRobots ?? null" :alternates="$alternates">
    <x-page-hero
        photo="hero-tambak.webp"
        :title="__('profile.media')"
        :intro="__('site.news_intro')"
        :eyebrow="__('site.news')"
        :current="$title"
    />

    <section class="section">
        <div class="container-page">
            <nav class="mb-5 flex flex-wrap gap-3" aria-label="{{ __('profile.media') }}">
                <a href="{{ route('news.index') }}" class="btn-primary rounded-full" aria-current="page">{{ __('site.news') }}</a>
                <a href="{{ route('gallery') }}" class="btn-secondary rounded-full">{{ __('site.gallery') }}</a>
            </nav>
            <form method="GET" action="{{ route('news.index') }}" class="flex flex-col gap-3 rounded border border-line bg-white p-4 sm:flex-row sm:items-center">
                <label for="news-search" class="sr-only">{{ __('site.search') }}</label>
                <input
                    id="news-search"
                    type="search"
                    name="q"
                    value="{{ $search }}"
                    placeholder="{{ __('site.search') }}…"
                    class="min-h-11 flex-1 rounded border border-line px-4 text-sm text-ink placeholder:text-ink-muted/60 focus:border-brand-teal focus:outline-none"
                >
                <label for="news-category" class="sr-only">{{ __('site.category') }}</label>
                <select id="news-category" name="category" class="min-h-11 rounded border border-line px-3 text-sm text-ink sm:w-48">
                    <option value="">{{ __('site.all') }} — {{ __('site.category') }}</option>
                    @foreach ($categories as $item)
                        <option value="{{ $item->slug }}" @selected($selectedCategory === $item->slug)>{{ $item->nameFor(app()->getLocale()) }}</option>
                    @endforeach
                </select>
                <label for="news-year" class="sr-only">{{ __('site.year') }}</label>
                <select id="news-year" name="year" class="min-h-11 rounded border border-line px-3 text-sm text-ink sm:w-48">
                    <option value="">{{ __('site.all') }} — {{ __('site.year') }}</option>
                    @foreach ($years as $item)
                        <option value="{{ $item }}" @selected($selectedYear === (int) $item)>{{ $item }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn-primary shrink-0">{{ __('site.search') }}</button>
            </form>

            @if ($articles->isNotEmpty())
                <div class="mt-10 grid gap-x-6 gap-y-10 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $item)
                        @php($article = $item->article)
                        <article class="group flex h-full flex-col" data-reveal style="--reveal-delay: {{ $loop->index * 60 }}ms">
                            <a href="{{ route('news.show', ['article' => $item->slug]) }}" class="block overflow-hidden rounded">
                                <x-media-image
                                    :media="$article->cover"
                                    :alt="$item->title"
                                    class="aspect-[16/10] w-full object-cover transition duration-300 group-hover:scale-[1.02]"
                                />
                            </a>
                            <div class="mt-4 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ink-muted">
                                @if ($article->category)
                                    <span class="font-semibold text-brand-teal">{{ $article->category->nameFor(app()->getLocale()) }}</span>
                                @endif
                                <time datetime="{{ $article->published_at?->setTimezone(config('app.display_timezone'))->toAtomString() }}">{{ $article->published_at?->setTimezone(config('app.display_timezone'))->translatedFormat('d M Y') }}</time>
                                @if ($article->is_official)
                                    <span class="rounded bg-brand-primary/10 px-2 py-0.5 font-semibold text-brand-primary">{{ __('site.official') }}</span>
                                @endif
                            </div>
                            <h2 class="mt-2 font-display text-xl font-semibold leading-snug text-brand-navy">
                                <a href="{{ route('news.show', ['article' => $item->slug]) }}" class="transition-colors hover:text-brand-primary">{{ $item->title }}</a>
                            </h2>
                            @if ($item->excerpt)
                                <p class="mt-2 flex-1 text-sm leading-relaxed text-ink-muted">{{ $item->excerpt }}</p>
                            @endif
                            <a href="{{ route('news.show', ['article' => $item->slug]) }}" class="link-arrow mt-4">{{ __('site.read_article') }}</a>
                        </article>
                    @endforeach
                </div>

                <div class="mt-12">
                    {{ $articles->links() }}
                </div>
            @else
                <p class="mt-10 rounded border border-dashed border-line bg-surface-mist p-8 text-sm text-ink-muted">{{ __('site.no_results') }}</p>
            @endif
        </div>
    </section>
</x-layouts.app>
