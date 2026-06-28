<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan', function (Blueprint $table) {
            $table->id();
            $table->enum('source', ['USB', 'WEBCAM', 'SMARTPHONE']);
            $table->timestamp('date_scan')->useCurrent();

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
        Schema::dropIfExists('scan');
    }
};
