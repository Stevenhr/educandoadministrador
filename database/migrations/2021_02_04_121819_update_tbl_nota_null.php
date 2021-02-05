<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblNotaNull extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_notas', function (Blueprint $table) {
            $table->text('tx_evidencia')->nullable()->change();;
            $table->date('dt_fecha_entrega')->nullable()->change();;

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_notas', function(Blueprint $table)
        {
            $table->text('tx_evidencia');  
            $table->date('dt_fecha_entrega');
        });

    }
}
