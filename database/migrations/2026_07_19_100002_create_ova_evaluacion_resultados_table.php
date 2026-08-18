<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ova_evaluacion_resultados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('ova_evaluacion_id')->constrained('ova_evaluacions')->onDelete('cascade');
            $table->decimal('puntaje', 5, 2)->nullable();
            $table->decimal('total', 5, 2)->nullable();
            $table->timestamp('fecha')->useCurrent();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ova_evaluacion_resultados');
    }
};
