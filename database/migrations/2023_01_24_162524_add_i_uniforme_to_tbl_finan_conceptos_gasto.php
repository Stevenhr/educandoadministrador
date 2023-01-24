<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIUniformeToTblFinanConceptosGasto extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_finan_conceptos_gasto', function (Blueprint $table) {
            $table->integer('i_uniforme')->nullable()->comment('1: Prenda, 2: Cooperativa');;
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
            $table->dropColumn('i_uniforme'); 
        });
    }
}
