<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table des tickets d'incident.
     */
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('numero')->unique()->nullable();
            $table->string('titre');
            $table->text('description');
            $table->enum('statut', ['nouveau', 'en_cours', 'resolu', 'clos'])->default('nouveau');
            $table->enum('priorite', ['faible', 'moyen', 'urgent', 'critique'])->default('moyen');
            // Catégorie métier pour les clients
            $table->enum('categorie', [
                'reseau',       // Pas de signal, appels coupés
                'recharge',     // Problème de recharge ou solde
                'internet',     // Internet mobile
                'facturation',  // Réclamation de facture
                'portabilite',  // Portabilité de numéro
                'autre'
            ])->default('autre');
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('technicien_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('agence_id')->constrained('agences')->cascadeOnDelete();
            $table->string('localisation')->nullable();
            $table->timestamp('resolu_le')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
