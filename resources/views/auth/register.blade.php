@extends('layouts.auth')
@section('title', 'Créer un compte client')

@section('content')

    <h5 class="fw-bold mb-1">Créer mon espace client</h5>
    <p class="text-muted small mb-4">Accédez à vos demandes d'assistance 24h/24.</p>

    @if ($errors->any())
        <div class="alert alert-danger py-2 small">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold small">Nom complet <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-person"></i></span>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}"
                    placeholder="Prénom et Nom" required autofocus>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small">Email <span class="text-danger">*</span></label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}"
                    placeholder="votre@email.com" required>
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-6">
                <label class="form-label fw-bold small">Numéro Moov</label>
                <input type="text" name="numero_moov" class="form-control" value="{{ old('numero_moov') }}"
                    placeholder="01XXXXXXXX">
            </div>
            <div class="col-6">
                <label class="form-label fw-bold small">Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}"
                    placeholder="07XXXXXXXX">
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small">Type de compte <span class="text-danger">*</span></label>
            <select name="type_contrat" class="form-select" required>
                <option value="">Choisir...</option>
                <option value="prepaye" {{ old('type_contrat') === 'prepaye' ? 'selected' : '' }}>📱 Prépayé</option>
                <option value="postpaye" {{ old('type_contrat') === 'postpaye' ? 'selected' : '' }}>📄 Postpayé</option>
                <option value="entreprise" {{ old('type_contrat') === 'entreprise' ? 'selected' : '' }}>🏢 Entreprise</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small">Votre ville / Agence <span class="text-danger">*</span></label>
            <select name="agence_id" class="form-select" required>
                <option value="">Choisir votre ville...</option>
                @foreach ($agences as $agence)
                    <option value="{{ $agence->id }}" {{ old('agence_id') == $agence->id ? 'selected' : '' }}>
                        {{ $agence->ville }} — {{ $agence->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold small">Mot de passe <span class="text-danger">*</span></label>
            <input type="password" name="password" class="form-control" placeholder="Minimum 8 caractères" required>
        </div>

        <div class="mb-4">
            <label class="form-label fw-bold small">Confirmer le mot de passe <span class="text-danger">*</span></label>
            <input type="password" name="password_confirmation" class="form-control" placeholder="Répéter le mot de passe"
                required>
        </div>

        <button type="submit" class="btn btn-moov w-100 mb-3">
            <i class="bi bi-person-plus me-1"></i>Créer mon compte
        </button>

        <div class="text-center">
            <small class="text-muted">
                Déjà client ?
                <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color:#FF6B00;">
                    Se connecter
                </a>
            </small>
        </div>
    </form>
@endsection
