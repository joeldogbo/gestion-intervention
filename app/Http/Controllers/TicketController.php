<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Models\Agence;
use App\Models\Historique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\TicketCreated;
use App\Notifications\TicketStatusChanged;
use App\Notifications\TicketAssigned;


class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user  = Auth::user();
        $query = Ticket::with(['client', 'technicien', 'agence']);

        if ($user->isClient()) {
            $query->where('client_id', $user->id);
        } elseif ($user->isTechnicien()) {
            $query->where(function ($q) use ($user) {
                $q->where('technicien_id', $user->id)
                    ->orWhereNull('technicien_id');
            });
        }

        if ($request->filled('statut'))    $query->where('statut', $request->statut);
        if ($request->filled('priorite'))  $query->where('priorite', $request->priorite);
        if ($request->filled('categorie')) $query->where('categorie', $request->categorie);
        if ($request->filled('agence_id')) $query->where('agence_id', $request->agence_id);
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('titre', 'like', '%' . $request->search . '%')
                    ->orWhere('numero', 'like', '%' . $request->search . '%');
            });
        }

        $tickets = $query->latest()->paginate(20)->withQueryString();
        $agences = Agence::orderBy('nom')->get();

        return view('tickets.index', compact('tickets', 'agences'));
    }

    public function create()
    {
        $agences     = Agence::orderBy('nom')->get();
        $techniciens = Auth::user()->isAdmin()
            ? User::where('role', 'technicien')->orderBy('name')->get()
            : collect();

        return view('tickets.create', compact('agences', 'techniciens'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $rules = [
            'titre'        => 'required|string|max:255',
            'description'  => 'required|string',
            'categorie'    => 'required|in:reseau,recharge,internet,facturation,portabilite,autre',
            'localisation' => 'nullable|string|max:500',
            'agence_id'    => 'nullable|exists:agences,id',
        ];

        if ($user->isInternal()) {
            $rules['agence_id']    = 'required|exists:agences,id';
            $rules['priorite']      = 'required|in:faible,moyen,urgent,critique';
            $rules['technicien_id'] = 'nullable|exists:users,id';
        }

        $validated = $request->validate($rules);

        // Pour un client : utilise son agence si non fournie
        if ($user->isClient() && empty($validated['agence_id'])) {
            $validated['agence_id'] = $user->agence_id ?? Agence::query()->value('id');
        }

        $validated['client_id'] = $user->isClient() ? $user->id : $request->input('client_id', $user->id);
        $validated['statut']    = 'nouveau';
        $validated['priorite']  = $validated['priorite'] ?? 'moyen';

        $ticket = Ticket::create($validated);

        Historique::create([
            'action'      => 'creation',
            'description' => 'Demande créée par ' . $user->name,
            'ticket_id'   => $ticket->id,
            'user_id'     => $user->id,
        ]);

        // Notifier les admins qu'un nouveau ticket a été créé
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new TicketCreated($ticket));
        }

        // Si un technicien est assigné dès la création
        if ($ticket->technicien_id) {
            $ticket->technicien->notify(new TicketAssigned($ticket));
        }

        $message = $user->isClient()
            ? 'Votre demande ' . $ticket->numero . ' a bien été enregistrée. Nos équipes vont la traiter rapidement.'
            : 'Ticket ' . $ticket->numero . ' créé avec succès.';

        return redirect()->route('tickets.show', $ticket)->with('success', $message);
    }

    public function show(Ticket $ticket)
    {
        $this->authorizeAccess($ticket);

        $ticket->load([
            'client',
            'technicien',
            'agence',
            'interventions.technicien',
            'suivis.user',
            'historiques.user',
        ]);

        $techniciens = Auth::user()->isAdmin()
            ? User::where('role', 'technicien')->orderBy('name')->get()
            : collect();

        return view('tickets.show', compact('ticket', 'techniciens'));
    }

    public function edit(Ticket $ticket)
    {
        // Seul l'admin peut accéder à cette page
        if (!Auth::user()->isAdmin()) abort(403);

        $agences     = Agence::orderBy('nom')->get();
        $techniciens = User::where('role', 'technicien')->orderBy('name')->get();

        return view('tickets.edit', compact('ticket', 'agences', 'techniciens'));
    }

    public function update(Request $request, Ticket $ticket)
    {
        // Seul l'admin peut modifier un ticket
        if (!Auth::user()->isAdmin()) abort(403);

        $validated = $request->validate([
            'titre'         => 'required|string|max:255',
            'description'   => 'required|string',
            'priorite'      => 'required|in:faible,moyen,urgent,critique',
            'agence_id'     => 'required|exists:agences,id',
            'technicien_id' => 'nullable|exists:users,id',
            // categorie nullable : si absente du formulaire on garde la valeur existante
            'categorie'     => 'nullable|in:reseau,recharge,internet,facturation,portabilite,autre',
        ]);

        // Conserver la catégorie actuelle si le formulaire ne la renvoie pas
        if (empty($validated['categorie'])) {
            $validated['categorie'] = $ticket->categorie;
        }

        $ancienTechnicien = $ticket->technicien_id;
        $ticket->update($validated);

        // Notifier le technicien s'il vient d'être assigné
        if ($ancienTechnicien !== $ticket->technicien_id && $ticket->technicien_id) {
            $ticket->technicien->notify(new TicketAssigned($ticket));
        }

        // Historique uniquement si le technicien a changé
        if ($ancienTechnicien !== $ticket->technicien_id && $ticket->technicien_id) {
            Historique::create([
                'action'          => 'assignation',
                'description'     => 'Ticket assigné à ' . $ticket->technicien->name,
                'ancienne_valeur' => $ancienTechnicien ? User::find($ancienTechnicien)->name : 'Non assigné',
                'nouvelle_valeur' => $ticket->technicien->name,
                'ticket_id'       => $ticket->id,
                'user_id'         => Auth::id(),
            ]);
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket mis à jour.');
    }

    public function updateStatut(Request $request, Ticket $ticket)
    {
        // Seuls les internes (admin + technicien) peuvent changer le statut
        if (Auth::user()->isClient()) abort(403);

        $validated = $request->validate([
            'statut' => 'required|in:nouveau,en_cours,resolu,clos',
        ]);

        $ancienStatut   = $ticket->statut;
        $ticket->statut = $validated['statut'];

        if ($validated['statut'] === 'resolu' && !$ticket->resolu_le) {
            $ticket->resolu_le = now();
        }
        $ticket->save();

        // Notifier le client du changement de statut
        $ticket->client->notify(new TicketStatusChanged($ticket, $ancienStatut, $validated['statut']));

        // Notifier les admins aussi (sauf si c'est l'admin qui a changé)
        if (!Auth::user()->isAdmin()) {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                $admin->notify(new TicketStatusChanged($ticket, $ancienStatut, $validated['statut']));
            }
        }

        Historique::create([
            'action'          => 'modification_statut',
            'description'     => 'Statut mis à jour',
            'ancienne_valeur' => $ancienStatut,
            'nouvelle_valeur' => $validated['statut'],
            'ticket_id'       => $ticket->id,
            'user_id'         => Auth::id(),
        ]);

        return back()->with('success', 'Statut mis à jour.');
    }

    public function destroy(Ticket $ticket)
    {
        if (!Auth::user()->isAdmin()) abort(403);

        $numero = $ticket->numero;
        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Ticket ' . $numero . ' supprimé.');
    }

    private function authorizeAccess(Ticket $ticket): void
    {
        $user = Auth::user();
        if ($user->isClient() && $ticket->client_id !== $user->id) {
            abort(403, 'Vous n\'avez pas accès à cette demande.');
        }
    }
}
