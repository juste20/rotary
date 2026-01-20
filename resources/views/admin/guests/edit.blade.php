@extends('layouts.admin')

@section('page-title', 'Modifier l\'invité')

@section('content')
<div class="card">

    <h2 style="margin-bottom:20px;">Modifier l'invité</h2>

    <form action="{{ route('guests.update', $guest) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Sélection de l'événement -->
        <div class="form-group">
            <label for="event_id">Événement :</label>
            <select name="event_id" id="event_id" class="form-input" required>
                @foreach($events as $event)
                    <option value="{{ $event->id }}" {{ $guest->event_id == $event->id ? 'selected' : '' }}>
                        {{ $event->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Nom -->
        <div class="form-group">
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" class="form-input" value="{{ $guest->nom }}" required>
        </div>

        <!-- Prénom -->
        <div class="form-group">
            <label for="prenom">Prénom :</label>
            <input type="text" name="prenom" id="prenom" class="form-input" value="{{ $guest->prenom }}" required>
        </div>

        <!-- Téléphone -->
        <div class="form-group">
            <label for="telephone">Téléphone :</label>
            <input type="text" name="telephone" id="telephone" class="form-input" value="{{ $guest->telephone }}">
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email :</label>
            <input type="email" name="email" id="email" class="form-input" value="{{ $guest->email }}">
        </div>

        <button type="submit" class="btn btn-submit">Mettre à jour</button>
        <a href="{{ route('guests.index') }}" class="btn btn-cancel">Annuler</a>
    </form>
</div>

<!-- Styles identiques au create -->
<style>
.form-group {
    margin-bottom:15px;
    display:flex;
    flex-direction:column;
}
.form-input {
    padding:8px;
    border-radius:4px;
    border:1px solid #ccc;
    width:100%;
    box-sizing:border-box;
}
.btn-submit {
    background-color:#28a745;
    color:white;
    padding:8px 16px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    margin-right:5px;
}
.btn-cancel {
    background-color:#6c757d;
    color:white;
    padding:8px 16px;
    border-radius:4px;
    text-decoration:none;
}
</style>
@endsection
