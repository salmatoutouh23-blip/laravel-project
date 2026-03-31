<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('tarifs', function (Blueprint $table) {
        $table->id();
        $table->foreignId('medecin_id')->constrained('medecins')->onDelete('cascade');
        $table->string('acte_medical');
        $table->decimal('prix', 8, 2);
        $table->integer('duree')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tarifs');
    }
};
