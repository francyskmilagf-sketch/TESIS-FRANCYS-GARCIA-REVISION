<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ova_evaluacions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ova_id')->constrained()->onDelete('cascade');
            $table->enum('tipo', ['pre', 'post']);
            $table->string('titulo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ova_evaluacions');
    }
};
