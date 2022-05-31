<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIVigenciaToTblPermisosInasistencias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_permisos_inasistencias', function (Blueprint $table) {
            $table->integer('i_vigencia')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_permisos_inasistencias', function (Blueprint $table) {
            $table->dropColumn('i_vigencia');
        });
    }
}
