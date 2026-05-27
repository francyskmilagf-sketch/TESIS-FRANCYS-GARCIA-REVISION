<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('h5p_contents', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('parameters'); // JSON del contenido
            $table->timestamps();
        });

        Schema::create('h5p_libraries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('version');
            $table->string('runnable')->default('1');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('h5p_tables');
    }
};
