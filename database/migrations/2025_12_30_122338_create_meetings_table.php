<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('meetings', function (Blueprint $table) {
            $table->id();

            // Type de réunion
            $table->enum('type', ['statutaire', 'assemblee']);

            // Dates prévues
            $table->date('date');
            $table->time('planned_time')->nullable();
            $table->string('location')->nullable();

            // Heures réelles
            $table->time('started_at')->nullable();
            $table->time('ended_at')->nullable();

            // Année rotarienne calculée
            $table->string('rotary_year');

            // Statut de la réunion
            $table->enum('status', ['prévue', 'en_cours', 'clôturée'])
                  ->default('prévue');

            $table->string('visual')->nullable();
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meetings');
    }
};
