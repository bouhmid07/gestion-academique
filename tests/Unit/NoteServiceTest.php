<?php

namespace Tests\Unit;

use App\Services\NoteService;
use PHPUnit\Framework\TestCase;

class NoteServiceTest extends TestCase
{
    private NoteService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new NoteService();
    }

    public function test_calcule_note_finale_correctement(): void
    {
        // 40% TD + 60% Exam
        $result = $this->service->calculerNoteFinale(14, 16);
        $this->assertEquals(15.2, $result);
    }

    public function test_note_finale_est_nulle_si_les_deux_sont_nulles(): void
    {
        $result = $this->service->calculerNoteFinale(null, null);
        $this->assertNull($result);
    }

    public function test_note_finale_avec_seulement_td(): void
    {
        // TD=10, Exam=0 → 10*0.4 + 0*0.6 = 4
        $result = $this->service->calculerNoteFinale(10, null);
        $this->assertEquals(4.0, $result);
    }

    public function test_note_finale_avec_seulement_exam(): void
    {
        // TD=0, Exam=18 → 0*0.4 + 18*0.6 = 10.8
        $result = $this->service->calculerNoteFinale(null, 18);
        $this->assertEquals(10.8, $result);
    }

    public function test_note_maximale_donne_vingt(): void
    {
        $result = $this->service->calculerNoteFinale(20, 20);
        $this->assertEquals(20.0, $result);
    }

    public function test_note_minimale_donne_zero(): void
    {
        $result = $this->service->calculerNoteFinale(0, 0);
        $this->assertEquals(0.0, $result);
    }
}