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
        Schema::table('ovas', function (Blueprint $table) {
            $table->string('carrera')->nullable()->after('descripcion');
            $table->string('programa_academico')->nullable()->after('carrera');
            $table->string('codigo_asignatura')->nullable()->after('programa_academico');
            $table->integer('semestre')->nullable()->after('codigo_asignatura');
        });
    }

    public function down(): void
    {
        Schema::table('ovas', function (Blueprint $table) {
            $table->dropColumn(['carrera', 'programa_academico', 'codigo_asignatura', 'semestre']);
        });
    }
};
