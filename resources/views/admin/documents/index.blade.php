@extends('layouts.admin')

@section('title','Documents du Club')

@section('page-title','Bibliothèque de Documents')

@section('content')
<div class="card">

    <!-- Barre de recherche et bouton Ajouter -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px;">
        <!-- Bouton Ajouter -->
        <a href="{{ route('admin.documents.create') }}" class="btn btn-add">
            Ajouter un document
        </a>

        <!-- Formulaire de recherche -->
        <form action="{{ route('admin.documents.index') }}" method="GET" style="display:flex; gap:5px;">
            <input type="text" name="search" class="form-input" placeholder="Rechercher un document..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-search">Rechercher</button>
        </form>
    </div>

    <!-- Tableau -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Type de document</th>
                <th style="text-align:center;">Fichier</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($documents as $document)
                <tr>
                    <td>{{ $document->id }}</td>
                    <td>{{ $document->title }}</td>
                    <td>{{ $document->document_type ?? '—' }}</td>

                    <td style="text-align:center;">
                        @if($document->file_path)
                            <a href="{{ asset('storage/' . $document->file_path) }}"
                               class="text-indigo-600 hover:underline"
                               target="_blank">
                                Voir le fichier
                            </a>
                        @else
                            <span style="color:#888;">Aucun fichier</span>
                        @endif
                    </td>

                    <td style="text-align:center;">
                        <div class="btn-group">
                            <!-- Voir détails du document -->
                            <a href="{{ route('admin.documents.show', $document->id) }}" class="btn btn-view">
                                Voir détails
                            </a>

                            <!-- Modifier -->
                            <a href="{{ route('admin.documents.edit', $document->id) }}" class="btn btn-edit">
                                Modifier
                            </a>

                            <!-- Supprimer -->
                            <form action="{{ route('admin.documents.destroy', $document->id) }}"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Supprimer ce document ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align:center; color:#888;">
                        Aucun document enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top:15px;">
        {{ $documents->links() }}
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
}

.btn-group {
    display: inline-flex;       /* Conteneur flex en ligne */
    gap: 5px;                   /* Espace entre boutons */
    justify-content: center;    /* Centrage horizontal */
    align-items: center;        /* Centrage vertical */
}

.inline-form {
    display: inline;            /* Form reste sur la même ligne */
    margin: 0;
    padding: 0;
}

.btn-view {
    background-color: #6c757d;
    color: white;
    padding: 6px 12px;
    border-radius:4px;
    text-decoration:none;
    display:inline-block;
    text-align:center;
    flex: none;
}

.btn-edit {
    background-color: #007bff;
    color: white;
    padding: 6px 12px;
    border-radius:4px;
    text-decoration:none;
    display:inline-block;
    text-align:center;
    flex: none;
}

.btn-delete {
    background-color: #dc3545;
    color: white;
    padding: 6px 12px;
    border-radius:4px;
    border:none;
    cursor:pointer;
    display:inline-block;
    text-align:center;
    flex: none;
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

/* Styles barre de recherche */
.form-input {
    padding: 6px 10px;
    border-radius:4px;
    border:1px solid #ccc;
    width:200px;
}

.btn-search {
    background-color: #17a2b8;
    color:white;
    padding: 6px 12px;
    border-radius:4px;
    border:none;
    cursor:pointer;
}
</style>
@endsection
