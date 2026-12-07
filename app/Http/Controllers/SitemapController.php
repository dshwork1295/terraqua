<?php

namespace App\Http\Controllers;

use App\ContentStatus;
use App\Models\PageTranslation;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const ROUTES = [
        'home' => 'home',
        'about' => 'about',
        'operations' => 'operations',
        'technology' => 'technology',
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
            $urls[] = [
                'loc' => route('privacy', ['locale' => $locale]),
                'lastmod' => now()->toAtomString(),
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
