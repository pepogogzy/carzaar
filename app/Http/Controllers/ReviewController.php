<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        try {
            $request->validate([
                'seller_id' => ['required', 'exists:users,id'],
                'rating' => ['required', 'integer', 'min:1', 'max:5'],
                'comment' => ['required', 'string', 'min:10', 'max:1000'],
            ], [
                'rating.required' => 'Please select a rating',
                'rating.min' => 'Rating must be at least 1 star',
                'rating.max' => 'Rating cannot be more than 5 stars',
                'comment.required' => 'Please provide a comment',
                'comment.min' => 'Comment must be at least 10 characters long',
                'comment.max' => 'Comment cannot exceed 1000 characters',
            ]);

            $seller = User::findOrFail($request->seller_id);

            // Validate that seller is actually a seller
            if (! $seller->isSeller()) {
                throw ValidationException::withMessages([
                    'seller_id' => 'You can only review seller accounts',
                ]);
            }

            // Prevent users from reviewing themselves
            if ($seller->id === Auth::id()) {
                throw ValidationException::withMessages([
                    'seller_id' => 'You cannot review yourself',
                ]);
            }

            // Check if user has already reviewed this seller
            $existingReview = Review::where('reviewer_id', Auth::id())
                ->where('seller_id', $request->seller_id)
                ->first();

            if ($existingReview) {
                throw ValidationException::withMessages([
                    'seller_id' => 'You have already reviewed this seller',
                ]);
            }

            // Create the review
            $review = Review::create([
                'reviewer_id' => Auth::id(),
                'seller_id' => $request->seller_id,
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]);

            // Update seller's company profile rating if they have one
            if ($seller->companyProfile) {
                $this->updateSellerRating($seller);
            }

            Log::info('Review created successfully', [
                'review_id' => $review->id,
                'reviewer_id' => Auth::id(),
                'seller_id' => $request->seller_id,
                'rating' => $request->rating,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Review submitted successfully!',
                'review' => $review->load('reviewer'),
            ]);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Failed to create review', [
                'error' => $e->getMessage(),
                'seller_id' => $request->seller_id,
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Failed to submit review. Please try again.',
            ], 500);
        }
    }

    public function index(Request $request)
    {
        $request->validate([
            'seller_id' => ['required', 'exists:users,id'],
        ]);

        $seller = User::findOrFail($request->seller_id);

        $reviews = Review::where('seller_id', $seller->id)
            ->with('reviewer:id,name')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'reviews' => $reviews,
            'seller' => $seller->load('companyProfile'),
        ]);
    }

    private function updateSellerRating(User $seller)
    {
        if (! $seller->companyProfile) {
            return;
        }

        $reviews = Review::where('seller_id', $seller->id)->get();

        if ($reviews->isEmpty()) {
            $seller->companyProfile->rating = 0.00;
            $seller->companyProfile->total_reviews = 0;
        } else {
            $averageRating = $reviews->avg('rating');
            $seller->companyProfile->rating = round($averageRating, 2);
            $seller->companyProfile->total_reviews = $reviews->count();
        }

        $seller->companyProfile->save();

        Log::info('Seller rating updated', [
            'seller_id' => $seller->id,
            'new_rating' => $seller->companyProfile->rating,
            'total_reviews' => $seller->companyProfile->total_reviews,
        ]);
    }
}
