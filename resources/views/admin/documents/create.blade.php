@extends('layouts.admin')

@section('title', 'Ajouter un document - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Ajouter un document</h1>

    <!-- Affichage des messages d'erreur -->
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.documents.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700 mb-1">Titre</label>
            <input
                type="text"
                name="title"
                value="{{ old('title') }}"
                class="w-full border rounded px-3 py-2"
                placeholder="Ex : Compte rendu de la réunion du 15 mars 2025"
                required
            >
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Type de document</label>
            <select name="document_type" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled {{ old('document_type') ? '' : 'selected' }}>-- Choisir le type de document --</option>
                <option value="Compte rendu de réunion" {{ old('document_type') == 'Compte rendu de réunion' ? 'selected' : '' }}>Compte rendu de réunion</option>
                <option value="Compte rendu d'Action" {{ old('document_type') == 'Compte rendu d\'Action' ? 'selected' : '' }}>Compte rendu d'Action</option>
                <option value="Compte rendu d'assemblée de club" {{ old('document_type') == 'Compte rendu d\'assemblée de club' ? 'selected' : '' }}>Compte rendu d'assemblée de club</option>
                <option value="Plan d'action" {{ old('document_type') == 'Plan d\'action' ? 'selected' : '' }}>Plan d'action</option>
                <option value="PLC" {{ old('document_type') == 'PLC' ? 'selected' : '' }}>PLC</option>
                <option value="Annuaire" {{ old('document_type') == 'Annuaire' ? 'selected' : '' }}>Annuaire</option>
            </select>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Fichier</label>
            <input
                type="file"
                name="file"
                class="w-full border rounded px-3 py-2"
                accept=".pdf,.doc,.docx,.xls,.xlsx,.txt"
                required
            >
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Ajouter
        </button>
    </form>
</div>
@endsection
