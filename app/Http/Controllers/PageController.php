<?php

namespace App\Http\Controllers;

use App\ContentStatus;
use App\MediaVisibility;
use App\Models\FarmingStep;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use App\Models\NewsTranslation;
use App\Models\PageTranslation;
use App\Models\Product;
use App\Models\SiteSetting;
use App\ScanStatus;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function home(): View
    {
        return $this->renderPage('home', galleryLimit: 3);
    }

    public function about(): View
    {
        return $this->renderPage('about');
    }

    public function operations(): View
    {
        return $this->renderPage('operations');
    }

    public function business(): View
    {
        return view('pages.business', [
            'settings' => SiteSetting::current(),
            'alternates' => collect(array_keys(config('terraqua.locales')))
                ->mapWithKeys(fn (string $locale): array => [$locale => route('business', ['locale' => $locale])])
                ->all(),
        ]);
    }

    public function technology(): View
    {
        return $this->renderPage('technology');
    }

    public function sustainability(): View
    {
        return $this->renderPage('sustainability');
    }

    public function gallery(): View
    {
        return $this->renderPage('gallery');
    }

    public function contact(): View
    {
        return $this->renderPage('contact');
    }

    public function privacy(): View
    {
        $locale = app()->getLocale();

        return view("pages.privacy.{$locale}", [
            'settings' => SiteSetting::current(),
            'alternates' => [
                'id' => route('privacy', ['locale' => 'id']),
                'en' => route('privacy', ['locale' => 'en']),
            ],
        ]);
    }

    public function preview(PageTranslation $translation): Response
    {
        $translation->load(['page', 'ogMedia']);

        App::setLocale($translation->locale);
        URL::defaults(['locale' => $translation->locale]);

        return response()
            ->view("pages.{$translation->page->page_key}", $this->viewData($translation, preview: true))
            ->header('Cache-Control', 'no-store, private')
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    private function renderPage(string $key, ?int $galleryLimit = null): View
    {
        $translation = PageTranslation::query()
            ->where('locale', app()->getLocale())
            ->where('status', ContentStatus::Published)
            ->whereHas('page', function (Builder $query) use ($key): void {
                $query->where('page_key', $key)->where('status', ContentStatus::Published);
            })
            ->with(['page', 'ogMedia'])
            ->firstOrFail();

        return view("pages.{$key}", $this->viewData($translation, galleryLimit: $galleryLimit));
    }

    /**
     * @return array<string, mixed>
     */
    private function viewData(PageTranslation $translation, bool $preview = false, ?int $galleryLimit = null): array
    {
        $blocks = $translation->blocks ?? [];
        $key = $translation->page->page_key;
        $selectedAlbum = $key === 'gallery' ? $this->selectedAlbum() : null;

        return [
            'settings' => SiteSetting::current(),
            'translation' => $translation,
            'page' => $translation->page,
            'blocks' => $blocks,
            'media' => $this->mediaIn($blocks),
            'galleryItems' => match ($key) {
                'home' => $this->galleryItems($galleryLimit),
                'gallery' => $this->galleryItems(albumId: $selectedAlbum?->id),
                default => collect(),
            },
            'albums' => $key === 'gallery' ? $this->albums() : collect(),
            'selectedAlbum' => $selectedAlbum,
            'farmingSteps' => $key === 'operations' ? $this->farmingSteps() : collect(),
            'products' => $key === 'home' ? $this->featuredProducts() : collect(),
            'latestNews' => $key === 'home' ? $this->latestNews() : collect(),
            'alternates' => $this->alternates($translation, $key),
            'preview' => $preview,
        ];
    }

    /**
     * @return Collection<int, FarmingStep>
     */
    private function farmingSteps(): Collection
    {
        return FarmingStep::query()
            ->published()
            ->whereHas('translations', fn (Builder $query) => $query
                ->where('locale', app()->getLocale())
                ->where('status', ContentStatus::Published))
            ->with(['translation', 'media'])
            ->get();
    }

    /**
     * @return Collection<int, Product>
     */
    private function featuredProducts(): Collection
    {
        return Product::query()
            ->published()
            ->whereHas('translations', fn (Builder $query) => $query
                ->where('locale', app()->getLocale())
                ->where('status', ContentStatus::Published))
            ->with('translation')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();
    }

    /**
     * @return Collection<int, NewsTranslation>
     */
    private function latestNews(): Collection
    {
        return NewsTranslation::query()
            ->published()
            ->where('locale', app()->getLocale())
            ->whereHas('article', fn (Builder $query) => $query->published())
            ->with(['article.category', 'article.cover'])
            ->get()
            ->sortByDesc(fn (NewsTranslation $translation) => $translation->article?->published_at)
            ->take(3)
            ->values();
    }

    /**
     * @return Collection<int, GalleryAlbum>
     */
    private function albums(): Collection
    {
        return GalleryAlbum::query()
            ->published()
            ->whereHas('translations', fn (Builder $query) => $query
                ->where('locale', app()->getLocale())
                ->where('status', ContentStatus::Published))
            ->with(['translation', 'cover'])
            ->withCount('items')
            ->orderBy('sort_order')
            ->get();
    }

    private function selectedAlbum(): ?GalleryAlbum
    {
        $slug = (string) request()->query('album');

        if ($slug === '') {
            return null;
        }

        return GalleryAlbum::query()
            ->published()
            ->whereHas('translations', fn (Builder $query) => $query
                ->where('locale', app()->getLocale())
                ->where('slug', $slug))
            ->first();
    }

    /**
     * @return array<string, string>
     */
    private function alternates(PageTranslation $translation, string $key): array
    {
        $routeName = match ($key) {
            'operations', 'technology' => 'business.'.$key,
            default => $key,
        };

        return PageTranslation::query()
            ->where('page_id', $translation->page_id)
            ->where('status', ContentStatus::Published)
            ->get()
            ->mapWithKeys(fn (PageTranslation $alternate): array => [
                $alternate->locale => route($routeName, ['locale' => $alternate->locale]),
            ])
            ->all();
    }

    /**
     * @return Collection<int, GalleryItem>
     */
    private function galleryItems(?int $limit = null, ?string $albumId = null): Collection
    {
        return GalleryItem::query()
            ->published()
            ->whereHas('media', function (Builder $query): void {
                $query->where('visibility', MediaVisibility::Public)
                    ->where('scan_status', '!=', ScanStatus::Quarantined);
            })
            ->when($albumId, fn (Builder $query) => $query->where('album_id', $albumId))
            ->with('media')
            ->when($limit, fn (Builder $query) => $query->limit($limit))
            ->get();
    }

    /**
     * Collect media referenced by block fields such as image_id or og_media_id.
     *
     * @param  array<string, mixed>  $blocks
     * @return Collection<string, MediaAsset>
     */
    private function mediaIn(array $blocks): Collection
    {
        $ids = [];

        array_walk_recursive($blocks, function (mixed $value, string|int $field) use (&$ids): void {
            if (is_string($field) && str_ends_with($field, '_id') && is_string($value) && Str::isUuid($value)) {
                $ids[] = $value;
            }
        });

        if ($ids === []) {
            return collect();
        }

        return MediaAsset::query()
            ->whereIn('id', array_unique($ids))
            ->where('visibility', MediaVisibility::Public)
            ->where('scan_status', '!=', ScanStatus::Quarantined)
            ->get()
            ->keyBy('id');
    }
}
