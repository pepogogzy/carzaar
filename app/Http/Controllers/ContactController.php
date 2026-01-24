<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function index()
    {
        $contacts = Contact::with('user')->latest()->get();

        return view('admin.contacts', compact('contacts'));
    }

    public function store(ContactRequest $request)
    {
        try {
            Log::info('Contact form submission received');
            Log::info('Request data: '.json_encode($request->all()));

            $validated = $request->validated();

            Log::info('Validated data: '.json_encode($validated));

            // Add user information if logged in
            if (Auth::check()) {
                $validated['user_id'] = Auth::id();
            }

            // Store the contact form submission
            Contact::create($validated);

            // Return JSON for AJAX requests, redirect for regular requests
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Contact form submitted successfully!',
                ]);
            }

            return back()->with('status', 'contact-sent');

        } catch (\Illuminate\Session\TokenMismatchException $e) {
            // Handle CSRF token mismatch - redirect back with error
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expired. Please refresh the page and try again.',
                ], 419);
            }

            return back()
                ->with('error', 'Session expired. Please refresh the page and try again.')
                ->withInput($request->except(['_token']));

        } catch (\Exception $e) {
            Log::error('Contact form submission error: '.$e->getMessage());

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'An error occurred. Please try again.',
                ], 500);
            }

            return back()
                ->with('error', 'An error occurred. Please try again.')
                ->withInput($request->except(['_token']));
        }
    }

    public function show(Contact $contact)
    {
        return response()->json($contact);
    }
}
