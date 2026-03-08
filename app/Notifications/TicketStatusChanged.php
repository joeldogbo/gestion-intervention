<?php

namespace App\Notifications;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TicketStatusChanged extends Notification
{
    use Queueable;

    public function __construct(
        public Ticket $ticket,
        public string $ancienStatut,
        public string $nouveauStatut
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $labels = [
            'nouveau'  => 'Nouveau',
            'en_cours' => 'En cours',
            'resolu'   => 'Résolu',
            'clos'     => 'Clos',
        ];

        $colors = [
            'nouveau'  => 'primary',
            'en_cours' => 'warning',
            'resolu'   => 'success',
            'clos'     => 'secondary',
        ];

        return [
            'ticket_id'     => $this->ticket->id,
            'numero'        => $this->ticket->numero,
            'titre'         => $this->ticket->titre,
            'ancien_statut' => $labels[$this->ancienStatut] ?? $this->ancienStatut,
            'nouveau_statut'=> $labels[$this->nouveauStatut] ?? $this->nouveauStatut,
            'message'       => 'Votre demande ' . $this->ticket->numero . ' est maintenant : ' . ($labels[$this->nouveauStatut] ?? $this->nouveauStatut),
            'icon'          => 'bi-arrow-repeat',
            'color'         => $colors[$this->nouveauStatut] ?? 'secondary',
            'url'           => route('tickets.show', $this->ticket),
        ];
    }
}
