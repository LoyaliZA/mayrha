<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metas_bonos_remate', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Desglose del periodo para facilitar consultas (Ej: Mes 12, Año 2026)
            $table->tinyInteger('periodo_mes');
            $table->year('periodo_anio');
            
            $table->foreignUuid('departamento_id')->constrained('departamentos')->onDelete('restrict');
            
            $table->decimal('monto_minimo_requerido', 10, 2);
            // Porcentaje (Ej: 5.00 significa 5%)
            $table->decimal('porcentaje_bono_extraordinario', 5, 2);
            
            $table->timestamps();
            
            // Integridad: Un departamento solo puede tener una meta por mes.
            $table->unique(['periodo_mes', 'periodo_anio', 'departamento_id'], 'uq_meta_periodo_depto');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metas_bonos_remate');
    }
};