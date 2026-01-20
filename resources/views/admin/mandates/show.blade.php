@extends('layouts.admin')

@section('title','Historique du Mandat')
@section('page-title','Mandat de : ' . $mandate->user->name)

@section('content')
<div class="card">

    <h2 class="mb-4 font-bold text-xl">
        Mandat du {{ $mandate->start_date->format('d/m/Y') }} au {{ $mandate->end_date->format('d/m/Y') }}
    </h2>

    <table class="table mb-6">
        <thead>
            <tr>
                <th>Mois</th>
                <th>Statut du paiement</th>
            </tr>
        </thead>
        <tbody>
            @php
                $months = [
                    'mars', 'avril', 'mai', 'juin', 'juillet', 'août',
                    'septembre', 'octobre', 'novembre', 'décembre', 'janvier', 'février'
                ];
            @endphp

            @foreach($months as $index => $month)
                @php
                    $monthNumber = ($index + 3) % 12 + 1;
                    $year = $monthNumber >= 3 ? $mandate->start_date->year : $mandate->end_date->year;
                    $payment = $mandate->payments
                        ->where('month', $monthNumber)
                        ->where('year', $year)
                        ->first();
                @endphp
                <tr>
                    <td>{{ ucfirst($month) }}</td>
                    <td>
                        @if($payment)
                            <span class="text-green-600 font-semibold">Payé</span>
                        @else
                            <span class="text-red-600 font-semibold">Non payé</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @php
        $totalPaid = $mandate->payments->sum('amount');
        $remaining = $mandate->amount_due - $totalPaid;
    @endphp

    <div class="mb-6">
        <strong>Total payé :</strong> {{ number_format($totalPaid,0,',',' ') }} FCFA <br>
        <strong>Montant restant :</strong> {{ number_format($remaining,0,',',' ') }} FCFA
    </div>

</div>

<style>
.card { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
.table { width:100%; border-collapse: collapse; margin-bottom:20px; }
.table th, .table td { padding:10px; border-bottom:1px solid #ddd; }
</style>
@endsection
