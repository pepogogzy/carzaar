<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReorderVehicleImagesRequest;
use App\Http\Requests\StoreVehicleImageRequest;
use App\Models\Vehicle;
use App\Models\VehicleImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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

        $vehicle->load(['images' => function ($query) {
            $query->orderBy('image_order');
        }]);

        return view('seller.vehicle-images', compact('vehicle'));
    }

    public function store(StoreVehicleImageRequest $request, Vehicle $vehicle)
    {

        // Log EVERYTHING about the S3 configuration
        Log::info('=== S3 Upload Debug Start ===', [
            'AWS_BUCKET' => config('filesystems.disks.s3.bucket'),
            'AWS_REGION' => config('filesystems.disks.s3.region'),
            'AWS_KEY_EXISTS' => !empty(config('filesystems.disks.s3.key')),
            'AWS_SECRET_EXISTS' => !empty(config('filesystems.disks.s3.secret')),
            'THROW_ENABLED' => config('filesystems.disks.s3.throw'),
        ]);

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
        $errors = [];

        foreach ($request->file('images') as $index => $image) {
            try {
                $filename = Str::uuid().'.'.$image->getClientOriginalExtension();

                // Upload to S3 with error checking
                $path = $image->storeAs('vehicles', $filename, 's3');

                Log::info('StoreAs result', [
                    'path' => $path,
                    'path_type' => gettype($path),
                    'exists_check' => Storage::disk('s3')->exists($path ?? ''),
                ]);

                if (! $path) {
                    Log::error('S3 upload failed: storeAs returned false for '.$filename);
                    $errors[] = 'Failed to upload image '.($index + 1);

                    continue;
                }

                // Verify the file was uploaded
                if (! Storage::disk('s3')->exists($path)) {
                    Log::error('S3 upload verification failed: file not found at '.$path);
                    $errors[] = 'Failed to verify upload for image '.($index + 1);

                    continue;
                }

                $vehicleImage = VehicleImage::create([
                    'vehicle_id' => $vehicle->id,
                    'image_path' => $path,
                    'is_primary' => $currentImageCount === 0 && $index === 0,
                    'image_order' => $currentImageCount + $index,
                ]);

                $images[] = $vehicleImage;
                Log::info('Image uploaded successfully to S3: '.$path);

            } catch (\Exception $e) {
                Log::error('S3 upload exception: '.$e->getMessage());
                $errors[] = 'Error uploading image '.($index + 1).': '.$e->getMessage();
            }
        }

        if (count($errors) > 0) {
            return back()->withErrors(['images' => implode(', ', $errors)]);
        }

        return back()->with('success', count($images).' image(s) uploaded successfully!');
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
            Log::error('Error setting primary image: '.$e->getMessage());

            return response()->json(['error' => 'Failed to set primary image: '.$e->getMessage()], 500);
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

            // Delete file from storage (handle both old local and new S3 images)
            try {
                $path = $image->image_path;

                // Skip deletion for old local images (they were lost when container redeployed)
                // These start with '/storage/', 'http', or contain full URLs
                if (str_starts_with($path, '/storage/') || str_starts_with($path, 'http')) {
                    Log::info('Skipping file deletion for old local image: '.$path);
                } else {
                    // Try to delete from S3 (new images)
                    if (Storage::disk('s3')->exists($path)) {
                        Storage::disk('s3')->delete($path);
                        Log::info('Deleted image from S3: '.$path);
                    }
                }
            } catch (\Exception $e) {
                // Log error but don't fail - we still want to delete the database record
                Log::warning('Could not delete image file: '.$e->getMessage());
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
            $vehicle->images()->orderBy('image_order')->get()->each(function ($img, $index) {
                $img->update(['image_order' => $index]);
            });

            return response()->json(['success' => true, 'message' => 'Image deleted successfully!']);
        } catch (\Exception $e) {
            \Log::error('Error deleting image: '.$e->getMessage());

            return response()->json(['error' => 'Failed to delete image: '.$e->getMessage()], 500);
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
