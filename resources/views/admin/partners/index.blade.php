@extends('layouts.admin')

@section('title','Partenaires')
@section('page-title','Partenaires')

@section('content')
<div class="card">

    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.partners.create') }}" class="btn btn-add">Ajouter Partenaire</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Logo</th>
                <th>Site web</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($partners as $partner)
            <tr>
                <td>{{ $partner->name }}</td>
                <td>
                    @if($partner->logo)
                        <img src="{{ asset('storage/'.$partner->logo) }}" width="50" alt="{{ $partner->name }}">
                    @endif
                </td>
                <td>{{ $partner->website }}</td>
                <td style="text-align:right;">
                    <div class="partner-actions">
                        <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-edit">Modifier</a>
                        <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST" onsubmit="return confirm('Confirmer la suppression ?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-delete">Supprimer</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $partners->links() }}
    </div>
</div>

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
    padding: 5px 12px; 
    border-radius:4px; 
    text-decoration:none; 
    white-space: nowrap;
}

.btn-edit, .btn-delete {
    display:inline-block;
    white-space: nowrap;
    vertical-align: middle;
    padding: 5px 12px;
    border-radius:4px;
    text-decoration:none;
    color:white;
    cursor:pointer;
    line-height:1.2;
}

.btn-edit { background-color: #007bff; margin-right:5px; }
.btn-delete { background-color: #dc3545; border:none; }

.partner-actions {
    display:flex; 
    justify-content:flex-end; 
    gap:5px; 
    flex-wrap:nowrap; 
    align-items:center;
}

.partner-actions form {
    display:inline-block;
    margin:0;
}

.table { 
    width:100%; 
    border-collapse: collapse; 
}
.table th, .table td { 
    padding:10px; 
    border-bottom:1px solid #ccc; 
}
.table img { border-radius:4px; }
</style>
@endsection
