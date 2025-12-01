@extends('layouts.admin')

@section('title', 'Ajouter un document - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Ajouter un document</h1>

    <form action="{{ route('admin.documents.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf

        <div>
            <label class="block text-gray-700 mb-1">Titre</label>
            <input type="text" name="title" class="w-full border rounded px-3 py-2" required>
        </div>

        <div>
            <label class="block text-gray-700 mb-1">Fichier</label>
            <input type="file" name="file" class="w-full border rounded px-3 py-2" required>
        </div>

        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Ajouter</button>
    </form>
</div>
@endsection
