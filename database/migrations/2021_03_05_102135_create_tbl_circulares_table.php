<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblCircularesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_circulares', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->string('vc_form_circular')->nullable();
            $table->string('vc_descripcion')->nullable();
            $table->integer('i_fk_id_user_action')->unsigned();
            $table->foreign('i_fk_id_user_action','foreign_tbl_circu_usu_accion')->references('id')->on('tbl_users');
            $table->integer('i_vista');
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
        Schema::dropIfExists('tbl_circulares');
    }
}
