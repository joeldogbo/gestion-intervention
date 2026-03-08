@extends('layouts.auth')
@section('title', 'Nouveau mot de passe')

@section('content')

<div class="text-center mb-4">
    <div style="width:64px;height:64px;border-radius:20px;background:rgba(255,107,0,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
        <i class="bi bi-shield-lock-fill text-orange fs-3"></i>
    </div>
    <h5 class="fw-bold mb-1">Nouveau mot de passe</h5>
    <p class="text-muted small mb-0">Choisissez un mot de passe sécurisé pour votre compte.</p>
</div>

@if($errors->any())
    <div class="alert alert-danger py-2 small mb-3">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
    </div>
@endif

<form method="POST" action="{{ route('password.store') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $request->route('token') }}">

    <div class="mb-3">
        <label class="form-label fw-bold small">Adresse email <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $request->email) }}"
                   placeholder="votre@email.com"
                   required autofocus>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-bold small">Nouveau mot de passe <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Minimum 8 caractères" required>
            <button type="button" class="btn btn-outline-secondary" id="togglePwd">
                <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-bold small">Confirmer le mot de passe <span class="text-danger">*</span></label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
            <input type="password" name="password_confirmation"
                   class="form-control"
                   placeholder="Répéter le mot de passe" required>
        </div>
    </div>

    <div class="alert alert-light border rounded-3 mb-4 p-3">
        <p class="small text-secondary mb-2 fw-semibold">Critères de sécurité :</p>
        <div class="row g-1">
            <div class="col-6"><span class="small text-secondary"><i class="bi bi-check2 text-orange me-1"></i>8 caractères minimum</span></div>
            <div class="col-6"><span class="small text-secondary"><i class="bi bi-check2 text-orange me-1"></i>Au moins une lettre</span></div>
            <div class="col-6"><span class="small text-secondary"><i class="bi bi-check2 text-orange me-1"></i>Au moins un chiffre</span></div>
        </div>
    </div>

    <button type="submit" class="btn btn-moov w-100 mb-3">
        <i class="bi bi-shield-check me-1"></i>Réinitialiser le mot de passe
    </button>

    <div class="text-center">
        <a href="{{ route('login') }}" class="small text-decoration-none fw-medium" style="color:var(--moov-orange, #FF6B00);">
            <i class="bi bi-arrow-left me-1"></i>Retour à la connexion
        </a>
    </div>
</form>

@endsection

@push('scripts')
<script>
document.getElementById('togglePwd').addEventListener('click', function() {
    const input = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
});
</script>
@endpush
