@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Modifier le cours</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('cours.update', $cours) }}" method="POST" class="card p-4">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Professeur *</label>
                    <select name="professeur_id" class="form-control @error('professeur_id') is-invalid @enderror" required>
                        <option value="">-- Sélectionner un professeur --</option>
                        @foreach($professeurs as $prof)
                            <option value="{{ $prof->id }}" {{ $cours->professeur_id == $prof->id ? 'selected' : '' }}>
                                {{ $prof->user->name }} ({{ $prof->specialite }})
                            </option>
                        @endforeach
                    </select>
                    @error('professeur_id')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Intitulé *</label>
                    <input type="text" name="intitule" class="form-control @error('intitule') is-invalid @enderror" 
                           value="{{ $cours->intitule }}" required>
                    @error('intitule')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Code *</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" 
                           value="{{ $cours->code }}" required>
                    @error('code')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Crédits *</label>
                            <input type="number" name="credits" class="form-control @error('credits') is-invalid @enderror" 
                                   value="{{ $cours->credits }}" min="1" max="6" required>
                            @error('credits')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Niveau *</label>
                            <select name="niveau" class="form-control @error('niveau') is-invalid @enderror" required>
                                <option value="">-- Sélectionner --</option>
                                <option value="L1" {{ $cours->niveau == 'L1' ? 'selected' : '' }}>L1</option>
                                <option value="L2" {{ $cours->niveau == 'L2' ? 'selected' : '' }}>L2</option>
                                <option value="L3" {{ $cours->niveau == 'L3' ? 'selected' : '' }}>L3</option>
                                <option value="M1" {{ $cours->niveau == 'M1' ? 'selected' : '' }}>M1</option>
                                <option value="M2" {{ $cours->niveau == 'M2' ? 'selected' : '' }}>M2</option>
                            </select>
                            @error('niveau')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Semestre *</label>
                    <select name="semestre" class="form-control @error('semestre') is-invalid @enderror" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="1" {{ $cours->semestre == '1' ? 'selected' : '' }}>Semestre 1</option>
                        <option value="2" {{ $cours->semestre == '2' ? 'selected' : '' }}>Semestre 2</option>
                    </select>
                    @error('semestre')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Modifier</button>
                    <a href="{{ route('cours.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
