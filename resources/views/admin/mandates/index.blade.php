@extends('layouts.admin')

@section('title','Mandats des Membres')
@section('page-title','Gestion des Mandats')

@section('content')
<div class="card">

    <!-- Bouton Ajouter Mandat -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.mandates.create') }}" class="btn btn-add">Ajouter un mandat</a>
    </div>

    <!-- Tableau des mandats -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Membre</th>
                <th>Année</th>
                <th>Montant total</th>
                <th>Montant payé</th>
                <th>Montant restant</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mandates as $mandate)
            <tr>
                <td>{{ $mandate->id }}</td>
                <td>{{ $mandate->user->name }}</td>
                <td>{{ $mandate->year }}</td>
                <td>{{ number_format($mandate->amount_due,0,',',' ') }} FCFA</td>
                <td>{{ number_format($mandate->amount_paid,0,',',' ') }} FCFA</td>
                <td>{{ number_format($mandate->amount_due - $mandate->amount_paid,0,',',' ') }} FCFA</td>
                <td style="text-align:center;">
                    <div class="btn-group">
                        <a href="{{ route('admin.mandates.show', $mandate->id) }}" class="btn btn-view">Voir détails</a>
                        <a href="{{ route('admin.mandates.edit', $mandate->id) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('admin.mandates.destroy', $mandate->id) }}" method="POST" class="inline-form" onsubmit="return confirm('Supprimer ce mandat ?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center; color:#888;">Aucun mandat enregistré.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $mandates->links() }}
    </div>
</div>

<style>
.card { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
.btn-add { background:#28a745; color:white; padding:6px 14px; border-radius:4px; text-decoration:none; }
.btn-edit { background:#007bff; color:white; padding:6px 12px; border-radius:4px; text-decoration:none; }
.btn-delete { background:#dc3545; color:white; padding:6px 12px; border-radius:4px; border:none; cursor:pointer; }
.btn-view { background:#6c757d; color:white; padding:6px 12px; border-radius:4px; text-decoration:none; }
.btn-group { display:inline-flex; gap:5px; justify-content:center; align-items:center; }
.inline-form { display:inline; margin:0; padding:0; }
.table { width:100%; border-collapse:collapse; background:white; }
.table th, .table td { padding:10px; border-bottom:1px solid #ddd; }
</style>
@endsection
