<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('repositorio_archivos', function (Blueprint $table) {
            $table->integer('descargas')->default(0)->after('peso_bytes');
        });
    }

    public function down(): void
    {
        Schema::table('repositorio_archivos', function (Blueprint $table) {
            $table->dropColumn('descargas');
        });
    }
};
