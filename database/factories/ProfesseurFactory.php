<?php

namespace Database\Factories;

use App\Models\Professeur;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Professeur>
 */
class ProfesseurFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'    => User::factory(),
            'specialite' => fake()->randomElement(['Informatique', 'Mathématiques', 'Physique', 'Chimie']),
            'grade'      => fake()->randomElement(['maitre_assistant', 'maitre_conf', 'professeur']),
        ];
    }
}
