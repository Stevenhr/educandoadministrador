<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblTrabajos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_trabajos', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_trabajos_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->integer('i_fk_id_asignatura')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura','foreign_tbl_trabajos_asignatura')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_tema')->unsigned()->nullable();
            $table->integer('i_fk_id_usu_accion')->unsigned()->nullable();
            $table->foreign('i_fk_id_usu_accion','foreign_tbl_trabajos_a_usu_accion')->references('id')->on('tbl_users');
            $table->string('vc_tarea');
            $table->text('tx_observacion')->nullable();
            $table->date('dt_fecha_entrega');
            $table->integer('i_calificacion')->nullable();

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
         Schema::table('tbl_trabajos', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_trabajos_grupo');
            $table->dropForeign('oreign_tbl_trabajos_asignatura');
            $table->dropForeign('foreign_tbl_trabajos_a_usu_accion');
        });
        Schema::dropIfExists('tbl_trabajos');
    }
}
