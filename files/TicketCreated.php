<?php
// app/Notifications/TicketCreated.php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketCreated extends Notification
{
    use Queueable;

    public function __construct(public Ticket $ticket) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'ticket_id'     => $this->ticket->id,
            'numero'        => $this->ticket->numero,
            'titre'         => $this->ticket->titre,
            'categorie'     => $this->ticket->categorie_label,
            'priorite'      => $this->ticket->priorite_label,
            'agence'        => $this->ticket->agence->nom ?? '',
            'client'        => $this->ticket->client->name ?? '',
            'message'       => 'Nouveau ticket ' . $this->ticket->numero . ' — ' . $this->ticket->titre,
            'icon'          => 'bi-ticket-detailed',
            'color'         => 'primary',
            'url'           => route('tickets.show', $this->ticket),
        ];
    }
}
