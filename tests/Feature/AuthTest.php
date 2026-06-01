<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function page_login_est_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
    }

    /** @test */
    public function utilisateur_peut_se_connecter(): void
    {
        $user = User::factory()->create([
            'email'    => 'test@test.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        $response = $this->post('/login', [
            'email'    => 'test@test.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /** @test */
    public function connexion_echoue_avec_mauvais_mot_de_passe(): void
    {
        User::factory()->create(['email' => 'test@test.com']);

        $response = $this->post('/login', [
            'email'    => 'test@test.com',
            'password' => 'mauvais_mdp',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
    /** @test */
    public function utilisateur_non_connecte_redirige_vers_login(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /** @test */
    public function utilisateur_peut_se_deconnecter(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->post('/logout');
        $response->assertRedirect('/');
        $this->assertGuest();
    }
}