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
        Schema::create('guias', function (Blueprint $table) {
            $table->id();

            // 🔗 Relación con el OVA
            $table->foreignId('ova_id')->constrained()->onDelete('cascade');

            // 📘 Campos básicos de la guía
            $table->string('titulo');
            $table->text('descripcion')->nullable();

            // 🎯 Objetivos de aprendizaje (guardados como texto con saltos de línea)
            $table->text('objetivos')->nullable();

            // 📎 Archivo o material de apoyo (ruta del archivo)
            $table->string('material_apoyo')->nullable();

            // 💾 Control de timestamps
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guias');
    }
};
