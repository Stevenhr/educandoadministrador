<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblFinanConceptosFacturas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('tbl_finan_conceptos_facturas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_factura')->unsigned()->nullable();
            $table->foreign('i_fk_id_factura')->references('i_pk_id')->on('tbl_finan_facturas');
            $table->integer('i_fk_id_concepto')->unsigned()->nullable();
            $table->foreign('i_fk_id_concepto')->references('i_pk_id')->on('tbl_finan_conceptos_gasto');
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
        Schema::dropIfExists('tbl_finan_conceptos_facturas');
    }
}
