<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FeaturedRequestController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleImageController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [VehicleController::class, 'home'])->name('home');
Route::get('/vehicles', [VehicleController::class, 'index'])->name('vehicles.index');
Route::get('/vehicles/count', [VehicleController::class, 'getFilteredCount'])->name('vehicles.count');
Route::get('/vehicles/{vehicle}', [VehicleController::class, 'show'])->name('vehicles.show');

// Seller profile routes
Route::get('/sellers/{user}', [SellerController::class, 'show'])->name('sellers.show');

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
    Route::patch('/company/profile', [ProfileController::class, 'updateCompanyProfile'])->name('company.profile.update');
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

    // Review routes
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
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

        // Featured requests
        Route::post('/vehicles/{vehicle}/featured-request', [FeaturedRequestController::class, 'store'])->name('vehicles.featured-request.store');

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

        // Featured requests
        Route::get('/featured-requests', [FeaturedRequestController::class, 'index'])->name('featured-requests.index');
        Route::get('/featured-requests/{featuredRequest}', [FeaturedRequestController::class, 'show'])->name('featured-requests.show');
        Route::patch('/featured-requests/{featuredRequest}/approve', [FeaturedRequestController::class, 'approve'])->name('featured-requests.approve');
        Route::patch('/featured-requests/{featuredRequest}/deny', [FeaturedRequestController::class, 'deny'])->name('featured-requests.deny');
        Route::patch('/featured-requests/{featuredRequest}/revoke', [FeaturedRequestController::class, 'revoke'])->name('featured-requests.revoke');

        // Direct vehicle featuring
        Route::post('/vehicles/{vehicle}/featured-toggle', [VehicleController::class, 'toggleFeatured'])->name('vehicles.featured.toggle');
        Route::delete('/vehicles/{vehicle}/featured-toggle', [VehicleController::class, 'toggleFeatured'])->name('vehicles.featured.toggle');
    });

Route::get('/refresh-csrf', fn () => response()->json(['token' => csrf_token()]));

Route::get('/test-featured', function () {
    $vehicle = \App\Models\Vehicle::find(11);
    $user = \App\Models\User::where('email', 'seller@test.com')->first();

    echo 'Vehicle ID: '.$vehicle->id."\n";
    echo 'Vehicle Owner ID: '.$vehicle->user_id."\n";
    echo 'User ID: '.($user ? $user->id : 'null')."\n";
    echo 'User Account Type: '.($user ? $user->account_type : 'null')."\n";
    echo 'isSeller: '.($user && $user->isSeller() ? 'true' : 'false')."\n";
    echo 'Is Owner: '.($user && $vehicle->user_id == $user->id ? 'true' : 'false')."\n";

    $existingRequest = \App\Models\FeaturedRequest::where('vehicle_id', $vehicle->id)
        ->whereIn('status', ['pending', 'approved'])
        ->first();
    echo 'Existing Request: '.($existingRequest ? 'Found - Status: '.$existingRequest->status : 'None')."\n";

    // Check the condition
    $shouldShow = $user && $user->isSeller() && $vehicle->user_id == $user->id;
    echo 'Should Show Button: '.($shouldShow ? 'YES' : 'NO')."\n";

    return 'Test complete';
});

Route::post('/test-s3', function(Request $request) {
    Log::info('TEST ROUTE HIT');
    return response()->json(['test' => 'working']);
})->middleware('auth');


require __DIR__.'/auth.php';
