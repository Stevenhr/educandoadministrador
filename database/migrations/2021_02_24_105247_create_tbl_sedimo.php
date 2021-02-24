<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTblSedimo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_sedimo', function (Blueprint $table) {
            $table->increments('i_pk_id');
            $table->integer('i_fk_id_user_accion')->unsigned()->nullable();
            $table->integer('i_fk_id_estudiante')->unsigned()->nullable();
            $table->foreign('i_fk_id_estudiante','foreign_tbl_sedimo_usu_estudiante')->references('id')->on('tbl_users');
            $table->date('dt_fecha');
            $table->integer('i_fk_id_grupo')->unsigned()->nullable();
            $table->foreign('i_fk_id_grupo','foreign_tbl_sedimo_grupo')->references('i_pk_id')->on('tbl_grupos');
            $table->string('tx_puntaje')->nullable();
            $table->decimal('d_nota')->nullable();
            $table->text('tx_observacion_docente')->nullable();
            $table->text('tx_observacion_acudiente')->nullable();
            $table->integer('i_confirmacion')->nullable();
            $table->softDeletes();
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
        Schema::table('tbl_sedimo', function(Blueprint $table)
        {
            
            $table->dropForeign('foreign_tbl_sedimo_usu_estudiante');
            $table->dropForeign('foreign_tbl_sedimo_grupo');
        });
        Schema::dropIfExists('tbl_sedimo');
    }
}
