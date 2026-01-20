@extends('layouts.admin')

@section('page-title', 'Modifier le visiteur')

@section('content')
<div class="card">

    <h2 style="margin-bottom:20px;">Modifier le visiteur</h2>

    <form action="{{ route('admin.visiteurs.update', $visiteur) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="protocole_id">Réunion :</label>
            <select name="protocole_id" class="form-input" required>
                @foreach($protocoles as $protocole)
                    <option value="{{ $protocole->id }}" {{ $visiteur->protocole_id == $protocole->id ? 'selected' : '' }}>
                        {{ $protocole->type }} - {{ $protocole->date }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Nom :</label>
            <input type="text" name="nom" class="form-input" value="{{ $visiteur->nom }}" required>
        </div>

        <div class="form-group">
            <label>Prénom :</label>
            <input type="text" name="prenom" class="form-input" value="{{ $visiteur->prenom }}" required>
        </div>

        <div class="form-group">
            <label>Club :</label>
            <input type="text" name="club" class="form-input" value="{{ $visiteur->club }}">
        </div>

        <div class="form-group">
            <label>Poste :</label>
            <input type="text" name="poste" class="form-input" value="{{ $visiteur->poste }}">
        </div>

        <div class="form-group">
            <label>Téléphone :</label>
            <input type="tel" name="telephone" class="form-input" value="{{ $visiteur->telephone }}">
        </div>

        <div class="form-group">
            <label>Email :</label>
            <input type="email" name="email" class="form-input" value="{{ $visiteur->email }}">
        </div>

        <button type="submit" class="btn btn-submit">Mettre à jour</button>
        <a href="{{ route('admin.visiteurs.index') }}" class="btn btn-cancel">Annuler</a>
    </form>
</div>
@endsection
