@extends('layouts.app')

@section('title', 'Le Rotaract')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Le Rotaract</h1>
    <p>
        Bienvenue sur la page du Rotaract. Ici, vous trouverez des informations sur notre club,
        nos missions, nos valeurs et nos activités.
    </p>

    <h2>Nos valeurs</h2>
    <ul>
        <li>Leadership</li>
        <li>Service</li>
        <li>Développement personnel</li>
        <li>Engagement communautaire</li>
    </ul>

    <h2>Nos activités récentes</h2>
    <p>Découvrez nos actions et événements récents sur la page <a href="{{ route('actions.index') }}">Actions</a>.</p>
</div>
@endsection
