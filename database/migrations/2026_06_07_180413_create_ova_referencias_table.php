<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ova_referencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ova_id')->constrained()->cascadeOnDelete();
            $table->string('tipo_fuente');
            $table->text('referencia_apa');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ova_referencias');
    }
};
