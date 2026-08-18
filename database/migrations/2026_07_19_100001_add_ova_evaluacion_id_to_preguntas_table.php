<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('preguntas', function (Blueprint $table) {
            $table->unsignedBigInteger('ova_evaluacion_id')->nullable()->after('autoevaluacion_id');
            $table->foreign('ova_evaluacion_id')->references('id')->on('ova_evaluacions')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('preguntas', function (Blueprint $table) {
            $table->dropForeign(['ova_evaluacion_id']);
            $table->dropColumn('ova_evaluacion_id');
        });
    }
};
