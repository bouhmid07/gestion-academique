<?php

namespace App\Http\Controllers;

use App\Models\Cours;
use App\Models\Professeur;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    public function index()
    {
        $cours = Cours::with('professeur')->paginate(10);
        return view('cours.index', compact('cours'));
    }

    public function create()
    {
        $professeurs = Professeur::with('user')->get();
        return view('cours.create', compact('professeurs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'professeur_id' => 'required|exists:professeurs,id',
            'intitule'      => 'required|string|max:191',
            'code'          => 'required|string|max:191|unique:cours',
            'credits'       => 'required|integer|min:1|max:6',
            'niveau'        => 'required|in:L1,L2,L3,M1,M2',
            'semestre'      => 'required|integer|in:1,2',
        ]);

        Cours::create($validated);
        return redirect()->route('cours.index')->with('success', 'Cours créé avec succès!');
    }

    public function show(Cours $cours)
    {
        $cours->load(['professeur', 'etudiants', 'notes']);
        return view('cours.show', compact('cours'));
    }

    public function edit(Cours $cours)
    {
        $professeurs = Professeur::with('user')->get();
        return view('cours.edit', compact('cours', 'professeurs'));
    }

    public function update(Request $request, Cours $cours)
    {
        $validated = $request->validate([
            'professeur_id' => 'required|exists:professeurs,id',
            'intitule'      => 'required|string|max:191',
            'code'          => 'required|string|max:191|unique:cours,code,' . $cours->id,
            'credits'       => 'required|integer|min:1|max:6',
            'niveau'        => 'required|in:L1,L2,L3,M1,M2',
            'semestre'      => 'required|integer|in:1,2',
        ]);

        $cours->update($validated);
        return redirect()->route('cours.index')->with('success', 'Cours modifié avec succès!');
    }

    public function destroy(Cours $cours)
    {
        $cours->delete();
        return redirect()->route('cours.index')->with('success', 'Cours supprimé avec succès!');
    }
}
