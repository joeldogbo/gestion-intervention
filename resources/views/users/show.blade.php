@extends('layouts.app')

@section('title', $user->name)
@section('page-title', 'Profil utilisateur')
@section('page-subtitle', $user->name)

@section('content')

    <div class="row g-4">
        {{-- Colonne de gauche : Carte de profil --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                {{-- En-tête --}}
                <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                    <div class="icon-circle bg-orange-light">
                        <i class="bi bi-person text-orange"></i>
                    </div>
                    <h5 class="fw-semibold text-blue mb-0">Profil utilisateur</h5>
                    <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">Détails</span>
                </div>

                {{-- Corps --}}
                <div class="card-body p-4">
                    {{-- Avatar --}}
                    <div class="text-center mb-4">
                        <div class="profile-avatar mx-auto mb-3">
                            <i class="bi bi-person-fill text-orange fs-1"></i>
                        </div>
                        <h4 class="fw-bold text-blue mb-1">{{ $user->name }}</h4>

                        {{-- Badge de rôle --}}
                        @php
                            $roleColors = [
                                'admin' => 'bg-blue',
                                'technicien' => 'bg-orange',
                                'client' => 'bg-secondary',
                            ];
                            $roleIcons = [
                                'admin' => 'bi-shield',
                                'technicien' => 'bi-wrench',
                                'client' => 'bi-person',
                            ];
                        @endphp
                        <span
                            class="badge {{ $roleColors[$user->role] ?? 'bg-secondary' }} rounded-pill px-3 py-2 text-white mb-2">
                            <i class="{{ $roleIcons[$user->role] ?? 'bi-person' }} me-1"></i>
                            {{ $user->role_label }}
                        </span>

                        <p class="text-secondary small mb-1">
                            <i class="bi bi-envelope me-1 text-blue"></i>{{ $user->email }}
                        </p>
                        @if ($user->telephone)
                            <p class="text-secondary small mb-0">
                                <i class="bi bi-telephone me-1 text-blue"></i>{{ $user->telephone }}
                            </p>
                        @endif
                    </div>

                    {{-- Informations détaillées --}}
                    <div class="info-list">
                        {{-- Agence --}}
                        <div class="info-item d-flex align-items-start gap-3 mb-3">
                            <div class="info-icon flex-shrink-0">
                                <i class="bi bi-building text-orange"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small text-secondary text-uppercase mb-1">Agence</div>
                                <div class="text-dark fw-medium">{{ $user->agence?->nom ?? '—' }}</div>
                                @if ($user->agence)
                                    <div class="small text-secondary">{{ $user->agence->ville }}</div>
                                @endif
                            </div>
                        </div>

                        {{-- Dates --}}
                        <div class="info-item d-flex align-items-start gap-3 mb-3">
                            <div class="info-icon flex-shrink-0">
                                <i class="bi bi-calendar text-orange"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="small text-secondary text-uppercase mb-1">Membre depuis</div>
                                <div class="text-dark">{{ $user->created_at->format('d/m/Y') }}</div>
                                <div class="small text-secondary">{{ $user->created_at->diffForHumans() }}</div>
                            </div>
                        </div>

                        {{-- Dernière connexion --}}
                        @if ($user->last_login_at)
                            <div class="info-item d-flex align-items-start gap-3 mb-3">
                                <div class="info-icon flex-shrink-0">
                                    <i class="bi bi-clock-history text-orange"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="small text-secondary text-uppercase mb-1">Dernière connexion</div>
                                    <div class="text-dark">{{ $user->last_login_at->format('d/m/Y à H:i') }}</div>
                                </div>
                            </div>
                        @endif

                        {{-- Statistiques rapides --}}
                        <div class="row g-2 mt-4">
                            <div class="col-4">
                                <div class="stat-mini-card bg-orange-light rounded-3 p-2 text-center">
                                    <div class="stat-mini-value text-blue fw-bold fs-5">
                                        {{ $user->ticketsDemandes->count() }}</div>
                                    <div class="stat-mini-label small text-secondary">Créés</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-mini-card bg-orange-light rounded-3 p-2 text-center">
                                    <div class="stat-mini-value text-orange fw-bold fs-5">
                                        {{ $user->ticketsAssignes->count() }}</div>
                                    <div class="stat-mini-label small text-secondary">Assignés</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="stat-mini-card bg-orange-light rounded-3 p-2 text-center">
                                    <div class="stat-mini-value text-success fw-bold fs-5">
                                        {{ $user->interventions->count() }}</div>
                                    <div class="stat-mini-label small text-secondary">Interv.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-orange flex-fill">
                            <i class="bi bi-pencil me-1"></i>
                            Modifier
                        </a>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-blue flex-fill">
                            <i class="bi bi-arrow-left me-1"></i>
                            Retour
                        </a>
                    </div>
                </div>

                {{-- Pied de carte --}}
                <div class="card-footer bg-white border-0 px-4 py-3">
                    <div class="d-flex justify-content-between small text-secondary">
                        <span>
                            <i class="bi bi-calendar-plus me-1 text-blue"></i>
                            Créé {{ $user->created_at->diffForHumans() }}
                        </span>
                        <span>
                            <i class="bi bi-arrow-repeat me-1 text-orange"></i>
                            Modifié {{ $user->updated_at->diffForHumans() }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne de droite : Tickets et Interventions --}}
        <div class="col-lg-8">
            {{-- Tickets créés par l'utilisateur --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-ticket-detailed text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Tickets créés</h5>
                        <span
                            class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">{{ $user->ticketsDemandes->count() }}</span>
                    </div>
                    <a href="{{ route('tickets.index', ['client_id' => $user->id]) }}"
                        class="btn btn-outline-blue btn-sm">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="card-body p-0">
                    @if ($user->ticketsDemandes->isEmpty())
                        <div class="text-center py-4">
                            <div class="empty-state-icon-small mx-auto mb-2">
                                <i class="bi bi-ticket text-orange fs-4"></i>
                            </div>
                            <p class="text-secondary small mb-0">Aucun ticket créé</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-blue text-uppercase small fw-semibold px-4">N°</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Titre</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Statut</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Priorité</th>
                                        <th class="text-end px-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user->ticketsDemandes->take(5) as $ticket)
                                        <tr>
                                            <td class="px-4">
                                                <span
                                                    class="text-orange fw-semibold font-monospace">{{ $ticket->numero }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="fw-medium text-dark">{{ Str::limit($ticket->titre, 40) }}</span>
                                                <div class="small text-secondary">
                                                    <i
                                                        class="bi bi-calendar3 me-1 text-blue"></i>{{ $ticket->created_at->format('d/m/Y') }}
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statutColors = [
                                                        'nouveau' => 'bg-blue',
                                                        'en_cours' => 'bg-orange',
                                                        'resolu' => 'bg-success',
                                                        'clos' => 'bg-secondary',
                                                    ];
                                                @endphp
                                                <span
                                                    class="badge {{ $statutColors[$ticket->statut] ?? 'bg-secondary' }} rounded-pill px-3 py-2 text-white">
                                                    {{ $ticket->statut_label }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $prioriteColors = [
                                                        'faible' => 'bg-secondary',
                                                        'moyen' => 'bg-info text-dark',
                                                        'urgent' => 'bg-warning text-dark',
                                                        'critique' => 'bg-danger',
                                                    ];
                                                @endphp
                                                <span
                                                    class="badge {{ $prioriteColors[$ticket->priorite] ?? 'bg-secondary' }} rounded-pill px-3 py-2">
                                                    {{ $ticket->priorite_label }}
                                                </span>
                                            </td>
                                            <td class="text-end px-4">
                                                <a href="{{ route('tickets.show', $ticket) }}"
                                                    class="btn btn-sm btn-outline-blue" title="Voir le ticket">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Tickets assignés (si technicien) --}}
            @if ($user->isTechnicien() && $user->ticketsAssignes->isNotEmpty())
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-circle bg-orange-light">
                                <i class="bi bi-ticket-detailed text-orange"></i>
                            </div>
                            <h5 class="fw-semibold text-blue mb-0">Tickets assignés</h5>
                            <span
                                class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">{{ $user->ticketsAssignes->count() }}</span>
                        </div>
                        <a href="{{ route('tickets.index', ['technicien_id' => $user->id]) }}"
                            class="btn btn-outline-blue btn-sm">
                            Voir tout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-blue text-uppercase small fw-semibold px-4">N°</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Titre</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Statut</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Priorité</th>
                                        <th class="text-end px-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user->ticketsAssignes->take(5) as $ticket)
                                        <tr>
                                            <td class="px-4">
                                                <span
                                                    class="text-orange fw-semibold font-monospace">{{ $ticket->numero }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="fw-medium text-dark">{{ Str::limit($ticket->titre, 40) }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge {{ $statutColors[$ticket->statut] ?? 'bg-secondary' }} rounded-pill px-3 py-2 text-white">
                                                    {{ $ticket->statut_label }}
                                                </span>
                                            </td>
                                            <td>
                                                <span
                                                    class="badge {{ $prioriteColors[$ticket->priorite] ?? 'bg-secondary' }} rounded-pill px-3 py-2">
                                                    {{ $ticket->priorite_label }}
                                                </span>
                                            </td>
                                            <td class="text-end px-4">
                                                <a href="{{ route('tickets.show', $ticket) }}"
                                                    class="btn btn-sm btn-outline-blue">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Interventions (si technicien) --}}
            @if ($user->isTechnicien() && $user->interventions->isNotEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-circle bg-orange-light">
                                <i class="bi bi-wrench-adjustable text-orange"></i>
                            </div>
                            <h5 class="fw-semibold text-blue mb-0">Interventions réalisées</h5>
                            <span
                                class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">{{ $user->interventions->count() }}</span>
                        </div>
                        <a href="{{ route('interventions.index', ['technicien_id' => $user->id]) }}"
                            class="btn btn-outline-blue btn-sm">
                            Voir tout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-blue text-uppercase small fw-semibold px-4">Ticket</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Début</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Fin</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Durée</th>
                                        <th class="text-end px-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($user->interventions->take(5) as $intervention)
                                        <tr>
                                            <td class="px-4">
                                                <span
                                                    class="text-orange fw-semibold font-monospace">{{ $intervention->ticket->numero ?? '—' }}</span>
                                            </td>
                                            <td>
                                                <span
                                                    class="text-secondary">{{ $intervention->date_debut->format('d/m/Y H:i') }}</span>
                                            </td>
                                            <td>
                                                @if ($intervention->date_fin)
                                                    <span
                                                        class="text-secondary">{{ $intervention->date_fin->format('d/m/Y H:i') }}</span>
                                                @else
                                                    <span class="badge bg-orange text-white">En cours</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($intervention->date_fin)
                                                    <span
                                                        class="badge bg-success text-white">{{ $intervention->duree }}</span>
                                                @else
                                                    <span class="text-secondary">—</span>
                                                @endif
                                            </td>
                                            <td class="text-end px-4">
                                                <a href="{{ route('interventions.show', $intervention) }}"
                                                    class="btn btn-sm btn-outline-blue">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

@endsection

@push('styles')
    <style>
        /* ===== AVATAR PROFIL ===== */
        .profile-avatar {
            width: 100px;
            height: 100px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 3px solid rgba(255, 107, 0, 0.2);
        }

        /* ===== ICONES D'INFORMATION ===== */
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

        /* ===== STATISTIQUES MINI ===== */
        .stat-mini-card {
            transition: transform 0.2s ease;
        }

        .stat-mini-card:hover {
            transform: translateY(-2px);
        }

        .stat-mini-value {
            line-height: 1.2;
            margin-bottom: 2px;
        }

        .stat-mini-label {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            opacity: 0.8;
        }

        /* ===== ICONE CIRCLE ===== */
        .icon-circle {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state-icon-small {
            width: 50px;
            height: 50px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== COULEURS DE FOND ===== */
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

        /* ===== COULEURS DE TEXTE ===== */
        .text-blue {
            color: var(--moov-blue) !important;
        }

        .text-orange {
            color: var(--moov-orange) !important;
        }

        /* ===== BOUTONS ===== */
        .btn-outline-blue {
            background: var(--moov-light);
            color: var(--moov-blue);
            border: 1px solid var(--moov-gray);
            border-radius: 8px;
            padding: 6px 12px;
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
            background: var(--moov-light);
            color: var(--moov-orange);
            border: 1px solid var(--moov-gray);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-outline-orange:hover {
            background: var(--moov-orange);
            color: white;
            border-color: var(--moov-orange);
        }

        /* ===== TABLEAUX ===== */
        .table th {
            border-bottom-width: 1px;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .table td {
            padding-top: 16px;
            padding-bottom: 16px;
        }

        /* ===== BADGES ===== */
        .badge {
            font-weight: 500;
            font-size: 0.75rem;
        }

        /* ===== ANIMATION ===== */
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
