<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;
use App\Models\User;

echo "=== Comprehensive User Workflow Test ===" . PHP_EOL;

// Clean up test data
User::where('email', 'like', 'workflow_test_%')->delete();

echo PHP_EOL . "1. TESTING BUYER REGISTRATION AND LOGIN WORKFLOW" . PHP_EOL;
echo "---------------------------------------------" . PHP_EOL;

// Step 1: Register a buyer (simulate the exact registration process)
$registrationRequest = Request::create('/register', 'POST', [
    'name' => 'Test Buyer Workflow',
    'email' => 'workflow_test_buyer@example.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'account_type' => 'buyer',
    'phone' => '1234567890',
]);

$registeredUserController = new RegisteredUserController();
try {
    $response = $registeredUserController->store($registrationRequest);
    echo "✓ Buyer registration successful" . PHP_EOL;
    echo "  - Redirected to: " . $response->getTargetUrl() . PHP_EOL;
    
    // Check if user was created
    $buyer = User::where('email', 'workflow_test_buyer@example.com')->first();
    if ($buyer) {
        echo "  - User created with ID: {$buyer->id}" . PHP_EOL;
        echo "  - Account type: {$buyer->account_type}" . PHP_EOL;
        echo "  - Email verified: " . ($buyer->hasVerifiedEmail() ? 'YES' : 'NO') . PHP_EOL;
        echo "  - Is active: " . ($buyer->is_active ? 'YES' : 'NO') . PHP_EOL;
    }
} catch (Exception $e) {
    echo "✗ Buyer registration failed: " . $e->getMessage() . PHP_EOL;
}

// Step 2: Logout (simulate user logout)
Auth::logout();

// Step 3: Try to login again (this should work)
echo PHP_EOL . "2. TESTING BUYER LOGIN AFTER REGISTRATION" . PHP_EOL;
echo "-------------------------------------------" . PHP_EOL;

$loginRequest = Request::create('/login', 'POST', [
    'email' => 'workflow_test_buyer@example.com',
    'password' => 'password123',
]);

$loginRequest->setContainer($app);
$loginRequest->setRedirector($app['redirect']);

$loginRequestClass = new LoginRequest();
$loginRequestClass->setContainer($app);
$loginRequestClass->setRedirector($app['redirect']);

// Manually set the request data
$loginRequestClass->merge($loginRequest->all());

try {
    $loginRequestClass->authenticate();
    echo "✓ Buyer authentication successful" . PHP_EOL;
    
    $authenticatedUser = Auth::user();
    echo "  - Authenticated as: {$authenticatedUser->email}" . PHP_EOL;
    
    // Simulate the redirect to dashboard (where verification middleware would run)
    if ($authenticatedUser->hasVerifiedEmail()) {
        echo "  - Would access dashboard successfully" . PHP_EOL;
    } else {
        echo "  - Would be redirected to email verification" . PHP_EOL;
    }
    
} catch (Illuminate\Validation\ValidationException $e) {
    echo "✗ Buyer authentication failed" . PHP_EOL;
    echo "  - Error: " . $e->getMessage() . PHP_EOL;
    $errors = $e->errors();
    foreach ($errors as $field => $messages) {
        echo "  - $field: " . implode(', ', $messages) . PHP_EOL;
    }
}

Auth::logout();

echo PHP_EOL . "3. TESTING SELLER WORKFLOW FOR COMPARISON" . PHP_EOL;
echo "-----------------------------------------" . PHP_EOL;

// Test seller registration and login for comparison
$sellerRegistrationRequest = Request::create('/register', 'POST', [
    'name' => 'Test Seller Workflow',
    'email' => 'workflow_test_seller@example.com',
    'password' => 'password123',
    'password_confirmation' => 'password123',
    'account_type' => 'seller',
    'seller_type' => 'individual',
    'phone' => '0987654321',
]);

try {
    $response = $registeredUserController->store($sellerRegistrationRequest);
    echo "✓ Seller registration successful" . PHP_EOL;
    
    $seller = User::where('email', 'workflow_test_seller@example.com')->first();
    if ($seller) {
        echo "  - User created with ID: {$seller->id}" . PHP_EOL;
        echo "  - Account type: {$seller->account_type}" . PHP_EOL;
        echo "  - Email verified: " . ($seller->hasVerifiedEmail() ? 'YES' : 'NO') . PHP_EOL;
    }
} catch (Exception $e) {
    echo "✗ Seller registration failed: " . $e->getMessage() . PHP_EOL;
}

Auth::logout();

// Test seller login
$sellerLoginRequest = Request::create('/login', 'POST', [
    'email' => 'workflow_test_seller@example.com',
    'password' => 'password123',
]);

$sellerLoginRequestClass = new LoginRequest();
$sellerLoginRequestClass->setContainer($app);
$sellerLoginRequestClass->setRedirector($app['redirect']);
$sellerLoginRequestClass->merge($sellerLoginRequest->all());

try {
    $sellerLoginRequestClass->authenticate();
    echo "✓ Seller authentication successful" . PHP_EOL;
    
    $authenticatedSeller = Auth::user();
    echo "  - Authenticated as: {$authenticatedSeller->email}" . PHP_EOL;
    
} catch (Illuminate\Validation\ValidationException $e) {
    echo "✗ Seller authentication failed" . PHP_EOL;
    echo "  - Error: " . $e->getMessage() . PHP_EOL;
}

