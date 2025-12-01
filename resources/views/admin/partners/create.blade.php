@extends('layouts.admin')

@section('title','Ajouter Partenaire')

@section('page-title','Ajouter Partenaire')

@section('content')
<div class="card" style="max-width:600px; margin:auto;">

    <form action="{{ route('admin.partners.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="name">Nom *</label>
            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name') }}">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="logo">Logo</label>
            <input type="file" name="logo" id="logo" class="form-control">
            @error('logo') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="website">Site web</label>
            <input type="url" name="website" id="website" class="form-control" value="{{ old('website') }}">
            @error('website') <div class="text-danger">{{ $message }}</div> @enderror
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
