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
        Schema::create('tipos_incidencias', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre_incidencia', 100)->unique();
            
            // Factores multiplicadores. Precisión de 2 decimales (ej. 1.50, 0.00, 15.00)
            $table->decimal('factor_penalizacion_puntualidad', 8, 2)->default(0);
            $table->decimal('factor_penalizacion_productividad', 8, 2)->default(0);
            
            $table->boolean('aplica_deduccion_salario_base')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_incidencias');
    }
};