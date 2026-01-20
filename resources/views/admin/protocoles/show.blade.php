@extends('layouts.admin')

@section('page-title', 'Détails de la réunion')

@section('content')
<div class="card">

    <!-- HEADER -->
    <div class="header">
        <div>
            <h2>{{ ucfirst($protocole->type) }} – {{ $protocole->date }}</h2>
            <p class="status">
                Statut :
                <span class="{{ $protocole->is_closed ? 'closed' : 'open' }}">
                    {{ $protocole->is_closed ? 'Réunion clôturée' : 'En cours' }}
                </span>
            </p>
        </div>

        @if(!$protocole->is_closed)
            <form action="{{ route('admin.protocoles.update', $protocole) }}" method="POST">
                @csrf
                @method('PUT')
                <button class="btn btn-danger">Clôturer la réunion</button>
            </form>
        @endif
    </div>

    <!-- MESSAGE SI RÉUNION CLÔTURÉE -->
    @if($protocole->is_closed)
        <div class="alert alert-warning">
            ⚠️ Cette réunion est clôturée. Vous ne pouvez plus ajouter de membres ni de visiteurs.
        </div>
    @endif

    <!-- MEMBRES -->
    <div class="section-header">
        <h3>Membres du club</h3>

        @if(!$protocole->is_closed)
            <a href="{{ route('admin.attendances.create', $protocole) }}" class="btn btn-add">
                 Ajouter un membre
            </a>
        @else
            <span class="btn btn-disabled">Ajouter un membre</span>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nom & prénoms</th>
                <th>Visites extérieures</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($protocole->attendances as $attendance)
    <tr>
        <td>{{ $attendance->user->name }}</td>
        <td>{{ $attendance->user->visites_exterieures ?? 0 }}</td>
        <td>
            <span class="badge {{ $attendance->status }}">
                {{ ucfirst($attendance->status) }}
            </span>
        </td>
        <td>
            <a href="#" class="btn btn-view">Protocole PDF</a>
        </td>
    </tr>
@empty
    <tr>
        <td colspan="4" class="empty">Aucun membre ajouté</td>
    </tr>
@endforelse

        </tbody>
    </table>

    <!-- VISITEURS -->
    <div class="section-header">
        <h3>Visiteurs</h3>

        @if(!$protocole->is_closed)
            <a href="{{ route('admin.visiteurs.create', $protocole) }}" class="btn btn-add">
                Ajouter un visiteur
            </a>
        @else
            <span class="btn btn-disabled">Ajouter un visiteur</span>
        @endif
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nom & prénoms</th>
                <th>Type club</th>
                <th>Club</th>
                <th>Poste</th>
                <th>Téléphone</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @forelse($protocole->visiteurs as $visiteur)
                <tr>
                    <td>{{ $visiteur->prenom }} {{ $visiteur->nom }}</td>
                    <td>{{ $visiteur->type_club ?? '—' }}</td>
                    <td>{{ $visiteur->club ?? '—' }}</td>
                    <td>{{ $visiteur->poste ?? '—' }}</td>
                    <td>{{ $visiteur->telephone ?? '—' }}</td>
                    <td>{{ $visiteur->email ?? '—' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty">Aucun visiteur enregistré</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
@endsection

<style>
.card{
    background:#fff;
    padding:25px;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,.08)
}
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px
}
.section-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin:25px 0 10px
}
.table{
    width:100%;
    border-collapse:collapse;
    background:#fff
}
.table th,.table td{
    padding:12px;
    border-bottom:1px solid #eee
}
.table th{
    background:#f7f7f7;
    text-align:left
}
.empty{
    text-align:center;
    color:#888
}
.btn{
    padding:7px 14px;
    border-radius:5px;
    text-decoration:none;
    color:#fff;
    font-size:14px
}
.btn-add{background:#28a745}
.btn-view{background:#6c757d}
.btn-danger{background:#dc3545;border:none}

.btn-disabled{
    background:#adb5bd;
    cursor:not-allowed;
    opacity:.7;
}

.status span{font-weight:bold}
.open{color:#28a745}
.closed{color:#dc3545}

.badge{
    padding:4px 10px;
    border-radius:12px;
    color:#fff;
    font-size:12px
}
.present{background:#28a745}
.absent{background:#dc3545}
.excused{background:#ffc107;color:#000}

.alert{
    padding:12px 16px;
    background:#fff3cd;
    border:1px solid #ffeeba;
    border-radius:6px;
    color:#856404;
    margin-bottom:20px;
}
</style>
