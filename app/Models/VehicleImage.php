<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

class VehicleImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'image_path',
        'is_primary',
        'image_order',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'image_order' => 'integer',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            $path = $this->image_path;

            if (!$path) return null;
            if (str_starts_with($path, 'http')) return $path;
            if (str_starts_with($path, '/storage/')) return $path;

            return Storage::url($path);
        });
    }
}
