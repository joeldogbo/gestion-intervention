<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Suivi - Commentaire/suivi sur un ticket.
 */
class Suivi extends Model
{
    use HasFactory;

    protected $fillable = [
        'contenu',
        'prive',
        'ticket_id',
        'user_id',
    ];

    protected $casts = [
        'prive' => 'boolean',
    ];

    /**
     * Ticket concerné par ce suivi.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Auteur du commentaire.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
