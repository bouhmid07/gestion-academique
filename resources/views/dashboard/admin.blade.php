@extends('layouts.app')
@section('content')
<div class="container py-4">
    <h2>Tableau de bord administrateur</h2>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center p-3">
                <div class="h3 text-primary">{{ $stats['etudiants'] }}</div>
                <div>Étudiants</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <div class="h3 text-success">{{ $stats['cours'] }}</div>
                <div>Cours</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center p-3">
                <div class="h3 text-info">{{ $stats['notes'] }}</div>
                <div>Notes enregistrées</div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12">
            <div class="card p-3">
                <h5>Actions rapides</h5>
                <a href="{{ route('etudiants.index') }}" class="btn btn-primary btn-sm me-2">Gérer étudiants</a>
                <a href="{{ route('cours.index') }}" class="btn btn-success btn-sm me-2">Gérer cours</a>
                <a href="{{ route('notes.index') }}" class="btn btn-info btn-sm">Consulter notes</a>
            </div>
        </div>
    </div>
</div>
@endsection
