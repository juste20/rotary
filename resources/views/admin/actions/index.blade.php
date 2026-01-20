@extends('layouts.admin')

@section('title', 'Actions')
@section('page-title', 'Actions du Club')

@section('content')
    <div class="card">

        <div style="display:flex; justify-content:flex-end; margin-bottom:15px;">
            <a href="{{ route('admin.actions.create') }}" class="btn btn-add">
                Ajouter une Action
            </a>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Description</th>
                    <th>Objectifs</th>
                    <th>Axe</th>
                    <th>Lieu</th>
                    <th>Statut</th>
                    <th>Date début</th>
                    <th>Date fin</th>
                    <th>Partenaires</th>
                    <th>Galerie</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($actions as $action)
                    <tr>
                        <td>{{ $action->title }}</td>
                        <td>{{ $action->description ?? '-' }}</td>
                        <td>{{ $action->objectives ?? '-' }}</td>
                        <td>{{ $action->axis ?? '-' }}</td>
                        <td>{{ $action->location ?? '-' }}</td>
                        <td>{{ $action->status ?? '-' }}</td>
                        <td>
                            @if ($action->start_date)
                                {{ \Carbon\Carbon::parse($action->start_date)->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if ($action->end_date)
                                {{ \Carbon\Carbon::parse($action->end_date)->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if (!empty($action->partners))
                                {{ collect($action->partners)->map(fn($id) => \App\Models\Partner::find($id)?->name)->filter()->join(', ') }}
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if ($action->media && $action->media->count())
                                <img src="{{ asset('storage/' . $action->media->first()->path) }}" width="55"
                                    style="border-radius:6px;">
                            @else
                                -
                            @endif
                        </td>
                        <td style="text-align:right;">
                            <div class="action-buttons">
                                <a href="{{ route('admin.actions.edit', $action) }}" class="btn btn-edit">Modifier</a>
                                <form action="{{ route('admin.actions.destroy', $action) }}" method="POST"
                                    onsubmit="return confirm('Supprimer cette action ?');">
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

    <style>
        .action-buttons {
            display: inline-flex;
            gap: 6px;
            align-items: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: auto;
            padding: 6px 14px;
            border-radius: 4px;
            font-size: 0.85rem;
            text-decoration: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-add {
            background: #28a745;
            color: #fff;
        }

        .btn-edit {
            background: #007bff;
            color: #fff;
        }

        .btn-delete {
            background: #dc3545;
            color: #fff;
            border: none;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .table th,
        .table td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
@endsection
