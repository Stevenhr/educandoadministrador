<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddISaberesToTblAsignaturas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_asignaturas', function (Blueprint $table) {
            $table->integer('i_ser')->unsigned()->nullable();
            $table->integer('i_saber')->unsigned()->nullable();
            $table->integer('i_hacer')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_asignaturas', function (Blueprint $table) {
            $table->dropColumn('i_ser');
            $table->dropColumn('i_saber');
            $table->dropColumn('i_hacer');                                             
        });
    }
}
