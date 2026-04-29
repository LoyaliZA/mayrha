<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración.
     */
    public function up(): void
    {
        Schema::create('areas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // Restrict: No se puede borrar un departamento si tiene áreas asignadas.
            $table->foreignUuid('departamento_id')->constrained('departamentos')->onDelete('restrict');
            $table->string('nombre', 100);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Índice compuesto para evitar áreas duplicadas en un mismo departamento
            $table->unique(['departamento_id', 'nombre']);
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('areas');
    }
};