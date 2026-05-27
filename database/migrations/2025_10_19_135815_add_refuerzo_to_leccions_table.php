<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('leccions', function (Blueprint $table) {
            $table->json('refuerzo')->nullable()->after('autoevaluacion');
        });
    }

    public function down()
    {
        Schema::table('leccions', function (Blueprint $table) {
            $table->dropColumn('refuerzo');
        });
    }
};
