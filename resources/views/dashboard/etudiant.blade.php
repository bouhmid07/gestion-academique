@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2>Bonjour, {{ auth()->user()->name }}</h2>
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center p-3">
                <div class="h3">{{ $moyenne ?? 'N/A' }}/20</div>
                <div>Moyenne générale</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3">
                <div class="h3">{{ $etudiant->matricule }}</div>
                <div>Matricule</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center p-3">
                <div class="h3">{{ $etudiant->section }} — {{ $etudiant->niveau }}</div>
                <div>Section / Niveau</div>
            </div>
        </div>
    </div>
    <table class="table table-striped">
        <thead>
            <tr><th>Cours</th><th>TD</th><th>Exam</th><th>Finale</th></tr>
        </thead>
        <tbody>
        @forelse($notes as $note)
            <tr>
                <td>{{ $note->cours->intitule }}</td>
                <td>{{ $note->note_td ?? '-' }}</td>
                <td>{{ $note->note_exam ?? '-' }}</td>
                <td>
                    <span class="badge bg-{{ $note->note_finale >= 10 ? 'success' : 'danger' }}">
                        {{ $note->note_finale ?? '-' }}
                    </span>
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Aucune note disponible.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection