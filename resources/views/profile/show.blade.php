@extends('layouts.app')
@section('title', 'Mon profil')
@section('page-title', 'Mon profil')
@section('page-subtitle', $user->role_label . ' · Membre depuis ' . $user->created_at->format('d/m/Y'))

@section('content')

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-check-circle-fill fs-5"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('success_password'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4">
        <i class="bi bi-shield-check fs-5"></i>
        {{ session('success_password') }}
    </div>
@endif

<div class="row g-4">

    {{-- ===== COLONNE GAUCHE : Identité + Stats ===== --}}
    <div class="col-lg-4">

        {{-- Carte identité --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4 text-center">
                <div class="profile-avatar mx-auto mb-3"
                     style="width:90px;height:90px;border-radius:50%;background:linear-gradient(135deg,var(--moov-orange),#ff8c3a);display:flex;align-items:center;justify-content:center;">
                    <span style="font-size:2rem;font-weight:700;color:white;">
                        {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                </div>
                <h5 class="fw-bold text-blue mb-1">{{ $user->name }}</h5>
                <p class="text-secondary small mb-2">{{ $user->email }}</p>
                <span class="badge rounded-pill px-3 py-2
                    @if($user->isAdmin()) bg-danger
                    @elseif($user->isTechnicien()) bg-info text-dark
                    @else bg-orange text-white
                    @endif">
                    <i class="bi @if($user->isAdmin()) bi-shield-fill @elseif($user->isTechnicien()) bi-wrench-adjustable @else bi-person-fill @endif me-1"></i>
                    {{ $user->role_label }}
                </span>

                @if($user->agence)
                    <div class="mt-3 p-3 bg-light rounded-3 text-start">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-building text-orange"></i>
                            <div>
                                <div class="fw-semibold small">{{ $user->agence->nom }}</div>
                                <div class="text-secondary" style="font-size:0.78rem;">{{ $user->agence->ville }}</div>
                            </div>
                        </div>
                    </div>
                @endif

                @if($user->telephone)
                    <div class="mt-2 d-flex align-items-center justify-content-center gap-2 text-secondary small">
                        <i class="bi bi-telephone text-orange"></i>
                        {{ $user->telephone }}
                    </div>
                @endif

                @if($user->isClient() && $user->numero_moov)
                    <div class="mt-1 d-flex align-items-center justify-content-center gap-2 text-secondary small">
                        <i class="bi bi-sim text-orange"></i>
                        Moov : {{ $user->numero_moov }}
                    </div>
                @endif

                @if($user->isClient() && $user->type_contrat)
                    <div class="mt-1">
                        <span class="badge bg-orange-light text-orange rounded-pill px-2 py-1" style="font-size:0.7rem;">
                            {{ $user->type_contrat_label }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Statistiques --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 px-4">
                <h6 class="fw-semibold text-blue mb-0">
                    <i class="bi bi-bar-chart text-orange me-2"></i>Statistiques
                </h6>
            </div>
            <div class="card-body p-4">
                @if($user->isAdmin())
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">Tickets total</span>
                        <span class="fw-bold text-blue">{{ $stats['tickets_total'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">Tickets ouverts</span>
                        <span class="fw-bold text-warning">{{ $stats['tickets_ouverts'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2">
                        <span class="text-secondary small">Tickets résolus</span>
                        <span class="fw-bold text-success">{{ $stats['tickets_resolus'] }}</span>
                    </div>

                @elseif($user->isTechnicien())
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">Tickets assignés</span>
                        <span class="fw-bold text-blue">{{ $stats['tickets_assignes'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">En cours</span>
                        <span class="fw-bold text-warning">{{ $stats['tickets_en_cours'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">Résolus</span>
                        <span class="fw-bold text-success">{{ $stats['tickets_resolus'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2">
                        <span class="text-secondary small">Interventions</span>
                        <span class="fw-bold text-orange">{{ $stats['interventions'] }}</span>
                    </div>

                @else
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">Mes demandes</span>
                        <span class="fw-bold text-blue">{{ $stats['tickets_total'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">En cours</span>
                        <span class="fw-bold text-warning">{{ $stats['tickets_ouverts'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary small">Résolues</span>
                        <span class="fw-bold text-success">{{ $stats['tickets_resolus'] }}</span>
                    </div>
                    <div class="stat-row d-flex justify-content-between py-2">
                        <span class="text-secondary small">Membre depuis</span>
                        <span class="fw-bold text-blue" style="font-size:0.85rem;">{{ $stats['membre_depuis'] }}</span>
                    </div>
                @endif
            </div>
        </div>

    </div>

    {{-- ===== COLONNE DROITE : Formulaires ===== --}}
    <div class="col-lg-8">

        {{-- ---- Modifier les informations ---- --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-0 py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-circle bg-orange-light">
                        <i class="bi bi-person-gear text-orange"></i>
                    </div>
                    <h5 class="fw-semibold text-blue mb-0">Informations personnelles</h5>
                </div>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nom complet <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Email</label>
                            <input type="email" class="form-control bg-light"
                                   value="{{ $user->email }}" disabled>
                            <div class="form-text">L'email ne peut pas être modifié.</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Téléphone</label>
                            <input type="text" name="telephone"
                                   class="form-control @error('telephone') is-invalid @enderror"
                                   value="{{ old('telephone', $user->telephone) }}"
                                   placeholder="Ex: 07 XX XX XX XX">
                            @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        @if($user->isClient())
                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Numéro Moov</label>
                                <input type="text" name="numero_moov"
                                       class="form-control @error('numero_moov') is-invalid @enderror"
                                       value="{{ old('numero_moov', $user->numero_moov) }}"
                                       placeholder="01XXXXXXXX">
                                @error('numero_moov')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Type de compte <span class="text-danger">*</span></label>
                                <select name="type_contrat" class="form-select @error('type_contrat') is-invalid @enderror" required>
                                    <option value="prepaye"    {{ old('type_contrat', $user->type_contrat) === 'prepaye'    ? 'selected' : '' }}>📱 Prépayé</option>
                                    <option value="postpaye"   {{ old('type_contrat', $user->type_contrat) === 'postpaye'   ? 'selected' : '' }}>📄 Postpayé</option>
                                    <option value="entreprise" {{ old('type_contrat', $user->type_contrat) === 'entreprise' ? 'selected' : '' }}>🏢 Entreprise</option>
                                </select>
                                @error('type_contrat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold small">Agence / Ville <span class="text-danger">*</span></label>
                                <select name="agence_id" class="form-select @error('agence_id') is-invalid @enderror" required>
                                    @foreach(\App\Models\Agence::orderBy('ville')->get() as $agence)
                                        <option value="{{ $agence->id }}"
                                            {{ old('agence_id', $user->agence_id) == $agence->id ? 'selected' : '' }}>
                                            {{ $agence->ville }} — {{ $agence->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('agence_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        @endif
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-moov">
                            <i class="bi bi-save me-1"></i>Enregistrer les modifications
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- ---- Changer le mot de passe ---- --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-circle bg-orange-light">
                        <i class="bi bi-shield-lock text-orange"></i>
                    </div>
                    <h5 class="fw-semibold text-blue mb-0">Changer le mot de passe</h5>
                </div>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small">Mot de passe actuel <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="current_password" id="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Votre mot de passe actuel" required>
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="current_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('current_password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Nouveau mot de passe <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password" id="new_password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimum 8 caractères" required>
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="new_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Confirmer le mot de passe <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <input type="password" name="password_confirmation" id="confirm_password"
                                       class="form-control"
                                       placeholder="Répéter le mot de passe" required>
                                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="confirm_password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-light border rounded-3 mt-3 mb-0 p-3">
                        <p class="small text-secondary mb-1 fw-semibold">Le mot de passe doit contenir :</p>
                        <div class="row g-1">
                            <div class="col-6"><span class="small text-secondary"><i class="bi bi-check text-orange me-1"></i>Au moins 8 caractères</span></div>
                            <div class="col-6"><span class="small text-secondary"><i class="bi bi-check text-orange me-1"></i>Au moins une lettre</span></div>
                            <div class="col-6"><span class="small text-secondary"><i class="bi bi-check text-orange me-1"></i>Au moins un chiffre</span></div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-outline-orange">
                            <i class="bi bi-shield-check me-1"></i>Modifier le mot de passe
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

@endsection

@push('styles')
<style>
    .text-orange  { color: var(--moov-orange) !important; }
    .text-blue    { color: var(--moov-blue) !important; }
    .bg-orange-light { background-color: rgba(255,107,0,0.1); }
    .icon-circle  { width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center; }
    .icon-circle i { font-size:1.1rem; }
    .btn-outline-orange {
        color: var(--moov-orange); border: 1.5px solid var(--moov-orange);
        border-radius: 10px; padding: 8px 20px; font-weight: 500; transition: all .2s;
    }
    .btn-outline-orange:hover { background: var(--moov-orange); color: white; }
    .stat-row { border-color: var(--moov-gray, #f0f0f0) !important; }
</style>
@endpush

@push('scripts')
<script>
// Toggle affichage mot de passe
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', function () {
        const input = document.getElementById(this.dataset.target);
        const icon  = this.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    });
});
</script>
@endpush
