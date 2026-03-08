@extends('layouts.app')

@section('title', 'Utilisateurs')
@section('page-title', 'Gestion des utilisateurs')
@section('page-subtitle', 'Liste et gestion des utilisateurs du système')

@section('content')

    {{-- Cartes statistiques rapides --}}
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-people text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Total</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $users->total() }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-blue-light">
                        <i class="bi bi-shield text-blue fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Admins</span>
                        <h3 class="stat-number text-blue fw-bold mb-0">{{ $stats['admins'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-orange-light">
                        <i class="bi bi-wrench text-orange fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Techniciens</span>
                        <h3 class="stat-number text-orange fw-bold mb-0">{{ $stats['techniciens'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-light">
                        <i class="bi bi-person text-success fs-3"></i>
                    </div>
                    <div>
                        <span class="stat-label text-uppercase small text-secondary">Clients</span>
                        <h3 class="stat-number text-success fw-bold mb-0">{{ $stats['clients'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Filtres de recherche --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small text-blue fw-semibold mb-1">
                        <i class="bi bi-search text-orange me-1"></i>Recherche
                    </label>
                    <input type="text" name="search" class="form-control form-control-sm filter-input"
                        placeholder="Nom, email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-blue fw-semibold mb-1">
                        <i class="bi bi-shield text-orange me-1"></i>Rôle
                    </label>
                    <select name="role" class="form-select form-select-sm filter-select">
                        <option value="">Tous les rôles</option>
                        <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrateur</option>
                        <option value="technicien" {{ request('role') === 'technicien' ? 'selected' : '' }}>Technicien
                        </option>
                        <option value="client" {{ request('role') === 'client' ? 'selected' : '' }}>Client</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-blue fw-semibold mb-1">
                        <i class="bi bi-building text-orange me-1"></i>Agence
                    </label>
                    <select name="agence_id" class="form-select form-select-sm filter-select">
                        <option value="">Toutes les agences</option>
                        @foreach ($agences as $ag)
                            <option value="{{ $ag->id }}" {{ request('agence_id') == $ag->id ? 'selected' : '' }}>
                                {{ $ag->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-moov btn-sm flex-fill">
                            <i class="bi bi-filter me-1"></i>Filtrer
                        </button>
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary btn-sm"
                            title="Réinitialiser">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Carte principale --}}
    <div class="card border-0 shadow-sm">
        {{-- En-tête --}}
        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3 px-4">
            <div class="d-flex align-items-center gap-2">
                <div class="icon-circle bg-orange-light">
                    <i class="bi bi-people text-orange"></i>
                </div>
                <h5 class="fw-semibold text-blue mb-0">Liste des utilisateurs</h5>
                <span class="badge bg-orange ms-2 px-3 py-2 text-white rounded-pill">{{ $users->count() }}
                    affiché(s)</span>
            </div>
            <a href="{{ route('users.create') }}" class="btn btn-moov btn-sm">
                <i class="bi bi-person-plus me-1"></i>
                Nouvel utilisateur
            </a>
        </div>

        {{-- Corps --}}
        <div class="card-body p-0">
            @if ($users->isEmpty())
                <div class="text-center py-5">
                    <div class="empty-state-icon mx-auto mb-3">
                        <i class="bi bi-people text-orange fs-1"></i>
                    </div>
                    <h6 class="text-blue fw-semibold mb-2">Aucun utilisateur trouvé</h6>
                    <p class="text-secondary small mb-3">Aucun utilisateur ne correspond à vos critères de recherche</p>
                    <a href="{{ route('users.create') }}" class="btn btn-moov btn-sm">
                        <i class="bi bi-person-plus me-1"></i>
                        Créer un utilisateur
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="text-blue text-uppercase small fw-semibold px-4">Utilisateur</th>
                                <th class="text-blue text-uppercase small fw-semibold">Email</th>
                                <th class="text-blue text-uppercase small fw-semibold">Rôle</th>
                                <th class="text-blue text-uppercase small fw-semibold">Agence</th>
                                <th class="text-blue text-uppercase small fw-semibold">Téléphone</th>
                                <th class="text-blue text-uppercase small fw-semibold text-end px-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $user)
                                <tr>
                                    <td class="px-4">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="user-avatar">
                                                <i class="bi bi-person-fill text-orange"></i>
                                            </div>
                                            <div>
                                                <span class="fw-semibold text-dark">{{ $user->name }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-secondary">
                                            <i class="bi bi-envelope text-blue me-1"></i>
                                            <small>{{ $user->email }}</small>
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
                                            <i
                                                class="bi 
                                            @if ($user->isAdmin()) bi-shield 
                                            @elseif($user->isTechnicien()) bi-wrench 
                                            @else bi-person @endif me-1">
                                            </i>
                                            {{ $user->role_label }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-secondary">
                                            <i class="bi bi-building text-blue me-1"></i>
                                            <small>{{ $user->agence?->nom ?? '—' }}</small>
                                        </span>
                                    </td>
                                    <td>
                                        @if ($user->telephone)
                                            <span class="text-secondary">
                                                <i class="bi bi-telephone text-blue me-1"></i>
                                                <small>{{ $user->telephone }}</small>
                                            </span>
                                        @else
                                            <span class="text-secondary">—</span>
                                        @endif
                                    </td>
                                    <td class="text-end px-4">
                                        <div class="d-flex gap-1 justify-content-end">
                                            {{-- Voir --}}
                                            <a href="{{ route('users.show', $user) }}"
                                                class="btn btn-sm btn-outline-blue" title="Voir les détails">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            {{-- Modifier --}}
                                            <a href="{{ route('users.edit', $user) }}"
                                                class="btn btn-sm btn-outline-orange" title="Modifier">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            {{-- Supprimer (sauf si c'est l'utilisateur connecté) --}}
                                            @if ($user->id !== auth()->id())
                                                <form method="POST" action="{{ route('users.destroy', $user) }}"
                                                    onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ? Cette action est irréversible.')"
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
                @if ($users->hasPages())
                    <div class="d-flex align-items-center justify-content-between px-4 py-3 border-top">
                        <div class="small text-secondary">
                            Affichage de {{ $users->firstItem() }} à {{ $users->lastItem() }} sur {{ $users->total() }}
                            utilisateurs
                        </div>
                        <div>
                            {{ $users->links() }}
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

        /* ===== AVATAR UTILISATEUR ===== */
        .user-avatar {
            width: 36px;
            height: 36px;
            background: rgba(255, 107, 0, 0.1);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar i {
            font-size: 1rem;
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
