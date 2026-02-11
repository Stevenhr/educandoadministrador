<?php

namespace App\Modulos\Usuario;

use App\Modulos\Radicacion\Documentacion\Documentacion;
use Illuminate\Notifications\Notifiable;

use educando\usuario\User as UserM;
class User extends UserM
{
    public function __construct()
    {
    	
    }    

    public function matriculas()
    {
        return $this->hasMany('App\Modulos\Matricula\Matricula', 'i_fk_id_user', 'id');
    }
    
    public function matriculaEstudiante()
    {
        return $this->hasOne('App\Modulos\Matricula\Matricula', 'i_fk_user_estudiante', 'id');
    }

    public function matriculasEstudiante()
    {
        return $this->hasMany('App\Modulos\Matricula\Matricula', 'i_fk_user_estudiante', 'id');
    }
    
    public function grupos()
    {
        return $this->belongsToMany(config('modelos.gruposAcademicos'), 'tbl_asignatura_docente_grupo', 'i_fk_id_docente','i_fk_id_grupo')->whereNull('tbl_asignatura_docente_grupo.deleted_at')->whereNull('tbl_asignatura_docente_grupo.deleted_at')->withPivot('deleted_at','created_at','i_fk_id_asignatura','i_ihs','i_porcentaje','i_fk_id_usu_accion');
        
    } 

    public function asignaturas()
    {
        return $this->belongsToMany(config('modelos.asignatura'), 'tbl_asignatura_docente_grupo', 'i_fk_id_docente','i_fk_id_asignatura')->whereNull('tbl_asignatura_docente_grupo.deleted_at')->whereNull('tbl_asignatura_docente_grupo.deleted_at')->withPivot('deleted_at','created_at','i_fk_id_grupo','i_ihs','i_porcentaje','i_fk_id_usu_accion');
        
    } 

    public function grupo_estudiante()
    {
        return $this->belongsToMany(config('modelos.gruposAcademicos'), 'tbl_grupo_usuario', 'i_fk_id_usuario','i_fk_id_grupo')->whereNull('tbl_grupo_usuario.deleted_at')->withPivot('i_vigengia');
        
    }

    public function grupo_estudiante_todos()
    {
        return $this->belongsToMany(config('modelos.gruposAcademicos'), 'tbl_grupo_usuario', 'i_fk_id_usuario','i_fk_id_grupo');
        
    }

    public function tipoDocumento()
    {
        return $this->belongsTo(config('usuarios.modelo_darametrodetalles'), 'i_fk_tipo_documento','i_pk_id');
    }

    public function asistencias()
    {
        return $this->hasMany(config('modelos.asistencia'), 'i_fk_id_estudiante', 'id');
    }
    


}