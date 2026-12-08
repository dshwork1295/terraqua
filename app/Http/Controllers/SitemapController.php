<?php

namespace App\Http\Controllers;

use App\ContentStatus;
use App\Models\Document;
use App\Models\NewsArticle;
use App\Models\NewsTranslation;
use App\Models\PageTranslation;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\Vacancy;
use App\Models\VacancyTranslation;
use App\VacancyStatus;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const ROUTES = [
        'home' => 'home',
        'about' => 'about',
        'operations' => 'business.operations',
        'technology' => 'business.technology',
        'sustainability' => 'sustainability',
        'gallery' => 'gallery',
        'contact' => 'contact',
    ];

    public function __invoke(): Response
    {
        $pageUpdated = $this->updatedAt(PageTranslation::query()->max('updated_at'));
        $productUpdated = $this->updatedAt(Product::query()->max('updated_at'));
        $newsUpdated = $this->updatedAt(NewsArticle::query()->max('updated_at'));
        $vacancyUpdated = $this->updatedAt(Vacancy::query()->max('updated_at'));
        $documentUpdated = $this->updatedAt(Document::query()->max('updated_at'));

        $translations = PageTranslation::query()
            ->published()
            ->whereHas('page', function ($query): void {
                $query->where('status', ContentStatus::Published)
                    ->whereIn('page_key', array_keys(self::ROUTES));
            })
            ->with('page')
            ->get()
            ->sortBy(fn (PageTranslation $translation): string => (string) $translation->page?->page_key.$translation->locale);

        $urls = $translations->map(fn (PageTranslation $translation): array => [
            'loc' => route(self::ROUTES[$translation->page->page_key], ['locale' => $translation->locale]),
            'lastmod' => $translation->updated_at?->toAtomString(),
        ])->values()->all();

        foreach (array_keys(config('terraqua.locales')) as $locale) {
            foreach ([
                'business' => $productUpdated,
                'business.vannamei' => $productUpdated,
                'products.index' => $productUpdated,
                'news.index' => $newsUpdated,
                'jobs.index' => $vacancyUpdated,
                'downloads.index' => $documentUpdated,
                'partnership' => $pageUpdated,
            ] as $routeName => $lastmod) {
                $urls[] = ['loc' => route($routeName, ['locale' => $locale]), 'lastmod' => $lastmod];
            }

            $urls[] = [
                'loc' => route('privacy', ['locale' => $locale]),
                'lastmod' => $pageUpdated,
            ];
        }

        $products = ProductTranslation::query()
            ->published()
            ->whereHas('product', fn ($query) => $query->where('status', ContentStatus::Published))
            ->get();

        foreach ($products as $product) {
            $urls[] = [
                'loc' => route('products.show', ['locale' => $product->locale, 'product' => $product->slug]),
                'lastmod' => $product->updated_at?->toAtomString(),
            ];
        }

        $articles = NewsTranslation::query()
            ->published()
            ->whereHas('article', fn ($query) => $query->published())
            ->get();

        foreach ($articles as $article) {
            $urls[] = [
                'loc' => route('news.show', ['locale' => $article->locale, 'article' => $article->slug]),
                'lastmod' => $article->updated_at?->toAtomString(),
            ];
        }

        $vacancies = VacancyTranslation::query()
            ->where('status', ContentStatus::Published)
            ->whereHas('vacancy', fn ($query) => $query
                ->where('status', VacancyStatus::Published)
                ->where(fn ($inner) => $inner->whereNull('close_at')->orWhere('close_at', '>=', now())))
            ->get();

        foreach ($vacancies as $vacancy) {
            $urls[] = [
                'loc' => route('jobs.show', ['locale' => $vacancy->locale, 'slug' => $vacancy->slug]),
                'lastmod' => $vacancy->updated_at?->toAtomString(),
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function updatedAt(?string $value): string
    {
        return $value
            ? Carbon::parse($value)->toAtomString()
            : now()->toAtomString();
    }
}
