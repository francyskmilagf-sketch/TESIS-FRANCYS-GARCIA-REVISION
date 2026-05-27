<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lecciones', function (Blueprint $table) {
            // 🔁 Renombramos la columna 'resumen' a 'objetivo'
            if (Schema::hasColumn('lecciones', 'resumen')) {
                $table->renameColumn('resumen', 'objetivo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('lecciones', function (Blueprint $table) {
            // 🔁 Revertir el cambio si se hace rollback
            if (Schema::hasColumn('lecciones', 'objetivo')) {
                $table->renameColumn('objetivo', 'resumen');
            }
        });
    }
};
