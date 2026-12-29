<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AIChatbotController;
use App\Http\Controllers\ARPreviewController;
use App\Http\Controllers\ArtistController;
use App\Http\Controllers\ArtistDashboardController;
use App\Http\Controllers\OwnerArtistController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\OtpVerificationController;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes - InkAura Studio
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC ROUTES ====================

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/artwork/{id}', [ProductController::class, 'show'])->name('product.show');

// ==================== PUBLIC ARTISTS ====================

Route::get('/artists', [ArtistController::class, 'index'])->name('artists.index');
Route::get('/artists/{id}', [ArtistController::class, 'show'])->name('artists.show');

// ==================== PUBLIC LIVE AR WALL PREVIEW ====================

Route::get('/ar-preview', [ARPreviewController::class, 'index'])->name('ar.preview');
Route::post('/ar-preview/generate', [ARPreviewController::class, 'generate'])->name('ar.generate');
Route::get('/ar-preview/templates', [ARPreviewController::class, 'getTemplates'])->name('ar.templates');
Route::post('/ar-preview/analyze-wall', [ARPreviewController::class, 'analyzeWall'])->name('ar.analyze');

// ==================== PUBLIC PAGES ====================

Route::get('/about', fn () => view('pages.about'))->name('pages.about');
Route::get('/faq', fn () => view('pages.faq'))->name('pages.faq');
Route::get('/contact', fn () => view('pages.contact'))->name('pages.contact');

// ==================== SEPARATE ADMIN PORTAL LOGIN ====================
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

// ==================== ARTIST REGISTRATION ====================

Route::middleware('guest')->group(function () {
    Route::get('/become-artist', [ArtistController::class, 'register'])->name('artist.register');
    Route::post('/become-artist', [ArtistController::class, 'store'])->middleware('throttle:5,1')->name('artist.store');
});

// ==================== OTP VERIFICATION ====================
// Handled cleanly in routes/auth.php without guest middleware conflict

// ==================== AUTHENTICATED ROUTES ====================

Route::middleware(['auth', 'verified'])->group(function () {

    // ==================== PROFILE ====================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/appearance', [ProfileController::class, 'updateAppearance'])->name('profile.appearance.update');

    Route::post('/profile/delete-account/send-otp', [ProfileController::class, 'sendDeleteOtp'])->middleware('throttle:3,10')->name('profile.delete-otp.send');
    Route::post('/profile/delete-account/verify-otp', [ProfileController::class, 'verifyDeleteOtp'])->middleware('throttle:5,10')->name('profile.delete-otp.verify');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==================== AI AURA STUDIO ====================
    Route::get('/ai-studio', [AIChatbotController::class, 'index'])->name('ai.studio');
    Route::post('/ai-chat', [AIChatbotController::class, 'send'])->name('ai.chat');
    Route::post('/ai-studio/order', [AIChatbotController::class, 'placeCustomOrder'])->name('ai.order');

    // ==================== ROLE-BASED DASHBOARD REDIRECT ====================
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }
        if ($user->role === 'owner_artist') {
            return redirect()->route('owner.dashboard');
        }
        if ($user->role === 'artist') {
            return redirect()->route('artist.dashboard');
        }

        return redirect()->route('home');
    })->name('dashboard');

    // ==================== CUSTOMER ROUTES ====================
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/order/place', [OrderController::class, 'place'])->name('order.place');

    Route::get('/payment/test/{id}', [OrderController::class, 'testPayment'])->name('payment.test');
    Route::post('/payment/test/{id}/process', [OrderController::class, 'processTestPayment'])->name('payment.test.process');

    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history');
    Route::get('/orders/track/{id}', [OrderController::class, 'track'])->name('orders.track');

    Route::get('/wishlist', fn () => view('wishlist.index'))->name('wishlist.index');

    // =====================================================
    // OWNER ARTIST PORTAL (SEPARATE FROM ADMIN & ARTISTS)
    // =====================================================
    Route::prefix('owner')->group(function () {
        Route::get('/dashboard', [OwnerArtistController::class, 'dashboard'])->name('owner.dashboard');
        Route::get('/studio/artworks', [OwnerArtistController::class, 'artworks'])->name('owner.studio.index');
        Route::get('/studio/artworks/create', [OwnerArtistController::class, 'createArtwork'])->name('owner.studio.create');
        Route::post('/studio/artworks', [OwnerArtistController::class, 'storeArtwork'])->name('owner.studio.store');
        Route::get('/studio/artworks/{id}/edit', [OwnerArtistController::class, 'editArtwork'])->name('owner.studio.edit');
        Route::put('/studio/artworks/{id}', [OwnerArtistController::class, 'updateArtwork'])->name('owner.studio.update');
        Route::delete('/studio/artworks/{id}', [OwnerArtistController::class, 'deleteArtwork'])->name('owner.studio.delete');
        Route::post('/custom-orders/{id}/status', [OwnerArtistController::class, 'updateCustomOrderStatus'])->name('owner.custom-orders.status');
    });

    // =====================================================
    // GENERAL ARTIST ROUTES
    // =====================================================
    Route::prefix('artist')->group(function () {
        Route::get('/dashboard', [ArtistDashboardController::class, 'index'])->name('artist.dashboard');
        Route::get('/artwork/create', [ArtistDashboardController::class, 'createArtwork'])->name('artist.artwork.create');
        Route::post('/artwork/store', [ArtistDashboardController::class, 'storeArtwork'])->name('artist.artwork.store');
        Route::get('/artwork/{id}/edit', [ArtistDashboardController::class, 'editArtwork'])->name('artist.artwork.edit');
        Route::put('/artwork/{id}', [ArtistDashboardController::class, 'updateArtwork'])->name('artist.artwork.update');
        Route::delete('/artwork/{id}', [ArtistDashboardController::class, 'deleteArtwork'])->name('artist.artwork.delete');
    });
});

// =====================================================
// SEPARATE ADMIN ROUTES (PLATFORM GOVERNANCE ONLY)
// =====================================================
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::post('/users/{id}/verify', [AdminController::class, 'verifyUser'])->name('admin.users.verify');
    Route::post('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('admin.users.role');
    Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');

    Route::get('/artists', [AdminController::class, 'artists'])->name('admin.artists');
    Route::post('/artists/{id}/approve', [AdminController::class, 'approveArtist'])->name('admin.artist.approve');
    Route::post('/artists/{id}/reject', [AdminController::class, 'rejectArtist'])->name('admin.artist.reject');

    Route::get('/artworks', [AdminController::class, 'artworks'])->name('admin.artworks');
    Route::get('/artworks/create', [AdminController::class, 'createArtwork'])->name('admin.artworks.create');
    Route::post('/artworks', [AdminController::class, 'storeArtwork'])->name('admin.artworks.store');
    Route::post('/artworks/{id}/approve', [AdminController::class, 'approveArtwork'])->name('admin.artwork.approve');
    Route::post('/artworks/{id}/reject', [AdminController::class, 'rejectArtwork'])->name('admin.artwork.reject');
    Route::delete('/artworks/{id}', [AdminController::class, 'deleteArtwork'])->name('admin.artwork.delete');

    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('admin.categories.store');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.delete');

    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::post('/orders/{id}/status', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.status');
    Route::get('/custom-orders', [AdminController::class, 'customOrders'])->name('admin.custom-orders');
    Route::post('/custom-orders/{id}/status', [AdminController::class, 'updateCustomOrderStatus'])->name('admin.custom-orders.status');
});

// ==================== AUTH ROUTES ====================
require __DIR__.'/auth.php';
