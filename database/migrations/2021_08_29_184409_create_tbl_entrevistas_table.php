<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblEntrevistasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_entrevistas', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->date('d_fecha_entrevista');
            $table->time('d_hora_entrevista');
            $table->string('vc_form_documento_entrevista');
            $table->text('tx_observacion');
            $table->integer('i_estado')->unsigned();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tbl_entrevistas');
    }
}
