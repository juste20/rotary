@extends('layouts.admin')

@section('title', 'Détail du document - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Détail du document</h1>

    <div class="bg-white border border-gray-300 rounded shadow p-6 space-y-3">
        <p><strong>ID :</strong> {{ $document->id }}</p>

        <p><strong>Titre :</strong>
            {{ $document->title ?? '—' }}
        </p>

        <p><strong>Type de document :</strong>
            {{ $document->document_type ?? '—' }}
        </p>

        <p>
            <strong>Fichier :</strong>
            @if($document->file_path)
                <a href="{{ asset('storage/' . $document->file_path) }}"
                   target="_blank"
                   class="text-blue-600 hover:underline">
                    {{ basename($document->file_path) }}
                </a>
            @else
                <span class="text-gray-500">Aucun fichier</span>
            @endif
        </p>

        <p><strong>Créé le :</strong>
            {{ $document->created_at?->format('d/m/Y H:i') ?? '—' }}
        </p>

        <p><strong>Modifié le :</strong>
            {{ $document->updated_at?->format('d/m/Y H:i') ?? '—' }}
        </p>
    </div>

    <div class="mt-6 flex space-x-4">
        <a href="{{ route('admin.documents.index') }}"
           class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
            Retour à la liste
        </a>

        <a href="{{ route('admin.documents.edit', $document->id) }}"
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Modifier
        </a>

        <form action="{{ route('admin.documents.destroy', $document->id) }}"
              method="POST"
              onsubmit="return confirm('Supprimer ce document ?')">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                Supprimer
            </button>
        </form>
    </div>
</div>
@endsection
