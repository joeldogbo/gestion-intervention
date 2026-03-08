<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table d'historique des actions sur les tickets.
     */
    public function up(): void
    {
        Schema::create('historiques', function (Blueprint $table) {
            $table->id();
            // Type d'action : creation, modification_statut, assignation, commentaire, intervention
            $table->string('action');
            // Description de l'action
            $table->text('description');
            // Ancienne valeur (pour les changements de statut)
            $table->string('ancienne_valeur')->nullable();
            // Nouvelle valeur
            $table->string('nouvelle_valeur')->nullable();
            // Ticket concerné
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            // Utilisateur ayant effectué l'action
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('historiques');
    }
};
