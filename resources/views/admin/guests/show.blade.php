@extends('layouts.admin')

@section('page-title', 'Détails de l\'invité')

@section('content')
<div class="card">

    <h2 style="margin-bottom:20px;">Détails de l'invité</h2>

    <table class="table">
        <tr>
            <th>Nom</th>
            <td>{{ $guest->nom }}</td>
        </tr>
        <tr>
            <th>Prénom</th>
            <td>{{ $guest->prenom }}</td>
        </tr>
        <tr>
            <th>Événement</th>
            <td>{{ $guest->event->name ?? '-' }}</td>
        </tr>
        <tr>
            <th>Téléphone</th>
            <td>{{ $guest->telephone ?? '-' }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $guest->email ?? '-' }}</td>
        </tr>
    </table>

    <a href="{{ route('guests.index') }}" class="btn btn-cancel">Retour à la liste</a>
</div>

<style>
.table {
    width:100%;
    border-collapse: collapse;
    background:white;
}
.table th, .table td {
    padding:10px;
    border-bottom:1px solid #ddd;
}
.card {
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}
.btn-cancel {
    background-color:#6c757d;
    color:white;
    padding:8px 16px;
    border-radius:4px;
    text-decoration:none;
}
</style>
@endsection
