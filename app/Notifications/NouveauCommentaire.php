<?php

namespace App\Notifications;

use App\Models\Suivi;
use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NouveauCommentaire extends Notification
{
    use Queueable;

    public function __construct(
        public Ticket $ticket,
        public Suivi  $suivi
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id'    => $this->ticket->id,
            'numero'       => $this->ticket->numero,
            'titre'        => $this->ticket->titre,
            'auteur'       => $this->suivi->user->name ?? 'Support Moov Africa',
            'apercu'       => mb_substr($this->suivi->contenu, 0, 80) . (mb_strlen($this->suivi->contenu) > 80 ? '...' : ''),
            'message'      => 'Nouveau message sur votre demande ' . $this->ticket->numero,
            'icon'         => 'bi-chat-dots',
            'color'        => 'info',
            'url'          => route('tickets.show', $this->ticket),
        ];
    }
}
