<?php

use App\Http\Controllers\ApplicationCvController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DownloadsController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PartnershipController;
use App\Http\Controllers\PrivateFileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/'.config('terraqua.default_locale'), 301);

Route::prefix('{locale}')
    ->whereIn('locale', array_keys(config('terraqua.locales')))
    ->middleware(SetLocale::class)
    ->group(function (): void {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/operations', [PageController::class, 'operations'])->name('operations');
        Route::get('/technology', [PageController::class, 'technology'])->name('technology');
        Route::get('/our-business', [PageController::class, 'business'])->name('business');
        Route::get('/our-business/operations', [PageController::class, 'operations'])->name('business.operations');
        Route::get('/our-business/technology-quality', [PageController::class, 'technology'])->name('business.technology');
        Route::get('/our-business/vannamei-shrimp', [ProductController::class, 'index'])->name('business.vannamei');
        Route::get('/sustainability', [PageController::class, 'sustainability'])->name('sustainability');
        Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');
        Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

        Route::get('/business/products', [ProductController::class, 'index'])->name('products.index');
        Route::get('/business/products/{product}', [ProductController::class, 'show'])->name('products.show');

        Route::get('/partnership', [PartnershipController::class, 'show'])->name('partnership');
        Route::post('/partnership', [PartnershipController::class, 'store'])->middleware('throttle:10,1')->name('partnership.store');
        Route::get('/partnership/received/{reference}', [PartnershipController::class, 'received'])->name('partnership.success');

        Route::get('/contact/complaints', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/contact/complaints', [ComplaintController::class, 'store'])->middleware('throttle:5,1')->name('complaints.store');
        Route::get('/contact/complaints/received', [ComplaintController::class, 'received'])->name('complaints.received');
        Route::get('/contact/complaints/track', [ComplaintController::class, 'trackForm'])->name('complaints.track');
        Route::post('/contact/complaints/track', [ComplaintController::class, 'track'])->middleware('throttle:10,1')->name('complaints.track.submit');

        Route::get('/careers/received', [JobController::class, 'received'])->name('jobs.received');
        Route::get('/careers', [JobController::class, 'index'])->name('jobs.index');
        Route::get('/careers/{slug}', [JobController::class, 'show'])->name('jobs.show');
        Route::get('/careers/{slug}/apply', [JobController::class, 'apply'])->name('jobs.apply');
        Route::post('/careers/{slug}/apply', [JobController::class, 'store'])->middleware('throttle:5,1')->name('jobs.store');

        Route::get('/downloads', [DownloadsController::class, 'index'])->name('downloads.index');
        Route::get('/downloads/{document}', [DownloadsController::class, 'download'])->name('downloads.download');

        Route::get('/media/news', [NewsController::class, 'index'])->name('news.index');
        Route::get('/media/news/{article}', [NewsController::class, 'show'])->name('news.show');
    });

Route::get('/preview/pages/{translation}', [PageController::class, 'preview'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('preview.pages.show');

Route::get('/login', fn () => redirect('/admin/login'))->name('login');

Route::get('/admin/private-files/{attachment}', PrivateFileController::class)
    ->middleware('auth')
    ->name('private-files.show');

Route::get('/admin/applications/{application}/cv', ApplicationCvController::class)
    ->middleware('auth')
    ->name('applications.cv');

Route::get('/admin/exports/inquiries', [ExportController::class, 'inquiries'])
    ->middleware('auth')
    ->name('exports.inquiries');

Route::get('/admin/exports/applications', [ExportController::class, 'applications'])
    ->middleware('auth')
    ->name('exports.applications');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
