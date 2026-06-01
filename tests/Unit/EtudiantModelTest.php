<?php

namespace Tests\Unit;

use App\Models\Etudiant;
use PHPUnit\Framework\TestCase;

class EtudiantModelTest extends TestCase
{
    /** @test */
    public function etudiant_a_les_bons_fillable(): void
    {
        $etudiant = new Etudiant();
        $this->assertContains('matricule', $etudiant->getFillable());
        $this->assertContains('section',   $etudiant->getFillable());
        $this->assertContains('niveau',    $etudiant->getFillable());
        $this->assertContains('user_id',   $etudiant->getFillable());
    }

    /** @test */
    public function etudiant_a_la_bonne_table(): void
    {
        $etudiant = new Etudiant();
        $this->assertEquals('etudiants', $etudiant->getTable());
    }
}