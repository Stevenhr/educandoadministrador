<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblObservacionesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_observaciones', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_asistencia_grupo2')->references('i_pk_id')->on('tbl_grupos');
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_observacion_usu_estudiante')->references('id')->on('tbl_users');
            $table->date('dt_fecha_observacion');
            $table->string('vc_observacion');
            $table->string('vc_acciones');
            $table->string('vc_seguimiento');
            $table->string('vc_resultado');
            $table->string('vc_descargos')->nullable();
            $table->string('vc_compromisos')->nullable();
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
        Schema::table('tbl_observaciones', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_asistencia_grupo2');
            $table->dropForeign('foreign_tbl_observacion_usu_estudiante');
        });
        Schema::dropIfExists('tbl_observaciones');
    }
}
