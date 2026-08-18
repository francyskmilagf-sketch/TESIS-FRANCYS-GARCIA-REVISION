<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('glosario_terminos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ova_id')->constrained()->cascadeOnDelete();
            $table->string('termino');
            $table->text('definicion');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('glosario_terminos');
    }
};
