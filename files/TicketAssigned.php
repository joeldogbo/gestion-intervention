<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketAssigned extends Notification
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
            'ticket_id' => $this->ticket->id,
            'numero'    => $this->ticket->numero,
            'titre'     => $this->ticket->titre,
            'priorite'  => $this->ticket->priorite_label,
            'agence'    => $this->ticket->agence->nom ?? '',
            'client'    => $this->ticket->client->name ?? '',
            'message'   => 'Ticket ' . $this->ticket->numero . ' vous a été assigné — ' . $this->ticket->titre,
            'icon'      => 'bi-person-check',
            'color'     => 'info',
            'url'       => route('tickets.show', $this->ticket),
        ];
    }
}
