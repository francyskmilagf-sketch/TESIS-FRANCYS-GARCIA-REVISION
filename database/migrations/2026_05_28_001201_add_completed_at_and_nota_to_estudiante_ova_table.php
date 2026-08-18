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
        Schema::table('estudiante_ova', function (Blueprint $table) {
            $table->timestamp('completed_at')->nullable()->after('ova_id');
            $table->decimal('nota', 5, 2)->nullable()->after('completed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('estudiante_ova', function (Blueprint $table) {
            $table->dropColumn(['completed_at', 'nota']);
        });
    }
};
