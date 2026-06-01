@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Ajouter un professeur</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('professeurs.store') }}" method="POST" class="card p-4">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nom *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required>
                    @error('name')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email') }}" required>
                    @error('email')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mot de passe *</label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Spécialité *</label>
                    <input type="text" name="specialite" class="form-control @error('specialite') is-invalid @enderror" 
                           value="{{ old('specialite') }}" required>
                    @error('specialite')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Grade *</label>
                    <select name="grade" class="form-control @error('grade') is-invalid @enderror" required>
                        <option value="">-- Sélectionner --</option>
                        <option value="assistat" {{ old('grade') == 'assistat' ? 'selected' : '' }}>Assistat</option>
                        <option value="maitre_assistant" {{ old('grade') == 'maitre_assistant' ? 'selected' : '' }}>Maître Assistant</option>
                        <option value="maitre_de_conferences" {{ old('grade') == 'maitre_de_conferences' ? 'selected' : '' }}>Maître de Conférences</option>
                        <option value="professeur" {{ old('grade') == 'professeur' ? 'selected' : '' }}>Professeur</option>
                    </select>
                    @error('grade')
                        <span class="invalid-feedback">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Créer le professeur</button>
                    <a href="{{ route('professeurs.index') }}" class="btn btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
