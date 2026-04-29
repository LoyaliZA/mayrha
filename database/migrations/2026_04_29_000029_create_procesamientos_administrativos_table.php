<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procesamientos_administrativos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('fecha_procesamiento')->index();
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            
            $table->integer('cantidad_partidas');
            
            // Requisito Arquitectónico Estricto: String para permitir formatos tipo "538-539-540-541"
            $table->string('numeros_orden_compra', 255);
            
            // Flexibilidad para nomenclaturas irregulares
            $table->text('concepto_documento');
            
            // Tarifa aplicada fotográfica
            $table->foreignUuid('tarifa_aplicada_id')->constrained('tarifas_procesamiento_administrativo')->onDelete('restrict');
            
            // Cálculos financieros
            $table->decimal('comision_total_generada', 10, 2);
            $table->decimal('adelantos_pagos_previos', 10, 2)->nullable();
            $table->decimal('comision_neta_pagar', 10, 2);
            
            $table->text('observaciones')->nullable();
            
            // Control de liquidación
            $table->date('fecha_pago_comision')->nullable()->index();
            
            $table->timestamps();
            
            // Optimización para la bolsa de cierre
            $table->index(['colaborador_id', 'fecha_pago_comision'], 'idx_colab_pago_admin');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procesamientos_administrativos');
    }
};