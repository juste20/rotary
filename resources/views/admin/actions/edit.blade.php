@extends('layouts.admin')

@section('title', 'Modifier une action')
@section('page-title', 'Modifier une action')

@section('content')

    <div class="card">

        <form action="{{ route('admin.actions.update', $action->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- Titre -->
            <div class="form-group">
                <label>Titre</label>
                <input type="text" name="title" value="{{ old('title', $action->title) }}" class="form-control">
            </div>

            <!-- Description -->
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="5" class="form-control">{{ old('description', $action->description) }}</textarea>
            </div>

            <!-- Axe stratégique -->
            <div class="form-group">
                <label>Axe stratégique</label>
                <select name="axis_id" class="form-control">
                    <option value="">-- Choisir un axe --</option>
                    @foreach ($axes as $axis)
                        <option value="{{ $axis->id }}" {{ $action->axis_id == $axis->id ? 'selected' : '' }}>
                            {{ $axis->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Partenaires -->
            <div class="form-group">
                <label>Partenaires</label>
                <select name="partners[]" multiple class="form-control">
                    @foreach ($partners as $partner)
                        <option value="{{ $partner->id }}"
                            {{ $action->partners && $action->partners->contains($partner->id) ? 'selected' : '' }}>
                            {{ $partner->name }}
                        </option>
                    @endforeach
                </select>
            </div>


            <!-- Images -->
            <div class="form-group">
                <label>Ajouter des images</label>
                <input type="file" name="images[]" multiple class="form-control">
            </div>

            <!-- Prévisualisation des images existantes -->
            @if ($action->media && $action->media->count())
                <div class="form-group">
                    <label>Images existantes</label>
                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        @foreach ($action->media as $img)
                            <img src="{{ asset('storage/' . $img->path) }}" width="120"
                                alt="Image action {{ $action->title }}" style="border-radius:6px;">
                        @endforeach
                    </div>
                </div>
            @endif

            <button type="submit" class="btn-edit">Mettre à jour</button>
        </form>

    </div>

    <style>
        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            font-weight: 600;
            margin-bottom: 5px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .btn-edit {
            background: #007bff;
            color: white;
            padding: 8px 15px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
        }

        .btn-edit:hover {
            background: #0056b3;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
    </style>

@endsection
