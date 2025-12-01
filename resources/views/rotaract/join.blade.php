@extends('layouts.app')

@section('title', 'Devenir Rotaractien')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">Comment devenir Rotaractien</h1>
    <p>
        Vous souhaitez rejoindre le Rotaract ? Nous accueillons des jeunes motivés, prêts à s'engager
        dans des projets de service et à développer leurs compétences personnelles.
    </p>

    <h2>Conditions pour rejoindre</h2>
    <ul>
        <li>Âge entre 18 et 30 ans</li>
        <li>Motivation et esprit d'équipe</li>
        <li>Participation régulière aux activités</li>
    </ul>

    <h2>Procédure</h2>
    <ol>
        <li>Remplir le formulaire de candidature via notre page <a href="{{ route('contact.index') }}">Contact</a>.</li>
        <li>Rencontrer les membres pour une présentation et un échange.</li>
        <li>Rejoindre officiellement le club et participer aux projets.</li>
    </ol>
</div>
@endsection
