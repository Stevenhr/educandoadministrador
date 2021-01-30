<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class UpdateTblTrabajoDocum extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_trabajos', function (Blueprint $table) {
            $table->text('tx_documento', 100)->nullable();   
            $table->string('i_fk_id_tema')->change();
            $table->dropColumn('i_calificacion');
            $table->integer('i_fk_id_tipo')->unsigned()->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('tbl_trabajos', function (Blueprint $table) {
            $table->dropColumn('tx_documento');   
            $table->integer('i_fk_id_tema')->change();  
            $table->integer('i_calificacion')->nullable();
            $table->dropColumn('i_fk_id_tipo');   
        });
      
    }
}
