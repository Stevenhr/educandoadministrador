<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblTrabajoAddModulo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_trabajos', function (Blueprint $table) {
            $table->integer('i_fk_id_modulo')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_trabajos', function (Blueprint $table) {
            $table->dropColumn('i_fk_id_modulo');   
        });
      
    }
}
