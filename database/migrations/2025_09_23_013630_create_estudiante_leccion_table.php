<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('estudiante_leccion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('leccion_id')->constrained()->onDelete('cascade');
            $table->timestamp('completed_at')->nullable(); // fecha de completado
            $table->decimal('nota', 5, 2)->nullable(); // calificación de la lección
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estudiante_leccion');
    }
};
