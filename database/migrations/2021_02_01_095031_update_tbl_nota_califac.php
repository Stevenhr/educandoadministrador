<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblNotaCalifac extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_notas', function (Blueprint $table) {
            $table->decimal('i_calificacion',6,1)->nullable()->change();
            $table->text('tx_observacion_docente')->nullable();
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
            $table->integer('i_calificacion')->nullable()->change();  
            $table->dropColumn('tx_observacion_docente');
        });

    }
}
