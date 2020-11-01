<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIEstadoToTblMatriculas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_matriculas', function (Blueprint $table) {
            $table->string('vc_year')->nullable();
            $table->integer('i_estado')->nullable();
            $table->dropColumn('dt_year');                                              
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
            $table->dropColumn('vc_year')->nullable();
            $table->dropColumn('i_estado');
            $table->date('dt_year');                                              
        });
    }
}
