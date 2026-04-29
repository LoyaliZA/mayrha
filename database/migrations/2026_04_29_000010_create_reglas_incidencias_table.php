<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reglas_incidencias', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('concepto_incidencia', 150);
            
            $table->foreignUuid('comportamiento_id')->constrained('comportamientos_incidencias')->onDelete('restrict');
            
            // Campos dinámicos condicionados por la lógica de negocio
            $table->decimal('monto_fijo_configurado', 10, 2)->nullable();
            $table->foreignUuid('bono_a_cancelar_id')->nullable()->constrained('tipos_bonos')->onDelete('restrict');
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reglas_incidencias');
    }
};