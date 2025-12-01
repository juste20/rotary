@extends('layouts.admin')

@section('title','Modifier Partenaire')

@section('page-title','Modifier Partenaire')

@section('content')
<div class="card" style="max-width:600px; margin:auto;">

    <form action="{{ route('admin.partners.update', $partner) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Nom *</label>
            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $partner->name) }}">
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="logo">Logo</label>
            @if($partner->logo)
                <div style="margin-bottom:5px;">
                    <img src="{{ asset('storage/'.$partner->logo) }}" width="80" alt="{{ $partner->name }}">
                </div>
            @endif
            <input type="file" name="logo" id="logo" class="form-control">
            @error('logo') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="website">Site web</label>
            <input type="url" name="website" id="website" class="form-control" value="{{ old('website', $partner->website) }}">
            @error('website') <div class="text-danger">{{ $message }}</div> @enderror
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
