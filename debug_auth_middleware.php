<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Http\Request;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Auth\Events\Verified;
use App\Models\User;

echo "=== Email Verification Middleware Test ===" . PHP_EOL;

// Get the verification middleware
$middleware = new EnsureEmailIsVerified();

// Test with unverified buyer
$buyer = User::where('account_type', 'buyer')->first();
if ($buyer) {
    echo "Testing buyer: {$buyer->email}" . PHP_EOL;
    echo "  - Has verified email: " . ($buyer->hasVerifiedEmail() ? 'Yes' : 'No') . PHP_EOL;
    
    // Create a mock request
    $request = Request::create('/dashboard', 'GET');
    
    // Mock the authenticated user
    Auth::login($buyer);
    
    try {
        $response = $middleware->handle($request, function() {
            return new \Illuminate\Http\Response('OK');
        });
        echo "  - Middleware result: " . $response->getStatusCode() . PHP_EOL;
    } catch (\Exception $e) {
        echo "  - Middleware threw exception: " . $e->getMessage() . PHP_EOL;
    }
}

// Test with seller for comparison
$seller = User::where('account_type', 'seller')->first();
if ($seller) {
    echo PHP_EOL . "Testing seller: {$seller->email}" . PHP_EOL;
    echo "  - Has verified email: " . ($seller->hasVerifiedEmail() ? 'Yes' : 'No') . PHP_EOL;
    
    Auth::logout();
    Auth::login($seller);
    
    $request = Request::create('/dashboard', 'GET');
    
    try {
        $response = $middleware->handle($request, function() {
            return new \Illuminate\Http\Response('OK');
        });
        echo "  - Middleware result: " . $response->getStatusCode() . PHP_EOL;
    } catch (\Exception $e) {
        echo "  - Middleware threw exception: " . $e->getMessage() . PHP_EOL;
    }
}

