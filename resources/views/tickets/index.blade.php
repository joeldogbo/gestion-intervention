@extends('layouts.app')

@section('title', 'Tickets')
@section('page-title', 'Gestion des tickets')
@section('page-subtitle', $tickets->total() . ' ticket(s) au total')

@section('content')

    {{-- ===== CARTES STATISTIQUES ===== --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-ticket-detailed text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Total tickets</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $stats['total'] ?? $tickets->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light">
                        <i class="bi bi-circle text-blue fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Nouveaux</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $stats['nouveau'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-arrow-repeat text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">En cours</span>
                        <h3 class="stat-number text-orange fw-bold mb-0">{{ $stats['en_cours'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-light">
                        <i class="bi bi-check-circle text-success fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Résolus</span>
                        <h3 class="stat-number text-success fw-bold mb-0">{{ $stats['resolu'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== FILTRES ===== --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('tickets.index') }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold text-blue">
                        <i class="bi bi-search text-orange me-1"></i>Recherche
                    </label>
                    <input type="text" name="search" class="form-control form-control-sm filter-input"
                        placeholder="Titre, numéro..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-blue">
                        <i class="bi bi-arrow-repeat text-orange me-1"></i>Statut
                    </label>
                    <select name="statut" class="form-select form-select-sm filter-select">
                        <option value="">Tous les statuts</option>
                        <option value="nouveau" {{ request('statut') === 'nouveau' ? 'selected' : '' }}>Nouveau</option>
                        <option value="en_cours" {{ request('statut') === 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="resolu" {{ request('statut') === 'resolu' ? 'selected' : '' }}>Résolu</option>
                        <option value="clos" {{ request('statut') === 'clos' ? 'selected' : '' }}>Clos</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold text-blue">
                        <i class="bi bi-flag text-orange me-1"></i>Priorité
                    </label>
                    <select name="priorite" class="form-select form-select-sm filter-select">
                        <option value="">Toutes</option>
                        <option value="faible" {{ request('priorite') === 'faible' ? 'selected' : '' }}>Faible</option>
                        <option value="moyen" {{ request('priorite') === 'moyen' ? 'selected' : '' }}>Moyen</option>
                        <option value="urgent" {{ request('priorite') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                        <option value="critique" {{ request('priorite') === 'critique' ? 'selected' : '' }}>Critique
                        </option>
                    </select>
                </div>
                @if (!auth()->user()->isClient())
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-blue">
                            <i class="bi bi-building text-orange me-1"></i>Agence
                        </label>
                        <select name="agence_id" class="form-select form-select-sm filter-select">
                            <option value="">Toutes les agences</option>
                            @foreach ($agences as $agence)
                                <option value="{{ $agence->id }}"
                                    {{ request('agence_id') == $agence->id ? 'selected' : '' }}>
                                    {{ $agence->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-moov btn-sm flex-fill">
                        <i class="bi bi-filter me-1"></i>Filtrer
                    </button>
                    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm" title="Réinitialiser">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ===== TABLEAU DES TICKETS ===== --}}
    <div class="card border-0 shadow-sm">
        {{-- En-tête --}}
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-circle bg-orange-light">
                    <i class="bi bi-ticket-detailed text-orange"></i>
                </div>
                <h5 class="fw-semibold text-blue mb-0">Liste des tickets</h5>
                <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">{{ $tickets->count() }}
                    affiché(s)</span>
            </div>
            @if (auth()->user()->isClient())
                <a href="{{ route('tickets.create') }}" class="btn btn-moov btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>
                    Nouvelle demande
                </a>
            @endif
        </div>

        {{-- Corps --}}
        <div class="card-body p-0">
            @if ($tickets->isEmpty())
                <div class="text-center py-5">
                    <div class="empty-state-icon mx-auto mb-3">
                        <i class="bi bi-ticket-detailed text-orange fs-1"></i>
                    </div>
                    <h6 class="text-blue fw-semibold mb-2">Aucun ticket trouvé</h6>
                    <p class="text-secondary small mb-3">Aucun ticket ne correspond à vos critères de recherche</p>
                    @if (auth()->user()->isClient())
                        <a href="{{ route('tickets.create') }}" class="btn btn-moov btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>
                            Nouvelle demande
                        </a>
                    @endif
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
                                <th class="text-blue text-uppercase small fw-semibold">Client</th>
                                <th class="text-blue text-uppercase small fw-semibold">Technicien</th>
                                <th class="text-blue text-uppercase small fw-semibold">Agence</th>
                                <th class="text-blue text-uppercase small fw-semibold">Créé le</th>
                                <th class="text-blue text-uppercase small fw-semibold text-end px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tickets as $ticket)
                                <tr>
                                    <td class="px-4">
                                        <span class="text-orange fw-semibold font-monospace">{{ $ticket->numero }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('tickets.show', $ticket) }}"
                                            class="text-decoration-none fw-medium text-dark">
                                            {{ Str::limit($ticket->titre, 40) }}
                                        </a>
                                        <div class="small text-secondary">
                                            <i
                                                class="bi bi-calendar3 me-1 text-blue"></i>{{ $ticket->created_at->format('d/m/Y') }}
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
                                            $prioriteIcons = [
                                                'faible' => 'bi-arrow-down',
                                                'moyen' => 'bi-dash',
                                                'urgent' => 'bi-arrow-up',
                                                'critique' => 'bi-exclamation-triangle',
                                            ];
                                        @endphp
                                        <span
                                            class="badge {{ $prioriteColors[$ticket->priorite] ?? 'bg-secondary' }} rounded-pill px-3 py-2">
                                            <i class="{{ $prioriteIcons[$ticket->priorite] ?? 'bi-flag' }} me-1"></i>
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
                                            $statutIcons = [
                                                'nouveau' => 'bi-circle',
                                                'en_cours' => 'bi-arrow-repeat',
                                                'resolu' => 'bi-check-circle',
                                                'clos' => 'bi-check-circle-fill',
                                            ];
                                        @endphp
                                        <span
                                            class="badge {{ $statutColors[$ticket->statut] ?? 'bg-secondary' }} rounded-pill px-3 py-2 text-white">
                                            <i class="{{ $statutIcons[$ticket->statut] ?? 'bi-ticket' }} me-1"></i>
                                            {{ $ticket->statut_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <i class="bi bi-person text-blue"></i>
                                            <small class="text-secondary">{{ $ticket->client->name }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if ($ticket->technicien)
                                            <div class="d-flex align-items-center gap-1">
                                                <i class="bi bi-person-badge text-orange"></i>
                                                <small class="text-secondary">{{ $ticket->technicien->name }}</small>
                                            </div>
                                        @else
                                            <span class="small text-muted fst-italic">— Non assigné —</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-1">
                                            <i class="bi bi-building text-blue"></i>
                                            <small class="text-secondary">{{ $ticket->agence->nom }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-secondary">{{ $ticket->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td class="text-end px-4">
                                        <div class="d-flex gap-1 justify-content-end">
                                            {{-- Voir --}}
                                            <a href="{{ route('tickets.show', $ticket) }}"
                                                class="btn btn-sm btn-outline-blue" title="Voir le ticket">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Modifier --}}
                                            @if (auth()->user()->isAdmin() || ($ticket->statut === 'nouveau' && $ticket->client_id === auth()->id()))
                                                <a href="{{ route('tickets.edit', $ticket) }}"
                                                    class="btn btn-sm btn-outline-orange" title="Modifier">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            @endif

                                            {{-- Supprimer --}}
                                            @if (auth()->user()->isAdmin())
                                                <form method="POST" action="{{ route('tickets.destroy', $ticket) }}"
                                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce ticket ? Cette action est irréversible.')"
                                                    class="d-inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger"
                                                        title="Supprimer">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($tickets->hasPages())
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-top">
                        <div class="small text-secondary">
                            Affichage de {{ $tickets->firstItem() }} à {{ $tickets->lastItem() }} sur
                            {{ $tickets->total() }} tickets
                        </div>
                        <div>
                            {{ $tickets->links() }}
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </div>

@endsection

@push('styles')
    <style>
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

        .stat-number {
            font-size: 1.8rem;
            line-height: 1.2;
        }

        .stat-label {
            letter-spacing: 0.3px;
            opacity: 0.8;
        }

        /* ===== FILTRES ===== */
        .filter-input,
        .filter-select {
            border: 1.5px solid var(--moov-gray);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.85rem;
            background-color: var(--moov-white);
            transition: all 0.2s ease;
        }

        .filter-input:focus,
        .filter-select:focus {
            border-color: var(--moov-orange);
            box-shadow: 0 0 0 4px rgba(255, 107, 0, 0.1);
            outline: none;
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

        /* ===== COULEURS DE FOND ===== */
        .bg-orange-light {
            background-color: rgba(255, 107, 0, 0.1);
        }

        .bg-blue-light {
            background-color: rgba(0, 51, 160, 0.05);
        }

        .bg-success-light {
            background-color: rgba(25, 135, 84, 0.1);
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
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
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
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-outline-orange:hover {
            background: var(--moov-orange);
            color: white;
            border-color: var(--moov-orange);
        }

        .btn-outline-danger {
            background: var(--moov-light);
            color: #dc3545;
            border: 1px solid var(--moov-gray);
            border-radius: 8px;
            width: 32px;
            height: 32px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-outline-danger:hover {
            background: #dc3545;
            color: white;
            border-color: #dc3545;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state-icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* ===== TABLEAU ===== */
        .table th {
            border-bottom-width: 1px;
            padding-top: 14px;
            padding-bottom: 14px;
        }

        .table td {
            padding-top: 16px;
            padding-bottom: 16px;
        }

        /* ===== PAGINATION ===== */
        .pagination {
            gap: 4px;
            margin-bottom: 0;
        }

        .pagination .page-link {
            border: 1px solid var(--moov-gray);
            color: var(--moov-text);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.85rem;
            transition: all 0.2s ease;
        }

        .pagination .page-link:hover {
            background-color: var(--moov-orange);
            border-color: var(--moov-orange);
            color: white;
        }

        .pagination .page-item.active .page-link {
            background-color: var(--moov-blue);
            border-color: var(--moov-blue);
            color: white;
        }
    </style>
@endpush
