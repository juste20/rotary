<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('mandate_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Montant payé
            $table->decimal('amount', 10, 2);

            // Statut du paiement
            $table->enum('status', ['pending', 'completed', 'failed'])
                  ->default('pending');

            // Suivi mensuel
            $table->unsignedTinyInteger('month')->nullable(); // 1 - 12
            $table->unsignedSmallInteger('year')->nullable(); // ex: 2025

            // Date réelle du paiement
            $table->date('payment_date')->nullable();

            // Moyen de paiement
            $table->enum('payment_method', ['cash', 'card', 'mobile'])
                  ->nullable();

            // Infos optionnelles
            $table->string('transaction_id')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();

            // Sécurité : un seul paiement par mois pour un mandat
            $table->unique(['mandate_id', 'month', 'year'], 'unique_payment_per_month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
