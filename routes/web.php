<?php

use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnershipController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/'.config('terraqua.default_locale'));

Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('terraqua.locales')))
    ->middleware(SetLocale::class)
    ->group(function (): void {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/operations', [PageController::class, 'operations'])->name('operations');
        Route::get('/technology', [PageController::class, 'technology'])->name('technology');
        Route::get('/sustainability', [PageController::class, 'sustainability'])->name('sustainability');
        Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');
        Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

        Route::get('/business/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/business/products/{product}', [ProductController::class, 'show'])->name('products.show');

        Route::get('/partnership', [PartnershipController::class, 'show'])->name('partnership');
        Route::post('/partnership', [PartnershipController::class, 'store'])->middleware('throttle:10,1')->name('partnership.store');
        Route::get('/partnership/received/{reference}', [PartnershipController::class, 'received'])->name('partnership.success');

        Route::get('/media/news', [NewsController::class, 'index'])->name('news.index');
        Route::get('/media/news/{article}', [NewsController::class, 'show'])->name('news.show');
    });

Route::get('/preview/pages/{translation}', [PageController::class, 'preview'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('preview.pages.show');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
