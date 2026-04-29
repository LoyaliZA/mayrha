<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos_pagos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('modalidad_deduccion_id')->constrained('modalidades_deducciones')->onDelete('restrict');
            
            $table->text('concepto_deuda');
            $table->decimal('monto_descontar_periodo', 10, 2);
            
            // Null indica cobro indefinido
            $table->integer('numero_total_pagos_acordados')->nullable();
            
            $table->text('observaciones_acuerdos')->nullable();
            
            // Obligatorio vía lógica de aplicación si la modalidad es "Única Vez"
            $table->date('fecha_ejecucion_programada')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos_pagos');
    }
};