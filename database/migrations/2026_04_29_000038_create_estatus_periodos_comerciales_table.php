<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Catálogo para Módulo 5.1 (Ej: En Curso, En Revisión, Liquidado)
        Schema::create('estatus_periodos_comerciales', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre_estatus', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estatus_periodos_comerciales');
    }
};