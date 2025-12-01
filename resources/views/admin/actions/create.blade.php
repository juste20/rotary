@extends('layouts.admin')

@section('title','Créer une action')
@section('page-title','Créer une action')

@section('content')

<div class="card">

    <form action="{{ route('admin.actions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- Titre -->
        <div class="form-group">
            <label>Titre</label>
            <input type="text" name="title" value="{{ old('title') }}" class="form-control">
        </div>

        <!-- Description -->
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="5" class="form-control">{{ old('description') }}</textarea>
        </div>

        <!-- Axe stratégique -->
        <div class="form-group">
            <label>Axe stratégique</label>
            <select name="axis_id" class="form-control">
                <option value="">-- Choisir un axe --</option>
                @foreach($axes as $axis)
                    <option value="{{ $axis->id }}">{{ $axis->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Partenaires -->
        <div class="form-group">
            <label>Partenaires</label>
            <select name="partners[]" multiple class="form-control">
                @foreach($partners as $partner)
                    <option value="{{ $partner->id }}">{{ $partner->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Images -->
        <div class="form-group">
            <label>Images de l'action</label>
            <input type="file" name="images[]" multiple class="form-control">
        </div>

        <button type="submit" class="btn btn-add">Créer l’action</button>
    </form>

</div>

<style>
.form-group { margin-bottom: 15px; }
.form-group label { font-weight: 600; margin-bottom: 5px; display:block; }
.form-control { width:100%; padding:8px; border:1px solid #ccc; border-radius:4px; }
.btn-add { background:#28a745; color:#fff; padding:8px 15px; border-radius:4px; text-decoration:none; border:none; }
.card { background:white; padding:25px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
</style>

@endsection
