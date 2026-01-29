<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleImageController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [VehicleController::class, 'home'])->name('home');
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/count', [VehicleController::class, 'getFilteredCount'])->name('vehicles.count');
Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');

// Contact routes
Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Authenticated routes (all user types)
Route::middleware('auth')->group(function () {
    // Main dashboard redirect
    Route::get('/dashboard', function () {
        $user = Auth::user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isSeller()) {
            return redirect()->route('seller.dashboard');
        } else {
            return redirect()->route('buyer.dashboard');
        }
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Wishlist routes
    Route::get('/wishlist', [VehicleController::class, 'wishlist'])->name('wishlist.index');
    Route::post('/wishlist/{vehicle}', [VehicleController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

// Message routes (only for buyers and sellers)
Route::middleware(['auth', 'account_type:buyer,seller'])->group(function () {
    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::patch('/messages/{message}', [MessageController::class, 'update'])->name('messages.update');
    Route::post('/messages/{message}/reply', [MessageController::class, 'reply'])->name('messages.reply');
    Route::get('/messages/{message}/replies', [MessageController::class, 'getReplies'])->name('messages.replies');
    Route::get('/api/unread-count', [MessageController::class, 'getUnreadCount'])->name('api.unread-count');
    Route::post('/vehicles/{vehicle}/messages', [MessageController::class, 'store'])->name('messages.store');
    Route::post('/vehicles/{vehicle}/contact', [MessageController::class, 'contactSeller'])->name('messages.contact');
});

// Buyer routes
Route::middleware(['auth', 'verified', 'account_type:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('buyer.dashboard'))->name('dashboard');
        Route::get('/wishlist', fn () => view('buyer.wishlist'))->name('wishlist');
        Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    });

// Seller routes
Route::middleware(['auth', 'verified', 'account_type:seller'])
    ->prefix('seller')
    ->name('seller.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('seller.dashboard'))->name('dashboard');
        Route::get('/vehicles', fn () => view('seller.vehicles'))->name('vehicles');
        Route::get('/profile', fn () => view('seller.profile'))->name('profile');

        // Vehicle management
        Route::get('/vehicles/create', [VehicleController::class, 'create'])->name('vehicles.create');
        Route::post('/vehicles', [VehicleController::class, 'store'])->name('vehicles.store');
        Route::get('/vehicles/{vehicle}/edit', [VehicleController::class, 'edit'])->name('vehicles.edit');
        Route::patch('/vehicles/{vehicle}', [VehicleController::class, 'update'])->name('vehicles.update');

        // Vehicle images
        Route::get('/vehicles/{vehicle}/images', [VehicleImageController::class, 'index'])->name('vehicles.images.index');
        Route::post('/vehicles/{vehicle}/images', [VehicleImageController::class, 'store'])->name('vehicles.images.store');
        Route::patch('/vehicles/{vehicle}/images/{image}/primary', [VehicleImageController::class, 'updatePrimary'])->name('vehicles.images.primary');
        Route::delete('/vehicles/{vehicle}/images/{image}', [VehicleImageController::class, 'destroy'])->name('vehicles.images.destroy');
        Route::post('/vehicles/{vehicle}/images/reorder', [VehicleImageController::class, 'reorder'])->name('vehicles.images.reorder');

        Route::get('/messages', [MessageController::class, 'index'])->name('messages');
    });

// Admin routes
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/vehicles', [AdminController::class, 'vehicles'])->name('vehicles');
        Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
        Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    });

Route::get('/refresh-csrf', fn () => response()->json(['token' => csrf_token()]));

require __DIR__.'/auth.php';
