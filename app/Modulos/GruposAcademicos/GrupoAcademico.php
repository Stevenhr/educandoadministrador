<?php

namespace App\Modulos\GruposAcademicos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GrupoAcademico extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_grupos';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'vc_grupo', 
        'vc_descripcion',
        'i_fk_grado',
        'vc_year', 
        'i_estado',
        'i_fk_id_user_director',
        'i_fk_sede',
        'i_fk_jornada',
        't_hora'
    ];
    public $timestamps = true;

    public function __construct()
    {
        $this->connection = config('usuarios.conexionadm');
    }

    public function usuarios()
    {
        return $this->belongsToMany(config('usuarios.modelo_user_local'), 'tbl_grupo_usuario', 'i_fk_id_grupo', 'i_fk_id_usuario')->whereNull('tbl_grupo_usuario.deleted_at');
    }

    public function grado()
    {
         return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_grado', 'i_pk_id');
    }

    public function docentes()
    {
        return $this->belongsToMany(config('usuarios.modelo_user_local'), 'tbl_asignatura_docente_grupo', 'i_fk_id_grupo','i_fk_id_docente')->whereNull('tbl_asignatura_docente_grupo.deleted_at')->withPivot('deleted_at','created_at','i_fk_id_asignatura','i_ihs','i_porcentaje','i_fk_id_usu_accion');
        
    }

    public function asignaturas()
    {
        return $this->belongsToMany(config('modelos.asignatura'), 'tbl_asignatura_docente_grupo', 'i_fk_id_grupo','i_fk_id_asignatura')->whereNull('tbl_asignatura_docente_grupo.deleted_at')->withPivot('deleted_at','created_at','i_fk_id_docente','i_ihs','i_porcentaje','i_fk_id_usu_accion');
        
    } 

    public function director()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user_director', 'id');
    }

}