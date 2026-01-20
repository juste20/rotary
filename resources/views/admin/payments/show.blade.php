@extends('layouts.admin')

@section('title', 'Mandats de '.$user->name)
@section('page-title', 'Détails Mandats - '.$user->name)

@section('content')
<div class="card">
    <h2 class="mb-4 font-bold text-xl">Mandats de {{ $user->name }}</h2>

    <table class="table">
        <thead>
            <tr>
                <th>Mandat</th>
                <th>Total</th>
                <th>Payés</th>
                <th>Impayés</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mandatesWithMonths as $item)
                @php
                    $mandat = $item['mandate'];
                    $total = $item['total'];
                    $paid = $item['paid'];
                    $remaining = $item['remaining'];
                    $status = $item['status'];
                @endphp
                <tr>
                    <td>{{ $mandat->start_date->format('d/m/Y') }} - {{ $mandat->end_date->format('d/m/Y') }}</td>
                    <td>{{ number_format($total,0,',',' ') }} FCFA</td>
                    <td>{{ number_format($paid,0,',',' ') }} FCFA</td>
                    <td>{{ number_format($remaining,0,',',' ') }} FCFA</td>
                    <td>
                        <span class="badge {{ $remaining <= 0 ? 'badge-success' : 'badge-warning' }}">
                            {{ $status }}
                        </span>
                    </td>
                    <td>
                        <!-- Bouton Historique -->
                        <a href="{{ route('admin.mandates.show', $mandat->id) }}" class="btn btn-edit">
                            Historique
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; color:#888;">Aucun mandat enregistré.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.card { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
.table { width:100%; border-collapse: collapse; margin-bottom:20px; }
.table th, .table td { padding:10px; border-bottom:1px solid #ddd; text-align:left; vertical-align:top; }
.badge { padding:4px 8px; border-radius:4px; color:white; font-weight:bold; }
.badge-success { background:#28a745; }
.badge-warning { background:#ffc107; }
.btn-edit { background-color: #007bff; color:white; padding:4px 8px; border-radius:4px; text-decoration:none; font-size:12px; }
</style>
@endsection
