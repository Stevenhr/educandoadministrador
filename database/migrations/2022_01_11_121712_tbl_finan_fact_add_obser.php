<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class TblFinanFactAddObser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::table('tbl_finan_facturas', function (Blueprint $table) {

            $table->text('tx_observacion')->nullable();
            $table->text('tx_referencia')->nullable();    
         
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_finan_facturas', function (Blueprint $table) {
            $table->dropColumn('tx_observacion');
            $table->dropColumn('tx_referencia');
        });
    }
}
