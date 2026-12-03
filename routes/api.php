<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\CartController;
use App\Http\Controllers\API\OrderController;
use App\Http\Controllers\API\PaymentController;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\SalesController;
use App\Http\Controllers\API\SearchController;
use App\Http\Controllers\API\UserController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/search', [SearchController::class, 'search']);
Route::get('/products', [ProductController::class, 'products']);


// Authenticated Routes (Requires Bearer Token)
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    // Buyer Only Routes (Admins are blocked from buyer carts/checkout/payment)
    Route::middleware('role:buyer')->group(function () {
        Route::get('/cart', [CartController::class, 'index']);
        Route::post('/cart/add/{productId}', [CartController::class, 'store']);
        Route::post('/cart/increment/{productId}', [CartController::class, 'increment']);
        Route::post('/cart/decrement/{productId}', [CartController::class, 'decrement']);
        Route::delete('/cart/remove/{productId}', [CartController::class, 'remove']);
        Route::delete('/cart/clear', [CartController::class, 'clear']);
        Route::get('/payment-details', [PaymentController::class, 'getPaymentDetails']);
        Route::post('/process-payment', [PaymentController::class, 'store']);
        Route::get('/buyer/{name}', [UserController::class, 'buyerProfile']);
    });

    // Orders & Order Items (Accessible by Buyer who owns it, or Admin via separate view if needed)
    Route::get('/orders', [OrderController::class, 'orders']);
    Route::get('/orders/{orderId}', [OrderController::class, 'order_items']);

    // Seller Only Routes (Admins do not sell items here unless they switch roles)
    Route::middleware('role:seller')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::get('/seller/{name}', [SalesController::class, 'sellerProfile']);
    });

    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/users', [UserController::class, 'users']);
        Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus']);
        Route::delete('/users/{id}', [UserController::class, 'destroy']);
        Route::get('/users/{id}', [UserController::class, 'edit']);
        Route::put('/users/{id}', [UserController::class, 'update']);
    });

    // Seller & Admin Shared Routes for Products
    Route::middleware('role:seller,admin')->group(function () {
        Route::get('/product/edit/{productId}', [ProductController::class, 'editSellerProduct']);
        Route::post('/product/update/{productId}', [ProductController::class, 'updateSellerProduct']);
        Route::delete('/product/delete/{productId}', [ProductController::class, 'destroy']);
        Route::get('/sales', [SalesController::class, 'sales']);
        Route::get('/sale/{orderId}', [SalesController::class, 'sold_items']);
    });
});