<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIReporteToTblFinanConceptosGasto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_finan_conceptos_gasto', function (Blueprint $table) {
            $table->integer('i_reporte')->nullable()->comment('1: Reporte, 2: No Reporte');;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_finan_conceptos_gasto', function (Blueprint $table) {
            $table->dropColumn('i_reporte'); 
        });
    }
}
