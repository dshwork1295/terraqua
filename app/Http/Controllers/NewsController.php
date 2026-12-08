<?php

namespace App\Http\Controllers;

use App\ContentStatus;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\NewsTranslation;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(Request $request): View
    {
        $locale = app()->getLocale();
        $search = trim((string) $request->query('q'));
        $category = trim((string) $request->query('category'));
        $year = (int) $request->query('year');

        $query = NewsTranslation::query()
            ->published()
            ->where('locale', $locale)
            ->whereHas('article', fn ($article) => $article->published())
            ->join('news_articles', 'news_articles.id', '=', 'news_translations.article_id')
            ->select('news_translations.*')
            ->with(['article.category', 'article.cover'])
            ->orderByDesc('news_articles.published_at');

        if ($search !== '') {
            $query->where(function ($inner) use ($search): void {
                $inner->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($category !== '') {
            $query->whereHas('article.category', fn ($inner) => $inner->where('slug', $category));
        }

        if ($year > 0) {
            $query->whereYear('news_articles.published_at', $year);
        }

        $articles = $query->paginate(9)->withQueryString();

        $categories = NewsCategory::query()
            ->withCount(['articles' => fn ($inner) => $inner->where('status', ContentStatus::Published)])
            ->orderBy('sort_order')
            ->get();

        $years = NewsArticle::query()
            ->published()
            ->whereNotNull('published_at')
            ->selectRaw('YEAR(published_at) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('pages.news.index', [
            'settings' => SiteSetting::current(),
            'articles' => $articles,
            'categories' => $categories,
            'years' => $years,
            'search' => $search,
            'selectedCategory' => $category,
            'selectedYear' => $year,
            'title' => __('site.news'),
            'metaTitle' => __('site.news').' — '.SiteSetting::current()->site_name,
            'metaDescription' => __('site.news_meta'),
            'metaRobots' => ($search !== '' || $category !== '' || $year > 0) ? 'noindex, follow' : null,
            'alternates' => [
                'id' => route('news.index', ['locale' => 'id']),
                'en' => route('news.index', ['locale' => 'en']),
            ],
        ]);
    }

    public function show(string $locale, string $article): View
    {
        $translation = NewsTranslation::query()
            ->published()
            ->where('locale', app()->getLocale())
            ->where('slug', $article)
            ->whereHas('article', fn ($query) => $query->published())
            ->with(['article.category', 'article.cover', 'article.tags', 'article.author'])
            ->firstOrFail();

        $alternates = NewsTranslation::query()
            ->published()
            ->where('article_id', $translation->article_id)
            ->get()
            ->mapWithKeys(fn (NewsTranslation $alternate): array => [
                $alternate->locale => route('news.show', ['locale' => $alternate->locale, 'article' => $alternate->slug]),
            ])
            ->all();

        $related = NewsTranslation::query()
            ->published()
            ->where('locale', app()->getLocale())
            ->where('article_id', '!=', $translation->article_id)
            ->whereHas('article', function ($query) use ($translation): void {
                $query->published()
                    ->when($translation->article->category_id, fn ($inner) => $inner->where('category_id', $translation->article->category_id));
            })
            ->with(['article.category', 'article.cover'])
            ->limit(3)
            ->get();

        return view('pages.news.show', [
            'settings' => SiteSetting::current(),
            'translation' => $translation,
            'article' => $translation->article,
            'related' => $related,
            'title' => $translation->title,
            'metaTitle' => $translation->meta_title ?? $translation->title,
            'metaDescription' => $translation->meta_description ?? $translation->excerpt,
            'alternates' => $alternates,
        ]);
    }
}
