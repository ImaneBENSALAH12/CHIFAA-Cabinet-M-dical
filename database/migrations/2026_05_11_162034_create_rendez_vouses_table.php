<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rendez_vous', function (Blueprint $table) {

            $table->id();

            $table->date('date_rdv');
            $table->time('heure_rdv');
            $table->string('statut');
            $table->text('motif');

            $table->foreignId('patient_id')
                  ->constrained('patients');

            $table->foreignId('medecin_id')
                  ->constrained('medecins');

            $table->foreignId('secretaire_id')
                  ->nullable()
                  ->constrained('secretaires');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};