<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeIPorcentajeToTblDocAsigGrup extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_asignatura_docente_grupo', function (Blueprint $table) {
            $table->decimal('i_porcentaje',6,1)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_asignatura_docente_grupo', function(Blueprint $table)
        {
            $table->integer('i_porcentaje')->nullable()->change();  
        });
    }
}
