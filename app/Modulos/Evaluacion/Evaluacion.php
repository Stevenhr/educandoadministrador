<?php

namespace App\Modulos\Evaluacion;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Modulos\Evaluacion\Pregunta;

class Evaluacion extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_evaluaciones';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        
        'i_fk_id_trabajo',
        'tx_descripcion',
        'dt_fecha',
        't_hora_inicio',
        't_hora_fin',
        'i_user_accion'

    ];
    public $timestamps = true;

    public function trabajo()
    {
         return $this->belongsTo(config('modelos.trabajo'), 'i_fk_id_trabajo', 'i_pk_id');
    }

    public function preguntas()
    {
        return $this->hasMany(Pregunta::class, 'i_fk_id_evaluacion', 'i_pk_id');
    }
   

}
