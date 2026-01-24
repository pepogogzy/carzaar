<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreInquiryRequest;
use App\Http\Requests\UpdateInquiryStatusRequest;
use App\Models\Inquiry;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InquiryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(StoreInquiryRequest $request, Vehicle $vehicle)
    {

        // Prevent users from contacting themselves
        if (Auth::user()->id === $vehicle->user_id) {
            return back()->with('error', 'You cannot contact yourself about your own listing.');
        }

        // Check if there's already an active inquiry
        $existingInquiry = Inquiry::where('vehicle_id', $vehicle->id)
            ->where('buyer_id', Auth::user()->id)
            ->where('seller_id', $vehicle->user_id)
            ->where('status', '!=', 'closed')
            ->first();

        if ($existingInquiry) {
            return back()->with('info', 'You already have an active inquiry for this vehicle.');
        }

        Inquiry::create([
            'vehicle_id' => $vehicle->id,
            'buyer_id' => Auth::user()->id,
            'seller_id' => $vehicle->user_id,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return back()->with('success', 'Your message has been sent to the seller!');
    }

    public function index()
    {
        $user = Auth::user();
        
        if ($user->isSeller()) {
            // Show inquiries received by this seller
            $inquiries = Inquiry::where('seller_id', $user->id)
                ->with(['vehicle', 'buyer'])
                ->latest()
                ->get();
        } else {
            // Show inquiries sent by this buyer
            $inquiries = Inquiry::where('buyer_id', $user->id)
                ->with(['vehicle', 'seller'])
                ->latest()
                ->get();
        }

        return view('inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry)
    {
        $user = Auth::user();
        
        // Only allow the buyer or seller to view the inquiry
        if ($inquiry->buyer_id !== $user->id && $inquiry->seller_id !== $user->id) {
            abort(403);
        }

        return view('inquiries.show', compact('inquiry'));
    }

    public function update(UpdateInquiryStatusRequest $request, Inquiry $inquiry)
    {
        $user = Auth::user();
        
        // Only allow the seller to update the inquiry status
        if ($inquiry->seller_id !== $user->id) {
            abort(403);
        }

        $inquiry->update(['status' => $request->status]);

        return back()->with('success', 'Inquiry status updated successfully!');
    }
}