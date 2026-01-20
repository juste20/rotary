@extends('layouts.admin')

@section('page-title', 'Créer une réunion')

@section('content')
<div class="card small">

    <h2 class="title">Créer une réunion</h2>

    <form action="{{ route('admin.protocoles.store') }}" method="POST">
        @csrf

        <!-- Type -->
        <div class="form-group">
            <label>Type de réunion</label>
            <select name="type" class="form-input" required>
                <option value="">-- Choisir --</option>
                <option value="statutaire" {{ old('type') == 'statutaire' ? 'selected' : '' }}>Statutaire</option>
                <option value="assemblee" {{ old('type') == 'assemblee' ? 'selected' : '' }}>Assemblée</option>
            </select>
            @error('type')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Date -->
        <div class="form-group">
            <label>Date</label>
            <input type="date" name="date" class="form-input" value="{{ old('date') }}" required>
            @error('date')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Heure -->
        <div class="form-group">
            <label>Heure</label>
            <input type="time" name="planned_time" class="form-input" value="{{ old('planned_time') }}">
            @error('planned_time')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Lieu -->
        <div class="form-group">
            <label>Lieu</label>
            <input type="text" name="location" class="form-input" placeholder="Ex : Salle de conférence" value="{{ old('location') }}">
            @error('location')
                <span class="text-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Actions -->
        <div class="actions">
            <button class="btn btn-add">Enregistrer</button>
            <a href="{{ route('admin.protocoles.index') }}" class="btn btn-view">
                Annuler
            </a>
        </div>
    </form>

</div>
@endsection

<style>
/* CONTAINER */
.card.small{
    max-width:520px;
    margin:40px auto;
    background:#ffffff;
    padding:25px 30px;
    border-radius:12px;
    box-shadow:0 8px 20px rgba(0,0,0,0.08);
}

/* TITRE */
.title{
    margin-bottom:25px;
    font-size:22px;
    font-weight:600;
    color:#333;
    text-align:center;
}

/* FORM */
.form-group{
    margin-bottom:18px;
}

.form-group label{
    display:block;
    margin-bottom:6px;
    font-weight:500;
    color:#444;
}

.form-input{
    width:100%;
    padding:10px 12px;
    border-radius:6px;
    border:1px solid #d1d5db;
    font-size:14px;
    transition:border .2s, box-shadow .2s;
}

.form-input:focus{
    outline:none;
    border-color:#28a745;
    box-shadow:0 0 0 2px rgba(40,167,69,.15);
}

/* Erreurs */
.text-error{
    color:#dc3545;
    font-size:13px;
    margin-top:3px;
    display:block;
}

/* ACTIONS */
.actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:25px;
}

/* BOUTONS */
.btn{
    padding:9px 18px;
    border-radius:6px;
    font-size:14px;
    text-decoration:none;
    color:#fff;
    border:none;
    cursor:pointer;
}

.btn-add{
    background:#28a745;
}

.btn-add:hover{
    background:#218838;
}

.btn-view{
    background:#6c757d;
}

.btn-view:hover{
    background:#5a6268;
}
</style>
