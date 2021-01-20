<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class RenameIFkIdUserToTblGrupos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_grupos', function ($table) {
            $table->renameColumn('i_fk_id_user', 'i_fk_id_user_director');
         });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_grupos', function ($table) {
            $table->renameColumn('i_fk_id_user_director', 'i_fk_id_user');
         });
    }
}
