@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Saisir une note</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('notes.store') }}" method="POST" class="card p-4">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Étudiant *</label>
                    <select name="etudiant_id" class="form-control @error('etudiant_id') is-invalid @enderror" required>
                        <option value="">-- Sélectionner un étudiant --</option>
                        @foreach(\App\Models\Etudiant::with('user')->get() as $etudiant)
                            <option value="{{ $etudiant->id }}" {{ old('etudiant_id') == $etudiant->id ? 'selected' : '' }}>
                                {{ $etudiant->user->name }} ({{ $etudiant->matricule }})
                            </option>
                        @endforeach
                    </select>
                    @error('etudiant_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Cours *</label>
                    <select name="cours_id" class="form-control @error('cours_id') is-invalid @enderror" required>
                        <option value="">-- Sélectionner un cours --</option>
                        @foreach(\App\Models\Cours::all() as $course)
                            <option value="{{ $course->id }}" {{ old('cours_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->intitule }} ({{ $course->code }})
                            </option>
                        @endforeach
                    </select>
                    @error('cours_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Note TD (0-20)</label>
                            <input type="number" name="note_td" class="form-control @error('note_td') is-invalid @enderror" 
                                   value="{{ old('note_td') }}" min="0" max="20" step="0.5">
                            @error('note_td')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Note Examen (0-20)</label>
                            <input type="number" name="note_exam" class="form-control @error('note_exam') is-invalid @enderror" 
                                   value="{{ old('note_exam') }}" min="0" max="20" step="0.5">
                            @error('note_exam')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="alert alert-info">
                    <strong>Formule :</strong> Note finale = (TD × 40%) + (Examen × 60%)
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Enregistrer la note</button>
                    <a href="{{ route('notes.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
