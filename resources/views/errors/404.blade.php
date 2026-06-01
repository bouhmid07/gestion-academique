@extends('layouts.app')
@section('content')
<div class="container text-center py-5">
    <h1 class="display-1 text-danger">404</h1>
    <h2>Page non trouvée</h2>
    <p>La page que vous recherchez n'existe pas ou a été supprimée.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">
        Retour au tableau de bord
    </a>
</div>
@endsection