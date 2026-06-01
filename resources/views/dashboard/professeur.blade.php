@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2>Tableau de bord professeur</h2>
    
    <div class="row mb-4">
        <div class="col-md-12">
            <h5>Mes cours ({{ count($cours) }})</h5>
            
            @forelse($cours as $course)
                <div class="card mb-3 p-3">
                    <div class="row">
                        <div class="col-md-6">
                            <h6>{{ $course->intitule }}</h6>
                            <small class="text-muted">Code: {{ $course->code }}</small>
                        </div>
                        <div class="col-md-3">
                            <small><strong>Crédits:</strong> {{ $course->credits }}</small><br>
                            <small><strong>Niveau:</strong> {{ $course->niveau }}</small>
                        </div>
                        <div class="col-md-3 text-end">
                            <small><strong>Étudiants inscrits:</strong> {{ count($course->etudiants) }}</small><br>
                            <a href="{{ route('notes.index') }}" class="btn btn-sm btn-primary mt-2">Saisir les notes</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="alert alert-info">
                    Aucun cours assigné pour le moment.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
