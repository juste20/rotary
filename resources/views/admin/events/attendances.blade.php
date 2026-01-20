@extends('layouts.admin')

@section('title', 'Présences — ' . $event->title)

@section('content')
<div class="container">
    <h1 class="page-title">
        Présences pour : <span class="event-name">{{ $event->title }}</span>
    </h1>

    <div class="attendance-wrapper">
        @if($attendances->isEmpty())
            <p class="no-attendance">Aucune présence enregistrée pour cet événement.</p>
        @else
            <div class="table-responsive">
                <table class="attendance-table">
                    <thead>
                        <tr>
                            <th>Membre</th>
                            <th>Statut</th>
                            <th>Heure d'arrivée</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attendances as $attendance)
                            <tr>
                                <td>{{ $attendance->user->name }}</td>
                                <td class="status {{ $attendance->status }}">{{ ucfirst($attendance->status) }}</td>
                                <td>{{ $attendance->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <a href="{{ route('admin.events.index') }}" class="back-link">← Retour</a>
</div>

{{-- Styles séparés dans le même fichier --}}
@push('styles')
<style>
.container {
    max-width: 900px;
    margin: 0 auto;
    padding: 20px;
}

.page-title {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 20px;
}

.event-name {
    color: #1D4ED8; /* bleu */
}

.attendance-wrapper {
    background-color: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.no-attendance {
    color: #6B7280; /* gris */
}

.table-responsive {
    overflow-x: auto;
}

.attendance-table {
    width: 100%;
    border-collapse: collapse;
}

.attendance-table th,
.attendance-table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}

.attendance-table th {
    background-color: #F3F4F6; /* gris clair */
    font-weight: 600;
}

.attendance-table tr:nth-child(even) {
    background-color: #FAFAFA;
}

.attendance-table tr:hover {
    background-color: #F0F0F0;
}

.status.present {
    color: green;
    font-weight: bold;
}

.status.absent {
    color: red;
    font-weight: bold;
}

.status.excused {
    color: orange;
    font-weight: bold;
}

.back-link {
    display: inline-block;
    margin-top: 20px;
    color: #555;
    text-decoration: none;
}

.back-link:hover {
    text-decoration: underline;
}
</style>
@endpush
@endsection
