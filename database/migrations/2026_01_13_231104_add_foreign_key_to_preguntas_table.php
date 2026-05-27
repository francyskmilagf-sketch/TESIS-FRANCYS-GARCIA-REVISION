<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('preguntas', function (Blueprint $table) {
            if (! Schema::hasColumn('preguntas', 'actividad_refuerzo_id')) {
                $table->unsignedBigInteger('actividad_refuerzo_id')->nullable()->after('id');
            }

            $table->foreign('actividad_refuerzo_id')
                ->references('id')
                ->on('actividades_refuerzo')
                ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('preguntas', function (Blueprint $table) {
            $table->dropForeign(['actividad_refuerzo_id']);
        });
    }
};
