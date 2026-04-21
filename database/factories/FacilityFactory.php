<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

class FacilityFactory extends Factory
{
    protected $model = Facility::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Covered Court', 'Barangay Hall', 'Multipurpose Hall', 'Projector', 'Sound System']),
            'category' => fake()->randomElement(['Venue', 'Equipment', 'Furniture']),
            'description' => fake()->sentence(),
            'capacity' => fake()->numberBetween(10, 300),
            'location' => fake()->streetAddress(),
            'availability_status' => 'available',
        ];
    }
}
