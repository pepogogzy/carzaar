<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $seller = User::firstOrCreate(
            ['email' => 'seller@carzaar.com'],
            [
                'name' => 'Carzaar Seller',
                'password' => bcrypt('password'),
                'account_type' => 'seller',
                'seller_type' => 'company',
                'phone' => '+1 555-0123',
                'is_active' => true,
                'is_admin' => false,
            ]
        );

        $this->call([
            BrandSeeder::class,
            VehicleSeeder::class,
        ]);
    }
}
