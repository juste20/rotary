@extends('layouts.admin')

@section('title','Actions')
@section('page-title','Actions du Club')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.actions.create') }}" class="btn btn-add">Ajouter une Action</a>
    </div>

    <!-- Tableau -->
    <table class="table">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Axe</th>
                <th>Date</th>
                <th>Partenaires</th>
                <th>Image</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($actions as $action)
            <tr>
                <td>{{ $action->title }}</td>
                <td>{{ $action->axis->name ?? 'N/A' }}</td>
                <td>{{ \Carbon\Carbon::parse($action->date)->format('d/m/Y') }}</td>

                <td>
                    @if($action->partners && $action->partners->count())
                        {{ $action->partners->pluck('name')->join(', ') }}
                    @else
                        -
                    @endif
                </td>

                <td>
                    @if($action->image)
                        <img src="{{ asset('storage/'.$action->image) }}" width="60" style="border-radius:6px;">
                    @endif
                </td>

                <td style="text-align:right;">
                    <div style="display:inline-flex; gap:5px; align-items:center;">
                        <a href="{{ route('admin.actions.edit', $action) }}" class="btn btn-edit">Modifier</a>

                        <form action="{{ route('admin.actions.destroy', $action) }}" 
                              method="POST" 
                              onsubmit="return confirm('Voulez-vous vraiment supprimer cette action ?');"
                              style="margin:0;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $actions->links() }}
    </div>

</div>

<!-- STYLES DES BOUTONS ET TABLEAU -->
<style>
.btn-add {
    background-color: #28a745; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    white-space: nowrap;
}

.btn-edit {
    background-color: #007bff; 
    color: white; 
    padding: 6px 14px; 
    border-radius:4px; 
    text-decoration:none; 
    margin-right:5px; 
    display: inline-block;
    white-space: nowrap;
    vertical-align: middle;
}

.btn-delete {
    display: inline-block;    /* reste sur la ligne */
    width: auto;              /* supprime toute largeur automatique */
    padding: 6px 14px;
    font-size: 0.875rem;
    background-color: #dc3545; 
    color: white; 
    border: none; 
    border-radius: 4px;
    cursor: pointer;
    white-space: nowrap;      /* empêche le texte de passer à la ligne */
    vertical-align: middle;
}

.table { 
    width:100%; 
    border-collapse: collapse; 
    background:white; 
}
.table th, .table td { 
    padding:10px; 
    border-bottom:1px solid #ddd; 
}
.table img { 
    border-radius:6px; 
}
.card { 
    background:white; 
    padding:20px; 
    border-radius:8px; 
    box-shadow:0 2px 10px rgba(0,0,0,0.08); 
}
</style>
@endsection
