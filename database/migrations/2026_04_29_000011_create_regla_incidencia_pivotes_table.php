<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tabla Pivote: Departamentos Autorizados (Visibilidad)
        Schema::create('regla_incidencia_departamento', function (Blueprint $table) {
            $table->foreignUuid('regla_incidencia_id')->constrained('reglas_incidencias')->onDelete('cascade');
            $table->foreignUuid('departamento_id')->constrained('departamentos')->onDelete('cascade');
            
            // Llave primaria compuesta para evitar registros duplicados
            $table->primary(['regla_incidencia_id', 'departamento_id'], 'regla_depto_primary');
        });

        // Tabla Pivote: Áreas Autorizadas (Visibilidad micro)
        Schema::create('regla_incidencia_area', function (Blueprint $table) {
            $table->foreignUuid('regla_incidencia_id')->constrained('reglas_incidencias')->onDelete('cascade');
            $table->foreignUuid('area_id')->constrained('areas')->onDelete('cascade');
            
            // Llave primaria compuesta
            $table->primary(['regla_incidencia_id', 'area_id'], 'regla_area_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regla_incidencia_area');
        Schema::dropIfExists('regla_incidencia_departamento');
    }
};