<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all seller users
        $sellers = DB::table('users')->where('account_type', 'seller')->pluck('id');

        if ($sellers->isEmpty()) {
            // No sellers found, nothing to fix
            return;
        }

        // Get all vehicles currently assigned to non-sellers (like admin)
        $vehicles = DB::table('vehicles')->get();

        foreach ($vehicles as $vehicle) {
            // Check if current user_id is a seller
            $isSeller = DB::table('users')
                ->where('id', $vehicle->user_id)
                ->where('account_type', 'seller')
                ->exists();

            // If not assigned to a seller, assign to a random seller
            if (!$isSeller) {
                $randomSellerId = $sellers->random();

                DB::table('vehicles')
                    ->where('id', $vehicle->id)
                    ->update(['user_id' => $randomSellerId]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Cannot reverse this migration
    }
};
