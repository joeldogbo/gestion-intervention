<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modèle Intervention - Tâche technique liée à un ticket.
 */
class Intervention extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_debut',
        'date_fin',
        'rapport',
        'rapport_fichiers',
        'ticket_id',
        'technicien_id',
    ];

    protected $casts = [
        'date_debut'       => 'datetime',
        'date_fin'         => 'datetime',
        'rapport_fichiers' => 'array',
    ];

    /**
     * Ticket parent de l'intervention.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Technicien responsable de l'intervention.
     */
    public function technicien(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technicien_id');
    }

    /**
     * Durée de l'intervention en heures (si date_fin définie).
     */
    public function getDureeAttribute(): ?string
    {
        if (!$this->date_fin) {
            return null;
        }
        $minutes = $this->date_debut->diffInMinutes($this->date_fin);
        $heures  = intdiv($minutes, 60);
        $mins    = $minutes % 60;
        return "{$heures}h{$mins}min";
    }
}
