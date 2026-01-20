@extends('layouts.admin')

@section('title','Présences')

@section('page-title','Feuilles de présence')

@section('content')
<div class="card">

    <!-- Bouton Ajouter -->
    <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
        <a href="{{ route('admin.attendances.create') }}" class="btn btn-add">Ajouter une présence</a>
    </div>

    <!-- Tableau -->
    <table class="table">
        <thead>
            <tr>
                <th>N°</th>
                <th>Événement</th>
                <th>Membre</th>
                <th>Statut</th>
                <th>Date</th>
                <th style="text-align:right;">Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse($attendances as $index => $attendance)
            <tr>
                <!-- Numérotation continue avec pagination -->
                <td>{{ $index + $attendances->firstItem() }}</td>

                <td>{{ $attendance->event->title ?? 'N/A' }}</td>
                <td>{{ $attendance->user->name ?? 'N/A' }}</td>
                <td>
                    @php
                        $bgColor = match($attendance->status) {
                            'present' => '#28a745',
                            'excused' => '#ffc107',
                            'absent' => '#dc3545',
                            default => '#6c757d',
                        };
                    @endphp
                    <span style="padding:4px 8px; border-radius:4px; color:white; background-color:{{ $bgColor }};">
                        {{ ucfirst($attendance->status) }}
                    </span>
                </td>
                <td>{{ $attendance->created_at->format('d/m/Y') }}</td>

                <td style="text-align:right;">
                    <a href="{{ route('admin.attendances.edit', $attendance->id) }}" class="btn btn-edit">Modifier</a>
                    <form action="{{ route('admin.attendances.destroy', $attendance->id) }}" 
                          method="POST" 
                          style="display:inline;" 
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette présence ?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-delete">Supprimer</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; color:#888;">Aucune présence enregistrée.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:15px;">
        {{ $attendances->links() }}
    </div>

</div>

<!-- STYLES IDENTIQUES À ACTIONS -->
<style>
.btn-add { background-color: #28a745; color: white; padding: 6px 14px; border-radius:4px; text-decoration:none; }
.btn-edit { background-color: #007bff; color: white; padding: 6px 14px; border-radius:4px; text-decoration:none; margin-right:5px;}
.btn-delete { background-color: #dc3545; color: white; padding: 6px 14px; border-radius:4px; border:none; cursor:pointer;}
.table { width:100%; border-collapse: collapse; background:white; }
.table th, .table td { padding:10px; border-bottom:1px solid #ddd; }
.card { background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08); }
</style>
@endsection
