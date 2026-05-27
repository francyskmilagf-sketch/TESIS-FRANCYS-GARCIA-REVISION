<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dragdrop_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('actividad_refuerzo_id')->constrained('actividades_refuerzo')->onDelete('cascade');
            $table->string('texto');
            $table->string('zona');
            $table->string('imagen')->nullable();
            $table->integer('orden')->default(0); // para mantener el orden de las tarjetas
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dragdrop_items');
    }
};
