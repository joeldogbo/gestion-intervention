@extends('layouts.app')

@section('title', 'Interventions')
@section('page-title', 'Interventions techniques')
@section('page-subtitle', 'Gestion et suivi des interventions')

@section('content')

    <div class="card">
        {{-- Statistiques rapides --}}
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="stat-card"
                    style="background: white; border-radius: 16px; padding: 20px; border: 1px solid var(--moov-gray);">
                    <div class="d-flex align-items-center gap-3">
                        <div
                            style="width: 48px; height: 48px; background: rgba(255, 107, 0, 0.1); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-wrench-adjustable-circle"
                                style="color: var(--moov-orange); font-size: 1.6rem;"></i>
                        </div>
                        <div>
                            <div
                                style="color: var(--moov-text-light); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                Total interventions</div>
                            <div style="color: var(--moov-blue); font-size: 2rem; font-weight: 700; line-height: 1;">
                                {{ $interventions->total() }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card"
                    style="background: white; border-radius: 16px; padding: 20px; border: 1px solid var(--moov-gray);">
                    <div class="d-flex align-items-center gap-3">
                        <div
                            style="width: 48px; height: 48px; background: rgba(255, 193, 7, 0.1); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-hourglass-split" style="color: #ffc107; font-size: 1.6rem;"></i>
                        </div>
                        <div>
                            <div
                                style="color: var(--moov-text-light); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                En cours</div>
                            <div style="color: #ffc107; font-size: 2rem; font-weight: 700; line-height: 1;">
                                {{ $interventions->filter(function ($i) {return !$i->date_fin;})->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card"
                    style="background: white; border-radius: 16px; padding: 20px; border: 1px solid var(--moov-gray);">
                    <div class="d-flex align-items-center gap-3">
                        <div
                            style="width: 48px; height: 48px; background: rgba(25, 135, 84, 0.1); border-radius: 14px; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-check-circle" style="color: #198754; font-size: 1.6rem;"></i>
                        </div>
                        <div>
                            <div
                                style="color: var(--moov-text-light); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.5px;">
                                Terminées</div>
                            <div style="color: #198754; font-size: 2rem; font-weight: 700; line-height: 1;">
                                {{ $interventions->filter(function ($i) {return $i->date_fin;})->count() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        



        {{-- En-tête de la carte --}}
        <div class="card-header bg-white d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div class="stat-icon"
                    style="width: 36px; height: 36px; background: rgba(255, 107, 0, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-wrench-adjustable-circle" style="color: var(--moov-orange); font-size: 1.2rem;"></i>
                </div>
                <span style="color: var(--moov-blue); font-weight: 600;">Liste des interventions</span>
            </div>
            <a href="{{ route('interventions.create') }}" class="btn btn-moov btn-sm">
                <i class="bi bi-plus-lg me-1"></i>
                Nouvelle intervention
            </a>
        </div>

        <div class="card-body p-0">
            @if ($interventions->isEmpty())
                {{-- État vide --}}
                <div class="text-center py-5">
                    <div
                        style="width: 80px; height: 80px; background: rgba(255, 107, 0, 0.1); border-radius: 20px; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                        <i class="bi bi-wrench-adjustable" style="color: var(--moov-orange); font-size: 2.5rem;"></i>
                    </div>
                    <h6 style="color: var(--moov-blue); font-weight: 600; margin-bottom: 8px;">Aucune intervention</h6>
                    <p style="color: var(--moov-text-light); font-size: 0.9rem; margin-bottom: 20px;">
                        Aucune intervention technique n'a été enregistrée pour le moment.
                    </p>
                    <a href="{{ route('interventions.create') }}" class="btn btn-moov">
                        <i class="bi bi-plus-lg me-1"></i>
                        Créer une intervention
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead style="background-color: var(--moov-light);">
                            <tr>
                                <th
                                    style="color: var(--moov-blue); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 12px;">
                                    Ticket</th>
                                <th
                                    style="color: var(--moov-blue); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 12px;">
                                    Rapport</th>
                                <th
                                    style="color: var(--moov-blue); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 12px;">
                                    Technicien</th>
                                <th
                                    style="color: var(--moov-blue); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 12px;">
                                    Début</th>
                                <th
                                    style="color: var(--moov-blue); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 12px;">
                                    Fin / Statut</th>
                                <th
                                    style="color: var(--moov-blue); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 12px;">
                                    Agence</th>
                                <th
                                    style="color: var(--moov-blue); font-size: 0.75rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; padding: 16px 12px; text-align: right;">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($interventions as $inter)
                                <tr style="transition: all 0.3s ease;">
                                    {{-- Ticket --}}
                                    <td style="padding: 16px 12px;">
                                        <a href="{{ route('tickets.show', $inter->ticket) }}" class="text-decoration-none">
                                            <span
                                                style="color: var(--moov-orange); font-weight: 600; font-family: monospace;">
                                                {{ $inter->ticket->numero }}
                                            </span>
                                            <br>
                                            <small style="color: var(--moov-text-light); font-size: 0.75rem;">
                                                {{ Str::limit($inter->ticket->titre, 30) }}
                                            </small>
                                        </a>
                                    </td>

                                    {{-- Rapport --}}
                                    <td style="padding: 16px 12px; color: var(--moov-text);">
                                        @if ($inter->rapport)
                                            <span style="font-size: 0.9rem;">{{ Str::limit($inter->rapport, 60) }}</span>
                                        @elseif (!empty($inter->rapport_fichiers))
                                            <span style="font-size: 0.85rem; color: var(--moov-text-light);">
                                                <i class="bi bi-paperclip me-1"></i>{{ count($inter->rapport_fichiers) }} fichier(s)
                                            </span>
                                        @else
                                            <span style="font-size: 0.85rem; color: var(--moov-text-light); font-style: italic;">—</span>
                                        @endif
                                    </td>

                                    {{-- Technicien --}}
                                    <td style="padding: 16px 12px;">
                                        <div class="d-flex align-items-center gap-2">
                                            <div
                                                style="width: 28px; height: 28px; background: rgba(255, 107, 0, 0.1); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-person-fill"
                                                    style="color: var(--moov-orange); font-size: 0.8rem;"></i>
                                            </div>
                                            <span
                                                style="color: var(--moov-text); font-size: 0.9rem;">{{ $inter->technicien->name }}</span>
                                        </div>
                                    </td>

                                    {{-- Date début --}}
                                    <td style="padding: 16px 12px;">
                                        <div style="display: flex; align-items: center; gap: 4px;">
                                            <i class="bi bi-calendar3"
                                                style="color: var(--moov-blue); font-size: 0.8rem;"></i>
                                            <span style="color: var(--moov-text); font-size: 0.85rem;">
                                                {{ $inter->date_debut->format('d/m/Y') }}
                                            </span>
                                        </div>
                                        <div style="display: flex; align-items: center; gap: 4px; margin-top: 2px;">
                                            <i class="bi bi-clock" style="color: var(--moov-blue); font-size: 0.8rem;"></i>
                                            <span style="color: var(--moov-text-light); font-size: 0.75rem;">
                                                {{ $inter->date_debut->format('H:i') }}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Fin / Statut --}}
                                    <td style="padding: 16px 12px;">
                                        @if ($inter->date_fin)
                                            <div style="display: flex; align-items: center; gap: 4px; margin-bottom: 4px;">
                                                <i class="bi bi-check-circle-fill"
                                                    style="color: #198754; font-size: 0.8rem;"></i>
                                                <span style="color: #198754; font-size: 0.85rem;">
                                                    {{ $inter->date_fin->format('d/m/Y H:i') }}
                                                </span>
                                            </div>
                                            <span class="badge"
                                                style="background-color: #198754; color: white; font-size: 0.7rem;">
                                                <i class="bi bi-clock-history me-1"></i>{{ $inter->duree }}
                                            </span>
                                        @else
                                            <span class="badge"
                                                style="background-color: var(--moov-orange); color: white; font-size: 0.8rem; padding: 6px 12px;">
                                                <i class="bi bi-hourglass-split me-1"></i>En cours
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Agence --}}
                                    <td style="padding: 16px 12px;">
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-building"
                                                style="color: var(--moov-blue); font-size: 0.9rem;"></i>
                                            <span style="color: var(--moov-text-light); font-size: 0.85rem;">
                                                {{ $inter->ticket->agence->nom }}
                                            </span>
                                        </div>
                                    </td>

                                    {{-- Actions --}}
                                    <td style="padding: 16px 12px; text-align: right;">
                                        <div class="d-flex gap-1 justify-content-end">
                                            <a href="{{ route('interventions.show', $inter) }}" class="btn btn-sm"
                                                style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; background-color: var(--moov-light); color: var(--moov-blue); border: 1px solid var(--moov-gray); transition: all 0.3s ease;"
                                                onmouseover="this.style.backgroundColor='var(--moov-blue)'; this.style.color='white';"
                                                onmouseout="this.style.backgroundColor='var(--moov-light)'; this.style.color='var(--moov-blue)';">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('interventions.edit', $inter) }}" class="btn btn-sm"
                                                style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; background-color: var(--moov-light); color: var(--moov-orange); border: 1px solid var(--moov-gray); transition: all 0.3s ease;"
                                                onmouseover="this.style.backgroundColor='var(--moov-orange)'; this.style.color='white';"
                                                onmouseout="this.style.backgroundColor='var(--moov-light)'; this.style.color='var(--moov-orange)';">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form method="POST" action="{{ route('interventions.destroy', $inter) }}"
                                                onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cette intervention ? Cette action est irréversible.')"
                                                style="display: inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm"
                                                    style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; background-color: var(--moov-light); color: #dc3545; border: 1px solid var(--moov-gray); transition: all 0.3s ease;"
                                                    onmouseover="this.style.backgroundColor='#dc3545'; this.style.color='white';"
                                                    onmouseout="this.style.backgroundColor='var(--moov-light)'; this.style.color='#dc3545';">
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
                <div class="p-3 d-flex align-items-center justify-content-between"
                    style="border-top: 1px solid var(--moov-gray);">
                    <div style="color: var(--moov-text-light); font-size: 0.8rem;">
                        Affichage de {{ $interventions->firstItem() ?? 0 }} à {{ $interventions->lastItem() ?? 0 }} sur
                        {{ $interventions->total() }} interventions
                    </div>
                    <div>
                        {{ $interventions->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>



@endsection

@push('styles')
    <style>
        /* Style personnalisé pour la pagination */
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
            transition: all 0.3s ease;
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

        .pagination .page-item.disabled .page-link {
            color: var(--moov-text-light);
            pointer-events: none;
        }
    </style>
@endpush
