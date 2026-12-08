<?php

namespace App\Http\Controllers;

use App\ContentStatus;
use App\Models\NewsTranslation;
use App\Models\PageTranslation;
use App\Models\ProductTranslation;
use Illuminate\Http\Response;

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
            foreach (['business', 'business.vannamei'] as $routeName) {
                $urls[] = ['loc' => route($routeName, ['locale' => $locale]), 'lastmod' => null];
            }

            $urls[] = [
                'loc' => route('privacy', ['locale' => $locale]),
                'lastmod' => now()->toAtomString(),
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

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
