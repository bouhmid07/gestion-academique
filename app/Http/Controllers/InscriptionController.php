<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\Etudiant;
use App\Models\Cours;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InscriptionController extends Controller
{
    public function index()
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->isEtudiant()) {
            // Étudiant : voir ses inscriptions
            $etudiant = $user->etudiant;
            if (!$etudiant) {
                return redirect()->route('dashboard')->with('error', 'Profil étudiant non trouvé');
            }
            $inscriptions = Inscription::where('etudiant_id', $etudiant->id)
                ->with(['etudiant.user', 'cours.professeur'])
                ->paginate(15);
        } else {
            // Professeur et Admin : voir toutes les inscriptions
            $inscriptions = Inscription::with(['etudiant.user', 'cours.professeur'])
                ->paginate(15);
        }

        return view('inscriptions.index', compact('inscriptions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'etudiant_id' => 'required|exists:etudiants,id',
            'cours_id'    => 'required|exists:cours,id',
            'statut'      => 'nullable|in:inscrit,en-attente,abandonne',
        ]);

        // Vérifier si l'inscription existe déjà
        $exists = Inscription::where('etudiant_id', $validated['etudiant_id'])
            ->where('cours_id', $validated['cours_id'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('error', 'Cet étudiant est déjà inscrit à ce cours!');
        }

        Inscription::create($validated);
        return redirect()->route('inscriptions.index')->with('success', 'Inscription créée avec succès!');
    }

    public function destroy(Inscription $inscription)
    {
        $inscription->delete();
        return redirect()->route('inscriptions.index')->with('success', 'Inscription supprimée avec succès!');
    }
}
