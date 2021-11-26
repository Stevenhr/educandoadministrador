<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateMatriculaDatosDocumentos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_matricula_datos_documentos', function (Blueprint $table) {
             $table->string('vc_form_carnet_covid')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_matricula_datos_documentos', function(Blueprint $table)
        {
            $table->dropColumn('vc_form_carnet_covid');
        });
    }
}
