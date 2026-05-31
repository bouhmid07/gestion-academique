<?php

namespace Database\Factories;

use App\Models\Etudiant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Etudiant>
 */
class EtudiantFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'user_id'        => User::factory()->create(['role' => 'etudiant'])->id,
        'matricule'      => 'ETU-' . fake()->unique()->numerify('####'),
        'section'        => fake()->randomElement(['A', 'B', 'C']),
        'niveau'         => fake()->randomElement(['L1', 'L2', 'L3']),
        'date_naissance' => fake()->dateTimeBetween('-25 years', '-18 years'),
    ];
}
}
