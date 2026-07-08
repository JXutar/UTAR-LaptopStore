<?php

use Illuminate\Support\Facades\Route;
use App\Models\Category;
use App\Models\Product;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Home page (replaces the old static welcome view) ──────────────────
Route::get('/', [ProductController::class, 'home'])->name('home');

// ── Public product routes ──────────────────────────────────────────────
Route::get('/products',          [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}',[ProductController::class, 'show'])->name('products.show');

// ── Cart (session-based, no auth required) ─────────────────────────────
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/',                       [CartController::class, 'index'])->name('index');
    Route::post('/add/{product}',         [CartController::class, 'add'])->name('add');
    Route::patch('/update/{productId}',   [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{productId}',  [CartController::class, 'remove'])->name('remove');
    Route::delete('/clear',               [CartController::class, 'clear'])->name('clear');
});

// ── Orders (auth required) ─────────────────────────────────────────────
Route::middleware('auth')->prefix('orders')->name('orders.')->group(function () {
    Route::get('/',         [OrderController::class, 'index'])->name('index');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/',        [OrderController::class, 'store'])->name('store');
    Route::get('/{order}',  [OrderController::class, 'show'])->name('show');
});

// ── Admin panel (auth + admin gate) ───────────────────────────────────
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Products
    Route::get('/products',                      [ProductController::class, 'adminIndex'])->name('products.index');
    Route::get('/products/create',               [ProductController::class, 'create'])->name('products.create');
    Route::post('/products',                     [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit',       [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}',            [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}',         [ProductController::class, 'destroy'])->name('products.destroy');

    // Categories
    Route::get('/categories',                    [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create',             [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories',                   [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit',    [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}',         [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}',      [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Orders
    Route::get('/orders',                        [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::patch('/orders/{order}/status',       [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
});

// ── Auth scaffold (login, register, password reset, etc.) ─────────────
Auth::routes();
