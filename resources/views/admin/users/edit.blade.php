@extends('layouts.admin')

@section('title', 'Modifier utilisateur - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Modifier utilisateur</h1>

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" class="bg-white p-6 shadow rounded">
        @csrf
        @method('PUT')

        <!-- Nom -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Nom</label>
            <input type="text" name="last_name" value="{{ old('last_name', $user->last_name) }}" class="w-full border rounded px-3 py-2" placeholder="Entrez le nom">
        </div>

        <!-- Prénom -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Prénom</label>
            <input type="text" name="first_name" value="{{ old('first_name', $user->first_name) }}" class="w-full border rounded px-3 py-2" placeholder="Entrez le prénom">
        </div>

        <!-- Email -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full border rounded px-3 py-2" placeholder="Entrez l'email">
        </div>

        <!-- Téléphone -->
        <div class="mb-4">
            <label class="block font-semibold mb-2">Téléphone</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full border rounded px-3 py-2" placeholder="Entrez le numéro de téléphone">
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
        <div class="mb-4">
            <label class="block font-semibold mb-2">Statut</label>
            <select name="status" class="w-full border rounded px-3 py-2" id="status-select">
                <option value="actif" {{ old('status', $user->status) === 'actif' ? 'selected' : '' }}>Actif</option>
                <option value="inactif" {{ old('status', $user->status) === 'inactif' ? 'selected' : '' }}>Inactif</option>
            </select>
            <span id="status-color" class="mt-1 block font-semibold {{ $user->status === 'actif' ? 'text-green-600' : 'text-red-600' }}">
                {{ $user->status === 'actif' ? 'Actif' : 'Inactif' }}
            </span>
        </div>

        <!-- Bouton -->
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Mettre à jour</button>
    </form>
</div>

<!-- Script pour changer la couleur du statut automatiquement -->
<script>
    const statusSelect = document.getElementById('status-select');
    const statusColor = document.getElementById('status-color');

    statusSelect.addEventListener('change', function() {
        if(this.value === 'actif') {
            statusColor.textContent = 'Actif';
            statusColor.classList.remove('text-red-600');
            statusColor.classList.add('text-green-600');
        } else {
            statusColor.textContent = 'Inactif';
            statusColor.classList.remove('text-green-600');
            statusColor.classList.add('text-red-600');
        }
    });
</script>
@endsection
