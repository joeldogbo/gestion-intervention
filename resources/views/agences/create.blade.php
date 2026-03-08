{{-- Ce fichier représente agences/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Nouvelle agence')
@section('page-title', 'Créer une nouvelle agence')
@section('page-subtitle', 'Ajout d\'une agence Moov Africa CI')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                {{-- En-tête de la carte --}}
                <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                    <div class="icon-circle bg-success-light">
                        <i class="bi bi-plus-circle text-success"></i>
                    </div>
                    <h5 class="fw-semibold text-blue mb-0">Nouvelle agence</h5>
                    <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">Création</span>
                </div>

                {{-- Corps du formulaire --}}
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('agences.store') }}">
                        @csrf

                        {{-- Message d'information --}}
                        <div class="alert bg-blue-light text-blue d-flex align-items-center gap-2 mb-4 border-0"
                            style="border-radius: 12px;">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div class="small">Les champs marqués d'un <span class="text-danger">*</span> sont obligatoires
                            </div>
                        </div>

                        {{-- Nom de l'agence --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-blue">
                                <i class="bi bi-building me-1 text-orange"></i>
                                Nom de l'agence <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nom"
                                class="form-control form-control-moov @error('nom') is-invalid @enderror"
                                value="{{ old('nom') }}" placeholder="Ex: Agence Abidjan Plateau" required>
                            @error('nom')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text mt-1">
                                <i class="bi bi-info-circle me-1 text-blue"></i>
                                Nom officiel de l'agence tel qu'enregistré
                            </div>
                        </div>

                        {{-- Adresse --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-blue">
                                <i class="bi bi-geo-alt me-1 text-orange"></i>
                                Adresse <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="adresse"
                                class="form-control form-control-moov @error('adresse') is-invalid @enderror"
                                value="{{ old('adresse') }}" placeholder="Ex: Av. Botreau Roussel, Plateau" required>
                            @error('adresse')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text mt-1">
                                <i class="bi bi-info-circle me-1 text-blue"></i>
                                Adresse physique complète pour localisation
                            </div>
                        </div>

                        {{-- Ville --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold text-blue">
                                <i class="bi bi-pin-map me-1 text-orange"></i>
                                Ville <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="ville"
                                class="form-control form-control-moov @error('ville') is-invalid @enderror"
                                value="{{ old('ville') }}" placeholder="Ex: Abidjan" required>
                            @error('ville')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text mt-1">
                                <i class="bi bi-info-circle me-1 text-blue"></i>
                                Ville de rattachement de l'agence
                            </div>
                        </div>

                        {{-- Informations complémentaires (optionnel) --}}
                        <div class="mb-4 p-3 bg-light rounded-3" style="background-color: var(--moov-light) !important;">
                            <div class="d-flex align-items-start gap-3">
                                <div class="mt-1">
                                    <i class="bi bi-info-circle-fill text-orange"></i>
                                </div>
                                <div>
                                    <h6 class="small fw-bold text-blue mb-1">À savoir</h6>
                                    <p class="small text-secondary mb-0">
                                        L'agence sera immédiatement disponible pour l'affectation des tickets et la création
                                        d'utilisateurs.
                                        Vous pourrez modifier ses informations ultérieurement.
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-moov px-4">
                                <i class="bi bi-save me-2"></i>
                                Créer l'agence
                            </button>
                            <a href="{{ route('agences.index') }}" class="btn btn-outline-secondary px-4"
                                style="border-width: 1.5px;">
                                <i class="bi bi-x me-2"></i>
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Carte d'aide contextuelle --}}
            <div class="mt-4 p-3 bg-white rounded-3 shadow-sm" style="border-left: 4px solid var(--moov-orange);">
                <div class="d-flex align-items-start gap-3">
                    <div class="icon-circle bg-orange-light" style="width: 36px; height: 36px;">
                        <i class="bi bi-question-circle text-orange"></i>
                    </div>
                    <div>
                        <h6 class="small fw-bold text-blue mb-1">Besoin d'aide ?</h6>
                        <p class="small text-secondary mb-0">
                            Pour toute question concernant la création d'agences,
                            <a href="#" class="text-orange text-decoration-none">contactez le support</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        /* Styles spécifiques pour le formulaire de création d'agence */
        .form-control-moov {
            border: 1.5px solid var(--moov-gray);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            background-color: var(--moov-white);
            transition: all 0.2s ease;
        }

        .form-control-moov:focus {
            border-color: var(--moov-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.1);
            outline: none;
        }

        .form-control-moov.is-invalid {
            border-color: #dc3545;
            background-image: none;
        }

        .form-control-moov.is-invalid:focus {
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
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--orange-light);
        }

        .bg-success-light {
            background-color: rgba(25, 135, 84, 0.1);
        }

        .text-blue {
            color: var(--moov-blue);
        }

        .text-orange {
            color: var(--moov-orange);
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
    </style>
@endpush
