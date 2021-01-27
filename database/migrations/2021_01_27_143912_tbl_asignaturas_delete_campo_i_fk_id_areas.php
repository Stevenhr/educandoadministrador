<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblAsignaturasDeleteCampoIFkIdAreas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_asignaturas', function(Blueprint $table)
        {
            $table->dropForeign('tbl_asignaturas_i_fk_id_areas_foreign');
            $table->dropColumn('i_fk_id_areas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('tbl_asignaturas', function (Blueprint $table) {
            $table->integer('i_fk_id_areas')->unsigned()->nullable();
            $table->foreign('i_fk_id_areas')->references('i_pk_id')->on('tbl_parametros_detalles');
        });
    }
}
