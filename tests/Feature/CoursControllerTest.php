<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Cours;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoursControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_peut_voir_la_liste_des_cours(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Cours::factory(5)->create();

        $response = $this->actingAs($admin)
            ->get(route('cours.index'));

        $response->assertStatus(200);
        $response->assertViewHas('cours');
    }

    /** @test */
    public function creation_cours_avec_donnees_invalides(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($admin)
            ->postJson(route('cours.store'), []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors([
            'intitule', 'code', 'credits', 'niveau', 'semestre'
        ]);
    }
}