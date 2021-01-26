<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblGrupoAsignatura extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('tbl_grupo_asignatura', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_asignatura')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura','foreign_association_grado_asignatura')->references('i_pk_id')->on('tbl_asignaturas');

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
         Schema::table('tbl_grupo_asignatura', function(Blueprint $table)
        {
            $table->dropForeign('foreign_association_grado_asignatura');
        });
        Schema::dropIfExists('tbl_grupo_asignatura');
    }
}
