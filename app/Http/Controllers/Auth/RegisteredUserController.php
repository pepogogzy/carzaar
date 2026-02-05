<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationRequest;
use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(RegistrationRequest $request): RedirectResponse
    {
        Log::info('Registration attempt received', [
            'account_type' => $request->account_type,
            'email' => $request->email,
            'all_data' => $request->all(),
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'account_type' => $request->account_type,
            'phone' => $request->phone,
        ];

        if ($request->account_type === 'seller') {
            $userData['seller_type'] = $request->seller_type;
        }

        try {
            Log::info('Attempting to create user with data', $userData);
            $user = User::create($userData);
            Log::info('Register New User:'.$user);

            // Create company profile if it's a company seller
            if ($request->account_type === 'seller' && $request->seller_type === 'company') {
                Log::info('Creating company profile for user', [
                    'user_id' => $user->id,
                    'account_type' => $request->account_type,
                    'seller_type' => $request->seller_type,
                    'request_all' => $request->all(),
                ]);

                try {
                    $companyData = [
                        'user_id' => $user->id,
                        'company_name' => $request->name, // Use the name field as company name
                        'address' => $request->address,
                        'city' => $request->city,
                        'postal_code' => $request->postal_code,
                        'website' => $request->website,
                    ];

                    Log::info('Company data prepared', ['companyData' => $companyData]);

                    // Handle logo upload if provided
                    if ($request->hasFile('logo')) {
                        $logo = $request->file('logo');
                        $logoPath = $logo->store('logos', 'public');
                        $companyData['logo'] = $logoPath;
                        Log::info('Logo uploaded', ['path' => $logoPath]);
                    }

                    $companyProfile = CompanyProfile::create($companyData);
                    Log::info('Company profile created successfully', ['company_id' => $companyProfile->id]);
                } catch (\Exception $e) {
                    Log::error('Company profile creation failed', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                    throw $e;
                }
            } else {
                Log::info('Skipping company profile creation', [
                    'account_type' => $request->account_type,
                    'seller_type' => $request->seller_type,
                ]);
            }

            // Auto-verify buyers
            if ($request->account_type === 'buyer') {
                Log::info('Auto-verifying buyer account');
                $user->email_verified_at = now();
                $user->save();
                Log::info('Buyer account auto-verified');
            }

            event(new Registered($user));
            Log::info('Registered event dispatched');

            Auth::login($user);
            Log::info('User logged in successfully');

            return redirect(route('dashboard', absolute: false));
        } catch (\Exception $e) {
            Log::error('Registration failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);

            return back()->withErrors(['registration' => 'Registration failed: '.$e->getMessage()]);
        }
    }
}
