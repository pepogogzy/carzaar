<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Date;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Admin User
        $admin = User::firstOrCreate(
            ['email' => 'pepo@carzaar.com'],
            [
                'name' => 'Pepo Gogzy',
                'password' => bcrypt('password'),
                'account_type' => 'admin',
                'phone' => '+1 555-0001',
                'is_active' => true,
                'is_admin' => true,
                'email_verified_at' => Date::now(),
            ]
        );

        // Company Seller 1: Auto Milano
        $autoMilano = User::firstOrCreate(
            ['email' => 'info@automilano.com'],
            [
                'name' => 'Auto Milano',
                'password' => bcrypt('password'),
                'account_type' => 'seller',
                'seller_type' => 'company',
                'phone' => '+1 555-0123',
                'is_active' => true,
                'is_admin' => false,
                'email_verified_at' => Date::now(),
            ]
        );

        // Create company profile for Auto Milano
        CompanyProfile::firstOrCreate(
            ['user_id' => $autoMilano->id],
            [
                'address' => '123 Via Montenapoleone',
                'city' => 'Milan',
                'postal_code' => '20121',
                'website' => 'https://automilano.com',
            ]
        );

        // Company Seller 2: Neuer Auto
        $neuerAuto = User::firstOrCreate(
            ['email' => 'contact@neuerauto.de'],
            [
                'name' => 'Neuer Auto',
                'password' => bcrypt('password'),
                'account_type' => 'seller',
                'seller_type' => 'company',
                'phone' => '+49 30 12345678',
                'is_active' => true,
                'is_admin' => false,
                'email_verified_at' => Date::now(),
            ]
        );

        // Create company profile for Neuer Auto
        CompanyProfile::firstOrCreate(
            ['user_id' => $neuerAuto->id],
            [
                'address' => '456 Kurfürstendamm',
                'city' => 'Berlin',
                'postal_code' => '10707',
                'website' => 'https://neuerauto.de',
            ]
        );

        // Individual Seller: Mark Hoffman
        $markHoffman = User::firstOrCreate(
            ['email' => 'mark.hoffman@email.com'],
            [
                'name' => 'Mark Hoffman',
                'password' => bcrypt('password'),
                'account_type' => 'seller',
                'seller_type' => 'individual',
                'phone' => '+1 555-0246',
                'is_active' => true,
                'is_admin' => false,
                'email_verified_at' => Date::now(),
            ]
        );

        // Buyer
        $buyer = User::firstOrCreate(
            ['email' => 'james.anderson@email.com'],
            [
                'name' => 'James Anderson',
                'password' => bcrypt('password'),
                'account_type' => 'buyer',
                'seller_type' => null,
                'phone' => '+1 555-0345',
                'is_active' => true,
                'is_admin' => false,
                'email_verified_at' => Date::now(),
            ]
        );

        $this->call([
            BrandSeeder::class,
            VehicleSeeder::class,
        ]);
    }
}
