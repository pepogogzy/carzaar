<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Vehicle>
 */
class VehicleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->seller(),
            'brand_id' => Brand::factory(),
            'title' => fake()->sentence(),
            'brand' => fake()->company(),
            'model' => fake()->word(),
            'year' => fake()->numberBetween(2015, 2024),
            'price' => fake()->numberBetween(5000, 50000),
            'mileage' => fake()->numberBetween(1000, 150000),
            'fuel_type' => fake()->randomElement(['petrol', 'diesel', 'electric', 'hybrid']),
            'transmission' => fake()->randomElement(['manual', 'automatic']),
            'color' => fake()->colorName(),
            'doors' => fake()->numberBetween(2, 5),
            'seats' => fake()->numberBetween(2, 7),
            'location' => fake()->city(),
            'description' => fake()->paragraph(),
            'is_featured' => false,
            'status' => 'active',
            'views' => 0,
        ];
    }
}
