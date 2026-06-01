@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Cours</h2>
        @if(auth()->user()->isAdmin() || auth()->user()->isProfesseur())
            <a href="{{ route('cours.create') }}" class="btn btn-primary">+ Ajouter un cours</a>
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
                    <th>Code</th>
                    <th>Intitulé</th>
                    <th>Professeur</th>
                    <th>Niveau</th>
                    <th>Semestre</th>
                    <th>Crédits</th>
                    <th>Étudiants</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse($cours as $course)
                <tr>
                    <td><strong>{{ $course->code }}</strong></td>
                    <td>{{ $course->intitule }}</td>
                    <td>{{ $course->professeur->user->name }}</td>
                    <td><span class="badge bg-info">{{ $course->niveau }}</span></td>
                    <td>S{{ $course->semestre }}</td>
                    <td>{{ $course->credits }}</td>
                    <td>{{ $course->etudiants->count() }}</td>
                    <td>
                        <a href="{{ route('cours.show', $course) }}" class="btn btn-sm btn-info">Voir</a>
                        @if(auth()->user()->isAdmin() || auth()->user()->isProfesseur())
                            <a href="{{ route('cours.edit', $course) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('cours.destroy', $course) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr?')">Supprimer</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center text-muted">Aucun cours trouvé.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $cours->links() }}
    </div>
</div>
@endsection
