<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\HomeSectionController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\SiteTextController;
use App\Http\Controllers\Admin\SubscriberController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:20,1');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::get('/', DashboardController::class)->name('home');
        Route::get('account', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('account', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('account/password', [ProfileController::class, 'password'])->name('profile.password');
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');

        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('products', ProductController::class)->except('show');
        Route::resource('orders', OrderController::class)->only(['index', 'show', 'update']);
        Route::post('orders/{order}/refund', [OrderController::class, 'refund'])->middleware('throttle:10,1')->name('orders.refund');
        Route::get('customers/export', [CustomerController::class, 'export'])->name('customers.export');
        Route::resource('customers', CustomerController::class);
        Route::patch('customers/{customer}/block', [CustomerController::class, 'block'])->name('customers.block');
        Route::post('customers/{customer}/reset-link', [CustomerController::class, 'resetLink'])->middleware('throttle:10,1')->name('customers.reset-link');
        Route::put('customers/{customer}/password', [CustomerController::class, 'password'])->name('customers.password');
        Route::post('messages/read-all', [ContactMessageController::class, 'readAll'])->name('messages.read-all');
        Route::resource('messages', ContactMessageController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::get('subscribers', [SubscriberController::class, 'index'])->name('subscribers.index');
        Route::get('subscribers/export', [SubscriberController::class, 'export'])->name('subscribers.export');
        Route::delete('subscribers/{subscriber}', [SubscriberController::class, 'destroy'])->name('subscribers.destroy');
        Route::get('pages', [PageController::class, 'index'])->name('pages.index');
        Route::get('pages/{page}/edit', [PageController::class, 'edit'])->name('pages.edit');
        Route::put('pages/{page}', [PageController::class, 'update'])->name('pages.update');
        Route::resource('blog', BlogPostController::class)->parameters(['blog' => 'post'])->except('show');

        Route::get('home-sections', [HomeSectionController::class, 'edit'])->name('home-sections.edit');
        Route::put('home-sections', [HomeSectionController::class, 'update'])->name('home-sections.update');

        Route::resource('banners', BannerController::class)->except('show');
        Route::resource('faqs', FaqController::class)->except('show');
        Route::get('website-text', [SiteTextController::class, 'edit'])->name('site-texts.edit');
        Route::put('website-text', [SiteTextController::class, 'update'])->name('site-texts.update');
    });
});
