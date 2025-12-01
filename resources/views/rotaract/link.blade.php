@extends('layouts.app')

@section('title', 'Lien avec le Rotary')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Lien avec le Rotary</h1>
    <p>
        Le Rotaract est la branche jeune du Rotary. Nous travaillons en étroite collaboration
        avec les clubs Rotary pour mettre en œuvre des projets communautaires et humanitaires.
    </p>

    <h2>Nos partenariats</h2>
    <ul>
        <li>Projets locaux avec le Rotary Club</li>
        <li>Échanges et mentorat</li>
        <li>Participation à des actions internationales</li>
    </ul>

    <p>Pour en savoir plus, contactez-nous via la page <a href="{{ route('contact.index') }}">Contact</a>.</p>
</div>
@endsection
