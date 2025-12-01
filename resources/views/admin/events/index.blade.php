@extends('layouts.admin')

@section('title','Événements - Rotary Club')
@section('page-title','Événements')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.events.create') }}" class="btn btn-add">Ajouter un événement</a>
    </div>

    <!-- Tableau -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Date</th>
                <th>Lieu</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $event)
            <tr>
                <td>{{ $event->id }}</td>
                <td>{{ $event->title }}</td>
                <td>{{ \Carbon\Carbon::parse($event->date)->format('d/m/Y') }}</td>
                <td>{{ $event->location }}</td>
                <td style="text-align:right;">
                    <div style="display:inline-flex; gap:5px; align-items:center;">
                        <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-edit">Modifier</a>
                        <a href="{{ route('admin.events.attendances', $event->id) }}" class="btn btn-attendance">Présences</a>
                        <form action="{{ route('admin.events.destroy', $event->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Supprimer cet événement ?');"
                              style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#888;">Aucun événement enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $events->links() }}
    </div>
</div>

<!-- STYLES UNIFORMES BOUTONS ET TABLEAU -->
<style>
.btn-add {
    background-color: #28a745; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    white-space: nowrap;
}

.btn-edit {
    background-color: #007bff; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    display:inline-block; 
    white-space: nowrap; 
    vertical-align: middle;
}

.btn-attendance {
    background-color: #6f42c1; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    display:inline-block; 
    white-space: nowrap; 
    vertical-align: middle;
}

.btn-delete {
    display:inline-block;
    width:auto;
    padding: 6px 14px;
    font-size: 0.875rem;
    background-color: #dc3545; 
    color: white; 
    border: none; 
    border-radius: 4px;
    cursor: pointer;
    white-space: nowrap;
    vertical-align: middle;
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
