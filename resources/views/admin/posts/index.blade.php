@extends('layouts.admin')

@section('title','Articles du Blog')
@section('page-title','Articles du Blog')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.posts.create') }}" class="btn btn-add">Ajouter un Article</a>
    </div>

    <!-- Tableau des articles -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Auteur</th>
                <th>Date</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
            <tr>
                <td>{{ $post->id }}</td>
                <td>{{ $post->title }}</td>
                <td>{{ $post->category->name ?? 'Non classé' }}</td>
                <td>{{ $post->user->name ?? 'N/A' }}</td>
                <td>{{ $post->created_at->format('d/m/Y') }}</td>
                <td style="text-align:right;">
                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-edit">Modifier</a>
                    <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cet article ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#888;">Aucun article enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

<!-- STYLES IDENTIQUES AUX AUTRES LISTES -->
<style>
.card { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
.btn-add { background-color: #28a745; color: white; padding: 6px 14px; border-radius:4px; text-decoration:none; }
.btn-edit { background-color: #007bff; color: white; padding: 6px 14px; border-radius:4px; text-decoration:none; margin-right:5px;}
.btn-delete { background-color: #dc3545; color: white; padding: 6px 14px; border-radius:4px; border:none; cursor:pointer;}
.table { width:100%; border-collapse: collapse; background:white; }
.table th, .table td { padding:10px; border-bottom:1px solid #ddd; }
</style>
@endsection
