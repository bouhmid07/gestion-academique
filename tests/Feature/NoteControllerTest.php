<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Etudiant;
use App\Models\Cours;
use App\Models\Note;
use App\Models\Professeur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NoteControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $prof;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['role' => 'admin']);

        $userProf   = User::factory()->create(['role' => 'professeur']);
        Professeur::factory()->create(['user_id' => $userProf->id]);
        $this->prof = $userProf;
    }

    /** @test */
    public function professeur_peut_voir_les_notes(): void
    {
        $response = $this->actingAs($this->prof)
            ->get(route('notes.index'));
        $response->assertStatus(200);
    }

    /** @test */
    public function admin_peut_saisir_une_note(): void
    {
        $etudiant = Etudiant::factory()->create();
        $cours    = Cours::factory()->create();

        $response = $this->actingAs($this->admin)
            ->post(route('notes.store'), [
                'etudiant_id' => $etudiant->id,
                'cours_id'    => $cours->id,
                'note_td'     => 14,
                'note_exam'   => 16,
            ]);

        $response->assertRedirect(route('notes.index'));
        $this->assertDatabaseHas('notes', [
            'etudiant_id'  => $etudiant->id,
            'cours_id'     => $cours->id,
            'note_finale'  => 15.2,
        ]);
    }

    /** @test */
    public function note_invalide_retourne_422(): void
    {
        $response = $this->actingAs($this->admin)
            ->postJson(route('notes.store'), [
                'etudiant_id' => 9999, // n'existe pas
                'cours_id'    => 9999,
                'note_td'     => 25,   // > 20 : invalide
            ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['etudiant_id', 'cours_id', 'note_td']);
    }

    /** @test */
    public function etudiant_ne_peut_pas_saisir_note(): void
    {
        $userEtu = User::factory()->create(['role' => 'etudiant']);

        $response = $this->actingAs($userEtu)
            ->get(route('notes.index'));

        $response->assertStatus(403);
    }
}