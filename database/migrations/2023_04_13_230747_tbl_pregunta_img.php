<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblPreguntaImg extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_preguntas', function (Blueprint $table) {
            $table->string('vc_imagen_foto')->nullable();  
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_preguntas', function (Blueprint $table) {
            $table->dropColumn('vc_imagen_foto');
        });
    }
}
