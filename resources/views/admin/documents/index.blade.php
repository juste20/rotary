@extends('layouts.admin')

@section('title','Documents du Club')

@section('page-title','Bibliothèque de Documents')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.documents.create') }}" class="btn btn-add">Ajouter un Document</a>
    </div>

    <!-- Tableau -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Type</th>
                <th>Fichier</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($documents as $document)
            <tr>
                <td>{{ $document->id }}</td>
                <td>{{ $document->title }}</td>
                <td>{{ strtoupper($document->type) }}</td>
                <td>
                    <a href="{{ asset('storage/' . $document->file_path) }}" class="text-indigo-600 hover:underline" target="_blank">
                        Voir
                    </a>
                </td>
                <td style="text-align:right;">
                    <div style="display:flex; justify-content:flex-end; gap:5px;">
                        <a href="{{ route('admin.documents.edit', $document->id) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('admin.documents.destroy', $document->id) }}" method="POST" onsubmit="return confirm('Supprimer ce document ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#888;">Aucun document enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $documents->links() }}
    </div>
</div>

<!-- STYLES IDENTIQUES À ACTIONS/AXES/PRÉSENCES -->
<style>
.btn-add { background-color: #28a745; color: white; padding: 6px 14px; border-radius:4px; text-decoration:none; }
.btn-edit { background-color: #007bff; color: white; padding: 6px 14px; border-radius:4px; text-decoration:none; }
.btn-delete { background-color: #dc3545; color: white; padding: 6px 14px; border-radius:4px; border:none; cursor:pointer;}
.table { width:100%; border-collapse: collapse; background:white; }
.table th, .table td { padding:10px; border-bottom:1px solid #ddd; }
.card { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
</style>
@endsection
