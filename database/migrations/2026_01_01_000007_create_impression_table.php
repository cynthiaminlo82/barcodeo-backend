<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('impression', function (Blueprint $table) {
            $table->id();
            $table->integer('nombre')->default(1);            // nombre d'étiquettes imprimées
            $table->string('taille', 50)->nullable();         // ex: 5x3cm
            $table->string('couleur', 50)->nullable();        // ex: Noir/Blanc
            $table->timestamp('date_impression')->useCurrent();

            $table->foreignId('code_barre_id')
                  ->constrained('code_barre')
                  ->cascadeOnDelete();

            $table->foreignId('utilisateur_id')
                  ->nullable()
                  ->constrained('utilisateur')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('impression');
    }
};
