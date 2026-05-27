<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            if (Schema::hasColumn('leccions', 'contenidos')) {
                $table->dropColumn('contenidos');
            }
            if (Schema::hasColumn('leccions', 'actividades')) {
                $table->dropColumn('actividades');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            // Opcional: recrear las columnas si quieres revertir
            $table->text('contenidos')->nullable();
            $table->text('actividades')->nullable();
        });
    }
};
