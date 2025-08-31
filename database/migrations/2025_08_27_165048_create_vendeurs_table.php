<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendeurs', function (Blueprint $table) {
            $table->id();

            // Lien vers l'utilisateur (infos générales : nom, prenom, email, role)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Lien optionnel vers l’apporteur (aussi dans users)
            $table->foreignId('apporteur_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Infos spécifiques aux vendeurs
            $table->string('telephone')->nullable();
            $table->string('entreprise')->nullable();
            $table->string('secteur')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendeurs');
    }
};
