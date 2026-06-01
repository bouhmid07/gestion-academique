<?php

namespace App\Http\Controllers;


use App\Models\Note;
use App\Models\Etudiant;
use App\Models\Cours;
use App\Services\NoteService;

class NoteController extends Controller
{
    public function __construct(private NoteService $noteService) {}

    public function index()
    {
        $notes = Note::with(['etudiant.user', 'cours'])
            ->latest()->paginate(20);
        return view('notes.index', compact('notes'));
    }

    public function create()
    {
        $etudiants = Etudiant::with('user')->get();
        $cours     = Cours::all();
        return view('notes.create', compact('etudiants', 'cours'));
    }
      public function store(\App\Http\Requests\StoreNoteRequest $request)
    {
        $data = $request->validated();
        $data['note_finale'] = $this->noteService
            ->calculerNoteFinale($data['note_td'], $data['note_exam']);

        Note::updateOrCreate(
            ['etudiant_id' => $data['etudiant_id'],
             'cours_id'    => $data['cours_id']],
            $data
        );

        return redirect()->route('notes.index')
            ->with('success', 'Note enregistrée.');
    }

    public function destroy(Note $note)
    {
        $note->delete();
        return back()->with('success', 'Note supprimée.');
    }
}
