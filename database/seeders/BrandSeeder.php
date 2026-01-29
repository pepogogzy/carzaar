<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            'Volkswagen',
            'Toyota',
            'Skoda',
            'BMW',
            'Renault',
            'Mercedes-Benz',
            'Audi',
            'Peugeot',
            'Dacia',
            'Hyundai',
            'Kia',
            'Citroën',
            'Opel',
            'Ford',
            'Volvo',
            'Tesla',
            'SEAT',
            'Cupra',
            'Fiat',
            'Jeep',
            'Mini',
            'Porsche',
            'Lexus',
            'Alfa Romeo',
            'Jaguar',
            'Land Rover',
            'Maserati',
            'Ferrari',
            'Lamborghini',
            'Bentley',
            'Rolls-Royce',
            'DS Automobiles',
            'Smart',
            'Polestar',
            'Mazda',
            'Honda',
            'Subaru',
            'Mitsubishi',
            'BYD',
            'MG',
            'Nissan',
            'Suzuki',
            'Chevrolet',
            'SsangYong',
            'Infiniti',
            'Abarth',
            'Lancia',
            'Genesis',
        ];

        foreach ($brands as $brand) {
            \App\Models\Brand::firstOrCreate(['name' => $brand]);
        }
    }
}
