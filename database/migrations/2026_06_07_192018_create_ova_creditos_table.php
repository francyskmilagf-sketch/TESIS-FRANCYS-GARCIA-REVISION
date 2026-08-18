<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ova_creditos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ova_id')->constrained()->cascadeOnDelete();
            $table->year('anio_produccion');
            $table->string('derechos_reservados')->default('Universidad de Oriente');
            $table->string('tesista')->nullable();
            $table->string('asesor_academico')->nullable();
            $table->string('asesor_contenido')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ova_creditos');
    }
};
