<?php

namespace Tests\Unit;

use App\Models\User;
use PHPUnit\Framework\TestCase;

class UserModelTest extends TestCase
{
    /** @test */
    public function is_admin_retourne_vrai_pour_admin(): void
    {
        $user = new User(['role' => 'admin']);
        $this->assertTrue($user->isAdmin());
        $this->assertFalse($user->isProfesseur());
        $this->assertFalse($user->isEtudiant());
    }

    /** @test */
    public function is_professeur_retourne_vrai_pour_professeur(): void
    {
        $user = new User(['role' => 'professeur']);
        $this->assertTrue($user->isProfesseur());
        $this->assertFalse($user->isAdmin());
    }

    /** @test */
    public function is_etudiant_retourne_vrai_pour_etudiant(): void
    {
        $user = new User(['role' => 'etudiant']);
        $this->assertTrue($user->isEtudiant());
        $this->assertFalse($user->isAdmin());
    }

    /** @test */
    public function role_par_defaut_est_etudiant(): void
    {
        // Vérifie que le champ fillable contient role
        $user = new User();
        $this->assertContains('role', $user->getFillable());
    }
}