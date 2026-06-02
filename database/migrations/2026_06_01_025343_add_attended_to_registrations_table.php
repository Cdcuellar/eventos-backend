<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Incorporación del campo attended.
     *
     * Agrega un indicador para saber si el participante
     * asistió al evento.
     */
   public function up(): void
    {
        Schema::table('registrations', function ($table) {

            $table->boolean('attended')
                ->default(false);

        });
    }

    public function down(): void
    {
        Schema::table('registrations', function ($table) {

            $table->dropColumn('attended');

        });
    }
};
