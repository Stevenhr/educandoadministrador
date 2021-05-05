<?php

namespace App\Modulos\Asistencia;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asistencia extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_asistencias';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];
    protected $fillable = [
        'i_fk_id_grupo',
        'i_fk_id_asignatura',
        'i_fk_id_estudiante',
        'i_fk_id_docente',
        'dt_fecha_inasistencia',
        'tx_observacion',
        'i_estado_justificacion'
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

     public function estudiante()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_estudiante', 'id');
    }
    public function docente()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_docente', 'id');
    }
}
