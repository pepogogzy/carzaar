<?php

require_once __DIR__ . '/vendor/autoload.php';

use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

// Bootstrap Laravel
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Authentication Test ===" . PHP_EOL;

// Test existing users
$users = User::all();
echo "Total users found: " . $users->count() . PHP_EOL;

foreach ($users as $user) {
    echo "User: {$user->email} ({$user->account_type})" . PHP_EOL;
    echo "  - Email verified: " . ($user->email_verified_at ? 'Yes' : 'No') . PHP_EOL;
    echo "  - Is active: " . ($user->is_active ? 'Yes' : 'No') . PHP_EOL;
    echo "  - Has verified email: " . ($user->hasVerifiedEmail() ? 'Yes' : 'No') . PHP_EOL;
    echo PHP_EOL;
}

// Test password verification
$sellerUser = User::where('account_type', 'seller')->first();
if ($sellerUser) {
    $testPassword = 'password';
    echo "Testing seller password verification:" . PHP_EOL;
    echo "  - Password matches: " . (Hash::check($testPassword, $sellerUser->password) ? 'Yes' : 'No') . PHP_EOL;
}

// Test buyer creation and login
echo "Creating test buyer..." . PHP_EOL;
$testBuyerData = [
    'name' => 'Test Buyer',
    'email' => 'testbuyer@example.com',
    'password' => Hash::make('password123'),
    'account_type' => 'buyer',
    'is_active' => true,
];

// Check if user already exists
$existingBuyer = User::where('email', 'testbuyer@example.com')->first();
if ($existingBuyer) {
    echo "Deleting existing test buyer..." . PHP_EOL;
    $existingBuyer->delete();
}

$buyer = User::create($testBuyerData);
echo "Created buyer: {$buyer->email}" . PHP_EOL;
echo "  - Email verified: " . ($buyer->email_verified_at ? 'Yes' : 'No') . PHP_EOL;
echo "  - Has verified email: " . ($buyer->hasVerifiedEmail() ? 'Yes' : 'No') . PHP_EOL;

// Test authentication manually
echo "Testing manual authentication..." . PHP_EOL;
$credentials = ['email' => 'testbuyer@example.com', 'password' => 'password123'];
$authResult = Auth::attempt($credentials);
echo "  - Auth attempt result: " . ($authResult ? 'Success' : 'Failed') . PHP_EOL;

// Test with Laravel's Auth::validate()
echo "Testing password validation..." . PHP_EOL;
$validationResult = Auth::validate($credentials);
echo "  - Validation result: " . ($validationResult ? 'Success' : 'Failed') . PHP_EOL;

