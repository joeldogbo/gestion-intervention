@extends('layouts.app')

@section('title', $agence->nom)
@section('page-title', $agence->nom)
@section('page-subtitle', 'Détails de l\'agence')

@section('content')

    <div class="row g-4">
        {{-- Colonne de gauche : Informations de l'agence --}}
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                {{-- En-tête --}}
                <div class="card-header bg-white border-0 d-flex align-items-center gap-2 py-3 px-4">
                    <div class="icon-circle bg-orange-light">
                        <i class="bi bi-building text-orange"></i>
                    </div>
                    <h5 class="fw-semibold text-blue mb-0">Informations</h5>
                    <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">Agence</span>
                </div>

                {{-- Corps --}}
                <div class="card-body p-4">
                    {{-- Carte de visite --}}
                    <div class="text-center mb-4">
                        <div class="agency-avatar mx-auto mb-3">
                            <i class="bi bi-building fs-1 text-orange"></i>
                        </div>
                        <h4 class="fw-bold text-blue mb-1">{{ $agence->nom }}</h4>
                        <p class="small text-secondary mb-0">{{ $agence->ville }}</p>
                    </div>

                    {{-- Détails sous forme de liste --}}
                    <div class="info-list">
                        {{-- Adresse --}}
                        <div class="info-item d-flex align-items-start gap-3 mb-3">
                            <div class="info-icon flex-shrink-0">
                                <i class="bi bi-geo-alt-fill text-orange"></i>
                            </div>
                            <div>
                                <div class="small text-secondary text-uppercase mb-1">Adresse</div>
                                <div class="text-dark">{{ $agence->adresse }}</div>
                            </div>
                        </div>

                        {{-- Ville --}}
                        <div class="info-item d-flex align-items-start gap-3 mb-3">
                            <div class="info-icon flex-shrink-0">
                                <i class="bi bi-pin-map-fill text-orange"></i>
                            </div>
                            <div>
                                <div class="small text-secondary text-uppercase mb-1">Ville</div>
                                <div class="text-dark">{{ $agence->ville }}</div>
                            </div>
                        </div>

                        {{-- Statistiques --}}
                        <div class="row g-2 mt-3">
                            <div class="col-6">
                                <div class="stat-mini-card bg-orange-light rounded-3 p-3 text-center">
                                    <div class="stat-mini-value text-blue fw-bold fs-4">{{ $agence->users->count() }}</div>
                                    <div class="stat-mini-label small text-secondary">Utilisateurs</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-mini-card bg-orange-light rounded-3 p-3 text-center">
                                    <div class="stat-mini-value text-orange fw-bold fs-4">{{ $agence->tickets->count() }}
                                    </div>
                                    <div class="stat-mini-label small text-secondary">Tickets</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Boutons d'action --}}
                    <div class="d-flex gap-2 mt-4 pt-2 border-top">
                        <a href="{{ route('agences.edit', $agence) }}" class="btn btn-outline-orange flex-fill"
                            style="border-width: 1.5px;">
                            <i class="bi bi-pencil me-1"></i>
                            Modifier
                        </a>
                        <a href="{{ route('agences.index') }}" class="btn btn-outline-blue flex-fill">
                            <i class="bi bi-arrow-left me-1"></i>
                            Retour
                        </a>
                    </div>
                </div>

                {{-- Pied de carte avec métadonnées --}}
                <div class="card-footer bg-white border-0 px-4 py-3">
                    <div class="d-flex justify-content-between small text-secondary">
                        <span><i class="bi bi-calendar-plus me-1 text-blue"></i>Créée
                            {{ $agence->created_at->diffForHumans() }}</span>
                        <span><i class="bi bi-arrow-repeat me-1 text-orange"></i>Mise à jour
                            {{ $agence->updated_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Colonne de droite : Utilisateurs de l'agence --}}
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                {{-- En-tête --}}
                <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
                    <div class="d-flex align-items-center gap-2">
                        <div class="icon-circle bg-orange-light">
                            <i class="bi bi-people text-orange"></i>
                        </div>
                        <h5 class="fw-semibold text-blue mb-0">Utilisateurs</h5>
                        <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">{{ $agence->users->count() }}
                            inscrit(s)</span>
                    </div>
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('users.create', ['agence_id' => $agence->id]) }}" class="btn btn-moov btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>
                            Nouvel utilisateur
                        </a>
                    @endif
                </div>

                {{-- Corps --}}
                <div class="card-body p-0">
                    @if ($agence->users->isEmpty())
                        <div class="text-center py-5">
                            <div class="empty-state-icon mx-auto mb-3">
                                <i class="bi bi-people text-orange fs-1"></i>
                            </div>
                            <h6 class="text-blue fw-semibold mb-2">Aucun utilisateur</h6>
                            <p class="text-secondary small mb-3">Cette agence n'a pas encore d'utilisateurs</p>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('users.create', ['agence_id' => $agence->id]) }}"
                                    class="btn btn-moov btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>
                                    Ajouter un utilisateur
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-blue text-uppercase small fw-semibold px-4">Utilisateur</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Email</th>
                                        <th class="text-blue text-uppercase small fw-semibold">Rôle</th>
                                        <th class="text-end px-4"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($agence->users as $user)
                                        <tr>
                                            <td class="px-4">
                                                <div class="d-flex align-items-center gap-2">
                                                    <div class="user-avatar">
                                                        <i class="bi bi-person-fill text-orange"></i>
                                                    </div>
                                                    <div>
                                                        <span class="fw-medium text-dark">{{ $user->name }}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-secondary">
                                                    <i class="bi bi-envelope text-blue me-1"></i>
                                                    {{ $user->email }}
                                                </span>
                                            </td>
                                            <td>
                                                @php
                                                    $roleColors = [
                                                        'admin' => 'bg-blue',
                                                        'technicien' => 'bg-orange',
                                                        'client' => 'bg-secondary',
                                                    ];
                                                @endphp
                                                <span
                                                    class="badge {{ $roleColors[$user->role] ?? 'bg-secondary' }} rounded-pill px-3 py-2 text-white">
                                                    <i class="bi bi-shield me-1"></i>
                                                    {{ $user->role_label }}
                                                </span>
                                            </td>
                                            <td class="text-end px-4">
                                                <div class="d-flex gap-1 justify-content-end">
                                                    <a href="{{ route('users.show', $user) }}"
                                                        class="btn btn-sm btn-outline-blue" title="Voir">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    @if (auth()->user()->isAdmin())
                                                        <a href="{{ route('users.edit', $user) }}"
                                                            class="btn btn-sm btn-outline-orange" title="Modifier">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                {{-- Pied de carte --}}
                @if (!$agence->users->isEmpty())
                    <div class="card-footer bg-white border-0 px-4 py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="small text-secondary">
                                <i class="bi bi-people me-1 text-blue"></i>
                                Total utilisateurs : <span class="fw-medium text-dark">{{ $agence->users->count() }}</span>
                            </div>
                            <div class="small">
                                <span class="badge bg-blue-light text-blue px-3 py-2 rounded-pill">
                                    <i class="bi bi-shield me-1"></i>
                                    Admin: {{ $agence->users->where('role', 'admin')->count() }}
                                </span>
                                <span class="badge bg-orange-light text-orange px-3 py-2 rounded-pill ms-1">
                                    <i class="bi bi-wrench me-1"></i>
                                    Technicien: {{ $agence->users->where('role', 'technicien')->count() }}
                                </span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection

@push('styles')
    <style>
        /* ===== AVATAR AGENCE ===== */
        .agency-avatar {
            width: 100px;
            height: 100px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            margin-bottom: 4px;
        }

        .stat-mini-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        /* ===== AVATAR UTILISATEUR ===== */
        .user-avatar {
            width: 32px;
            height: 32px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar i {
            font-size: 0.9rem;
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
