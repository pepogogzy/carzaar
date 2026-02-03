<?php

use App\Models\FeaturedRequest;
use App\Models\User;
use App\Models\Vehicle;

Route::get('/test-featured', function () {
    $vehicle = Vehicle::find(11);
    $user = User::where('email', 'seller@test.com')->first();

    echo 'Vehicle ID: '.$vehicle->id."\n";
    echo 'Vehicle Owner ID: '.$vehicle->user_id."\n";
    echo 'User ID: '.($user ? $user->id : 'null')."\n";
    echo 'User Account Type: '.($user ? $user->account_type : 'null')."\n";
    echo 'isSeller: '.($user && $user->isSeller() ? 'true' : 'false')."\n";
    echo 'Is Owner: '.($user && $vehicle->user_id == $user->id ? 'true' : 'false')."\n";

    $existingRequest = FeaturedRequest::where('vehicle_id', $vehicle->id)
        ->whereIn('status', ['pending', 'approved'])
        ->first();
    echo 'Existing Request: '.($existingRequest ? 'Found - Status: '.$existingRequest->status : 'None')."\n";

    // Check the condition
    $shouldShow = $user && $user->isSeller() && $vehicle->user_id == $user->id;
    echo 'Should Show Button: '.($shouldShow ? 'YES' : 'NO')."\n";

    return 'Test complete';
});
