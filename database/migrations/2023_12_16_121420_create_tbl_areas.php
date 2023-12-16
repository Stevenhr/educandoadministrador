<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblAreas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_areas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->string('vc_nombre')->nullable();
            $table->string('vc_descripcion')->nullable();
            $table->integer('i_vigencia')->nullable();
            $table->integer('i_estado')->nullable(); 
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_areas');
    }
}
