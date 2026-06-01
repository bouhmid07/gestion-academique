@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>
            <i class="bi bi-person-badge"></i> Mes inscriptions
        </h2>
        @if(auth()->user()->isProfesseur() || auth()->user()->isAdmin())
            <a href="{{ route('cours.index') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Nouvelle inscription
            </a>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            @if($inscriptions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th><i class="bi bi-card-text"></i> Matricule</th>
                                <th><i class="bi bi-person"></i> Étudiant</th>
                                <th><i class="bi bi-book"></i> Cours</th>
                                <th><i class="bi bi-person-check"></i> Professeur</th>
                                <th><i class="bi bi-check-circle"></i> Statut</th>
                                <th class="text-center"><i class="bi bi-gear"></i> Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inscriptions as $inscription)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $inscription->etudiant->matricule }}
                                        </span>
                                    </td>
                                    <td>
                                        <strong>{{ $inscription->etudiant->user->name }}</strong>
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $inscription->cours->intitule }}</strong>
                                            <br>
                                            <small class="text-muted">{{ $inscription->cours->code }}</small>
                                        </div>
                                    </td>
                                    <td>{{ $inscription->cours->professeur->user->name }}</td>
                                    <td>
                                        @if($inscription->statut === 'inscrit')
                                            <span class="badge bg-success">Inscrit</span>
                                        @elseif($inscription->statut === 'en-attente')
                                            <span class="badge bg-warning">En attente</span>
                                        @else
                                            <span class="badge bg-danger">Abandonné</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <form action="{{ route('inscriptions.destroy', $inscription) }}" method="POST" style="display:inline;" onsubmit="return confirm('Êtes-vous sûr ?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Supprimer/Abandonner">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if($inscriptions->hasPages())
                    <nav class="d-flex justify-content-center mt-4">
                        {{ $inscriptions->links() }}
                    </nav>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                    <p class="text-muted mt-3">Aucune inscription trouvée</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
