http://127.0.0.1:8000/page-inexistante@extends('layouts.app')
@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Étudiants</h2>
        <a href="{{ route('etudiants.create') }}" class="btn btn-primary">
            + Ajouter
        </a>
    </div>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-hover">
        <thead>
            <tr><th>Matricule</th><th>Nom</th><th>Section</th>
                <th>Niveau</th><th>Actions</th></tr>
        </thead>
        <tbody>
        @foreach($etudiants as $e)
            <tr>
                <td>{{ $e->matricule }}</td>
                <td>{{ $e->user->name }}</td>
                <td>{{ $e->section }}</td>
                <td>{{ $e->niveau }}</td>
                <td>
                    <a href="{{ route('etudiants.show', $e) }}"
                       class="btn btn-sm btn-info">Voir</a>
                    <a href="{{ route('etudiants.edit', $e) }}"
                       class="btn btn-sm btn-warning">Modifier</a>
                    <form action="{{ route('etudiants.destroy', $e) }}"
                          method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Supprimer ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $etudiants->links() }}
</div>
@endsection
