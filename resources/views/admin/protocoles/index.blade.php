@extends('layouts.admin')

@section('page-title', 'Réunions')

@section('content')
<div class="card">

    <div class="header">
        <h2>Liste des réunions</h2>
        <a href="{{ route('admin.protocoles.create') }}" class="btn btn-add">Créer une réunion</a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Heure</th>
                <th>Lieu</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reunions as $reunion)
            <tr>
                <td>{{ $reunion->date }}</td>
                <td>{{ ucfirst($reunion->type) }}</td>
                <td>{{ $reunion->planned_time ?? '—' }}</td>
                <td>{{ $reunion->location ?? '—' }}</td>
                <td>
                    <a href="{{ route('admin.protocoles.show', $reunion) }}" class="btn btn-view">
                        Détails
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection

<style>
.card{background:#fff;padding:25px;border-radius:10px}
.header{display:flex;justify-content:space-between;align-items:center;margin-bottom:15px}
</style>
