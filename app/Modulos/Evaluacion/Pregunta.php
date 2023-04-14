<?php

namespace App\Modulos\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Pregunta extends Model
{
     use SoftDeletes;
    protected $table = 'tbl_preguntas';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        
        'i_fk_id_evaluacion',
        'tx_pregunta',
        'tx_descripcion',
        //'i_fk_id_tipo',
        'i_estado',
        'vc_imagen_foto'

    ];
    public $timestamps = true;


    public function evaluacion()
    {
         return $this->belongsTo(config('modelos.evaluacion'), 'i_fk_id_evaluacion', 'i_pk_id');
    }
    /*public function tipo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_tipo', 'i_pk_id');
    }*/
}
