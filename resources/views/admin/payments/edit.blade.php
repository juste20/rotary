@extends('layouts.admin')

@section('title', 'Modifier paiement - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Modifier paiement</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 mb-6 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.payments.update', $payment->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Utilisateur --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Utilisateur</label>
            <select name="user_id" class="w-full border rounded px-3 py-2">
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ old('user_id', $payment->user_id) == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Montant --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Montant</label>
            <input type="number"
                   step="0.01"
                   name="amount"
                   value="{{ old('amount', $payment->amount) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Méthode de paiement --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Méthode de paiement</label>
            <select name="payment_method" class="w-full border rounded px-3 py-2">
                <option value="cash" {{ old('payment_method', $payment->payment_method) == 'cash' ? 'selected' : '' }}>
                    Espèces
                </option>
                <option value="card" {{ old('payment_method', $payment->payment_method) == 'card' ? 'selected' : '' }}>
                    Carte
                </option>
                <option value="mobile" {{ old('payment_method', $payment->payment_method) == 'mobile' ? 'selected' : '' }}>
                    Mobile
                </option>
            </select>
        </div>

        {{-- Statut --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Statut</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>
                    En attente
                </option>
                <option value="completed" {{ old('status', $payment->status) == 'completed' ? 'selected' : '' }}>
                    Payé
                </option>
                <option value="failed" {{ old('status', $payment->status) == 'failed' ? 'selected' : '' }}>
                    Échoué
                </option>
            </select>
        </div>

        {{-- Date de paiement --}}
        <div class="mb-6">
            <label class="block text-gray-700 mb-1">Date de paiement</label>
            <input type="date"
                   name="payment_date"
                   value="{{ old('payment_date', $payment->created_at->format('Y-m-d')) }}"
                   class="w-full border rounded px-3 py-2">
        </div>

        {{-- Boutons --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Mettre à jour
            </button>

            <a href="{{ route('admin.payments.index') }}"
               class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
