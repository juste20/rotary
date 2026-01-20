@extends('layouts.admin')

@section('title', 'Ajouter un paiement - Rotary Club')
@section('page-title', 'Ajouter un paiement')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Ajouter un paiement</h1>

    {{-- Affichage général des erreurs --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <strong>Oups !</strong> Il y a des erreurs dans votre formulaire :
            <ul class="mt-2 list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.payments.store') }}" method="POST">
        @csrf

        {{-- Utilisateur --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Membre</label>
            <select name="user_id" class="w-full border rounded px-3 py-2">
                <option value="" disabled selected>-- Sélectionnez un Membre --</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }} ({{ $user->email }})
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Montant --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Montant (FCFA)</label>
            <input
                type="number"
                step="0.01"
                name="amount"
                value="{{ old('amount', 42000) }}"
                placeholder="Ex: 42000"
                class="w-full border rounded px-3 py-2">
            @error('amount')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Date du paiement --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Date du paiement</label>
            <input
                type="date"
                name="payment_date"
                value="{{ old('payment_date', now()->format('Y-m-d')) }}"
                class="w-full border rounded px-3 py-2">
            @error('payment_date')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Moyen de paiement --}}
        <div class="mb-4">
            <label class="block text-gray-700 font-semibold">Moyen de paiement</label>
            <select name="payment_method" class="w-full border rounded px-3 py-2">
                <option value="" disabled selected>-- Sélectionnez le moyen de paiement --</option>
                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Espèces</option>
                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Carte bancaire</option>
                <option value="mobile" {{ old('payment_method') == 'mobile' ? 'selected' : '' }}>Mobile money</option>
            </select>
            @error('payment_method')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Statut --}}
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold">Statut du paiement</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="" disabled selected>-- Sélectionnez le statut --</option>
                <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                <option value="completed" {{ old('status') == 'completed' ? 'selected' : '' }}>Terminé</option>
                <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>Échoué</option>
            </select>
            @error('status')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Bouton --}}
        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
            Ajouter le paiement
        </button>
    </form>
</div>
@endsection
