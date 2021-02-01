<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblHorariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_horarios', function (Blueprint $table) {

            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_horario_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->integer('i_fk_id_asignatura_lun')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura_lun','foreign_tbl_horario_asignatura_lun')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_asignatura_mar')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura_mar','foreign_tbl_horario_asignatura_mar')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_asignatura_mier')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura_mier','foreign_tbl_horario_asignatura_mier')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_asignatura_jue')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura_jue','foreign_tbl_horario_asignatura_jue')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_asignatura_vie')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura_vie','foreign_tbl_horario_asignatura_vie')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_hora_ini')->unsigned()->nullable();
            $table->foreign('i_fk_id_hora_ini')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_hora_fin')->unsigned()->nullable();
            $table->foreign('i_fk_id_hora_fin')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_vigencia');
            $table->integer('i_estado');


            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_horarios');
    }
}
