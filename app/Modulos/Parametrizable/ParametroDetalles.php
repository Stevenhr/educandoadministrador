<?php

namespace App\Modulos\Parametrizable;

use Illuminate\Database\Eloquent\Model;
use educando\usuario\ParametroDetalles as ParametroDetallesM;

class ParametroDetalles extends ParametroDetallesM
{
    public function asignaturas()
    {
        return $this->belongsToMany(config('modelos.asignatura'), 'tbl_grados_asignatura', 'i_fk_id_grado','i_fk_id_asignatura')->whereNull('tbl_grados_asignatura.deleted_at')->withPivot('deleted_at','created_at');
        
    }

    public function asignaturasPorAnio($anio)
    {
        return $this->belongsToMany(
            config('modelos.asignatura'),
            'tbl_grados_asignatura',
            'i_fk_id_grado',
            'i_fk_id_asignatura'
        )
        ->whereNull('tbl_grados_asignatura.deleted_at')
        ->whereYear('tbl_grados_asignatura.created_at', $anio)
        ->withPivot('deleted_at','created_at');
    }

    public function grupo()
    {
        return $this->hasMany(config('modelos.gruposAcademicos'), 'i_fk_grado', 'i_pk_id');
    }

    public function modulos()
    {
        return $this->hasMany(config('modelos.parametroDetalles'), 'i_fk_id_padre', 'i_pk_id');
    }

}