@extends('layouts.app')
@section('title', auth()->user()->isClient() ? 'Nouvelle demande' : 'Nouveau ticket')
@section('page-title', auth()->user()->isClient() ? 'Soumettre une demande' : 'Créer un ticket')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">

            @if (auth()->user()->isClient())
                {{-- ===== FORMULAIRE CLIENT ===== --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <h5 class="fw-semibold mb-1">📋 Nouvelle demande d'assistance</h5>
                        <p class="text-muted small mb-0">Décrivez votre problème, nos équipes vous répondront rapidement.</p>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('tickets.store') }}">
                            @csrf

                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    Quel est votre problème ? <span class="text-danger">*</span>
                                </label>
                                <div class="row g-2">
                                    @php
                                        $categories = [
                                            'reseau' => [
                                                'icon' => 'bi-reception-0',
                                                'label' => 'Réseau / Signal',
                                                'desc' => 'Pas de signal, appels coupés',
                                            ],
                                            'recharge' => [
                                                'icon' => 'bi-credit-card',
                                                'label' => 'Recharge / Solde',
                                                'desc' => 'Problème de recharge ou crédit',
                                            ],
                                            'internet' => [
                                                'icon' => 'bi-wifi-off',
                                                'label' => 'Internet mobile',
                                                'desc' => 'Connexion lente ou indisponible',
                                            ],
                                            'facturation' => [
                                                'icon' => 'bi-receipt',
                                                'label' => 'Facturation',
                                                'desc' => 'Erreur sur ma facture',
                                            ],
                                            'portabilite' => [
                                                'icon' => 'bi-phone-flip',
                                                'label' => 'Portabilité',
                                                'desc' => 'Changer d\'opérateur en gardant mon numéro',
                                            ],
                                            'autre' => [
                                                'icon' => 'bi-question-circle',
                                                'label' => 'Autre demande',
                                                'desc' => 'Une autre question',
                                            ],
                                        ];
                                    @endphp
                                    @foreach ($categories as $key => $cat)
                                        <div class="col-6 col-md-4">
                                            <input type="radio" name="categorie" id="cat_{{ $key }}"
                                                value="{{ $key }}" class="d-none categorie-radio"
                                                {{ old('categorie') === $key ? 'checked' : '' }}>
                                            <label for="cat_{{ $key }}"
                                                class="categorie-card w-100 text-center p-3 rounded-3 border cursor-pointer"
                                                style="cursor:pointer;">
                                                <i class="bi {{ $cat['icon'] }} d-block fs-3 mb-1"></i>
                                                <div class="fw-semibold small">{{ $cat['label'] }}</div>
                                                <div class="text-muted" style="font-size:0.72rem;">{{ $cat['desc'] }}</div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('categorie')
                                    <div class="text-danger small mt-1"><i
                                            class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Résumé du problème <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="titre"
                                    class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre') }}"
                                    placeholder="Ex: Impossible de recharger mon crédit depuis ce matin" required>
                                @error('titre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">
                                    Description détaillée <span class="text-danger">*</span>
                                </label>
                                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Décrivez votre problème en détail. Précisez depuis quand, sur quel appareil, ce que vous avez déjà essayé..."
                                    required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label class="form-label fw-bold">
                                    Votre agence / ville <span class="text-danger">*</span>
                                </label>
                                <select name="agence_id" class="form-select @error('agence_id') is-invalid @enderror"
                                    required>
                                    <option value="">Sélectionner votre ville...</option>
                                    @foreach ($agences as $agence)
                                        <option value="{{ $agence->id }}"
                                            {{ old('agence_id', auth()->user()->agence_id) == $agence->id ? 'selected' : '' }}>
                                            {{ $agence->ville }} — {{ $agence->nom }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('agence_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-moov">
                                    <i class="bi bi-send me-1"></i>Envoyer ma demande
                                </button>
                                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            @else
                {{-- ===== FORMULAIRE INTERNE (admin/technicien) ===== --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3 px-4">
                        <h5 class="fw-semibold mb-0">Nouveau ticket d'incident</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('tickets.store') }}">
                            @csrf

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Catégorie <span class="text-danger">*</span></label>
                                    <select name="categorie" class="form-select @error('categorie') is-invalid @enderror"
                                        required>
                                        <option value="">Choisir...</option>
                                        <option value="reseau" {{ old('categorie') === 'reseau' ? 'selected' : '' }}>📶
                                            Réseau / Signal</option>
                                        <option value="recharge" {{ old('categorie') === 'recharge' ? 'selected' : '' }}>💳
                                            Recharge / Solde</option>
                                        <option value="internet" {{ old('categorie') === 'internet' ? 'selected' : '' }}>🌐
                                            Internet mobile</option>
                                        <option value="facturation" {{ old('categorie') === 'facturation' ? 'selected' : '' }}>
                                            🧾 Facturation</option>
                                        <option value="portabilite" {{ old('categorie') === 'portabilite' ? 'selected' : '' }}>
                                            📱 Portabilité</option>
                                        <option value="autre" {{ old('categorie') === 'autre' ? 'selected' : '' }}>❓
                                            Autre</option>
                                    </select>
                                    @error('categorie')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Priorité <span class="text-danger">*</span></label>
                                    <select name="priorite" class="form-select @error('priorite') is-invalid @enderror"
                                        required>
                                        <option value="">Choisir...</option>
                                        <option value="faible" {{ old('priorite') === 'faible' ? 'selected' : '' }}>🟢 Faible
                                        </option>
                                        <option value="moyen" {{ old('priorite') === 'moyen' ? 'selected' : '' }}>🔵 Moyen
                                        </option>
                                        <option value="urgent" {{ old('priorite') === 'urgent' ? 'selected' : '' }}>🟡 Urgent
                                        </option>
                                        <option value="critique" {{ old('priorite') === 'critique' ? 'selected' : '' }}>🔴
                                            Critique</option>
                                    </select>
                                    @error('priorite')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Titre <span class="text-danger">*</span></label>
                                <input type="text" name="titre"
                                    class="form-control @error('titre') is-invalid @enderror" value="{{ old('titre') }}"
                                    required>
                                @error('titre')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                                <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">Agence <span class="text-danger">*</span></label>
                                    <select name="agence_id" class="form-select @error('agence_id') is-invalid @enderror"
                                        required>
                                        <option value="">Choisir...</option>
                                        @foreach ($agences as $agence)
                                            <option value="{{ $agence->id }}"
                                                {{ old('agence_id') == $agence->id ? 'selected' : '' }}>
                                                {{ $agence->nom }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agence_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                @if (auth()->user()->isAdmin())
                                    <div class="col-md-6">
                                        <label class="form-label fw-bold">Technicien assigné</label>
                                        <select name="technicien_id" class="form-select">
                                            <option value="">— Non assigné —</option>
                                            @foreach ($techniciens as $tech)
                                                <option value="{{ $tech->id }}"
                                                    {{ old('technicien_id') == $tech->id ? 'selected' : '' }}>
                                                    {{ $tech->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-moov">
                                    <i class="bi bi-save me-1"></i>Créer le ticket
                                </button>
                                <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary">Annuler</a>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

        </div>
    </div>
@endsection

@push('styles')
    <style>
        .categorie-card {
            border: 2px solid #e9ecef !important;
            transition: all 0.2s;
            background: #fff;
        }

        .categorie-card:hover {
            border-color: var(--moov-orange) !important;
            background: rgba(255, 107, 0, 0.04);
        }

        .categorie-radio:checked+.categorie-card {
            border-color: var(--moov-orange) !important;
            background: rgba(255, 107, 0, 0.08);
            color: var(--moov-orange);
        }
    </style>
@endpush
