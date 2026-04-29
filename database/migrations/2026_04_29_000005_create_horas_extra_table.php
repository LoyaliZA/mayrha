<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración.
     */
    public function up(): void
    {
        Schema::create('horas_extra', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            
            $table->time('hora_entrada');
            $table->time('hora_salida');
            
            // Cálculos de tiempo (Almacenados para auditoría)
            $table->decimal('total_horas_laboradas', 8, 2);
            $table->decimal('horario_normal_establecido', 8, 2);
            $table->decimal('tiempo_extra_crudo', 8, 2);
            
            // Resultados finales para nómina
            $table->integer('horas_extra_pagar');
            $table->decimal('total_economico_pagar', 10, 2);
            
            $table->text('motivo_jornada_extendida');
            
            // Nota: Se asume que la tabla 'users' también utiliza UUIDs. 
            // Si utiliza ID auto-incremental, esto debe cambiar a foreignId().
            $table->foreignId('supervisor_id')->constrained('users')->onDelete('restrict');
            
            $table->date('fecha_programada_pago')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('horas_extra');
    }
};