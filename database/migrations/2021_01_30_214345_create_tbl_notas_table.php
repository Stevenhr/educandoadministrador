<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblNotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_notas', function (Blueprint $table) {

            $table->increments('i_pk_id');
            $table->integer('i_fk_id_trabajo')->unsigned()->nullable();
            $table->foreign('i_fk_id_trabajo','foreign_tbl_trabajos_notas')->references('i_pk_id')->on('tbl_trabajos');
            $table->integer('i_fk_id_usu_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_usu_estudiante','foreign_tbl_notas_a_usu_estudi')->references('id')->on('tbl_users');
            $table->text('tx_evidencia');
            $table->text('tx_observacion')->nullable();
            $table->integer('i_calificacion')->nullable();
            $table->date('dt_fecha_entrega');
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
        Schema::table('tbl_trabajos', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_trabajos_notas');
            $table->dropForeign('foreign_tbl_notas_a_usu_estudi');
        });
        Schema::dropIfExists('tbl_notas');
    }
}
