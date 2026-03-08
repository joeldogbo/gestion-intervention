@extends('layouts.app')

@section('title', 'Nouvel utilisateur')
@section('page-title', 'Créer un utilisateur')
@section('page-subtitle', 'Ajout d\'un utilisateur au système')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                {{-- En-tête de la carte --}}
                <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                    <div class="icon-circle bg-orange-light">
                        <i class="bi bi-person-plus text-orange"></i>
                    </div>
                    <h5 class="fw-semibold text-blue mb-0">Nouvel utilisateur</h5>
                    <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">Création</span>
                </div>

                {{-- Corps du formulaire --}}
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('users.store') }}">
                        @csrf

                        {{-- Message d'information --}}
                        <div class="alert bg-blue-light text-blue d-flex align-items-center gap-2 mb-4 border-0 rounded-3">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div class="small">Les champs marqués d'un <span class="text-danger">*</span> sont obligatoires
                            </div>
                        </div>

                        {{-- Ligne 1: Nom complet et Email --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-blue">
                                    <i class="bi bi-person me-1 text-orange"></i>
                                    Nom complet <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="name"
                                    class="form-control form-control-moov @error('name') is-invalid @enderror"
                                    value="{{ old('name') }}" placeholder="Ex: Jean Kouassi" required>
                                @error('name')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-blue">
                                    <i class="bi bi-envelope me-1 text-orange"></i>
                                    Email <span class="text-danger">*</span>
                                </label>
                                <input type="email" name="email"
                                    class="form-control form-control-moov @error('email') is-invalid @enderror"
                                    value="{{ old('email') }}" placeholder="Ex: jean.kouassi@moov.ci" required>
                                @error('email')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Ligne 2: Mot de passe et Confirmation --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-blue">
                                    <i class="bi bi-lock me-1 text-orange"></i>
                                    Mot de passe <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password"
                                    class="form-control form-control-moov @error('password') is-invalid @enderror"
                                    placeholder="••••••••" required>
                                @error('password')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text mt-1">
                                    <i class="bi bi-info-circle me-1 text-blue"></i>
                                    Minimum 8 caractères
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-blue">
                                    <i class="bi bi-lock-fill me-1 text-orange"></i>
                                    Confirmer mot de passe <span class="text-danger">*</span>
                                </label>
                                <input type="password" name="password_confirmation" class="form-control form-control-moov"
                                    placeholder="••••••••" required>
                            </div>
                        </div>

                        {{-- Ligne 3: Rôle et Agence --}}
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-blue">
                                    <i class="bi bi-shield me-1 text-orange"></i>
                                    Rôle <span class="text-danger">*</span>
                                </label>
                                <select name="role"
                                    class="form-select form-select-moov @error('role') is-invalid @enderror" required>
                                    <option value="" selected disabled>Choisir un rôle...</option>
                                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrateur
                                    </option>
                                    <option value="technicien" {{ old('role') === 'technicien' ? 'selected' : '' }}>
                                        Technicien</option>
                                    <option value="client" {{ old('role') === 'client' ? 'selected' : '' }}>Client
                                    </option>
                                </select>
                                @error('role')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-blue">
                                    <i class="bi bi-building me-1 text-orange"></i>
                                    Agence <span class="text-danger">*</span>
                                </label>
                                <select name="agence_id"
                                    class="form-select form-select-moov @error('agence_id') is-invalid @enderror" required>
                                    <option value="" selected disabled>Choisir une agence...</option>
                                    @foreach ($agences as $agence)
                                        <option value="{{ $agence->id }}"
                                            {{ old('agence_id') == $agence->id ? 'selected' : '' }}>
                                            {{ $agence->nom }} ({{ $agence->ville }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('agence_id')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        {{-- Ligne 4: Téléphone (optionnel) --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold text-blue">
                                    <i class="bi bi-telephone me-1 text-orange"></i>
                                    Téléphone
                                </label>
                                <input type="text" name="telephone" class="form-control form-control-moov"
                                    value="{{ old('telephone') }}" placeholder="Ex: +225 07 XX XX XX">
                                <div class="form-text mt-1">
                                    <i class="bi bi-info-circle me-1 text-blue"></i>
                                    Optionnel, format international
                                </div>
                            </div>
                        </div>

                        {{-- Informations complémentaires --}}
                        <div class="mb-4 p-3 bg-light rounded-3">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-info-circle-fill text-orange fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="small fw-bold text-blue mb-1">Rôles et permissions</h6>
                                    <ul class="small text-secondary mb-0 ps-3">
                                        <li><span class="fw-medium text-blue">Administrateur</span> : Accès complet à toutes
                                            les fonctionnalités</li>
                                        <li><span class="fw-medium text-blue">Technicien</span> : Gestion des tickets et
                                            interventions</li>
                                        <li><span class="fw-medium text-blue">Client</span> : Création et suivi des
                                            tickets</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-moov px-4">
                                <i class="bi bi-person-plus me-2"></i>
                                Créer l'utilisateur
                            </button>
                            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-x me-2"></i>
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Carte d'aide contextuelle --}}
            <div class="mt-4 p-3 bg-white rounded-3 shadow-sm border-start"
                style="border-left-color: var(--moov-orange) !important; border-left-width: 4px;">
                <div class="d-flex gap-3">
                    <div class="icon-circle bg-orange-light flex-shrink-0">
                        <i class="bi bi-question-circle text-orange"></i>
                    </div>
                    <div>
                        <h6 class="small fw-bold text-blue mb-1">À propos des utilisateurs</h6>
                        <p class="small text-secondary mb-0">
                            Les utilisateurs recevront un email de confirmation avec leurs identifiants de connexion.
                            Ils pourront modifier leur mot de passe après leur première connexion.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        /* Styles spécifiques pour le formulaire de création d'utilisateur */
        .form-control-moov,
        .form-select-moov {
            border: 1.5px solid var(--moov-gray);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            background-color: var(--moov-white);
            transition: all 0.2s ease;
        }

        .form-control-moov:focus,
        .form-select-moov:focus {
            border-color: var(--moov-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.1);
            outline: none;
        }

        .form-control-moov.is-invalid,
        .form-select-moov.is-invalid {
            border-color: #dc3545;
            background-image: none;
        }

        .form-control-moov.is-invalid:focus,
        .form-select-moov.is-invalid:focus {
            border-color: #dc3545;
            box-shadow: 0 0 0 4px rgba(220, 53, 69, 0.1);
        }

        .form-label {
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-text {
            font-size: 0.75rem;
            color: var(--moov-text-light);
            margin-top: 4px;
        }

        .icon-circle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bg-orange-light {
            background-color: rgba(255, 107, 0, 0.1);
        }

        .bg-blue-light {
            background-color: rgba(0, 51, 160, 0.05);
        }

        .text-blue {
            color: var(--moov-blue) !important;
        }

        .text-orange {
            color: var(--moov-orange) !important;
        }

        .border-start {
            border-left-style: solid !important;
        }

        /* Animation d'apparition */
        .card {
            animation: fadeInUp 0.4s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Style pour les placeholders */
        ::placeholder {
            color: var(--moov-text-light);
            opacity: 0.5;
        }

        /* Style pour les selects */
        select.form-select-moov {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%230033A0' class='bi bi-chevron-down' viewBox='0 0 16 16'%3E%3Cpath fill-rule='evenodd' d='M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
            padding-right: 48px;
        }
    </style>
@endpush
