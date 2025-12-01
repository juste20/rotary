@extends('layouts.app')

@section('title', $partner->name . ' - Partenaire Rotary Club Rive Droite')

@section('content')
<div class="container my-5">
    <!-- Titre partenaire -->
    <div class="text-center mb-4">
        <h1>{{ $partner->name }}</h1>
    </div>

    <!-- Logo ou image du partenaire -->
    @if($partner->logo)
        <div class="text-center mb-4">
            <img src="{{ asset('uploads/partners/' . $partner->logo) }}" alt="{{ $partner->name }}" class="img-fluid rounded" style="max-height:200px;">
        </div>
    @endif

    <!-- Description détaillée -->
    <div class="mb-5">
        {!! nl2br(e($partner->description)) !!}
    </div>

    <!-- Lien vers site web si disponible -->
    @if($partner->website)
        <div class="text-center mb-5">
            <a href="{{ $partner->website }}" class="btn btn-primary" target="_blank">Visiter le site</a>
        </div>
    @endif

    <!-- Section autres partenaires -->
    @if($otherPartners && $otherPartners->count())
    <div class="my-5">
        <h2 class="mb-4">Autres partenaires</h2>
        <div class="row">
            @foreach($otherPartners as $other)
                @if($other->id !== $partner->id)
                <div class="col-md-4 mb-3">
                    <div class="card h-100">
                        @if($other->logo)
                            <img src="{{ asset('uploads/partners/' . $other->logo) }}" class="card-img-top" alt="{{ $other->name }}">
                        @endif
                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $other->name }}</h5>
                            <a href="{{ route('partners.show', $other->slug) }}" class="btn btn-outline-primary btn-sm mt-2">Voir plus</a>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
