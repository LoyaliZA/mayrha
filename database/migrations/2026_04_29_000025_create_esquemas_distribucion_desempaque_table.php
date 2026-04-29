<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('esquemas_distribucion_desempaque', function (Blueprint $table) {
            $table->uuid('id')->primary();
            
            $table->foreignUuid('colaborador_id')->constrained('colaboradores')->onDelete('restrict');
            
            // Precisión (5, 4) permite almacenar multiplicadores exactos (Ej: 0.6000 para 60%)
            $table->decimal('porcentaje_asignacion', 5, 4);
            
            $table->boolean('is_active')->default(true);
            
            $table->timestamps();
            
            // Un colaborador no debería tener dos esquemas de porcentaje al mismo tiempo
            $table->unique('colaborador_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('esquemas_distribucion_desempaque');
    }
};