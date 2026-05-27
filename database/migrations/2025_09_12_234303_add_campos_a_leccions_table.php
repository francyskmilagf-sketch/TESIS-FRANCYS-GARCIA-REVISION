<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            // renombramos contenido -> resumen
            $table->renameColumn('contenido', 'resumen');

            // agregamos los nuevos campos
            $table->text('introduccion')->nullable();
            $table->longText('contenido_1')->nullable();
            $table->longText('actividad_1')->nullable();
            $table->longText('contenido_2')->nullable();
            $table->longText('actividad_2')->nullable();
            $table->longText('juego')->nullable();
            $table->longText('autoevaluacion')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            // revertimos cambios
            $table->renameColumn('resumen', 'contenido');

            $table->dropColumn([
                'introduccion',
                'contenido_1',
                'actividad_1',
                'contenido_2',
                'actividad_2',
                'juego',
                'autoevaluacion',
            ]);
        });
    }
};
