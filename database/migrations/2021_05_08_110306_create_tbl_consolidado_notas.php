<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblConsolidadoNotas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_consolidado_notas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_observacion_estudiante2')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_grado')->unsigned()->nullable();
            $table->foreign('i_fk_id_grado')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_observacion_grupo2')->references('i_pk_id')->on('tbl_grupos');
            $table->string('vc_year')->nullable(); //vigencia
            $table->integer('i_fk_id_periodo')->nullable();
            $table->text('tx_notas')->nullable();
            $table->decimal('d_promedio');
            $table->decimal('d_promedio_comportamiento');
            $table->decimal('d_promedio_insignias');
            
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
        Schema::dropIfExists('tbl_consolidado_notas');
    }
}
