@extends('layouts.admin')

@section('title','Utilisateurs')
@section('page-title','Gestion des Utilisateurs')

@section('content')
<div class="card">

    <!-- Barre de recherche et bouton Ajouter -->
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; flex-wrap: wrap; gap:10px;">
        <!-- Bouton Ajouter -->
        <a href="{{ route('admin.users.create') }}" class="btn btn-add">Ajouter un membre</a>

        <!-- Formulaire de recherche -->
        <form action="{{ route('admin.users.index') }}" method="GET" style="display:flex; gap:5px; flex-wrap: wrap;">
            <input type="text" name="search" class="form-input" placeholder="Rechercher un utilisateur..." value="{{ request('search') }}">
            <button type="submit" class="btn btn-search">Rechercher</button>
        </form>
    </div>

    <!-- Tableau des utilisateurs -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Postes</th>
                <th>Rôles / Permissions</th>
                <th>Statut</th>
                <th>Téléphone</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr>
                <td>{{ $user->id }}</td>
                <td>{{ $user->last_name }}</td>
                <td>{{ $user->first_name }}</td>
                <td>{{ $user->email }}</td>

                <!-- Postes -->
                <td>{{ $user->roles->pluck('name')->join(', ') ?: 'N/A' }}</td>

               <!-- Permissions récupérées directement depuis le modèle -->
<td>
    {{ $user->getPermissionNames()->isNotEmpty() ? $user->getPermissionNames()->join(', ') : 'N/A' }}
</td>

                <!-- Statut -->
                <td>{{ ucfirst($user->status) }}</td>

                <!-- Téléphone -->
                <td>{{ $user->phone ?: 'N/A' }}</td>

                <!-- Actions -->
                <td style="text-align:right;">
                    <div class="action-buttons">
                        <!-- Bouton Modifier -->
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-edit">Modifier</a>

                        <!-- Bouton Supprimer -->
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="delete-form" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align:center; color:#888;">Aucun utilisateur enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Pagination -->
    <div style="margin-top:15px;">
        {{ $users->links() }}
    </div>
</div>

<style>
.card {
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

/* Boutons */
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
    padding: 6px 10px;
    border-radius: 4px;
    text-decoration: none;
    white-space: nowrap;
}

.btn-delete {
    background-color: #dc3545;
    color: white;
    padding: 5px 10px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    white-space: nowrap;
}

/* Conteneur flex pour les boutons d’action */
.action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 5px;
    align-items: center;
}

.action-buttons a,
.action-buttons form.delete-form,
.action-buttons form.delete-form button {
    flex: 0 0 auto;
    white-space: nowrap;
}

.action-buttons form.delete-form {
    display: inline-flex;
    margin: 0;
}

/* Table */
.table {
    width:100%;
    border-collapse: collapse;
    background:white;
}

.table th, .table td {
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

/* Barre de recherche */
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

/* Responsive pour petit écran */
@media (max-width: 768px) {
    .table th, .table td {
        font-size: 14px;
        padding: 6px;
    }

    .form-input {
        width: 100%;
    }
}
</style>
@endsection
