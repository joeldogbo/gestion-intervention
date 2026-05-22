<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ticket extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'titre',
        'description',
        'statut',
        'priorite',
        'categorie',
        'numero',
        'client_id',
        'technicien_id',
        'agence_id',
        'localisation',
        'resolu_le',
    ];

    protected $casts = ['resolu_le' => 'datetime'];

    // APRÈS — correct : on prend le dernier numéro et on incrémente
    protected static function boot(): void
    {
        parent::boot();
        static::creating(function (Ticket $ticket) {
            $year = now()->year;

            // Récupère le numéro le plus élevé de l'année en cours
            $dernierTicket = static::whereYear('created_at', $year)
                ->withTrashed() // inclure les supprimés pour éviter les doublons
                ->orderByDesc('id')
                ->first();

            if ($dernierTicket && $dernierTicket->numero) {
                // Extrait le numéro séquentiel (ex: "REQ-2026-00005" → 5)
                $dernierNumero = (int) substr($dernierTicket->numero, -5);
            } else {
                $dernierNumero = 0;
            }

            $ticket->numero = sprintf('REQ-%d-%05d', $year, $dernierNumero + 1);
        });
    }

    // ---- Relations ----

    public function client()
    {
        return $this->belongsTo(User::class, 'client_id');
    }

    public function technicien()
    {
        return $this->belongsTo(User::class, 'technicien_id');
    }

    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class);
    }

    public function suivis()
    {
        return $this->hasMany(Suivi::class)->orderBy('created_at');
    }

    public function historiques()
    {
        return $this->hasMany(Historique::class)->orderBy('created_at', 'desc');
    }

    // ---- Accesseurs ----

    public function getPrioriteBadgeAttribute(): string
    {
        return match ($this->priorite) {
            'critique' => 'danger',
            'urgent'   => 'warning',
            'moyen'    => 'info',
            'faible'   => 'secondary',
            default    => 'secondary',
        };
    }

    public function getStatutBadgeAttribute(): string
    {
        return match ($this->statut) {
            'nouveau'  => 'primary',
            'en_cours' => 'warning',
            'resolu'   => 'success',
            'clos'     => 'secondary',
            default    => 'secondary',
        };
    }

    public function getStatutLabelAttribute(): string
    {
        return match ($this->statut) {
            'nouveau'  => 'Nouveau',
            'en_cours' => 'En cours',
            'resolu'   => 'Résolu',
            'clos'     => 'Clos',
            default    => 'Inconnu',
        };
    }

    public function getPrioriteLabelAttribute(): string
    {
        return match ($this->priorite) {
            'faible'   => 'Faible',
            'moyen'    => 'Moyen',
            'urgent'   => 'Urgent',
            'critique' => 'Critique',
            default    => 'Inconnu',
        };
    }

    public function getCategorieLabelAttribute(): string
    {
        return match ($this->categorie) {
            'reseau'      => 'Problème réseau',
            'recharge'    => 'Recharge / Solde',
            'internet'    => 'Internet mobile',
            'facturation' => 'Réclamation facturation',
            'portabilite' => 'Portabilité de numéro',
            default       => 'Autre demande',
        };
    }

    // Libellé statut côté client (langage non technique)
    public function getStatutClientLabelAttribute(): string
    {
        return match ($this->statut) {
            'nouveau'  => 'Demande reçue',
            'en_cours' => 'En cours de traitement',
            'resolu'   => 'Problème résolu',
            'clos'     => 'Dossier clôturé',
            default    => 'Inconnu',
        };
    }

    public function isOuvert(): bool
    {
        return in_array($this->statut, ['nouveau', 'en_cours']);
    }
}
