@extends('layouts.app')

@section('content')
<div class="container flex-grow-1 d-flex align-items-center justify-content-center py-5">
    <div class="w-100" style="max-width: 480px;">
        
        <div class="text-center mb-4">
            <h2 class="fw-bolder">Créer un compte</h2>
            <p class="text-white">Commencez à construire votre marque personnelle.</p>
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

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Nom complet</label>
                        <input type="text" name="name" class="form-control form-control-lg bg-light border-0 text-dark" placeholder="Jean Dupont" value="{{ old('name') }}" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Adresse email</label>
                        <input type="email" name="email" class="form-control form-control-lg bg-light border-0 text-dark" placeholder="nom@exemple.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Mot de passe</label>
                        <input type="password" name="password" class="form-control form-control-lg bg-light border-0 text-dark" placeholder="••••••••" required minlength="8">
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 mb-3 rounded-pill fw-semibold">Créer mon compte</button>
                </form>

                <div class="text-center mt-4">
                    <span class="text-white small">Vous avez déjà un compte ?</span>
                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold text-accent small ms-1">Se connecter</a>
                </div>
            </div>
        </div>
        
    </div>
</div>
@endsection
