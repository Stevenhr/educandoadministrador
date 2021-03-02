<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblComunicadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_comunicados', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_docente')->unsigned()->nullable();
            $table->foreign('i_fk_id_docente','foreign_tbl_comun_usu_docente')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_comun_usu_estudiante')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_acudiente')->unsigned()->nullable();
            $table->foreign('i_fk_id_acudiente','foreign_tbl_comun_usu_acudiente')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_comun_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->text('vc_comunicado')->nullable();
            $table->integer('i_vigencia');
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
        Schema::table('tbl_comunicados', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_comun_usu_docente');
            $table->dropForeign('foreign_tbl_comun_usu_estudiante');
            $table->dropForeign('foreign_tbl_comun_usu_acudiente');
            $table->dropForeign('foreign_tbl_comun_grupo');
        });
        Schema::dropIfExists('tbl_comunicados');
    }
}
