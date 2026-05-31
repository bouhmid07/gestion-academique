<?php

namespace Database\Factories;

use App\Models\Cours;
use App\Models\Professeur;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cours>
 */
class CoursFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'professeur_id' => Professeur::factory(),
            'intitule'      => fake()->words(3, true),
            'code'          => fake()->unique()->bothify('???-###'),
            'credits'       => fake()->randomElement([3, 4, 5, 6]),
            'niveau'        => fake()->randomElement(['L1', 'L2', 'L3']),
            'semestre'      => fake()->randomElement(['S1', 'S2']),
        ];
    }
}
