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
        Schema::create('salidas_personales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('fecha_evento');
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('motivo_salida_id')->constrained('motivos_salidas')->onDelete('restrict');
            
            $table->time('hora_salida');
            // Almacenamiento de ruta en Storage para evidencia fotográfica
            $table->string('evidencia_salida_path');
            
            $table->time('hora_regreso');
            // Almacenamiento de ruta en Storage para evidencia fotográfica
            $table->string('evidencia_regreso_path');
            
            // Cálculos resultantes
            $table->integer('tiempo_total_minutos');
            // Se define como entero cumpliendo la regla de negocio de evitar fracciones de centavos
            $table->integer('monto_total_deducir');
            
            $table->date('fecha_deduccion_nomina')->nullable();
            
            $table->timestamps();
            
            // Índices de optimización: 
            // Acelera drásticamente las vistas calculadas 1.9 que buscan registros pendientes.
            $table->index(['colaborador_id', 'fecha_deduccion_nomina']);
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('salidas_personales');
    }
};