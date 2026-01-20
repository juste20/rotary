@extends('layouts.admin') 

@section('title', 'Trésorerie - Rotary Club')
@section('page-title', 'Gestion de la Trésorerie')

@section('content')
<div class="card">

    <!-- Bouton Ajouter Paiement -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.payments.create') }}" class="btn btn-add">Ajouter un Paiement</a>
    </div>

    <!-- Tableau Trésorerie -->
    <h2 class="mb-4 font-bold text-xl">Trésorerie</h2>
    <table class="table">
        <thead>
            <tr>
                <th>Membre</th>
                <th>Total</th>
                <th>Payés</th>
                <th>Impayés</th>
                <th>Statut</th>
                <th style="text-align:center;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                @php
                    $total = $user->mandates->sum('amount_due');
                    $paid = $user->mandates->flatMap(fn($m) => $m->payments->where('status','completed'))->sum('amount');
                    $remaining = $total - $paid;
                    $status = $remaining <= 0 ? 'À jour' : 'Non à jour';
                @endphp
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ number_format($total,0,',',' ') }} FCFA</td>
                    <td>{{ number_format($paid,0,',',' ') }} FCFA</td>
                    <td>{{ number_format($remaining,0,',',' ') }} FCFA</td>
                    <td>
                        <span class="badge {{ $remaining <= 0 ? 'badge-success' : 'badge-warning' }}">
                            {{ $status }}
                        </span>
                    </td>
                    <td style="text-align:center;">
                        <div class="action-group">
                            <!-- Détails -->
                            <a href="{{ route('admin.payments.show', $user->id) }}"
                               class="btn btn-view-details">
                                Détails
                            </a>

                            <!-- Modifier le membre -->
                            {{-- <a href="{{ route('admin.payments.edit', $user->id) }}"
                               class="btn btn-edit">
                                Modifier
                            </a> --}}

                            <!-- Supprimer le membre -->
                            {{-- <form action="{{ route('admin.payments.destroy', $user->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Supprimer ce membre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">
                                    Supprimer
                                </button>
                            </form> --}}
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#888;">Aucun membre trouvé.</td>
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
    color:white; 
    padding:6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
}

.btn-view-details { 
    background-color: #17a2b8; 
    color:white; 
    padding:4px 10px; 
    border-radius:4px; 
    border:none; 
    text-decoration:none; 
}

.btn-edit {
    background-color: #007bff;
    color: white;
    padding: 4px 10px;
    border-radius: 4px;
    text-decoration: none;
    border: none;
}

.btn-delete {
    background-color: #dc3545;
    color: white;
    padding: 4px 10px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
}

.table { 
    width:100%; 
    border-collapse: collapse; 
    margin-bottom:20px; 
}

.table th, .table td { 
    padding:10px; 
    border-bottom:1px solid #ddd; 
    text-align:left; 
}

.badge { 
    padding:4px 8px; 
    border-radius:4px; 
    color:white; 
    font-weight:bold; 
}

.badge-success { background:#28a745; }
.badge-warning { background:#ffc107; }

.action-group {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 6px;
}
</style>
@endsection
