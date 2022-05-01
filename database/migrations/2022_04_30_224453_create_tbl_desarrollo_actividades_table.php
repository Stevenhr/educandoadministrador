<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblDesarrolloActividadesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_desarrollo_actividades', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->date('dt_fecha');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_desa_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->string('vc_descripcion')->nullable();
            $table->string('vc_evidencia')->nullable();
            $table->integer('i_fk_id_docente');
            $table->foreign('i_fk_id_docente','foreign_tbl_desa_usu_accion')->references('id')->on('tbl_users');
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
        Schema::dropIfExists('tbl_desarrollo_actividades');
    }
}
