@extends('layouts.app')

@section('title', $axe->title . ' - Rotary Club Rive Droite')

@section('content')
<div class="container my-5">
    <!-- Hero / titre -->
    <div class="text-center mb-4">
        <h1>{{ $axe->title }}</h1>
    </div>

    <!-- Image de l'axe (si existante) -->
    @if($axe->image)
        <div class="text-center mb-4">
            <img src="{{ asset('uploads/axes/' . $axe->image) }}" alt="{{ $axe->title }}" class="img-fluid rounded">
        </div>
    @endif

    <!-- Description détaillée -->
    <div class="mb-5">
        {!! nl2br(e($axe->description)) !!}
    </div>

    <!-- Bouton retour -->
    <div class="text-center">
        <a href="{{ route('axes.index') }}" class="btn btn-primary">Retour aux axes stratégiques</a>
    </div>
</div>

<!-- Optionnel : section "Autres axes" -->
@if($otherAxes && $otherAxes->count())
<div class="container my-5">
    <h2 class="mb-4">Autres axes stratégiques</h2>
    <div class="row">
        @foreach($otherAxes as $other)
            @if($other->id !== $axe->id)
            <div class="col-md-4 mb-3">
                <div class="card h-100">
                    @if($other->image)
                        <img src="{{ asset('uploads/axes/' . $other->image) }}" class="card-img-top" alt="{{ $other->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $other->title }}</h5>
                        <p class="card-text">{{ Str::limit($other->description, 100) }}</p>
                        <a href="{{ route('axes.show', $other->slug) }}" class="btn btn-outline-primary btn-sm">Voir plus</a>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    </div>
</div>
@endif
@endsection
