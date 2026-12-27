<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FinanceController;
use App\Http\Controllers\Admin\InventoryController;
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
    // Uploaded product photos.
    Route::get('/media/products/{file}', [\App\Http\Controllers\MediaController::class, 'product'])->where('file', '[A-Za-z0-9._-]+');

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
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/export', [DashboardController::class, 'export'])->name('export');
        Route::post('/logout', [DashboardController::class, 'logout'])->name('logout');

        // Products
        Route::get('/products', [DashboardController::class, 'products'])->name('products');
        Route::get('/products/new', [DashboardController::class, 'create'])->name('products.create');
        Route::get('/products/{product}/edit', [DashboardController::class, 'edit'])->name('products.edit');
        Route::post('/products', [DashboardController::class, 'store'])->name('store');
        Route::put('/products/{product}', [DashboardController::class, 'update'])->name('update');
        Route::delete('/products/{product}', [DashboardController::class, 'destroy'])->name('destroy');
        Route::delete('/images/{image}', [DashboardController::class, 'destroyImage'])->name('images.destroy');
        Route::post('/images/{image}/main', [DashboardController::class, 'makeMain'])->name('images.main');

        // Orders and reviews
        Route::get('/orders', [DashboardController::class, 'orders'])->name('orders');
        Route::patch('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::get('/reviews', [DashboardController::class, 'reviews'])->name('reviews');
        Route::patch('/reviews/{review}', [DashboardController::class, 'approveReview'])->name('reviews.approve');
        Route::delete('/reviews/{review}', [DashboardController::class, 'destroyReview'])->name('reviews.destroy');

        // Materials, stock and production
        Route::get('/materials', [InventoryController::class, 'index'])->name('materials');
        Route::post('/materials', [InventoryController::class, 'store'])->name('materials.store');
        Route::put('/materials/{material}', [InventoryController::class, 'update'])->name('materials.update');
        Route::delete('/materials/{material}', [InventoryController::class, 'destroy'])->name('materials.destroy');
        Route::post('/materials/{material}/purchase', [InventoryController::class, 'purchase'])->name('materials.purchase');
        Route::get('/production', [InventoryController::class, 'production'])->name('production');
        Route::post('/production', [InventoryController::class, 'produce'])->name('production.store');

        // Money
        Route::get('/expenses', [FinanceController::class, 'expenses'])->name('expenses');
        Route::post('/expenses', [FinanceController::class, 'storeExpense'])->name('expenses.store');
        Route::delete('/expenses/{expense}', [FinanceController::class, 'destroyExpense'])->name('expenses.destroy');
        Route::get('/report', [FinanceController::class, 'report'])->name('report');
        Route::get('/calculator', [FinanceController::class, 'calculator'])->name('calculator');
    });
});
