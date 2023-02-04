<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Matricula extends Model
{
    use SoftDeletes;
    protected $table = 'tbl_matriculas';
    protected $primaryKey= 'i_pk_id';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'i_fk_id_user',  
        'i_fk_id_user_acud_financiero', 
        'vc_grado',
        'vc_year',
        'i_id_user_action',
        'vc_codigo_matricula', 
        'i_estado', 
        'vc_nombre_estudiante',
        'i_fk_tipo_documento',
        'vc_numero_documento',
        'tx_observacion',
        'i_fk_user_estudiante',
        'i_entrevista'
    ];
    public $timestamps = true;

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }

    public function usuario_financiero()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user_acud_financiero', 'id');
    }

    public function estudiante()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_user_estudiante', 'id');
    }

    public function grados()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'vc_grado', 'i_pk_id');
    }

    public function vigencia()
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'vc_year', 'i_pk_id');
    }

    public function usuarioAccion()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_id_user_action', 'id');
    }

    public function matriculaDatos()
    {
         return $this->hasOne(config('modelos.matricula_datos'), 'i_fk_id_matricula', 'i_pk_id');
    }

    public function matriculaDatosAcademicos()
    {
         return $this->hasMany(config('modelos.matricula_datos_academicos'), 'i_fk_id_matricula', 'i_pk_id');
    }

    public function matriculaDatosAdicionales()
    {
         return $this->hasOne(config('modelos.matricula_datos_adicionales'), 'i_fk_id_matricula', 'i_pk_id');
    }

    public function matriculaDatosDocumentos()
    {
         return $this->hasOne(config('modelos.matricula_datos_documentos'), 'i_fk_id_matricula', 'i_pk_id');
    }

    public function facturas()
    {
         return $this->hasMany(config('modelos.factura'), 'i_fk_id_matricula', 'i_pk_id');
    }

    public function tipoDocumento()
    {
         return $this->belongsTo(config('modelos.parametroDetalles'), 'i_fk_tipo_documento', 'i_pk_id');
    }

    public function entrevista()
    {
      return $this->hasOne(config('modelos.entrevista'), 'i_fk_id_matricula', 'i_pk_id');
    }

}