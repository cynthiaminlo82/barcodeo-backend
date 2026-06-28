<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produit', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 50)->unique();       // référence unique du produit
            $table->string('nom', 150);
            $table->text('description')->nullable();
            $table->decimal('prix', 12, 2)->default(0);      // 12 chiffres dont 2 décimales
            $table->integer('quantite')->default(0);          // stock actuel
            $table->integer('seuil_alerte')->default(5);     // seuil déclenchant une alerte

            // FK vers categorie — NULL si catégorie supprimée
            $table->foreignId('categorie_id')
                  ->nullable()
                  ->constrained('categorie')
                  ->nullOnDelete();

            // FK vers fournisseur — NULL si fournisseur supprimé
            $table->foreignId('fournisseur_id')
                  ->nullable()
                  ->constrained('fournisseur')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produit');
    }
};
