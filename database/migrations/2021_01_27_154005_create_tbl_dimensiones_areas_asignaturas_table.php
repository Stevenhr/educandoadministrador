<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblDimensionesAreasAsignaturasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_dimensiones_areas_asignaturas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_area')->unsigned()->nullable();
            $table->foreign('i_fk_id_area')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_dimension')->unsigned()->nullable();
            $table->foreign('i_fk_id_dimension')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_asignatura')->unsigned()->nullable();
            $table->foreign('i_fk_id_asignatura')->references('i_pk_id')->on('tbl_asignaturas');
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
        Schema::dropIfExists('tbl_dimensiones_areas_asignaturas');
    }
}
