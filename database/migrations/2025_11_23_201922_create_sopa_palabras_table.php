<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sopa_palabras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sopa_id')->constrained('sopas_de_letras')->onDelete('cascade');
            $table->string('palabra');
            $table->string('direccion'); // "H", "V" o "D" (diagonal)
            $table->integer('fila_inicio');
            $table->integer('columna_inicio');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sopa_palabras');
    }
};
