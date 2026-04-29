<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalles_distribucion_pagos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relación a la tabla padre (Guía)
            $table->foreignUuid('recepcion_id')->constrained('recepciones_desempaques')->onDelete('restrict');
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            
            // Fotografía histórica del porcentaje aplicado en el momento
            $table->decimal('porcentaje_aplicado', 5, 4);
            
            // Dinero fraccionado correspondiente a este colaborador
            $table->decimal('monto_economico_asignado', 10, 2);
            
            // Control de liquidación de nómina
            $table->date('fecha_pago_comision')->nullable()->index();
            
            $table->timestamps();
            
            // Optimización para consultas consolidadas de pago por colaborador
            $table->index(['colaborador_id', 'fecha_pago_comision'], 'idx_colaborador_pago_desempaque');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalles_distribucion_pagos');
    }
};