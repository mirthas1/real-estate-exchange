<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Property>
 */
class PropertyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(3),
            'property_image' => 'properties/sample.png',
            'description' => fake()->paragraph(),
            'location' => fake()->address(),
            'price' => fake()->randomFloat(2, 50000, 950000),
            'contact_number' => '+1 555 010 9999',
            'listing_date' => now()->toDateString(),
        ];
    }
}
