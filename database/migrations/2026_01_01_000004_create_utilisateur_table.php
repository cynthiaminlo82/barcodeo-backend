<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utilisateur', function (Blueprint $table) {
            $table->id();
            $table->string('nom', 100);
            $table->string('prenom', 100)->nullable();
            $table->string('login', 100)->unique();          // identifiant de connexion
            $table->string('mot_de_passe', 255);             // haché avec bcrypt
            $table->boolean('actif')->default(true);         // compte actif par défaut
            $table->foreignId('role_id')                     // clé étrangère vers role
                  ->constrained('role')
                  ->restrictOnDelete();                      // empêche de supprimer un rôle utilisé
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utilisateur');
    }
};
