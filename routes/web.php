<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RazorpayWebhookController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WishlistController;
use App\Http\Middleware\LogoutBlockedCustomer;
use App\Http\Middleware\RequireCheckoutLogin;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Payment gateway callbacks: no session or CSRF token; the signature is checked instead.
Route::post('/webhooks/razorpay', RazorpayWebhookController::class)->middleware('throttle:120,1')->name('webhooks.razorpay');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Storefront.
Route::middleware([SetLocale::class, LogoutBlockedCustomer::class])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/lang/{locale}', [LocaleController::class, 'update'])->name('locale');

    Route::get('/shop/{category?}', [ShopController::class, 'index'])->name('shop');
    Route::get('/product/{slug}', [ProductController::class, 'show'])->name('product');
    Route::get('/blog', [BlogController::class, 'index'])->name('blog');
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('post');
    Route::get('/about', [PageController::class, 'about'])->name('about');
    Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    Route::get('/{policy}', [PageController::class, 'policy'])
        ->whereIn('policy', array_keys(PageController::POLICIES))
        ->name('policy');

    Route::get('/cart', [CartController::class, 'show'])->name('cart');
    Route::post('/cart', [CartController::class, 'store'])->middleware('throttle:60,1')->name('cart.store');
    Route::patch('/cart', [CartController::class, 'update'])->middleware('throttle:60,1')->name('cart.update');
    Route::delete('/cart', [CartController::class, 'destroy'])->name('cart.destroy');
    Route::post('/cart/pincode', [CartController::class, 'pincode'])->middleware('throttle:30,1')->name('cart.pincode');
    Route::post('/wishlist', [WishlistController::class, 'toggle'])->middleware('throttle:60,1')->name('wishlist.toggle');

    Route::middleware(RequireCheckoutLogin::class)->group(function () {
        Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout');
        Route::post('/orders', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('orders.store');
    });
    Route::get('/order/{number}/thank-you', [CheckoutController::class, 'thanks'])->name('thanks');
    Route::get('/order/{number}/pay', [PaymentController::class, 'show'])->middleware('throttle:30,1')->name('pay');
    Route::post('/order/{number}/pay', [PaymentController::class, 'verify'])->middleware('throttle:20,1')->name('pay.verify');

    Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter');
    Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.send');

    Route::get('/account', [AccountController::class, 'show'])->name('account');
    Route::middleware('guest')->group(function () {
        Route::get('/login', fn () => redirect()->route('account'))->name('login');
        Route::post('/login', [LoginController::class, 'store'])->name('login.store');
        Route::post('/register', [RegisterController::class, 'store'])->middleware('throttle:6,1')->name('register');
        Route::get('/forgot-password', [PasswordResetController::class, 'request'])->name('password.request');
        Route::post('/forgot-password', [PasswordResetController::class, 'email'])->middleware('throttle:6,1')->name('password.email');
        Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])->name('password.reset');
        Route::post('/reset-password', [PasswordResetController::class, 'update'])->middleware('throttle:6,1')->name('password.store');
    });
    Route::middleware('auth')->group(function () {
        Route::put('/account', [AccountController::class, 'update'])->name('account.update');
        Route::put('/account/password', [AccountController::class, 'password'])->middleware('throttle:6,1')->name('account.password');
        Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');
    });

    // Addresses from the original static site move permanently to the clean ones.
    Route::controller(LegacyRedirectController::class)->group(function () {
        Route::get('/index.html', 'home');
        Route::get('/shop.html', 'shop');
        Route::get('/product.html', 'product');
        Route::get('/post.html', 'post');
        Route::get('/thank-you.html', 'thanks');
        Route::get('/{page}.html', 'page')->whereIn('page', LegacyRedirectController::PAGES);
    });

    Route::fallback([PageController::class, 'notFound']);
});
