<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIFkSedeToTblGrupos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_grupos', function (Blueprint $table) { 
            $table->integer('i_fk_sede')->after('vc_year')->unsigned()->nullable();
            $table->foreign('i_fk_sede','foreign_tbl_grupos_parametros')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->integer('i_fk_jornada')->after('vc_year')->unsigned()->nullable();
            $table->foreign('i_fk_jornada', 'foreign_tbl_gruposjor_parametros')->references('i_pk_id')->on('tbl_parametros_detalles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_grupos', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_grupos_parametros');
            $table->dropForeign('foreign_tbl_gruposjor_parametros');
        });
        Schema::table('tbl_grupos', function (Blueprint $table) {
            $table->dropColumn('i_fk_sede'); 
            $table->dropColumn('i_fk_jornada'); 
        });
    }
}
