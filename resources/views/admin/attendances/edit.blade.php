@extends('layouts.admin')

@section('title', 'Modifier présence - Rotary Club')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Modifier présence</h1>

    <form action="{{ route('admin.attendances.update', $attendance->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Événement -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Événement</label>
            <select name="event_id" class="w-full border rounded px-3 py-2">
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ $attendance->event_id == $event->id ? 'selected' : '' }}>
                        {{ $event->title }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Utilisateur -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Utilisateur</label>
            <select name="user_id" class="w-full border rounded px-3 py-2">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $attendance->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Statut -->
        <div class="mb-4">
            <label class="block text-gray-700 font-medium mb-1">Statut</label>
            <select name="status" class="w-full border rounded px-3 py-2">
                <option value="present" {{ $attendance->status == 'present' ? 'selected' : '' }}>Présent</option>
                <option value="absent" {{ $attendance->status == 'absent' ? 'selected' : '' }}>Absent</option>
            </select>
        </div>

        <!-- Bouton -->
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Mettre à jour
        </button>
    </form>
</div>
@endsection
