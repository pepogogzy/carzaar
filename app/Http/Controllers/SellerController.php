<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Vehicle;

class SellerController extends Controller
{
    public function show(User $user)
    {
        // Verify this is a seller
        if (! $user->isSeller()) {
            abort(404, 'Seller not found');
        }

        // Get seller's active vehicles
        $vehicles = Vehicle::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('primaryImage')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('sellers.show', [
            'seller' => $user,
            'vehicles' => $vehicles,
        ]);
    }
}
