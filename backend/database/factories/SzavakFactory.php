<?php

namespace Database\Factories;

use App\Models\Szavak;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Szavak>
 */
class SzavakFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'angol' => fake()->word(),
            'magyar' => fake()->word(),
            'temaId' => fake()->numberBetween(1,4),
            

        ];
    }
}
