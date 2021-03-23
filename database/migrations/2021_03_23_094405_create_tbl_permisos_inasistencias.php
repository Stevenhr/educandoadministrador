<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblPermisosInasistencias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_permisos_inasistencias', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_permisos_estudiante')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_acudiente')->unsigned()->nullable();
            $table->foreign('i_fk_id_acudiente','foreign_tbl_permisos_acudiente')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_docente')->unsigned()->nullable();
            $table->foreign('i_fk_id_docente','foreign_tbl_permisos_docente')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_asignatura')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura','foreign_tbl_permisos_asignatura')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_modulo')->unsigned()->nullable();
            $table->foreign('i_fk_id_modulo','foreign_tbl_permisos_modulo')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_tipo_permiso')->unsigned()->nullable();
            $table->foreign('i_fk_id_tipo_permiso','foreign_tbl_permisos_tipo_permiso')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->date('dt_fecha_permiso')->nullable();
            $table->string('vc_descripcion')->nullable();
            $table->string('vc_evidencia')->nullable();
            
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
            Schema::table('tbl_permisos_inasistencias', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_permisos_estudiante');
            $table->dropForeign('foreign_tbl_permisos_acudiente');
            $table->dropForeign('foreign_tbl_permisos_docente');
            $table->dropForeign('foreign_tbl_permisos_asignatura');
            $table->dropForeign('foreign_tbl_permisos_modulo');
            $table->dropForeign('foreign_tbl_permisos_tipo_permiso');
        });
        Schema::dropIfExists('tbl_permisos_inasistencias');
    }
}
