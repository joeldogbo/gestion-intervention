<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Ticket;
use App\Models\Historique;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

/**
 * Contrôleur de gestion des interventions techniques.
 */
class InterventionController extends Controller
{
    /**
     * Liste toutes les interventions (admin) ou celles du technicien.
     */
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Intervention::with(['ticket.agence', 'technicien']);

        if ($user->isTechnicien()) {
            $query->where('technicien_id', $user->id);
        }

        if ($request->filled('ticket_id')) {
            $query->where('ticket_id', $request->ticket_id);
        }

        $interventions = $query->latest()->paginate(20)->withQueryString();

        return view('interventions.index', compact('interventions'));
    }

    /**
     * Formulaire de création d'une intervention pour un ticket.
     */
    public function create(Request $request)
    {
        $ticket      = null;
        $techniciens = User::where('role', 'technicien')->orderBy('name')->get();
        $tickets     = Ticket::whereIn('statut', ['nouveau', 'en_cours'])
                             ->with('agence')
                             ->orderBy('created_at', 'desc')
                             ->get();

        if ($request->filled('ticket_id')) {
            $ticket = Ticket::findOrFail($request->ticket_id);
        }

        return view('interventions.create', compact('ticket', 'techniciens', 'tickets'));
    }

    /**
     * Enregistre une nouvelle intervention.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'date_debut'       => 'required|date',
            'date_fin'         => 'nullable|date|after_or_equal:date_debut',
            'rapport'          => 'nullable|string',
            'rapport_fichiers' => 'nullable|array',
            'rapport_fichiers.*' => 'file|mimes:pdf,jpg,jpeg,png,gif,webp|max:10240',
            'ticket_id'        => 'required|exists:tickets,id',
            'technicien_id'    => 'required|exists:users,id',
        ]);

        // Gérer les fichiers uploadés
        $cheminsFichiers = [];
        if ($request->hasFile('rapport_fichiers')) {
            foreach ($request->file('rapport_fichiers') as $fichier) {
                $chemin = $fichier->store('interventions/rapports', 'public');
                $cheminsFichiers[] = [
                    'chemin'     => $chemin,
                    'nom'        => $fichier->getClientOriginalName(),
                    'type'       => $fichier->getMimeType(),
                    'taille'     => $fichier->getSize(),
                ];
            }
        }

        // Date de fin automatique si un rapport est fourni et date_fin non renseignée
        $aRapportStore = !empty($validated['rapport']) || !empty($cheminsFichiers);
        $dateFin = $validated['date_fin'] ?? null;
        if ($aRapportStore && empty($dateFin)) {
            $dateFin = now()->format('Y-m-d H:i:s');
        }

        $intervention = Intervention::create([
            'date_debut'       => $validated['date_debut'],
            'date_fin'         => $dateFin,
            'rapport'          => $validated['rapport'] ?? null,
            'rapport_fichiers' => !empty($cheminsFichiers) ? $cheminsFichiers : null,
            'ticket_id'        => $validated['ticket_id'],
            'technicien_id'    => $validated['technicien_id'],
        ]);

        // Passer le ticket en "en_cours" si encore "nouveau"
        $ticket = Ticket::find($validated['ticket_id']);
        if ($ticket->statut === 'nouveau') {
            $ancienStatut   = $ticket->statut;
            $ticket->statut = 'en_cours';
            $ticket->save();

            Historique::create([
                'action'          => 'modification_statut',
                'description'     => 'Ticket passé en cours suite à la création d\'une intervention',
                'ancienne_valeur' => $ancienStatut,
                'nouvelle_valeur' => 'en_cours',
                'ticket_id'       => $ticket->id,
                'user_id'         => Auth::id(),
            ]);
        }

        // Si un rapport est fourni dès la création → ticket passe en "resolu"
        $aRapport = !empty($validated['rapport']) || !empty($cheminsFichiers);
        if ($aRapport && in_array($ticket->statut, ['nouveau', 'en_cours'])) {
            $ancienStatut   = $ticket->statut;
            $ticket->statut = 'resolu';
            $ticket->save();

            Historique::create([
                'action'          => 'modification_statut',
                'description'     => 'Ticket résolu suite au dépôt du rapport d\'intervention par ' . Auth::user()->name,
                'ancienne_valeur' => $ancienStatut,
                'nouvelle_valeur' => 'resolu',
                'ticket_id'       => $ticket->id,
                'user_id'         => Auth::id(),
            ]);
        }

        // Historique
        Historique::create([
            'action'      => 'intervention',
            'description' => 'Intervention créée par ' . Auth::user()->name,
            'ticket_id'   => $ticket->id,
            'user_id'     => Auth::id(),
        ]);

        return redirect()->route('tickets.show', $ticket)
                         ->with('success', 'Intervention enregistrée avec succès.');
    }

    /**
     * Détail d'une intervention.
     */
    public function show(Intervention $intervention)
    {
        $intervention->load(['ticket.agence', 'technicien']);
        return view('interventions.show', compact('intervention'));
    }

    /**
     * Formulaire de modification d'une intervention.
     */
    public function edit(Intervention $intervention)
    {
        $techniciens = User::where('role', 'technicien')->orderBy('name')->get();
        return view('interventions.edit', compact('intervention', 'techniciens'));
    }

    /**
     * Met à jour une intervention.
     */
    public function update(Request $request, Intervention $intervention)
    {
        $validated = $request->validate([
            'date_debut'           => 'required|date',
            'date_fin'             => 'nullable|date|after_or_equal:date_debut',
            'rapport'              => 'nullable|string',
            'rapport_fichiers_new' => 'nullable|array',
            'rapport_fichiers_new.*' => 'file|mimes:pdf,jpg,jpeg,png,gif,webp|max:10240',
            'supprimer_fichiers'   => 'nullable|array',
            'technicien_id'        => 'required|exists:users,id',
        ]);

        // Fichiers existants (on part de ceux déjà en BDD)
        $fichiersExistants = $intervention->rapport_fichiers ?? [];

        // Supprimer les fichiers demandés
        if (!empty($validated['supprimer_fichiers'])) {
            foreach ($validated['supprimer_fichiers'] as $index) {
                if (isset($fichiersExistants[$index])) {
                    Storage::disk('public')->delete($fichiersExistants[$index]['chemin']);
                    unset($fichiersExistants[$index]);
                }
            }
            $fichiersExistants = array_values($fichiersExistants);
        }

        // Ajouter les nouveaux fichiers
        if ($request->hasFile('rapport_fichiers_new')) {
            foreach ($request->file('rapport_fichiers_new') as $fichier) {
                $chemin = $fichier->store('interventions/rapports', 'public');
                $fichiersExistants[] = [
                    'chemin'  => $chemin,
                    'nom'     => $fichier->getClientOriginalName(),
                    'type'    => $fichier->getMimeType(),
                    'taille'  => $fichier->getSize(),
                ];
            }
        }

        // Date de fin automatique si un rapport est fourni et date_fin non renseignée
        $aRapport = !empty($validated['rapport']) || !empty($fichiersExistants);
        $dateFin  = $validated['date_fin'] ?? null;
        if ($aRapport && empty($dateFin)) {
            $dateFin = now()->format('Y-m-d H:i:s');
        }

        $intervention->update([
            'date_debut'       => $validated['date_debut'],
            'date_fin'         => $dateFin,
            'rapport'          => $validated['rapport'] ?? null,
            'rapport_fichiers' => !empty($fichiersExistants) ? $fichiersExistants : null,
            'technicien_id'    => $validated['technicien_id'],
        ]);

        // Si un rapport est fourni → ticket passe en "resolu"
        $ticket   = $intervention->ticket;
        if ($aRapport && in_array($ticket->statut, ['nouveau', 'en_cours'])) {
            $ancienStatut   = $ticket->statut;
            $ticket->statut = 'resolu';
            $ticket->save();

            Historique::create([
                'action'          => 'modification_statut',
                'description'     => 'Ticket résolu suite au dépôt du rapport d\'intervention par ' . Auth::user()->name,
                'ancienne_valeur' => $ancienStatut,
                'nouvelle_valeur' => 'resolu',
                'ticket_id'       => $ticket->id,
                'user_id'         => Auth::id(),
            ]);
        }

        return redirect()->route('tickets.show', $intervention->ticket)
                         ->with('success', 'Intervention mise à jour avec succès.');
    }

    /**
     * Supprime une intervention et ses fichiers associés.
     */
    public function destroy(Intervention $intervention)
    {
        $ticket = $intervention->ticket;

        // Supprimer les fichiers du storage
        if (!empty($intervention->rapport_fichiers)) {
            foreach ($intervention->rapport_fichiers as $fichier) {
                Storage::disk('public')->delete($fichier['chemin']);
            }
        }

        $intervention->delete();

        return redirect()->route('tickets.show', $ticket)
                         ->with('success', 'Intervention supprimée.');
    }
}
