<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RemoveTblGrupoUsuario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_grupo_usuario', function(Blueprint $table)
        {
            $table->dropForeign('tbl_grupo_usuario_i_fk_id_usuario_for2');
        });
        Schema::dropIfExists('tbl_grupo_usuario');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('tbl_grupo_usuario', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_usuario')->unsigned()->nullable();
            $table->foreign('i_fk_id_usuario','tbl_grupo_usuario_i_fk_id_usuario_for2')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_grupo');
            $table->foreign('i_fk_id_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->integer('i_estado');
            $table->timestamps();
        });
    }
}
