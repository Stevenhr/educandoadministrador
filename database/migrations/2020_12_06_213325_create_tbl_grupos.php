<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblGrupos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_grupos', function (Blueprint $table) { 
            $table->increments('i_pk_id');
            $table->string('vc_grupo')->nullable();
            $table->string('vc_descripcion')->nullable();
            $table->integer('i_fk_grado')->unsigned()->nullable();
            $table->string('vc_year')->nullable(); //vigencia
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
        Schema::dropIfExists('tbl_grupos');
    }
}
