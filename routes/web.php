<?php

use App\Http\Controllers\Admin\AsyaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Middleware\AdminOnly;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

// Every route gets the security headers.
Route::middleware(SecurityHeaders::class)->group(function () {
    // SEO files.
    Route::get('/sitemap.xml', [SeoController::class, 'sitemap']);
    Route::get('/robots.txt', [SeoController::class, 'robots']);

    // Visitors landing on "/" go to the Arabic site.
    Route::redirect('/', '/ar');

    // Public pages, available in /ar and /en.
    Route::prefix('{locale}')->where(['locale' => 'ar|en'])->middleware(SetLocale::class)->group(function () {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('/about', [PageController::class, 'about'])->name('about');
        Route::get('/shop', [PageController::class, 'shop'])->name('shop');
        Route::get('/product/{product}', [PageController::class, 'show'])->name('product');
        Route::post('/product/{product}/review', function (\Illuminate\Http\Request $request, \App\Models\Product $product) {
            $product->reviews()->create($request->validate(['name' => 'required|string|max:60', 'stars' => 'required|integer|between:1,5', 'comment' => 'nullable|string|max:500']));

            return back()->with('ok', app()->getLocale() === 'ar' ? 'شكرا، تقييمك هيظهر بعد المراجعة' : 'Thanks, your review will appear after approval');
        })->middleware('throttle:3,1')->name('review');
        Route::get('/order/{product}', [OrderController::class, 'store'])->middleware('throttle:20,1')->name('order');
        Route::get('/contact', [PageController::class, 'contact'])->name('contact');
    });

    // Admin login (limited to 5 tries per minute against brute force).
    Route::get('/admin/login', [DashboardController::class, 'loginForm'])->name('admin.login');
    Route::post('/admin/login', [DashboardController::class, 'login'])->middleware('throttle:5,1');

    // Protected dashboard.
    Route::middleware(AdminOnly::class)->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [AsyaController::class, 'index'])->name('dashboard');
        Route::post('/asya/products', [AsyaController::class, 'product']);
        Route::put('/asya/products/{product}', [AsyaController::class, 'product']);
        Route::delete('/asya/products/{product}', [AsyaController::class, 'deleteProduct']);
        Route::post('/asya/customers', [AsyaController::class, 'customer']);
        Route::put('/asya/customers/{customer}', [AsyaController::class, 'customer']);
        Route::delete('/asya/customers/{customer}', [AsyaController::class, 'deleteCustomer']);
        Route::patch('/asya/orders/{order}', [AsyaController::class, 'status']);
        Route::get('/products', [DashboardController::class, 'products'])->name('products');
        Route::get('/export', [DashboardController::class, 'export'])->name('export');
        Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
        Route::delete('/images/{image}', [DashboardController::class, 'destroyImage'])->name('images.destroy');
        Route::patch('/reviews/{review}', [DashboardController::class, 'approveReview'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [DashboardController::class, 'destroyReview'])->name('reviews.destroy');
        Route::post('/products', [DashboardController::class, 'store'])->name('store');
        Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::put('/products/{product}', [DashboardController::class, 'update'])->name('update');
        Route::delete('/products/{product}', [DashboardController::class, 'destroy'])->name('destroy');
        Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');
    });
});
