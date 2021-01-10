<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblFinanConceptosGasto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
          Schema::create('tbl_finan_conceptos_gasto', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->string('vc_concepto', 255);
            $table->integer('i_fk_id_tipo')->unsigned()->nullable();
            $table->foreign('i_fk_id_tipo')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_valor');
            $table->integer('i_descuento');
            $table->integer('i_valor_descuento');
            $table->integer('i_dias_descuento');
            $table->integer('i_vigencia');
            $table->integer('i_fk_id_user')->unsigned()->nullable();
            $table->integer('i_estado');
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
        Schema::dropIfExists('tbl_finan_conceptos_gasto');
    }
}
