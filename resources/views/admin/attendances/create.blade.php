@extends('layouts.admin')

@section('page-title', 'Ajouter un membre')

@section('content')
<div class="card small">

    <h2>Ajouter un membre</h2>

    <form action="{{ route('admin.attendances.store', $protocole) }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Membre</label>
            <select name="user_id" class="form-input" required>
                @foreach($users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Statut</label>
            <select name="status" class="form-input">
                <option value="present">Présent</option>
                <option value="excused">Excusé</option>
                <option value="absent">Absent</option>
            </select>
        </div>

        <button class="btn btn-add">Ajouter</button>
        <a href="{{ route('admin.protocoles.show', $protocole) }}" class="btn btn-view">Annuler</a>
    </form>

</div>
@endsection

<style>
.card.small{max-width:500px;margin:auto;background:#fff;padding:25px;border-radius:10px}
.form-group{margin-bottom:15px}
.form-input{width:100%;padding:8px;border-radius:5px;border:1px solid #ccc}
.btn{display:inline-block;margin-right:5px}
</style>
