@extends('layouts.admin')

@section('title','Factures - Rotary Club')
@section('page-title','Factures')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.invoices.create') }}" class="btn btn-add">Ajouter une Facture</a>
    </div>

    <!-- Tableau -->
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>Numéro</th>
                <th>Utilisateur</th>
                <th>Montant</th>
                <th>Statut</th>
                <th>Date</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoices as $invoice)
            <tr>
                <td>{{ $invoice->id }}</td>
                <td>{{ $invoice->number }}</td>
                <td>{{ $invoice->user->name ?? 'N/A' }}</td>
                <td>{{ number_format($invoice->amount, 0, ',', ' ') }} FCFA</td>
                <td>{{ ucfirst($invoice->status) }}</td>
                <td>{{ $invoice->created_at->format('d/m/Y') }}</td>
                <td style="text-align:right;">
                    <div style="display:inline-flex; gap:5px; align-items:center;">
                        <a href="{{ route('admin.invoices.show', $invoice->id) }}" class="btn btn-view">Voir</a>
                        <a href="{{ route('admin.invoices.edit', $invoice->id) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('admin.invoices.destroy', $invoice->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Supprimer cette facture ?');" 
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
                <td colspan="7" style="text-align:center; color:#888;">Aucune facture enregistrée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $invoices->links() }}
    </div>
</div>

<!-- STYLES UNIFORMES POUR LES BOUTONS ET TABLEAU -->
<style>
.btn-add {
    background-color: #28a745; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    white-space: nowrap;
}

.btn-edit, .btn-view {
    display:inline-block;
    white-space: nowrap;
    vertical-align: middle;
    padding: 6px 14px;
    border-radius:4px;
    color:white;
    text-decoration:none;
}

.btn-edit { background-color: #007bff; }
.btn-view { background-color: #6c757d; }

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
