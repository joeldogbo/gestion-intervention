<?php

namespace App\Http\Controllers;

use App\Models\Intervention;
use App\Models\Ticket;
use App\Models\Historique;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'description'   => 'required|string',
            'date_debut'    => 'required|date',
            'date_fin'      => 'nullable|date|after_or_equal:date_debut',
            'rapport'       => 'nullable|string',
            'ticket_id'     => 'required|exists:tickets,id',
            'technicien_id' => 'required|exists:users,id',
        ]);

        $intervention = Intervention::create($validated);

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
            'description'   => 'required|string',
            'date_debut'    => 'required|date',
            'date_fin'      => 'nullable|date|after_or_equal:date_debut',
            'rapport'       => 'nullable|string',
            'technicien_id' => 'required|exists:users,id',
        ]);

        $intervention->update($validated);

        return redirect()->route('tickets.show', $intervention->ticket)
                         ->with('success', 'Intervention mise à jour avec succès.');
    }

    /**
     * Supprime une intervention.
     */
    public function destroy(Intervention $intervention)
    {
        $ticket = $intervention->ticket;
        $intervention->delete();

        return redirect()->route('tickets.show', $ticket)
                         ->with('success', 'Intervention supprimée.');
    }
}
