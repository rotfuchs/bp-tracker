<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BloodPressure>
 */
class BloodPressureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'systolic' => fake()->numberBetween(100, 160),
            'diastolic' => fake()->numberBetween(60, 100),
            'heart_rate' => fake()->numberBetween(55, 100),
            'measured_at' => fake()->dateTimeBetween('-30 days', 'now'),
        ];
    }
}
