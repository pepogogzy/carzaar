<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompanyProfileUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\CompanyProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit-profile', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());
        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the company profile information.
     */
    public function updateCompanyProfile(CompanyProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        // Ensure user is a company seller
        if (! $user->isCompanySeller()) {
            abort(403, 'Unauthorized action.');
        }

        // Get or create company profile
        $companyProfile = $user->companyProfile ?? new CompanyProfile;
        $companyProfile->user_id = $user->id;

        // Update company profile fields
        $companyProfile->address = $request->validated()['address'];
        $companyProfile->city = $request->validated()['city'];
        $companyProfile->postal_code = $request->validated()['postal_code'];
        $companyProfile->website = $request->validated()['website'] ?? null;

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if it exists
            if ($companyProfile->logo && Storage::disk('public')->exists('logos/'.$companyProfile->logo)) {
                Storage::disk('public')->delete('logos/'.$companyProfile->logo);
            }

            // Upload new logo
            $logoFile = $request->file('logo');
            $logoName = time().'_'.$logoFile->getClientOriginalName();
            $logoFile->storeAs('logos', $logoName, 'public');
            $companyProfile->logo = $logoName;
        }

        $companyProfile->save();

        return Redirect::route('profile.edit')->with('status', 'company-profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
