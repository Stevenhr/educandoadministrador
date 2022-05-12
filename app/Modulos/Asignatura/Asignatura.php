<?php

namespace App\Modulos\Asignatura;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asignatura extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_asignaturas';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'vc_nombre', 
        'vc_descripcion',
        'i_ser',
        'i_saber',
        'i_hacer',
        'i_vigencia', 
        'i_estado',
        'vc_color'
    ];
    
    public $timestamps = true;

    public function grados()
    {
        return $this->belongsToMany(config('modelos.parametroDetalles'), 'tbl_grados_asignatura', 'i_fk_id_asignatura','i_fk_id_grado')->whereNull('tbl_grados_asignatura.deleted_at')->withPivot('deleted_at','created_at');
        
    }

    public function docentes()
    {
        return $this->belongsToMany(config('usuarios.modelo_user'), 'tbl_asignatura_docente_grupo', 'i_fk_id_asignatura','i_fk_id_docente')->whereNull('tbl_asignatura_docente_grupo.deleted_at')->withPivot('deleted_at','created_at','i_fk_id_grupo','i_ihs','i_porcentaje','i_fk_id_usu_accion');
        
    }

    public function areas()
    {
        return $this->belongsToMany(config('modelos.parametroDetalles'), 'tbl_dimensiones_areas_asignaturas', 'i_fk_id_asignatura','i_fk_id_area')
                    ->withPivot('deleted_at','created_at');
        
    }

    public function dimensiones()
    {
        return $this->belongsToMany(config('modelos.parametroDetalles'), 'tbl_dimensiones_areas_asignaturas', 'i_fk_id_asignatura','i_fk_id_dimension')
                    ->withPivot('i_porcentaje','deleted_at','created_at');
        
    }

    public function trabajos()
    {
         return $this->hasMany(config('modelos.trabajo'), 'i_fk_id_asignatura', 'i_pk_id');
    }


    public function logros()
    {
         return $this->hasMany(config('modelos.logro'), 'i_fk_id_asignatura', 'i_pk_id');
    }

}