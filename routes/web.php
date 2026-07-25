<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RealtimeController;
use Illuminate\Support\Facades\Route;

// ADMIN
Route::get('/admins/dashboard', [AdminDashboardController::class, 'index'])
    ->name('admins.dashboard');
Route::get('/admins/inventory', [PageController::class, 'adminsInventory'])->name('admins.inventory');
Route::get('/admins/realtime', [RealtimeController::class, 'index'])
    ->name('admins.realtime');
Route::get('/admins/orders', [PageController::class, 'adminsOrders'])->name('admins.orders');

// CUSTOMER
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/cart', [PageController::class, 'cart'])
    ->name('cart');

Route::post('/cart/add', [CartController::class, 'add'])
    ->name('cart.add');

Route::put('/cart/{id}', [CartController::class, 'update'])
    ->name('cart.update');

Route::delete('/cart/{id}', [CartController::class, 'remove'])
    ->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])
    ->name('checkout');

Route::post('/checkout', [CheckoutController::class, 'store'])
    ->name('checkout.store');

Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/signup', [PageController::class, 'signup'])->name('signup');
Route::get('/login', [PageController::class, 'login'])->name('login');
Route::get('/wishlist', [PageController::class, 'wishlist'])->name('wishlist');
Route::get('/profile', [PageController::class, 'profile'])->name('profile');
Route::get('/shop', [PageController::class, 'shop'])->name('shop');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/customer-orders', [PageController::class, 'customerOrders'])->name('customer-orders');

// OrderController
Route::get('/orders', [OrderController::class, 'index'])
    ->name('orders');

Route::get('/category/{id}', [PageController::class, 'shop'])->name('category.show');
Route::get('/product/{id}', [PageController::class, 'products'])->name('product.show');
