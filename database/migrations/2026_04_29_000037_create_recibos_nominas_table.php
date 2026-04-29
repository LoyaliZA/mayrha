<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recibos_nominas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relación con el periodo de pago
            $table->foreignUuid('periodo_nomina_id')->constrained('periodos_nominas')->onDelete('restrict');
            
            // Snapshot Estructural: A quién, dónde y en qué área estaba al momento de pagarle.
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('departamento_id')->constrained('departamentos')->onDelete('restrict');
            $table->foreignUuid('area_id')->constrained('areas')->onDelete('restrict');
            
            // Snapshot Financiero Diario (Se copian los valores desde el perfil del colaborador)
            $table->decimal('salario_diario_congelado', 10, 2);
            $table->decimal('bono_desempeno_diario_congelado', 10, 2);
            $table->decimal('bono_puntualidad_diario_congelado', 10, 2);
            
            // Multiplicador del periodo (Puede variar si el colaborador entró a mitad de quincena)
            $table->decimal('dias_laborados_reales', 5, 2);
            
            // Totales de Percepciones Base (Resultado de cálculos procesados en Laravel)
            $table->decimal('sueldo_base_periodo', 10, 2);
            $table->decimal('bono_desempeno_periodo', 10, 2);
            $table->decimal('bono_puntualidad_periodo', 10, 2);
            
            // Inyecciones Externas Consolidadas
            $table->decimal('comisiones_caja', 10, 2)->default(0.00);
            $table->decimal('ingresos_horas_extra', 10, 2)->default(0.00);
            
            // Deducciones Consolidadas
            $table->decimal('deducciones_incidencias', 10, 2)->default(0.00);
            $table->decimal('deducciones_generales', 10, 2)->default(0.00);
            
            $table->text('observaciones')->nullable();
            
            // Resultado Final Redondeado. Se define como decimal(10,2) para mantener el formato moneda, 
            // aunque el valor interno se inserte como entero (Ej: 4500.00).
            $table->decimal('gran_total_neto_pagar', 10, 2);
            
            $table->timestamps();
            
            // Prevención de Doble Pago: A nivel base de datos bloqueamos que un mismo 
            // colaborador tenga dos recibos de nómina generados en la misma quincena.
            $table->unique(['periodo_nomina_id', 'colaborador_id'], 'uq_recibo_colaborador_periodo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recibos_nominas');
    }
};