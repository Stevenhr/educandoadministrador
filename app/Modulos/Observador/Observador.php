<?php

namespace App\Modulos\Observador;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Observador extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_observaciones';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_grupo',
        'i_fk_id_estudiante',
        'dt_fecha_observacion',
        'vc_observacion',
        'vc_acciones',
        'vc_seguimiento',
        'vc_resultado',
        'vc_descargos',
        'vc_compromisos',
        'vc_evidencia'
    ];
    public $timestamps = true;

    public function estudiante()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_estudiante', 'id');
    }

    public function grupo()
    {
         return $this->belongsTo(config('modelos.gruposAcademicos'), 'i_fk_id_grupo', 'i_pk_id');
    }

}