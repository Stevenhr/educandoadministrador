<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblMatriculaAcudiFinan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        //
        Schema::table('tbl_matriculas', function (Blueprint $table) {

            $table->string('i_fk_id_user_acud_financiero')->nullable();
            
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
        
        Schema::table('tbl_matriculas', function(Blueprint $table)
        {
            $table->dropColumn('i_fk_id_user_acud_financiero');
        });
     
    }
}
