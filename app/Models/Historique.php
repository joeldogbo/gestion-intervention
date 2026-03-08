<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Historique - Journal des actions sur les tickets.
 */
class Historique extends Model
{
    use HasFactory;

    protected $fillable = [
        'action',
        'description',
        'ancienne_valeur',
        'nouvelle_valeur',
        'ticket_id',
        'user_id',
    ];

    /**
     * Ticket concerné.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Utilisateur ayant effectué l'action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Icône Bootstrap Icons selon le type d'action.
     */
    public function getIconeAttribute(): string
    {
        return match($this->action) {
            'creation'           => 'bi-plus-circle-fill text-success',
            'modification_statut'=> 'bi-arrow-repeat text-warning',
            'assignation'        => 'bi-person-check-fill text-info',
            'commentaire'        => 'bi-chat-dots-fill text-primary',
            'intervention'       => 'bi-wrench-adjustable-circle-fill text-secondary',
            default              => 'bi-clock-history text-muted',
        };
    }
}
