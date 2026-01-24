<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

// Simulate a real HTTP POST request to login
$request = Illuminate\Http\Request::create(
    '/login',
    'POST',
    [
        'email' => 'testbuyer2@example.com',
        'password' => 'password123',
        '_token' => csrf_token(),
    ]
);

$response = $kernel->handle($request);

echo "=== Simulating Real Login Request ===" . PHP_EOL;
echo "Request Method: " . $request->method() . PHP_EOL;
echo "Request URI: " . $request->uri() . PHP_EOL;
echo "Response Status: " . $response->getStatusCode() . PHP_EOL;

if ($response->getStatusCode() === 302) {
    echo "Redirect Location: " . $response->headers->get('Location') . PHP_EOL;
} elseif ($response->getStatusCode() === 200) {
    $content = $response->getContent();
    if (strpos($content, 'These credentials do not match our records') !== false) {
        echo "Found 'credentials do not match' error in response!" . PHP_EOL;
    } elseif (strpos($content, 'dashboard') !== false) {
        echo "Login appears successful, redirected to dashboard area" . PHP_EOL;
    }
}

// Check if user is authenticated
$user = Auth::user();
if ($user) {
    echo "Authenticated User: " . $user->email . " (" . $user->account_type . ")" . PHP_EOL;
} else {
    echo "No authenticated user" . PHP_EOL;
}

$kernel->terminate($request, $response);

