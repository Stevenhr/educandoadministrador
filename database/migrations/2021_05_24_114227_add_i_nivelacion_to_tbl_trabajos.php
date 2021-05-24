<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddINivelacionToTblTrabajos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('tbl_trabajos', function (Blueprint $table) {
            $table->integer('i_nivelacion')->nullable();
            $table->json('js_estudiantes_nivelacion')->nullable();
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
            $table->dropColumn('i_nivelacion');
            $table->dropColumn('js_estudiantes_nivelacion'); 
        });
    }
}
