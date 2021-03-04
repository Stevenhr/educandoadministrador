<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIRemitenteToTblComunicados extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_comunicados', function (Blueprint $table) {
            $table->integer('i_remitente')->after('vc_comunicado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_comunicados', function (Blueprint $table) {
            $table->dropColumn('i_remitente'); 
        });
    }
}
