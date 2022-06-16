<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblContenido extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_contenidos', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_grupo')->unsigned();
            $table->integer('i_fk_id_user')->unsigned();
            $table->foreign('i_fk_id_user','foreign_tbl_user_contenido')->references('id')->on('tbl_users');
            $table->date('dt_contenido');
            $table->text('tx_descripcion_contenido')->nullable();
            $table->string('vc_contenido')->nullable();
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
        //
        Schema::table('tbl_contenidos', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_user_contenido');

        });
        Schema::dropIfExists('tbl_contenidos');
    }
}
