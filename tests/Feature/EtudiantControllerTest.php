<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Etudiant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EtudiantControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);
    }
     /** @test */
    public function admin_peut_voir_la_liste_etudiants(): void
    {
        Etudiant::factory(3)->create();

        $response = $this->actingAs($this->admin)
            ->get(route('etudiants.index'));

        $response->assertStatus(200);
        $response->assertViewIs('etudiants.index');
        $response->assertViewHas('etudiants');
    }

    /** @test */
    public function admin_peut_creer_un_etudiant(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('etudiants.store'), [
                'name'      => 'Ali Ben Ali',
                'email'     => 'ali@test.com',
                'password'  => 'password123',
                'matricule' => 'ETU-0001',
                'section'   => 'A',
                'niveau'    => 'L1',
            ]);

        $response->assertRedirect(route('etudiants.index'));
        $this->assertDatabaseHas('etudiants', ['matricule' => 'ETU-0001']);
        $this->assertDatabaseHas('users', ['email' => 'ali@test.com']);
    }

    /** @test */
    public function creation_echoue_si_email_deja_pris(): void
    {
        User::factory()->create(['email' => 'existant@test.com']);

        $response = $this->actingAs($this->admin)
            ->post(route('etudiants.store'), [
                'name'      => 'Test',
                'email'     => 'existant@test.com',
                'password'  => 'password123',
                'matricule' => 'ETU-0002',
                'section'   => 'B',
                'niveau'    => 'L2',
            ]);

        $response->assertSessionHasErrors('email');
    }

    /** @test */
    public function admin_peut_supprimer_un_etudiant(): void
    {
        $etudiant = Etudiant::factory()->create();

        $response = $this->actingAs($this->admin)
            ->delete(route('etudiants.destroy', $etudiant));

        $response->assertRedirect(route('etudiants.index'));
        $this->assertDatabaseMissing('etudiants',
            ['id' => $etudiant->id]);
    }

    /** @test */
    public function etudiant_ne_peut_pas_acceder_a_la_liste(): void
    {
        $userEtu = User::factory()->create(['role' => 'etudiant']);

        $response = $this->actingAs($userEtu)
            ->get(route('etudiants.index'));

        $response->assertStatus(403);
    }

    /** @test */
    public function invité_redirige_vers_login(): void
    {
        $response = $this->get(route('etudiants.index'));
        $response->assertRedirect('/login');
    }
}