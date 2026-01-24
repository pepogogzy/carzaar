<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Mail;

echo "=== Check Existing Sellers and Email Verification ===" . PHP_EOL;

$sellers = User::where('account_type', 'seller')->get();
$buyers = User::where('account_type', 'buyer')->get();

echo "Sellers:" . PHP_EOL;
foreach ($sellers as $seller) {
    echo "  - {$seller->email}: " . ($seller->hasVerifiedEmail() ? 'Verified' : 'Not Verified') . PHP_EOL;
    echo "    Created: {$seller->created_at}" . PHP_EOL;
    echo "    Updated: {$seller->updated_at}" . PHP_EOL;
}

echo PHP_EOL . "Buyers:" . PHP_EOL;
foreach ($buyers as $buyer) {
    echo "  - {$buyer->email}: " . ($buyer->hasVerifiedEmail() ? 'Verified' : 'Not Verified') . PHP_EOL;
    echo "    Created: {$buyer->created_at}" . PHP_EOL;
    echo "    Updated: {$buyer->updated_at}" . PHP_EOL;
}

// Check mail configuration
echo PHP_EOL . "Mail Configuration:" . PHP_EOL;
echo "  - Mail driver: " . config('mail.default') . PHP_EOL;
echo "  - Mail mailer: " . config('mail.mailers.' . config('mail.default') . '.transport') . PHP_EOL;

// Test if we can manually verify an existing seller
echo PHP_EOL . "Testing manual email verification for existing seller..." . PHP_EOL;
$firstSeller = $sellers->first();
if ($firstSeller && !$firstSeller->hasVerifiedEmail()) {
    echo "  - Before: " . ($firstSeller->hasVerifiedEmail() ? 'Verified' : 'Not Verified') . PHP_EOL;
    $firstSeller->markEmailAsVerified();
    $firstSeller->save();
    $firstSeller->refresh();
    echo "  - After: " . ($firstSeller->hasVerifiedEmail() ? 'Verified' : 'Not Verified') . PHP_EOL;
}

