@extends('layouts.admin')

@section('title','Ajouter Axe Stratégique')

@section('page-title','Ajouter Axe Stratégique')

@section('content')
<div class="card" style="max-width:600px; margin:auto;">

    <form action="{{ route('admin.axes.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" name="title" id="title" class="form-control" required value="{{ old('title') }}">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control">{{ old('description') }}</textarea>
            @error('description') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div style="margin-top:15px; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn btn-add">Ajouter</button>
        </div>
    </form>

</div>

<style>
.form-control { width:100%; padding:8px; margin-top:5px; margin-bottom:10px; border-radius:4px; border:1px solid #ccc; }
.btn-add { background-color: #28a745; color: white; padding:7px 15px; border-radius:4px; border:none; cursor:pointer; }
.text-danger { color:red; font-size:0.9em; }
</style>
@endsection
