<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('cabinet_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('role', ['super_admin', 'medecin', 'secretaire'])->default('medecin');
            $table->string('telephone')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cabinet_id']);
            $table->dropColumn(['cabinet_id', 'role', 'telephone']);
        });
    }
};