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
        Schema::create('productos_maestro', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Indexado de forma individual para búsquedas por sucursal
            $table->string('almacen', 100)->index();
            
            // BIGINT sin signo para códigos de gran volumen (códigos de barras/EAN)
            $table->unsignedBigInteger('sku')->index();
            
            $table->text('descripcion_comercial');
            
            // Restricción: No se puede eliminar una categoría si hay productos asignados a ella
            $table->foreignUuid('categoria_id')->constrained('categorias_productos')->onDelete('restrict');
            
            $table->integer('existencia_fisica_actual');
            
            // Valores financieros con precisión estándar
            $table->decimal('costo_adquisicion', 10, 2);
            $table->decimal('precio_venta_publico', 10, 2);
            
            $table->timestamps();
            
            // Índice compuesto estratégico.
            // Optimiza consultas del tipo: SELECT * WHERE almacen = 'X' AND sku = 'Y'
            $table->index(['almacen', 'sku'], 'idx_almacen_sku');
        });
    }

    /**
     * Revierte la migración.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos_maestro');
    }
};