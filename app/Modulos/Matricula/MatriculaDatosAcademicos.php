<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;

class MatriculaDatosAcademicos extends Model
{
    protected $table = 'tbl_matricula_datos_academicos';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_user',
        'i_fk_id_matricula',   
        'i_fk_grado',
        'i_fk_tipo_institucion',
        'vc_year',
        'vc_institucion',   
    ];
    public $timestamps = true;

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }

    public function grados() :BelongsTo
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_grado', 'i_pk_id');
    }

    public function tipo_institucion() :BelongsTo
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_tipo_institucion', 'i_pk_id');
    }

}