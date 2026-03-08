@extends('layouts.auth')
@section('title', 'Mot de passe oublié')

@section('content')

<div class="text-center mb-4">
    <div style="width:64px;height:64px;border-radius:20px;background:rgba(255,107,0,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="bi bi-lock-fill text-orange fs-3"></i>
    </div>
    <h5 class="fw-bold mb-1">Mot de passe oublié ?</h5>
    <p class="text-muted small mb-0">Saisissez votre email, nous vous enverrons un lien pour réinitialiser votre mot de passe.</p>
</div>

@if(session('status'))
    <div class="alert alert-success border-0 rounded-3 d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i>
        {{ session('status') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger py-2 small mb-3">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-4">
        <label class="form-label fw-bold small">Adresse email <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}"
                   placeholder="votre@email.com"
                   required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <button type="submit" class="btn btn-moov w-100 mb-3">
        <i class="bi bi-send me-1"></i>Envoyer le lien de réinitialisation
    </button>

    <div class="text-center">
        <a href="{{ route('login') }}" class="small text-decoration-none fw-medium" style="color:var(--moov-orange, #FF6B00);">
            <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
        </a>
    </div>
</form>

@endsection
