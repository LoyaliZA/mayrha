<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comportamientos_incidencias', function (Blueprint $table) {
            $table->uuid('id')->primary();
            // Ej: "Cobro Fijo", "Costo Producto", "Precio Venta", "Cancelación Bono"
            $table->string('nombre', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comportamientos_incidencias');
    }
};