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
        Schema::create('ausencies', function (Blueprint $table) {
            $table->id('id_ausencia');
            $table->foreignId('id_prof')->constrained('profesors', 'id_prof');
            $table->date('data_inici');
            $table->date('data_fi');
            $table->time('hora_inici')->nullable();
            $table->time('hora_fi')->nullable();
            $table->string('motiu')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ausencies');
    }
};
