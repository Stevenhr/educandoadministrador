<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblAsigDocGrupoIEstadoTemporal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_asignatura_docente_grupo', function (Blueprint $table) {

            $table->integer('i_estado_temp')->unsigned()->nullable()->default(0);
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_asignatura_docente_grupo', function (Blueprint $table)
        {
             $table->dropColumn('i_estado_temp');
        });
    }
}
