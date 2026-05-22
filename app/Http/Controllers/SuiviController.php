<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use App\Models\Suivi;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\NouveauCommentaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
/**
 * Contrôleur de gestion des suivis (commentaires) sur les tickets.
 */
class SuiviController extends Controller
{
    /**
     * Ajoute un commentaire/suivi sur un ticket.
     */
    public function store(Request $request, Ticket $ticket)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'contenu' => 'required|string|max:2000',
            'prive'   => 'nullable|boolean',
        ]);

        // Seuls admin et techniciens peuvent créer des commentaires privés
        $prive = $user->isClient() ? false : (bool) ($validated['prive'] ?? false);

        $suivi = Suivi::create([
            'contenu'   => $validated['contenu'],
            'prive'     => $prive,
            'ticket_id' => $ticket->id,
            'user_id'   => Auth::id(),
        ]);

        // Notifier le client si le commentaire vient d'un interne (et est public)
        if (!$suivi->prive && Auth::user()->isInternal()) {
            $ticket->client->notify(new NouveauCommentaire($ticket, $suivi));
        }

        // Notifier les admins si le commentaire vient du client
        if (Auth::user()->isClient()) {
            $admins = User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                if ($admin->id !== Auth::id()) {
                    $admin->notify(new NouveauCommentaire($ticket, $suivi));
                }
            }
            // Notifier le technicien assigné s'il y en a un
            if ($ticket->technicien_id && $ticket->technicien_id !== Auth::id()) {
                $ticket->technicien->notify(new NouveauCommentaire($ticket, $suivi));
            }
        }

        // Si le client signale que le problème persiste → réouverture du ticket
        if ($user->isClient() && $request->boolean('reouverture') && $ticket->statut === 'resolu') {
            $ticket->statut = 'en_cours';
            $ticket->save();

            Historique::create([
                'action'          => 'modification_statut',
                'description'     => 'Ticket réouvert par le client ' . $user->name . ' : problème non résolu',
                'ancienne_valeur' => 'resolu',
                'nouvelle_valeur' => 'en_cours',
                'ticket_id'       => $ticket->id,
                'user_id'         => Auth::id(),
            ]);
        }

        // Historique
        Historique::create([
            'action'      => 'commentaire',
            'description' => ($prive ? '[PRIVÉ] ' : '') . 'Commentaire ajouté par ' . $user->name,
            'ticket_id'   => $ticket->id,
            'user_id'     => Auth::id(),
        ]);

        return back()->with('success', 'Commentaire ajouté avec succès.');
    }

    /**
     * Supprime un commentaire (auteur ou admin uniquement).
     */
    public function destroy(Suivi $suivi)
    {
        $user = Auth::user();

        if ($suivi->user_id !== $user->id && !$user->isAdmin()) {
            abort(403, 'Vous ne pouvez pas supprimer ce commentaire.');
        }

        $ticket = $suivi->ticket;
        $suivi->delete();

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Commentaire supprimé.');
    }
}
