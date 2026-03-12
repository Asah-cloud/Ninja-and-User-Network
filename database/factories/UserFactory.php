<?php

namespace Database\Factories;

use App\Models\Dojo;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'age'  => fake()->numberBetween(18, 60), // generates random age
            'dojo_id' => Dojo::inRandomOrder()->first()->id, // assigns a random dojo_id from existing dojos
        ];
    }
}