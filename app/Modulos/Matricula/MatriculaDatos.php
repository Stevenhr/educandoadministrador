<?php

namespace App\Modulos\Matricula;

use Illuminate\Database\Eloquent\Model;

class MatriculaDatos extends Model
{
    protected $table = 'tbl_matricula_datos';
    protected $primaryKey= 'i_pk_id';
    protected $fillable = [
        'i_fk_id_user',
        'i_pk_id',
        'i_fk_id_matricula',
        'vc_imagen_foto',
        'i_fk_tipo_documento',
        'vc_num_documento',
        'i_fk_departamento',
        'i_fk_municipio',
        'name',
        'vc_segundo_nombre',
        'vc_primer_apellido',
        'vc_segundo_apellido',
        'i_fk_genero',
        'dt_fecha_nacimiento',
        'i_fk_departamento_naci',
        'i_fk_municipio_naci',
        'vc_direccion',
        'i_fk_departamento_resi',
        'i_fk_municipio_resi',
        'vc_barrio',
        'vc_zona',
        'vc_telefono',
        'vc_eps',
        'vc_ips',
        'vc_ars',
        'vc_tipo_sangre',
        'i_poblacion_vistima',
        'dt_fecha_expulsion',
        'i_fk_departamento_expul',
        'i_fk_municipio_expul',
        'i_sisben',
        'vc_num_sisben',
        'vc_num_carnet_sisben',
        'i_nivel_sisben',
        'i_estrato',
        'i_p1_alumno_madre',
        'i_p2_beneficiario_madre',
        'i_p2_beneficiario_vetera',
        'i_p2_beneficiario_heroe',
        'i_resguardo',
        'i_etnia',
    ];
    public $timestamps = true;

    public function usuario()
    {
         return $this->belongsTo(config('usuarios.modelo_user'), 'i_fk_id_user', 'id');
    }

    public function grados() :BelongsTo
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'vc_grado', 'i_pk_id');
    }

    public function years() :BelongsTo
    {
      return $this->belongsTo(config('modelos.parametroDetalles'), 'vc_year', 'i_pk_id');
    }

}