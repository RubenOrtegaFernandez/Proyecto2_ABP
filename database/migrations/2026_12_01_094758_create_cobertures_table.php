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
        Schema::create('cobertures', function (Blueprint $table) {
            $table->id('id_cob');
            $table->foreignId('id_ausencia')->constrained('ausencies', 'id_ausencia');
            $table->foreignId('id_horari')->constrained('horaris', 'id_horari');
            $table->foreignId('id_prof')->nullable()->constrained('profesors', 'id_prof');
            $table->date('data');
            $table->string('estat')->default('pendent');

            $table->unique(['id_horari', 'data']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cobertures');
    }
};
