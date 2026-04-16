<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'brand' => $this->faker->randomElement(['Porsche', 'Ferrari', 'Lamborghini', 'Mercedes-Benz', 'BMW']),
            'model' => $this->faker->word . ' ' . $this->faker->randomElement(['GT', 'S', 'Turbo', 'Elite']),
            'year' => $this->faker->year(),
            'category' => $this->faker->randomElement(['sedan', 'suv', 'sports', 'convertible', 'supercar']),
            'price_per_day' => $this->faker->numberBetween(1000, 5000) * 1000,
            'description' => $this->faker->paragraph(),
            'status' => 'available',
            'is_featured' => false,
        ];
    }
}
