@extends('layouts.app')

@section('title', 'Secteurs')
@section('page-title', 'Gestion des secteurs')
@section('page-subtitle', 'Liste et gestion des secteurs Moov Africa CI')

@section('content')

    {{-- Cartes statistiques rapides --}}
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-building text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Total secteurs</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $agences->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light">
                        <i class="bi bi-people text-blue fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Utilisateurs</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $totalUsers ?? '—' }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-ticket-detailed text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Tickets</span>
                        <h3 class="stat-number text-orange fw-bold mb-0">{{ $totalTickets ?? '—' }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Carte principale --}}
    <div class="card border-0 shadow-sm">
        {{-- En-tête --}}
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-circle bg-orange-light">
                    <i class="bi bi-building text-orange"></i>
                </div>
                <h5 class="fw-semibold text-blue mb-0">Liste des secteurs</h5>
                <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">{{ $agences->count() }}
                    secteur(s)</span>
            </div>
            <a href="{{ route('agences.create') }}" class="btn btn-moov btn-sm">
                <i class="bi bi-plus-lg me-1"></i>
                Nouvelle agence
            </a>
        </div>

        {{-- Corps --}}
        <div class="card-body p-0">
            @if ($agences->isEmpty())
                <div class="text-center py-5">
                    <div class="empty-state-icon mx-auto mb-3">
                        <i class="bi bi-building text-orange fs-1"></i>
                    </div>
                    <h6 class="text-blue fw-semibold mb-2">Aucun secteur</h6>
                    <p class="text-secondary small mb-3">Commencez par créer votre premier secteur</p>
                    <a href="{{ route('agences.create') }}" class="btn btn-moov btn-sm">
                        <i class="bi bi-plus-lg me-1"></i>
                        Créer un secteur
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-blue text-uppercase small fw-semibold px-4" style="width: 60px;">#</th>
                                <th class="text-blue text-uppercase small fw-semibold">Nom du secteur</th>
                                <th class="text-blue text-uppercase small fw-semibold">Adresse</th>
                                <th class="text-blue text-uppercase small fw-semibold">Ville</th>
                                <th class="text-blue text-uppercase small fw-semibold text-center">Utilisateurs</th>
                                <th class="text-blue text-uppercase small fw-semibold text-center">Tickets</th>
                                <th class="text-blue text-uppercase small fw-semibold text-end px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($agences as $agence)
                                <tr class="align-middle">
                                    <td class="px-4">
                                        <span class="fw-medium text-secondary">#{{ $agence->id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="icon-circle bg-orange-light" style="width: 32px; height: 32px;">
                                                <i class="bi bi-building text-orange" style="font-size: 0.9rem;"></i>
                                            </div>
                                            <div>
                                                <span class="fw-semibold text-dark">{{ $agence->nom }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-secondary">
                                            <i class="bi bi-geo-alt text-blue me-1"></i>
                                            {{ $agence->adresse }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-orange-light text-orange rounded-pill px-3 py-2">
                                            <i class="bi bi-pin-map me-1"></i>
                                            {{ $agence->ville }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-blue-light text-blue rounded-pill px-3 py-2">
                                            <i class="bi bi-people me-1"></i>
                                            {{ $agence->users_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-orange-light text-orange rounded-pill px-3 py-2">
                                            <i class="bi bi-ticket me-1"></i>
                                            {{ $agence->tickets_count ?? 0 }}
                                        </span>
                                    </td>
                                    <td class="text-end px-4">
                                        <div class="d-flex gap-1 justify-content-end">
                                            {{-- Voir --}}
                                            <a href="{{ route('agences.show', $agence) }}"
                                                class="btn btn-sm btn-outline-blue" title="Voir les détails">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Modifier --}}
                                            <a href="{{ route('agences.edit', $agence) }}"
                                                class="btn btn-sm btn-outline-orange" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            {{-- Supprimer --}}
                                            <form method="POST" action="{{ route('agences.destroy', $agence) }}"
                                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette agence ? Cette action est irréversible.')"
                                                class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Supprimer">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($agences->hasPages())
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-top">
                        <div class="small text-secondary">
                            Affichage de {{ $agences->firstItem() }} à {{ $agences->lastItem() }} sur
                            {{ $agences->total() }} secteurs
                        </div>
                        <div>
                            {{ $agences->links() }}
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
            font-size: 2rem;
            line-height: 1.2;
        }

        .stat-label {
            letter-spacing: 0.3px;
            opacity: 0.8;
        }

        /* ===== ICONS ===== */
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
