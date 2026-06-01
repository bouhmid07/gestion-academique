@extends('layouts.app')
@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 text-danger">500</h1>
    <h2>Erreur serveur</h2>
    <p>Une erreur s'est produite. Veuillez réessayer plus tard.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        Retour au tableau de bord
    </a>
</div>
@endsection