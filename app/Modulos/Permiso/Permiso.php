<?php

namespace App\Modulos\Permiso;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permiso extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_permisos_inasistencias';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        
        'i_fk_id_estudiante',
        'i_fk_id_acudiente',
        'i_fk_id_docente',
        'i_fk_id_asignatura',
        'i_fk_id_modulo',
        'i_fk_id_tipo_permiso',
        'dt_fecha_permiso',
        'vc_descripcion',
        'vc_evidencia',
        'i_aprobado',
        'tx_observacion',
        'i_vigencia'

    ];
    public $timestamps = true;

    public function estudiante()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_estudiante', 'id');
    }
    public function acudiente()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_acudiente', 'id');
    }
    public function docente()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_docente', 'id');
    }
    public function asignatura()
    {
         return $this->belongsTo(config('modelos.asignatura'), 'i_fk_id_asignatura', 'i_pk_id');
    }

    public function modulo()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_modulo', 'i_pk_id');
    }

    public function tipoPermiso()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_id_tipo_permiso', 'i_pk_id');
    }

    
}
