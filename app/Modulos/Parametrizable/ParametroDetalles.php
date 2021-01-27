<?php

namespace App\Modulos\Parametrizable;

use Illuminate\Database\Eloquent\Model;
use educando\usuario\ParametroDetalles as ParametroDetallesM;

class ParametroDetalles extends ParametroDetallesM
{
    public function asignaturas()
    {
        return $this->belongsToMany(config('modelos.asignatura'), 'tbl_grados_asignatura', 'i_fk_id_grado','i_fk_id_asignatura');
        
    }
}