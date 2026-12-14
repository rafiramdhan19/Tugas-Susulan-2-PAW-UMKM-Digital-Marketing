<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaymentController;

// ---------- Publik ----------
Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/produk/{product}', [ShopController::class, 'show'])->name('shop.show');

// ---------- Autentikasi ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // API internal (AJAX) -> RajaOngkir
    Route::get('/shipping/destinations', [ShippingController::class, 'destinations'])->name('shipping.destinations');
    Route::get('/shipping/cost', [ShippingController::class, 'cost'])->name('shipping.cost');

    // ---------- Pembeli ----------
    Route::middleware('role:buyer')->group(function () {
        Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
        Route::post('/keranjang/{product}', [CartController::class, 'store'])->name('cart.store');
        Route::put('/keranjang/item/{item}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/keranjang/item/{item}', [CartController::class, 'destroy'])->name('cart.destroy');

        Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

        Route::get('/pesanan', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::post('/pesanan/{order}/selesai', [OrderController::class, 'complete'])->name('orders.complete');
        Route::post('/pesanan/{order}/batal', [OrderController::class, 'cancel'])->name('orders.cancel');
    });

    // ---------- Penjual (UMKM) ----------
    Route::middleware('role:seller')->prefix('seller')->name('seller.')->group(function () {
        Route::get('/', [Seller\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('products', Seller\ProductController::class)->except('show');
        Route::get('/orders', [Seller\OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [Seller\OrderController::class, 'show'])->name('orders.show');
        Route::put('/orders/{order}', [Seller\OrderController::class, 'update'])->name('orders.update');
    });

    // ---------- Admin ----------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/users', [Admin\UserController::class, 'index'])->name('users.index');
        Route::put('/users/{user}', [Admin\UserController::class, 'update'])->name('users.update');
        Route::post('/users/{user}/toggle', [Admin\UserController::class, 'toggle'])->name('users.toggle');
        Route::resource('categories', Admin\CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    });

    Route::middleware('auth')->group(function () {
    Route::post('/orders/{order}/pay', [PaymentController::class, 'pay'])->name('orders.pay');
    Route::post('/orders/{order}/sync-payment', [PaymentController::class, 'syncStatus'])->name('orders.sync-payment');
});

// Webhook Midtrans: tanpa login
Route::post('/midtrans/notification', [PaymentController::class, 'notification']);
});