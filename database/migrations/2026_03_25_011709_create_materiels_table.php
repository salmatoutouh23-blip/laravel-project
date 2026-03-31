<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medecin_id')->constrained('medecins')->onDelete('cascade');
            $table->string('nom');
            $table->string('reference')->nullable();
            $table->enum('categorie', ['equipement', 'consommable', 'medicament'])->default('equipement');
            $table->integer('quantite')->default(0);
            $table->integer('quantite_min')->default(5); // Alerte stock bas
            $table->text('description')->nullable();
            $table->date('date_achat')->nullable();
            $table->decimal('prix_unitaire', 10, 2)->nullable();
            $table->enum('statut', ['disponible', 'en_maintenance', 'hors_service'])->default('disponible');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiels');
    }
};