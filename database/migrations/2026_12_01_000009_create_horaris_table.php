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
        Schema::create('horaris', function (Blueprint $table) {
            $table->id('id_horari');
            $table->foreignId('id_curs')->constrained('cursos', 'id_curs');
            $table->foreignId('id_prof')->constrained('profesors', 'id_prof');
            $table->foreignId('id_etapa')->nullable()->constrained('etapes_educatives', 'id_etapa');
            $table->foreignId('id_grup')->nullable()->constrained('grups', 'id_grup');            
            $table->foreignId('id_asig')->constrained('asignatures', 'id_asig');
            $table->foreignId('id_aula')->nullable()->constrained('aules', 'id_aula');
            $table->foreignId('id_franja')->constrained('franges_horaries', 'id_franja');
            $table->unsignedTinyInteger('dia_setmana');
            $table->string('tipus');

            $table->unique(['id_curs', 'id_prof', 'id_grup', 'id_franja', 'dia_setmana', 'id_asig'], 'horaris_unic');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('horaris');
    }
};
