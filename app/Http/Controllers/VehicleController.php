<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleRequest;
use App\Http\Requests\UpdateVehicleRequest;
use App\Models\Brand;
use App\Models\FeaturedRequest;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class VehicleController extends Controller
{
    public function index(Request $request)
    {
        $query = Vehicle::query()->with(['user', 'primaryImage']);

        // Get brands that have active vehicles for dropdown
        $brands = Brand::whereHas('activeVehicles')->orderBy('name')->get();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by brand
        if ($request->filled('brand')) {
            $brand = $request->brand;
            $query->where('brand_id', $brand);
        }

        // Filter by fuel type
        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        // Filter by price range
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Filter by year
        if ($request->filled('min_year')) {
            $query->where('year', '>=', $request->min_year);
        }

        // Filter by mileage
        if ($request->filled('min_mileage')) {
            $query->where('mileage', '>=', $request->min_mileage);
        }
        if ($request->filled('max_mileage')) {
            $query->where('mileage', '<=', $request->max_mileage);
        }

        // Filter by model
        if ($request->filled('model')) {
            $query->where('model', 'like', "%{$request->model}%");
        }

        // Filter by horsepower
        if ($request->filled('min_horsepower')) {
            $query->where('horse_power', '>=', $request->min_horsepower);
        }

        // Sort functionality
        $sort = $request->get('sort', 'created_at');
        $order = $request->get('order', 'desc');

        if (in_array($sort, ['price', 'year', 'mileage', 'created_at'])) {
            $query->orderBy($sort, $order);
        }

        $vehicles = $query->where('status', 'active')->paginate(12);

        return view('vehicles.index', compact('vehicles', 'brands'));
    }

    public function home()
    {

        $featuredVehicles = Vehicle::with(['primaryImage'])
            ->where('status', 'active')
            ->where('is_featured', true)
            ->latest()
            ->take(10)
            ->get();

        // Get total vehicle count for counter
        $totalVehicles = Vehicle::where('status', 'active')->count();

        // Get brands that have active vehicles for dropdown
        $brands = Brand::whereHas('activeVehicles')->orderBy('name')->get();

        return view('welcome', compact('featuredVehicles', 'totalVehicles', 'brands'));
    }

    public function show(Vehicle $vehicle)
    {
        // Increment view count
        $vehicle->incrementView();

        $vehicle->load(['user', 'images' => function ($query) {
            $query->orderBy('image_order');
        }]);

        $hasFeatureRequest = FeaturedRequest::where('vehicle_id', $vehicle->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        // Check if vehicle is in user's wishlist (for buyers only)
        $isSaved = false;
        if (\Illuminate\Support\Facades\Auth::check() && \Illuminate\Support\Facades\Auth::user()->isBuyer()) {
            $isSaved = \App\Models\Wishlist::where('user_id', \Illuminate\Support\Facades\Auth::user()->id)
                ->where('vehicle_id', $vehicle->id)
                ->exists();
        }

        Log::info('vehicle '.$vehicle->id.' [ '.(\Illuminate\Support\Facades\Auth::check() ? \Illuminate\Support\Facades\Auth::user()->id : 'guest').' == '.$vehicle->user_id.' ] hasFeatureRequest: '.$hasFeatureRequest);

        return view('vehicles.show', compact('vehicle', 'hasFeatureRequest', 'isSaved'));
    }

    public function create()
    {
        // Get all brands for dropdown
        $brands = Brand::orderBy('name')->get();

        return view('seller.vehicles-create', compact('brands'));
    }

    public function getFilteredCount(Request $request)
    {
        $query = Vehicle::query()->where('status', 'active');

        // Debug log
        Log::info('Filter request: '.json_encode($request->all()));

        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('brand', function ($brandQuery) use ($search) {
                        $brandQuery->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('model', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('brand')) {
            $brand = $request->brand;
            Log::info('Filtering by brand: '.$brand);
            $query->where('brand_id', $brand);
        }

        if ($request->filled('model')) {
            $query->where('model', 'like', "%{$request->model}%");
        }

        if ($request->filled('fuel_type')) {
            $query->where('fuel_type', $request->fuel_type);
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->filled('min_year')) {
            $query->where('year', '>=', $request->min_year);
        }

        if ($request->filled('max_mileage')) {
            $query->where('mileage', '<=', $request->max_mileage);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        if ($request->filled('min_horsepower')) {
            $query->where('horse_power', '>=', $request->min_horsepower);
        }

        if ($request->filled('electric_only')) {
            $query->where('fuel_type', 'electric');
        }

        $count = $query->count();
        Log::info('Final count: '.$count);

        return response()->json(['count' => $count]);
    }

    public function store(StoreVehicleRequest $request)
    {
        Log::info('Vehicle store method called', [
            'user_id' => auth()->id(),
            'request_data' => $request->all(),
            'has_images' => $request->hasFile('images'),
            'image_count' => $request->hasFile('images') ? count($request->file('images')) : 0,
        ]);

        try {
            $vehicle = Vehicle::create([
                'user_id' => auth()->id(),
                'title' => $request->title,
                'brand_id' => $request->brand_id,
                'brand' => Brand::find($request->brand_id)->name,
                'model' => $request->model,
                'year' => $request->year,
                'mileage' => $request->mileage,
                'fuel_type' => $request->fuel_type,
                'transmission' => $request->transmission,
                'color' => $request->color,
                'doors' => $request->doors,
                'seats' => $request->seats,
                'price' => $request->price,
                'location' => $request->location,
                'description' => $request->description,
                'status' => 'active',
                'is_featured' => false,
                'views' => 0,
            ]);

            // Handle image uploads
            if ($request->hasFile('images') && count($request->file('images')) > 0) {
                foreach ($request->file('images') as $index => $image) {
                    $filename = Str::uuid().'.'.$image->getClientOriginalExtension();
                    $path = $image->storeAs('vehicles', $filename, 'public');

                    VehicleImage::create([
                        'vehicle_id' => $vehicle->id,
                        'image_path' => Storage::url($path),
                        'is_primary' => $index === 0, // First image is primary
                        'image_order' => $index,
                    ]);
                }
            }

            // Create featured request if checkbox was checked
            if ($request->boolean('request_featured')) {
                FeaturedRequest::create([
                    'vehicle_id' => $vehicle->id,
                    'user_id' => auth()->id(),
                    'status' => 'pending',
                ]);
            }

            Log::info('Vehicle created successfully', ['vehicle_id' => $vehicle->id]);

            // Handle image uploads
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $index => $image) {
                    $filename = Str::uuid().'.'.$image->getClientOriginalExtension();
                    $path = $image->storeAs('vehicles', $filename, 'public');

                    VehicleImage::create([
                        'vehicle_id' => $vehicle->id,
                        'image_path' => Storage::url($path),
                        'is_primary' => $index === 0, // First image is primary
                        'image_order' => $index,
                    ]);
                }
                Log::info('Images uploaded successfully', ['count' => count($request->file('images'))]);
            }

            // Create featured request if checkbox was checked
            if ($request->boolean('request_featured')) {
                FeaturedRequest::create([
                    'vehicle_id' => $vehicle->id,
                    'user_id' => auth()->id(),
                    'status' => 'pending',
                ]);
                Log::info('Featured request created');
            }

            return redirect()->route('vehicles.show', $vehicle)
                ->with('success', 'Vehicle listed successfully!');

        } catch (\Exception $e) {
            Log::error('Vehicle creation failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);

            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Failed to create vehicle: '.$e->getMessage()]);
        }
    }

    public function edit(Vehicle $vehicle)
    {
        // Only allow owner to edit
        if (auth()->id() !== $vehicle->user_id) {
            abort(403);
        }

        $vehicle->load(['images' => function ($query) {
            $query->orderBy('image_order');
        }]);

        // Get all brands for dropdown
        $brands = Brand::orderBy('name')->get();

        $selectedBrandId = old('brand_id', $vehicle->brand_id);

        if (!$selectedBrandId && $vehicle->brand) {
            $selectedBrandId = $brands
                ->first(fn($b) => strcasecmp($b->name, $vehicle->brand) === 0)
                ?->id;
        }

        return view('seller.vehicles-edit', compact('vehicle', 'brands', 'selectedBrandId'));
    }

    public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
    {
        // Only allow the owner to update
        if (auth()->id() !== $vehicle->user_id) {
            abort(403);
        }

        $vehicle->update([
            'title' => $request->title,
            'brand_id' => $request->brand_id,
            'brand' => Brand::find($request->brand_id)->name,
            'model' => $request->model,
            'year' => $request->year,
            'mileage' => $request->mileage,
            'fuel_type' => $request->fuel_type,
            'transmission' => $request->transmission,
            'color' => $request->color,
            'doors' => $request->doors,
            'seats' => $request->seats,
            'price' => $request->price,
            'location' => $request->location,
            'description' => $request->description,
            'status' => $request->status ?? 'active',
        ]);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            $maxOrder = $vehicle->images()->max('image_order') ?? 0;

            foreach ($request->file('images') as $index => $image) {
                $filename = Str::uuid().'.'.$image->getClientOriginalExtension();
                $path = $image->storeAs('vehicles', $filename, 'public');

                VehicleImage::create([
                    'vehicle_id' => $vehicle->id,
                    'image_path' => Storage::url($path),
                    'is_primary' => false,
                    'image_order' => $maxOrder + $index + 1, 2,
                ]);
            }

            if (! $vehicle->images()->where('is_primary', true)->exists()) {
                $vehicle->images()->orderBy('image_order')->first()->update(['is_primary' => true]);
            }
        }

        // Handle featured request if checked
        if ($request->has('request_featured') && $request->request_featured) {
            $featuredRequest = FeaturedRequest::where('vehicle_id', $vehicle->id)
                ->whereIn('status', ['pending', 'approved'])
                ->first();

            if (! $featuredRequest) {
                FeaturedRequest::create([
                    'vehicle_id' => $vehicle->id,
                    'user_id' => auth()->id(),
                    'status' => 'pending',
                ]);

                return redirect()->route('seller.vehicles')
                    ->with('success', 'Vehicle updated successfully! Featured request sent to admin.');
            }
        }

        return redirect()->route('seller.vehicles')
            ->with('success', 'Vehicle updated successfully!');
    }

    public function removeImage(Vehicle $vehicle, VehicleImage $image)
    {
        // Only allow the owner to remove images
        if (auth()->id() !== $vehicle->user_id) {
            abort(403);
        }

        // Ensure the image belongs to this vehicle
        if ($image->vehicle_id !== $vehicle->id) {
            abort(403);
        }

        // Delete the file from storage
        $filePath = str_replace('/storage/', '', $image->image_path);
        if (Storage::disk('public')->exists($filePath)) {
            Storage::disk('public')->delete($filePath);
        }

        // If this was the primary image, set another one as primary
        if ($image->is_primary) {
            $newPrimary = $vehicle->images()->where('id', '!=', $image->id)->first();
            if ($newPrimary) {
                $newPrimary->update(['is_primary' => true]);
            }
        }

        $image->delete();

        return response()->json(['success' => true]);
    }

    public function setPrimaryImage(Vehicle $vehicle, VehicleImage $image)
    {
        // Only allow the owner to change primary image
        if (auth()->id() !== $vehicle->user_id) {
            abort(403);
        }

        // Ensure the image belongs to this vehicle
        if ($image->vehicle_id !== $vehicle->id) {
            abort(403);
        }

        // Remove primary status from all images
        $vehicle->images()->update(['is_primary' => false]);

        // Set new primary image
        $image->update(['is_primary' => true]);

        return response()->json(['success' => true]);
    }

    public function wishlist(Request $request)
    {
        // Only buyers can access wishlist
        if (! auth()->user()->isBuyer()) {
            abort(403);
        }

        $wishlistItems = Wishlist::with(['vehicle.user', 'vehicle.images'])
            ->where('user_id', auth()->user()->id)
            ->latest()
            ->get()
            ->pluck('vehicle');

        return view('wishlist.index', compact('wishlistItems'));
    }

    public function toggleWishlist(Vehicle $vehicle)
    {
        // Only buyers can save vehicles
        if (! auth()->user()->isBuyer()) {
            abort(403);
        }

        $userId = auth()->user()->id;

        // Check if vehicle is already in wishlist
        $existingWishlist = Wishlist::where('user_id', $userId)
            ->where('vehicle_id', $vehicle->id)
            ->first();

        if ($existingWishlist) {
            // Remove from wishlist
            $existingWishlist->delete();

            return redirect()->back()->with('success', 'Vehicle removed from wishlist');
        } else {
            // Add to wishlist
            Wishlist::create([
                'user_id' => $userId,
                'vehicle_id' => $vehicle->id,
            ]);

            return redirect()->back()->with('success', 'Vehicle added to wishlist');
        }
    }

    public function toggleFeatured(Request $request, Vehicle $vehicle)
    {
        // Only admins can toggle featured status
        if (! auth()->user()->is_admin) {
            abort(403);
        }

        $wasFeatured = $vehicle->is_featured;

        // Toggle the featured status
        $vehicle->update([
            'is_featured' => ! $wasFeatured,
        ]);

        $message = $vehicle->is_featured
            ? 'Vehicle has been marked as featured!'
            : 'Vehicle has been removed from featured!';

        return redirect()->back()->with('success', $message);
    }

    public function dashboardRedirect()
    {
        $user = auth()->user();

        if ($user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return $user->isSeller()
            ? redirect()->route('seller.dashboard')
            : redirect()->route('buyer.dashboard');
    }
}
