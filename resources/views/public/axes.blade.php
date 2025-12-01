@extends('layouts.app')

@section('title', 'Nos 7 axes stratégiques - Rotary Club Rive Droite')

@section('content')
<div class="container my-5">
    <div class="text-center mb-5">
        <h1 class="display-4">Nos 7 axes stratégiques</h1>
        <p class="lead">Découvrez les axes sur lesquels notre club concentre ses actions et son engagement.</p>
    </div>

    <div class="row g-4">
        @foreach($axes as $axe)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 shadow-sm">
                @if($axe->image)
                    <img src="{{ asset('storage/' . $axe->image) }}" class="card-img-top" alt="{{ $axe->title }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $axe->title }}</h5>
                    <p class="card-text">{{ Str::limit($axe->description, 150) }}</p>
                    @if($axe->description && strlen($axe->description) > 150)
                        <a href="{{ route('axes.show', $axe->id) }}" class="btn btn-outline-primary btn-sm">Lire plus</a>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
