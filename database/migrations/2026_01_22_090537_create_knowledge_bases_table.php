<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('knowledge_bases', function (Blueprint $table) {
    $table->id();
    $table->foreignId('user_id')->constrained()->onDelete('cascade');
    $table->longText('content'); // TEXTE UTILISÉ PAR LE CHATBOT
    $table->string('filename')->nullable(); // Nom du fichier si téléchargé
    $table->string('filepath')->nullable(); // Chemin du fichier si téléchargé
    $table->string('source')->default('Texte ajouté manuellement'); // Source de l'information
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('knowledge_bases');
    }
};
