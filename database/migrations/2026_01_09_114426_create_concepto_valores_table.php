<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConceptoValoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('concepto_valores', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('concepto_id');
            $table->unsignedInteger('concepto_item_id')->nullable();

            $table->integer('anio');
            $table->unsignedInteger('grado_id')->nullable();

            $table->decimal('valor', 12, 2);

            $table->timestamps();

            $table->foreign('concepto_id')
                ->references('id')
                ->on('conceptos')
                ->onDelete('cascade');

            $table->foreign('concepto_item_id')
                ->references('id')
                ->on('concepto_items')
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
        Schema::dropIfExists('concepto_valores');
    }
}
