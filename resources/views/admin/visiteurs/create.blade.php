@extends('layouts.admin')

@section('page-title', 'Ajouter un visiteur')

@section('content')
<div class="card small">

    <h2>Ajouter un visiteur</h2>

    <form action="{{ route('admin.visiteurs.store', $protocole) }}" method="POST">
        @csrf

        @foreach(['nom','prenom','type_club','club','poste','telephone','email'] as $field)
        <div class="form-group">
            <label>{{ ucfirst(str_replace('_',' ',$field)) }}</label>
            <input 
                type="text" 
                name="{{ $field }}" 
                class="form-input" 
                placeholder="Entrez {{ str_replace('_',' ',$field) }}"
            >
        </div>
        @endforeach

        <button class="btn btn-add">Enregistrer</button>
        <a href="{{ route('admin.protocoles.show', $protocole) }}" class="btn btn-view">Annuler</a>
    </form>

</div>
@endsection

<style>
.card.small{max-width:600px;margin:auto;background:#fff;padding:25px;border-radius:10px}
.form-group{margin-bottom:12px}
.form-input{width:100%;padding:8px;border-radius:5px;border:1px solid #ccc}
</style>
