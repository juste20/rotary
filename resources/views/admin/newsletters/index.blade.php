@extends('layouts.admin')

@section('title', 'Newsletters - Rotary Club')
@section('page-title', 'Campagnes Newsletter')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.newsletters.create') }}" class="btn btn-add">Nouvelle Newsletter</a>
    </div>

    <!-- Tableau des newsletters -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Objet</th>
                <th>Destinataires</th>
                <th>Date d'envoi</th>
                <th>Statut</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($newsletters as $newsletter)
            <tr>
                <td>{{ $newsletter->id }}</td>
                <td>{{ $newsletter->subject }}</td>
                <td>{{ $newsletter->recipients }}</td>
                <td>{{ $newsletter->sent_at ? $newsletter->sent_at->format('d/m/Y') : '-' }}</td>
                <td>{{ ucfirst($newsletter->status) }}</td>
                <td style="text-align:right;">
                    <div class="newsletter-actions">
                        <a href="{{ route('admin.newsletters.show', $newsletter->id) }}" class="btn btn-view">Voir</a>
                        <a href="{{ route('admin.newsletters.edit', $newsletter->id) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('admin.newsletters.destroy', $newsletter->id) }}" method="POST" onsubmit="return confirm('Supprimer cette newsletter ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#888;">Aucune newsletter enregistrée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

<style>
.card { 
    background:white; 
    padding:20px; 
    border-radius:8px; 
    box-shadow:0 2px 10px rgba(0,0,0,0.08); 
}

.btn-add { 
    background-color: #28a745; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    white-space: nowrap;
}

.btn-edit, .btn-view, .btn-delete {
    display:inline-block;
    white-space: nowrap;
    vertical-align: middle;
    padding: 6px 14px;
    border-radius:4px;
    text-decoration:none;
    color:white;
    cursor:pointer;
    line-height:1.2;
}

.btn-edit { background-color: #007bff; margin-right:5px; }
.btn-view { background-color: #17a2b8; margin-right:5px; }
.btn-delete { background-color: #dc3545; border:none; }

.newsletter-actions {
    display:flex; 
    justify-content:flex-end; 
    gap:5px; 
    flex-wrap:nowrap; 
    align-items:center;
}

.newsletter-actions form {
    display:inline-block;
    margin:0;
}

.table { 
    width:100%; 
    border-collapse: collapse; 
}
.table th, .table td { 
    padding:10px; 
    border-bottom:1px solid #ddd; 
}
</style>
@endsection
