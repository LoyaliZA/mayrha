<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tarifas_proveedores_logisticos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('proveedor_id')->constrained('proveedores_logisticos')->onDelete('restrict');
            
            $table->decimal('tarifa_por_caja', 10, 2);
            
            // Control lógico de tarifa por defecto. 
            // Nota arquitectónica: Laravel se encargará de asegurar que solo un registro tenga 'true'
            // en este campo utilizando un evento 'saving' o en el Service correspondiente.
            $table->boolean('es_tarifa_por_defecto')->default(false);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tarifas_proveedores_logisticos');
    }
};