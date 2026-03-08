@extends('layouts.app')

@section('title', 'Nouvelle intervention')
@section('page-title', 'Créer une intervention technique')
@section('page-subtitle', 'Saisie des détails de l\'intervention technique')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white d-flex align-items-center gap-2">
                    <div class="stat-icon"
                        style="width: 36px; height: 36px; background: rgba(255, 107, 0, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-wrench-adjustable" style="color: var(--moov-orange); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <span class="fw-semibold" style="color: var(--moov-blue);">Nouvelle intervention technique</span>
                        @if ($ticket)
                            <span class="badge ms-2" style="background-color: var(--moov-orange); color: white;">Ticket
                                {{ $ticket->numero }}</span>
                        @endif
                    </div>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('interventions.store') }}">
                        @csrf

                        {{-- Ticket concerné --}}
                        <div class="mb-4">
                            <label for="ticket_id" class="form-label">
                                <i class="bi bi-ticket-detailed me-1" style="color: var(--moov-orange);"></i>
                                Ticket concerné <span class="text-danger">*</span>
                            </label>
                            <select name="ticket_id" id="ticket_id"
                                class="form-select @error('ticket_id') is-invalid @enderror" required>
                                <option value="">Choisir un ticket...</option>
                                @foreach ($tickets as $t)
                                    <option value="{{ $t->id }}"
                                        {{ old('ticket_id', $ticket?->id) == $t->id ? 'selected' : '' }}>
                                        {{ $t->numero }} — {{ Str::limit($t->titre, 60) }}
                                        <span class="text-muted">({{ $t->agence->nom }})</span>
                                    </option>
                                @endforeach
                            </select>
                            @error('ticket_id')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Description de l'intervention --}}
                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="bi bi-chat-dots me-1" style="color: var(--moov-orange);"></i>
                                Description de l'intervention <span class="text-danger">*</span>
                            </label>
                            <textarea name="description" id="description" rows="4"
                                class="form-control @error('description') is-invalid @enderror"
                                placeholder="Décrivez les actions techniques réalisées ou à réaliser..." required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1" style="color: var(--moov-blue);"></i>
                                Détaillez les opérations techniques effectuées
                            </div>
                        </div>

                        {{-- Technicien responsable --}}
                        @if (auth()->user()->isAdmin())
                            <div class="mb-4">
                                <label for="technicien_id" class="form-label">
                                    <i class="bi bi-person-badge me-1" style="color: var(--moov-orange);"></i>
                                    Technicien responsable <span class="text-danger">*</span>
                                </label>
                                <select name="technicien_id" id="technicien_id"
                                    class="form-select @error('technicien_id') is-invalid @enderror" required>
                                    <option value="">Choisir le technicien...</option>
                                    @foreach ($techniciens as $tech)
                                        <option value="{{ $tech->id }}"
                                            {{ old('technicien_id') == $tech->id ? 'selected' : '' }}>
                                            <i class="bi bi-person-fill me-1" style="color: var(--moov-blue);"></i>
                                            {{ $tech->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('technicien_id')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        @else
                            <input type="hidden" name="technicien_id" value="{{ auth()->id() }}">
                            <div class="mb-4 p-3"
                                style="background-color: var(--moov-light); border-radius: 12px; border-left: 4px solid var(--moov-orange);">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="user-avatar-small"
                                        style="width: 40px; height: 40px; background: rgba(255, 107, 0, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill"
                                            style="color: var(--moov-orange); font-size: 1.2rem;"></i>
                                    </div>
                                    <div>
                                        <div style="color: var(--moov-text); font-weight: 600;">{{ auth()->user()->name }}
                                        </div>
                                        <div style="color: var(--moov-text-light); font-size: 0.8rem;">Technicien
                                            responsable</div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Dates d'intervention --}}
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="date_debut" class="form-label">
                                    <i class="bi bi-calendar-check me-1" style="color: var(--moov-orange);"></i>
                                    Début <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"
                                        style="background-color: var(--moov-light); border: 1.5px solid var(--moov-gray); border-right: none;">
                                        <i class="bi bi-clock" style="color: var(--moov-blue);"></i>
                                    </span>
                                    <input type="datetime-local" name="date_debut" id="date_debut"
                                        class="form-control @error('date_debut') is-invalid @enderror"
                                        value="{{ old('date_debut', now()->format('Y-m-d\TH:i')) }}"
                                        style="border-left: none;" required>
                                </div>
                                @error('date_debut')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="date_fin" class="form-label">
                                    <i class="bi bi-calendar-x me-1" style="color: var(--moov-orange);"></i>
                                    Fin
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text"
                                        style="background-color: var(--moov-light); border: 1.5px solid var(--moov-gray); border-right: none;">
                                        <i class="bi bi-clock" style="color: var(--moov-blue);"></i>
                                    </span>
                                    <input type="datetime-local" name="date_fin" id="date_fin"
                                        class="form-control @error('date_fin') is-invalid @enderror"
                                        value="{{ old('date_fin') }}" style="border-left: none;">
                                </div>
                                @error('date_fin')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                        {{ $message }}
                                    </div>
                                @enderror
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1" style="color: var(--moov-blue);"></i>
                                    Laissez vide si l'intervention est en cours
                                </div>
                            </div>
                        </div>

                        {{-- Rapport technique --}}
                        <div class="mb-4">
                            <label for="rapport" class="form-label">
                                <i class="bi bi-file-text me-1" style="color: var(--moov-orange);"></i>
                                Rapport technique
                            </label>
                            <textarea name="rapport" id="rapport" rows="3" class="form-control @error('rapport') is-invalid @enderror"
                                placeholder="Compte-rendu de l'intervention, résultats obtenus, recommandations...">{{ old('rapport') }}</textarea>
                            @error('rapport')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                    {{ $message }}
                                </div>
                            @enderror
                            <div class="form-text">
                                <i class="bi bi-info-circle me-1" style="color: var(--moov-blue);"></i>
                                Ajoutez un compte-rendu détaillé après l'intervention
                            </div>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="d-flex gap-3 mt-4 pt-3 border-top" style="border-color: var(--moov-gray) !important;">
                            <button type="submit" class="btn btn-moov px-4">
                                <i class="bi bi-save me-2"></i>
                                Enregistrer l'intervention
                            </button>
                            <a href="{{ $ticket ? route('tickets.show', $ticket) : route('interventions.index') }}"
                                class="btn btn-outline-secondary px-4" style="border-width: 1.5px;">
                                <i class="bi bi-x me-2"></i>
                                Annuler
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Aide contextuelle --}}
            <div class="mt-4 p-3"
                style="background-color: var(--moov-light); border-radius: 12px; border-left: 4px solid var(--moov-orange);">
                <div class="d-flex align-items-start gap-3">
                    <div style="color: var(--moov-orange);">
                        <i class="bi bi-lightbulb-fill fs-5"></i>
                    </div>
                    <div>
                        <h6 style="color: var(--moov-blue); font-weight: 600; margin-bottom: 4px;">Guide de saisie</h6>
                        <p class="small" style="color: var(--moov-text); margin-bottom: 4px;">
                            Une intervention technique est liée à un ticket. Assurez-vous de :
                        </p>
                        <ul class="small" style="color: var(--moov-text-light); padding-left: 20px; margin-bottom: 0;">
                            <li>Choisir le ticket concerné (obligatoire)</li>
                            <li>Décrire précisément les actions techniques réalisées</li>
                            <li>Définir les dates de début et fin d'intervention</li>
                            <li>Compléter le rapport technique si l'intervention est terminée</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Validation personnalisée : date_fin ne peut pas être antérieure à date_debut
        document.getElementById('date_debut').addEventListener('change', function() {
            const dateDebut = this.value;
            const dateFin = document.getElementById('date_fin');

            if (dateFin.value && dateFin.value < dateDebut) {
                dateFin.value = '';
                // Optionnel : afficher un petit toast ou message
                console.log('La date de fin ne peut pas être antérieure à la date de début');
            }

            dateFin.min = dateDebut;
        });

        document.getElementById('date_fin').addEventListener('change', function() {
            const dateDebut = document.getElementById('date_debut').value;
            if (dateDebut && this.value < dateDebut) {
                this.value = '';
                alert('⚠️ La date de fin ne peut pas être antérieure à la date de début.');
            }
        });

        // Initialiser le min de date_fin si date_debut a déjà une valeur
        document.addEventListener('DOMContentLoaded', function() {
            const dateDebut = document.getElementById('date_debut').value;
            if (dateDebut) {
                document.getElementById('date_fin').min = dateDebut;
            }
        });
    </script>
@endpush
