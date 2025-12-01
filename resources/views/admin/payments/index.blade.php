@extends('layouts.admin')

@section('title', 'Paiements - Rotary Club')
@section('page-title', 'Gestion des Paiements')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.payments.create') }}" class="btn btn-add">Ajouter un Paiement</a>
    </div>

    <!-- Tableau des paiements -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Utilisateur</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Date</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
            <tr>
                <td>{{ $payment->id }}</td>
                <td>{{ $payment->user->name ?? 'N/A' }}</td>
                <td>{{ number_format($payment->amount, 0, ',', ' ') }} FCFA</td>
                <td>
                    <span class="px-2 py-1 rounded text-white 
                        {{ $payment->status == 'validé' ? 'bg-green-600' : 'bg-yellow-500' }}">
                        {{ ucfirst($payment->status) }}
                    </span>
                </td>
                <td>{{ $payment->created_at->format('d/m/Y') }}</td>
                <td style="text-align:right;">
                    <a href="{{ route('admin.payments.edit', $payment->id) }}" class="btn btn-edit">Modifier</a>
                    <form action="{{ route('admin.payments.destroy', $payment->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Supprimer ce paiement ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#888;">Aucun paiement enregistré.</td>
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
.table img { border-radius:6px; }
</style>
@endsection
