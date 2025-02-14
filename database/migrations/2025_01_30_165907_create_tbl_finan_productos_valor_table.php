<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblFinanProductosValorTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_finan_productos_valor', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->unsignedInteger('i_fk_producto');
            $table->unsignedInteger('i_fk_vigencia')->nullable();
            $table->unsignedInteger('i_fk_grado')->nullable();
            $table->unsignedInteger('i_fk_talla')->nullable();
            $table->decimal('i_valor', 10, 2);
            $table->decimal('i_valor_full', 10, 2);
            $table->foreign('i_fk_producto')->references('i_pk_id')->on('tbl_finan_productos')->onDelete('CASCADE');
            $table->foreign('i_fk_vigencia')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->foreign('i_fk_grado')->references('i_pk_id')->on('tbl_parametros_detalles');
            $table->foreign('i_fk_talla')->references('i_pk_id')->on('tbl_parametros_detalles');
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
        Schema::dropIfExists('tbl_finan_productos_valor');
    }
}
