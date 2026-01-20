@extends('layouts.admin')

@section('title','Modifier Mandat')
@section('page-title','Éditer un Mandat')

@section('content')
<div class="card">

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.mandates.update', $mandate->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Membre --}}
        <div class="mb-4">
            <label class="block font-semibold mb-2">Membre</label>
            <select name="user_id" class="w-full border rounded px-3 py-2" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}"
                        {{ $mandate->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Année (info uniquement) --}}
        <div class="mb-4">
            <label class="block font-semibold mb-2">Année du mandat</label>
            <input type="text"
                   class="w-full border rounded px-3 py-2 bg-gray-100"
                   value="{{ $mandate->start_date->year }}"
                   disabled>
        </div>

        {{-- Montant annuel verrouillé --}}
        <div class="mb-6">
            <label class="block font-semibold mb-2">Montant annuel (FCFA)</label>
            <input type="number"
                   class="w-full border rounded px-3 py-2 bg-gray-100"
                   value="{{ config('rotary.annual_dues', 24000) }}"
                   disabled>
        </div>

        {{-- Boutons --}}
        <div class="flex gap-3">
            <button type="submit"
                    class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Mettre à jour
            </button>

            <a href="{{ route('admin.payments.index') }}"
               class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                Annuler
            </a>
        </div>
    </form>
</div>

<style>
.card {
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}
</style>
@endsection
