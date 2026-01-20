<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConceptoParametrosYAjustarConceptoValores extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        
        Schema::create('concepto_parametros', function (Blueprint $table) {
            $table->increments('i_pk_id');

            $table->integer('concepto_id')->unsigned();
            $table->integer('parametro_detalle_id')->unsigned();

            $table->foreign('concepto_id')->references('id')->on('conceptos');
            $table->foreign('parametro_detalle_id')->references('i_pk_id')->on('tbl_parametros_detalles');

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::table('concepto_valores', function (Blueprint $table) {
            if (!Schema::hasColumn('concepto_valores', 'parametro_detalle_id')) {
                $table->unsignedBigInteger('parametro_detalle_id')->after('concepto_id');
            }

            $table->foreign('parametro_detalle_id')
                ->references('i_pk_id')->on('tbl_parametros_detalles')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('concepto_valores', function (Blueprint $table) {
            $table->dropForeign(['parametro_detalle_id']);
            $table->dropColumn('parametro_detalle_id');
        });

        Schema::dropIfExists('concepto_parametros');
    }
}
