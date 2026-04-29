<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla de apoyo transaccional para persistir las capturas manuales de la vista 3.15
        Schema::create('liquidaciones_auditorias', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            
            // Periodo de cierre
            $table->tinyInteger('periodo_mes');
            $table->year('periodo_anio');
            
            // Captura directa de adelantos sobre comisiones de auditoría
            $table->decimal('adelantos_pagos_previos', 10, 2)->default(0.00);
            
            // Registro de seguridad: El sistema guardará aquí el neto al momento de aprobar
            $table->decimal('total_neto_pagado', 10, 2)->nullable();
            
            // Estatus de la liquidación
            $table->date('fecha_aprobacion_cierre')->nullable();
            
            $table->timestamps();
            
            // Prevención de duplicidad: Un colaborador no puede tener dos liquidaciones en el mismo mes.
            $table->unique(['colaborador_id', 'periodo_mes', 'periodo_anio'], 'uq_colaborador_periodo_liq');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liquidaciones_auditorias');
    }
};