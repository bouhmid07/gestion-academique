@extends('layouts.app')
@section('content')
<div class="container py-4" style="max-width:600px">
    <h2>Ajouter un étudiant</h2>
    <form method="POST" action="{{ route('etudiants.store') }}">
        @csrf
        <div class="mb-3">
            <label>Nom complet</label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name') }}">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label>Mot de passe</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label>Matricule</label>
            <input type="text" name="matricule" class="form-control"
                   value="{{ old('matricule') }}">
        </div>
        <div class="row">
            <div class="col mb-3">
                <label>Section</label>
                <select name="section" class="form-select">
                    @foreach(['A','B','C','D'] as $s)
                        <option>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col mb-3">
                <label>Niveau</label>
                <select name="niveau" class="form-select">
                    @foreach(['L1','L2','L3','M1','M2'] as $n)
                        <option>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <button class="btn btn-primary">Enregistrer</button>
        <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
