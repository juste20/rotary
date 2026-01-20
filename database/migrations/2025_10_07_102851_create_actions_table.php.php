<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('actions', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('objectives')->nullable();
            $table->string('location')->nullable();

            // Axe stratégique
            $table->string('axis')->nullable();

            // Partenaires stockés en JSON
            $table->json('partners')->nullable();

            $table->enum('status', ['planifiée', 'en cours', 'terminée', 'prévue'])
                  ->default('planifiée');

            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('actions');
    }
};
