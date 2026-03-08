@extends('layouts.app')

@section('title', 'Tableau de bord')
@section('page-title', 'Tableau de bord')
@section('page-subtitle', 'Vue d\'ensemble — ' . now()->isoFormat('dddd D MMMM YYYY'))

@section('content')

    {{-- ===== CARTES STATISTIQUES PRINCIPALES ===== --}}
    <div class="row g-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-ticket-detailed text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Total tickets</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $stats['total'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light">
                        <i class="bi bi-circle text-blue fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Nouveaux</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $stats['nouveau'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-arrow-repeat text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">En cours</span>
                        <h3 class="stat-number text-orange fw-bold mb-0">{{ $stats['en_cours'] }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-3">
            <div class="card stat-card h-100 border-0 shadow-sm">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-light">
                        <i class="bi bi-check-circle text-success fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Résolus</span>
                        <h3 class="stat-number text-success fw-bold mb-0">{{ $stats['resolu'] }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (auth()->user()->isAdmin())
        {{-- ===== STATS ADMIN SUPPLÉMENTAIRES ===== --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon-lg bg-blue-light">
                            <i class="bi bi-people-fill text-blue fs-2"></i>
                        </div>
                        <div>
                            <span class="stat-label text-uppercase small text-secondary">Utilisateurs</span>
                            <h3 class="stat-number-lg text-blue fw-bold mb-0">{{ $totalUsers }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon-lg bg-orange-light">
                            <i class="bi bi-wrench-adjustable-circle-fill text-orange fs-2"></i>
                        </div>
                        <div>
                            <span class="stat-label text-uppercase small text-secondary">Techniciens</span>
                            <h3 class="stat-number-lg text-orange fw-bold mb-0">{{ $totalTechniciens }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon-lg bg-success-light">
                            <i class="bi bi-building-fill text-success fs-2"></i>
                        </div>
                        <div>
                            <span class="stat-label text-uppercase small text-secondary">Agences</span>
                            <h3 class="stat-number-lg text-success fw-bold mb-0">{{ $totalAgences }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="row g-4">
        {{-- ===== TICKETS RÉCENTS ===== --}}
        <div class="{{ auth()->user()->isAdmin() ? 'col-lg-8' : 'col-12' }}">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-ticket-detailed text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Tickets récents</h5>
                    </div>
                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-moov btn-sm">
                        Voir tout <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="card-body p-0">
                    @if ($ticketsRecents->isEmpty())
                        <div class="text-center py-5">
                            <div class="empty-state-icon mx-auto mb-3">
                                <i class="bi bi-inbox text-orange fs-1"></i>
                            </div>
                            <p class="text-secondary mb-0">Aucun ticket récent</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-blue text-uppercase small fw-semibold px-4">N°</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Titre</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Priorité</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Statut</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Agence</th>
                                        <th class="text-end px-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ticketsRecents as $ticket)
                                        <tr>
                                            <td class="px-4">
                                                <span
                                                    class="text-orange fw-semibold font-monospace">{{ $ticket->numero }}</span>
                                            </td>
                                            <td>
                                                <div class="fw-medium text-dark">{{ Str::limit($ticket->titre, 40) }}</div>
                                                <div class="small text-secondary">
                                                    <i
                                                        class="bi bi-person text-blue me-1"></i>{{ $ticket->client->name }}
                                                    <span class="mx-1">·</span>
                                                    <i
                                                        class="bi bi-clock text-blue me-1"></i>{{ $ticket->created_at->diffForHumans() }}
                                                </div>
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
                                                <span class="text-secondary">
                                                    <i class="bi bi-building text-blue me-1"></i>{{ $ticket->agence->nom }}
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
        </div>

        @if (auth()->user()->isAdmin())
            {{-- ===== STATS PAR AGENCE ===== --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                        <div class="icon-circle bg-success-light">
                            <i class="bi bi-building text-success"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Tickets par agence</h5>
                    </div>
                    <div class="card-body p-0">
                        <ul class="list-group list-group-flush">
                            @forelse($statsAgences as $agence)
                                <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                                    <div>
                                        <div class="fw-medium text-dark">{{ $agence->nom }}</div>
                                        <small class="text-secondary">
                                            <i class="bi bi-ticket text-orange me-1"></i>
                                            {{ $agence->tickets_count }} ticket(s)
                                        </small>
                                    </div>
                                    <span class="badge bg-orange rounded-pill px-3 py-2 text-white">
                                        {{ $agence->tickets_ouverts_count }} ouvert(s)
                                    </span>
                                </li>
                            @empty
                                <li class="list-group-item text-center py-4 text-secondary">
                                    <i class="bi bi-building fs-1 d-block mb-2 text-gray"></i>
                                    Aucune agence
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @if (!auth()->user()->isClient() && $interventionsRecentes->isNotEmpty())
        {{-- ===== DERNIÈRES INTERVENTIONS ===== --}}
        <div class="row g-4 mt-2">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                        <div class="d-flex align-items-center gap-2">
                            <div class="icon-circle bg-orange-light">
                                <i class="bi bi-wrench-adjustable text-orange"></i>
                            </div>
                            <h5 class="fw-semibold text-blue mb-0">Dernières interventions</h5>
                        </div>
                        <a href="{{ route('interventions.index') }}" class="btn btn-outline-moov btn-sm">
                            Voir tout <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>

                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-blue text-uppercase small fw-semibold px-4">Ticket</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Description</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Technicien</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Début</th>
                                        <th class="text-blue text-uppercase small fw-semibold px-4">Fin / Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($interventionsRecentes as $inter)
                                        <tr>
                                            <td class="px-4">
                                                <a href="{{ route('tickets.show', $inter->ticket) }}"
                                                    class="text-decoration-none text-orange fw-semibold font-monospace">
                                                    {{ $inter->ticket->numero }}
                                                </a>
                                            </td>
                                            <td>
                                                <span class="text-dark">{{ Str::limit($inter->description, 60) }}</span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="tech-avatar">
                                                        <i class="bi bi-person-fill text-orange"></i>
                                                    </div>
                                                    <span class="text-dark">{{ $inter->technicien->name }}</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-secondary">
                                                    <i class="bi bi-calendar3 text-blue me-1"></i>
                                                    {{ $inter->date_debut->format('d/m/Y H:i') }}
                                                </span>
                                            </td>
                                            <td class="px-4">
                                                @if ($inter->date_fin)
                                                    <span class="badge bg-success rounded-pill px-3 py-2 text-white">
                                                        <i class="bi bi-check-circle me-1"></i>Terminée ·
                                                        {{ $inter->duree }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-orange rounded-pill px-3 py-2 text-white">
                                                        <i class="bi bi-hourglass-split me-1"></i>En cours
                                                    </span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

@endsection

@push('styles')
    <style>
        /* ===== VARIABLES SUPPLEMENTAIRES ===== */
        :root {
            --blue-light: rgba(0, 51, 160, 0.1);
            --orange-light: rgba(255, 107, 0, 0.1);
            --success-light: rgba(25, 135, 84, 0.1);
            --gray-light: #F8FAFD;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            cursor: default;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon-lg {
            width: 64px;
            height: 64px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .icon-circle {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tech-avatar {
            width: 28px;
            height: 28px;
            background: var(--orange-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .tech-avatar i {
            font-size: 0.8rem;
        }

        /* ===== COULEURS DE FOND ===== */
        .bg-orange-light {
            background: var(--orange-light);
        }

        .bg-blue-light {
            background: var(--blue-light);
        }

        .bg-success-light {
            background: var(--success-light);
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

        .text-gray {
            color: var(--moov-gray);
        }

        /* ===== BOUTONS ===== */
        .btn-outline-blue {
            background: var(--gray-light);
            color: var(--moov-blue);
            border: 1px solid var(--moov-gray);
            border-radius: 10px;
            padding: 6px 12px;
            transition: all 0.2s ease;
        }

        .btn-outline-blue:hover {
            background: var(--moov-blue);
            color: white;
            border-color: var(--moov-blue);
        }

        .btn-outline-moov {
            background: var(--gray-light);
            color: var(--moov-blue);
            border: 1px solid var(--moov-gray);
            border-radius: 10px;
            padding: 6px 14px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .btn-outline-moov:hover {
            background: var(--moov-orange);
            color: white;
            border-color: var(--moov-orange);
        }

        /* ===== STATISTIQUES ===== */
        .stat-number {
            font-size: 2rem;
            line-height: 1.2;
        }

        .stat-number-lg {
            font-size: 2.2rem;
            line-height: 1.2;
        }

        .stat-label {
            letter-spacing: 0.3px;
            opacity: 0.8;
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

        /* ===== EMPTY STATE ===== */
        .empty-state-icon {
            width: 70px;
            height: 70px;
            background: var(--orange-light);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== BADGES ===== */
        .badge {
            font-weight: 500;
            font-size: 0.75rem;
        }

        /* ===== LIST GROUP ===== */
        .list-group-item {
            border-color: var(--moov-gray);
        }

        .list-group-item:last-child {
            border-bottom: none;
        }
    </style>
@endpush
