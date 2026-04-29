<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('esquemas_comisiones_cajas', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            // Nombre descriptivo para identificar el esquema en la interfaz
            $table->string('nombre_esquema', 100)->unique();
            
            // Tolerancias y castigos (Admiten valores negativos por defecto en MySQL)
            $table->decimal('diferencia_negativa_maxima', 10, 2);
            $table->decimal('diferencia_positiva_maxima', 10, 2);
            $table->decimal('limite_castigo_economico', 10, 2);
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('esquemas_comisiones_cajas');
    }
};