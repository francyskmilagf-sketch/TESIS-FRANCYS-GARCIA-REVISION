<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crucigrama_palabras', function (Blueprint $table) {
            $table->id();
            $table->foreignId('crucigrama_id')->constrained('crucigramas')->onDelete('cascade');
            $table->string('palabra');
            $table->text('pista');
            $table->integer('fila_inicio');
            $table->integer('col_inicio');
            $table->enum('direccion', ['horizontal', 'vertical', 'diagonal'])->default('horizontal');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crucigrama_palabras');
    }
};
