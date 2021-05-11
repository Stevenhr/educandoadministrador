<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblOpcionPregunta extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_opcion_pregunta', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_pregunta')->unsigned()->nullable();
            $table->foreign('i_fk_id_pregunta','foreign_tbl_opcion_pregunta_preguntas')->references('i_pk_id')->on('tbl_preguntas');
            $table->text('tx_descripcion')->nullable();
            $table->integer('i_clasificacion')->nullable();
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
       Schema::table('tbl_opcion_pregunta', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_opcion_pregunta_preguntas');

        });
        Schema::dropIfExists('tbl_opcion_pregunta');
    }
}
