<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('memoria_cartas', 'memoria_id')) {
            Schema::table('memoria_cartas', function (Blueprint $table) {
                $table->unsignedBigInteger('memoria_id')->after('id');
                $table->foreign('memoria_id')
                    ->references('id')
                    ->on('memorias')
                    ->onDelete('cascade');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('memoria_cartas') && Schema::hasColumn('memoria_cartas', 'memoria_id')) {
            Schema::table('memoria_cartas', function (Blueprint $table) {
                $table->dropColumn('memoria_id');
            });
        }
    }
};
