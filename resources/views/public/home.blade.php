@extends('layouts.app')

@section('title', 'Accueil - Rotary Club Rive Droite')

@section('content')

<!-- ================= HERO ================= -->
<style>
    .hero {
        height: 60vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        color: black;
        text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
    }
    .hero h1 {
        font-size: 3rem;
        font-weight: 700;
    }
    .hero p {
        font-size: 1.5rem;
        margin-top: 1rem;
    }
    .section-title {
        font-size: 2rem;
        font-weight: 600;
        margin-bottom: 2rem;
        text-align: center;
    }
    .card h5 {
        font-weight: 600;
    }
    .partners img {
        transition: transform 0.3s;
    }
    .partners img:hover {
        transform: scale(1.1);
    }
    .axe-card {
        background-color: #f8f9fa;
        border: none;
        border-radius: 10px;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .axe-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
</style>

<div class="hero text-center">
    <h1>Bienvenue au Rotary Club Rive Droite</h1>
    <p>Servir d’abord, Inspirer toujours.</p>
    <a href="{{ route('actions.index') }}" class="btn btn-warning btn-lg mt-3">Découvrir nos actions</a>
</div>

<!-- ============== PROCHAINES ACTIVITÉS ============== -->
<section class="container my-5">
    <h2 class="section-title">Nos prochaines activités</h2>
    @if($events->count())
    <ul class="list-group">
        @foreach($events as $event)
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <span>{{ $event->title }}</span>
                <small>{{ $event->start_date->format('d/m/Y') }}</small>
            </li>
        @endforeach
    </ul>
    @else
        <p class="text-center">Aucune activité programmée pour le moment.</p>
    @endif
</section>

<!-- ============== DERNIERS ARTICLES ============== -->
<section class="container my-5">
    <h2 class="section-title">Derniers articles</h2>
    <div class="row">
        @foreach($posts as $post)
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset($post->image ?? 'images/default.jpg') }}" class="card-img-top" alt="{{ $post->title }}" style="height:200px; object-fit:cover;">
                <div class="card-body">
                    <h5 class="card-title">{{ $post->title }}</h5>
                    <p class="card-text">{{ Str::limit($post->content, 100) }}</p>
                    <a href="{{ route('blog.show', $post->slug) }}" class="btn btn-outline-primary btn-sm">Lire plus</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

<!-- ============== ACTIONS RÉCENTES ============== -->
<section class="container my-5">
    <h2 class="section-title">Nos actions récentes</h2>
    @if($actions->count())
    <div class="row">
        @foreach($actions as $action)
        <div class="col-md-4 mb-3">
            <div class="card h-100 p-3 shadow-sm">
                <h5>{{ $action->title }}</h5>
                <p>{{ Str::limit($action->description, 100) }}</p>
                <a href="{{ route('actions.show', $action->id) }}" class="btn btn-outline-primary btn-sm">Voir l'action</a>
            </div>
        </div>
        @endforeach
    </div>
    @else
        <p class="text-center">Aucune action disponible pour le moment.</p>
    @endif
</section>

<!-- ============== PARTENAIRES ============== -->
<section class="container my-5 text-center">
    <h2 class="section-title">Nos partenaires</h2>
    <div class="d-flex flex-wrap justify-content-center align-items-center partners">
        @foreach($partners as $partner)
            <a href="{{ $partner->website ?? '#' }}" class="m-3">
                <img src="{{ asset('uploads/partners/'.$partner->logo) }}" alt="{{ $partner->name }}" style="height:60px;">
            </a>
        @endforeach
    </div>
</section>

<!-- ============== AXES STRATÉGIQUES ============== -->
<section class="container my-5">
    <h2 class="section-title">Les 7 axes stratégiques du Rotary</h2>
    <div class="row">
        @foreach($axes as $axe)
        <div class="col-md-4 mb-3">
            <div class="card axe-card h-100 p-3 text-center">
                <h5>{{ $axe->title }}</h5>
                <p>{{ Str::limit($axe->description, 120) }}</p>
            </div>
        </div>
        @endforeach
    </div>
</section>

@endsection
