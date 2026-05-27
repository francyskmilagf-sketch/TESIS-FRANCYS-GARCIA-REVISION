<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memoria_cartas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('memoria_id')->constrained('memorias')->onDelete('cascade');
            $table->integer('pair_id'); // Identifica pares iguales
            $table->string('contenido'); // Texto o URL de imagen
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memoria_cartas');
    }
};
