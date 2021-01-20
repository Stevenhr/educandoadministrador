<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateGestroConceptos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_finan_conceptos_gasto', function (Blueprint $table) {
            $table->decimal('i_descuento',11,2)->change();
            $table->decimal('i_valor_descuento',11,2)->change();
            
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
            $table->integer('i_descuento')->change();
            $table->integer('i_valor_descuento')->change();
        });
    }
}
