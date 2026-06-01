@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Modifier l'étudiant</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('etudiants.update', $etudiant) }}" method="POST" class="card p-4">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ $etudiant->user->name }}" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ $etudiant->user->email }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Matricule *</label>
                    <input type="text" name="matricule" class="form-control @error('matricule') is-invalid @enderror" 
                           value="{{ $etudiant->matricule }}" required>
                    @error('matricule')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Section *</label>
                            <select name="section" class="form-control @error('section') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="A" {{ $etudiant->section == 'A' ? 'selected' : '' }}>A</option>
                                <option value="B" {{ $etudiant->section == 'B' ? 'selected' : '' }}>B</option>
                                <option value="C" {{ $etudiant->section == 'C' ? 'selected' : '' }}>C</option>
                                <option value="D" {{ $etudiant->section == 'D' ? 'selected' : '' }}>D</option>
                            </select>
                            @error('section')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Niveau *</label>
                            <select name="niveau" class="form-control @error('niveau') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="L1" {{ $etudiant->niveau == 'L1' ? 'selected' : '' }}>L1</option>
                                <option value="L2" {{ $etudiant->niveau == 'L2' ? 'selected' : '' }}>L2</option>
                                <option value="L3" {{ $etudiant->niveau == 'L3' ? 'selected' : '' }}>L3</option>
                                <option value="M1" {{ $etudiant->niveau == 'M1' ? 'selected' : '' }}>M1</option>
                                <option value="M2" {{ $etudiant->niveau == 'M2' ? 'selected' : '' }}>M2</option>
                            </select>
                            @error('niveau')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date de naissance</label>
                    <input type="date" name="date_naissance" class="form-control @error('date_naissance') is-invalid @enderror" 
                           value="{{ $etudiant->date_naissance?->format('Y-m-d') }}">
                    @error('date_naissance')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Modifier</button>
                    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
