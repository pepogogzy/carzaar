<?php

echo "Fixing vehicle assignments to random sellers...\n";

// Get all seller users
$sellers = \Illuminate\Support\Facades\DB::table('users')->where('account_type', 'seller')->get();

if ($sellers->count() === 0) {
    echo "No sellers found in database. Skipping vehicle update.\n";
    exit(0);
}

echo "Found {$sellers->count()} sellers.\n";

// Get all vehicles and update them to random sellers
$vehicles = \Illuminate\Support\Facades\DB::table('vehicles')->get();
$updatedCount = 0;

foreach ($vehicles as $vehicle) {
    $randomSeller = $sellers->random();
    
    // Only update if current user_id is not a seller (like pepo gogzy)
    $currentUser = \Illuminate\Support\Facades\DB::table('users')->where('id', $vehicle->user_id)->first();
    if (!$currentUser || $currentUser->account_type !== 'seller') {
        \Illuminate\Support\Facades\DB::table('vehicles')->where('id', $vehicle->id)->update([
            'user_id' => $randomSeller->id
        ]);
        $updatedCount++;
    }
}

echo "Updated {$updatedCount} vehicles to random sellers.\n";
echo "Vehicle assignment fix completed.\n";