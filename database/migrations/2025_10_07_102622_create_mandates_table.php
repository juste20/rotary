<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mandates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Membre

            $table->date('start_date'); // Début du mandat
            $table->date('end_date');   // Fin du mandat
            $table->decimal('amount_due', 12, 2); // Montant total annuel
            $table->decimal('amount_paid', 12, 2)->default(0); // Montant déjà payé
            $table->boolean('add_year')->default(false); // Ajout de la colonne add_year (booléen)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mandates');
    }
};
