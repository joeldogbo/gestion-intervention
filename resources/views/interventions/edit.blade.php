@extends('layouts.app')

@section('title', 'Modifier intervention')
@section('page-title', 'Modifier l\'intervention technique')
@section('page-subtitle', 'Mise à jour des informations de l\'intervention')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-white d-flex align-items-center gap-2">
                    <div class="stat-icon"
                        style="width: 36px; height: 36px; background: rgba(255, 107, 0, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                        <i class="bi bi-pencil" style="color: var(--moov-orange); font-size: 1.2rem;"></i>
                    </div>
                    <div>
                        <span class="fw-semibold" style="color: var(--moov-blue);">Modifier l'intervention</span>
                        <span class="badge ms-2"
                            style="background-color: var(--moov-orange); color: white;">{{ $intervention->ticket->numero }}</span>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('interventions.update', $intervention) }}" enctype="multipart/form-data">
                        @csrf @method('PUT')

                        {{-- Ticket concerné (affichage seulement) --}}
                        <div class="mb-4 p-3"
                            style="background-color: var(--moov-light); border-radius: 12px; border-left: 4px solid var(--moov-orange);">
                            <div class="d-flex align-items-start gap-3">
                                <div class="mt-1">
                                    <i class="bi bi-ticket-detailed"
                                        style="color: var(--moov-orange); font-size: 1.2rem;"></i>
                                </div>
                                <div>
                                    <div
                                        style="color: var(--moov-text-light); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">
                                        Ticket associé
                                    </div>
                                    <div style="color: var(--moov-blue); font-weight: 600; font-size: 1rem;">
                                        {{ $intervention->ticket->numero }}
                                    </div>
                                    <div style="color: var(--moov-text); font-size: 0.9rem; margin-top: 2px;">
                                        {{ $intervention->ticket->titre }}
                                    </div>
                                    <div class="mt-2">
                                        <span class="badge"
                                            style="background-color: {{ $intervention->ticket->statut === 'nouveau' ? 'var(--moov-blue)' : ($intervention->ticket->statut === 'en_cours' ? 'var(--moov-orange)' : '#198754') }}; color: white;">
                                            {{ $intervention->ticket->statut }}
                                        </span>
                                        <span class="ms-2" style="color: var(--moov-text-light); font-size: 0.8rem;">
                                            <i class="bi bi-building me-1"></i>{{ $intervention->ticket->agence->nom }}
                                        </span>
                                    </div>
                                </div>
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
                                            {{ old('technicien_id', $intervention->technicien_id) == $tech->id ? 'selected' : '' }}>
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
                            <input type="hidden" name="technicien_id" value="{{ $intervention->technicien_id }}">
                            <div class="mb-4 p-3" style="background-color: var(--moov-light); border-radius: 12px;">
                                <div class="d-flex align-items-center gap-3">
                                    <div class="user-avatar-small"
                                        style="width: 40px; height: 40px; background: rgba(255, 107, 0, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-person-fill"
                                            style="color: var(--moov-orange); font-size: 1.2rem;"></i>
                                    </div>
                                    <div>
                                        <div
                                            style="color: var(--moov-text-light); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">
                                            Technicien responsable
                                        </div>
                                        <div style="color: var(--moov-blue); font-weight: 600;">
                                            {{ $intervention->technicien->name }}</div>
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
                                        value="{{ old('date_debut', $intervention->date_debut->format('Y-m-d\TH:i')) }}"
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
                                        value="{{ old('date_fin', $intervention->date_fin?->format('Y-m-d\TH:i')) }}"
                                        style="border-left: none;">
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

                        {{-- ===== RAPPORT (texte + fichiers) ===== --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold" style="color: var(--moov-blue);">
                                <i class="bi bi-file-earmark-text me-1" style="color: var(--moov-orange);"></i>
                                Rapport d'intervention
                            </label>

                            {{-- Texte libre --}}
                            <textarea name="rapport" id="rapport" rows="5"
                                class="form-control @error('rapport') is-invalid @enderror mb-3"
                                placeholder="Rédigez ici le compte-rendu de l'intervention...">{{ old('rapport', $intervention->rapport) }}</textarea>
                            @error('rapport')
                                <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                    <i class="bi bi-exclamation-circle-fill" style="color: #D63031;"></i>
                                    {{ $message }}
                                </div>
                            @enderror

                            {{-- Fichiers existants --}}
                            @if (!empty($intervention->rapport_fichiers))
                                <div class="mb-3">
                                    <div class="small fw-semibold mb-2" style="color: var(--moov-blue);">
                                        <i class="bi bi-paperclip me-1"></i>Fichiers joints actuels
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        @foreach ($intervention->rapport_fichiers as $index => $fichier)
                                            @php
                                                $isPdf = str_contains($fichier['type'] ?? '', 'pdf');
                                                $icon = $isPdf ? 'bi-file-earmark-pdf text-danger' : 'bi-image text-success';
                                                $url = asset('storage/' . $fichier['chemin']);
                                            @endphp
                                            <div class="d-flex align-items-center gap-2 p-2"
                                                style="background: var(--moov-light); border: 1px solid var(--moov-gray); border-radius: 10px; font-size: 0.82rem;">
                                                <i class="bi {{ $icon }} fs-5"></i>
                                                <a href="{{ $url }}" target="_blank"
                                                    class="text-truncate text-decoration-none"
                                                    style="max-width:180px; color: var(--moov-blue);"
                                                    title="{{ $fichier['nom'] }}">{{ $fichier['nom'] }}</a>
                                                <label class="d-flex align-items-center gap-1 ms-1 text-danger small mb-0" style="cursor:pointer;">
                                                    <input type="checkbox" name="supprimer_fichiers[]"
                                                        value="{{ $index }}" class="form-check-input mt-0" style="cursor:pointer;">
                                                    Suppr.
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1" style="color:var(--moov-orange);"></i>
                                        Cochez "Suppr." pour retirer un fichier lors de la sauvegarde.
                                    </div>
                                </div>
                            @endif

                            {{-- Ajouter de nouveaux fichiers --}}
                            <div id="drop-zone"
                                style="border: 2px dashed var(--moov-gray); border-radius: 14px; padding: 22px; text-align: center; cursor: pointer; transition: all 0.25s ease; background: var(--moov-light);"
                                onclick="document.getElementById('rapport_fichiers_new').click()"
                                ondragover="event.preventDefault(); this.style.borderColor='var(--moov-orange)'; this.style.background='rgba(255,107,0,0.05)';"
                                ondragleave="this.style.borderColor='var(--moov-gray)'; this.style.background='var(--moov-light)';"
                                ondrop="handleDrop(event)">
                                <i class="bi bi-cloud-upload" style="font-size: 1.8rem; color: var(--moov-orange);"></i>
                                <div class="mt-1 fw-semibold small" style="color: var(--moov-blue);">Ajouter des fichiers</div>
                                <div class="small text-muted">PDF, JPG, PNG, GIF, WEBP — max 10 Mo</div>
                            </div>
                            <input type="file" name="rapport_fichiers_new[]" id="rapport_fichiers_new"
                                multiple accept=".pdf,.jpg,.jpeg,.png,.gif,.webp"
                                class="d-none" onchange="previewFiles(this.files)">

                            <div id="fichiers-preview" class="mt-3 d-flex flex-wrap gap-2"></div>
                        </div>

                        {{-- Statut actuel --}}
                        <div class="mb-4 p-3" style="background-color: rgba(0, 51, 160, 0.05); border-radius: 12px;">
                            <div class="d-flex align-items-center gap-3">
                                <div
                                    style="width: 36px; height: 36px; background: rgba(0, 51, 160, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-info-circle" style="color: var(--moov-blue); font-size: 1.1rem;"></i>
                                </div>
                                <div>
                                    <div
                                        style="color: var(--moov-text-light); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 2px;">
                                        Statut actuel de l'intervention
                                    </div>
                                    <div>
                                        @if ($intervention->date_fin)
                                            <span class="badge"
                                                style="background-color: #198754; color: white;">Terminée</span>
                                            <span class="ms-2"
                                                style="color: var(--moov-text-light); font-size: 0.85rem;">
                                                <i class="bi bi-check-circle me-1"></i>Terminée le
                                                {{ $intervention->date_fin->format('d/m/Y à H:i') }}
                                            </span>
                                        @else
                                            <span class="badge"
                                                style="background-color: var(--moov-orange); color: white;">En cours</span>
                                            <span class="ms-2"
                                                style="color: var(--moov-text-light); font-size: 0.85rem;">
                                                <i class="bi bi-hourglass-split me-1"></i>Démarrée le
                                                {{ $intervention->date_debut->format('d/m/Y à H:i') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Boutons d'action --}}
                        <div class="d-flex gap-3 mt-4 pt-3 border-top" style="border-color: var(--moov-gray) !important;">
                            <button type="submit" class="btn btn-moov px-4">
                                <i class="bi bi-save me-2"></i>
                                Mettre à jour
                            </button>
                            <a href="{{ route('tickets.show', $intervention->ticket) }}"
                                class="btn btn-outline-secondary px-4" style="border-width: 1.5px;">
                                <i class="bi bi-arrow-left me-2"></i>
                                Retour au ticket
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Historique des modifications (optionnel) --}}
            <div class="mt-4 p-3" style="background-color: var(--moov-light); border-radius: 12px;">
                <div class="d-flex align-items-start gap-3">
                    <div style="color: var(--moov-orange);">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div>
                    <div>
                        <h6 style="color: var(--moov-blue); font-weight: 600; margin-bottom: 4px;">Informations</h6>
                        <p class="small" style="color: var(--moov-text); margin-bottom: 2px;">
                            <i class="bi bi-calendar me-1" style="color: var(--moov-blue);"></i>
                            Créée le {{ $intervention->created_at->format('d/m/Y à H:i') }}
                        </p>
                        <p class="small" style="color: var(--moov-text); margin-bottom: 0;">
                            <i class="bi bi-arrow-repeat me-1" style="color: var(--moov-blue);"></i>
                            Dernière modification le {{ $intervention->updated_at->format('d/m/Y à H:i') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        // Validation des dates
        document.getElementById('date_debut').addEventListener('change', function() {
            const dateDebut = this.value;
            const dateFin = document.getElementById('date_fin');
            if (dateFin.value && dateFin.value < dateDebut) dateFin.value = '';
            dateFin.min = dateDebut;
        });
        document.getElementById('date_fin').addEventListener('change', function() {
            const dateDebut = document.getElementById('date_debut').value;
            if (dateDebut && this.value < dateDebut) {
                this.value = '';
                alert('⚠️ La date de fin ne peut pas être antérieure à la date de début.');
            }
        });
        document.addEventListener('DOMContentLoaded', function() {
            const dateDebut = document.getElementById('date_debut').value;
            if (dateDebut) document.getElementById('date_fin').min = dateDebut;
        });

        // ===== GESTION NOUVEAUX FICHIERS =====
        let selectedFiles = [];

        function previewFiles(files) {
            for (const f of files) selectedFiles.push(f);
            renderPreview();
            syncInput();
        }

        function handleDrop(e) {
            e.preventDefault();
            const dz = document.getElementById('drop-zone');
            dz.style.borderColor = 'var(--moov-gray)';
            dz.style.background = 'var(--moov-light)';
            previewFiles(e.dataTransfer.files);
        }

        function removeFile(index) {
            selectedFiles.splice(index, 1);
            renderPreview();
            syncInput();
        }

        function syncInput() {
            const dt = new DataTransfer();
            selectedFiles.forEach(f => dt.items.add(f));
            document.getElementById('rapport_fichiers_new').files = dt.files;
        }

        function renderPreview() {
            const container = document.getElementById('fichiers-preview');
            container.innerHTML = '';
            selectedFiles.forEach(function(f, i) {
                const isPdf = f.type === 'application/pdf';
                const icon  = isPdf ? 'bi-file-earmark-pdf text-danger' : 'bi-image text-success';
                const div   = document.createElement('div');
                div.style.cssText = 'display:flex;align-items:center;gap:8px;background:var(--moov-light);border:1px solid var(--moov-gray);border-radius:10px;padding:8px 12px;font-size:0.82rem;max-width:260px;';
                div.innerHTML = `<i class="bi ${icon} fs-5"></i><span class="text-truncate flex-fill" title="${f.name}">${f.name}</span><button type="button" onclick="removeFile(${i})" style="background:none;border:none;color:#dc3545;cursor:pointer;padding:0;font-size:1rem;" title="Supprimer">×</button>`;
                container.appendChild(div);
            });
        }
    </script>
@endpush
