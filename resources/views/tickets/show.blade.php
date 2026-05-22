@extends('layouts.app')

@section('title', 'Ticket ' . $ticket->numero)
@section('page-title', $ticket->numero . ' — ' . $ticket->titre)
@section('page-subtitle', 'Créé le ' . $ticket->created_at->format('d/m/Y à H:i') . ' par ' . $ticket->client->name)

@section('content')

    @php
        $isClient = auth()->user()->isClient();

        $statutsClient = [
            'nouveau' => [
                'label' => 'Votre demande a bien été reçue',
                'icon' => 'bi-hourglass-split',
                'color' => 'primary',
            ],
            'en_cours' => [
                'label' => 'Nos équipes traitent votre demande',
                'icon' => 'bi-gear-wide-connected',
                'color' => 'warning',
            ],
            'resolu' => [
                'label' => 'Votre problème a été résolu',
                'icon' => 'bi-check-circle-fill',
                'color' => 'success',
            ],
            'clos' => ['label' => 'Dossier clôturé', 'icon' => 'bi-archive-fill', 'color' => 'secondary'],
        ];
        $statutInfo = $statutsClient[$ticket->statut];

        $prioriteColors = [
            'faible' => 'bg-secondary',
            'moyen' => 'bg-info text-dark',
            'urgent' => 'bg-warning text-dark',
            'critique' => 'bg-danger',
        ];
        $statutColors = [
            'nouveau' => 'bg-blue',
            'en_cours' => 'bg-orange',
            'resolu' => 'bg-success',
            'clos' => 'bg-secondary',
        ];
        $prioriteIcons = [
            'faible' => 'bi-arrow-down',
            'moyen' => 'bi-dash',
            'urgent' => 'bi-arrow-up',
            'critique' => 'bi-exclamation-triangle',
        ];
        $statutIcons = [
            'nouveau' => 'bi-circle',
            'en_cours' => 'bi-arrow-repeat',
            'resolu' => 'bi-check-circle',
            'clos' => 'bi-check-circle-fill',
        ];
    @endphp

    {{-- ============================================================ --}}
    {{-- ===== VUE CLIENT EXTERNE ===== --}}
    {{-- ============================================================ --}}
    @if ($isClient)

        <div class="row g-4">

            {{-- Bannière statut --}}
            <div class="col-12">
                <div
                    class="alert alert-{{ $statutInfo['color'] }} border-0 shadow-sm rounded-3 d-flex align-items-center gap-3 py-3 px-4 mb-0">
                    <div
                        style="width:48px;height:48px;background:rgba(255,255,255,0.3);border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi {{ $statutInfo['icon'] }} fs-4"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-6">{{ $statutInfo['label'] }}</div>
                        <div class="small opacity-75">
                            Référence : <strong>{{ $ticket->numero }}</strong>
                            · Mise à jour {{ $ticket->updated_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Colonne principale --}}
            <div class="col-lg-8">

                {{-- Résumé de la demande --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-file-text text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Ma demande</h5>
                        <span class="badge {{ $prioriteColors[$ticket->priorite] }} rounded-pill px-3 py-2 ms-auto">
                            <i class="{{ $prioriteIcons[$ticket->priorite] }} me-1"></i>
                            {{ $ticket->priorite_label }}
                        </span>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-semibold text-blue mb-3">{{ $ticket->titre }}</h5>
                        <div class="p-3 bg-light rounded-3 mb-4"
                            style="white-space:pre-wrap;font-size:0.95rem;line-height:1.6;border-left:4px solid var(--moov-orange);">
                            {{ $ticket->description }}
                        </div>

                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="info-icon flex-shrink-0">
                                        <i class="bi bi-geo-alt-fill text-orange"></i>
                                    </div>
                                    <div>
                                        <div class="small text-secondary text-uppercase mb-1">Localisation</div>
                                        @if ($ticket->localisation)
                                            @php $isUrl = str_starts_with($ticket->localisation, 'http'); @endphp
                                            @if ($isUrl)
                                                <a href="{{ $ticket->localisation }}" target="_blank" class="text-dark fw-medium text-decoration-none">
                                                    <i class="bi bi-map me-1 text-orange"></i>Voir sur Maps
                                                </a>
                                            @else
                                                <div class="text-dark fw-medium">{{ $ticket->localisation }}</div>
                                            @endif
                                        @else
                                            <span class="text-secondary fst-italic">— Non renseigné —</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start gap-3">
                                    <div class="info-icon flex-shrink-0">
                                        <i class="bi bi-calendar3 text-orange"></i>
                                    </div>
                                    <div>
                                        <div class="small text-secondary text-uppercase mb-1">Date de soumission</div>
                                        <div class="text-dark fw-medium">{{ $ticket->created_at->format('d/m/Y') }}</div>
                                        <div class="small text-secondary">à {{ $ticket->created_at->format('H:i') }}</div>
                                    </div>
                                </div>
                            </div>
                            @if ($ticket->resolu_le)
                                <div class="col-12">
                                    <div class="d-flex align-items-center gap-2 p-3 bg-success bg-opacity-10 rounded-3">
                                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                        <div>
                                            <span class="fw-semibold text-success">
                                                Résolu le {{ $ticket->resolu_le->format('d/m/Y à H:i') }}
                                            </span>
                                            <div class="small text-secondary">
                                                Délai : {{ $ticket->created_at->diffForHumans($ticket->resolu_le, true) }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Échanges publics uniquement --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-chat-dots text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Échanges</h5>
                        @php $suivisPublics = $ticket->suivis->where('prive', false); @endphp
                        <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">
                            {{ $suivisPublics->count() }}
                        </span>
                    </div>
                    <div class="card-body p-4">

                        @forelse($suivisPublics as $suivi)
                            <div class="d-flex gap-3 mb-4">
                                <div class="comment-avatar flex-shrink-0">
                                    <i class="bi bi-person-fill text-orange"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="fw-semibold text-blue">
                                                @if ($suivi->user_id === $ticket->client_id)
                                                    {{ $suivi->user->name }}
                                                    <span class="badge bg-orange-light text-orange rounded-pill px-2 py-1"
                                                        style="font-size:0.6rem;">Moi</span>
                                                @else
                                                    Support Moov Africa
                                                    <span class="badge bg-blue-light text-blue rounded-pill px-2 py-1"
                                                        style="font-size:0.6rem;">
                                                        <i class="bi bi-patch-check-fill me-1"></i>Officiel
                                                    </span>
                                                @endif
                                            </span>
                                        </div>
                                        <small class="text-secondary">{{ $suivi->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-0 text-dark" style="white-space:pre-wrap;">{{ $suivi->contenu }}</p>
                                </div>
                            </div>
                            @if (!$loop->last)
                                <hr class="my-3" style="border-color:var(--moov-gray);">
                            @endif
                        @empty
                            <div class="text-center py-4">
                                <div class="empty-state-icon-small mx-auto mb-2">
                                    <i class="bi bi-chat-dots text-orange fs-4"></i>
                                </div>
                                <p class="text-secondary small mb-0">Aucun échange pour l'instant.</p>
                                <p class="text-secondary" style="font-size:0.78rem;">
                                    Nos équipes vous répondront dès que possible.
                                </p>
                            </div>
                        @endforelse

                        {{-- Formulaire client --}}
                        @if ($ticket->statut === 'resolu')
                            {{-- ==> Ticket résolu : confirmation client <== --}}
                            <hr class="my-4" style="border-color:var(--moov-gray);">
                            <div class="p-3 rounded-3 mb-3" style="background:rgba(25,135,84,0.06);border-left:4px solid #198754;">
                                <div class="fw-semibold text-success mb-1">
                                    <i class="bi bi-patch-check-fill me-1"></i>Votre problème a-t-il été résolu ?
                                </div>
                                <div class="small text-secondary">Notre technicien a clôturé votre dossier. Confirmez-vous que tout fonctionne correctement ?</div>
                            </div>
                            <div class="d-flex gap-3 flex-wrap">
                                {{-- OUI : clôturer le ticket --}}
                                <form method="POST" action="{{ route('tickets.statut', $ticket) }}">
                                    @csrf @method('PATCH')
                                    <input type="hidden" name="statut" value="clos">
                                    <button type="submit" class="btn btn-success px-4">
                                        <i class="bi bi-check-circle-fill me-1"></i>Oui, tout est résolu
                                    </button>
                                </form>
                                {{-- NON : afficher le champ de commentaire --}}
                                <button type="button" class="btn btn-outline-danger px-4" onclick="document.getElementById('bloc-non-resolu').classList.toggle('d-none')">
                                    <i class="bi bi-x-circle me-1"></i>Non, j'ai encore un problème
                                </button>
                            </div>
                            {{-- Champ commentaire si NON --}}
                            <div id="bloc-non-resolu" class="d-none mt-3">
                                <form method="POST" action="{{ route('suivis.store', $ticket) }}">
                                    @csrf
                                    <input type="hidden" name="reouverture" value="1">
                                    <div class="mb-3">
                                        <label class="form-label small fw-semibold text-blue">
                                            <i class="bi bi-chat-dots-fill text-orange me-1"></i>Décrivez le problème persistant :
                                        </label>
                                        <textarea name="contenu" rows="3"
                                            class="form-control form-control-moov @error('contenu') is-invalid @enderror"
                                            placeholder="Ex : La connexion est toujours coupée dans mon secteur..." required>{{ old('contenu') }}</textarea>
                                        @error('contenu')
                                            <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                                <i class="bi bi-exclamation-circle-fill text-danger"></i>{{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-send me-1"></i>Signaler le problème persistant
                                    </button>
                                </form>
                            </div>
                        @elseif ($ticket->statut !== 'clos')
                            <hr class="my-4" style="border-color:var(--moov-gray);">
                            <h6 class="fw-semibold text-blue mb-3">
                                <i class="bi bi-reply text-orange me-1"></i>Ajouter une précision
                            </h6>
                            <form method="POST" action="{{ route('suivis.store', $ticket) }}">
                                @csrf
                                <div class="mb-3">
                                    <textarea name="contenu" rows="3" class="form-control form-control-moov @error('contenu') is-invalid @enderror"
                                        placeholder="Ajoutez une information complémentaire sur votre problème..." required>{{ old('contenu') }}</textarea>
                                    @error('contenu')
                                        <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                            <i class="bi bi-exclamation-circle-fill text-danger"></i>{{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <button type="submit" class="btn btn-moov">
                                    <i class="bi bi-send me-1"></i>Envoyer
                                </button>
                            </form>
                        @else
                            <div class="alert alert-secondary border-0 rounded-3 mt-3 mb-0 d-flex align-items-center gap-2">
                                <i class="bi bi-archive-fill"></i>
                                Ce dossier est clôturé. Ouvrez un nouveau ticket si vous avez un autre problème.
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Colonne latérale client --}}
            <div class="col-lg-4">

                {{-- Barre de progression --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-bar-chart-steps text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Avancement</h5>
                    </div>
                    <div class="card-body p-4">
                        @php
                            $etapes = [
                                'nouveau' => ['Demande reçue', 'bi-inbox'],
                                'en_cours' => ['En cours de traitement', 'bi-gear-wide-connected'],
                                'resolu' => ['Problème résolu', 'bi-check-circle'],
                                'clos' => ['Dossier clôturé', 'bi-archive'],
                            ];
                            $etapesOrdre = ['nouveau', 'en_cours', 'resolu', 'clos'];
                            $etapeActuelle = array_search($ticket->statut, $etapesOrdre);
                        @endphp
                        <div class="d-flex flex-column gap-3">
                            @foreach ($etapes as $key => $etape)
                                @php
                                    $indexEtape = array_search($key, $etapesOrdre);
                                    $estFait = $indexEtape <= $etapeActuelle;
                                    $estActuel = $key === $ticket->statut;
                                @endphp
                                <div class="d-flex align-items-center gap-3">
                                    <div
                                        style="width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;
                                        background:{{ $estFait ? 'var(--moov-orange)' : '#f0f0f0' }};
                                        border:2px solid {{ $estActuel ? 'var(--moov-orange)' : ($estFait ? 'var(--moov-orange)' : '#ddd') }};">
                                        <i class="bi {{ $etape[1] }}"
                                            style="color:{{ $estFait ? 'white' : '#aaa' }};font-size:0.85rem;"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium {{ $estFait ? 'text-dark' : 'text-secondary' }}"
                                            style="font-size:0.875rem;">
                                            {{ $etape[0] }}
                                            @if ($estActuel)
                                                <span class="badge bg-orange-light text-orange rounded-pill ms-1"
                                                    style="font-size:0.6rem;">Actuel</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @if (!$loop->last)
                                    <div
                                        style="width:2px;height:16px;
                                        background:{{ $estFait && $indexEtape < $etapeActuelle ? 'var(--moov-orange)' : '#eee' }};
                                        margin-left:17px;">
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Besoin d'aide --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-headset text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Besoin d'aide ?</h5>
                    </div>
                    <div class="card-body p-4">
                        <p class="text-secondary small mb-3">
                            Pour toute urgence, contactez directement notre service client :
                        </p>
                        <div class="d-flex flex-column gap-2">
                            {{-- Bouton d'appel masqué si le ticket est résolu --}}
                            @if ($ticket->statut !== 'resolu' && $ticket->statut !== 'clos')
                                <a href="tel:1010" class="btn btn-outline-orange btn-sm text-start">
                                    <i class="bi bi-telephone-fill me-2"></i>Appeler le 1010 (gratuit)
                                </a>
                            @endif
                            <a href="{{ route('tickets.create') }}" class="btn btn-moov btn-sm">
                                <i class="bi bi-plus-circle me-2"></i>Nouvelle demande
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- ============================================================ --}}
        {{-- ===== VUE INTERNE (admin / technicien) ===== --}}
        {{-- ============================================================ --}}
    @else
        <div class="row g-4">

            {{-- Colonne principale --}}
            <div class="col-lg-8">

                {{-- Détails du ticket --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-circle bg-orange-light">
                                <i class="bi bi-ticket-detailed text-orange"></i>
                            </div>
                            <h5 class="fw-semibold text-blue mb-0">Détails du ticket</h5>
                        </div>
                        <div class="d-flex gap-2">
                            <span class="badge {{ $prioriteColors[$ticket->priorite] }} rounded-pill px-3 py-2">
                                <i class="{{ $prioriteIcons[$ticket->priorite] }} me-1"></i>
                                {{ $ticket->priorite_label }}
                            </span>
                            <span class="badge {{ $statutColors[$ticket->statut] }} rounded-pill px-3 py-2 text-white">
                                <i class="{{ $statutIcons[$ticket->statut] }} me-1"></i>
                                {{ $ticket->statut_label }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <h5 class="fw-semibold text-blue mb-3">{{ $ticket->titre }}</h5>
                        <div class="p-3 bg-light rounded-3 mb-4"
                            style="white-space:pre-wrap;font-size:0.95rem;line-height:1.6;border-left:4px solid var(--moov-orange);">
                            {{ $ticket->description }}
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="info-item d-flex align-items-start gap-3 mb-2">
                                    <div class="info-icon flex-shrink-0">
                                        <i class="bi bi-person text-orange"></i>
                                    </div>
                                    <div>
                                        <div class="small text-secondary text-uppercase mb-1">Client</div>
                                        <div class="text-dark fw-medium">{{ $ticket->client->name }}</div>
                                        <div class="small text-secondary">{{ $ticket->client->email }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item d-flex align-items-start gap-3 mb-2">
                                    <div class="info-icon flex-shrink-0">
                                        <i class="bi bi-person-badge text-orange"></i>
                                    </div>
                                    <div>
                                        <div class="small text-secondary text-uppercase mb-1">Technicien assigné</div>
                                        @if ($ticket->technicien)
                                            <div class="text-dark fw-medium">{{ $ticket->technicien->name }}</div>
                                            <div class="small text-secondary">{{ $ticket->technicien->email }}</div>
                                        @else
                                            <span class="text-secondary fst-italic">— Non assigné —</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item d-flex align-items-start gap-3 mb-2">
                                    <div class="info-icon flex-shrink-0">
                                        <i class="bi bi-building text-orange"></i>
                                    </div>
                                    <div>
                                        <div class="small text-secondary text-uppercase mb-1">Agence</div>
                                        <div class="text-dark fw-medium">{{ $ticket->agence->nom }}</div>
                                        <div class="small text-secondary">{{ $ticket->agence->ville }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-item d-flex align-items-start gap-3 mb-2">
                                    <div class="info-icon flex-shrink-0">
                                        <i class="bi bi-calendar text-orange"></i>
                                    </div>
                                    <div>
                                        <div class="small text-secondary text-uppercase mb-1">Dates</div>
                                        <div class="text-dark">Créé le {{ $ticket->created_at->format('d/m/Y H:i') }}
                                        </div>
                                        <div class="small text-secondary">
                                            Modifié {{ $ticket->updated_at->diffForHumans() }}
                                        </div>
                                        @if ($ticket->resolu_le)
                                            <div class="text-success mt-1">
                                                <i class="bi bi-check-circle me-1"></i>Résolu le
                                                {{ $ticket->resolu_le->format('d/m/Y H:i') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ===== FOOTER : droits séparés admin / technicien ===== --}}
                    @if (auth()->user()->isAdmin())
                        {{-- Admin : Modifier + Intervention + Supprimer --}}
                        <div class="card-footer bg-white border-0 d-flex gap-2 px-4 py-3">
                            <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-outline-orange btn-sm">
                                <i class="bi bi-pencil me-1"></i>Modifier
                            </a>
                            <a href="{{ route('interventions.create', ['ticket_id' => $ticket->id]) }}"
                                class="btn btn-outline-blue btn-sm">
                                <i class="bi bi-wrench-adjustable me-1"></i>Ajouter une intervention
                            </a>
                            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}"
                                onsubmit="return confirm('Supprimer ce ticket ? Cette action est irréversible.')"
                                class="ms-auto">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                    <i class="bi bi-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        </div>
                    @elseif (auth()->user()->isTechnicien())
                        {{-- Technicien : Intervention uniquement --}}
                        <div class="card-footer bg-white border-0 d-flex gap-2 px-4 py-3">
                            <a href="{{ route('interventions.create', ['ticket_id' => $ticket->id]) }}"
                                class="btn btn-outline-blue btn-sm">
                                <i class="bi bi-wrench-adjustable me-1"></i>Ajouter une intervention
                            </a>
                        </div>
                    @endif

                </div>

                {{-- Interventions --}}
                @if ($ticket->interventions->isNotEmpty())
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                            <div class="icon-circle bg-orange-light">
                                <i class="bi bi-wrench-adjustable text-orange"></i>
                            </div>
                            <h5 class="fw-semibold text-blue mb-0">Interventions</h5>
                            <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">
                                {{ $ticket->interventions->count() }}
                            </span>
                        </div>
                        <div class="card-body p-0">
                            @foreach ($ticket->interventions as $inter)
                                <div class="p-4 {{ !$loop->last ? 'border-bottom' : '' }}"
                                    style="border-color:var(--moov-gray) !important;">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="badge bg-orange-light text-orange rounded-pill px-3 py-2">
                                                <i class="bi bi-person-fill me-1"></i>{{ $inter->technicien->name }}
                                            </span>
                                            <span class="small text-secondary">
                                                <i class="bi bi-calendar3 me-1 text-blue"></i>
                                                {{ $inter->date_debut->format('d/m/Y H:i') }}
                                                @if ($inter->date_fin)
                                                    → {{ $inter->date_fin->format('d/m/Y H:i') }}
                                                    <span
                                                        class="badge bg-success text-white ms-1">{{ $inter->duree }}</span>
                                                @else
                                                    <span class="badge bg-orange text-white ms-1">En cours</span>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <a href="{{ route('interventions.edit', $inter) }}"
                                                class="btn btn-sm btn-outline-orange">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('interventions.destroy', $inter) }}"
                                                onsubmit="return confirm('Supprimer cette intervention ?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <p class="mb-2 text-dark">{{ $inter->description }}</p>
                                    @if ($inter->rapport)
                                        <div class="mt-3 p-3 bg-light rounded-3"
                                            style="border-left:3px solid var(--moov-orange);">
                                            <div class="d-flex align-items-center gap-2 mb-2">
                                                <i class="bi bi-file-text text-orange"></i>
                                                <span class="small fw-semibold text-blue">Rapport technique</span>
                                            </div>
                                            <p class="mb-0 small text-secondary" style="white-space:pre-wrap;">
                                                {{ $inter->rapport }}
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Suivis & Commentaires (tous, y compris privés) --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-chat-dots text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Suivis & Commentaires</h5>
                        <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">
                            {{ $ticket->suivis->count() }}
                        </span>
                    </div>
                    <div class="card-body p-4">

                        @forelse($ticket->suivis as $suivi)
                            <div class="d-flex gap-3 mb-4 {{ $suivi->prive ? 'comment-prive' : '' }}">
                                <div class="comment-avatar flex-shrink-0">
                                    <i class="bi bi-person-fill text-orange"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="fw-semibold text-blue">{{ $suivi->user->name }}</span>
                                            <span class="badge bg-blue-light text-blue rounded-pill px-2 py-1"
                                                style="font-size:0.6rem;">
                                                {{ $suivi->user->role_label }}
                                            </span>
                                            @if ($suivi->prive)
                                                <span class="badge bg-orange-light text-orange rounded-pill px-2 py-1"
                                                    style="font-size:0.6rem;">
                                                    <i class="bi bi-lock-fill me-1"></i>Privé
                                                </span>
                                            @endif
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <small class="text-secondary">
                                                {{ $suivi->created_at->diffForHumans() }}
                                            </small>
                                            @if (auth()->id() === $suivi->user_id || auth()->user()->isAdmin())
                                                <form method="POST" action="{{ route('suivis.destroy', $suivi) }}"
                                                    onsubmit="return confirm('Supprimer ce commentaire ?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="mb-0 text-dark" style="white-space:pre-wrap;">{{ $suivi->contenu }}</p>
                                </div>
                            </div>
                            @if (!$loop->last)
                                <hr class="my-3" style="border-color:var(--moov-gray);">
                            @endif
                        @empty
                            <div class="text-center py-4">
                                <div class="empty-state-icon-small mx-auto mb-2">
                                    <i class="bi bi-chat-dots text-orange fs-4"></i>
                                </div>
                                <p class="text-secondary small mb-0">Aucun commentaire pour l'instant.</p>
                            </div>
                        @endforelse

                        <hr class="my-4" style="border-color:var(--moov-gray);">
                        <h6 class="fw-semibold text-blue mb-3">
                            <i class="bi bi-plus-circle text-orange me-1"></i>Ajouter un commentaire
                        </h6>
                        <form method="POST" action="{{ route('suivis.store', $ticket) }}">
                            @csrf
                            <div class="mb-3">
                                <textarea name="contenu" rows="3" class="form-control form-control-moov @error('contenu') is-invalid @enderror"
                                    placeholder="Votre commentaire, mise à jour ou information..." required>{{ old('contenu') }}</textarea>
                                @error('contenu')
                                    <div class="invalid-feedback d-flex align-items-center gap-1 mt-1">
                                        <i class="bi bi-exclamation-circle-fill text-danger"></i>{{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <div class="form-check">
                                    <input type="checkbox" name="prive" value="1" id="prive"
                                        class="form-check-input">
                                    <label for="prive" class="form-check-label small text-secondary">
                                        <i class="bi bi-lock-fill text-orange me-1"></i>
                                        Commentaire privé (non visible par le client)
                                    </label>
                                </div>
                                <button type="submit" class="btn btn-moov ms-auto">
                                    <i class="bi bi-send me-1"></i>Publier
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            {{-- Colonne latérale interne --}}
            <div class="col-lg-4">

                {{-- Changer le statut --}}
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-arrow-repeat text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Changer le statut</h5>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('tickets.statut', $ticket) }}">
                            @csrf @method('PATCH')
                            <div class="mb-3">
                                <select name="statut" class="form-select form-select-moov">
                                    <option value="nouveau" {{ $ticket->statut === 'nouveau' ? 'selected' : '' }}>🔵
                                        Nouveau</option>
                                    <option value="en_cours" {{ $ticket->statut === 'en_cours' ? 'selected' : '' }}>🟡 En
                                        cours</option>
                                    <option value="resolu" {{ $ticket->statut === 'resolu' ? 'selected' : '' }}>🟢
                                        Résolu</option>
                                    <option value="clos" {{ $ticket->statut === 'clos' ? 'selected' : '' }}>⚫ Clos
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-moov w-100">
                                <i class="bi bi-check-circle me-1"></i>Mettre à jour
                            </button>
                        </form>
                    </div>
                </div>

                {{-- Assigner technicien — admin seulement --}}
                @if (auth()->user()->isAdmin())
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                            <div class="icon-circle bg-orange-light">
                                <i class="bi bi-person-check text-orange"></i>
                            </div>
                            <h5 class="fw-semibold text-blue mb-0">Assigner un technicien</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                                @csrf @method('PUT')
                                <input type="hidden" name="titre" value="{{ $ticket->titre }}">
                                <input type="hidden" name="description" value="{{ $ticket->description }}">
                                <input type="hidden" name="priorite" value="{{ $ticket->priorite }}">
                                <input type="hidden" name="categorie" value="{{ $ticket->categorie }}">
                                <input type="hidden" name="agence_id" value="{{ $ticket->agence_id }}">
                                <div class="mb-3">
                                    <select name="technicien_id" class="form-select form-select-moov">
                                        <option value="">— Non assigné —</option>
                                        @foreach ($techniciens as $tech)
                                            <option value="{{ $tech->id }}"
                                                {{ $ticket->technicien_id == $tech->id ? 'selected' : '' }}>
                                                {{ $tech->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-outline-blue w-100">
                                    <i class="bi bi-person-check me-1"></i>Assigner
                                </button>
                            </form>
                        </div>
                    </div>
                @endif

                {{-- Historique --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-clock-history text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Historique</h5>
                    </div>
                    <div class="card-body p-4">
                        @forelse($ticket->historiques as $hist)
                            <div class="timeline-item mb-3">
                                <div class="d-flex gap-2">
                                    <div class="timeline-icon">
                                        <i class="bi {{ $hist->icone }} text-orange"></i>
                                    </div>
                                    <div>
                                        <p class="mb-0 small fw-medium text-blue">{{ $hist->description }}</p>
                                        @if ($hist->ancienne_valeur && $hist->nouvelle_valeur)
                                            <div class="mt-1">
                                                <span class="badge bg-light text-secondary px-2 py-1">
                                                    {{ $hist->ancienne_valeur }}
                                                </span>
                                                <i class="bi bi-arrow-right mx-1 text-orange"></i>
                                                <span class="badge bg-orange-light text-orange px-2 py-1">
                                                    {{ $hist->nouvelle_valeur }}
                                                </span>
                                            </div>
                                        @endif
                                        <div class="small text-secondary mt-1">
                                            <i class="bi bi-person me-1"></i>{{ $hist->user->name }}
                                            <span class="mx-1">·</span>
                                            <i class="bi bi-clock me-1"></i>{{ $hist->created_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @if (!$loop->last)
                                <hr class="my-2" style="border-color:var(--moov-gray);">
                            @endif
                        @empty
                            <div class="text-center py-3">
                                <i class="bi bi-clock-history fs-2 text-orange-light mb-2"></i>
                                <p class="text-secondary small mb-0">Aucun historique</p>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>

    @endif
    {{-- Fin condition client / interne --}}

@endsection

@push('styles')
    <style>
        .info-icon {
            width: 36px;
            height: 36px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .info-icon i {
            font-size: 1.1rem;
        }

        .comment-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .comment-avatar i {
            font-size: 1.2rem;
        }

        .comment-prive {
            background-color: rgba(255, 107, 0, 0.05);
            border-radius: 12px;
            padding: 16px;
            margin-left: -16px;
            margin-right: -16px;
        }

        .timeline-icon {
            width: 32px;
            height: 32px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .timeline-icon i {
            font-size: 1rem;
        }

        .icon-circle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .empty-state-icon-small {
            width: 50px;
            height: 50px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 15px;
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

        .form-control-moov,
        .form-select-moov {
            border: 1.5px solid var(--moov-gray);
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
        }

        .form-control-moov:focus,
        .form-select-moov:focus {
            border-color: var(--moov-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.1);
            outline: none;
        }

        .btn-outline-blue {
            background: var(--moov-light, #f8f9fa);
            color: var(--moov-blue);
            border: 1px solid var(--moov-gray, #dee2e6);
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-outline-blue:hover {
            background: var(--moov-blue);
            color: white;
            border-color: var(--moov-blue);
        }

        .btn-outline-orange {
            background: var(--moov-light, #f8f9fa);
            color: var(--moov-orange);
            border: 1px solid var(--moov-gray, #dee2e6);
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-outline-orange:hover {
            background: var(--moov-orange);
            color: white;
            border-color: var(--moov-orange);
        }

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
