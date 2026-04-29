<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cortes_cajas_operativos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('fecha_operacion')->index();
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            
            // Montos de entrada de dinero
            $table->decimal('monto_cobrado_wizerp', 12, 2);
            $table->decimal('monto_cobrado_alterno', 12, 2);
            $table->decimal('monto_cobrado_remate', 12, 2);
            $table->decimal('corte_total_diario', 12, 2);
            
            // Diferencias registradas (Positivas o Negativas)
            $table->decimal('diferencia_wizerp', 10, 2);
            $table->decimal('diferencia_alterna', 10, 2);
            $table->decimal('diferencia_remate', 10, 2);
            $table->decimal('diferencia_total_diaria', 10, 2);
            
            // Monto resultante tras aplicar el motor de reglas (Puede ser negativo)
            $table->decimal('comision_neta_generada', 10, 2);
            
            $table->text('observaciones')->nullable();
            
            // Control de consolidación quincenal
            $table->date('fecha_pago_quincenal')->nullable()->index();
            
            $table->timestamps();
            
            // Índice de optimización para el módulo 3.13
            $table->index(['colaborador_id', 'fecha_pago_quincenal'], 'idx_colaborador_pago_caja');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cortes_cajas_operativos');
    }
};