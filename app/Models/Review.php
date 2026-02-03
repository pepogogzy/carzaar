<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'reviewer_id',
        'seller_id',
        'rating',
        'comment',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    /**
     * Boot the model to update company profile ratings when reviews change
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($review) {
            Log::info('Review created, updating seller rating', [
                'review_id' => $review->id,
                'seller_id' => $review->seller_id,
            ]);

            $seller = $review->seller;
            if ($seller && $seller->companyProfile) {
                $seller->companyProfile->updateRating();
            }
        });

        static::updated(function ($review) {
            Log::info('Review updated, updating seller rating', [
                'review_id' => $review->id,
                'seller_id' => $review->seller_id,
            ]);

            $seller = $review->seller;
            if ($seller && $seller->companyProfile) {
                $seller->companyProfile->updateRating();
            }
        });

        static::deleted(function ($review) {
            Log::info('Review deleted, updating seller rating', [
                'review_id' => $review->id,
                'seller_id' => $review->seller_id,
            ]);

            $seller = $review->seller;
            if ($seller && $seller->companyProfile) {
                $seller->companyProfile->updateRating();
            }
        });
    }

    /**
     * Get formatted rating display (e.g., "4.5 stars")
     */
    public function getFormattedRatingAttribute()
    {
        $stars = str_repeat('★', $this->rating).str_repeat('☆', 5 - $this->rating);

        return "{$this->rating} {$stars}";
    }
}
