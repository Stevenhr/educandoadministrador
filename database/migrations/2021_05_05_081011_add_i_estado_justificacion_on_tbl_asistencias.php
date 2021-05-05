<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIEstadoJustificacionOnTblAsistencias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::table('tbl_asistencias', function (Blueprint $table) {
            $table->integer('i_estado_justificacion')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_asistencias', function (Blueprint $table) {
            $table->dropColumn('i_estado_justificacion'); 
        }); 
    }
}
