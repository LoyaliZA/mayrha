<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recepciones_desempaques', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('fecha_recepcion')->index();
            
            $table->integer('numero_total_cajas');
            
            $table->foreignUuid('paqueteria_origen_id')->constrained('paqueterias_origen')->onDelete('restrict');
            $table->string('ultimos_digitos_guia', 20)->index();
            
            // Relaciones a los catálogos del módulo 3.5
            $table->foreignUuid('proveedor_logistico_id')->constrained('proveedores_logisticos')->onDelete('restrict');
            $table->foreignUuid('tarifa_aplicada_id')->constrained('tarifas_proveedores_logisticos')->onDelete('restrict');
            
            // Bolsa total generada por la guía
            $table->decimal('monto_total_comision', 10, 2);
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recepciones_desempaques');
    }
};