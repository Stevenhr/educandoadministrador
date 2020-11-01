<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;

class Matricula extends Model
{
    protected $table = 'tbl_matriculas';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_user', 'vc_grado','vc_year','i_id_user_action','vc_codigo_matricula'
    ];
    public $timestamps = true;

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }

    public function grados() :BelongsTo
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'vc_grado', 'i_pk_id');
    }

    public function years() :BelongsTo
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'vc_year', 'i_pk_id');
    }

}