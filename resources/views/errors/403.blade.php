@extends('layouts.app')
@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 text-danger">403</h1>
    <h2>Accès refusé</h2>
    <p>Vous n'avez pas la permission d'accéder à cette page.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        Retour au tableau de bord
    </a>
</div>
@endsection