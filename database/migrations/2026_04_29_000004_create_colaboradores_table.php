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
        Schema::create('colaboradores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relaciones estructurales
            $table->foreignUuid('departamento_id')->constrained('departamentos')->onDelete('restrict');
            $table->foreignUuid('area_id')->constrained('areas')->onDelete('restrict');
            
            $table->string('nombre_completo', 150);
            
            // Datos Financieros Base (10 dígitos enteros, 2 decimales)
            $table->decimal('salario_base', 10, 2);
            $table->decimal('bono_productividad_asignado', 10, 2);
            $table->decimal('bono_puntualidad_asignado', 10, 2);
            
            // Datos Financieros Calculados (Almacenados para registro inmutable)
            $table->decimal('salario_diario', 10, 2);
            $table->decimal('bono_productividad_diario', 10, 2);
            $table->decimal('bono_puntualidad_diario', 10, 2);
            
            // Alta precisión para cálculos de minutos
            $table->decimal('salario_por_minuto', 12, 6);
            $table->decimal('salario_por_hora', 10, 2);
            
            // Configuración de Jornada
            $table->time('horas_laboradas_oficiales');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('colaboradores');
    }
};