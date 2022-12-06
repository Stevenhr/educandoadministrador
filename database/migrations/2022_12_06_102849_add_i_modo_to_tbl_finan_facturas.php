<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIModoToTblFinanFacturas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_finan_facturas', function (Blueprint $table) {
            $table->integer('i_fk_id_modo')->after('i_fk_id_tipo')->unsigned()->nullable();
            $table->foreign('i_fk_id_modo')->references('i_pk_id')->on('tbl_parametros_detalles');   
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
            $table->dropColumn('i_fk_id_modo');
        });
    }
}
