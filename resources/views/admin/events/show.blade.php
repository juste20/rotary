@extends('layouts.admin')

@section('title', 'Détails — ' . $event->title)
@section('page-title', 'Détails de l’événement')

@section('content')
<div class="card">

    <!-- Informations principales de l'événement -->
    <h2 style="margin-bottom:15px;">{{ $event->title }}</h2>

    <div style="margin-bottom:20px;">
        <p><strong>Date de début :</strong> {{ \Carbon\Carbon::parse($event->start_date)->format('d/m/Y H:i') }}</p>
        <p><strong>Date de fin :</strong> {{ $event->end_date ? \Carbon\Carbon::parse($event->end_date)->format('d/m/Y H:i') : '—' }}</p>
        <p><strong>Lieu :</strong> {{ $event->location }}</p>
        <p><strong>Description :</strong> {{ $event->description }}</p>
        @if($event->attachment)
            <p><strong>Pièce jointe :</strong> 
                <a href="{{ asset('storage/'.$event->attachment) }}" target="_blank">📎 Télécharger</a>
            </p>
        @endif
    </div>

    <!-- Tableau des présences -->
    <h3 style="margin-bottom:10px;">Présences</h3>

    @php
        $attendances = $event->attendances()->with('user')->get();
    @endphp

    @if($attendances->isEmpty())
        <p style="color:#888;">Aucune présence enregistrée pour cet événement.</p>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Membre</th>
                    <th>Statut</th>
                    <th>Heure d'arrivée</th>
                    <th>Pièce jointe</th>
                </tr>
            </thead>
            <tbody>
                @foreach($attendances as $index => $attendance)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $attendance->user->name }}</td>
                        <td class="status {{ $attendance->status }}">{{ ucfirst($attendance->status) }}</td>
                        <td>{{ $attendance->created_at->format('d/m/Y H:i') }}</td>
                        <td style="text-align:center;">
                            @if($attendance->attachment)
                                <a href="{{ asset('storage/'.$attendance->attachment) }}" target="_blank">📎</a>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('admin.events.index') }}" class="back-link">← Retour à la liste</a>

</div>

{{-- Styles spécifiques --}}
@push('styles')
<style>
.card {
    background:white;
    padding:20px;
    border-radius:8px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}
.table {
    width:100%;
    border-collapse: collapse;
    margin-top:10px;
}
.table th, .table td {
    padding:10px;
    border-bottom:1px solid #ddd;
    text-align:left;
}
.table th {
    background-color:#f3f4f6;
}
.status.present { color:green; font-weight:bold; }
.status.absent { color:red; font-weight:bold; }
.status.excused { color:orange; font-weight:bold; }
.back-link {
    display:inline-block;
    margin-top:15px;
    text-decoration:none;
    color:#555;
}
.back-link:hover { text-decoration:underline; }
</style>
@endpush
@endsection
