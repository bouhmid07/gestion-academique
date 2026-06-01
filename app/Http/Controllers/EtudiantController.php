<?php

namespace App\Http\Controllers;


 use App\Http\Requests\StoreEtudiantRequest;
use App\Http\Requests\UpdateEtudiantRequest;
use App\Models\Etudiant;

class EtudiantController extends Controller
{
    public function index()
    {
        $etudiants = Etudiant::with('user')
            ->latest()->paginate(15);
        return view('etudiants.index', compact('etudiants'));
    }

    public function create()
    {
        return view('etudiants.create');
    }

    public function store(StoreEtudiantRequest $request)
    {
        $user = \App\Models\User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => bcrypt($request->password),
            'role'     => 'etudiant',
        ]);  

  Etudiant::create([
            'user_id'   => $user->id,
            'matricule' => $request->matricule,
            'section'   => $request->section,
            'niveau'    => $request->niveau,
        ]);

        return redirect()->route('etudiants.index')
            ->with('success', 'Étudiant créé avec succès.');
    }

    public function show(Etudiant $etudiant)
    {
        $etudiant->load('user', 'cours', 'notes.cours');
        return view('etudiants.show', compact('etudiant'));
    }

    public function edit(Etudiant $etudiant)
    {
        return view('etudiants.edit', compact('etudiant'));
    }

    public function update(UpdateEtudiantRequest $request, Etudiant $etudiant)
    {
        $etudiant->update($request->validated());
        return redirect()->route('etudiants.index')
            ->with('success', 'Étudiant mis à jour.');
    }
     public function destroy(Etudiant $etudiant)
    {
        $etudiant->user()->delete();
        return redirect()->route('etudiants.index')
            ->with('success', 'Étudiant supprimé.');
    }
}