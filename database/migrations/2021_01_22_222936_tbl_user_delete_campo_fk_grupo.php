<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblUserDeleteCampoFkGrupo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_users', function(Blueprint $table)
        {
            $table->dropForeign('tbl_users_i_fk_grupo_foreign');
            $table->dropColumn('i_fk_grupo');
        });
        
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('tbl_users', function (Blueprint $table) {
            $table->integer('i_fk_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_grupo')->references('i_pk_id')->on('tbl_grupos');
        });
    }
}
