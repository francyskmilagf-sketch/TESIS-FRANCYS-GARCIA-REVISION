<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            if (Schema::hasColumn('leccions', 'juego')) {
                $table->dropColumn('juego');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leccions', function (Blueprint $table) {
            $table->text('juego')->nullable();
        });
    }
};
