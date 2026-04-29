<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Catálogo para Módulo 3.7 (Ej: DHL, Estafeta, T.G.)
        Schema::create('paqueterias_origen', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Catálogo para Módulo 3.9 (Ej: Facturas, Notas Internas)
        Schema::create('tipos_documentos_administrativos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('nombre', 100)->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipos_documentos_administrativos');
        Schema::dropIfExists('paqueterias_origen');
    }
};