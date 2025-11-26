<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\WishlistController;

Route::apiResource('categories', CategoryController::class);
//
Route::apiResource('products', ProductController::class);
//
Route::get('/cart', [CartController::class, 'index']);
Route::post('/cart', [CartController::class, 'store']);
Route::put('/cart/{id}', [CartController::class, 'update']);
Route::delete('/cart/{id}', [CartController::class, 'destroy']);
Route::delete('/cart', [CartController::class, 'clear']);
Route::post('/cart/checkout', [CartController::class, 'checkout']);
//
Route::get('/wishlist', [WishlistController::class, 'index']);
Route::post('/wishlist', [WishlistController::class, 'store']);
Route::delete('/wishlist/{id}', [WishlistController::class, 'destroy']);
Route::post('/wishlist/move-to-cart/{id}', [WishlistController::class, 'moveToCart']);
//
Route::get('/orders', [OrderController::class, 'index']);
Route::get('/orders/{id}', [OrderController::class, 'show']);

//
// Route::get('/products/{id}/reviews', [ReviewController::class, 'index']);
// Route::get('/products/{id}/reviews', [ReviewController::class, 'show']);
// Route::get('/api/reviews/{id}', [ReviewController::class, 'show']);
// Route::get('/reviews/{id}', [ReviewController::class, 'show']);

// Swagger
Route::get('/api/documentation', function () {
    return view('l5-swagger::index');
});
