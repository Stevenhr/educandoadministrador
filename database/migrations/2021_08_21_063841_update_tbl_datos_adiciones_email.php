<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblDatosAdicionesEmail extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('tbl_matricula_datos_adicionales', function (Blueprint $table) {
   

            $table->string('vc_email_f2')->nullable();
            $table->string('vc_email_f1')->nullable();


        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
        
        Schema::table('tbl_matricula_datos_adicionales', function(Blueprint $table)
        {
            $table->dropColumn('vc_email_f2');
            $table->dropColumn('vc_email_f1');
        });
     
    }
}
