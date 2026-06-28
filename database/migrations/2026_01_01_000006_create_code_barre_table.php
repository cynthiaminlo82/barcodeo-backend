<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('code_barre', function (Blueprint $table) {
            $table->id();

            // Formats supportés — enum limite aux valeurs autorisées
            $table->enum('format', ['EAN13','CODE128','UPC','QRCODE','CODE39']);

            $table->string('valeur', 255);                   // valeur encodée dans le code
            $table->text('contenu_qr')->nullable();          // contenu enrichi pour QR Code
            $table->timestamp('date_generation')->useCurrent();
            $table->string('chemin_image', 255)->nullable(); // chemin du fichier PNG généré

            // FK vers produit — cascade : si produit supprimé, ses codes aussi
            $table->foreignId('produit_id')
                  ->constrained('produit')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('code_barre');
    }
};
