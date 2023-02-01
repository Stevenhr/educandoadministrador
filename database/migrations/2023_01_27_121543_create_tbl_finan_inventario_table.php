<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblFinanInventarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_finan_inventario', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_concepto')->unsigned()->nullable();
            $table->foreign('i_fk_id_concepto','foreign_tbl_concepto')->references('i_pk_id')->on('tbl_finan_conceptos_gasto');
            $table->integer('i_cantidad')->unsigned()->nullable();
            $table->integer('i_cantidad_vendido')->unsigned()->nullable();
            $table->integer('i_cantidad_saldo')->unsigned()->nullable();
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
        Schema::dropIfExists('tbl_finan_inventario');
    }
}
