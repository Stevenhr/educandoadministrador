<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIFkUserToTblGrupos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_grupos', function (Blueprint $table) {
            $table->integer('i_fk_id_user')->unsigned()->nullable();
            $table->foreign('i_fk_id_user')->references('id')->on('tbl_users');
        }); 
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_grupos', function (Blueprint $table) {
            $table->dropForeign('tbl_grupos_i_fk_id_user_foreign');
            $table->dropColumn('i_fk_id_user'); 
        }); 
    }
}
