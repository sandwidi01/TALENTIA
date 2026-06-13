<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            // Propriétaire du document (isolation stricte par utilisateur)
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Modèle d'origine (le template reste en lecture seule)
            $table->foreignId('template_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            // Données saisies par l'utilisateur (JSON) — JAMAIS de fichier serveur
            $table->json('content')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
