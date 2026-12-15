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
            $table->foreignId('cabinet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->dateTime('date_heure');
            $table->string('motif')->nullable();
            // Statuts pour la salle d'attente en temps réel :
            $table->enum('statut', [
                'planifie',
                'en_salle_attente',
                'en_consultation',
                'termine',
                'annule'
            ])->default('planifie');
            $table->integer('ordre_passage')->nullable();
            $table->text('notes_secretaire')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rendez_vous');
    }
};