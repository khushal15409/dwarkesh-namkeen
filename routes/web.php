<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/index.html', [HomeController::class, 'index']);

Route::get('/{slug}.html', [PageController::class, 'show'])
    ->where('slug', '[a-z0-9-]+')
    ->name('page');

Route::fallback([PageController::class, 'notFound']);
