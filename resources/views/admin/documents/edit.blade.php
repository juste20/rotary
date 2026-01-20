@extends('layouts.admin')

@section('title', 'Modifier document - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Modifier document</h1>

    <form action="{{ route('admin.documents.update', $document->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4">
        @csrf
        @method('PUT')

        <!-- Titre -->
        <div>
            <label class="block text-gray-700 mb-1">Titre</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $document->title) }}"
                placeholder="Ex : Compte rendu de la réunion du 15 mars 2025"
                class="w-full border rounded px-3 py-2"
                required
            >
        </div>

        <!-- Type de document -->
        <div>
            <label class="block text-gray-700 mb-1">Type de document</label>
            <select name="document_type" class="w-full border rounded px-3 py-2" required>
                <option value="" disabled>-- Choisir le type de document --</option>

                @php
                    $types = [
                        "Compte rendu de réunion",
                        "Compte rendu d'Action",
                        "Compte rendu d'assemblée de club",
                        "Plan d'action",
                        "PLC",
                        "Annuaire"
                    ];
                @endphp

                @foreach($types as $type)
                    <option value="{{ $type }}"
                        {{ old('document_type', $document->document_type) === $type ? 'selected' : '' }}>
                        {{ $type }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Fichier -->
        <div>
            <label class="block text-gray-700 mb-1">Fichier</label>
            <input
                type="file"
                name="file"
                class="w-full border rounded px-3 py-2"
                accept=".pdf,.doc,.docx,.xls,.xlsx"
            >

            @if($document->file_path)
                <a href="{{ asset('storage/'.$document->file_path) }}"
                   class="text-blue-600 mt-2 block"
                   target="_blank">
                    Voir le fichier actuel
                </a>
            @endif
        </div>

        <button type="submit"
                class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Mettre à jour
        </button>
    </form>
</div>
@endsection
