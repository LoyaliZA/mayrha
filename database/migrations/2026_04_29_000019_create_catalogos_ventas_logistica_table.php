<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Catálogo para Módulo 3.2 (Ej: Venta Normal, Venta de Remate)
        Schema::create('categorias_ventas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Catálogo para Módulo 3.5 (Ej: UNIVERSO, FEDEX)
        Schema::create('proveedores_logisticos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores_logisticos');
        Schema::dropIfExists('categorias_ventas');
    }
};