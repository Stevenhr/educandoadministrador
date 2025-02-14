<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblFinanProductosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_finan_productos', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->string('vc_concepto', 255)->unique();
            $table->integer('i_fk_id_tipo')->unsigned()->nullable();
            $table->foreign('i_fk_id_tipo')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->tinyInteger('i_estado')->default(1); // 1=Activo, 0=Inactivo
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
        Schema::dropIfExists('tbl_finan_productos');
    }
}
