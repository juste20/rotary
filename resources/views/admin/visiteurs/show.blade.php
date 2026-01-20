@extends('layouts.admin')

@section('page-title', 'Détails du visiteur')

@section('content')
<div class="card">

    <h2>Détails du visiteur</h2>

    <ul>
        <li><strong>Nom :</strong> {{ $visiteur->nom }}</li>
        <li><strong>Prénom :</strong> {{ $visiteur->prenom }}</li>
        <li><strong>Club :</strong> {{ $visiteur->club ?? '-' }}</li>
        <li><strong>Poste :</strong> {{ $visiteur->poste ?? '-' }}</li>
        <li><strong>Téléphone :</strong> {{ $visiteur->telephone ?? '-' }}</li>
        <li><strong>Email :</strong> {{ $visiteur->email ?? '-' }}</li>
        <li><strong>Réunion :</strong> {{ $visiteur->protocole->type ?? '-' }} - {{ $visiteur->protocole->date ?? '-' }}</li>
    </ul>

    <a href="{{ route('admin.visiteurs.index') }}" class="btn btn-cancel">Retour</a>
</div>
@endsection
