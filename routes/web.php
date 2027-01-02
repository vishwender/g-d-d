<?php

use App\Website\Http\Controllers\SitemapController;
use App\Website\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

Route::get('robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

require __DIR__.'/website/public.php';
require __DIR__.'/website/auth.php';
require __DIR__.'/website/member.php';

// Inside the web group, so the 404 page knows the site and the signed-in member.
Route::fallback(fn () => abort(404));
