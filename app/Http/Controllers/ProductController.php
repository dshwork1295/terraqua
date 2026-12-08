<?php

namespace App\Http\Controllers;

use App\ContentStatus;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\SiteSetting;
use Illuminate\Contracts\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $isVannameiPage = request()->routeIs('business.vannamei');
        $routeName = $isVannameiPage ? 'business.vannamei' : 'products.index';
        $title = __($isVannameiPage ? 'profile.pillars.vannamei.title' : 'site.products');
        $description = __($isVannameiPage ? 'profile.vannamei_intro' : 'site.products_intro');
        $settings = SiteSetting::current();

        $products = Product::query()
            ->published()
            ->whereHas('translations', fn ($query) => $query->where('locale', app()->getLocale())->where('status', ContentStatus::Published))
            ->with('translation')
            ->orderBy('sort_order')
            ->get();

        return view('pages.products.index', [
            'settings' => $settings,
            'products' => $products,
            'title' => $title,
            'metaTitle' => $title.' — '.$settings->site_name,
            'metaDescription' => $description,
            'isVannameiPage' => $isVannameiPage,
            'alternates' => [
                'id' => route($routeName, ['locale' => 'id']),
                'en' => route($routeName, ['locale' => 'en']),
            ],
        ]);
    }

    public function show(string $locale, string $product): View
    {
        logger('product-show', ['locale' => app()->getLocale(), 'product' => $product]);
        $translation = ProductTranslation::query()
            ->published()
            ->where('locale', app()->getLocale())
            ->where('slug', $product)
            ->whereHas('product', fn ($query) => $query->where('status', ContentStatus::Published))
            ->with('product')
            ->firstOrFail();

        $alternates = $translation->product->translations()
            ->where('status', ContentStatus::Published)
            ->get()
            ->mapWithKeys(fn (ProductTranslation $alternate): array => [
                $alternate->locale => route('products.show', ['locale' => $alternate->locale, 'product' => $alternate->slug]),
            ])
            ->all();

        $related = Product::query()
            ->published()
            ->whereKeyNot($translation->product_id)
            ->whereHas('translations', fn ($query) => $query->where('locale', app()->getLocale())->where('status', ContentStatus::Published))
            ->with('translation')
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        return view('pages.products.show', [
            'settings' => SiteSetting::current(),
            'translation' => $translation,
            'product' => $translation->product,
            'related' => $related,
            'title' => $translation->name,
            'metaTitle' => $translation->meta_title ?? $translation->name,
            'metaDescription' => $translation->meta_description ?? null,
            'alternates' => $alternates,
        ]);
    }
}
