@extends('layouts.app')

@section('content')
<div class="container flex-grow-1 d-flex align-items-center justify-content-center py-5">
    <div class="w-100" style="max-width: 420px;">
        
        <div class="text-center mb-4">
            <div class="d-inline-flex align-items-center justify-content-center bg-white border rounded-3 p-3 mb-3 shadow-sm">
                <i class="bi bi-layers-fill text-accent fs-3 lh-1"></i>
            </div>
            <h2 class="fw-bolder">Bon retour</h2>
            <p class="text-white">Connectez-vous à votre espace personnel.</p>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-2 p-md-4">
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 small py-2 mb-4 border-0 bg-danger bg-opacity-10 text-danger">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Adresse email</label>
                        <input type="email" name="email" class="form-control form-control-lg bg-light border-0 text-dark" placeholder="nom@exemple.com" value="{{ old('email') }}" required autofocus>
                    </div>

                    <div class="mb-4">
                        <label class="form-label d-flex justify-content-between">
                            Mot de passe
                        </label>
                        <input type="password" name="password" class="form-control form-control-lg bg-light border-0 text-dark" placeholder="••••••••" required>
                    </div>

                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-white small" for="remember">
                                Se souvenir de moi
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3 rounded-pill fw-semibold">Se connecter</button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-white small">Pas encore de compte ?</span>
                    <a href="{{ route('register') }}" class="text-decoration-none fw-semibold text-accent small ms-1">Créer un compte</a>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
