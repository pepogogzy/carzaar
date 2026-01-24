<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\Request;

echo "=== Web Request Authentication Test ===" . PHP_EOL;

// Simulate a login request like the one coming from the form
$requestData = [
    'email' => 'testbuyer@example.com',
    'password' => 'password123',
];

$request = Request::create('/login', 'POST', $requestData);

// Create LoginRequest instance
$loginRequest = LoginRequest::createFromBase($request);
$loginRequest->setContainer($app);
$loginRequest->setRedirector($app['redirect']);

echo "Testing with LoginRequest for buyer..." . PHP_EOL;

try {
    $loginRequest->validate();
    echo "✓ Request validation passed" . PHP_EOL;
    
    // Try to authenticate
    $loginRequest->authenticate();
    echo "✓ Authentication successful" . PHP_EOL;
    
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "✗ Validation failed: " . $e->getMessage() . PHP_EOL;
    $errors = $e->errors();
    foreach ($errors as $field => $messages) {
        echo "  - $field: " . implode(', ', $messages) . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "✗ Authentication failed with exception: " . $e->getMessage() . PHP_EOL;
}

// Test with seller
$requestData = [
    'email' => 'testseller@example.com',
    'password' => 'password123',
];

$request = Request::create('/login', 'POST', $requestData);
$loginRequest = LoginRequest::createFromBase($request);
$loginRequest->setContainer($app);
$loginRequest->setRedirector($app['redirect']);

echo PHP_EOL . "Testing with LoginRequest for seller..." . PHP_EOL;

try {
    $loginRequest->validate();
    echo "✓ Request validation passed" . PHP_EOL;
    
    $loginRequest->authenticate();
    echo "✓ Authentication successful" . PHP_EOL;
    
} catch (\Illuminate\Validation\ValidationException $e) {
    echo "✗ Validation failed: " . $e->getMessage() . PHP_EOL;
    $errors = $e->errors();
    foreach ($errors as $field => $messages) {
        echo "  - $field: " . implode(', ', $messages) . PHP_EOL;
    }
} catch (\Exception $e) {
    echo "✗ Authentication failed with exception: " . $e->getMessage() . PHP_EOL;
}

