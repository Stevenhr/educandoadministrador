<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblCalificacionEvaluaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_calificacion_evaluaciones', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_evaluacion')->unsigned()->nullable();
            $table->foreign('i_fk_id_evaluacion','foreign_tbl_calificacion_evaluacion')->references('i_pk_id')->on('tbl_evaluaciones');
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_calificacion_estu')->references('id')->on('tbl_users');
            $table->text('tx_respuestas_estudiante')->nullable();
            $table->integer('i_fk_id_nota')->unsigned()->nullable();
            $table->foreign('i_fk_id_nota','foreign_tbl_calificacion_nota')->references('i_pk_id')->on('tbl_notas');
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
       Schema::table('tbl_calificacion_evaluaciones', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_calificacion_evaluacion');
            $table->dropForeign('foreign_tbl_calificacion_estu');
            $table->dropForeign('foreign_tbl_calificacion_nota');

        });
        Schema::dropIfExists('tbl_calificacion_evaluaciones');
    }
}
