@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Professeurs</h2>
        @if(auth()->user()->isAdmin())
            <a href="{{ route('professeurs.create') }}" class="btn btn-primary">+ Ajouter un professeur</a>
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
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Spécialité</th>
                    <th>Grade</th>
                    <th>Cours</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($professeurs as $prof)
                <tr>
                    <td><strong>{{ $prof->user->name }}</strong></td>
                    <td>{{ $prof->user->email }}</td>
                    <td>{{ $prof->specialite }}</td>
                    <td><span class="badge bg-success">{{ ucfirst(str_replace('_', ' ', $prof->grade)) }}</span></td>
                    <td>{{ $prof->cours->count() }}</td>
                    <td>
                        <a href="{{ route('professeurs.show', $prof) }}" class="btn btn-sm btn-info">Voir</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('professeurs.edit', $prof) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('professeurs.destroy', $prof) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucun professeur trouvé.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $professeurs->links() }}
    </div>
</div>
@endsection
