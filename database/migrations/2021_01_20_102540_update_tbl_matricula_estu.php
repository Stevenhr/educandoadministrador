<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblMatriculaEstu extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_matriculas', function (Blueprint $table) {
            $table->integer('i_fk_user_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_user_estudiante')->references('id')->on('tbl_users');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_matriculas', function (Blueprint $table) {
            $table->dropColumn('i_fk_user_estudiante');
        });
    }
}
