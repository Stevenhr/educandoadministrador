<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIFkIdModuloToTblSedimo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_sedimo', function (Blueprint $table) {
            $table->integer('i_fk_id_modulo')->unsigned()->nullable();
            $table->foreign('i_fk_id_modulo','foreign_tbl_permisos_modulo')->references('i_pk_id')->on('tbl_parametros_detalles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_sedimo', function (Blueprint $table) {
            $table->dropForeign('foreign_tbl_permisos_modulo');
            $table->dropColumn('i_fk_id_modulo'); 
        });
    }
}
