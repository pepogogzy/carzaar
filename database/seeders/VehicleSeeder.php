<?php

namespace Database\Seeders;

use App\Models\Vehicle;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleSeeder extends Seeder
{
    public function run(): void
    {
        // If you have FK constraints, consider disabling FK checks around truncate.
        DB::table('vehicles')->truncate();

        $vehicles = [
            // 1) Toyota Camry (keep, normalize engine displacement)
            [
                'title' => '2019 Toyota Camry XSE V6',
                'brand' => 'Toyota',
                'model' => 'Camry',
                'year' => 2019,
                'mileage' => 45000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Silver',
                'doors' => 4,
                'seats' => 5,
                'price' => 24500,
                'horse_power' => 301,
                'engine_displacement' => 3500, // kept as "3.5L class" in cc
                'location' => 'Los Angeles, CA',
                'description' => 'Well-maintained 2019 Toyota Camry XSE V6 in excellent condition. Features include navigation, backup camera, premium sound system, and alloy wheels. Single owner, clean title, recently serviced.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 1250,
            ],

            // 2) Honda CR-V Hybrid (your displacement was wrong; hybrid is 2.0L in most trims)
            [
                'title' => '2021 Honda CR-V Hybrid EX',
                'brand' => 'Honda',
                'model' => 'CR-V',
                'year' => 2021,
                'mileage' => 28000,
                'fuel_type' => 'hybrid',
                'transmission' => 'automatic',
                'color' => 'Blue',
                'doors' => 5,
                'seats' => 5,
                'price' => 32100,
                'horse_power' => 212,
                'engine_displacement' => 2000,
                'location' => 'San Diego, CA',
                'description' => '2021 Honda CR-V Hybrid - Low mileage! Excellent fuel economy, spacious interior, Honda Sensing safety suite, Apple CarPlay/Android Auto. Garage kept, non-smoker.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 2100,
            ],

            // 3) BMW 330i (close enough; keep)
            [
                'title' => '2022 BMW 3 Series 330i',
                'brand' => 'BMW',
                'model' => '3 Series',
                'year' => 2022,
                'mileage' => 15000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Black',
                'doors' => 4,
                'seats' => 5,
                'price' => 45500,
                'horse_power' => 255,
                'engine_displacement' => 2000,
                'location' => 'San Francisco, CA',
                'description' => 'Luxury 2022 BMW 3 Series 330i in pristine condition. M Sport package, panoramic sunroof, premium leather interior, advanced driver assistance features. Clean CarFax available.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 3400,
            ],

            // 4) Ford F-150 3.0 Power Stroke diesel (keep)
            [
                'title' => '2020 Ford F-150 Lariat 3.0 Power Stroke',
                'brand' => 'Ford',
                'model' => 'F-150',
                'year' => 2020,
                'mileage' => 52000,
                'fuel_type' => 'diesel',
                'transmission' => 'automatic',
                'color' => 'White',
                'doors' => 4,
                'seats' => 5,
                'price' => 42800,
                'horse_power' => 250,
                'engine_displacement' => 3000,
                'location' => 'Phoenix, AZ',
                'description' => 'Powerful 2020 Ford F-150 Lariat with 3.0L Power Stroke Diesel. FX4 package, bed liner, towing package, navigation system. Perfect for work or weekend adventures.',
                'status' => 'active',
                'is_featured' => false,
                'views' => 1800,
            ],

            // 5) Tesla Model 3 (keep; engine_displacement 0 for EV is fine)
            [
                'title' => '2023 Tesla Model 3 Standard Range',
                'brand' => 'Tesla',
                'model' => 'Model 3',
                'year' => 2023,
                'mileage' => 8000,
                'fuel_type' => 'electric',
                'transmission' => 'automatic',
                'color' => 'Red',
                'doors' => 4,
                'seats' => 5,
                'price' => 38900,
                'horse_power' => 283,
                'engine_displacement' => 0,
                'location' => 'Seattle, WA',
                'description' => '2023 Tesla Model 3 Standard Range. Autopilot included, premium interior, 15-inch touchscreen. Clean title, one owner.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 5600,
            ],

            // 6) Mercedes C300 (keep, fix to 2.0L 255 hp)
            [
                'title' => '2018 Mercedes-Benz C-Class C300',
                'brand' => 'Mercedes-Benz',
                'model' => 'C-Class',
                'year' => 2018,
                'mileage' => 62000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'White',
                'doors' => 4,
                'seats' => 5,
                'price' => 34800,
                'horse_power' => 255,
                'engine_displacement' => 2000,
                'location' => 'Miami, FL',
                'description' => 'Elegant Mercedes-Benz C300 in excellent condition. Premium leather, sunroof, navigation, heated seats. Clean title.',
                'status' => 'active',
                'is_featured' => false,
                'views' => 1950,
            ],

            // 7) Audi Q5 (keep, fix to common 45 TFSI: 2.0L 261 hp)
            [
                'title' => '2022 Audi Q5 Premium Plus 45 TFSI quattro',
                'brand' => 'Audi',
                'model' => 'Q5',
                'year' => 2022,
                'mileage' => 34000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Gray',
                'doors' => 5,
                'seats' => 5,
                'price' => 41500,
                'horse_power' => 261,
                'engine_displacement' => 2000,
                'location' => 'Chicago, IL',
                'description' => 'Audi Q5 Premium Plus with Quattro all-wheel drive. Virtual cockpit, premium audio, panoramic sunroof. Garage kept.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 2890,
            ],

            // 8) VW Tiguan (keep)
            [
                'title' => '2017 Volkswagen Tiguan SEL 4Motion',
                'brand' => 'Volkswagen',
                'model' => 'Tiguan',
                'year' => 2017,
                'mileage' => 65000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Silver',
                'doors' => 5,
                'seats' => 5,
                'price' => 26500,
                'horse_power' => 184,
                'engine_displacement' => 2000,
                'location' => 'Dallas, TX',
                'description' => '2017 Volkswagen Tiguan SEL with 4Motion all-wheel drive. Premium sound system, panoramic sunroof, leather seats. Great condition, clean title.',
                'status' => 'active',
                'is_featured' => false,
                'views' => 1450,
            ],

            // 9) Hyundai Santa Fe (your displacement was oddly 2350; normalize to 2.5L class)
            [
                'title' => '2020 Hyundai Santa Fe Limited AWD',
                'brand' => 'Hyundai',
                'model' => 'Santa Fe',
                'year' => 2020,
                'mileage' => 41000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Silver',
                'doors' => 5,
                'seats' => 5,
                'price' => 26500,
                'horse_power' => 235,
                'engine_displacement' => 2500,
                'location' => 'Denver, CO',
                'description' => 'Reliable 2020 Hyundai Santa Fe Limited AWD. Heated/ventilated seats, panoramic sunroof, wireless charging. Excellent condition, clean title.',
                'status' => 'active',
                'is_featured' => false,
                'views' => 1680,
            ],

            // 10) Nissan Rogue (keep)
            [
                'title' => '2019 Nissan Rogue SV',
                'brand' => 'Nissan',
                'model' => 'Rogue',
                'year' => 2019,
                'mileage' => 58000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Blue',
                'doors' => 5,
                'seats' => 5,
                'price' => 22300,
                'horse_power' => 170,
                'engine_displacement' => 2500,
                'location' => 'Boston, MA',
                'description' => '2019 Nissan Rogue SV with driver assist features. Heated seats, blind spot monitoring, 360-degree camera, Apple CarPlay. Great commuter car, well-maintained.',
                'status' => 'active',
                'is_featured' => false,
                'views' => 2130,
            ],

            // 11) REPLACED your BMW X5 with BMW X3 3.0i (requested model name; using common modern spec style)
            // Note: "X3 3.0i" is an older naming; modern equivalent is X3 M40i (3.0L) or older E83 3.0i.
            // If you want a specific generation/year, tell me and I’ll lock it precisely.
            [
                'title' => '2018 BMW X3 3.0i',
                'brand' => 'BMW',
                'model' => 'X3',
                'year' => 2018,
                'mileage' => 42000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Gray',
                'doors' => 5,
                'seats' => 5,
                'price' => 32900,
                'horse_power' => 248,          // if you meant "30i" trim; 2.0L 248 hp [web:43]
                'engine_displacement' => 2000,  // [web:43]
                'location' => 'Los Angeles, CA',
                'description' => 'BMW X3 in great condition with premium package, parking sensors, and leather interior. Clean title.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 4200,
            ],

            // 12) BMW 440i (keep)
            [
                'title' => '2020 BMW 440i Convertible',
                'brand' => 'BMW',
                'model' => '4 Series',
                'year' => 2020,
                'mileage' => 18000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Black',
                'doors' => 2,
                'seats' => 4,
                'price' => 48900,
                'horse_power' => 382,
                'engine_displacement' => 3000,
                'location' => 'Miami, FL',
                'description' => 'Stunning BMW 440i Convertible. M Sport package, premium sound, adaptive suspension. Garage kept.',
                'status' => 'active',
                'is_featured' => false,
                'views' => 3100,
            ],

            // 13) Audi A4 (keep)
            [
                'title' => '2022 Audi A4 Premium quattro',
                'brand' => 'Audi',
                'model' => 'A4',
                'year' => 2022,
                'mileage' => 12000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'White',
                'doors' => 4,
                'seats' => 5,
                'price' => 37800,
                'horse_power' => 201,
                'engine_displacement' => 2000,
                'location' => 'San Francisco, CA',
                'description' => 'Elegant 2022 Audi A4 Premium with Quattro. Virtual cockpit, premium audio, LED headlights, driver assistance package.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 2800,
            ],

            // 14) Audi RS 6 Avant (keep, your specs were correct; validate 591 hp / 4.0L)
            [
                'title' => '2021 Audi RS 6 Avant',
                'brand' => 'Audi',
                'model' => 'RS 6',
                'year' => 2021,
                'mileage' => 15000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Nardo Gray',
                'doors' => 5,
                'seats' => 5,
                'price' => 89500,
                'horse_power' => 591,
                'engine_displacement' => 4000,
                'location' => 'New York, NY',
                'description' => 'High-performance Audi RS 6 Avant. Adaptive air suspension, Matrix LED headlights, carbon fiber trim. Rare find.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 6500,
            ],

            // 15) Toyota RAV4 Hybrid (keep)
            [
                'title' => '2022 Toyota RAV4 Hybrid Limited',
                'brand' => 'Toyota',
                'model' => 'RAV4',
                'year' => 2022,
                'mileage' => 15000,
                'fuel_type' => 'hybrid',
                'transmission' => 'automatic',
                'color' => 'Midnight Black',
                'doors' => 5,
                'seats' => 5,
                'price' => 34200,
                'horse_power' => 219,
                'engine_displacement' => 2500,
                'location' => 'Seattle, WA',
                'description' => 'Efficient 2022 Toyota RAV4 Hybrid Limited. AWD, panoramic roof, heated/ventilated seats, JBL audio, advanced safety suite.',
                'status' => 'active',
                'is_featured' => false,
                'views' => 2200,
            ],

            // 16) Toyota Tacoma (keep)
            [
                'title' => '2020 Toyota Tacoma TRD Off-Road',
                'brand' => 'Toyota',
                'model' => 'Tacoma',
                'year' => 2020,
                'mileage' => 35000,
                'fuel_type' => 'petrol',
                'transmission' => 'automatic',
                'color' => 'Army Green',
                'doors' => 4,
                'seats' => 5,
                'price' => 38500,
                'horse_power' => 278,
                'engine_displacement' => 3500, // if V6; change to 2700 only if you intend the I4 trim
                'location' => 'Denver, CO',
                'description' => 'Capable Tacoma TRD Off-Road. 4x4, locking rear differential, skid plates, off-road suspension. Ready for adventure.',
                'status' => 'active',
                'is_featured' => true,
                'views' => 3900,
            ],
        ];

        $vehicles[14] = [
            'title' => '2022 Alfa Romeo Giulia Quadrifoglio (QV)',
            'brand' => 'Alfa Romeo',
            'model' => 'Giulia',
            'year' => 2022,
            'mileage' => 19000,
            'fuel_type' => 'petrol',
            'transmission' => 'automatic',
            'color' => 'Red',
            'doors' => 4,
            'seats' => 5,
            'price' => 62500,
            'horse_power' => 505,
            'engine_displacement' => 2900,
            'location' => 'Austin, TX',
            'description' => 'Giulia Quadrifoglio (QV) with 505 hp twin-turbo V6. Excellent condition, performance seats, upgraded brakes. Clean title.',
            'status' => 'active',
            'is_featured' => true,
            'views' => 4400,
        ]; // Specs: 2.9L / 505 hp [web:7]

        $vehicles[15] = [
            'title' => '2022 INFINITI QX80',
            'brand' => 'Infiniti',
            'model' => 'QX80',
            'year' => 2022,
            'mileage' => 36000,
            'fuel_type' => 'petrol',
            'transmission' => 'automatic',
            'color' => 'Black',
            'doors' => 5,
            'seats' => 7,
            'price' => 56900,
            'horse_power' => 400,
            'engine_displacement' => 5600,
            'location' => 'Houston, TX',
            'description' => 'Full-size luxury SUV with 5.6L V8, leather interior, 3-row seating, and premium audio. Clean title.',
            'status' => 'active',
            'is_featured' => false,
            'views' => 2600,
        ]; // Specs: 5.6L / 400 hp [web:8]

        // Get a user ID for the vehicles (use first existing user)
        $userId = DB::table('users')->value('id') ?? 1;

        foreach ($vehicles as $vehicleData) {
            $brand = DB::table('brands')->where('name', $vehicleData['brand'])->first();

            $vehicleData['user_id'] = $userId;
            $vehicleData['brand_id'] = $brand ? $brand->id : null;

            Vehicle::create($vehicleData);
        }
    }
}
