<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblGestorConcepto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_finan_conceptos_gasto', function (Blueprint $table) {
            $table->integer('i_grado')->unsigned();
            $table->foreign('i_grado')->references('i_pk_id')->on('tbl_parametros_detalles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_finan_conceptos_gasto', function (Blueprint $table) {
            $table->dropColumn('i_grado');
        });
    }
}
