<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mouvement_stock', function (Blueprint $table) {
            $table->id();
            $table->enum('type', ['ENTREE', 'SORTIE', 'INVENTAIRE']);
            $table->integer('quantite');
            $table->string('motif', 255)->nullable();
            $table->timestamp('date_mouvement')->useCurrent();

            $table->foreignId('produit_id')
                  ->constrained('produit')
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
        Schema::dropIfExists('mouvement_stock');
    }
};
