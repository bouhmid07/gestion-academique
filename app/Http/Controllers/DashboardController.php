<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\NoteService;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct(private NoteService $noteService) {}

    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isAdmin()) {
            $stats = [
                'etudiants' => \App\Models\Etudiant::count(),
                'professeurs' => \App\Models\Professeur::count(),
                'cours'     => \App\Models\Cours::count(),
                'notes'     => \App\Models\Note::count(),
            ];
            return view('dashboard.admin', compact('stats'));
        }

        if ($user->isProfesseur()) {
            $cours = $user->professeur?->cours()->with('etudiants')->get() ?? collect();
            return view('dashboard.professeur', compact('cours'));
        }

        // Étudiant
        $etudiant = $user->etudiant;
        if (!$etudiant) {
            abort(403, 'Aucun profil d\'étudiant associé à ce compte.');
        }
        $moyenne  = $this->noteService->calculerMoyenne($etudiant);
        $notes    = $etudiant->notes()->with('cours')->get();
        return view('dashboard.etudiant',
            compact('etudiant', 'moyenne', 'notes'));
    }
}
