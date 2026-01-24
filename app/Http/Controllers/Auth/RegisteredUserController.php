<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrationRequest;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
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
            'all_data' => $request->all()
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
            Log::info('Register New User:' . $user);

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
                'request_data' => $request->all()
            ]);
            
            return back()->withErrors(['registration' => 'Registration failed: ' . $e->getMessage()]);
        }
    }
}
