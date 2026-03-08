@extends('layouts.auth')
@section('title', 'Connexion')

@section('content')

    <h5 class="fw-bold mb-1">Connexion</h5>
    <p class="text-muted small mb-4">Bienvenue ! Veuillez vous identifier.</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @if (session('status'))
        <div class="alert alert-success py-2 small">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold small">Adresse email</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="votre@email.com" required autofocus>
            </div>
            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small">Mot de passe</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                    placeholder="Minimum 8 caractères" required>
            </div>
            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label for="remember" class="form-check-label small">Se souvenir de moi</label>
            </div>
            <div class="text-end mb-3">
                <a href="{{ route('password.request') }}" class="small text-decoration-none fw-medium"
                    style="color:var(--moov-orange, #FF6B00);">
                    <i class="bi bi-question-circle me-1"></i>Mot de passe oublié ?
                </a>
            </div>
        </div>

        <button type="submit" class="btn btn-moov w-100 mb-3">
            <i class="bi bi-box-arrow-in-right me-1"></i>Se connecter
        </button>

        <div class="text-center">
            <small class="text-muted">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color:#FF6B00;">
                    S'inscrire
                </a>
            </small>
        </div>
    </form>

    {{-- Comptes de démo --}}
    <hr class="mt-4">
    <div class="bg-light rounded p-3">
        <small class="fw-bold text-muted d-block mb-2">
            <i class="bi bi-info-circle me-1"></i>Comptes de démonstration :
        </small>
        <div class="row g-1" style="font-size:0.75rem;">
            <div class="col-4 text-center">
                <div class="p-1 rounded" style="background:#fff;border:1px solid #dee2e6;">
                    <strong>Admin</strong><br>
                    <span class="text-muted">admin@moov-africa.ci</span>
                </div>
            </div>
            <div class="col-4 text-center">
                <div class="p-1 rounded" style="background:#fff;border:1px solid #dee2e6;">
                    <strong>Tech</strong><br>
                    <span class="text-muted">yves.konan@<br>moov-africa.ci</span>
                </div>
            </div>
            <div class="col-4 text-center">
                <div class="p-1 rounded" style="background:#fff;border:1px solid #dee2e6;">
                    <strong>User</strong><br>
                    <span class="text-muted">adjoua.kouassi@<br>gmail.com</span>
                </div>
            </div>
        </div>
        <p class="text-center text-muted mb-0 mt-2" style="font-size:0.72rem;">
            Mot de passe : <code>password</code>
        </p>
    </div>

@endsection
