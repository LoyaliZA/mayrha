<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes_incidencias', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('fecha_evento');
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('regla_incidencia_id')->constrained('reglas_incidencias')->onDelete('restrict');
            
            // Referencia al catálogo externo de productos. Se indexa para búsquedas rápidas.
            $table->string('producto_sku', 50)->nullable()->index();
            
            // Cálculos Financieros Almacenados
            $table->decimal('monto_deduccion_base', 10, 2);
            $table->decimal('factor_multiplicador', 8, 2)->default(1.00);
            $table->decimal('total_calculado_parcial', 10, 2);
            $table->decimal('monto_total_final_deducir', 10, 2);
            
            $table->text('descripcion_detallada');
            
            // Autorías y Controles de Estado
            $table->foreignId('auditor_id')->constrained('users')->onDelete('restrict');
            $table->foreignUuid('origen_deduccion_id')->constrained('origenes_deducciones')->onDelete('restrict');
            $table->foreignUuid('estatus_cobro_id')->constrained('estatus_cobros')->onDelete('restrict');
            
            $table->date('fecha_aplicacion_deduccion')->nullable();
            
            // Almacenamiento de rutas (Storage) para firmas digitales
            $table->string('firma_gerente_path')->nullable();
            $table->string('firma_colaborador_path')->nullable();
            
            $table->timestamps();
            
            // Índices de optimización para filtros comunes en reportes
            $table->index('fecha_evento');
            $table->index(['colaborador_id', 'estatus_cobro_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes_incidencias');
    }
};