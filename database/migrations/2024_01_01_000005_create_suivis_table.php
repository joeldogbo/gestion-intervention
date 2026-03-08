<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Création de la table des suivis (commentaires) sur les tickets.
     */
    public function up(): void
    {
        Schema::create('suivis', function (Blueprint $table) {
            $table->id();
            $table->text('contenu');
            // Commentaire privé (visible uniquement par admin et techniciens)
            $table->boolean('prive')->default(false);
            // Ticket concerné
            $table->foreignId('ticket_id')->constrained('tickets')->cascadeOnDelete();
            // Auteur du commentaire
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suivis');
    }
};
