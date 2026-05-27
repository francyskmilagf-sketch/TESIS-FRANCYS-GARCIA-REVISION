<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crucigramas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_refuerzo_id')->constrained('actividades_refuerzo')->onDelete('cascade');
            $table->integer('filas')->default(10);
            $table->integer('columnas')->default(10);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crucigramas');
    }
};
