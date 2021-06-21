<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblTrabajoForeingTipo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //

        Schema::table('tbl_trabajos', function (Blueprint $table) 
        {
            $table->foreign('i_fk_id_modulo','foreign_tbl_modulo')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->foreign('i_fk_id_tipo','foreign_tbl_tipo')->references('i_pk_id')->on('tbl_parametros_detalles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //

        Schema::table('tbl_trabajos', function(Blueprint $table)
        {
            $table->dropForeign('foreign_tbl_modulo');
            $table->dropForeign('foreign_tbl_tipo');
        });
        Schema::dropIfExists('tbl_trabajos');
    }
}
