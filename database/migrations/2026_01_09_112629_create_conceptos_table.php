<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConceptosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('conceptos', function (Blueprint $table) {
            $table->increments('id');

            $table->string('codigo', 50)->unique(); 
            // PENSION, MATRICULA, JARDINERA, etc

            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->enum('tipo', ['mensual', 'unico', 'variable']);
            $table->boolean('requiere_matricula')->default(true);
            $table->boolean('activo')->default(true);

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
        Schema::dropIfExists('conceptos');
    }
}
