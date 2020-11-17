<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;

class MatriculaDatosDocumentos extends Model
{
    protected $table = 'tbl_matricula_datos_documentos';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_pk_id',
        'i_fk_id_matricula',
        'i_pk_id',
        'tbl_matriculas',
        'i_fk_id_user',
        'i_fk_id_user',
        'id',
        'tbl_users',
        'vc_form_inscripcion',
        'vc_form_matricula',
        'vc_form_contrato',
        'vc_form_pagare',
        'vc_form_pazysalvo',
        'vc_form_registro_tarjeta',
        'vc_form_afiliacion',
        'vc_form_vacunas',
        'vc_form_examen',
        'vc_form_boletin',
        'vc_form_retire_simat',
        'vc_form_certificado_conduc',
        'vc_form_cedulas_acudientes',
        'vc_form_certificado_laboral',
        'vc_form_recibo'
    ];
    public $timestamps = true;

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }

}