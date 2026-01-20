@extends('layouts.admin')

@section('title','Modifier un événement')

@section('content')
<div class="container mx-auto px-6 py-6">
    <h1 class="text-2xl font-bold mb-6">Modifier l'événement</h1>

    <form action="{{ route('admin.events.update', $event->id) }}" 
          method="POST" 
          enctype="multipart/form-data"
          class="space-y-4 bg-white p-6 rounded shadow">
        @csrf
        @method('PUT')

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
                ] as $titleOption)
                    <option value="{{ $titleOption }}" 
                        {{ $event->title == $titleOption ? 'selected' : '' }}>
                        {{ $titleOption }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block font-semibold">Date et heure de début</label>
            <input type="datetime-local" 
                   name="start_date" 
                   class="w-full border rounded px-3 py-2" 
                   value="{{ \Carbon\Carbon::parse($event->start_date)->format('Y-m-d\TH:i') }}" 
                   required>
        </div>

        <div>
            <label class="block font-semibold">Date et heure de fin (optionnelle)</label>
            <input type="datetime-local" 
                   name="end_date" 
                   class="w-full border rounded px-3 py-2" 
                   value="{{ $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('Y-m-d\TH:i') : '' }}">
        </div>

        <div>
            <label class="block font-semibold">Lieu</label>
            <input type="text" 
                   name="location" 
                   class="w-full border rounded px-3 py-2" 
                   placeholder="Ex: Salle de conférence" 
                   value="{{ $event->location }}">
        </div>

        <div>
            <label class="block font-semibold">Description</label>
            <textarea name="description" 
                      class="w-full border rounded px-3 py-2" 
                      rows="4" 
                      placeholder="Décrivez l'événement...">{{ $event->description }}</textarea>
        </div>

        <div>
            <label class="block font-semibold">Pièce jointe (optionnelle)</label>
            @if($event->attachment)
                <p class="mb-2 text-sm">
                    Fichier actuel :
                    <a href="{{ asset('storage/'.$event->attachment) }}" target="_blank" class="text-blue-600 underline">
                        Voir le fichier
                    </a>
                </p>
            @endif
            <input type="file" 
                   name="attachment" 
                   class="w-full border rounded px-3 py-2"
                   accept=".pdf,.jpg,.jpeg,.png">
            <p class="text-sm text-gray-500 mt-1">
                Laisser vide pour conserver le fichier actuel
            </p>
        </div>

        <!-- =================== -->
        <!-- BOUTONS -->
        <!-- =================== -->
        <div class="flex items-center gap-4 mt-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Mettre à jour
            </button>

            <a href="{{ route('admin.events.index') }}" class="text-gray-600">
                ← Retour
            </a>
        </div>

    </form>
</div>
@endsection
