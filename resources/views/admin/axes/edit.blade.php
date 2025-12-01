@extends('layouts.admin')

@section('title','Modifier Axe Stratégique')

@section('page-title','Modifier Axe Stratégique')

@section('content')
<div class="card" style="max-width:600px; margin:auto;">

    <form action="{{ route('admin.axes.update', $axe) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Titre *</label>
            <input type="text" name="title" id="title" class="form-control" required value="{{ old('title', $axe->title) }}">
            @error('title') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control">{{ old('description', $axe->description) }}</textarea>
            @error('description') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div style="margin-top:15px; display:flex; justify-content:flex-end;">
            <button type="submit" class="btn btn-edit">Modifier</button>
        </div>
    </form>

</div>

<style>
.form-control { width:100%; padding:8px; margin-top:5px; margin-bottom:10px; border-radius:4px; border:1px solid #ccc; }
.btn-edit { background-color: #007bff; color: white; padding:7px 15px; border-radius:4px; border:none; cursor:pointer; }
.text-danger { color:red; font-size:0.9em; }
</style>
@endsection
