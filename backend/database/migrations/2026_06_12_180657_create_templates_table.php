<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            // Type de document : cv, lettre de motivation, banniere...
            $table->string('type')->default('cv');
            // Chemin de l'aperçu (vignette) du modèle
            $table->string('thumbnail_path')->nullable();
            // Structure / contenu par défaut du modèle (schéma JSON éditable côté client)
            $table->json('content')->nullable();
            // Visible côté client uniquement si publié par l'admin
            $table->boolean('is_published')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('templates');
    }
};
