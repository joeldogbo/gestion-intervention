<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Agence;
use App\Models\Intervention;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Page principale des rapports.
     */
    public function index(Request $request)
    {
        if (Auth::user()->isClient()) abort(403);
        $user        = Auth::user();
        $dateDebut   = $request->input('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin     = $request->input('date_fin',   now()->format('Y-m-d'));
        $agenceId    = $request->input('agence_id');

        // --- Stats globales ---
        $query = Ticket::whereBetween('created_at', [$dateDebut . ' 00:00:00', $dateFin . ' 23:59:59']);
        if ($user->isTechnicien()) $query->where('technicien_id', $user->id);
        if ($agenceId)             $query->where('agence_id', $agenceId);

        $statsGlobales = [
            'total'    => (clone $query)->count(),
            'nouveau'  => (clone $query)->where('statut', 'nouveau')->count(),
            'en_cours' => (clone $query)->where('statut', 'en_cours')->count(),
            'resolu'   => (clone $query)->where('statut', 'resolu')->count(),
            'clos'     => (clone $query)->where('statut', 'clos')->count(),
        ];

        // --- Tickets par catégorie ---
        $parCategorie = (clone $query)
            ->select('categorie', DB::raw('count(*) as total'))
            ->groupBy('categorie')
            ->orderByDesc('total')
            ->get();

        // --- Tickets par priorité ---
        $parPriorite = (clone $query)
            ->select('priorite', DB::raw('count(*) as total'))
            ->groupBy('priorite')
            ->orderByDesc('total')
            ->get();

        // --- Tickets par agence (admin seulement) ---
        $parAgence = collect();
        if ($user->isAdmin()) {
            $parAgence = Agence::withCount([
                'tickets as total'     => fn($q) => $q->whereBetween('created_at', [$dateDebut . ' 00:00:00', $dateFin . ' 23:59:59']),
                'tickets as resolus'   => fn($q) => $q->whereBetween('created_at', [$dateDebut . ' 00:00:00', $dateFin . ' 23:59:59'])->where('statut', 'resolu'),
                'tickets as en_cours'  => fn($q) => $q->whereBetween('created_at', [$dateDebut . ' 00:00:00', $dateFin . ' 23:59:59'])->where('statut', 'en_cours'),
            ])->get()->filter(fn($a) => $a->total > 0)->sortByDesc('total');
        }

        // --- Performance techniciens (admin seulement) ---
        $parTechnicien = collect();
        if ($user->isAdmin()) {
            $parTechnicien = User::where('role', 'technicien')
                ->withCount([
                    'ticketsAssignes as total'   => fn($q) => $q->whereBetween('created_at', [$dateDebut . ' 00:00:00', $dateFin . ' 23:59:59']),
                    'ticketsAssignes as resolus' => fn($q) => $q->whereBetween('created_at', [$dateDebut . ' 00:00:00', $dateFin . ' 23:59:59'])->where('statut', 'resolu'),
                ])
                ->having('total', '>', 0)
                ->orderByDesc('total')
                ->get();
        }

        // --- Évolution par jour (derniers 30 jours) ---
        $evolutionJournaliere = Ticket::select(
            DB::raw('DATE(created_at) as jour'),
            DB::raw('count(*) as total'),
            DB::raw('sum(case when statut = "resolu" then 1 else 0 end) as resolus')
        )
            ->when($user->isTechnicien(), fn($q) => $q->where('technicien_id', $user->id))
            ->when($agenceId, fn($q) => $q->where('agence_id', $agenceId))
            ->whereBetween('created_at', [now()->subDays(29)->startOfDay(), now()->endOfDay()])
            ->groupBy('jour')
            ->orderBy('jour')
            ->get();

        // --- Délai moyen de résolution ---
        $delaiMoyen = (clone $query)
            ->whereNotNull('resolu_le')
            ->selectRaw('AVG(TIMESTAMPDIFF(HOUR, created_at, resolu_le)) as heures')
            ->value('heures');
        $delaiMoyen = $delaiMoyen ? round($delaiMoyen, 1) : null;

        // --- Tickets récents avec SLA ---
        $ticketsRecents = (clone $query)
            ->with(['client', 'technicien', 'agence'])
            ->latest()
            ->take(20)
            ->get()
            ->map(function ($ticket) {
                $ticket->sla_heures   = $this->getSlaHeures($ticket->priorite);
                $ticket->heures_ecoul = $ticket->created_at->diffInHours(now());
                $ticket->sla_depasse  = !in_array($ticket->statut, ['resolu', 'clos'])
                    && $ticket->heures_ecoul > $ticket->sla_heures;
                return $ticket;
            });

        $agences = Agence::orderBy('nom')->get();

        return view('reports.index', compact(
            'statsGlobales',
            'parCategorie',
            'parPriorite',
            'parAgence',
            'parTechnicien',
            'evolutionJournaliere',
            'delaiMoyen',
            'ticketsRecents',
            'agences',
            'dateDebut',
            'dateFin',
            'agenceId'
        ));
    }

    /**
     * Export CSV des tickets.
     */
    public function exportCsv(Request $request)
    {
        if (Auth::user()->isClient()) abort(403);
        $user      = Auth::user();
        $dateDebut = $request->input('date_debut', now()->startOfMonth()->format('Y-m-d'));
        $dateFin   = $request->input('date_fin',   now()->format('Y-m-d'));
        $agenceId  = $request->input('agence_id');

        $query = Ticket::with(['client', 'technicien', 'agence'])
            ->whereBetween('created_at', [$dateDebut . ' 00:00:00', $dateFin . ' 23:59:59']);

        if ($user->isTechnicien()) $query->where('technicien_id', $user->id);
        if ($agenceId)             $query->where('agence_id', $agenceId);

        $tickets = $query->latest()->get();

        $filename = 'tickets_moov_africa_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($tickets) {
            $file = fopen('php://output', 'w');

            // BOM UTF-8 pour Excel
            fwrite($file, "\xEF\xBB\xBF");

            // En-têtes
            fputcsv($file, [
                'Numéro',
                'Titre',
                'Catégorie',
                'Priorité',
                'Statut',
                'Client',
                'Technicien',
                'Agence',
                'Date création',
                'Date résolution',
                'Délai résolution (h)'
            ], ';');

            foreach ($tickets as $ticket) {
                $delai = $ticket->resolu_le
                    ? $ticket->created_at->diffInHours($ticket->resolu_le)
                    : '';

                fputcsv($file, [
                    $ticket->numero,
                    $ticket->titre,
                    $ticket->categorie_label,
                    $ticket->priorite_label,
                    $ticket->statut_label,
                    $ticket->client->name ?? '',
                    $ticket->technicien->name ?? 'Non assigné',
                    $ticket->agence->nom ?? '',
                    $ticket->created_at->format('d/m/Y H:i'),
                    $ticket->resolu_le ? $ticket->resolu_le->format('d/m/Y H:i') : '',
                    $delai,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Retourne les heures SLA selon la priorité.
     */
    private function getSlaHeures(string $priorite): int
    {
        return match ($priorite) {
            'critique' => 4,
            'urgent'   => 8,
            'moyen'    => 24,
            'faible'   => 72,
            default    => 24,
        };
    }
}
