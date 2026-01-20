@extends('layouts.admin')

@section('page-title', 'Invités')

@section('content')
<div class="card">

    <!-- Barre supérieure avec bouton ajouter -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
        <a href="{{ route('guests.create') }}" class="btn btn-add">
            Ajouter un invité
        </a>
    </div>

    <!-- Tableau des invités -->
    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Événement</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($guests as $guest)
                <tr>
                    <td>{{ $guest->nom }}</td>
                    <td>{{ $guest->prenom }}</td>
                    <td>{{ $guest->event->name ?? '-' }}</td>
                    <td>{{ $guest->telephone ?? '-' }}</td>
                    <td>{{ $guest->email ?? '-' }}</td>
                    <td style="text-align:center;">
                        <div class="btn-group">
                            <a href="{{ route('guests.show', $guest) }}" class="btn btn-view">Voir</a>
                            <a href="{{ route('guests.edit', $guest) }}" class="btn btn-edit">Modifier</a>
                            <form action="{{ route('guests.destroy', $guest) }}" method="POST" class="inline-form" onsubmit="return confirm('Supprimer cet invité ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#888;">
                        Aucun invité enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top:15px;">
        {{ $guests->links() }}
    </div>
</div>

<!-- Styles -->
<style>
.btn-add {
    background-color: #28a745;
    color: white;
    padding: 6px 14px;
    border-radius:4px;
    text-decoration:none;
    cursor:pointer;
    display:inline-block;
}

.btn-group {
    display: inline-flex;
    gap: 5px;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
}

.inline-form {
    display: inline;
    margin: 0;
    padding: 0;
}

.btn-view {
    background-color: #6c757d;
    color: white;
    padding: 6px 12px;
    border-radius:4px;
    text-decoration:none;
}

.btn-edit {
    background-color: #007bff;
    color: white;
    padding: 6px 12px;
    border-radius:4px;
    text-decoration:none;
}

.btn-delete {
    background-color: #dc3545;
    color: white;
    padding: 6px 12px;
    border-radius:4px;
    border:none;
    cursor:pointer;
}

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
</style>
@endsection
