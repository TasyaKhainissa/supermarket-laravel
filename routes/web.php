<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\TransactionController;

use App\Http\Controllers\Auth\CatalogController;
use App\Http\Controllers\Auth\CartController;
use App\Http\Controllers\Auth\CheckoutController;
use App\Http\Controllers\Auth\OrderController;
use App\Http\Controllers\Auth\ProfileController;
use App\Http\Controllers\Auth\AddressController;
use App\Http\Controllers\Auth\DashboardController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// halaman awal → redirect ke login
Route::get('/', function () {
    return redirect('/login');
}); 

// route auth (bawaan Breeze)
require __DIR__.'/auth.php';

// ==========================
// DASHBOARD (redirect sesuai role)
// ==========================
Route::middleware(['auth'])->get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return view('admin.dashboard');
    }
    return view('dashboard'); // buat file: resources/views/customer/dashboard.blade.php
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// ==========================
// ADMIN ROUTES
// ==========================
Route::middleware(['auth', 'is_admin'])->prefix('admin')->group(function () {
    Route::get('dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);
    Route::resource('products', ProductController::class);
    Route::resource('coupons', CouponController::class);


    Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('transactions/{order}', [TransactionController::class, 'show'])->name('transactions.show');
    Route::get('/transactions/{order}/pdf', [TransactionController::class, 'pdf'])->name('transactions.pdf');
});

// ==========================
// CUSTOMER ROUTES
// ==========================
Route::middleware(['auth', 'is_customer'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/catalog/{id}', [CatalogController::class, 'show'])->name('catalog.show');

    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/cart/remove/{product}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/{item}/increase', [CartController::class, 'increase'])->name('cart.increase');
    Route::post('/cart/{item}/decrease', [CartController::class, 'decrease'])->name('cart.decrease');
    Route::post('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/cart/update/{item}', [CartController::class, 'updateQty'])->name('cart.update');

    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::post('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.setDefault');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.applyCoupon');  
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/print', [OrderController::class, 'print'])->name('orders.print');
    // Struk download PDF
    Route::get('/orders/{order}/download', [\App\Http\Controllers\Auth\OrderController::class, 'download'])
    ->name('orders.download');

    
});
