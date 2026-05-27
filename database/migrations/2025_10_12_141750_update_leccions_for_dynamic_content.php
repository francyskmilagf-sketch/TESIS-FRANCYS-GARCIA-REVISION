<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            // Eliminamos los campos fijos
            $table->dropColumn([
                'contenido_1',
                'actividad_1',
                'contenido_2',
                'actividad_2',
            ]);

            // Agregamos los nuevos JSON
            $table->longText('contenidos')->nullable();
            $table->longText('actividades')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            // Revertimos los cambios (por si haces rollback)
            $table->longText('contenido_1')->nullable();
            $table->longText('actividad_1')->nullable();
            $table->longText('contenido_2')->nullable();
            $table->longText('actividad_2')->nullable();
            $table->dropColumn(['contenidos', 'actividades']);
        });
    }
};
