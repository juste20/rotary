@extends('layouts.admin')

@section('title', 'Créer une action')
@section('page-title', 'Créer une action')

@section('content')
    <div class="card">

        @if ($errors->any())
            <div style="background:#f8d7da;color:#721c24;padding:10px;border-radius:4px;margin-bottom:15px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.actions.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label>Titre</label>
                <input type="text" name="title" class="form-control" placeholder="Ex : Nettoyage de la plage" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" placeholder="Décrivez l'action"></textarea>
            </div>

            <div class="form-group">
                <label>Objectifs</label>
                <textarea name="objectives" class="form-control" placeholder="Quels sont les objectifs de l'action ?"></textarea>
            </div>

            <div class="form-group">
                <label>Axe stratégique</label>
                <input type="text" name="axis" class="form-control" placeholder="Ex : Développement local">
            </div>

            <div class="form-group">
                <label>Lieu</label>
                <input type="text" name="location" class="form-control" placeholder="Ex : Porto-Novo">
            </div>

            <div class="form-group">
                <label>Statut</label>
                <select name="status" class="form-control" required>
                    <option value="">-- Choisir --</option>
                    <option value="planifiée">Planifiée</option>
                    <option value="en cours">En cours</option>
                    <option value="terminée">Terminée</option>
                    <option value="prévue">Prévue</option>
                </select>
            </div>

            <div class="form-group">
                <label>Date début</label>
                <input type="date" name="start_date" class="form-control" placeholder="jj/mm/aaaa" required>
            </div>

            <div class="form-group">
                <label>Date fin</label>
                <input type="date" name="end_date" class="form-control" placeholder="jj/mm/aaaa">
            </div>

            <div class="form-group">
                <label>Partenaires</label>
                <select name="partners[]" multiple class="form-control">
                    @foreach ($partners as $partner)
                        <option value="{{ $partner->id }}">{{ $partner->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Galerie photo</label>
                <input type="file" name="images[]" multiple class="form-control">
            </div>

            <button class="btn btn-add">Créer l’action</button>
        </form>

    </div>
@endsection
