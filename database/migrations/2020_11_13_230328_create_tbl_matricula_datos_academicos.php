<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblMatriculaDatosAcademicos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('tbl_matricula_datos_academicos', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_matricula')->unsigned()->nullable();
            $table->foreign('i_fk_id_matricula')->references('i_pk_id')->on('tbl_matriculas');
            $table->integer('i_fk_id_user')->unsigned()->nullable();
            $table->foreign('i_fk_id_user')->references('id')->on('tbl_users');
            $table->integer('i_fk_grado')->unsigned()->nullable();
            $table->integer('i_fk_tipo_institucion')->unsigned()->nullable();
            $table->string('vc_year')->nullable();
            $table->string('vc_institucion')->nullable();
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
        //
        Schema::dropIfExists('tbl_matricula_datos_academicos');
    }
}
