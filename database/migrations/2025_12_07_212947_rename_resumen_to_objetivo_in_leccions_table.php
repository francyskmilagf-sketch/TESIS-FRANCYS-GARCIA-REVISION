<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            if (Schema::hasColumn('leccions', 'resumen')) {
                $table->renameColumn('resumen', 'objetivo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            if (Schema::hasColumn('leccions', 'objetivo')) {
                $table->renameColumn('objetivo', 'resumen');
            }
        });
    }
};
