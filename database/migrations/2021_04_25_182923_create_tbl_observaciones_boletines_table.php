<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblObservacionesBoletinesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_observaciones_boletines', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_observacion_estudiante')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_grado')->unsigned()->nullable();
            $table->foreign('i_fk_id_grado')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_observacion_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->string('vc_year')->nullable(); //vigencia
            $table->text('tx_observacion')->nullable();
            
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
        Schema::dropIfExists('tbl_observaciones_boletines');
    }
}
