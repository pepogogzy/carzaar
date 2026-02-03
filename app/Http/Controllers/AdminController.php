<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\FeaturedRequest;
use App\Models\User;
use App\Models\Vehicle;

class AdminController extends Controller
{
    public function dashboard()
    {
        $recentContacts = Contact::with('user')->latest()->take(5)->get();
        $pendingFeaturedRequests = FeaturedRequest::with(['vehicle', 'user'])
            ->pending()
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'contacts' => $recentContacts,
            'pendingFeaturedRequests' => $pendingFeaturedRequests,
        ]);
    }

    public function users()
    {
        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    public function vehicles()
    {
        $vehicles = Vehicle::with('user', 'images')->latest()->get();

        return view('admin.vehicles', compact('vehicles'));
    }
}
