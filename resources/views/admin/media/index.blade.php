@extends('layouts.admin')

@section('title', 'Galerie Média')
@section('page-title', 'Médias du Club')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.media.create') }}" class="btn btn-add">Ajouter un Média</a>
    </div>

    <!-- Grille des médias -->
    <div style="display:grid; grid-template-columns:repeat(auto-fill,minmax(200px,1fr)); gap:15px;">
        @forelse($media as $item)
        <div class="media-card">
            <img src="{{ asset('storage/' . $item->file_path) }}" class="media-img" alt="{{ $item->title }}">
            <p class="media-title">{{ $item->title }}</p>
            <div class="media-actions">
                <a href="{{ route('admin.media.edit', $item->id) }}" class="btn btn-edit">Modifier</a>
                <form action="{{ route('admin.media.destroy', $item->id) }}" method="POST" 
                      onsubmit="return confirm('Supprimer ce média ?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-delete">Supprimer</button>
                </form>
            </div>
        </div>
        @empty
        <p style="text-align:center; color:#888; grid-column:1/-1;">Aucun média enregistré.</p>
        @endforelse
    </div>

</div>

<!-- STYLES -->
<style>
.card { 
    background:white; 
    padding:20px; 
    border-radius:8px; 
    box-shadow:0 2px 10px rgba(0,0,0,0.08); 
}

.btn-add {
    background-color: #28a745; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    white-space: nowrap;
}

.btn-edit, .btn-delete {
    display:inline-block;
    white-space: nowrap;
    vertical-align: middle;
    padding: 6px 14px;
    border-radius:4px;
    text-decoration:none;
    color:white;
    cursor:pointer;
    line-height:1.2;
}

.btn-edit { background-color: #007bff; }
.btn-delete { background-color: #dc3545; border:none; }

.media-card { 
    background:white; 
    padding:10px; 
    border-radius:6px; 
    box-shadow:0 1px 6px rgba(0,0,0,0.05); 
    text-align:center; 
}

.media-img { 
    width:100%; 
    border-radius:6px; 
    object-fit:cover; 
    height:150px; 
}

.media-title { 
    margin-top:5px; 
    font-size:0.9rem; 
    color:#333; 
}

/* Conteneur horizontal pour les boutons */
.media-actions {
    display:flex; 
    justify-content:center; 
    gap:5px; 
    margin-top:5px; 
    flex-wrap:nowrap;
    align-items:center;
}

.media-actions form {
    display:inline-block; 
    margin:0;
}
</style>
@endsection
