<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblMatriculaDatosAdicionales extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::create('tbl_matricula_datos_adicionales', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_matricula')->unsigned()->nullable();
            $table->foreign('i_fk_id_matricula')->references('i_pk_id')->on('tbl_matriculas');
            $table->integer('i_fk_id_user')->unsigned()->nullable();
            $table->foreign('i_fk_id_user')->references('id')->on('tbl_users');

            $table->text('i_limitaciones')->nullable();
            $table->text('i_capacidades')->nullable();
            $table->text('tx_problematicas')->nullable();
            $table->string('vc_sector_privado')->nullable();
            $table->string('vc_sector_privado_cual')->nullable();
            $table->string('vc_otro_municipio')->nullable();
            $table->string('vc_otro_municipio_cual')->nullable();
            $table->string('vc_institu_bienestar')->nullable();
            $table->string('vc_institu_bienestar_cual')->nullable();
            $table->string('vc_situa_anterior')->nullable();

            $table->integer('i_fk_tipo_documento_f2')->unsigned()->nullable();
            $table->string('vc_num_documento_f2')->nullable();
            $table->integer('i_fk_departamento_f2')->unsigned()->nullable();
            $table->integer('i_fk_municipio_f2')->unsigned()->nullable();
            $table->string('name_f2')->nullable();
            $table->string('vc_segundo_nombre_f2')->nullable();
            $table->string('vc_primer_apellido_f2')->nullable();
            $table->string('vc_segundo_apellido_f2')->nullable();
            $table->string('vc_direccion_f2')->nullable();
            $table->string('vc_telefono_f2')->nullable();
            $table->string('vc_celular_f2')->nullable();
            $table->string('vc_parentesco_f2')->nullable();
            $table->string('vc_pais_f2')->nullable();
            $table->date('d_fecha_vencimiento_f2')->nullable();
            $table->string('vc_acudiente_f2')->nullable();
            
            $table->integer('i_fk_tipo_documento_f1')->unsigned()->nullable();
            $table->string('vc_num_documento_f1')->nullable();
            $table->integer('i_fk_departamento_f1')->unsigned()->nullable();
            $table->integer('i_fk_municipio_f1')->unsigned()->nullable();
            $table->string('name_f1')->nullable();
            $table->string('vc_segundo_nombre_f1')->nullable();
            $table->string('vc_primer_apellido_f1')->nullable();
            $table->string('vc_segundo_apellido_f1')->nullable();
            $table->string('vc_direccion_f1')->nullable();
            $table->string('vc_telefono_f1')->nullable();
            $table->string('vc_celular_f1')->nullable();
            $table->string('vc_parentesco_f1')->nullable();
            $table->string('vc_pais_f1')->nullable();
            $table->date('d_fecha_vencimiento_f1')->nullable();
            $table->string('vc_acudiente_f1')->nullable();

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
        Schema::dropIfExists('tbl_matricula_datos_adicionales');
    }
}
