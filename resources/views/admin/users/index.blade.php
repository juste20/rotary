@extends('layouts.admin')

@section('title','Utilisateurs')
@section('page-title','Gestion des Utilisateurs')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.users.create') }}" class="btn btn-add">Ajouter un utilisateur</a>
    </div>

    <!-- Tableau des utilisateurs -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôles</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->roles->pluck('name')->join(', ') ?: 'N/A' }}</td>
                <td style="text-align:right;">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-edit">Modifier</a>
                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; color:#888;">Aucun utilisateur enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top:15px;">
        {{ $users->links() }}
    </div>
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
