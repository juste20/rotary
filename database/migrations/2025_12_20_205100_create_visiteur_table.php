<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('visiteurs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('protocole_id')
                ->constrained('protocoles')
                ->cascadeOnDelete();

            $table->string('nom');
            $table->string('prenom');
            $table->string('type_club')->nullable();
            $table->string('club')->nullable();
            $table->string('poste')->nullable();
            $table->string('telephone')->nullable();
            $table->string('email')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visiteurs');
    }
};
