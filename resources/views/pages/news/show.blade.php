@push('head')
    <script type="application/ld+json" @if (isset($cspNonce)) nonce="{{ $cspNonce }}" @endif>
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'NewsArticle',
            '@id' => url()->current().'#article',
            'headline' => $translation->title,
            'description' => $translation->excerpt,
            'image' => [$article->cover?->url() ?? asset('images/terraqua/og-default.jpg')],
            'datePublished' => $article->published_at?->toAtomString(),
            'dateModified' => $translation->updated_at?->toAtomString(),
            'author' => ['@type' => 'Organization', 'name' => 'Terraqua', '@id' => url('/').'/#organization'],
            'publisher' => ['@id' => url('/').'/#organization'],
            'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => url()->current()],
            'articleSection' => $article->category?->nameFor(app()->getLocale()),
            'keywords' => $article->tags->map(fn ($tag): string => $tag->nameFor(app()->getLocale()))->implode(', '),
            'inLanguage' => app()->getLocale(),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="$translation->title"
        :intro="$translation->excerpt"
        :eyebrow="__('site.news_detail')"
        :current="$translation->title"
    />

    <section class="section">
        <div class="container-page">
            <div class="mx-auto max-w-3xl">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ink-muted">
                    @if ($article->category)
                        <a href="{{ route('news.index', ['category' => $article->category->slug]) }}" class="font-semibold text-brand-teal hover:text-brand-primary">{{ $article->category->nameFor(app()->getLocale()) }}</a>
                    @endif
                    <time datetime="{{ $article->published_at?->setTimezone(config('app.display_timezone'))->toAtomString() }}">{{ $article->published_at?->setTimezone(config('app.display_timezone'))->translatedFormat('d M Y') }}</time>
                    @if ($article->is_official)
                        <span class="rounded bg-brand-primary/10 px-2 py-0.5 font-semibold text-brand-primary">{{ __('site.official') }}</span>
                    @endif
                </div>

                <x-media-image :media="$article->cover" :alt="$translation->title" class="mt-6 aspect-[16/9] w-full rounded object-cover" />

                <div class="mt-8 space-y-5 text-base leading-relaxed text-ink-muted">
                    {!! nl2br(e($translation->content)) !!}
                </div>

                @if ($article->tags->isNotEmpty())
                    <ul class="mt-10 flex flex-wrap gap-2">
                        @foreach ($article->tags as $tag)
                            <li class="rounded border border-line px-3 py-1 text-xs text-ink-muted">{{ $tag->nameFor(app()->getLocale()) }}</li>
                        @endforeach
                    </ul>
                @endif

                <a href="{{ route('news.index') }}" class="link-arrow mt-10">{{ __('site.back_to_news') }}</a>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-line bg-surface-mist">
            <div class="container-page py-16">
                <h2 class="font-display text-2xl font-bold text-brand-navy">{{ __('site.related') }}</h2>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    @foreach ($related as $item)
                        <article>
                            <a href="{{ route('news.show', ['article' => $item->slug]) }}" class="block overflow-hidden rounded">
                                <x-media-image :media="$item->article?->cover" :alt="$item->title" class="aspect-[16/10] w-full object-cover" />
                            </a>
                            <p class="mt-3 text-xs text-ink-muted">{{ $item->article?->published_at?->setTimezone(config('app.display_timezone'))->translatedFormat('d M Y') }}</p>
                            <h3 class="mt-1 font-display text-base font-semibold text-brand-navy">
                                <a href="{{ route('news.show', ['article' => $item->slug]) }}" class="transition-colors hover:text-brand-primary">{{ $item->title }}</a>
                            </h3>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
