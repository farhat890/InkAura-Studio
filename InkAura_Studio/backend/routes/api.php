<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ArtworkController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ReviewController;
use App\Http\Controllers\Api\ArtistController;
use App\Http\Controllers\Api\AdminController;

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/register/artist', [AuthController::class, 'registerArtist']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
    Route::post('/verify-email', [AuthController::class, 'verifyEmail']);
    Route::post('/verify-phone', [AuthController::class, 'verifyPhone']);
});

// Public marketplace
Route::get('/artworks', [ArtworkController::class, 'index']);
Route::get('/artworks/featured', [ArtworkController::class, 'featured']);
Route::get('/artworks/{slug}', [ArtworkController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{slug}', [CategoryController::class, 'show']);
Route::get('/artworks/{id}/reviews', [ReviewController::class, 'index']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/refresh', [AuthController::class, 'refresh']);
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::put('/auth/me', [AuthController::class, 'updateProfile']);
    Route::post('/auth/upload-avatar', [AuthController::class, 'uploadAvatar']);

    // Cart
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/items', [CartController::class, 'addItem']);
    Route::put('/cart/items/{id}', [CartController::class, 'updateItem']);
    Route::delete('/cart/items/{id}', [CartController::class, 'removeItem']);
    Route::delete('/cart', [CartController::class, 'clear']);
    Route::post('/checkout/calculate', [CartController::class, 'calculate']);
    Route::post('/checkout/create', [CartController::class, 'checkout']);

    // Orders (Customer)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/{id}/cancel', [OrderController::class, 'cancel']);
    Route::post('/orders/{id}/review', [ReviewController::class, 'store']);

    // Artist routes
    Route::prefix('artist')->middleware('role:artist|artist_owner')->group(function () {
        // Artworks
        Route::get('/artworks', [ArtworkController::class, 'artistIndex']);
        Route::post('/artworks', [ArtworkController::class, 'store']);
        Route::put('/artworks/{id}', [ArtworkController::class, 'update']);
        Route::delete('/artworks/{id}', [ArtworkController::class, 'destroy']);
        Route::post('/artworks/{id}/images', [ArtworkController::class, 'uploadImages']);
        Route::put('/artworks/{id}/status', [ArtworkController::class, 'updateStatus']);

        // Orders
        Route::get('/orders', [OrderController::class, 'artistOrders']);
        Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus']);
        Route::post('/orders/{id}/ship', [OrderController::class, 'ship']);

        // Reviews
        Route::get('/reviews', [ReviewController::class, 'artistReviews']);
        Route::post('/reviews/{id}/respond', [ReviewController::class, 'respond']);

        // Profile
        Route::get('/profile', [ArtistController::class, 'profile']);
        Route::put('/profile', [ArtistController::class, 'updateProfile']);
    });

    // Admin routes
    Route::prefix('admin')->middleware('role:super_admin')->group(function () {
        // Dashboard
        Route::get('/dashboard/stats', [AdminController::class, 'stats']);
        Route::get('/dashboard/revenue', [AdminController::class, 'revenue']);
        Route::get('/dashboard/users', [AdminController::class, 'users']);

        // Artists
        Route::get('/artists/pending', [ArtistController::class, 'pending']);
        Route::get('/artists/{id}', [ArtistController::class, 'show']);
        Route::post('/artists/{id}/approve', [ArtistController::class, 'approve']);
        Route::post('/artists/{id}/reject', [ArtistController::class, 'reject']);
        Route::put('/artists/{id}/commission', [ArtistController::class, 'updateCommission']);

        // Categories
        Route::post('/categories', [CategoryController::class, 'store']);
        Route::put('/categories/{id}', [CategoryController::class, 'update']);
        Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

        // Orders
        Route::get('/orders', [OrderController::class, 'adminIndex']);

        // Settings
        Route::get('/settings', [AdminController::class, 'settings']);
        Route::put('/settings/{key}', [AdminController::class, 'updateSetting']);
    });
});

// Payment webhook
Route::post('/checkout/webhook', [CartController::class, 'webhook']);