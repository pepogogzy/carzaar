<?php

namespace App\Http\Controllers;

use App\Models\FeaturedRequest;
use App\Models\Message;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeaturedRequestController extends Controller
{
    public function store(Request $request, Vehicle $vehicle)
    {
        if (! Auth::check() || $vehicle->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $existingRequest = FeaturedRequest::where('vehicle_id', $vehicle->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'You already have a pending or approved request for this vehicle.');
        }

        FeaturedRequest::create([
            'vehicle_id' => $vehicle->id,
            'user_id' => Auth::id(),
            'status' => 'pending',
        ]);

        return back()->with('success', 'Featured request sent to admin successfully!');
    }

    public function approve(Request $request, FeaturedRequest $featuredRequest)
    {
        if (! Auth::check() || Auth::user()->is_admin !== true) {
            abort(403, 'Unauthorized action.');
        }

        if (! $featuredRequest->canBeProcessed()) {
            return back()->with('error', 'This request has already been processed.');
        }

        $featuredRequest->update([
            'status' => 'approved',
            'processed_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        $featuredRequest->vehicle->update(['is_featured' => true]);

        $this->sendNotification($featuredRequest, 'approved');

        return redirect()->route('admin.featured-requests.index')
            ->with('success', 'Featured request approved successfully!');
    }

    public function deny(Request $request, FeaturedRequest $featuredRequest)
    {
        if (! Auth::check() || Auth::user()->is_admin !== true) {
            abort(403, 'Unauthorized action.');
        }

        if (! $featuredRequest->canBeProcessed()) {
            return back()->with('error', 'This request has already been processed.');
        }

        $featuredRequest->update([
            'status' => 'denied',
            'processed_at' => now(),
            'admin_notes' => $request->admin_notes,
        ]);

        $this->sendNotification($featuredRequest, 'denied');

        return redirect()->route('admin.featured-requests.index')
            ->with('success', 'Featured request denied successfully!');
    }

    public function revoke(FeaturedRequest $featuredRequest)
    {
        if (! Auth::check() || Auth::user()->is_admin !== true) {
            abort(403, 'Unauthorized action.');
        }

        if ($featuredRequest->status !== 'approved') {
            return back()->with('error', 'Only approved requests can be revoked.');
        }

        $featuredRequest->update([
            'status' => 'revoked',
            'processed_at' => now(),
        ]);

        // Remove featured status from vehicle
        $featuredRequest->vehicle->update(['is_featured' => false]);

        return redirect()->route('admin.featured-requests.index')
            ->with('success', 'Featured request revoked successfully!');
    }

    public function index()
    {
        if (! Auth::check() || Auth::user()->is_admin !== true) {
            abort(403, 'Unauthorized action.');
        }

        $query = FeaturedRequest::with(['vehicle', 'user'])
            ->orderBy('created_at', 'desc');

        // Filter by status if provided
        if (request()->filled('status')) {
            $status = request('status');
            if (in_array($status, ['pending', 'approved', 'denied', 'revoked'])) {
                $query->where('status', $status);
            }
        }

        $featuredRequests = $query->get();

        return view('admin.featured-requests', compact('featuredRequests'));
    }

    public function show(FeaturedRequest $featuredRequest)
    {
        if (! Auth::check() || Auth::user()->is_admin !== true) {
            abort(403, 'Unauthorized action.');
        }

        $featuredRequest->load(['vehicle', 'user']);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'id' => $featuredRequest->id,
                'requested_at' => $featuredRequest->requested_at->format('M j, Y g:i A'),
                'processed_at' => $featuredRequest->processed_at ? $featuredRequest->processed_at->format('M j, Y g:i A') : null,
                'status' => $featuredRequest->status === 'approved' ? 'featured' : $featuredRequest->status,
                'admin_notes' => $featuredRequest->admin_notes,
                'can_be_processed' => $featuredRequest->canBeProcessed(),
                'vehicle' => [
                    'brand' => $featuredRequest->vehicle->brand,
                    'model' => $featuredRequest->vehicle->model,
                    'year' => $featuredRequest->vehicle->year,
                    'price' => $featuredRequest->vehicle->price,
                    'location' => $featuredRequest->vehicle->location,
                    'is_featured' => $featuredRequest->vehicle->is_featured,
                ],
                'user' => [
                    'name' => $featuredRequest->user->name,
                    'email' => $featuredRequest->user->email,
                    'account_type' => $featuredRequest->user->account_type,
                    'phone' => $featuredRequest->user->phone,
                ],
            ]);
        }

        return view('admin.featured-request-details', compact('featuredRequest'));
    }

    private function sendNotification(FeaturedRequest $featuredRequest, string $status): void
    {
        $statusText = $status === 'approved' ? 'approved' : 'denied';
        $message = "Your featured request for vehicle '{$featuredRequest->vehicle->brand} {$featuredRequest->vehicle->model}' has been {$statusText}.";

        if ($featuredRequest->admin_notes) {
            $message .= " Admin notes: {$featuredRequest->admin_notes}";
        }

        Message::create([
            'vehicle_id' => $featuredRequest->vehicle_id,
            'buyer_id' => $featuredRequest->user_id,
            'seller_id' => $featuredRequest->vehicle->user_id,
            'message' => $message,
            'status' => 'new',
        ]);
    }
}
