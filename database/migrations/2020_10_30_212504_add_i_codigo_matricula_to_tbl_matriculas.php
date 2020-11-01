<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddICodigoMatriculaToTblMatriculas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_matriculas', function (Blueprint $table) {
            $table->string('vc_codigo_matricula')->nullable();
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
            $table->dropColumn('vc_codigo_matricula');  
        });
    }
}
