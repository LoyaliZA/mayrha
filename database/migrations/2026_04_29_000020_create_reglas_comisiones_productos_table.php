<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reglas_comisiones_productos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relación lógica al SKU. Se indexa para velocidad, pero sin restricción FK física.
            $table->unsignedBigInteger('sku')->index();
            
            // Especifica qué departamento cobra esta regla.
            $table->foreignUuid('departamento_id')->constrained('departamentos')->onDelete('restrict');
            
            $table->decimal('monto_comision', 10, 2);
            
            // Permite apagar la promoción sin borrar el registro.
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // Integridad: Un departamento no puede tener dos reglas activas sobre el mismo SKU.
            // Nota: La validación de 'is_active' se manejará en el backend (FormRequests).
            $table->index(['sku', 'departamento_id'], 'idx_sku_departamento');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reglas_comisiones_productos');
    }
};