<?php

namespace App\Modulos\Boletin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ObservacionBoletin extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_observaciones_boletines';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_estudiante', 
        'i_fk_id_grado',
        'i_fk_id_grupo',
        'vc_year',
        'tx_observacion',
        'i_observacion',
        'i_fk_id_periodo',
        'i_tipo',
    ];
    public $timestamps = true;

    public function estudiante()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_estudiante', 'id');
    }

    public function grados()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_grado', 'i_pk_id');
    }

    public function vigencia()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'vc_year', 'i_pk_id');
    }

    public function grupo()
    {
         return $this->belongsTo(config('modelos.gruposAcademicos'), 'i_fk_id_grupo', 'i_pk_id');
    }

    public function observacion()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_observacion', 'i_pk_id');
    }

    public function periodos()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_periodo', 'i_pk_id');
    }
    
}