<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/operations', [PageController::class, 'operations'])->name('operations');
Route::get('/technology', [PageController::class, 'technology'])->name('technology');
Route::get('/sustainability', [PageController::class, 'sustainability'])->name('sustainability');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');

Route::get('/preview/pages/{translation}', [PageController::class, 'preview'])
    ->middleware(['signed', 'throttle:30,1'])
    ->name('preview.pages.show');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/robots.txt', RobotsController::class)->name('robots');
