@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header bg-dark text-white">
                    <h3>{{ $professeur->user->name }}</h3>
                </div>
                <div class="card-body">
                    <p><strong>Email :</strong> {{ $professeur->user->email }}</p>
                    <p><strong>Spécialité :</strong> {{ $professeur->specialite }}</p>
                    <p><strong>Grade :</strong> {{ ucfirst(str_replace('_', ' ', $professeur->grade)) }}</p>
                    <p><strong>Nombre de cours :</strong> {{ $professeur->cours->count() }}</p>
                </div>
            </div>

            @if(auth()->user()->isAdmin())
                <div class="mb-3">
                    <a href="{{ route('professeurs.edit', $professeur) }}" class="btn btn-warning">Modifier</a>
                    <form action="{{ route('professeurs.destroy', $professeur) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                    </form>
                    <a href="{{ route('professeurs.index') }}" class="btn btn-secondary">Retour</a>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5>Cours enseignés</h5>
                </div>
                <div class="card-body">
                    @if($professeur->cours->isEmpty())
                        <p class="text-muted">Aucun cours assigné.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Intitulé</th>
                                        <th>Niveau</th>
                                        <th>Crédits</th>
                                        <th>Étudiants</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @foreach($professeur->cours as $course)
                                    <tr>
                                        <td>{{ $course->code }}</td>
                                        <td>{{ $course->intitule }}</td>
                                        <td><span class="badge bg-info">{{ $course->niveau }}</span></td>
                                        <td>{{ $course->credits }}</td>
                                        <td>{{ $course->etudiants->count() }}</td>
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
