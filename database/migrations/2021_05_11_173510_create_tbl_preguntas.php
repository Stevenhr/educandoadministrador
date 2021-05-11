<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblPreguntas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_preguntas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_evaluacion')->unsigned()->nullable();
            $table->foreign('i_fk_id_evaluacion','foreign_tbl_preguntas_evaluaciones')->references('i_pk_id')->on('tbl_evaluaciones');
            $table->text('tx_pregunta')->nullable();
            $table->text('tx_descripcion')->nullable();
            $table->integer('i_fk_id_tipo')->unsigned()->nullable();
            $table->foreign('i_fk_id_tipo','foreign_tbl_preguntas_tipo')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_estado')->nullable();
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
        Schema::table('tbl_preguntas', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_preguntas_evaluaciones');
            $table->dropForeign('foreign_tbl_preguntas_tipo');

        });
        Schema::dropIfExists('tbl_preguntas');
    }
}
