@extends('layouts.app')

@section('title', 'Modifier ' . $ticket->numero)
@section('page-title', 'Modifier le ticket')
@section('page-subtitle', $ticket->numero . ' — ' . Str::limit($ticket->titre, 50))

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                {{-- En-tête de la carte --}}
                <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                    <div class="icon-circle bg-orange-light">
                        <i class="bi bi-pencil text-orange"></i>
                    </div>
                    <div>
                        <h5 class="fw-semibold text-blue mb-0">Modifier le ticket</h5>
                        <p class="small text-secondary mb-0 mt-1">{{ $ticket->numero }} ·
                            {{ Str::limit($ticket->titre, 60) }}</p>
                    </div>
                    <span class="badge bg-orange ms-auto px-3 py-2 text-white rounded-pill">
                        @switch($ticket->statut)
                            @case('nouveau')
                                Nouveau
                            @break

                            @case('en_cours')
                                En cours
                            @break

                            @case('resolu')
                                Résolu
                            @break

                            @case('clos')
                                Clos
                            @break

                            @default
                                {{ $ticket->statut_label }}
                        @endswitch
                    </span>
                </div>

                {{-- Corps du formulaire --}}
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                        @csrf @method('PUT')

                        {{-- Message d'information --}}
                        <div class="alert bg-blue-light text-blue d-flex align-items-center gap-2 mb-4 border-0 rounded-3">
                            <i class="bi bi-info-circle-fill fs-5"></i>
                            <div class="small">Les champs marqués d'un <span class="text-danger">*</span> sont obligatoires
                            </div>
                        </div>

                        {{-- Informations statiques du ticket --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3">
                                    <div class="small text-secondary text-uppercase mb-1">Créé par</div>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar-small">
                                            <i class="bi bi-person-fill text-orange"></i>
                                        </div>
                                        <div>
                                            <span class="fw-medium text-dark">{{ $ticket->client->name }}</span>
                                            <div class="small text-secondary">{{ $ticket->created_at->format('d/m/Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="p-3 bg-light rounded-3">
                                    <div class="small text-secondary text-uppercase mb-1">Dernière modification</div>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="user-avatar-small">
                                            <i class="bi bi-arrow-repeat text-orange"></i>
                                        </div>
                                        <div>
                                            <span
                                                class="fw-medium text-dark">{{ $ticket->updated_at->diffForHumans() }}</span>
                                            <div class="small text-secondary">{{ $ticket->updated_at->format('d/m/Y H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Titre --}}
                        <div class="mb-4">
                            <label for="titre" class="form-label fw-semibold text-blue">
                                <i class="bi bi-ticket me-1 text-orange"></i>
                                Titre <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="titre" id="titre"
                                class="form-control form-control-moov @error('titre') is-invalid @enderror"
                                value="{{ old('titre', $ticket->titre) }}" required>
                            @error('titre')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Description détaillée --}}
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold text-blue">
                                <i class="bi bi-chat-dots me-1 text-orange"></i>
                                Description <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" id="description" rows="5"
                                class="form-control form-control-moov @error('description') is-invalid @enderror" required>{{ old('description', $ticket->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Priorité et Agence --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="priorite" class="form-label fw-semibold text-blue">
                                    <i class="bi bi-flag me-1 text-orange"></i>
                                    Priorité <span class="text-danger">*</span>
                                </label>
                                <select name="priorite" id="priorite"
                                    class="form-select form-select-moov @error('priorite') is-invalid @enderror" required>
                                    <option value="faible"
                                        {{ old('priorite', $ticket->priorite) === 'faible' ? 'selected' : '' }}>🟢 Faible
                                    </option>
                                    <option value="moyen"
                                        {{ old('priorite', $ticket->priorite) === 'moyen' ? 'selected' : '' }}>🔵 Moyen
                                    </option>
                                    <option value="urgent"
                                        {{ old('priorite', $ticket->priorite) === 'urgent' ? 'selected' : '' }}>🟡 Urgent
                                    </option>
                                    <option value="critique"
                                        {{ old('priorite', $ticket->priorite) === 'critique' ? 'selected' : '' }}>🔴
                                        Critique</option>
                                </select>
                                @error('priorite')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="agence_id" class="form-label fw-semibold text-blue">
                                    <i class="bi bi-building me-1 text-orange"></i>
                                    Agence <span class="text-danger">*</span>
                                </label>
                                <select name="agence_id" id="agence_id"
                                    class="form-select form-select-moov @error('agence_id') is-invalid @enderror" required>
                                    @foreach ($agences as $agence)
                                        <option value="{{ $agence->id }}"
                                            {{ old('agence_id', $ticket->agence_id) == $agence->id ? 'selected' : '' }}>
                                            {{ $agence->nom }} — {{ $agence->ville }}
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

                        {{-- Statut et Assignation --}}
                        <div class="row g-3 mb-4">
                            @if (!auth()->user()->isClient())
                                <div class="col-md-6">
                                    <label for="statut" class="form-label fw-semibold text-blue">
                                        <i class="bi bi-arrow-repeat me-1 text-orange"></i>
                                        Statut
                                    </label>
                                    <select name="statut" id="statut"
                                        class="form-select form-select-moov @error('statut') is-invalid @enderror">
                                        <option value="nouveau"
                                            {{ old('statut', $ticket->statut) === 'nouveau' ? 'selected' : '' }}>Nouveau
                                        </option>
                                        <option value="en_cours"
                                            {{ old('statut', $ticket->statut) === 'en_cours' ? 'selected' : '' }}>En cours
                                        </option>
                                        <option value="resolu"
                                            {{ old('statut', $ticket->statut) === 'resolu' ? 'selected' : '' }}>Résolu
                                        </option>
                                        <option value="clos"
                                            {{ old('statut', $ticket->statut) === 'clos' ? 'selected' : '' }}>Clos
                                        </option>
                                    </select>
                                    @error('statut')
                                        <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                            <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="technicien_id" class="form-label fw-semibold text-blue">
                                        <i class="bi bi-person-badge me-1 text-orange"></i>
                                        Technicien assigné
                                    </label>
                                    <select name="technicien_id" id="technicien_id"
                                        class="form-select form-select-moov @error('technicien_id') is-invalid @enderror">
                                        <option value="">— Non assigné —</option>
                                        @foreach ($techniciens as $tech)
                                            <option value="{{ $tech->id }}"
                                                {{ old('technicien_id', $ticket->technicien_id) == $tech->id ? 'selected' : '' }}>
                                                {{ $tech->name }}
                                                @if ($tech->agence)
                                                    <span class="text-secondary">({{ $tech->agence->nom }})</span>
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('technicien_id')
                                        <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                            <i class="bi bi-exclamation-circle-fill text-danger"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @else
                                <div class="col-md-6">
                                    <div class="p-3 bg-light rounded-3">
                                        <div class="small text-secondary text-uppercase mb-1">Statut actuel</div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span
                                                class="badge 
                                        @if ($ticket->statut === 'nouveau') bg-blue
                                        @elseif($ticket->statut === 'en_cours') bg-orange
                                        @elseif($ticket->statut === 'resolu') bg-success
                                        @else bg-secondary @endif 
                                        rounded-pill px-3 py-2 text-white">
                                                {{ $ticket->statut_label }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Informations complémentaires --}}
                        <div class="mb-4 p-3 bg-orange-light rounded-3">
                            <div class="d-flex gap-3">
                                <div class="flex-shrink-0">
                                    <i class="bi bi-info-circle-fill text-orange fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="small fw-bold text-blue mb-1">Modification du ticket</h6>
                                    <p class="small text-secondary mb-0">
                                        La modification du ticket est tracée. Les changements seront visibles dans
                                        l'historique du ticket.
                                        @if (auth()->user()->isClient())
                                            Vous ne pouvez modifier que le titre, la description et la priorité.
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="d-flex gap-3 pt-2">
                            <button type="submit" class="btn btn-moov px-4">
                                <i class="bi bi-save me-2"></i>
                                Enregistrer les modifications
                            </button>
                            <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-x me-2"></i>
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>

                {{-- Pied de carte avec historique --}}
                <div class="card-footer bg-white border-0 px-4 py-3">
                    <div class="d-flex justify-content-between small text-secondary">
                        <span>
                            <i class="bi bi-calendar-plus me-1 text-blue"></i>
                            Créé le {{ $ticket->created_at->format('d/m/Y à H:i') }}
                        </span>
                        <span>
                            <i class="bi bi-arrow-repeat me-1 text-orange"></i>
                            Modifié le {{ $ticket->updated_at->format('d/m/Y à H:i') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        /* Styles spécifiques pour le formulaire de modification de ticket */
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

        .user-avatar-small {
            width: 32px;
            height: 32px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar-small i {
            font-size: 0.9rem;
        }

        .bg-orange-light {
            background-color: rgba(255, 107, 0, 0.1);
        }

        .bg-blue-light {
            background-color: rgba(0, 51, 160, 0.05);
        }

        .bg-blue {
            background-color: var(--moov-blue) !important;
        }

        .bg-orange {
            background-color: var(--moov-orange) !important;
        }

        .text-blue {
            color: var(--moov-blue) !important;
        }

        .text-orange {
            color: var(--moov-orange) !important;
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
