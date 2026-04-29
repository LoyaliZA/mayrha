<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarifas_procesamiento_administrativo', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('tipo_documento_id')->constrained('tipos_documentos_administrativos')->onDelete('restrict');
            
            $table->decimal('tarifa_base_partida', 10, 2);
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // Integridad: Un tipo de documento no debería tener múltiples tarifas activas simultáneas.
            $table->unique('tipo_documento_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarifas_procesamiento_administrativo');
    }
};