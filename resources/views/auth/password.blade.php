@extends('layouts.auth')

@section('title', 'Mot de passe oublié')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-header bg-warning text-dark text-center fw-bold">
                    Réinitialiser votre mot de passe
                </div>

                <div class="card-body p-4">

                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            Adresse e-mail invalide ou non reconnue.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label" for="email">Adresse e-mail</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required
                                   autocomplete="email">

                            @error('email')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-warning w-100">
                            Envoyer le lien de réinitialisation
                        </button>
                    </form>

                </div>

                <div class="card-footer text-center text-muted">
                    <a href="{{ route('login') }}" class="text-decoration-none">Retour à la connexion</a>
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
