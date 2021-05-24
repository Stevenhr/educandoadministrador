<?php

namespace App\Modulos\Trabajo;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trabajo extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_trabajos';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'i_fk_id_grupo',
        'i_fk_id_asignatura',
        'i_fk_id_tema',
        'i_fk_id_usu_accion',
        'i_fk_id_tipo',
        'vc_tarea',
        'tx_observacion',
        'dt_fecha_entrega',
        'tx_documento',
        'i_estado',
        'i_fk_id_modulo',
        'i_evidencia',
        'tx_permiso',
        'i_nivelacion',
        'js_estudiantes_nivelacion'

    ];
    public $timestamps = true;


    public function grupo()
    {
         return $this->belongsTo(config('modelos.gruposAcademicos'), 'i_fk_id_grupo', 'i_pk_id');
    }

    public function asignatura()
    {
         return $this->belongsTo(config('modelos.asignatura'), 'i_fk_id_asignatura', 'i_pk_id');
    }

    public function tipo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_tipo', 'i_pk_id');
    }

    public function modulo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_modulo', 'i_pk_id');
    }

    public function notas()
    {
         return $this->hasMany(config('modelos.nota'), 'i_fk_id_trabajo', 'i_pk_id');
    }



}