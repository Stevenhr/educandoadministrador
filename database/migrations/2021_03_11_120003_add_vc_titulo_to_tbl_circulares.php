<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVcTituloToTblCirculares extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_circulares', function (Blueprint $table) {
            $table->string('vc_titulo')->after('vc_form_circular')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_circulares', function (Blueprint $table) {
            $table->dropColumn('vc_titulo'); 
        });
    }
}
