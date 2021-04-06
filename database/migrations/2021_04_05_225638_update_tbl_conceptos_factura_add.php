<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblConceptosFacturaAdd extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_finan_conceptos_facturas', function (Blueprint $table) {
            $table->integer('i_valor_aplicado')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_finan_conceptos_facturas', function (Blueprint $table) {
            $table->dropColumn('i_valor_aplicado');
        });
    }
}
