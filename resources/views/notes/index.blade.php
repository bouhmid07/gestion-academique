@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Saisie des notes</h2>
        @if(auth()->user()->isAdmin() || auth()->user()->isProfesseur())
            <a href="{{ route('notes.create') }}" class="btn btn-primary">+ Ajouter une note</a>
        @endif
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Étudiant</th>
                    <th>Cours</th>
                    <th>TD</th>
                    <th>Examen</th>
                    <th>Finale</th>
                    <th>Résultat</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($notes as $note)
                <tr>
                    <td><strong>{{ $note->etudiant->user->name }}</strong></td>
                    <td>{{ $note->cours->intitule }}</td>
                    <td>{{ $note->note_td ?? '-' }}</td>
                    <td>{{ $note->note_exam ?? '-' }}</td>
                    <td>
                        <span class="badge bg-{{ $note->note_finale >= 10 ? 'success' : 'danger' }}">
                            {{ $note->note_finale ?? '-' }}
                        </span>
                    </td>
                    <td>
                        @if($note->note_finale >= 10)
                            <span class="badge bg-success">Admis</span>
                        @else
                            <span class="badge bg-danger">Refusé</span>
                        @endif
                    </td>
                    <td>
                        @if(auth()->user()->isAdmin() || auth()->user()->isProfesseur())
                            <form action="{{ route('notes.destroy', $note) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Aucune note trouvée.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $notes->links() }}
    </div>
</div>
@endsection
