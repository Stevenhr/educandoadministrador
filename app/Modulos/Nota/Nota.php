<?php

namespace App\Modulos\Nota;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Nota extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_notas';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_trabajo', 
        'i_fk_id_usu_estudiante',
        'tx_evidencia','tx_observacion',
        'i_calificacion',
        'dt_fecha_entrega',
        'tx_observacion_docente',
        'i_estado_aplicacion',
        'i_notificacion'
    ];
    public $timestamps = true;

    public function trabajo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_tipo', 'i_pk_id');
    }

}
