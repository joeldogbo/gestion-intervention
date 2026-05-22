@extends('layouts.app')

@section('title', 'Détail intervention')
@section('page-title', 'Détail de l\'intervention technique')
@section('page-subtitle', 'Consultation des informations de l\'intervention')

@section('content')

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                {{-- En-tête de la carte --}}
                <div class="card-header bg-white d-flex align-items-center justify-content-between py-3">
                    <div class="d-flex align-items-center gap-2">
                        <div
                            style="width: 36px; height: 36px; background: rgba(255, 107, 0, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-wrench-adjustable" style="color: var(--moov-orange); font-size: 1.2rem;"></i>
                        </div>
                        <span style="color: var(--moov-blue); font-weight: 600;">Intervention technique</span>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('interventions.edit', $intervention) }}" class="btn btn-sm"
                            style="background: var(--moov-light); color: var(--moov-orange); border: 1px solid var(--moov-gray); border-radius: 8px; padding: 6px 12px; font-weight: 500; text-decoration: none; transition: all 0.2s;">
                            <i class="bi bi-pencil me-1"></i>Modifier
                        </a>
                        <a href="{{ route('tickets.show', $intervention->ticket) }}" class="btn btn-sm"
                            style="background: var(--moov-light); color: var(--moov-blue); border: 1px solid var(--moov-gray); border-radius: 8px; padding: 6px 12px; font-weight: 500; text-decoration: none; transition: all 0.2s;">
                            <i class="bi bi-ticket-detailed me-1"></i>Voir le ticket
                        </a>
                    </div>
                </div>

                {{-- Corps de la carte --}}
                <div class="card-body p-4">
                    {{-- Badge d'information sur le ticket --}}
                    <div class="mb-4 p-3"
                        style="background: var(--moov-light); border-radius: 12px; border-left: 4px solid var(--moov-orange);">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <i class="bi bi-ticket-detailed" style="color: var(--moov-orange);"></i>
                            <span
                                style="color: var(--moov-text-light); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">Ticket
                                associé</span>
                        </div>
                        <a href="{{ route('tickets.show', $intervention->ticket) }}" class="text-decoration-none">
                            <span
                                style="color: var(--moov-orange); font-weight: 700; font-family: monospace;">{{ $intervention->ticket->numero }}</span>
                            <span style="color: var(--moov-text); margin-left: 8px;">—
                                {{ $intervention->ticket->titre }}</span>
                        </a>
                    </div>

                    {{-- Grille d'informations --}}
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="width: 32px; height: 32px; background: rgba(255, 107, 0, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-person-fill" style="color: var(--moov-orange); font-size: 0.9rem;"></i>
                                </div>
                                <div>
                                    <div
                                        style="color: var(--moov-text-light); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        Technicien</div>
                                    <div style="color: var(--moov-blue); font-weight: 600;">
                                        {{ $intervention->technicien->name }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="width: 32px; height: 32px; background: rgba(255, 107, 0, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-building" style="color: var(--moov-orange); font-size: 0.9rem;"></i>
                                </div>
                                <div>
                                    <div
                                        style="color: var(--moov-text-light); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        Agence</div>
                                    <div style="color: var(--moov-blue); font-weight: 600;">
                                        {{ $intervention->ticket->agence->nom }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="width: 32px; height: 32px; background: rgba(255, 107, 0, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-play-fill" style="color: var(--moov-orange); font-size: 0.9rem;"></i>
                                </div>
                                <div>
                                    <div
                                        style="color: var(--moov-text-light); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        Début</div>
                                    <div style="color: var(--moov-text); font-weight: 500;">
                                        {{ $intervention->date_debut->format('d/m/Y à H:i') }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="d-flex align-items-center gap-2">
                                <div
                                    style="width: 32px; height: 32px; background: rgba(255, 107, 0, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-stop-fill" style="color: var(--moov-orange); font-size: 0.9rem;"></i>
                                </div>
                                <div>
                                    <div
                                        style="color: var(--moov-text-light); font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                        Fin</div>
                                    <div>
                                        @if ($intervention->date_fin)
                                            <span
                                                style="color: var(--moov-text); font-weight: 500;">{{ $intervention->date_fin->format('d/m/Y à H:i') }}</span>
                                            <span class="badge ms-2"
                                                style="background-color: #198754; color: white; font-size: 0.7rem; padding: 4px 8px; border-radius: 20px;">
                                                <i class="bi bi-clock-history me-1"></i>{{ $intervention->duree }}
                                            </span>
                                        @else
                                            <span class="badge"
                                                style="background-color: var(--moov-orange); color: white; font-size: 0.7rem; padding: 4px 8px; border-radius: 20px;">
                                                <i class="bi bi-hourglass-split me-1"></i>En cours
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Séparateur --}}
                    <hr style="border-color: var(--moov-gray); margin: 24px 0;">

                    {{-- Rapport d'intervention (texte + fichiers) --}}
                    <div class="mb-2">
                        <h6 class="fw-bold mb-3" style="color: var(--moov-blue);">
                            <i class="bi bi-file-earmark-text me-2" style="color: var(--moov-orange);"></i>
                            Rapport d'intervention
                        </h6>

                        {{-- Texte du rapport --}}
                        @if ($intervention->rapport)
                            <div class="p-3 mb-3"
                                style="background-color: var(--moov-light); border-radius: 12px; border-left: 4px solid var(--moov-orange); white-space: pre-wrap; color: var(--moov-text); line-height: 1.6;">
                                {{ $intervention->rapport }}
                            </div>
                        @else
                            <div class="p-3 mb-3"
                                style="background-color: var(--moov-light); border-radius: 12px; border-left: 4px solid var(--moov-gray); color: var(--moov-text-light); font-style: italic;">
                                Aucun texte de rapport rédigé.
                            </div>
                        @endif

                        {{-- Fichiers joints --}}
                        @if (!empty($intervention->rapport_fichiers))
                            <div>
                                <div class="small fw-semibold mb-2" style="color: var(--moov-blue);">
                                    <i class="bi bi-paperclip me-1"></i>
                                    Fichiers joints ({{ count($intervention->rapport_fichiers) }})
                                </div>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($intervention->rapport_fichiers as $fichier)
                                        @php
                                            $isPdf = str_contains($fichier['type'] ?? '', 'pdf');
                                            $icon  = $isPdf ? 'bi-file-earmark-pdf text-danger' : 'bi-image text-success';
                                            $taille = isset($fichier['taille']) ? round($fichier['taille'] / 1024, 1) . ' Ko' : '';
                                            $url   = asset('storage/' . $fichier['chemin']);
                                        @endphp
                                        <a href="{{ $url }}" target="_blank" class="text-decoration-none d-flex align-items-center gap-2 p-2"
                                            style="background: var(--moov-light); border: 1px solid var(--moov-gray); border-radius: 10px; font-size: 0.82rem; transition: all 0.2s;"
                                            onmouseover="this.style.borderColor='var(--moov-orange)'"
                                            onmouseout="this.style.borderColor='var(--moov-gray)'">
                                            <i class="bi {{ $icon }} fs-5"></i>
                                            <span class="text-truncate" style="max-width: 180px; color: var(--moov-blue);" title="{{ $fichier['nom'] }}">{{ $fichier['nom'] }}</span>
                                            @if ($taille)
                                                <span class="text-muted" style="font-size: 0.72rem;">{{ $taille }}</span>
                                            @endif
                                            <i class="bi bi-download ms-1" style="color: var(--moov-orange); font-size: 0.8rem;"></i>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="small text-muted">
                                <i class="bi bi-paperclip me-1"></i>Aucun fichier joint.
                            </div>
                        @endif
                    </div>

                    {{-- Métadonnées --}}
                    <div class="mt-4 pt-3 d-flex gap-3"
                        style="border-top: 1px solid var(--moov-gray); font-size: 0.75rem; color: var(--moov-text-light);">
                        <span><i class="bi bi-calendar-plus me-1" style="color: var(--moov-blue);"></i> Créée le
                            {{ $intervention->created_at->format('d/m/Y à H:i') }}</span>
                        <span><i class="bi bi-arrow-repeat me-1" style="color: var(--moov-blue);"></i> Modifiée le
                            {{ $intervention->updated_at->format('d/m/Y à H:i') }}</span>
                    </div>
                </div>
            </div>

            {{-- Bouton de retour --}}
            <div class="mt-3">
                <a href="{{ route('interventions.index') }}" class="btn btn-sm"
                    style="background: var(--moov-light); color: var(--moov-blue); border: 1px solid var(--moov-gray); border-radius: 8px; padding: 8px 16px; text-decoration: none; transition: all 0.2s;">
                    <i class="bi bi-arrow-left me-2"></i>
                    Retour à la liste
                </a>
            </div>
        </div>
    </div>

@endsection
