<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('preguntas', function (Blueprint $table) {
            $table->unsignedBigInteger('autoevaluacion_id')->nullable()->change();  // Hacerlo nullable
        });
    }

    public function down(): void
    {
        Schema::table('preguntas', function (Blueprint $table) {
            $table->unsignedBigInteger('autoevaluacion_id')->nullable(false)->change();  // Restablecer a no nullable
        });
    }
};
