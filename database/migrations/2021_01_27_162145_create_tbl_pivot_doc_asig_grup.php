<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblPivotDocAsigGrup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asignatura_docente_grupo', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_association_doc_asig_grado')->references('i_pk_id')->on('tbl_grupos');
            $table->integer('i_fk_id_asignatura')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura','foreign_association_doc_gra_asignatura')->references('i_pk_id')->on('tbl_asignaturas');
            $table->integer('i_fk_id_docente')->unsigned()->nullable();
            $table->foreign('i_fk_id_docente','foreign_association_grad_asig_docente')->references('id')->on('tbl_users');
            $table->integer('i_ihs')->unsigned()->nullable();
            $table->integer('i_porcentaje')->unsigned()->nullable();
            $table->integer('i_fk_id_usu_accion')->unsigned()->nullable();
            $table->foreign('i_fk_id_usu_accion','f_a_usu_acci_asignatura_docente_grupo')->references('id')->on('tbl_users');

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
         Schema::table('tbl_asignatura_docente_grupo', function(Blueprint $table)
        {
            $table->dropForeign('foreign_association_doc_asig_grado');
            $table->dropForeign('foreign_association_doc_gra_asignatura');
            $table->dropForeign('foreign_association_grad_asig_docente');
            $table->dropForeign('f_a_usu_acci_asignatura_docente_grupo');
        });
        Schema::dropIfExists('tbl_asignatura_docente_grupo');
    }
}
