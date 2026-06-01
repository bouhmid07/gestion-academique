<?php

namespace App\Services;

use App\Models\Etudiant;
use App\Models\Note;
use Illuminate\Support\Collection;

class NoteService
{
    /**
     * Calcule la note finale : 40% TD + 60% Exam
     */
    public function calculerNoteFinale(
        ?float $noteTd,
        ?float $noteExam
    ): ?float {
        if ($noteTd === null && $noteExam === null) {
            return null;
        }
        $td   = $noteTd   ?? 0;
        $exam = $noteExam ?? 0;
        return round(($td * 0.4) + ($exam * 0.6), 2);
    }

    /**
     * Calcule la moyenne générale d'un étudiant
     */
     public function calculerMoyenne(Etudiant $etudiant): ?float
    {
        $notes = $etudiant->notes()
            ->whereNotNull('note_finale')
            ->pluck('note_finale');

        if ($notes->isEmpty()) {
            return null;
        }

        return round($notes->average(), 2);
    }

    /**
     * Retourne les étudiants d'une section donnée
     */
    public function getEtudiantsBySection(string $section): Collection
    {
        return Etudiant::with('user')
            ->parSection($section)
            ->get();
    }

    /**
     * Retourne les étudiants ayant validé (moyenne >= 10)
     */
    public function getEtudiantsAdmis(string $niveau): Collection
    {
         return Etudiant::with(['notes', 'user'])
            ->where('niveau', $niveau)
            ->get()
            ->filter(fn($e) =>
                $this->calculerMoyenne($e) !== null
                && $this->calculerMoyenne($e) >= 10
            );
    }
}