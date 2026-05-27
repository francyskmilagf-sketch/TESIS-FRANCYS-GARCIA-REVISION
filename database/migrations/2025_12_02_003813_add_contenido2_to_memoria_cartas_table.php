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
        Schema::table('memoria_cartas', function (Blueprint $table) {
            $table->text('contenido_2')->nullable()->after('contenido');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('memoria_cartas', function (Blueprint $table) {
            $table->dropColumn('contenido_2');
        });
    }
};
