<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblObservacionesObservadorMid extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_observaciones_boletines', function (Blueprint $table) {
            $table->integer('i_tipo')->default(1);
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
            $table->dropColumn('i_tipo');
        });
    }
}
