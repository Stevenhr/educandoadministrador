<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblGrupoUsuario extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_grupo_usuario', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_usuario')->unsigned()->nullable();
            $table->foreign('i_fk_id_usuario','foreign_association_grupo_usuario')->references('id')->on('tbl_users');
            $table->integer('i_fk_id_grupo');
            $table->foreign('i_fk_id_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->integer('i_estado');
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
        Schema::table('tbl_grupo_usuario', function(Blueprint $table)
        {
            $table->dropForeign('foreign_association_grupo_usuario');
        });
        Schema::dropIfExists('tbl_grupo_usuario');
    }
}
