@extends('layouts.admin')

@section('title','Modifier Action')
@section('page-title','Modifier Action')

@section('content')
<div class="card">

    {{-- Affichage des erreurs de validation --}}
    @if($errors->any())
        <div class="alert alert-danger" style="margin-bottom:15px;">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.actions.update', $action) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="title" value="{{ old('title', $action->title) }}" class="form-control" placeholder="Titre de l'action" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" placeholder="Description de l'action">{{ old('description', $action->description) }}</textarea>
        </div>

        <div class="form-group">
            <label>Objectifs</label>
            <textarea name="objectives" class="form-control" placeholder="Objectifs de l'action">{{ old('objectives', $action->objectives) }}</textarea>
        </div>

        <div class="form-group">
            <label>Axe stratégique</label>
            <input type="text" name="axis" value="{{ old('axis', $action->axis) }}" class="form-control" placeholder="Ex : Développement local">
        </div>

        <div class="form-group">
            <label>Lieu</label>
            <input type="text" name="location" value="{{ old('location', $action->location) }}" class="form-control" placeholder="Lieu de l'action">
        </div>

        <div class="form-group">
            <label>Date début</label>
            <input type="date" name="start_date" value="{{ old('start_date', $action->start_date?->format('Y-m-d')) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Date fin</label>
            <input type="date" name="end_date" value="{{ old('end_date', $action->end_date?->format('Y-m-d')) }}" class="form-control">
        </div>

        <div class="form-group">
            <label>Statut</label>
            <select name="status" class="form-control" required>
                @foreach(['planifiée','en cours','terminée','prévue'] as $status)
                    <option value="{{ $status }}" {{ old('status', $action->status) == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Partenaires</label>
            <select name="partners[]" multiple class="form-control">
                @foreach ($partners as $partner)
                    <option value="{{ $partner->id }}"
                        {{ in_array($partner->id, old('partners', $action->partners ? $action->partners->pluck('id')->toArray() : [])) ? 'selected' : '' }}>
                        {{ $partner->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Ajouter des images</label>
            <input type="file" name="images[]" multiple class="form-control">
        </div>

        <button type="submit" class="btn btn-edit">Mettre à jour</button>
        <a href="{{ route('admin.actions.index') }}" class="btn btn-cancel" style="margin-left:10px;">Retour aux actions</a>
    </form>

</div>

<style>
.card{
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

.form-group{
    margin-bottom:15px;
}

.btn-edit{
    background:#007bff;
    color:white;
    padding:6px 14px;
    border:none;
    border-radius:4px;
    cursor:pointer;
}

.btn-cancel{
    background:#6c757d;
    color:white;
    padding:6px 14px;
    border:none;
    border-radius:4px;
    cursor:pointer;
    text-decoration:none;
}
.alert-danger{
    background-color:#f8d7da;
    border-color:#f5c6cb;
    color:#721c24;
    padding:10px;
    border-radius:4px;
}
</style>
@endsection
