@extends('layouts.app')
@section('title', 'Rapports & Statistiques')
@section('page-title', 'Rapports & Statistiques')
@section('page-subtitle', 'Analyse des tickets du ' . \Carbon\Carbon::parse($dateDebut)->format('d/m/Y') . ' au ' . \Carbon\Carbon::parse($dateFin)->format('d/m/Y'))

@section('content')

{{-- ===== FILTRES ===== --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3">
        <form method="GET" action="{{ route('reports.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label fw-bold small mb-1">Date début</label>
                <input type="date" name="date_debut" class="form-control form-control-sm"
                       value="{{ $dateDebut }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small mb-1">Date fin</label>
                <input type="date" name="date_fin" class="form-control form-control-sm"
                       value="{{ $dateFin }}">
            </div>
            @if(auth()->user()->isAdmin())
            <div class="col-md-3">
                <label class="form-label fw-bold small mb-1">Agence</label>
                <select name="agence_id" class="form-select form-select-sm">
                    <option value="">Toutes les agences</option>
                    @foreach($agences as $agence)
                        <option value="{{ $agence->id }}" {{ $agenceId == $agence->id ? 'selected' : '' }}>
                            {{ $agence->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-moov btn-sm flex-grow-1">
                    <i class="bi bi-funnel me-1"></i>Filtrer
                </button>
                <a href="{{ route('reports.export-csv', request()->query()) }}"
                   class="btn btn-outline-success btn-sm" title="Exporter CSV">
                    <i class="bi bi-file-earmark-spreadsheet me-1"></i>CSV
                </a>
            </div>
        </form>
    </div>
</div>

{{-- ===== KPI CARDS ===== --}}
<div class="row g-3 mb-4">
    @php
        $kpis = [
            ['label'=>'Total',    'value'=>$statsGlobales['total'],    'icon'=>'bi-ticket-detailed',    'color'=>'blue',    'bg'=>'bg-blue-light'],
            ['label'=>'Nouveaux', 'value'=>$statsGlobales['nouveau'],  'icon'=>'bi-circle',             'color'=>'primary', 'bg'=>'bg-primary bg-opacity-10'],
            ['label'=>'En cours', 'value'=>$statsGlobales['en_cours'], 'icon'=>'bi-arrow-repeat',       'color'=>'warning', 'bg'=>'bg-warning bg-opacity-10'],
            ['label'=>'Résolus',  'value'=>$statsGlobales['resolu'],   'icon'=>'bi-check-circle',       'color'=>'success', 'bg'=>'bg-success bg-opacity-10'],
            ['label'=>'Clos',     'value'=>$statsGlobales['clos'],     'icon'=>'bi-archive',            'color'=>'secondary','bg'=>'bg-secondary bg-opacity-10'],
        ];
        if ($delaiMoyen !== null) {
            $kpis[] = ['label'=>'Délai moyen', 'value'=>$delaiMoyen.'h', 'icon'=>'bi-stopwatch', 'color'=>'info', 'bg'=>'bg-info bg-opacity-10'];
        }
    @endphp

    @foreach($kpis as $kpi)
    <div class="{{ $delaiMoyen !== null ? 'col-md-2' : 'col-md-2-4' }} col-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <div style="width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;"
                     class="{{ $kpi['bg'] }}">
                    <i class="bi {{ $kpi['icon'] }} text-{{ $kpi['color'] }} fs-5"></i>
                </div>
                <div>
                    <div class="text-secondary" style="font-size:0.72rem;text-transform:uppercase;font-weight:600;">{{ $kpi['label'] }}</div>
                    <div class="fw-bold fs-4 text-{{ $kpi['color'] }} lh-1">{{ $kpi['value'] }}</div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="row g-4 mb-4">

    {{-- ===== GRAPHIQUE ÉVOLUTION ===== --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="icon-circle bg-orange-light">
                    <i class="bi bi-graph-up text-orange"></i>
                </div>
                <h6 class="fw-semibold text-blue mb-0">Évolution sur 30 jours</h6>
            </div>
            <div class="card-body p-4">
                <canvas id="evolutionChart" height="250"></canvas>
            </div>
        </div>
    </div>

    {{-- ===== PAR CATÉGORIE ===== --}}
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="icon-circle bg-orange-light">
                    <i class="bi bi-pie-chart text-orange"></i>
                </div>
                <h6 class="fw-semibold text-blue mb-0">Par catégorie</h6>
            </div>
            <div class="card-body p-4">
                <canvas id="categorieChart" height="220"></canvas>
                <div class="mt-3">
                    @foreach($parCategorie as $item)
                    <div class="d-flex justify-content-between align-items-center py-1">
                        <span class="small text-secondary">{{ $item->categorie_label ?? ucfirst($item->categorie) }}</span>
                        <span class="badge bg-orange-light text-orange px-2 py-1 rounded-pill">{{ $item->total }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    {{-- ===== PAR PRIORITÉ ===== --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="icon-circle bg-orange-light">
                    <i class="bi bi-exclamation-triangle text-orange"></i>
                </div>
                <h6 class="fw-semibold text-blue mb-0">Par priorité</h6>
            </div>
            <div class="card-body p-4">
                @php
                    $prioriteColors = ['critique'=>'danger','urgent'=>'warning','moyen'=>'info','faible'=>'secondary'];
                    $totalPriorite  = $parPriorite->sum('total') ?: 1;
                @endphp
                @foreach($parPriorite as $item)
                @php
                    $pct = round($item->total / $totalPriorite * 100);
                    $color = $prioriteColors[$item->priorite] ?? 'secondary';
                @endphp
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="small fw-medium">{{ ucfirst($item->priorite) }}</span>
                        <span class="small text-secondary">{{ $item->total }} ({{ $pct }}%)</span>
                    </div>
                    <div class="progress" style="height:8px;border-radius:4px;">
                        <div class="progress-bar bg-{{ $color }}" style="width:{{ $pct }}%;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ===== PAR AGENCE (admin) ===== --}}
    @if(auth()->user()->isAdmin() && $parAgence->isNotEmpty())
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
                <div class="icon-circle bg-orange-light">
                    <i class="bi bi-building text-orange"></i>
                </div>
                <h6 class="fw-semibold text-blue mb-0">Par agence</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0" style="font-size:0.875rem;">
                        <thead class="table-light">
                            <tr>
                                <th class="px-4">Agence</th>
                                <th class="text-center">Total</th>
                                <th class="text-center">En cours</th>
                                <th class="text-center text-success">Résolus</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($parAgence as $agence)
                            <tr>
                                <td class="px-4 fw-medium">{{ $agence->nom }}</td>
                                <td class="text-center"><span class="badge bg-blue-light text-blue rounded-pill">{{ $agence->total }}</span></td>
                                <td class="text-center"><span class="badge bg-warning bg-opacity-15 text-warning rounded-pill">{{ $agence->en_cours }}</span></td>
                                <td class="text-center"><span class="badge bg-success bg-opacity-15 text-success rounded-pill">{{ $agence->resolus }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif

</div>

{{-- ===== PERFORMANCE TECHNICIENS (admin) ===== --}}
@if(auth()->user()->isAdmin() && $parTechnicien->isNotEmpty())
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
        <div class="icon-circle bg-orange-light">
            <i class="bi bi-people text-orange"></i>
        </div>
        <h6 class="fw-semibold text-blue mb-0">Performance des techniciens</h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:0.875rem;">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Technicien</th>
                        <th class="text-center">Tickets assignés</th>
                        <th class="text-center">Résolus</th>
                        <th class="text-center">Taux résolution</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($parTechnicien as $tech)
                    @php $taux = $tech->total > 0 ? round($tech->resolus / $tech->total * 100) : 0; @endphp
                    <tr>
                        <td class="px-4">
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:32px;height:32px;border-radius:50%;background:var(--moov-orange);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                    <span style="color:white;font-size:0.75rem;font-weight:700;">{{ strtoupper(mb_substr($tech->name, 0, 1)) }}</span>
                                </div>
                                <span class="fw-medium">{{ $tech->name }}</span>
                            </div>
                        </td>
                        <td class="text-center"><span class="badge bg-blue-light text-blue rounded-pill">{{ $tech->total }}</span></td>
                        <td class="text-center"><span class="badge bg-success bg-opacity-15 text-success rounded-pill">{{ $tech->resolus }}</span></td>
                        <td class="text-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height:6px;border-radius:3px;">
                                    <div class="progress-bar {{ $taux >= 70 ? 'bg-success' : ($taux >= 40 ? 'bg-warning' : 'bg-danger') }}"
                                         style="width:{{ $taux }}%;"></div>
                                </div>
                                <span class="small fw-bold" style="min-width:35px;">{{ $taux }}%</span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endif

{{-- ===== SLA — TICKETS RÉCENTS ===== --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center gap-2">
        <div class="icon-circle bg-orange-light">
            <i class="bi bi-stopwatch text-orange"></i>
        </div>
        <h6 class="fw-semibold text-blue mb-0">SLA — Tickets récents</h6>
        <span class="ms-auto small text-secondary">
            <i class="bi bi-info-circle text-orange me-1"></i>
            Critique: 4h · Urgent: 8h · Moyen: 24h · Faible: 72h
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" style="font-size:0.85rem;">
                <thead class="table-light">
                    <tr>
                        <th class="px-4">Numéro</th>
                        <th>Titre</th>
                        <th class="text-center">Priorité</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Âge</th>
                        <th class="text-center">SLA</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ticketsRecents as $ticket)
                    <tr class="{{ $ticket->sla_depasse ? 'table-danger' : '' }}">
                        <td class="px-4">
                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="text-decoration-none fw-medium text-orange">
                                {{ $ticket->numero }}
                            </a>
                        </td>
                        <td class="text-truncate" style="max-width:200px;">{{ $ticket->titre }}</td>
                        <td class="text-center">
                            <span class="badge rounded-pill
                                @if($ticket->priorite==='critique') bg-danger
                                @elseif($ticket->priorite==='urgent') bg-warning text-dark
                                @elseif($ticket->priorite==='moyen') bg-info text-dark
                                @else bg-secondary @endif">
                                {{ $ticket->priorite_label }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill
                                @if($ticket->statut==='nouveau') bg-primary
                                @elseif($ticket->statut==='en_cours') bg-warning text-dark
                                @elseif($ticket->statut==='resolu') bg-success
                                @else bg-secondary @endif">
                                {{ $ticket->statut_label }}
                            </span>
                        </td>
                        <td class="text-center small">{{ $ticket->heures_ecoul }}h</td>
                        <td class="text-center">
                            @if(in_array($ticket->statut, ['resolu','clos']))
                                <span class="badge bg-success bg-opacity-15 text-success rounded-pill">✅ OK</span>
                            @elseif($ticket->sla_depasse)
                                <span class="badge bg-danger rounded-pill">
                                    <i class="bi bi-exclamation-triangle me-1"></i>Dépassé
                                </span>
                            @else
                                @php $restant = $ticket->sla_heures - $ticket->heures_ecoul; @endphp
                                <span class="badge bg-success bg-opacity-15 text-success rounded-pill">
                                    {{ $restant }}h restantes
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

@endsection

@push('styles')
<style>
    .text-orange { color: var(--moov-orange) !important; }
    .text-blue   { color: var(--moov-blue) !important; }
    .bg-orange-light { background-color: rgba(255,107,0,0.1); }
    .bg-blue-light   { background-color: rgba(0,51,160,0.08); }
    .icon-circle { width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center; }
    .icon-circle i { font-size:1.1rem; }
    .col-md-2-4 { flex: 0 0 20%; max-width: 20%; }
    @media(max-width:768px) { .col-md-2-4 { flex:0 0 50%; max-width:50%; } }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ORANGE = 'rgba(255,107,0,';
const BLUE   = 'rgba(0,51,160,';

// Évolution journalière
@php
    $jours    = $evolutionJournaliere->pluck('jour');
    $totaux   = $evolutionJournaliere->pluck('total');
    $resolus  = $evolutionJournaliere->pluck('resolus');
@endphp

new Chart(document.getElementById('evolutionChart'), {
    type: 'line',
    data: {
        labels: {!! $jours->map(fn($j) => '"'.\Carbon\Carbon::parse($j)->format('d/m')  .'"')->implode(',') !!},
        datasets: [
            {
                label: 'Tickets créés',
                data: [{{ $totaux->implode(',') }}],
                borderColor: ORANGE+'1)',
                backgroundColor: ORANGE+'0.08)',
                fill: true,
                tension: 0.4,
                pointRadius: 3,
            },
            {
                label: 'Résolus',
                data: [{{ $resolus->implode(',') }}],
                borderColor: 'rgba(25,135,84,1)',
                backgroundColor: 'rgba(25,135,84,0.08)',
                fill: true,
                tension: 0.4,
                pointRadius: 3,
            }
        ]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'top' } },
        scales: {
            y: { beginAtZero: true, ticks: { precision: 0 } }
        }
    }
});

// Donut par catégorie
@php
    $catLabels = $parCategorie->map(fn($c) => $c->categorie_label ?? ucfirst($c->categorie));
    $catValues = $parCategorie->pluck('total');
    $catColors = ['rgba(255,107,0,0.8)','rgba(0,51,160,0.8)','rgba(13,202,240,0.8)','rgba(25,135,84,0.8)','rgba(255,193,7,0.8)','rgba(108,117,125,0.8)'];
@endphp

new Chart(document.getElementById('categorieChart'), {
    type: 'doughnut',
    data: {
        labels: {!! $catLabels->map(fn($l) => '"'.$l.'"')->implode(',') !!},
        datasets: [{
            data: [{{ $catValues->implode(',') }}],
            backgroundColor: {{ json_encode(array_slice($catColors, 0, $catLabels->count())) }},
            borderWidth: 2,
            borderColor: '#fff',
        }]
    },
    options: {
        responsive: true,
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
