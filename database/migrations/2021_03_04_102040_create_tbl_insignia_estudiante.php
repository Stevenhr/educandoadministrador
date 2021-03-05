<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblInsigniaEstudiante extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_insignia_estudiante', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_insignia_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->integer('i_fk_id_asignatura')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura','foreign_tbl_insignia_asignatura')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_insignia_usu_estudiante')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_docente')->unsigned()->nullable();
            $table->foreign('i_fk_id_docente','foreign_tbl_insignia_usu_docente')->references('id')->on('tbl_users');
            $table->date('dt_fecha_asignacion_insignia');
            $table->string('vc_insignias')->nullable();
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
          Schema::table('tbl_insignia_estudiante', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_insignia_grupo');
            $table->dropForeign('foreign_tbl_insignia_asignatura');
            $table->dropForeign('foreign_tbl_insignia_usu_estudiante');
            $table->dropForeign('foreign_tbl_insignia_usu_docente');
        });
        Schema::dropIfExists('tbl_insignia_estudiante');
    }
}
