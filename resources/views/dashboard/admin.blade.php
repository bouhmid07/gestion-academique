@extends('layouts.app')
@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">
        <i class="bi bi-speedometer2"></i> Tableau de bord administrateur
    </h2>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-primary">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-number">{{ $stats['etudiants'] }}</div>
                <div class="stat-label">Étudiants</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-success">
                <div class="stat-icon">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="stat-number">{{ $stats['professeurs'] ?? 0 }}</div>
                <div class="stat-label">Professeurs</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-info">
                <div class="stat-icon">
                    <i class="bi bi-book"></i>
                </div>
                <div class="stat-number">{{ $stats['cours'] }}</div>
                <div class="stat-label">Cours</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="stat-card stat-card-warning">
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <div class="stat-number">{{ $stats['notes'] }}</div>
                <div class="stat-label">Notes enregistrées</div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-lightning-fill"></i> Actions rapides
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('etudiants.index') }}" class="btn btn-primary w-100">
                                <i class="bi bi-people-fill"></i> Gérer étudiants
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('professeurs.index') }}" class="btn btn-success w-100">
                                <i class="bi bi-person-check-fill"></i> Gérer professeurs
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('cours.index') }}" class="btn btn-info w-100">
                                <i class="bi bi-book-fill"></i> Gérer cours
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('notes.index') }}" class="btn btn-warning w-100">
                                <i class="bi bi-file-earmark-text-fill"></i> Consulter notes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <i class="bi bi-clock-history"></i> Informations système
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Application :</strong> {{ config('app.name') }}</p>
                            <p><strong>Environnement :</strong> {{ config('app.env') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Version PHP :</strong> {{ phpversion() }}</p>
                            <p><strong>Date actuelle :</strong> {{ now()->format('d/m/Y H:i:s') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
