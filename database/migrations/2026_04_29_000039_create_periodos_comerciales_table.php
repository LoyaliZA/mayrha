<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodos_comerciales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Identificador del ciclo (Ej: "Comisiones Abril 2026")
            $table->string('nombre_periodo', 100)->unique();
            
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            
            $table->foreignUuid('estatus_periodo_id')->constrained('estatus_periodos_comerciales')->onDelete('restrict');
            
            $table->timestamps();
            
            // Índice para optimizar los reportes de ventas por rangos de fecha
            $table->index(['fecha_inicio', 'fecha_fin']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodos_comerciales');
    }
};