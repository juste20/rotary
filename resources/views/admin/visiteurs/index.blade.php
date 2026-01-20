@extends('layouts.admin')

@section('page-title', 'Visiteurs')

@section('content')
<div class="card">

    <div style="display:flex; justify-content:space-between; margin-bottom:15px;">
        <a href="{{ route('admin.visiteurs.create') }}" class="btn btn-add">Ajouter un visiteur</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Club</th>
                <th>Poste</th>
                <th>Téléphone</th>
                <th>Email</th>
                <th>Réunion</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($visiteurs as $visiteur)
                <tr>
                    <td>{{ $visiteur->nom }}</td>
                    <td>{{ $visiteur->prenom }}</td>
                    <td>{{ $visiteur->club ?? '-' }}</td>
                    <td>{{ $visiteur->poste ?? '-' }}</td>
                    <td>{{ $visiteur->telephone ?? '-' }}</td>
                    <td>{{ $visiteur->email ?? '-' }}</td>
                    <td>{{ $visiteur->protocole->type ?? '-' }}</td>
                    <td style="text-align:center;">
                        <div class="btn-group">
                            <a href="{{ route('admin.visiteurs.show', $visiteur) }}" class="btn btn-view">Voir</a>
                            <a href="{{ route('admin.visiteurs.edit', $visiteur) }}" class="btn btn-edit">Modifier</a>
                            <form action="{{ route('admin.visiteurs.destroy', $visiteur) }}" method="POST" class="inline-form" onsubmit="return confirm('Supprimer ce visiteur ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; color:#888;">Aucun visiteur enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $visiteurs->links() }}
    </div>
</div>
@endsection
