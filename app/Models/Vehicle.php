<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'status',
        'brand',
        'model',
        'year',
        'mileage',
        'fuel_type',
        'transmission',
        'color',
        'doors',
        'seats',
        'price',
        'location',
        'description',
        'is_featured',
        'views',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'views' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function images()
    {
        return $this->hasMany(VehicleImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(VehicleImage::class)->where('is_primary', true);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    public function incrementView()
    {
        $this->increment('views');
    }
}
