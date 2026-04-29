<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodos_nominas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Ej: "Q1 Abril 2026"
            $table->string('nombre_periodo', 100)->unique();
            
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            
            // Permite fracciones en caso de que la regla de negocio lo exija (Ej: 15.5 días)
            $table->decimal('dias_oficiales_laborados', 5, 2);
            
            $table->foreignUuid('estatus_periodo_id')->constrained('estatus_periodos_nominas')->onDelete('restrict');
            
            $table->timestamps();
            
            // Índice para búsquedas rápidas de periodos por rangos de fecha
            $table->index(['fecha_inicio', 'fecha_fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodos_nominas');
    }
};