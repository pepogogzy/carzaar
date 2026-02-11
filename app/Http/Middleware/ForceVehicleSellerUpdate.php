<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ForceVehicleSellerUpdate
{
    public function handle(Request $request, Closure $next)
    {
        // Only run once per request by checking a flag
        if (!app()->has('vehicle_seller_update_done')) {
            $this->fixVehicleAssignments();
            app()->instance('vehicle_seller_update_done', true);
        }

        return $next($request);
    }

    private function fixVehicleAssignments()
    {
        try {
            // Get all seller users
            $sellers = DB::table('users')->where('account_type', 'seller')->get();

            if ($sellers->count() === 0) {
                return;
            }

            // Check if any vehicles are still assigned to non-sellers (like pepo gogzy)
            $vehiclesNeedingUpdate = DB::table('vehicles')
                ->whereNotIn('user_id', function($query) {
                    $query->select('id')->from('users')->where('account_type', 'seller');
                })
                ->get();

            if ($vehiclesNeedingUpdate->count() > 0) {
                // Update all vehicles that are assigned to non-sellers
                foreach ($vehiclesNeedingUpdate as $vehicle) {
                    $randomSeller = $sellers->random();
                    DB::table('vehicles')->where('id', $vehicle->id)->update([
                        'user_id' => $randomSeller->id
                    ]);
                }

                // Log the update (you can check this in your logs)
                \Log::info('Force updated ' . $vehiclesNeedingUpdate->count() . ' vehicles to random sellers');
            }
        } catch (\Exception $e) {
            // Silently fail to avoid breaking the app
            \Log::error('Vehicle seller update failed: ' . $e->getMessage());
        }
    }
}