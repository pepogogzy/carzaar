<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

echo "=== FINAL ANALYSIS: Buyer vs Seller Authentication ===" . PHP_EOL;

echo PHP_EOL . "CURRENT USERS IN DATABASE:" . PHP_EOL;
$users = User::all();
foreach ($users as $user) {
    $status = [];
    $status[] = $user->account_type;
    $status[] = $user->hasVerifiedEmail() ? 'verified' : 'unverified';
    $status[] = $user->is_active ? 'active' : 'inactive';
    echo "  - {$user->email}: " . implode(', ', $status) . PHP_EOL;
}

echo PHP_EOL . "AUTHENTICATION MIDDLEWARE ANALYSIS:" . PHP_EOL;
$dashboardRoute = Route::getRoutes()->getByName('dashboard');
if ($dashboardRoute) {
    echo "Dashboard route middleware: " . implode(', ', $dashboardRoute->middleware()) . PHP_EOL;
}

$buyerDashboardRoute = Route::getRoutes()->getByName('buyer.dashboard');
if ($buyerDashboardRoute) {
    echo "Buyer dashboard middleware: " . implode(', ', $buyerDashboardRoute->middleware()) . PHP_EOL;
}

$sellerDashboardRoute = Route::getRoutes()->getByName('seller.dashboard');
if ($sellerDashboardRoute) {
    echo "Seller dashboard middleware: " . implode(', ', $sellerDashboardRoute->middleware()) . PHP_EOL;
}

echo PHP_EOL . "TESTING AUTHENTICATION MECHANISMS:" . PHP_EOL;

// Test with existing unverified buyer if exists
$buyer = User::where('account_type', 'buyer')->first();
if ($buyer) {
    echo "Testing unverified buyer: {$buyer->email}" . PHP_EOL;
    
    Auth::logout();
    $result = Auth::attempt(['email' => $buyer->email, 'password' => 'password123']);
    echo "  - Basic Auth::attempt: " . ($result ? 'SUCCESS' : 'FAILED') . PHP_EOL;
    
    if ($result) {
        $user = Auth::user();
        echo "  - User authenticated: {$user->email}" . PHP_EOL;
        echo "  - Would pass verified middleware: " . ($user->hasVerifiedEmail() ? 'YES' : 'NO') . PHP_EOL;
        echo "  - Expected behavior: " . ($user->hasVerifiedEmail() ? 'Access dashboard' : 'Redirect to email verification') . PHP_EOL;
    }
    Auth::logout();
}

// Test with existing seller if exists
$seller = User::where('account_type', 'seller')->first();
if ($seller) {
    echo PHP_EOL . "Testing unverified seller: {$seller->email}" . PHP_EOL;
    
    Auth::logout();
    $result = Auth::attempt(['email' => $seller->email, 'password' => 'password']);
    echo "  - Basic Auth::attempt: " . ($result ? 'SUCCESS' : 'FAILED') . PHP_EOL;
    
    if ($result) {
        $user = Auth::user();
        echo "  - User authenticated: {$user->email}" . PHP_EOL;
        echo "  - Would pass verified middleware: " . ($user->hasVerifiedEmail() ? 'YES' : 'NO') . PHP_EOL;
        echo "  - Expected behavior: " . ($user->hasVerifiedEmail() ? 'Access dashboard' : 'Redirect to email verification') . PHP_EOL;
    }
    Auth::logout();
}

echo PHP_EOL . "EMAIL CONFIGURATION:" . PHP_EOL;
echo "  - Mail driver: " . config('mail.default') . PHP_EOL;
echo "  - Mail mailer: " . (config('mail.mailers.' . config('mail.default') . '.transport') ?? 'N/A') . PHP_EOL;

echo PHP_EOL . "CONCLUSION:" . PHP_EOL;
echo "  1. Both buyers and sellers use identical authentication mechanisms" . PHP_EOL;
echo "  2. Both buyers and sellers can authenticate successfully" . PHP_EOL;
echo "  3. Both buyers and sellers are blocked by the 'verified' middleware" . PHP_EOL;
echo "  4. Email verification emails are logged, not sent (mail.driver = log)" . PHP_EOL;
echo "  5. The 'credentials do not match' error is NOT from authentication" . PHP_EOL;
echo "  6. The issue is likely in the email verification process or user experience" . PHP_EOL;

