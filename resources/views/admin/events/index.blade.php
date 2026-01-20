@extends('layouts.admin')

@section('title','Événements - Rotary Club')
@section('page-title','Liste des événements')

@section('content')
<div class="card">

    <!-- ================= BARRE D'ACTIONS ================= -->
    <div class="top-actions">
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
            Ajouter un événement
        </a>

        <a href="{{ route('admin.attendances.create') }}" class="btn btn-success">
            Ajouter une présence
        </a>
    </div>

    <!-- ================= TABLEAU ================= -->
    <table class="table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Titre</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Lieu</th>
                <th style="text-align:center;">Pièce jointe</th>
                <th style="text-align:center;">Présents</th>
                <th style="text-align:center;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($events as $index => $event)
                <tr>
                    <td>{{ $index + $events->firstItem() }}</td>
                    <td>{{ $event->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->start_date)->format('d/m/Y H:i') }}</td>
                    <td>{{ $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('d/m/Y H:i') : '—' }}</td>
                    <td>{{ $event->location }}</td>
                    <td style="text-align:center;">
                        @if($event->attachment)
                            <a href="{{ asset('storage/'.$event->attachment) }}" target="_blank">Télécharger</a>
                        @else
                            —
                        @endif
                    </td>
                    <td style="text-align:center;">
                        {{ $event->attendances()->where('status','present')->count() }}
                    </td>
                    <td style="text-align:center;">
                        <div class="btn-group">
                            <a href="{{ route('admin.events.show', $event->id) }}" class="btn btn-view">
                                Voir détails
                            </a>

                            <a href="{{ route('admin.events.edit', $event->id) }}" class="btn btn-edit">
                                Modifier
                            </a>

                            <form action="{{ route('admin.events.destroy', $event->id) }}"
                                  method="POST"
                                  class="inline-form"
                                  onsubmit="return confirm('Supprimer cet événement ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align:center; color:#888;">
                        Aucun événement enregistré.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- ================= PAGINATION ================= -->
    <div style="margin-top:15px;">
        {{ $events->links() }}
    </div>
</div>

{{-- ================= STYLES ================= --}}
@push('styles')
<style>
/* ===== BOUTONS ===== */
.btn {
    display: inline-block;
    padding: 7px 14px;
    font-size: 14px;
    font-weight: 500;
    border-radius: 6px;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: background-color 0.2s ease, box-shadow 0.2s ease;
    white-space: nowrap;
    color: #fff;
}

.btn:hover {
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

/* Bouton Supprimer plus petit */
.btn-delete {
    padding: 5px 10px;   /* réduit la taille */
    font-size: 12px;     /* texte plus petit */
    border-radius: 5px;
}

/* Variantes */
.btn-primary { background-color: #2563eb; }
.btn-success { background-color: #16a34a; }
.btn-view    { background-color: #6b7280; }
.btn-edit    { background-color: #0284c7; }
.btn-delete  { background-color: #dc2626; }

/* ===== BARRE DU HAUT ===== */
.top-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    gap: 10px;
}

/* ===== GROUPE ACTIONS ===== */
.btn-group {
    display: inline-flex;
    gap: 6px;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
}

.inline-form {
    display: inline;
    margin: 0;
}

/* ===== TABLE ===== */
.table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    margin-top: 10px;
    font-size: 14px;
}

.table th,
.table td {
    padding: 12px 10px;
    border-bottom: 1px solid #e5e7eb;
}

.table th {
    background-color: #f9fafb;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 12px;
    color: #374151;
}

/* ===== CARD ===== */
.card {
    background: #ffffff;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}
</style>
@endpush
@endsection
