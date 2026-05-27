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
        if (! Schema::hasTable('actividades_refuerzo')) {
            Schema::create('actividades_refuerzo', function (Blueprint $table) {
                $table->id();
                $table->foreignId('leccion_id')->constrained()->onDelete('cascade');
                $table->string('titulo');
                $table->string('subtipo'); // dragdrop, sopa, crucigrama, memoria, quiz
                $table->text('instrucciones')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades_refuerzo');
    }
};
