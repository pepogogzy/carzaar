<?php

use App\Http\Controllers\ContactController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VehicleImageController;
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

// Authenticated shared routes (inquiries, profile)
Route::middleware('auth')->group(function () {
    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::get('/inquiries/{inquiry}', [InquiryController::class, 'show'])->name('inquiries.show');
    Route::patch('/inquiries/{inquiry}', [InquiryController::class, 'update'])->name('inquiries.update');
    Route::post('/vehicles/{vehicle}/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Wishlist routes
    Route::get('/wishlist', [VehicleController::class, 'wishlist'])->name('wishlist.index');
    Route::post('/wishlist/{vehicle}', [VehicleController::class, 'toggleWishlist'])->name('wishlist.toggle');
});

// Main dashboard - redirects based on role (move logic to RoleRedirect middleware)
Route::middleware(['auth'])
    ->get('/dashboard', function () {
        $user = Auth::user();
        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isSeller()) {
            return redirect()->route('seller.dashboard');
        } else {
            return redirect()->route('buyer.dashboard');
        }
    })
    ->name('dashboard');

// Buyer routes
Route::middleware(['auth', 'verified', 'account_type:buyer'])
    ->prefix('buyer')
    ->name('buyer.')
    ->group(function () {
        Route::get('/dashboard', fn () => view('buyer.dashboard'))->name('dashboard');
        Route::get('/wishlist', fn () => view('buyer.wishlist'))->name('wishlist');
        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries');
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

        // Images
        Route::get('/vehicles/{vehicle}/images', [VehicleImageController::class, 'index'])->name('vehicles.images.index');
        Route::post('/vehicles/{vehicle}/images', [VehicleImageController::class, 'store'])->name('vehicles.images.store');
        Route::patch('/vehicles/{vehicle}/images/{image}/primary', [VehicleImageController::class, 'updatePrimary'])->name('vehicles.images.primary');
        Route::delete('/vehicles/{vehicle}/images/{image}', [VehicleImageController::class, 'destroy'])->name('vehicles.images.destroy');
        Route::post('/vehicles/{vehicle}/images/reorder', [VehicleImageController::class, 'reorder'])->name('vehicles.images.reorder');

        Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries');
    });

// Admin routes (base auth+verified, inner admin check)
Route::middleware(['auth', 'verified'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::middleware('admin')->group(function () {
            Route::get('/dashboard', function () {
                $recentContacts = \App\Models\Contact::with('user')->latest()->take(5)->get();

                return view('admin.dashboard', [
                    'recentContacts' => $recentContacts,
                    'contacts' => $recentContacts, // Also add this for backward compatibility
                ]);
            })->name('dashboard');
            Route::get('/users', function () {
                $users = \App\Models\User::latest()->get();

                return view('admin.users', compact('users'));
            })->name('users');
            Route::get('/vehicles', function () {
                $vehicles = \App\Models\Vehicle::with('user', 'images')->latest()->get();

                return view('admin.vehicles', compact('vehicles'));
            })->name('vehicles');
            Route::get('/contacts', [ContactController::class, 'index'])->name('contacts');
            Route::get('/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
        });
    });

require __DIR__.'/auth.php';

// API routes for seller and vehicle information
Route::get('/api/sellers/{id}', function ($id) {
    $seller = \App\Models\User::find($id);

    if (! $seller) {
        return response()->json(['success' => false, 'message' => 'Seller not found'], 404);
    }

    $vehiclesCount = $seller->vehicles()->count();

    return response()->json([
        'success' => true,
        'seller' => [
            'id' => $seller->id,
            'name' => $seller->name,
            'email' => $seller->email,
            'account_type' => $seller->account_type,
            'created_at' => $seller->created_at,
            'email_verified_at' => $seller->email_verified_at,
            'vehicles_count' => $vehiclesCount,
        ],
    ]);
});

Route::get('/api/vehicles/{id}', function ($id) {
    $vehicle = \App\Models\Vehicle::with('user')->find($id);

    if (! $vehicle) {
        return response()->json(['success' => false, 'message' => 'Vehicle not found'], 404);
    }

    return response()->json([
        'success' => true,
        'vehicle' => [
            'id' => $vehicle->id,
            'make' => $vehicle->make,
            'model' => $vehicle->model,
            'year' => $vehicle->year,
            'price' => $vehicle->price,
            'mileage' => $vehicle->mileage,
            'status' => $vehicle->status,
            'description' => $vehicle->description,
            'created_at' => $vehicle->created_at,
            'views' => $vehicle->views,
            'user' => $vehicle->user ? [
                'name' => $vehicle->user->name,
            ] : null,
        ],
    ]);
});

// Route to refresh CSRF token for AJAX requests
Route::get('/refresh-csrf', function () {
    return response()->json([
        'token' => csrf_token(),
    ]);
});

Route::get('/api/vehicles/{id}', function ($id) {
    $vehicle = \App\Models\Vehicle::with('user')->find($id);

    if (! $vehicle) {
        return response()->json(['success' => false, 'message' => 'Vehicle not found'], 404);
    }

    return response()->json([
        'success' => true,
        'vehicle' => [
            'id' => $vehicle->id,
            'make' => $vehicle->make,
            'model' => $vehicle->model,
            'year' => $vehicle->year,
            'price' => $vehicle->price,
            'mileage' => $vehicle->mileage,
            'status' => $vehicle->status,
            'description' => $vehicle->description,
            'created_at' => $vehicle->created_at,
            'views' => $vehicle->views,
            'user' => $vehicle->user ? [
                'name' => $vehicle->user->name,
            ] : null,
        ],
    ]);
});
