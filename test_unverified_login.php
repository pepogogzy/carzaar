<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Auth;

echo "=== Test Unverified User Login ===" . PHP_EOL;

// Test with unverified buyer
$buyerEmail = 'testbuyer2@example.com';
$buyerPassword = 'password123';

echo "Testing buyer login: $buyerEmail" . PHP_EOL;

// Clear any existing auth
Auth::logout();

$buyerAuth = Auth::attempt([
    'email' => $buyerEmail, 
    'password' => $buyerPassword
]);

echo "  - Auth::attempt result: " . ($buyerAuth ? 'SUCCESS' : 'FAILED') . PHP_EOL;

if ($buyerAuth) {
    $user = Auth::user();
    echo "  - User ID: {$user->id}" . PHP_EOL;
    echo "  - Account Type: {$user->account_type}" . PHP_EOL;
    echo "  - Email Verified: " . ($user->hasVerifiedEmail() ? 'YES' : 'NO') . PHP_EOL;
    echo "  - Is Active: " . ($user->is_active ? 'YES' : 'NO') . PHP_EOL;
}

// Test with unverified seller
$sellerEmail = 'testseller2@example.com';
$sellerPassword = 'password123';

echo PHP_EOL . "Testing seller login: $sellerEmail" . PHP_EOL;

Auth::logout();

$sellerAuth = Auth::attempt([
    'email' => $sellerEmail, 
    'password' => $sellerPassword
]);

echo "  - Auth::attempt result: " . ($sellerAuth ? 'SUCCESS' : 'FAILED') . PHP_EOL;

if ($sellerAuth) {
    $user = Auth::user();
    echo "  - User ID: {$user->id}" . PHP_EOL;
    echo "  - Account Type: {$user->account_type}" . PHP_EOL;
    echo "  - Email Verified: " . ($user->hasVerifiedEmail() ? 'YES' : 'NO') . PHP_EOL;
    echo "  - Is Active: " . ($user->is_active ? 'YES' : 'NO') . PHP_EOL;
}

// Test with verified seller (the one I manually verified)
echo PHP_EOL . "Testing verified seller login..." . PHP_EOL;

Auth::logout();

$verifiedSellerAuth = Auth::attempt([
    'email' => 'seller@carzaar.com', 
    'password' => 'password'
]);

echo "  - Auth::attempt result: " . ($verifiedSellerAuth ? 'SUCCESS' : 'FAILED') . PHP_EOL;

if ($verifiedSellerAuth) {
    $user = Auth::user();
    echo "  - User ID: {$user->id}" . PHP_EOL;
    echo "  - Account Type: {$user->account_type}" . PHP_EOL;
    echo "  - Email Verified: " . ($user->hasVerifiedEmail() ? 'YES' : 'NO') . PHP_EOL;
    echo "  - Is Active: " . ($user->is_active ? 'YES' : 'NO') . PHP_EOL;
}

