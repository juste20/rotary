@extends('layouts.admin')

@section('title', 'Ajouter un utilisateur - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Ajouter un utilisateur</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white p-6 shadow rounded">
        @csrf

        <!-- Nom -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Nom</label>
            <input
                type="text"
                name="last_name"
                value="{{ old('last_name') }}"
                class="w-full border rounded px-3 py-2"
                placeholder="Entrez le nom"
                required
            >
        </div>

        <!-- Prénom -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Prénom</label>
            <input
                type="text"
                name="first_name"
                value="{{ old('first_name') }}"
                class="w-full border rounded px-3 py-2"
                placeholder="Entrez le prénom"
                required
            >
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Email</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full border rounded px-3 py-2"
                placeholder="Entrez l'email"
                required
            >
        </div>

        <!-- Téléphone -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Téléphone</label>
            <input
                type="text"
                name="phone"
                value="{{ old('phone') }}"
                class="w-full border rounded px-3 py-2"
                placeholder="Entrez le numéro de téléphone"
            >
        </div>

        <!-- Postes occupés -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Postes occupés</label>
            <select name="roles[]" class="w-full border rounded px-3 py-2" multiple>
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ in_array($role->id, old('roles', [])) ? 'selected' : '' }}>
                        {{ $role->name }}
                    </option>
                @endforeach
            </select>
            <small class="text-gray-500">Vous pouvez sélectionner plusieurs postes en maintenant la touche Ctrl (ou Cmd) enfoncée.</small>
        </div>

        <!-- Statut -->
        <div class="mb-6">
            <label class="block font-semibold mb-2">Statut</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="actif" {{ old('status') === 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="inactif" {{ old('status') === 'inactif' ? 'selected' : '' }}>Inactif</option>
            </select>
        </div>

        <!-- Bouton -->
        <button
            type="submit"
            class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700"
        >
            Enregistrer
        </button>
    </form>
</div>
@endsection
