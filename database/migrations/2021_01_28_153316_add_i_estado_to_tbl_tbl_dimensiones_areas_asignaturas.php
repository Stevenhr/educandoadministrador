<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIEstadoToTblTblDimensionesAreasAsignaturas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_dimensiones_areas_asignaturas', function (Blueprint $table) {
            $table->integer('i_fk_id_usu_accion')->unsigned()->nullable();
            $table->foreign('i_fk_id_usu_accion','f_a_usu_acci_asignatura_area')->references('id')->on('tbl_users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_dimensiones_areas_asignaturas', function (Blueprint $table) {
            $table->dropForeign('f_a_usu_acci_asignatura_area');
            $table->dropColumn('i_fk_id_user'); 
        }); 
    }
}
