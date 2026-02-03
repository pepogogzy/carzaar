<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class CompanyProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'registration_number',
        'vat_number',
        'address',
        'city',
        'postal_code',
        'website',
        'description',
        'logo',
        'rating',
        'total_reviews',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviews()
    {
        return $this->hasManyThrough(Review::class, User::class, 'id', 'seller_id', 'user_id', 'id');
    }

    /**
     * Update the company's rating and review count based on all reviews
     */
    public function updateRating()
    {
        $reviews = Review::where('seller_id', $this->user_id)->get();

        if ($reviews->isEmpty()) {
            $this->rating = 0.00;
            $this->total_reviews = 0;
        } else {
            $averageRating = $reviews->avg('rating');
            $this->rating = round($averageRating, 2);
            $this->total_reviews = $reviews->count();
        }

        $this->save();

        Log::info('Company rating updated', [
            'company_id' => $this->id,
            'user_id' => $this->user_id,
            'new_rating' => $this->rating,
            'total_reviews' => $this->total_reviews,
        ]);
    }

    /**
     * Get formatted rating display (e.g., "4.5" or "0.0")
     */
    public function getFormattedRatingAttribute()
    {
        return number_format($this->rating, 1);
    }

    /**
     * Get star display for HTML (5 stars with appropriate filling)
     */
    public function getStarDisplayAttribute()
    {
        $rating = (float) $this->rating;
        $fullStars = floor($rating);
        $hasHalfStar = ($rating - $fullStars) >= 0.5;
        $emptyStars = 5 - $fullStars - ($hasHalfStar ? 1 : 0);

        $display = '';

        // Full stars
        for ($i = 0; $i < $fullStars; $i++) {
            $display .= '<span class="text-yellow-400">★</span>';
        }

        // Half star
        if ($hasHalfStar) {
            $display .= '<span class="text-yellow-400">☆</span>';
        }

        // Empty stars
        for ($i = 0; $i < $emptyStars; $i++) {
            $display .= '<span class="text-gray-300">☆</span>';
        }

        return $display;
    }

    /**
     * Get rounded star display for HTML (5 stars, rating rounded to nearest integer)
     */
    public function getRoundedStarDisplayAttribute()
    {
        $rating = (float) $this->rating;
        $roundedRating = round($rating);
        $fullStars = $roundedRating;
        $emptyStars = 5 - $fullStars;

        $display = '';

        // Full stars (yellow)
        for ($i = 0; $i < $fullStars; $i++) {
            $display .= '<span class="text-yellow-400">★</span>';
        }

        // Empty stars (outline)
        for ($i = 0; $i < $emptyStars; $i++) {
            $display .= '<span class="text-gray-300">☆</span>';
        }

        return $display;
    }
}
