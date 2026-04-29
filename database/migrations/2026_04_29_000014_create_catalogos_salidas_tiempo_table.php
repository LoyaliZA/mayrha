<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta la migración agrupando catálogos de estructura simple.
     */
    public function up(): void
    {
        // Catálogo para Módulo 1.8 (Ej: Salida Personal, Trámite, Cita Médica)
        Schema::create('motivos_salidas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Catálogo para Módulo 1.11 (Ej: Activa, Saldada)
        Schema::create('estatus_deudas_tiempo', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('estatus_deudas_tiempo');
        Schema::dropIfExists('motivos_salidas');
    }
};