<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;


// Home
Route::get('/', [HomeController::class, 'home']);

// About
Route::get('/about', [HomeController::class, 'about']);

// Products
Route::get('/products', [HomeController::class, 'products']);

// Search Products
Route::get('/search', [SearchController::class, 'search']);

// Payment
Route::get('/payment', [PaymentController::class, 'index'])->middleware('auth');

// Payment Store
Route::post('/payment', [PaymentController::class, 'store'])->middleware('auth');

// Authentication page
Route::get('/auth', function () {
    return view('auth');
});
Route::post('/auth', function () {
    return view('/auth');
});

// Register
Route::post('/register', [UserController::class, 'register']);

// Login
Route::post('/login', [UserController::class, 'login']);

// Seller
Route::get('/seller/{name}', [UserController::class, 'seller'])->name('seller');

// Add Seller Product
Route::post('/seller/{name}/add-product', [SellerController::class, 'addSellerProduct'])
    ->middleware('auth');
Route::get('/seller/{name}/add-product', [SellerController::class, 'addProduct'])
    ->middleware('auth');

// Edit Seller Product Page
Route::get('/seller/{name}/edit/{productId}', [SellerController::class, 'editSellerProduct'])
    ->middleware('auth');

// Update Seller Product Action
Route::put('/seller/{name}/update/{productId}', [SellerController::class, 'updateSellerProduct'])
    ->middleware('auth');

// Remove Seller Product
Route::delete('/seller/{name}/remove/{productId}', [SellerController::class, 'removeSellerProduct'])
    ->middleware('auth');

// Buyer
Route::get('/buyer/{name}', [UserController::class, 'buyer'])->name('buyer');

// Buyer Orders
Route::get('/orders', [OrderController::class, 'orders'])->middleware('auth');

// Buyer View Order
Route::get('/order/{orderId}', [OrderController::class, 'order_items'])->middleware('auth');

// Seller Sales
Route::get('/seller/sales/orders', [OrderController::class, 'sales'])->middleware('auth')
        ->name('seller.orders');

 // Seller View Sale
Route::get('/seller/sales/order/{orderId}', [OrderController::class, 'soldItems'])->middleware('auth')
        ->name('seller.orders.details');

// Admin
Route::get('/admin/{name}', [UserController::class, 'admin'])->middleware('auth')->name('admin');

// Dashboard
Route::get('/dashboard', [AdminController::class, 'dashboard'])->middleware('auth');

// Dashboard Sales
Route::get('/dashboard-sales', [AdminController::class, 'sales'])->middleware('auth');

// Dashboard Users
Route::get('/dashboard-users', [AdminController::class, 'users'])->middleware('auth');

// Edit Admin User Page
Route::get('/admin/{name}/edit/{userID}', [AdminController::class, 'editUser'])
    ->middleware('auth');

// Update Admin User Action
Route::put('/admin/{name}/update/{userId}', [AdminController::class, 'updateUser'])
    ->middleware('auth');

// Edit Admin User Status
Route::post('/admin/toggle/{userID}', [AdminController::class, 'toggle_user'])
    ->middleware('auth');

// Dashboard Products
Route::get('/dashboard-products', [AdminController::class, 'products'])->middleware('auth');

// Dashboard Delete User
Route::delete('/dashboard/user/{user}/remove', [AdminController::class, 'remove_user'])->middleware('auth');

// Dashboard Delete Product
Route::delete('/dashboard/product/{id}/remove', [AdminController::class, 'remove_product'])->middleware('auth');

// Logout
Route::post('/logout', [UserController::class, 'logout']);

// Cart
Route::get('/cart', [HomeController::class, 'cart'])
    ->middleware('auth');

Route::post('/cart/add/{productId}', [CartController::class, 'addToCart'])
    ->middleware('auth');

Route::delete('/cart/remove/{productId}', [CartController::class, 'removeFromCart'])
    ->middleware('auth');

Route::delete('/cart/clear', [CartController::class, 'clearCart'])
    ->middleware('auth');

Route::post('/cart/item/{productId}/increment', [CartController::class, 'quantityIncrement'])
    ->middleware('auth');

Route::post('/cart/item/{productId}/decrement', [CartController::class, 'quantityDecrement'])
    ->middleware('auth');