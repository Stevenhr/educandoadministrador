<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblMatriculaDatos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('tbl_matricula_datos', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_matricula')->unsigned()->nullable();
            $table->foreign('i_fk_id_matricula')->references('i_pk_id')->on('tbl_matriculas');
            $table->integer('i_fk_id_user')->unsigned()->nullable();
            $table->foreign('i_fk_id_user')->references('id')->on('tbl_users');
            $table->text('vc_imagen_foto')->nullable();;
            $table->integer('i_fk_tipo_documento')->unsigned()->nullable();
            $table->string('vc_num_documento')->nullable();
            $table->integer('i_fk_departamento')->unsigned()->nullable();
            $table->integer('i_fk_municipio')->unsigned()->nullable();
            $table->string('name')->nullable();
            $table->string('vc_segundo_nombre')->nullable();
            $table->string('vc_primer_apellido')->nullable();
            $table->string('vc_segundo_apellido')->nullable();
            $table->integer('i_fk_genero')->unsigned()->nullable();
            $table->date('dt_fecha_nacimiento')->nullable();
            $table->integer('i_fk_departamento_naci')->unsigned()->nullable();
            $table->integer('i_fk_municipio_naci')->unsigned()->nullable();
            $table->string('vc_direccion')->nullable();
            $table->integer('i_fk_departamento_resi')->unsigned()->nullable();
            $table->integer('i_fk_municipio_resi')->unsigned()->nullable();
            $table->string('vc_barrio')->nullable();
            $table->string('vc_zona')->nullable();
            $table->string('vc_telefono')->nullable();
            $table->integer('i_fk_id_eps')->nullable();
            $table->string('vc_ips')->nullable();
            $table->string('vc_ars')->nullable();
            $table->string('i_fk_id_tipo_sangre')->nullable();
            $table->integer('i_poblacion_victima')->unsigned()->nullable();
            $table->date('dt_fecha_expulsion')->nullable();
            $table->integer('i_fk_departamento_expul')->unsigned()->nullable();
            $table->integer('i_fk_municipio_expul')->unsigned()->nullable();
            $table->integer('i_sisben')->unsigned()->nullable();
            $table->string('vc_num_sisben')->nullable();
            $table->string('vc_num_carnet_sisben')->nullable();
            $table->integer('i_nivel_sisben')->unsigned()->nullable();
            $table->integer('i_estrato')->unsigned()->nullable();
            $table->integer('i_p1_alumno_madre')->unsigned()->nullable();
            $table->integer('i_p2_beneficiario_madre')->unsigned()->nullable();
            $table->integer('i_p2_beneficiario_vetera')->unsigned()->nullable();
            $table->integer('i_p2_beneficiario_heroe')->unsigned()->nullable();
            $table->integer('i_resguardo')->unsigned()->nullable();
            $table->integer('i_etnia')->unsigned()->nullable();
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
        Schema::dropIfExists('tbl_matricula_datos');
    }
}
