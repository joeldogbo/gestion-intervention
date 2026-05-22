<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table des interventions techniques liées aux tickets.
     */
    public function up(): void
    {
        Schema::create('interventions', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_debut');
            $table->dateTime('date_fin')->nullable();
            // Rapport : texte libre + fichiers joints (PDF, images)
            $table->text('rapport')->nullable();
            $table->json('rapport_fichiers')->nullable();
            // Ticket parent
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            // Technicien responsable de l'intervention
            $table->foreignId('technicien_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('interventions');
    }
};
