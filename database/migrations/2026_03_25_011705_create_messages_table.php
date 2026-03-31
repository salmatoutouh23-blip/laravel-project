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
    Schema::create('messages', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('expediteur_id');
        $table->string('expediteur_type');
        $table->unsignedBigInteger('destinataire_id');
        $table->string('destinataire_type');
        $table->text('contenu');
        $table->boolean('lu')->default(false);
        $table->timestamp('date_lecture')->nullable();
        $table->timestamps();
        
        $table->index(['expediteur_id', 'expediteur_type']);
        $table->index(['destinataire_id', 'destinataire_type']);
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
