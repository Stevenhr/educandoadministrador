<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblMatriculaDatosDocumentos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('tbl_matricula_datos_documentos', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_matricula')->unsigned()->nullable();
            $table->foreign('i_fk_id_matricula')->references('i_pk_id')->on('tbl_matriculas');
            $table->integer('i_fk_id_user')->unsigned()->nullable();
            $table->foreign('i_fk_id_user')->references('id')->on('tbl_users');
            $table->string('vc_form_inscripcion')->nullable();
            $table->string('vc_form_matricula')->nullable();
            $table->string('vc_form_contrato')->nullable();
            $table->string('vc_form_pagare')->nullable();
            $table->string('vc_form_pazysalvo')->nullable();
            $table->string('vc_form_registro_tarjeta')->nullable();
            $table->string('vc_form_afiliacion')->nullable();
            $table->string('vc_form_vacunas')->nullable();
            $table->string('vc_form_examen')->nullable();
            $table->string('vc_form_boletin')->nullable();
            $table->string('vc_form_retire_simat')->nullable();
            $table->string('vc_form_certificado_conduc')->nullable();
            $table->string('vc_form_cedulas_acudientes')->nullable();
            $table->string('vc_form_certificado_laboral')->nullable();
            $table->string('vc_form_recibo')->nullable();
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
        Schema::dropIfExists('tbl_matricula_datos_documentos');
    }
}
