<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Catálogo 1: Origen de Deducción (Nómina, Comisiones)
        Schema::create('origenes_deducciones', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Catálogo 2: Estatus del Cobro (Pendiente Nómina, Aplicado)
        Schema::create('estatus_cobros', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Catálogo 3: Modalidades de Deducción (Fija, Única vez)
        Schema::create('modalidades_deducciones', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 50)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modalidades_deducciones');
        Schema::dropIfExists('estatus_cobros');
        Schema::dropIfExists('origenes_deducciones');
    }
};