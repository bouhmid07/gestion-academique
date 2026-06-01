@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h3>{{ $cours->intitule }}</h3>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p><strong>Code :</strong> {{ $cours->code }}</p>
                            <p><strong>Professeur :</strong> {{ $cours->professeur->user->name }}</p>
                            <p><strong>Spécialité :</strong> {{ $cours->professeur->specialite }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Niveau :</strong> <span class="badge bg-info">{{ $cours->niveau }}</span></p>
                            <p><strong>Semestre :</strong> S{{ $cours->semestre }}</p>
                            <p><strong>Crédits :</strong> {{ $cours->credits }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin() || auth()->user()->isProfesseur())
                <div class="mb-3">
                    <a href="{{ route('cours.edit', $cours) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('cours.destroy', $cours) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                    </form>
                    <a href="{{ route('cours.index') }}" class="btn btn-secondary">Retour</a>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5>Étudiants inscrits ({{ $cours->etudiants->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($cours->etudiants->isEmpty())
                        <p class="text-muted">Aucun étudiant inscrit à ce cours.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Matricule</th>
                                        <th>Nom</th>
                                        <th>Section</th>
                                        <th>Niveau</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($cours->etudiants as $etudiant)
                                    <tr>
                                        <td>{{ $etudiant->matricule }}</td>
                                        <td>{{ $etudiant->user->name }}</td>
                                        <td>{{ $etudiant->section }}</td>
                                        <td>{{ $etudiant->niveau }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
