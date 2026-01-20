@extends('layouts.admin')

@section('title','Ajouter un événement')

@section('content')
<div class="container mx-auto px-6 py-6">
    <h1 class="text-2xl font-bold mb-6">Ajouter un événement</h1>

    <form action="{{ route('admin.events.store') }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="space-y-4 bg-white p-6 rounded shadow">
        @csrf

        {{-- =================== --}}
        {{-- AFFICHAGE DES ERREURS --}}
        {{-- =================== --}}
        @if ($errors->any())
            <div class="p-4 mb-4 bg-red-100 border border-red-400 text-red-700 rounded">
                <strong>Une ou plusieurs erreurs sont survenues :</strong>
                <ul class="list-disc list-inside mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- =================== -->
        <!-- PARTIE ÉVÉNEMENT -->
        <!-- =================== -->

        <h2 class="text-xl font-semibold mb-2">Informations sur l'événement</h2>

        <div>
            <label class="block font-semibold">Titre de l'événement</label>
            <select name="title" class="w-full border rounded px-3 py-2" required>
                <option value="">-- Sélectionner un titre --</option>
                @foreach([
                    'Réunion Statutaire',
                    'Assemblée de Club',
                    'Action',
                    'Camaraderie',
                    'Rotary Conférence annuelle',
                    'Journée Santé Communautaire',
                    'Soirée Gala de Bienfaisance',
                    'Autre'
                ] as $title)
                    <option value="{{ $title }}" {{ old('title') == $title ? 'selected' : '' }}>
                        {{ $title }}
                    </option>
                @endforeach
            </select>
            @error('title')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-semibold">Date et heure de début</label>
            <input type="datetime-local" 
                   name="start_date" 
                   class="w-full border rounded px-3 py-2" 
                   value="{{ old('start_date') }}" 
                   required>
            @error('start_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-semibold">Date et heure de fin</label>
            <input type="datetime-local" 
                   name="end_date" 
                   class="w-full border rounded px-3 py-2" 
                   value="{{ old('end_date') }}">
            @error('end_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-semibold">Lieu</label>
            <input type="text" 
                   name="location" 
                   class="w-full border rounded px-3 py-2" 
                   placeholder="Ex: Salle de conférence" 
                   value="{{ old('location') }}">
            @error('location')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-semibold">Description</label>
            <textarea name="description" 
                      class="w-full border rounded px-3 py-2" 
                      rows="4" 
                      placeholder="Décrivez l'événement...">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block font-semibold">Pièce jointe (optionnelle)</label>
            <input type="file" 
                   name="attachment" 
                   class="w-full border rounded px-3 py-2"
                   accept=".pdf,.jpg,.jpeg,.png">
            <p class="text-sm text-gray-500 mt-1">
                Formats autorisés : PDF, JPG, PNG, JPEG
            </p>
            @error('attachment')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- =================== -->
        <!-- BOUTONS -->
        <!-- =================== -->
        <div class="flex items-center gap-4 mt-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Enregistrer
            </button>

            <a href="{{ route('admin.events.index') }}" class="text-gray-600">
                ← Retour
            </a>
        </div>

    </form>
</div>
@endsection
