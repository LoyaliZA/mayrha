<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('niveles_premios_cajas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Relación Padre-Hijo con eliminación en cascada.
            // Si el esquema maestro se borra, sus escalones también deben desaparecer.
            $table->foreignUuid('esquema_caja_id')->constrained('esquemas_comisiones_cajas')->onDelete('cascade');
            
            // Barrera a superar
            $table->decimal('cobro_minimo', 12, 2);
            
            // Recompensa otorgada al superar la barrera
            $table->decimal('premio_economico', 10, 2);
            
            $table->timestamps();
            
            // Optimización: Un mismo esquema no debe tener dos niveles con el mismo cobro mínimo.
            $table->unique(['esquema_caja_id', 'cobro_minimo'], 'uq_esquema_cobro_minimo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('niveles_premios_cajas');
    }
};