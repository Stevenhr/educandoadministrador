<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblFinanFacturas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('tbl_finan_facturas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_matricula')->unsigned()->nullable();
            $table->foreign('i_fk_id_matricula')->references('i_pk_id')->on('tbl_matriculas');
            $table->date('tt_fecha');
            $table->date('tt_fecha_registro');
            $table->integer('i_valor');
            $table->integer('i_usuario');
            $table->integer('i_estado');
            $table->integer('i_fk_id_tipo')->unsigned()->nullable();
            $table->foreign('i_fk_id_tipo')->references('i_pk_id')->on('tbl_parametros_detalles');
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
        Schema::dropIfExists('tbl_finan_facturas');
    }
}
