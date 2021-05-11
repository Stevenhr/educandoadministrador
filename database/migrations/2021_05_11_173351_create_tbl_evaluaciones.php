<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblEvaluaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_evaluaciones', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_trabajo')->unsigned()->nullable();
            $table->foreign('i_fk_id_trabajo','foreign_tbl_trabajos_evaluaciones')->references('i_pk_id')->on('tbl_trabajos');
            $table->text('tx_descripcion')->nullable();
            $table->date('dt_fecha')->nullable();
            $table->time('t_hora_inicio')->nullable();
            $table->time('t_hora_fin')->nullable();
             $table->integer('i_user_accion')->unsigned()->nullable();
            $table->foreign('i_user_accion','foreign_tbl_evaluaciones_usu')->references('id')->on('tbl_users');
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
        Schema::table('tbl_evaluaciones', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_trabajos_evaluaciones');
            $table->dropForeign('foreign_tbl_evaluaciones_usu');

        });
        Schema::dropIfExists('tbl_evaluaciones');
    }
}
