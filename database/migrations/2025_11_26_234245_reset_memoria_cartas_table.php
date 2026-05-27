<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('memoria_cartas');

        Schema::create('memoria_cartas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('memoria_id')->nullable();
            $table->string('contenido');
            $table->unsignedBigInteger('pair_id')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memoria_cartas');
    }
};
