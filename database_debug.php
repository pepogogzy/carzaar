<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\DB;

echo "=== Database Debug ===" . PHP_EOL;

// Get raw database data
echo "Raw database data:" . PHP_EOL;
$users = DB::table('users')->get();

foreach ($users as $user) {
    echo "ID: {$user->id}" . PHP_EOL;
    echo "  - Email: {$user->email}" . PHP_EOL;
    echo "  - Account Type: {$user->account_type}" . PHP_EOL;
    echo "  - Seller Type: " . ($user->seller_type ?? 'NULL') . PHP_EOL;
    echo "  - Email Verified At: " . ($user->email_verified_at ?? 'NULL') . PHP_EOL;
    echo "  - Is Active: " . ($user->is_active ? 'true' : 'false') . PHP_EOL;
    echo "  - Password (first 20 chars): " . substr($user->password, 0, 20) . "..." . PHP_EOL;
    echo "  - Remember Token: " . ($user->remember_token ?? 'NULL') . PHP_EOL;
    echo "  - Created At: {$user->created_at}" . PHP_EOL;
    echo "  - Updated At: {$user->updated_at}" . PHP_EOL;
    echo PHP_EOL;
}

// Test creating a new buyer and seller with exact same method as controller
echo "Creating users using same method as controller:" . PHP_EOL;

// Clean up test users
DB::table('users')->where('email', 'like', 'test%')->delete();

// Create buyer exactly like the controller
$buyerData = [
    'name' => 'Test Buyer',
    'email' => 'testbuyer2@example.com',
    'password' => Hash::make('password123'),
    'account_type' => 'buyer',
    'phone' => null,
];
$buyer = User::create($buyerData);

// Create seller exactly like the controller  
$sellerData = [
    'name' => 'Test Seller',
    'email' => 'testseller2@example.com', 
    'password' => Hash::make('password123'),
    'account_type' => 'seller',
    'seller_type' => 'individual',
    'phone' => null,
];
$seller = User::create($sellerData);

echo "Created buyer ID: {$buyer->id}" . PHP_EOL;
echo "Created seller ID: {$seller->id}" . PHP_EOL;

// Test authentication immediately
echo PHP_EOL . "Testing authentication immediately after creation:" . PHP_EOL;

$buyerAuth = Auth::attempt(['email' => 'testbuyer2@example.com', 'password' => 'password123']);
echo "  - Buyer auth: " . ($buyerAuth ? 'SUCCESS' : 'FAILED') . PHP_EOL;

$sellerAuth = Auth::attempt(['email' => 'testseller2@example.com', 'password' => 'password123']);
echo "  - Seller auth: " . ($sellerAuth ? 'SUCCESS' : 'FAILED') . PHP_EOL;

