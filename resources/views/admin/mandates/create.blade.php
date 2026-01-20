@extends('layouts.admin')

@section('title','Ajouter un Mandat')
@section('page-title','Créer un Mandat')

@section('content')
<div class="card">
    <form action="{{ route('admin.mandates.store') }}" method="POST" class="bg-white p-6 shadow rounded">
        @csrf

        {{-- Affichage des erreurs --}}
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <strong>Oups !</strong> Il y a des erreurs dans le formulaire :
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Membre -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Membre</label>
            <select name="user_id" class="w-full border rounded px-3 py-2 @error('user_id') border-red-500 @enderror" required>
                <option value="">Sélectionnez un membre</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Date de début -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Date de début</label>
            <input type="date" name="start_date" class="w-full border rounded px-3 py-2 @error('start_date') border-red-500 @enderror" value="{{ old('start_date') }}" required>
        </div>

        <!-- Montant total -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Montant total à payer (FCFA)</label>
            <input type="number" name="amount_due" class="w-full border rounded px-3 py-2 @error('amount_due') border-red-500 @enderror" value="{{ old('amount_due', 24000) }}" required>
        </div>

        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Créer le mandat</button>
    </form>
</div>

<style>
.card { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
</style>
@endsection
