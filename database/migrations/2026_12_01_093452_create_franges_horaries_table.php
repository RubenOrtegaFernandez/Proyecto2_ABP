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
        Schema::create('franges_horaries', function (Blueprint $table) {
            $table->id('id_franja');
            $table->unsignedTinyInteger('num_franja')->unique();
            $table->time('hora_inici')->nullable();
            $table->time('hora_final')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('franges_horaries');
    }
};
