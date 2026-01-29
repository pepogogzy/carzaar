<?php

use App\Models\Brand;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $vehicles = DB::table('vehicles')->get();

        foreach ($vehicles as $vehicle) {
            if (! empty($vehicle->brand)) {
                $brand = Brand::where('name', $vehicle->brand)->first();
                if ($brand) {
                    DB::table('vehicles')
                        ->where('id', $vehicle->id)
                        ->update(['brand_id' => $brand->id]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('vehicles')->update(['brand_id' => null]);
    }
};
