<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Catálogo implícito de Roles (Ej: Auxiliar PDV, Auxiliar Admin)
        Schema::create('roles_sistema', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre_rol', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Tabla de Configuración de Recompensas
        Schema::create('recompensas_deteccion_errores', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relación con el concepto de incidencia (Creado en la migración 000010)
            $table->foreignUuid('regla_incidencia_id')->constrained('reglas_incidencias')->onDelete('restrict');
            
            $table->decimal('monto_recompensa', 10, 2);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // Integridad: Una incidencia solo puede tener una recompensa activa configurada
            $table->unique('regla_incidencia_id');
        });

        // 3. Tabla Pivote para la Matriz de Permisos
        Schema::create('recompensa_deteccion_rol', function (Blueprint $table) {
            $table->foreignUuid('recompensa_id')->constrained('recompensas_deteccion_errores')->onDelete('cascade');
            $table->foreignUuid('rol_id')->constrained('roles_sistema')->onDelete('cascade');
            
            $table->primary(['recompensa_id', 'rol_id'], 'pk_recompensa_rol');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recompensa_deteccion_rol');
        Schema::dropIfExists('recompensas_deteccion_errores');
        Schema::dropIfExists('roles_sistema');
    }
};