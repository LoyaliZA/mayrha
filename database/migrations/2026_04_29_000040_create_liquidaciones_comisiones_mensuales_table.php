<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('liquidaciones_comisiones_mensuales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relación principal con el periodo comercial
            $table->foreignUuid('periodo_comercial_id')->constrained('periodos_comerciales')->onDelete('restrict');
            
            // Snapshot Estructural
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('departamento_id')->constrained('departamentos')->onDelete('restrict');
            $table->foreignUuid('area_id')->constrained('areas')->onDelete('restrict');
            
            // Desglose de Bolsas de Ingreso (Percepciones)
            // Se inician en 0.00 para evitar errores matemáticos en la sumatoria del backend
            $table->decimal('bolsa_ventas_producto', 10, 2)->default(0.00);
            $table->decimal('bolsa_desempaque', 10, 2)->default(0.00);
            $table->decimal('bolsa_ordenes_compra', 10, 2)->default(0.00);
            $table->decimal('bolsa_deteccion_errores', 10, 2)->default(0.00);
            
            // Campo de captura manual para bonos fuera de métrica
            $table->decimal('comision_incentivo_especial', 10, 2)->nullable();
            
            // Deducciones aplicables exclusivamente a comisiones
            $table->decimal('deducciones_especificas', 10, 2)->default(0.00);
            
            $table->text('observaciones')->nullable();
            
            // Resultado de la sumatoria final a transferir
            $table->decimal('gran_total_comisiones', 10, 2);
            
            $table->timestamps();
            
            // Prevención Estricta: Un colaborador solo puede tener una liquidación comercial por periodo.
            $table->unique(['periodo_comercial_id', 'colaborador_id'], 'uq_liquidacion_colab_periodo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('liquidaciones_comisiones_mensuales');
    }
};