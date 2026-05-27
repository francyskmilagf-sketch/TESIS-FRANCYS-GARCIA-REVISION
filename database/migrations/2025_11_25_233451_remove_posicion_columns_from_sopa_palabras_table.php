<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sopa_palabras', function (Blueprint $table) {
            if (Schema::hasColumn('sopa_palabras', 'direccion')) {
                $table->dropColumn('direccion');
            }
            if (Schema::hasColumn('sopa_palabras', 'fila_inicio')) {
                $table->dropColumn('fila_inicio');
            }
            if (Schema::hasColumn('sopa_palabras', 'columna_inicio')) {
                $table->dropColumn('columna_inicio');
            }
        });
    }

    public function down(): void
    {
        Schema::table('sopa_palabras', function (Blueprint $table) {
            $table->string('direccion')->nullable();
            $table->integer('fila_inicio')->default(0);
            $table->integer('columna_inicio')->default(0);
        });
    }
};
