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
        Schema::create('incidencias_operativas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('fecha_ocurrencia');
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('tipo_incidencia_id')->constrained('tipos_incidencias')->onDelete('restrict');
            
            // Deducciones aplicadas en el momento del registro
            $table->decimal('monto_deduccion_salario_base', 10, 2);
            $table->decimal('monto_deduccion_bono_puntualidad', 10, 2);
            $table->decimal('monto_deduccion_bono_productividad', 10, 2);
            
            // Requisito estricto: redondeado a número entero cerrado
            $table->integer('total_deduccion_generada');
            
            $table->text('observaciones_adicionales')->nullable();
            $table->date('fecha_deduccion_nomina')->nullable();
            
            $table->timestamps();
            
            // Índice para optimizar búsquedas por empleado y fecha
            $table->index(['colaborador_id', 'fecha_ocurrencia']);
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('incidencias_operativas');
    }
};