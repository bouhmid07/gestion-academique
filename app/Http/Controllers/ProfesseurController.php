<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use App\Models\User;
use Illuminate\Http\Request;

class ProfesseurController extends Controller
{
    public function index()
    {
        $professeurs = Professeur::with('user')->paginate(20);
        return view('professeurs.index', compact('professeurs'));
    }

    public function create()
    {
        return view('professeurs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'unique:users,email'],
            'password'   => ['required', 'min:8'],
            'specialite' => ['required', 'string'],
            'grade'      => ['required', 'in:assistant,maitre_assistant,maitre_conf,professeur'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => bcrypt($validated['password']),
            'role'     => 'professeur',
        ]);

        Professeur::create([
            'user_id'    => $user->id,
            'specialite' => $validated['specialite'],
            'grade'      => $validated['grade'],
        ]);

        return redirect()->route('professeurs.index')
            ->with('success', 'Professeur créé avec succès.');
    }

    public function show(Professeur $professeur)
    {
        return view('professeurs.show', compact('professeur'));
    }

    public function edit(Professeur $professeur)
    {
        return view('professeurs.edit', compact('professeur'));
    }

    public function update(Request $request, Professeur $professeur)
    {
        $validated = $request->validate([
            'name'       => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'unique:users,email,' . $professeur->user_id],
            'specialite' => ['required', 'string'],
            'grade'      => ['required', 'in:assistant,maitre_assistant,maitre_conf,professeur'],
        ]);

        $professeur->user()->update([
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ]);

        $professeur->update([
            'specialite' => $validated['specialite'],
            'grade'      => $validated['grade'],
        ]);

        return redirect()->route('professeurs.index')
            ->with('success', 'Professeur mis à jour avec succès.');
    }

    public function destroy(Professeur $professeur)
    {
        $professeur->user()->delete();
        $professeur->delete();

        return back()->with('success', 'Professeur supprimé avec succès.');
    }
}
