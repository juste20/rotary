@extends('layouts.admin')

@section('title', 'Tableau de bord - Rotary Club')
@section('page-title', 'Tableau de bord')

@section('content')
    <div class="card">

        <h1 style="font-size:1.75rem; font-weight:bold; margin-bottom:20px;">Tableau de bord</h1>

        <!-- Statistiques -->
        <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(150px,1fr)); gap:20px; margin-bottom:30px;">
            <div style="background:#007bff; color:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <h2 style="font-size:1rem;">Membres</h2>
                <p style="font-size:1.5rem; font-weight:bold; margin-top:10px;">{{ $stats['members'] ?? 0 }}</p>
            </div>
            <div style="background:#28a745; color:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <h2 style="font-size:1rem;">Actions réalisées</h2>
                <p style="font-size:1.5rem; font-weight:bold; margin-top:10px;">{{ $stats['actions'] ?? 0 }}</p>
            </div>
            <div style="background:#ffc107; color:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <h2 style="font-size:1rem;">Réunions statutaires</h2>
                <p style="font-size:1.5rem; font-weight:bold; margin-top:10px;">{{ $stats['meetings'] ?? 0 }}</p>
            </div>
            <div style="background:#17a2b8; color:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <h2 style="font-size:1rem;">Cotisations perçues</h2>
                <p style="font-size:1.5rem; font-weight:bold; margin-top:10px;">{{ $stats['payments'] ?? 0 }}</p>
            </div>
            <div style="background:#6c757d; color:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <h2 style="font-size:1rem;">Articles</h2>
                <p style="font-size:1.5rem; font-weight:bold; margin-top:10px;">{{ $stats['articles'] ?? 0 }}</p>
            </div>
            <div style="background:#dc3545; color:white; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.1);">
                <h2 style="font-size:1rem;">Demandes d'adhésion</h2>
                <p style="font-size:1.5rem; font-weight:bold; margin-top:10px;">{{ $stats['membership_requests'] ?? 0 }}</p>
            </div>
        </div>

        <!-- Dernières activités -->
        <div style="background:white; padding:20px; border-radius:8px; box-shadow:0 2px 10px rgba(0,0,0,0.08);">
            <h2 style="font-size:1.25rem; font-weight:bold; margin-bottom:15px;">Dernières activités</h2>
            <ul style="list-style:none; margin:0; padding:0; border-top:1px solid #ddd;">
                @foreach ($activities as $activity)
                    <li style="padding:10px 0; display:flex; justify-content:space-between; border-bottom:1px solid #ddd;">
                        <span>{{ $activity->description }}</span>
                        <span style="color:#888; font-size:0.875rem;">{{ $activity->created_at->diffForHumans() }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

    </div>

    <!-- Styles identiques aux autres pages admin -->
    <style>
        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
    </style>
@endsection
