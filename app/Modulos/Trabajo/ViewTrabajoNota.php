<?php

namespace App\Modulos\Trabajo;

use Illuminate\Database\Eloquent\Model;

class ViewTrabajoNota extends Model
{
    protected $table = 'vw_trabajo_notas';

    protected $fillable = [
        'vc_tarea',
        'tx_observacion',
        'vc_grupo',
        'vc_nombre',
        'i_calificacion',
        'dt_fecha_entrega',
        'tx_observacion_docente',
        'name',
        'vc_segundo_nombre',
        'vc_primer_apellido',
        'vc_segundo_apellido',
        'dt_fecha_nacimiento',
        'i_fk_id_modulo',
        'i_fk_id_tipo',
        'id',
        'i_cedula',
        'i_fk_id_grupo',
	    'i_fk_id_asignatura',

    ];
    

}