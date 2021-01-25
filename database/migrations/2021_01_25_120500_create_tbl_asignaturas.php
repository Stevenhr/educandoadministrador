<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblAsignaturas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_asignaturas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->string('vc_nombre')->nullable();
            $table->string('vc_descripcion')->nullable();
            $table->integer('i_fk_id_areas')->unsigned()->nullable();
            $table->foreign('i_fk_id_areas')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_asignaturas');
    }
}
