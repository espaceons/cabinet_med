<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cabinets', function (Blueprint $table) {
            $table->id();
            $table->string('nom'); // ex: Cabinet Dr. Ben Ali
            $table->string('specialite')->nullable(); // ex: Médecine Générale, Dentiste
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->string('ville')->nullable(); // ex: Tunis, Sousse, Sfax
            $table->string('matricule_fiscal')->nullable(); // Pour facturation/CNAM
            $table->string('code_cnam')->nullable(); // Code conventionnel médecin
            $table->string('logo')->nullable();
            $table->boolean('actif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cabinets');
    }
};