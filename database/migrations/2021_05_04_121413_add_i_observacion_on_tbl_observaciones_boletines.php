<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIObservacionOnTblObservacionesBoletines extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_observaciones_boletines', function (Blueprint $table) {
            $table->integer('i_observacion')->unsigned()->nullable();
            $table->foreign('i_observacion')->references('i_pk_id')->on('tbl_parametros_detalles');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_observaciones_boletines', function (Blueprint $table) {
            $table->dropColumn('i_observacion');
        });
    }
}
