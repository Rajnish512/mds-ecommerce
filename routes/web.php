<?php

use App\Http\Controllers\admin\AdminLoginController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\CustomerController;
use App\Http\Controllers\admin\HomeContriller;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// ---------------------------------------------------------------- Storefront
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/category/{category}', [ShopController::class, 'index'])->name('shop.category');
Route::get('/product/{product}', [ShopController::class, 'product'])->name('product.show');

Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{productId}', [CartController::class, 'update'])->whereNumber('productId')->name('cart.update');
Route::delete('/cart/{productId}', [CartController::class, 'remove'])->whereNumber('productId')->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name('checkout.store');
Route::get('/order/{orderNumber}/thank-you', [CheckoutController::class, 'thanks'])->name('order.thanks');
Route::get('/track-order', [CheckoutController::class, 'track'])->name('order.track');
Route::post('/track-order', [CheckoutController::class, 'lookup'])->middleware('throttle:10,1')->name('order.track.lookup');

// ---------------------------------------------------------------- Admin
Route::group(['prefix' => 'admin'], function () {

    // Open to everyone
    Route::get('/', fn () => redirect()->route('admin.dashboard'));
    Route::get('/login', [AdminLoginController::class, 'index'])->name('admin.login');
    Route::post('/authenticate', [AdminLoginController::class, 'authenticate'])->middleware('throttle:6,1')->name('admin.authenticate');

    // Signed-in admins only
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [HomeContriller::class, 'index'])->name('admin.dashboard');
        Route::post('/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
        Route::resource('categories', CategoryController::class);
        Route::resource('products', ProductController::class);
        Route::resource('orders', OrderController::class)->only(['index', 'show', 'update']);
        Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    });
});
