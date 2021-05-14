<?php

namespace App\Modulos\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modulos\Evaluacion\Pregunta;
class OpcionPregunta extends Model
{
     use SoftDeletes;
    protected $table = 'tbl_opcion_pregunta';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        
        'i_fk_id_pregunta',
        'tx_descripcion',
        'i_clasificacion',
        'i_estado'

    ];
    public $timestamps = true;


    public function pregunta()
    {
         return $this->belongsTo(Pregunta::class, 'i_fk_id_pregunta', 'i_pk_id');
    }
}
