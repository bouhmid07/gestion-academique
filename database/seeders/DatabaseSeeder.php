<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Professeur;
use App\Models\Etudiant;
use App\Models\Cours;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@test.com'],
            [
                'name'     => 'Admin',
                'password' => bcrypt('password'),
                'role'     => 'admin',
            ]
        );

        // 3 Professeurs avec leurs utilisateurs
        $specialites = ['Informatique', 'Mathématiques', 'Physique'];
        $professeurs = [];
        
        foreach ($specialites as $specialite) {
            $user = User::create([
                'name'     => 'Prof ' . $specialite,
                'email'    => 'prof.' . strtolower($specialite) . '@test.com',
                'password' => bcrypt('password'),
                'role'     => 'professeur',
            ]);
            
            $prof = Professeur::create([
                'user_id'    => $user->id,
                'specialite' => $specialite,
                'grade'      => 'maitre_assistant',
            ]);
            
            $professeurs[] = $prof;
        }

        // 20 Etudiants
        for ($i = 1; $i <= 20; $i++) {
            $user = User::create([
                'name'     => 'Etudiant ' . $i,
                'email'    => 'etudiant' . $i . '@test.com',
                'password' => bcrypt('password'),
                'role'     => 'etudiant',
            ]);
            
            Etudiant::create([
                'user_id'        => $user->id,
                'matricule'      => 'ETU-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'section'        => chr(65 + ($i % 3)), // A, B ou C
                'niveau'         => ['L1', 'L2', 'L3'][$i % 3],
                'date_naissance' => fake()->dateTimeBetween('-25 years', '-18 years'),
            ]);
        }

        // 5 Cours
        $intitules = ['Programmation Web', 'Base de Données', 'Algorithmes', 'Réseaux', 'Sécurité'];
        $niveaux = ['L1', 'L2', 'L3'];
        
        foreach ($intitules as $index => $intitule) {
            Cours::create([
                'professeur_id' => $professeurs[$index % 3]->id,
                'intitule'      => $intitule,
                'code'          => 'COURS-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'credits'       => [3, 4, 5, 6][array_rand([3, 4, 5, 6])],
                'niveau'        => $niveaux[$index % 3],
                'semestre'      => $index % 2 === 0 ? 'S1' : 'S2',
            ]);
        }
    }
}
