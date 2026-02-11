<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class FixVehicleAssignments extends Command
{
    protected $signature = 'vehicles:fix-assignments';
    protected $description = 'Fix vehicle assignments to random sellers';

    public function handle()
    {
        $this->info('Fixing vehicle assignments to random sellers...');

        try {
            // Test database connection
            DB::connection()->getPdo();
            $this->info('Database connection successful.');
        } catch (\Exception $e) {
            $this->error('Database connection failed: ' . $e->getMessage());
            return 1;
        }

        // Get all seller users
        $sellers = DB::table('users')->where('account_type', 'seller')->get();

        if ($sellers->count() === 0) {
            $this->info('No sellers found in database. Skipping vehicle update.');
            return 0;
        }

        $this->info("Found {$sellers->count()} sellers.");

        // Get all vehicles and update them to random sellers
        $vehicles = DB::table('vehicles')->get();
        $updatedCount = 0;

        foreach ($vehicles as $vehicle) {
            $randomSeller = $sellers->random();
            
            // Force update ALL vehicles to random sellers (not just non-sellers)
            DB::table('vehicles')->where('id', $vehicle->id)->update([
                'user_id' => $randomSeller->id
            ]);
            $updatedCount++;
            
            $this->info("Updated vehicle ID {$vehicle->id} to seller ID {$randomSeller->id}");
        }

        $this->info("Updated {$updatedCount} vehicles to random sellers.");
        $this->info('Vehicle assignment fix completed.');

        return 0;
    }
}