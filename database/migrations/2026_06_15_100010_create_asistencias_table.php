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
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')
                ->constrained('matriculas')
                ->cascadeOnDelete();
            $table->foreignId('horario_id')
                ->constrained('horarios')
                ->cascadeOnDelete();
            $table->date('fecha');
            $table->string('estado', 20)->default('presente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
