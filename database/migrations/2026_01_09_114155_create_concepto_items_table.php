<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConceptoItemsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('concepto_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('concepto_id');
            $table->string('codigo', 50); // ENE, FEB, T6, T8
            $table->string('nombre');     // Enero, Febrero, Talla 6
            $table->integer('orden')->default(0);
            $table->boolean('activo')->default(true);

            $table->timestamps();

            $table->foreign('concepto_id')
                ->references('id')
                ->on('conceptos')
                ->onDelete('cascade');

            $table->unique(['concepto_id', 'codigo']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('concepto_items');
    }
}
