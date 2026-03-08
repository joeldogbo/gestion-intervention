<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Modèle Agence - Représente une agence Moov Africa.
 */
class Agence extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nom', 'adresse', 'ville'];

    /**
     * Une agence possède plusieurs utilisateurs.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Une agence possède plusieurs tickets.
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }

    /**
     * Nombre de tickets ouverts pour cette agence.
     */
    public function ticketsOuverts(): int
    {
        return $this->tickets()->whereIn('statut', ['nouveau', 'en_cours'])->count();
    }
}
