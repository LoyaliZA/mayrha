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
        Schema::create('deudas_tiempo', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('estatus_deuda_id')->constrained('estatus_deudas_tiempo')->onDelete('restrict');
            
            $table->integer('horas_pendientes');
            $table->text('origen_deuda');
            
            $table->date('fecha_registro');
            // Nullable: Mientras sea nulo, la deuda se considera activa según la regla de negocio.
            $table->date('fecha_devolucion_completa')->nullable();
            
            $table->timestamps();
            
            // Índice de optimización para listar deudas activas por colaborador rápidamente.
            $table->index(['colaborador_id', 'estatus_deuda_id']);
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('deudas_tiempo');
    }
};