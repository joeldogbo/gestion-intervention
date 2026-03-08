<?php
// =======================================================================
// MODIFICATIONS À FAIRE dans app/Http/Controllers/TicketController.php
// pour déclencher les notifications automatiquement
// =======================================================================

// 1. AJOUTER ces use en haut du fichier :

use App\Notifications\TicketCreated;
use App\Notifications\TicketStatusChanged;
use App\Notifications\TicketAssigned;
use App\Models\User;

// =======================================================================
// 2. Dans la méthode store() — après Ticket::create() :
// =======================================================================

// Notifier les admins qu'un nouveau ticket a été créé
$admins = User::where('role', 'admin')->get();
foreach ($admins as $admin) {
    $admin->notify(new TicketCreated($ticket));
}

// Si un technicien est assigné dès la création
if ($ticket->technicien_id) {
    $ticket->technicien->notify(new TicketAssigned($ticket));
}

// =======================================================================
// 3. Dans la méthode updateStatut() — après $ticket->save() :
// =======================================================================

// Notifier le client du changement de statut
$ticket->client->notify(new TicketStatusChanged($ticket, $ancienStatut, $validated['statut']));

// Notifier les admins aussi (sauf si c'est l'admin qui a changé)
if (!Auth::user()->isAdmin()) {
    $admins = User::where('role', 'admin')->get();
    foreach ($admins as $admin) {
        $admin->notify(new TicketStatusChanged($ticket, $ancienStatut, $validated['statut']));
    }
}

// =======================================================================
// 4. Dans la méthode update() — après $ticket->update() :
// =======================================================================

// Notifier le technicien s'il vient d'être assigné
if ($ancienTechnicien !== $ticket->technicien_id && $ticket->technicien_id) {
    $ticket->technicien->notify(new TicketAssigned($ticket));
}

// =======================================================================
// 5. MODIFICATIONS À FAIRE dans SuiviController.php
//    Dans la méthode store() — après Suivi::create() :
// =======================================================================

use App\Notifications\NouveauCommentaire;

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
