<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas_operativas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('fecha_transaccion')->index();
            $table->string('folio_ticket', 50)->index();
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            $table->foreignUuid('categoria_venta_id')->constrained('categorias_ventas')->onDelete('restrict');
            
            // Identificador de producto vendido.
            $table->unsignedBigInteger('sku')->index();
            
            $table->integer('cantidad_vendida');
            
            // Monto bruto para conteo de metas.
            $table->decimal('monto_venta_ticket', 10, 2);
            
            // Comisiones congeladas históricamente en el momento de la venta.
            $table->decimal('comision_unitaria_aplicada', 10, 2);
            $table->decimal('comision_total_generada_parcial', 10, 2);
            
            // Control de liquidación. Null = Pendiente de pago.
            $table->date('fecha_pago_comision')->nullable()->index();
            
            $table->timestamps();
            
            // Índice de optimización para el servicio Consolidador 3.4
            $table->index(['colaborador_id', 'fecha_pago_comision'], 'idx_colaborador_pago');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas_operativas');
    }
};