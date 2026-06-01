@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="bi bi-people"></i> Gestion des étudiants
        </h2>
        <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Ajouter un étudiant
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th><i class="bi bi-card-text"></i> Matricule</th>
                            <th><i class="bi bi-person"></i> Nom</th>
                            <th><i class="bi bi-building"></i> Section</th>
                            <th><i class="bi bi-bookmark"></i> Niveau</th>
                            <th><i class="bi bi-calendar3"></i> Date de naissance</th>
                            <th class="text-center"><i class="bi bi-gear"></i> Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($etudiants as $etudiant)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $etudiant->matricule }}</span>
                                </td>
                                <td><strong>{{ $etudiant->user->name }}</strong></td>
                                <td>
                                    <span class="badge bg-info">{{ $etudiant->section }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-success">{{ $etudiant->niveau }}</span>
                                </td>
                                <td>
                                    @if($etudiant->date_naissance)
                                        {{ $etudiant->date_naissance->format('d/m/Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('etudiants.show', $etudiant) }}" class="btn btn-sm btn-info" title="Voir">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('etudiants.edit', $etudiant) }}" class="btn btn-sm btn-warning" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('etudiants.destroy', $etudiant) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Supprimer">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i><br>
                                    Aucun étudiant trouvé
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($etudiants->hasPages())
                <nav class="d-flex justify-content-center mt-4">
                    {{ $etudiants->links() }}
                </nav>
            @endif
        </div>
    </div>
</div>
@endsection
