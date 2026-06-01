@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h3>{{ $etudiant->user->name }}</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Email :</strong> {{ $etudiant->user->email }}</p>
                            <p><strong>Matricule :</strong> {{ $etudiant->matricule }}</p>
                            <p><strong>Section :</strong> {{ $etudiant->section }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Niveau :</strong> <span class="badge bg-info">{{ $etudiant->niveau }}</span></p>
                            <p><strong>Date de naissance :</strong> {{ $etudiant->date_naissance?->format('d/m/Y') ?? 'N/A' }}</p>
                            <p><strong>Cours inscrits :</strong> {{ $etudiant->cours->count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="mb-3">
                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                    </form>
                    <a href="{{ route('etudiants.index') }}" class="btn btn-secondary">Retour</a>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5>Cours inscrits ({{ $etudiant->cours->count() }})</h5>
                </div>
                <div class="card-body">
                    @if($etudiant->cours->isEmpty())
                        <p class="text-muted">Aucun cours pour le moment.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Intitulé</th>
                                        <th>Professeur</th>
                                        <th>Niveau</th>
                                        <th>Crédits</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($etudiant->cours as $course)
                                    <tr>
                                        <td>{{ $course->code }}</td>
                                        <td>{{ $course->intitule }}</td>
                                        <td>{{ $course->professeur->user->name }}</td>
                                        <td><span class="badge bg-info">{{ $course->niveau }}</span></td>
                                        <td>{{ $course->credits }}</td>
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
