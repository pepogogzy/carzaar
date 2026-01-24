<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVehicleImageRequest;
use App\Http\Requests\ReorderVehicleImagesRequest;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class VehicleImageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Vehicle $vehicle)
    {
        // Check if user owns this vehicle
        if ($vehicle->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $vehicle->load(['images' => function($query) {
            $query->orderBy('image_order');
        }]);

        return view('seller.vehicle-images', compact('vehicle'));
    }

    public function store(StoreVehicleImageRequest $request, Vehicle $vehicle)
    {
        // Check if user owns this vehicle
        if ($vehicle->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $currentImageCount = $vehicle->images()->count();
        $newImagesCount = count($request->file('images'));
        
        if ($currentImageCount + $newImagesCount > 10) {
            return back()->withErrors(['images' => 'You can have a maximum of 10 images per vehicle.']);
        }

        $images = [];
        foreach ($request->file('images') as $index => $image) {
            $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('vehicles', $filename, 'public');
            
            $vehicleImage = VehicleImage::create([
                'vehicle_id' => $vehicle->id,
                'image_path' => Storage::url($path),
                'is_primary' => $currentImageCount === 0 && $index === 0, // First image overall is primary
                'image_order' => $currentImageCount + $index,
            ]);
            
            $images[] = $vehicleImage;
        }

        return back()->with('success', count($images) . ' image(s) uploaded successfully!');
    }

    public function updatePrimary(Request $request, Vehicle $vehicle, VehicleImage $image)
    {
        try {
            // Check if user owns this vehicle
            if ($vehicle->user_id !== auth()->id()) {
                return response()->json(['error' => 'Unauthorized action.'], 403);
            }

            // Ensure the image belongs to this vehicle
            if ($image->vehicle_id !== $vehicle->id) {
                return response()->json(['error' => 'Image does not belong to this vehicle.'], 403);
            }

            // Remove primary status from all images
            $vehicle->images()->update(['is_primary' => false]);
            
            // Set new primary image
            $image->update(['is_primary' => true]);

            return response()->json(['success' => true, 'message' => 'Primary image updated successfully!']);
        } catch (\Exception $e) {
            Log::error('Error setting primary image: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to set primary image: ' . $e->getMessage()], 500);
        }
    }

    public function destroy(Vehicle $vehicle, VehicleImage $image)
    {
        try {
            // Check if user owns this vehicle
            if ($vehicle->user_id !== auth()->id()) {
                return response()->json(['error' => 'Unauthorized action.'], 403);
            }

            // Ensure the image belongs to this vehicle
            if ($image->vehicle_id !== $vehicle->id) {
                return response()->json(['error' => 'Image does not belong to this vehicle.'], 403);
            }

            // Delete file from storage
            $filePath = str_replace('/storage/', '', $image->image_path);
            if (Storage::disk('public')->exists($filePath)) {
                Storage::disk('public')->delete($filePath);
            }

            // Check if this was the primary image
            $wasPrimary = $image->is_primary;

            // Delete image record
            $image->delete();

            // If this was the primary image, set a new one
            if ($wasPrimary) {
                $newPrimary = $vehicle->images()->first();
                if ($newPrimary) {
                    $newPrimary->update(['is_primary' => true]);
                }
            }

            // Reorder remaining images
            $vehicle->images()->orderBy('image_order')->get()->each(function($img, $index) {
                $img->update(['image_order' => $index]);
            });

            return response()->json(['success' => true, 'message' => 'Image deleted successfully!']);
        } catch (\Exception $e) {
            \Log::error('Error deleting image: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to delete image: ' . $e->getMessage()], 500);
        }
    }

    public function reorder(ReorderVehicleImagesRequest $request, Vehicle $vehicle)
    {
        // Check if user owns this vehicle
        if ($vehicle->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        foreach ($request->image_orders as $order => $imageId) {
            $image = VehicleImage::find($imageId);
            if ($image && $image->vehicle_id === $vehicle->id) {
                $image->update(['image_order' => $order]);
            }
        }

        return back()->with('success', 'Images reordered successfully!');
    }
}