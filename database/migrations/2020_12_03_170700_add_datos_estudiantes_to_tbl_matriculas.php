<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDatosEstudiantesToTblMatriculas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_matriculas', function (Blueprint $table) {
            $table->string('vc_nombre_estudiante')->nullable();
            $table->integer('i_fk_tipo_documento')->unsigned()->nullable();
            $table->string('vc_numero_documento')->nullable();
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
            $table->dropColumn('vc_nombre_estudiante')->nullable();
            $table->dropColumn('i_fk_tipo_documento');
            $table->dropColumn('vc_numero_documento');                                              
        });
    }
}
