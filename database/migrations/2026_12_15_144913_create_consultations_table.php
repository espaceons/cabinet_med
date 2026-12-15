<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consultations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cabinet_id')->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->foreignId('medecin_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('rendez_vous_id')->nullable()->constrained('rendez_vous')->nullOnDelete();
            $table->dateTime('date_consultation');
            $table->string('motif')->nullable();
            $table->text('examen_clinique')->nullable();
            $table->text('diagnostic')->nullable();
            $table->text('notes_privees')->nullable();
            // Comptabilité journalière & CNAM :
            $table->decimal('montant_total', 8, 3)->default(0); // 3 décimales pour le Dinar Tunisien (TND)
            $table->decimal('part_patient', 8, 3)->default(0);
            $table->decimal('part_cnam', 8, 3)->default(0);
            $table->enum('mode_paiement', ['especes', 'cheque', 'carte', 'gratuit', 'impaye'])->default('especes');
            $table->boolean('cnam_rembourse')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultations');
    }
};