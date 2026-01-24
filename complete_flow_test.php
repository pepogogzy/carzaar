<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

echo "=== Complete Login Flow Test ===" . PHP_EOL;

// Clean up any existing test users
User::where('email', 'testbuyer@example.com')->delete();
User::where('email', 'testseller@example.com')->delete();

// Create test buyer
$buyer = User::create([
    'name' => 'Test Buyer',
    'email' => 'testbuyer@example.com',
    'password' => Hash::make('password123'),
    'account_type' => 'buyer',
    'is_active' => true,
]);

// Create test seller
$seller = User::create([
    'name' => 'Test Seller',
    'email' => 'testseller@example.com',
    'password' => Hash::make('password123'),
    'account_type' => 'seller',
    'seller_type' => 'individual',
    'is_active' => true,
]);

echo "Created test users:" . PHP_EOL;
echo "  - Buyer: {$buyer->email} (verified: " . ($buyer->hasVerifiedEmail() ? 'Yes' : 'No') . ")" . PHP_EOL;
echo "  - Seller: {$seller->email} (verified: " . ($seller->hasVerifiedEmail() ? 'Yes' : 'No') . ")" . PHP_EOL;

// Test login flow for buyer
echo PHP_EOL . "=== Testing Buyer Login Flow ===" . PHP_EOL;
Auth::logout();
$buyerCredentials = ['email' => 'testbuyer@example.com', 'password' => 'password123'];

if (Auth::attempt($buyerCredentials)) {
    echo "✓ Buyer authentication successful" . PHP_EOL;
    $user = Auth::user();
    echo "  - Logged in as: {$user->email} ({$user->account_type})" . PHP_EOL;
    
    // Simulate redirect to dashboard (where verified middleware runs)
    echo "  - Simulating redirect to dashboard..." . PHP_EOL;
    
    // Check if user would pass the verified middleware
    if ($user->hasVerifiedEmail()) {
        echo "  ✓ Would pass email verification middleware" . PHP_EOL;
    } else {
        echo "  ✗ Would be redirected by email verification middleware" . PHP_EOL;
    }
} else {
    echo "✗ Buyer authentication failed" . PHP_EOL;
}

// Test login flow for seller
echo PHP_EOL . "=== Testing Seller Login Flow ===" . PHP_EOL;
Auth::logout();
$sellerCredentials = ['email' => 'testseller@example.com', 'password' => 'password123'];

if (Auth::attempt($sellerCredentials)) {
    echo "✓ Seller authentication successful" . PHP_EOL;
    $user = Auth::user();
    echo "  - Logged in as: {$user->email} ({$user->account_type})" . PHP_EOL;
    
    // Simulate redirect to dashboard
    echo "  - Simulating redirect to dashboard..." . PHP_EOL;
    
    if ($user->hasVerifiedEmail()) {
        echo "  ✓ Would pass email verification middleware" . PHP_EOL;
    } else {
        echo "  ✗ Would be redirected by email verification middleware" . PHP_EOL;
    }
} else {
    echo "✗ Seller authentication failed" . PHP_EOL;
}

