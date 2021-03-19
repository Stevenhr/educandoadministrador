<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblLogros extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_logros', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grado')->unsigned()->nullable();
            $table->foreign('i_fk_id_grado','foreign_tbl_logros_grado')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_asignatura')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura','foreign_tbl_logros_asignatura')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_modulo')->unsigned()->nullable();
            $table->foreign('i_fk_id_modulo','foreign_tbl_logros_modulo')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_vigencia')->unsigned()->nullable();
            $table->foreign('i_fk_id_vigencia','foreign_tbl_logros_vigencia')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_user_accion')->unsigned()->nullable();
            $table->foreign('i_fk_id_user_accion','foreign_tbl_logros_usu_estudiante')->references('id')->on('tbl_users');
            $table->text('tx_logro')->nullable();
            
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
        Schema::table('tbl_logros', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_logros_grado');
            $table->dropForeign('foreign_tbl_logros_asignatura');
            $table->dropForeign('foreign_tbl_logros_modulo');
            $table->dropForeign('foreign_tbl_logros_vigencia');
            $table->dropForeign('foreign_tbl_logros_usu_estudiante');
        });
        Schema::dropIfExists('tbl_logros');
    }
}
