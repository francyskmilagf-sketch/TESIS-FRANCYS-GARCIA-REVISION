<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tipos_actividad', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej: "Drag & Drop", "Crucigrama", "Quiz"
            $table->string('componente'); // Nombre del componente Blade: ej: 'dragdrop'
            $table->text('descripcion')->nullable(); // Descripción general del tipo
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipos_actividad');
    }
};
