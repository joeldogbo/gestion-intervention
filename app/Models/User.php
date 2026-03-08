<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'telephone',
        'numero_moov',
        'type_contrat',
        'numero_client',
        'agence_id',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ---- Relations ----

    public function agence()
    {
        return $this->belongsTo(Agence::class);
    }

    // Tickets soumis par ce client
    public function ticketsSoumis()
    {
        return $this->hasMany(Ticket::class, 'client_id');
    }

    // Tickets assignés à ce technicien
    public function ticketsAssignes()
    {
        return $this->hasMany(Ticket::class, 'technicien_id');
    }

    public function interventions()
    {
        return $this->hasMany(Intervention::class, 'technicien_id');
    }

    public function suivis()
    {
        return $this->hasMany(Suivi::class);
    }

    // ---- Helpers rôle ----

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    public function isTechnicien(): bool
    {
        return $this->role === 'technicien';
    }
    public function isClient(): bool
    {
        return $this->role === 'client';
    }

    // isInternal = admin ou technicien (employé Moov)
    public function isInternal(): bool
    {
        return in_array($this->role, ['admin', 'technicien']);
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'      => 'Administrateur',
            'technicien' => 'Technicien',
            'client'     => 'Client',
            default      => 'Inconnu',
        };
    }

    public function getTypeContratLabelAttribute(): string
    {
        return match ($this->type_contrat) {
            'prepaye'    => 'Prépayé',
            'postpaye'   => 'Postpayé',
            'entreprise' => 'Entreprise',
            default      => '—',
        };
    }
}
